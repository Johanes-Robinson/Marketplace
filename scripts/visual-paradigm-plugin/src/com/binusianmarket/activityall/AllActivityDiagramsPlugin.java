package com.binusianmarket.activityall;

import com.vp.plugin.ApplicationManager;
import com.vp.plugin.DiagramManager;
import com.vp.plugin.ProjectManager;
import com.vp.plugin.VPPlugin;
import com.vp.plugin.VPPluginCommandLineSupport;
import com.vp.plugin.VPPluginInfo;
import com.vp.plugin.diagram.IConnectorUIModel;
import com.vp.plugin.diagram.IDiagramElement;
import com.vp.plugin.diagram.IDiagramUIModel;
import com.vp.plugin.diagram.IShapeUIModel;
import com.vp.plugin.model.IActivity;
import com.vp.plugin.model.IActivityAction;
import com.vp.plugin.model.IActivityFinalNode;
import com.vp.plugin.model.IControlFlow;
import com.vp.plugin.model.IDecisionNode;
import com.vp.plugin.model.IInitialNode;
import com.vp.plugin.model.IModelElement;
import com.vp.plugin.model.IPackage;
import com.vp.plugin.model.factory.IModelElementFactory;

import java.io.File;
import java.nio.charset.StandardCharsets;
import java.nio.file.Files;
import java.util.ArrayList;
import java.util.Arrays;
import java.util.Comparator;
import java.util.LinkedHashMap;
import java.util.LinkedHashSet;
import java.util.List;
import java.util.Locale;
import java.util.Map;
import java.util.Set;
import java.util.regex.Matcher;
import java.util.regex.Pattern;

/**
 * Generates one editable activity diagram for every unique use case found in
 * the repository's PlantUML use case sources.
 */
public class AllActivityDiagramsPlugin implements VPPlugin, VPPluginCommandLineSupport {
    private static final Pattern ACTOR_PATTERN =
        Pattern.compile("^actor\\s+\"([^\"]+)\"\\s+as\\s+([A-Za-z0-9_]+)");
    private static final Pattern USECASE_PATTERN =
        Pattern.compile("^usecase\\s+([A-Za-z0-9_]+)\\s+as\\s+\"([^\"]+)\"");
    private static final Pattern RELATION_PATTERN =
        Pattern.compile("^([A-Za-z0-9_]+)\\s*(-->|<--|<\\.\\.|\\.\\.>)\\s*([A-Za-z0-9_]+)");

    @Override
    public void loaded(VPPluginInfo info) {
        // This plug-in is command-line driven.
    }

    @Override
    public void unloaded() {
        // Nothing to release.
    }

    @Override
    public void invoke(String[] args) {
        try {
            String joined = String.join(" ", args == null ? new String[0] : args).trim();
            String[] parts = joined.split("\\|", -1);
            if (parts.length < 3) {
                throw new IllegalArgumentException(
                    "Expected pluginargs: ALL|SOURCE_DIR|OUTPUT_VPP"
                );
            }

            File sourceDir = new File(parts[1]);
            File outputFile = new File(parts[2]);
            createAllDiagrams(sourceDir, outputFile);
        } catch (Exception exception) {
            exception.printStackTrace(System.err);
            throw new RuntimeException("Visual Paradigm all-activity import failed", exception);
        }
    }

    private static void createAllDiagrams(File sourceDir, File outputFile) throws Exception {
        if (!sourceDir.isDirectory()) {
            throw new IllegalArgumentException("PlantUML directory not found: " + sourceDir);
        }

        ProjectManager projectManager = ApplicationManager.instance().getProjectManager();
        if (projectManager.getProject() == null) {
            throw new IllegalStateException(
                "Open an empty Visual Paradigm project before invoking the importer."
            );
        }

        List<UseCaseRecord> useCases = parseUseCases(sourceDir);
        if (useCases.isEmpty()) {
            throw new IllegalStateException("No use cases found in " + sourceDir);
        }

        DiagramManager diagramManager = ApplicationManager.instance().getDiagramManager();
        IModelElementFactory factory = IModelElementFactory.instance();

        IPackage modelRoot = factory.createPackage();
        modelRoot.setName("Activity Diagrams per Use Case");
        Map<String, IPackage> categoryPackages = new LinkedHashMap<>();

        for (UseCaseRecord useCase : useCases) {
            IPackage categoryPackage = categoryPackages.get(useCase.category);
            if (categoryPackage == null) {
                categoryPackage = factory.createPackage();
                categoryPackage.setName(useCase.category);
                modelRoot.addChild(categoryPackage);
                categoryPackages.put(useCase.category, categoryPackage);
            }

            String title = "Activity Diagram - " + useCase.name;
            IActivity activity = factory.createActivity();
            activity.setName(title);
            categoryPackage.addChild(activity);

            IDiagramUIModel diagram =
                diagramManager.createDiagram(DiagramManager.DIAGRAM_TYPE_ACTIVITY_DIAGRAM);
            diagram.setName(title);
            diagram.setGridVisible(false);
            diagram.setShowActivityStateNodeCaption(1);
            categoryPackage.addSubDiagram(diagram);

            FlowBuilder flow = new FlowBuilder(diagramManager, diagram, activity);
            createUseCaseFlow(flow, useCase);
            System.out.println("Created activity diagram: " + title);
        }

        File parent = outputFile.getParentFile();
        if (parent != null && !parent.isDirectory() && !parent.mkdirs()) {
            throw new IllegalStateException("Cannot create output directory: " + parent);
        }
        if (!projectManager.saveProjectAs(outputFile)) {
            throw new IllegalStateException(
                "Visual Paradigm failed to save project: " + outputFile
            );
        }

        System.out.println(
            "Saved " + useCases.size() + " activity diagrams: " + outputFile.getAbsolutePath()
        );
    }

    private static void createUseCaseFlow(FlowBuilder flow, UseCaseRecord useCase) {
        String actorLabel = useCase.actors.isEmpty()
            ? "Pengguna"
            : String.join(" / ", useCase.actors);
        FlowType type = classify(useCase.name);

        switch (type) {
            case VIEW:
                createViewFlow(flow, useCase.name, actorLabel);
                break;
            case CREATE:
                createCreateFlow(flow, useCase.name, actorLabel);
                break;
            case MODIFY:
                createModifyFlow(flow, useCase.name, actorLabel);
                break;
            case DELETE:
                createDeleteFlow(flow, useCase.name, actorLabel);
                break;
            case AUTH:
                createAuthFlow(flow, useCase.name, actorLabel);
                break;
            case CHAT:
                createChatFlow(flow, useCase.name, actorLabel);
                break;
            default:
                createProcessFlow(flow, useCase.name, actorLabel);
                break;
        }
    }

    private static void createViewFlow(FlowBuilder flow, String name, String actor) {
        IInitialNode start = flow.initial(220, 35);
        IActivityAction open = flow.action(actor + ": Membuka " + name, 40, 110);
        IActivityAction load = flow.action("Sistem: Memuat data yang dibutuhkan", 40, 200);
        IDecisionNode available = flow.decision(40, 295, 70);
        IActivityAction empty = flow.action(
            "Sistem: Menampilkan hasil kosong atau data tidak ditemukan",
            620, 295
        );
        IActivityFinalNode emptyEnd = flow.finalNode(40, 1_080, 300);
        IActivityAction display = flow.action("Sistem: Menampilkan hasil " + name, 40, 400);
        IActivityFinalNode end = flow.finalNode(40, 220, 510);

        flow.connect(start, open, "");
        flow.connect(open, load, "");
        flow.connect(load, available, "Data tersedia?");
        flow.connect(available, empty, "Tidak");
        flow.connect(empty, emptyEnd, "");
        flow.connect(available, display, "Ya");
        flow.connect(display, end, "");
    }

    private static void createCreateFlow(FlowBuilder flow, String name, String actor) {
        IInitialNode start = flow.initial(220, 35);
        IActivityAction input = flow.action(
            actor + ": Membuka formulir dan mengisi data " + name,
            40, 110
        );
        IActivityAction validate = flow.action("Sistem: Memvalidasi data masukan", 40, 200);
        IDecisionNode valid = flow.decision(40, 295, 70);
        IActivityAction invalid = flow.action("Sistem: Menampilkan kesalahan validasi", 620, 295);
        IActivityFinalNode invalidEnd = flow.finalNode(40, 1_080, 300);
        IActivityAction save = flow.action("Sistem: Menyimpan data " + name, 40, 400);
        IDecisionNode saved = flow.decision(40, 495, 70);
        IActivityAction failed = flow.action("Sistem: Menampilkan kegagalan penyimpanan", 620, 495);
        IActivityFinalNode failedEnd = flow.finalNode(40, 1_080, 500);
        IActivityAction success = flow.action("Sistem: Menampilkan konfirmasi berhasil", 40, 600);
        IActivityFinalNode end = flow.finalNode(40, 220, 710);

        flow.connect(start, input, "");
        flow.connect(input, validate, "");
        flow.connect(validate, valid, "Data valid?");
        flow.connect(valid, invalid, "Tidak");
        flow.connect(invalid, invalidEnd, "");
        flow.connect(valid, save, "Ya");
        flow.connect(save, saved, "Penyimpanan berhasil?");
        flow.connect(saved, failed, "Tidak");
        flow.connect(failed, failedEnd, "");
        flow.connect(saved, success, "Ya");
        flow.connect(success, end, "");
    }

    private static void createModifyFlow(FlowBuilder flow, String name, String actor) {
        IInitialNode start = flow.initial(220, 35);
        IActivityAction select = flow.action(actor + ": Memilih data yang akan diubah", 40, 110);
        IActivityAction edit = flow.action(actor + ": Memperbarui data untuk " + name, 40, 200);
        IActivityAction validate = flow.action("Sistem: Memvalidasi perubahan", 40, 290);
        IDecisionNode valid = flow.decision(40, 385, 70);
        IActivityAction invalid = flow.action("Sistem: Menampilkan kesalahan validasi", 620, 385);
        IActivityFinalNode invalidEnd = flow.finalNode(40, 1_080, 390);
        IActivityAction save = flow.action("Sistem: Menyimpan perubahan", 40, 490);
        IActivityAction success = flow.action("Sistem: Menampilkan konfirmasi perubahan", 40, 580);
        IActivityFinalNode end = flow.finalNode(40, 220, 690);

        flow.connect(start, select, "");
        flow.connect(select, edit, "");
        flow.connect(edit, validate, "");
        flow.connect(validate, valid, "Perubahan valid?");
        flow.connect(valid, invalid, "Tidak");
        flow.connect(invalid, invalidEnd, "");
        flow.connect(valid, save, "Ya");
        flow.connect(save, success, "");
        flow.connect(success, end, "");
    }

    private static void createDeleteFlow(FlowBuilder flow, String name, String actor) {
        IInitialNode start = flow.initial(220, 35);
        IActivityAction select = flow.action(actor + ": Memilih data untuk " + name, 40, 110);
        IActivityAction confirm = flow.action("Sistem: Meminta konfirmasi tindakan", 40, 200);
        IDecisionNode confirmed = flow.decision(40, 295, 70);
        IActivityAction cancelled = flow.action("Sistem: Membatalkan tindakan", 620, 295);
        IActivityFinalNode cancelledEnd = flow.finalNode(40, 1_080, 300);
        IActivityAction execute = flow.action("Sistem: Menjalankan " + name, 40, 400);
        IActivityAction success = flow.action("Sistem: Menampilkan konfirmasi hasil", 40, 490);
        IActivityFinalNode end = flow.finalNode(40, 220, 600);

        flow.connect(start, select, "");
        flow.connect(select, confirm, "");
        flow.connect(confirm, confirmed, "Lanjutkan?");
        flow.connect(confirmed, cancelled, "Tidak");
        flow.connect(cancelled, cancelledEnd, "");
        flow.connect(confirmed, execute, "Ya");
        flow.connect(execute, success, "");
        flow.connect(success, end, "");
    }

    private static void createAuthFlow(FlowBuilder flow, String name, String actor) {
        IInitialNode start = flow.initial(220, 35);
        IActivityAction input = flow.action(actor + ": Memasukkan data autentikasi", 40, 110);
        IActivityAction validate = flow.action(
            "Sistem: Memvalidasi data untuk " + name,
            40, 200
        );
        IDecisionNode valid = flow.decision(40, 295, 70);
        IActivityAction invalid = flow.action("Sistem: Menampilkan kesalahan autentikasi", 620, 295);
        IActivityFinalNode invalidEnd = flow.finalNode(40, 1_080, 300);
        IActivityAction process = flow.action("Sistem: Memproses sesi atau akun pengguna", 40, 400);
        IActivityAction success = flow.action("Sistem: Membuka halaman tujuan", 40, 490);
        IActivityFinalNode end = flow.finalNode(40, 220, 600);

        flow.connect(start, input, "");
        flow.connect(input, validate, "");
        flow.connect(validate, valid, "Data valid?");
        flow.connect(valid, invalid, "Tidak");
        flow.connect(invalid, invalidEnd, "");
        flow.connect(valid, process, "Ya");
        flow.connect(process, success, "");
        flow.connect(success, end, "");
    }

    private static void createChatFlow(FlowBuilder flow, String name, String actor) {
        IInitialNode start = flow.initial(220, 35);
        IActivityAction open = flow.action(actor + ": Membuka percakapan atau ruang diskusi", 40, 110);
        IActivityAction compose = flow.action(actor + ": Menjalankan " + name, 40, 200);
        IActivityAction access = flow.action("Sistem: Memeriksa akses percakapan", 40, 290);
        IDecisionNode allowed = flow.decision(40, 385, 70);
        IActivityAction denied = flow.action("Sistem: Menolak akses", 620, 385);
        IActivityFinalNode deniedEnd = flow.finalNode(40, 1_080, 390);
        IActivityAction save = flow.action("Sistem: Menyimpan pesan", 40, 490);
        IActivityAction deliver = flow.action(
            "Sistem: Mengirim pembaruan real-time atau polling",
            40, 580
        );
        IActivityFinalNode end = flow.finalNode(40, 220, 690);

        flow.connect(start, open, "");
        flow.connect(open, compose, "");
        flow.connect(compose, access, "");
        flow.connect(access, allowed, "Akses valid?");
        flow.connect(allowed, denied, "Tidak");
        flow.connect(denied, deniedEnd, "");
        flow.connect(allowed, save, "Ya");
        flow.connect(save, deliver, "");
        flow.connect(deliver, end, "");
    }

    private static void createProcessFlow(FlowBuilder flow, String name, String actor) {
        IInitialNode start = flow.initial(220, 35);
        IActivityAction initiate = flow.action(actor + ": Menjalankan " + name, 40, 110);
        IActivityAction validate = flow.action(
            "Sistem: Memvalidasi input dan hak akses",
            40, 200
        );
        IDecisionNode valid = flow.decision(40, 295, 70);
        IActivityAction invalid = flow.action("Sistem: Menampilkan kesalahan", 620, 295);
        IActivityFinalNode invalidEnd = flow.finalNode(40, 1_080, 300);
        IActivityAction process = flow.action("Sistem: Memproses " + name, 40, 400);
        IDecisionNode successDecision = flow.decision(40, 495, 70);
        IActivityAction failed = flow.action("Sistem: Menampilkan proses gagal", 620, 495);
        IActivityFinalNode failedEnd = flow.finalNode(40, 1_080, 500);
        IActivityAction success = flow.action(
            "Sistem: Menyimpan hasil dan mengirim notifikasi",
            40, 600
        );
        IActivityFinalNode end = flow.finalNode(40, 220, 710);

        flow.connect(start, initiate, "");
        flow.connect(initiate, validate, "");
        flow.connect(validate, valid, "Input valid?");
        flow.connect(valid, invalid, "Tidak");
        flow.connect(invalid, invalidEnd, "");
        flow.connect(valid, process, "Ya");
        flow.connect(process, successDecision, "Proses berhasil?");
        flow.connect(successDecision, failed, "Tidak");
        flow.connect(failed, failedEnd, "");
        flow.connect(successDecision, success, "Ya");
        flow.connect(success, end, "");
    }

    private static FlowType classify(String name) {
        String lower = name.toLowerCase(Locale.ROOT);
        if (lower.contains("chat")
            || lower.contains("pesan")
            || lower.contains("inbox")
            || lower.contains("ruang diskusi")) {
            return FlowType.CHAT;
        }
        if (lower.startsWith("melihat")
            || lower.startsWith("mencari")
            || lower.startsWith("memfilter")
            || lower.startsWith("memantau")
            || lower.startsWith("menerima")
            || lower.startsWith("mengambil")) {
            return FlowType.VIEW;
        }
        if (lower.startsWith("menghapus")
            || lower.startsWith("membatalkan")
            || lower.startsWith("keluar")) {
            return FlowType.DELETE;
        }
        if (lower.startsWith("masuk ke")
            || lower.startsWith("mendaftar akun")
            || lower.startsWith("memverifikasi email")
            || lower.startsWith("meminta reset")
            || lower.startsWith("membuat kata sandi")
            || lower.startsWith("mengonfirmasi kata sandi")
            || lower.startsWith("mengubah kata sandi")) {
            return FlowType.AUTH;
        }
        if (lower.startsWith("membuat")
            || lower.startsWith("menambah")
            || lower.startsWith("mendaftar")
            || lower.startsWith("mengunggah")
            || lower.startsWith("mengirim")
            || lower.startsWith("menyimpan")
            || lower.startsWith("mengajukan")
            || lower.startsWith("meminta")
            || lower.startsWith("mencatat")
            || lower.startsWith("memberi")
            || lower.startsWith("mengatur")) {
            return FlowType.CREATE;
        }
        if (lower.startsWith("mengelola")
            || lower.startsWith("mengubah")
            || lower.startsWith("memperbarui")
            || lower.startsWith("meninjau")
            || lower.startsWith("menyetujui")
            || lower.startsWith("menolak")
            || lower.startsWith("mengaktifkan")
            || lower.startsWith("menerbitkan")) {
            return FlowType.MODIFY;
        }
        return FlowType.PROCESS;
    }

    private static List<UseCaseRecord> parseUseCases(File sourceDir) throws Exception {
        File[] files = sourceDir.listFiles((dir, name) -> name.toLowerCase().endsWith(".puml"));
        if (files == null || files.length == 0) {
            return new ArrayList<>();
        }
        Arrays.sort(files, Comparator
            .comparingInt((File file) -> sourceRank(file.getName()))
            .thenComparing(File::getName));

        Map<String, UseCaseRecord> records = new LinkedHashMap<>();
        for (File file : files) {
            List<String> lines = Files.readAllLines(file.toPath(), StandardCharsets.UTF_8);
            Map<String, String> actors = new LinkedHashMap<>();
            Map<String, String> useCases = new LinkedHashMap<>();

            for (String rawLine : lines) {
                String line = rawLine.trim();
                Matcher actorMatcher = ACTOR_PATTERN.matcher(line);
                if (actorMatcher.find()) {
                    actors.put(actorMatcher.group(2), actorMatcher.group(1));
                    continue;
                }
                Matcher useCaseMatcher = USECASE_PATTERN.matcher(line);
                if (useCaseMatcher.find()) {
                    useCases.put(useCaseMatcher.group(1), useCaseMatcher.group(2));
                }
            }

            Map<String, Set<String>> useCaseActors = new LinkedHashMap<>();
            for (String alias : useCases.keySet()) {
                useCaseActors.put(alias, new LinkedHashSet<>());
            }
            for (String rawLine : lines) {
                Matcher relationMatcher = RELATION_PATTERN.matcher(rawLine.trim());
                if (!relationMatcher.find()) {
                    continue;
                }
                String left = relationMatcher.group(1);
                String right = relationMatcher.group(3);
                if (actors.containsKey(left) && useCases.containsKey(right)) {
                    useCaseActors.get(right).add(actors.get(left));
                }
                if (actors.containsKey(right) && useCases.containsKey(left)) {
                    useCaseActors.get(left).add(actors.get(right));
                }
            }

            for (Map.Entry<String, String> entry : useCases.entrySet()) {
                String name = entry.getValue().trim();
                String key = name.toLowerCase(Locale.ROOT).replaceAll("\\s+", " ");
                UseCaseRecord record = records.get(key);
                if (record == null) {
                    record = new UseCaseRecord();
                    record.name = name;
                    record.category = categoryFor(file.getName());
                    record.actors = new LinkedHashSet<>();
                    records.put(key, record);
                }
                record.actors.addAll(useCaseActors.get(entry.getKey()));
            }
        }

        List<UseCaseRecord> result = new ArrayList<>(records.values());
        result.sort(Comparator
            .comparingInt((UseCaseRecord item) -> categoryRank(item.category))
            .thenComparing(item -> item.name.toLowerCase(Locale.ROOT)));
        return result;
    }

    private static int sourceRank(String filename) {
        if (filename.startsWith("01-")) {
            return 1;
        }
        if (filename.startsWith("02-")) {
            return 2;
        }
        if (filename.startsWith("03-")) {
            return 3;
        }
        if (filename.startsWith("04-")) {
            return 4;
        }
        if (filename.startsWith("05-")) {
            return 5;
        }
        if (filename.startsWith("06-")) {
            return 6;
        }
        return 7;
    }

    private static String categoryFor(String filename) {
        if (filename.startsWith("01-")) {
            return "01 - Akun dan Akses";
        }
        if (filename.startsWith("02-")) {
            return "02 - Pembeli dan Transaksi";
        }
        if (filename.startsWith("03-")) {
            return "03 - Toko dan Seller";
        }
        if (filename.startsWith("04-")) {
            return "04 - Pelatihan dan Sertifikasi";
        }
        if (filename.startsWith("05-")) {
            return "05 - Komunikasi dan Diskusi";
        }
        if (filename.startsWith("06-")) {
            return "06 - Target Pengembangan";
        }
        return "07 - Ringkasan";
    }

    private static int categoryRank(String category) {
        return Integer.parseInt(category.substring(0, 2));
    }

    private enum FlowType {
        VIEW,
        CREATE,
        MODIFY,
        DELETE,
        AUTH,
        CHAT,
        PROCESS
    }

    private static final class UseCaseRecord {
        private String name;
        private String category;
        private Set<String> actors;
    }

    private static final class FlowBuilder {
        private static final int ACTION_WIDTH = 360;
        private static final int ACTION_HEIGHT = 64;

        private final DiagramManager diagramManager;
        private final IDiagramUIModel diagram;
        private final IActivity activity;
        private final IModelElementFactory factory = IModelElementFactory.instance();
        private final Map<IModelElement, IShapeUIModel> shapes = new LinkedHashMap<>();

        private FlowBuilder(
            DiagramManager diagramManager,
            IDiagramUIModel diagram,
            IActivity activity
        ) {
            this.diagramManager = diagramManager;
            this.diagram = diagram;
            this.activity = activity;
        }

        private IInitialNode initial(int x, int y) {
            IInitialNode model = factory.createInitialNode();
            model.setName("Mulai");
            activity.addInitialNode(model);
            shapes.put(model, shape(model, x, y, 34, 34));
            return model;
        }

        private IActivityAction action(String name, int x, int y) {
            IActivityAction model = factory.createActivityAction();
            model.setName(name);
            activity.addActivityAction(model);
            shapes.put(model, shape(model, x, y, ACTION_WIDTH, ACTION_HEIGHT));
            return model;
        }

        private IDecisionNode decision(int x, int y, int size) {
            IDecisionNode model = factory.createDecisionNode();
            model.setName("Keputusan");
            activity.addDecisionNode(model);
            shapes.put(model, shape(model, x, y, size, size));
            return model;
        }

        private IActivityFinalNode finalNode(String name, int x, int y) {
            IActivityFinalNode model = factory.createActivityFinalNode();
            model.setName(name);
            activity.addActivityFinalNode(model);
            shapes.put(model, shape(model, x, y, 44, 44));
            return model;
        }

        private IActivityFinalNode finalNode(int x, int y) {
            return finalNode("Selesai", x, y);
        }

        private IActivityFinalNode finalNode(int ignored, int x, int y) {
            return finalNode("Selesai", x, y);
        }

        private IShapeUIModel shape(
            IModelElement model,
            int x,
            int y,
            int width,
            int height
        ) {
            IDiagramElement raw = diagramManager.createDiagramElement(diagram, model);
            if (!(raw instanceof IShapeUIModel)) {
                throw new IllegalStateException(
                    "Visual Paradigm did not create a shape for " + model.getName()
                );
            }
            IShapeUIModel shape = (IShapeUIModel) raw;
            shape.setBounds(x, y, width, height);
            shape.setCustomText(model.getName());
            shape.setRequestResetCaption(true);
            return shape;
        }

        private void connect(IModelElement from, IModelElement to, String label) {
            IControlFlow controlFlow = factory.createControlFlow();
            controlFlow.setFrom(from);
            controlFlow.setTo(to);
            controlFlow.setName(label);

            IDiagramElement raw = diagramManager.createConnector(
                diagram,
                controlFlow,
                shapes.get(from),
                shapes.get(to),
                new java.awt.Point[0]
            );
            if (raw instanceof IConnectorUIModel) {
                IConnectorUIModel connector = (IConnectorUIModel) raw;
                connector.setConnectorStyle(IConnectorUIModel.CS_OBLIQUE);
                connector.setConnectorLineJumps(IConnectorUIModel.CLJ_ARC);
                connector.setShowConnectorName(IDiagramUIModel.SHOW_CONNECTOR_NAME_YES);
                connector.setConnectorLabelOrientation(IConnectorUIModel.CLO_HORIZONTAL_ONLY);
                connector.setRequestResetCaption(true);
            }
        }
    }
}
