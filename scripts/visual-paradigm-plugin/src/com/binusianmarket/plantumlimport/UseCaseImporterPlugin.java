package com.binusianmarket.plantumlimport;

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
import com.vp.plugin.diagram.shape.IImageShapeUIModel;
import com.vp.plugin.model.IActor;
import com.vp.plugin.model.IAssociation;
import com.vp.plugin.model.IDependency;
import com.vp.plugin.model.IExtend;
import com.vp.plugin.model.IInclude;
import com.vp.plugin.model.IModelElement;
import com.vp.plugin.model.IPackage;
import com.vp.plugin.model.IUseCase;
import com.vp.plugin.model.factory.IModelElementFactory;

import java.io.File;
import java.io.IOException;
import java.awt.image.BufferedImage;
import java.nio.charset.StandardCharsets;
import java.nio.file.Files;
import java.util.ArrayList;
import java.util.Arrays;
import java.util.Comparator;
import java.util.HashMap;
import java.util.LinkedHashMap;
import java.util.List;
import java.util.Map;
import java.util.Set;
import java.util.regex.Matcher;
import java.util.regex.Pattern;
import java.util.stream.Collectors;
import javax.imageio.ImageIO;

/**
 * Headless Visual Paradigm plug-in used to turn the repository's PlantUML
 * use case sources into editable UML use case diagrams.
 */
public class UseCaseImporterPlugin implements VPPlugin, VPPluginCommandLineSupport {
    private static final Pattern PACKAGE_PATTERN =
        Pattern.compile("^package\\s+\"([^\"]+)\"\\s*\\{");
    private static final Pattern ACTOR_PATTERN =
        Pattern.compile("^actor\\s+\"((?:\\\\.|[^\"])*)\"\\s+as\\s+([A-Za-z0-9_]+)");
    private static final Pattern USECASE_PATTERN =
        Pattern.compile("^usecase\\s+([A-Za-z0-9_]+)\\s+as\\s+\"((?:\\\\.|[^\"])*)\"(?:\\s+<<([^>]+)>>)?");
    private static final Pattern RELATION_PATTERN =
        Pattern.compile("^([A-Za-z0-9_]+)\\s*(\\.\\.>|<\\\\.\\.|-->)\\s*([A-Za-z0-9_]+)(?:\\s*:\\s*(.*))?$");
    private static final Pattern TITLE_PATTERN =
        Pattern.compile("^title\\s+(.+)$");

    @Override
    public void loaded(VPPluginInfo info) {
        // The plug-in is intentionally command-line driven.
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
                    "Expected pluginargs: SOURCE_DIR|OUTPUT_VPP|PROJECT_NAME"
                );
            }

            File sourceDir = new File(parts[0]);
            File outputFile = new File(parts[1]);
            String projectName = parts[2];
            File imageDir = parts.length >= 4 ? new File(parts[3]) : null;

            runImport(sourceDir, outputFile, projectName, imageDir);
        } catch (Exception exception) {
            exception.printStackTrace(System.err);
            throw new RuntimeException("Visual Paradigm use case import failed", exception);
        }
    }

    public static void runImport(
        File sourceDir,
        File outputFile,
        String projectName,
        File imageDir
    ) throws Exception {
        if (!sourceDir.isDirectory()) {
            throw new IllegalArgumentException("PlantUML source directory not found: " + sourceDir);
        }

        File[] sources = sourceDir.listFiles((dir, name) -> name.toLowerCase().endsWith(".puml"));
        if (sources == null || sources.length == 0) {
            throw new IllegalStateException("No .puml files found in " + sourceDir);
        }
        Arrays.sort(sources, Comparator.comparing(File::getName));

        ProjectManager projectManager = ApplicationManager.instance().getProjectManager();
        if (projectManager.getProject() == null) {
            throw new IllegalStateException(
                "Open an empty Visual Paradigm project before invoking the importer."
            );
        }

        try {
            List<ParsedDiagram> parsedSources = new ArrayList<>();
            for (File source : sources) {
                parsedSources.add(parseDiagram(source));
            }

            if (Boolean.getBoolean("binusian.actorMode")) {
                createActorFocusedDiagrams(sources);
            } else if (Boolean.getBoolean("binusian.layoutMode")) {
                createSvgLayoutDiagrams(sources, imageDir);
            } else if (Boolean.getBoolean("binusian.imageMode")) {
                createImageDiagrams(sources, imageDir);
            } else {
                for (ParsedDiagram parsed : parsedSources) {
                    createFullDiagram(parsed);
                    System.out.println("Created diagram: " + parsed.title);
                }
            }

            File parent = outputFile.getParentFile();
            if (parent != null && !parent.isDirectory() && !parent.mkdirs()) {
                throw new IOException("Cannot create output directory: " + parent);
            }

            if (!projectManager.saveProjectAs(outputFile)) {
                throw new IOException("Visual Paradigm failed to save project: " + outputFile);
            }

            System.out.println("Saved Visual Paradigm project: " + outputFile.getAbsolutePath());
        } finally {
            projectManager.saveProject();
        }
    }

    private static ParsedDiagram parseDiagram(File source) throws IOException {
        List<String> lines = Files.readAllLines(source.toPath(), StandardCharsets.UTF_8);
        ParsedDiagram result = new ParsedDiagram();
        result.title = stripExtension(source.getName());
        result.sourceName = stripExtension(source.getName());
        result.sourceNumber = leadingNumber(result.sourceName);
        result.packages = new LinkedHashMap<>();
        result.actors = new LinkedHashMap<>();
        result.useCases = new LinkedHashMap<>();
        result.relations = new ArrayList<>();

        String currentPackage = null;

        for (String rawLine : lines) {
            String line = rawLine.trim();
            if (line.isEmpty() || line.startsWith("'") || line.startsWith("@")
                || line.startsWith("skinparam") || line.startsWith("left ")
                || line.startsWith("note ") || line.equals("end note")
                || line.startsWith("legend") || line.equals("endlegend")) {
                continue;
            }

            Matcher titleMatcher = TITLE_PATTERN.matcher(line);
            if (titleMatcher.matches()) {
                result.title = unescape(titleMatcher.group(1).trim());
                continue;
            }

            Matcher packageMatcher = PACKAGE_PATTERN.matcher(line);
            if (packageMatcher.matches()) {
                currentPackage = unescape(packageMatcher.group(1));
                result.packages.putIfAbsent(currentPackage, currentPackage);
                continue;
            }
            if (line.equals("}")) {
                currentPackage = null;
                continue;
            }

            Matcher actorMatcher = ACTOR_PATTERN.matcher(line);
            if (actorMatcher.matches()) {
                ActorDef actor = new ActorDef();
                actor.alias = actorMatcher.group(2);
                actor.name = unescape(actorMatcher.group(1));
                result.actors.put(actor.alias, actor);
                continue;
            }

            Matcher useCaseMatcher = USECASE_PATTERN.matcher(line);
            if (useCaseMatcher.matches()) {
                UseCaseDef useCase = new UseCaseDef();
                useCase.alias = useCaseMatcher.group(1);
                useCase.name = unescape(useCaseMatcher.group(2));
                useCase.stereotype = useCaseMatcher.group(3);
                if (currentPackage == null) {
                    currentPackage = "Use Cases";
                    result.packages.putIfAbsent(currentPackage, currentPackage);
                }
                String useCasePackage = currentPackage;
                useCase.packageName = useCasePackage;
                useCase.indexInPackage = (int) result.useCases.values().stream()
                    .filter(item -> useCasePackage.equals(item.packageName))
                    .count();
                result.useCases.put(useCase.alias, useCase);
                continue;
            }

            Matcher relationMatcher = RELATION_PATTERN.matcher(line);
            if (relationMatcher.matches()) {
                RelationDef relation = new RelationDef();
                boolean reversed = "<..".equals(relationMatcher.group(2));
                relation.from = reversed ? relationMatcher.group(3) : relationMatcher.group(1);
                relation.to = reversed ? relationMatcher.group(1) : relationMatcher.group(3);
                relation.label = relationMatcher.group(4) == null
                    ? ""
                    : relationMatcher.group(4).trim();
                result.relations.add(relation);
            }
        }

        return result;
    }

    private static void createImageDiagrams(File[] sources, File imageDir) throws IOException {
        if (imageDir == null || !imageDir.isDirectory()) {
            throw new IllegalArgumentException("Image directory not found: " + imageDir);
        }

        DiagramManager diagramManager = ApplicationManager.instance().getDiagramManager();
        for (File source : sources) {
            String imageName = stripExtension(source.getName()) + ".png";
            File imageFile = new File(imageDir, imageName);
            if (!imageFile.isFile()) {
                throw new IOException("Rendered diagram image not found: " + imageFile);
            }

            BufferedImage image = ImageIO.read(imageFile);
            if (image == null) {
                throw new IOException("Cannot read rendered diagram image: " + imageFile);
            }

            String title = titleFromPlantUml(source);
            IDiagramUIModel diagram =
                diagramManager.createDiagram(DiagramManager.DIAGRAM_TYPE_USE_CASE_DIAGRAM);
            diagram.setName(title);
            diagram.setGridVisible(false);

            IDiagramElement rawImage =
                diagramManager.createDiagramElement(diagram, "ImageShape");
            if (!(rawImage instanceof IImageShapeUIModel)) {
                throw new IllegalStateException(
                    "Visual Paradigm did not create an image shape for " + source.getName()
                );
            }

            IImageShapeUIModel imageShape = (IImageShapeUIModel) rawImage;
            imageShape.setBounds(20, 20, image.getWidth(), image.getHeight());
            imageShape.setImagePath(imageFile.getAbsolutePath());
            imageShape.setImage(image);
            imageShape.setMode(IImageShapeUIModel.EMBEDDED);
            imageShape.setScaling(IImageShapeUIModel.FIT_TO_SHAPE);
            System.out.println("Created image diagram: " + title);
        }
    }

    private static void createSvgLayoutDiagrams(File[] sources, File layoutDir)
        throws IOException {
        if (layoutDir == null || !layoutDir.isDirectory()) {
            throw new IllegalArgumentException("Layout directory not found: " + layoutDir);
        }

        for (File source : sources) {
            String layoutName = stripExtension(source.getName()) + ".layout.tsv";
            File layoutFile = new File(layoutDir, layoutName);
            if (!layoutFile.isFile()) {
                throw new IOException("SVG layout file not found: " + layoutFile);
            }

            ParsedDiagram parsed = parseDiagram(source);
            SvgLayout layout = parseSvgLayout(layoutFile);
            createNativeLayoutDiagram(parsed, buildSourceModels(parsed), layout);
            System.out.println("Created editable diagram: " + parsed.title);
        }
    }

    private static void createActorFocusedDiagrams(File[] sources) throws IOException {
        Map<String, ActorPage> pages = new LinkedHashMap<>();
        String[] actorOrder = new String[] {
            "Pengunjung",
            "Pembeli",
            "Seller",
            "Dosen / Mentor",
            "Admin Platform",
            "Manajemen Program",
            "Sistem / Integrasi",
        };
        Map<String, String> aliasToPage = new HashMap<>();
        aliasToPage.put("Visitor", "Pengunjung");
        aliasToPage.put("Customer", "Pembeli");
        aliasToPage.put("Seller", "Seller");
        aliasToPage.put("Lecturer", "Dosen / Mentor");
        aliasToPage.put("Admin", "Admin Platform");
        aliasToPage.put("Management", "Manajemen Program");
        aliasToPage.put("System", "Sistem / Integrasi");
        aliasToPage.put("External", "Sistem / Integrasi");

        for (String actorName : actorOrder) {
            ActorPage page = new ActorPage();
            page.name = actorName;
            page.entries = new LinkedHashMap<>();
            pages.put(actorName, page);
        }

        for (File source : sources) {
            ParsedDiagram parsed = parseDiagram(source);
            if (parsed.sourceName.startsWith("00-")) {
                continue;
            }

            for (ActorDef actor : parsed.actors.values()) {
                String pageName = aliasToPage.get(actor.alias);
                if (pageName == null) {
                    continue;
                }
                ActorPage page = pages.get(pageName);
                for (RelationDef relation : parsed.relations) {
                    if (!actor.alias.equals(relation.from)) {
                        continue;
                    }
                    UseCaseDef useCase = parsed.useCases.get(relation.to);
                    if (useCase == null) {
                        continue;
                    }

                    String dedupeKey = useCase.name.trim().toLowerCase();
                    if (page.entries.containsKey(dedupeKey)) {
                        continue;
                    }

                    UseCaseEntry entry = new UseCaseEntry();
                    entry.name = useCase.name;
                    entry.stereotype = useCase.stereotype;
                    entry.groupName = shortTitle(parsed.title) + " · " + useCase.packageName;
                    page.entries.put(dedupeKey, entry);
                }
            }
        }

        int pageNumber = 1;
        for (String actorName : actorOrder) {
            ActorPage page = pages.get(actorName);
            if (page.entries.isEmpty()) {
                continue;
            }
            createActorPage(
                String.format("%02d - Use Case %s", pageNumber, actorName),
                actorName,
                page.entries.values()
            );
            System.out.println(
                String.format("%02d - Use Case %s", pageNumber, actorName)
            );
            pageNumber++;
        }
    }

    private static void createActorPage(
        String title,
        String actorName,
        java.util.Collection<UseCaseEntry> entries
    ) {
        DiagramManager diagramManager = ApplicationManager.instance().getDiagramManager();
        IModelElementFactory factory = IModelElementFactory.instance();
        IDiagramUIModel diagram =
            diagramManager.createDiagram(DiagramManager.DIAGRAM_TYPE_USE_CASE_DIAGRAM);
        diagram.setName(title);
        diagram.setGridVisible(false);

        IPackage pagePackage = factory.createPackage();
        pagePackage.setName(actorName);

        IActor actorModel = factory.createActor();
        actorModel.setName(actorName);
        pagePackage.addChild(actorModel);

        Map<String, List<UseCaseEntry>> groups = new LinkedHashMap<>();
        for (UseCaseEntry entry : entries) {
            groups.computeIfAbsent(entry.groupName, ignored -> new ArrayList<>()).add(entry);
        }

        int[] columnX = new int[] {30, 690};
        int[] columnY = new int[] {50, 50};
        int packageWidth = 470;
        int innerTop = 44;
        int useCaseHeight = 54;
        int rowSpacing = 64;
        int packageGap = 24;
        List<IModelElement> useCaseModels = new ArrayList<>();
        List<IShapeUIModel> useCaseShapes = new ArrayList<>();

        for (Map.Entry<String, List<UseCaseEntry>> group : groups.entrySet()) {
            IPackage groupPackage = factory.createPackage();
            groupPackage.setName(group.getKey());
            pagePackage.addChild(groupPackage);

            int column = columnY[0] <= columnY[1] ? 0 : 1;
            int currentY = columnY[column];
            int groupHeight = innerTop + group.getValue().size() * rowSpacing + 16;
            IShapeUIModel packageShape = (IShapeUIModel) diagramManager.createDiagramElement(
                diagram,
                groupPackage
            );
            packageShape.setBounds(columnX[column], currentY, packageWidth, groupHeight);

            for (int index = 0; index < group.getValue().size(); index++) {
                UseCaseEntry entry = group.getValue().get(index);
                IUseCase useCaseModel = factory.createUseCase();
                useCaseModel.setName(entry.name);
                if (entry.stereotype != null && !entry.stereotype.trim().isEmpty()) {
                    useCaseModel.addStereotype(entry.stereotype.trim());
                }
                groupPackage.addChild(useCaseModel);

                IShapeUIModel useCaseShape = (IShapeUIModel)
                    diagramManager.createDiagramElement(diagram, useCaseModel);
                useCaseShape.setBounds(
                    35,
                    innerTop + index * rowSpacing,
                    packageWidth - 70,
                    useCaseHeight
                );
                packageShape.addChild(useCaseShape);
                useCaseModels.add(useCaseModel);
                useCaseShapes.add(useCaseShape);
            }
            columnY[column] += groupHeight + packageGap;
        }

        int diagramHeight = Math.max(320, Math.max(columnY[0], columnY[1]) + 20);
        IShapeUIModel actorShape = (IShapeUIModel) diagramManager.createDiagramElement(
            diagram,
            actorModel
        );
        actorShape.setBounds(540, Math.max(50, diagramHeight / 2 - 45), 150, 90);

        for (int index = 0; index < useCaseModels.size(); index++) {
            IAssociation association = factory.createAssociation();
            association.setFrom(actorModel);
            association.setTo(useCaseModels.get(index));
            createConnector(
                diagramManager,
                diagram,
                association,
                actorShape,
                useCaseShapes.get(index)
            );
        }
    }

    private static SvgLayout parseSvgLayout(File file) throws IOException {
        SvgLayout result = new SvgLayout();
        for (String rawLine : Files.readAllLines(file.toPath(), StandardCharsets.UTF_8)) {
            if (rawLine.isBlank()) {
                continue;
            }
            String[] columns = rawLine.split("\\t", -1);
            switch (columns[0]) {
                case "PACKAGE": {
                    LayoutPackage pack = new LayoutPackage();
                    pack.name = columns[1];
                    pack.x = parseDouble(columns[2]);
                    pack.y = parseDouble(columns[3]);
                    pack.width = parseDouble(columns[4]);
                    pack.height = parseDouble(columns[5]);
                    result.packages.put(pack.name, pack);
                    break;
                }
                case "USECASE":
                case "ACTOR": {
                    LayoutNode node = new LayoutNode();
                    node.kind = columns[0];
                    node.alias = columns[1];
                    if ("USECASE".equals(node.kind)) {
                        node.packageName = columns[2];
                        node.x = parseDouble(columns[3]);
                        node.y = parseDouble(columns[4]);
                        node.width = parseDouble(columns[5]);
                        node.height = parseDouble(columns[6]);
                    } else {
                        node.x = parseDouble(columns[2]);
                        node.y = parseDouble(columns[3]);
                        node.width = parseDouble(columns[4]);
                        node.height = parseDouble(columns[5]);
                    }
                    result.nodes.add(node);
                    break;
                }
                case "LINK": {
                    LayoutLink link = new LayoutLink();
                    link.from = columns[1];
                    link.to = columns[2];
                    link.kind = columns[3];
                    link.label = columns[4];
                    String[] pointValues = columns[5].split(";");
                    for (String pointValue : pointValues) {
                        String[] coordinates = pointValue.split(",", 2);
                        if (coordinates.length == 2) {
                            link.points.add(new java.awt.Point(
                                (int) Math.round(parseDouble(coordinates[0])),
                                (int) Math.round(parseDouble(coordinates[1]))
                            ));
                        }
                    }
                    result.links.add(link);
                    break;
                }
                default:
                    break;
            }
        }
        return result;
    }

    private static void createNativeLayoutDiagram(
        ParsedDiagram parsed,
        SourceModels source,
        SvgLayout layout
    ) {
        DiagramManager diagramManager = ApplicationManager.instance().getDiagramManager();
        IModelElementFactory factory = IModelElementFactory.instance();
        IDiagramUIModel diagram =
            diagramManager.createDiagram(DiagramManager.DIAGRAM_TYPE_USE_CASE_DIAGRAM);
        diagram.setName(parsed.title);
        diagram.setGridVisible(false);
        boolean flatDiagram = layout.packages.isEmpty();

        Map<String, IPackage> sourcePackages = new LinkedHashMap<>();
        for (Map.Entry<String, IPackage> entry : source.packages.entrySet()) {
            sourcePackages.put(normalizeName(entry.getKey()), entry.getValue());
        }

        Map<String, IShapeUIModel> packageShapes = new LinkedHashMap<>();
        for (LayoutPackage pack : layout.packages.values()) {
            String normalizedPackage = normalizeName(pack.name);
            IPackage packageModel = sourcePackages.get(normalizedPackage);
            if (packageModel == null) {
                continue;
            }
            IShapeUIModel packageShape = (IShapeUIModel) diagramManager.createDiagramElement(
                diagram,
                packageModel
            );
            packageShape.setBounds(
                round(pack.x),
                round(pack.y),
                round(pack.width),
                round(pack.height)
            );
            packageShapes.put(normalizedPackage, packageShape);
        }

        Map<String, IShapeUIModel> useCaseShapes = new LinkedHashMap<>();
        Map<String, IShapeUIModel> actorShapes = new LinkedHashMap<>();
        for (LayoutNode node : layout.nodes) {
            if ("USECASE".equals(node.kind)) {
                IModelElement model = source.modelElements.get(node.alias);
                IShapeUIModel packageShape = flatDiagram
                    ? null
                    : packageShapes.get(normalizeName(node.packageName));
                if (model == null || (!flatDiagram && packageShape == null)) {
                    continue;
                }
                IShapeUIModel shape = (IShapeUIModel) diagramManager.createDiagramElement(
                    diagram,
                    model
                );
                shape.setBounds(
                    round(node.x),
                    round(node.y),
                    round(node.width),
                    round(node.height)
                );
                useCaseShapes.put(node.alias, shape);
            } else {
                IActor model = source.actorModels.get(node.alias);
                if (model == null) {
                    continue;
                }
                IShapeUIModel shape = (IShapeUIModel) diagramManager.createDiagramElement(
                    diagram,
                    model
                );
                shape.setBounds(
                    Math.max(5, round(node.x)),
                    Math.max(35, round(node.y)),
                    round(node.width),
                    round(node.height)
                );
                actorShapes.put(node.alias, shape);
            }
        }

        for (LayoutLink link : layout.links) {
            IShapeUIModel fromShape = shapeFor(link.from, actorShapes, useCaseShapes);
            IShapeUIModel toShape = shapeFor(link.to, actorShapes, useCaseShapes);
            IModelElement fromModel = source.modelElements.get(link.from);
            IModelElement toModel = source.modelElements.get(link.to);
            if (fromShape == null || toShape == null || fromModel == null || toModel == null) {
                continue;
            }

            boolean actorLink = actorShapes.containsKey(link.from)
                || actorShapes.containsKey(link.to);
            IModelElement relationshipModel;
            if (actorLink) {
                IAssociation association = factory.createAssociation();
                association.setFrom(fromModel);
                association.setTo(toModel);
                relationshipModel = association;
            } else if ("include".equals(link.kind)) {
                IInclude include = factory.createInclude();
                include.setFrom(fromModel);
                include.setTo(toModel);
                include.setName("include");
                include.addStereotype("include");
                relationshipModel = include;
            } else if ("extend".equals(link.kind)) {
                IExtend extend = factory.createExtend();
                extend.setFrom(fromModel);
                extend.setTo(toModel);
                extend.setName("extend");
                extend.addStereotype("extend");
                relationshipModel = extend;
            } else {
                IDependency dependency = factory.createDependency();
                dependency.setFrom(fromModel);
                dependency.setTo(toModel);
                dependency.setName(link.label);
                relationshipModel = dependency;
            }

            createConnector(
                diagramManager,
                diagram,
                relationshipModel,
                fromShape,
                toShape,
                link.points.toArray(new java.awt.Point[0])
            );
        }
    }

    private static double parseDouble(String value) {
        return Double.parseDouble(value);
    }

    private static int round(double value) {
        return (int) Math.round(value);
    }

    private static String normalizeName(String value) {
        return value.replaceAll("[^A-Za-z0-9]", "").toLowerCase();
    }

    private static String titleFromPlantUml(File source) throws IOException {
        for (String rawLine : Files.readAllLines(source.toPath(), StandardCharsets.UTF_8)) {
            Matcher matcher = TITLE_PATTERN.matcher(rawLine.trim());
            if (matcher.matches()) {
                return unescape(matcher.group(1).trim());
            }
        }
        return stripExtension(source.getName());
    }

    private static void createOverviewDiagram(List<ParsedDiagram> sources) {
        ParsedDiagram overview = sources.stream()
            .filter(source -> source.sourceName.startsWith("00-"))
            .findFirst()
            .orElseThrow(() -> new IllegalStateException("The 00 overview source is required."));

        DiagramManager diagramManager = ApplicationManager.instance().getDiagramManager();
        IModelElementFactory factory = IModelElementFactory.instance();

        IPackage overviewPackage = factory.createPackage();
        overviewPackage.setName("Binusian Market");
        Map<String, IModelElement> modelElements = new HashMap<>();
        Map<String, IActor> actorModels = new LinkedHashMap<>();
        List<UseCaseDef> overviewUseCases = new ArrayList<>();
        Map<String, String> packageToOverviewUseCase = new LinkedHashMap<>();

        int packageIndex = 1;
        for (String packageName : overview.packages.keySet()) {
            String alias = "OVERVIEW_" + packageIndex;
            IUseCase useCaseModel = factory.createUseCase();
            useCaseModel.setName(packageName);
            overviewPackage.addChild(useCaseModel);
            modelElements.put(alias, useCaseModel);

            UseCaseDef definition = new UseCaseDef();
            definition.alias = alias;
            definition.name = packageName;
            definition.packageName = overviewPackage.getName();
            overviewUseCases.add(definition);
            packageToOverviewUseCase.put(packageName, alias);
            packageIndex++;
        }

        for (ActorDef actor : overview.actors.values()) {
            IActor actorModel = factory.createActor();
            actorModel.setName(actor.name);
            overviewPackage.addChild(actorModel);
            modelElements.put(actor.alias, actorModel);
            actorModels.put(actor.alias, actorModel);
        }

        List<RelationDef> overviewRelations = new ArrayList<>();
        Set<String> usedActorPackage = new java.util.HashSet<>();
        for (RelationDef relation : overview.relations) {
            UseCaseDef target = overview.useCases.get(relation.to);
            if (target == null || !overview.actors.containsKey(relation.from)) {
                continue;
            }
            String overviewAlias = packageToOverviewUseCase.get(target.packageName);
            String key = relation.from + "|" + overviewAlias;
            if (overviewAlias != null && usedActorPackage.add(key)) {
                RelationDef overviewRelation = new RelationDef();
                overviewRelation.from = relation.from;
                overviewRelation.to = overviewAlias;
                overviewRelation.label = "";
                overviewRelations.add(overviewRelation);
            }
        }

        createUseCasePage(
            "00 - Peta Sistem",
            overviewPackage,
            overviewUseCases,
            new ArrayList<>(overview.actors.values()),
            overviewRelations,
            modelElements,
            actorModels
        );
    }

    private static void createDetailDiagrams(ParsedDiagram parsed) {
        SourceModels source = buildSourceModels(parsed);
        int packageIndex = 1;
        for (String packageName : parsed.packages.keySet()) {
            List<UseCaseDef> packageUseCases = parsed.useCases.values().stream()
                .filter(useCase -> packageName.equals(useCase.packageName))
                .collect(Collectors.toList());
            if (packageUseCases.isEmpty()) {
                continue;
            }

            Set<String> aliases = packageUseCases.stream()
                .map(useCase -> useCase.alias)
                .collect(Collectors.toSet());
            List<ActorDef> actors = parsed.actors.values().stream()
                .filter(actor -> hasActorTarget(parsed.relations, actor.alias, aliases))
                .collect(Collectors.toList());
            String title = String.format(
                "%02d.%02d - %s - %s",
                parsed.sourceNumber,
                packageIndex,
                packageName,
                shortTitle(parsed.title)
            );
            createUseCasePage(
                title,
                source.packages.get(packageName),
                packageUseCases,
                actors,
                parsed.relations,
                source.modelElements,
                source.actorModels
            );
            System.out.println("Created diagram: " + title);
            packageIndex++;
        }
    }

    private static SourceModels buildSourceModels(ParsedDiagram parsed) {
        IModelElementFactory factory = IModelElementFactory.instance();
        SourceModels result = new SourceModels();

        IPackage sourcePackage = factory.createPackage();
        sourcePackage.setName(shortTitle(parsed.title));

        for (String packageName : parsed.packages.keySet()) {
            IPackage packageModel = factory.createPackage();
            packageModel.setName(packageName);
            sourcePackage.addChild(packageModel);
            result.packages.put(packageName, packageModel);
        }

        for (UseCaseDef definition : parsed.useCases.values()) {
            IPackage packageModel = result.packages.get(definition.packageName);
            if (packageModel == null) {
                packageModel = factory.createPackage();
                packageModel.setName("Use Cases");
                sourcePackage.addChild(packageModel);
                result.packages.put("Use Cases", packageModel);
            }
            IUseCase useCaseModel = factory.createUseCase();
            useCaseModel.setName(definition.name);
            if (definition.stereotype != null && !definition.stereotype.trim().isEmpty()) {
                useCaseModel.addStereotype(definition.stereotype.trim());
            }
            packageModel.addChild(useCaseModel);
            result.modelElements.put(definition.alias, useCaseModel);
        }

        for (ActorDef definition : parsed.actors.values()) {
            IActor actorModel = factory.createActor();
            actorModel.setName(definition.name);
            sourcePackage.addChild(actorModel);
            result.modelElements.put(definition.alias, actorModel);
            result.actorModels.put(definition.alias, actorModel);
        }
        return result;
    }

    private static void createFullDiagram(ParsedDiagram parsed) {
        SourceModels source = buildSourceModels(parsed);
        DiagramManager diagramManager = ApplicationManager.instance().getDiagramManager();
        IModelElementFactory factory = IModelElementFactory.instance();

        IDiagramUIModel diagram =
            diagramManager.createDiagram(DiagramManager.DIAGRAM_TYPE_USE_CASE_DIAGRAM);
        diagram.setName(parsed.title);
        if (Boolean.getBoolean("binusian.probeShapes")) {
            System.out.println("ALLOWED_SHAPES=" + Arrays.toString(diagram.getAllowShapeTypes()));
            try {
                IDiagramElement useCaseImage =
                    diagramManager.createDiagramElement(diagram, "ImageShape");
                System.out.println(
                    "USECASE_IMAGE_SHAPE=" + useCaseImage.getClass().getName()
                );
            } catch (Throwable error) {
                System.out.println("USECASE_IMAGE_SHAPE=ERROR");
            }
            IDiagramUIModel freehand =
                diagramManager.createDiagram(DiagramManager.DIAGRAM_TYPE_FREEHAND_DIAGRAM);
            System.out.println(
                "FREHAND_SHAPES=" + Arrays.toString(freehand.getAllowShapeTypes())
            );
            for (String shapeType : new String[] {"Image", "Bitmap", "ImageShape", "BitmapShape"}) {
                try {
                    IDiagramElement element =
                        diagramManager.createDiagramElement(freehand, shapeType);
                    System.out.println(
                        "IMAGE_PROBE=" + shapeType + "->" + element.getClass().getName()
                    );
                } catch (Throwable error) {
                    System.out.println("IMAGE_PROBE=" + shapeType + "->ERROR");
                }
            }
            return;
        }

        int packageX = 520;
        int packageWidth = 460;
        int useCaseWidth = 400;
        int useCaseHeight = 50;
        int innerLeft = 30;
        int innerTop = 44;
        int rowSpacing = 62;
        int packageGap = 24;
        int currentY = 50;

        Map<String, IShapeUIModel> useCaseShapes = new LinkedHashMap<>();
        Map<String, Integer> useCaseCenterY = new HashMap<>();

        for (String packageName : parsed.packages.keySet()) {
            List<UseCaseDef> packageUseCases = parsed.useCases.values().stream()
                .filter(useCase -> packageName.equals(useCase.packageName))
                .collect(Collectors.toList());
            if (packageUseCases.isEmpty()) {
                continue;
            }

            int packageHeight = innerTop + packageUseCases.size() * rowSpacing + 16;
            IDiagramElement rawPackageShape =
                diagramManager.createDiagramElement(diagram, source.packages.get(packageName));
            IShapeUIModel packageShape = (IShapeUIModel) rawPackageShape;
            packageShape.setBounds(packageX, currentY, packageWidth, packageHeight);

            for (int index = 0; index < packageUseCases.size(); index++) {
                UseCaseDef definition = packageUseCases.get(index);
                IDiagramElement rawUseCaseShape =
                    diagramManager.createDiagramElement(diagram, source.modelElements.get(definition.alias));
                IShapeUIModel useCaseShape = (IShapeUIModel) rawUseCaseShape;
                int relativeY = innerTop + index * rowSpacing;
                useCaseShape.setBounds(innerLeft, relativeY, useCaseWidth, useCaseHeight);
                packageShape.addChild(useCaseShape);
                useCaseShapes.put(definition.alias, useCaseShape);
                useCaseCenterY.put(definition.alias, currentY + relativeY + useCaseHeight / 2);
            }

            currentY += packageHeight + packageGap;
        }

        int diagramHeight = Math.max(320, currentY + 20);
        List<ActorDef> orderedActors = new ArrayList<>(parsed.actors.values());
        Map<String, Double> actorAverageY = new HashMap<>();
        for (ActorDef actor : orderedActors) {
            List<Integer> targetYs = new ArrayList<>();
            for (RelationDef relation : parsed.relations) {
                if (actor.alias.equals(relation.from) && useCaseCenterY.containsKey(relation.to)) {
                    targetYs.add(useCaseCenterY.get(relation.to));
                }
            }
            actorAverageY.put(
                actor.alias,
                targetYs.stream().mapToInt(Integer::intValue).average().orElse(diagramHeight / 2.0)
            );
        }
        orderedActors.sort(Comparator.comparingDouble(actor -> actorAverageY.get(actor.alias)));

        Map<String, IShapeUIModel> actorShapes = new LinkedHashMap<>();
        int nextActorY = 50;
        int maximumActorY = Math.max(50, diagramHeight - 78);
        for (ActorDef definition : orderedActors) {
            IActor actorModel = source.actorModels.get(definition.alias);
            if (actorModel == null) {
                continue;
            }
            IDiagramElement rawActorShape =
                diagramManager.createDiagramElement(diagram, actorModel);
            IShapeUIModel actorShape = (IShapeUIModel) rawActorShape;
            int desiredY = actorAverageY.get(definition.alias).intValue() - 39;
            int actorY = Math.min(maximumActorY, Math.max(nextActorY, desiredY));
            actorShape.setBounds(38, actorY, 150, 78);
            actorShapes.put(definition.alias, actorShape);
            nextActorY = actorY + 112;
        }

        int relationLane = 0;
        for (RelationDef relation : parsed.relations) {
            IModelElement fromModel = source.modelElements.get(relation.from);
            IModelElement toModel = source.modelElements.get(relation.to);
            IShapeUIModel fromShape = shapeFor(relation.from, actorShapes, useCaseShapes);
            IShapeUIModel toShape = shapeFor(relation.to, actorShapes, useCaseShapes);
            if (fromModel == null || toModel == null || fromShape == null || toShape == null) {
                continue;
            }

            if (actorShapes.containsKey(relation.from) && useCaseShapes.containsKey(relation.to)) {
                IAssociation association = factory.createAssociation();
                association.setFrom(fromModel);
                association.setTo(toModel);
                createConnector(diagramManager, diagram, association, fromShape, toShape);
                continue;
            }

            if (!useCaseShapes.containsKey(relation.from) || !useCaseShapes.containsKey(relation.to)) {
                continue;
            }

            String lowerLabel = relation.label.toLowerCase();
            IModelElement relationshipModel;
            if (lowerLabel.contains("include")) {
                IInclude include = factory.createInclude();
                include.setFrom(fromModel);
                include.setTo(toModel);
                include.setName("include");
                include.addStereotype("include");
                relationshipModel = include;
            } else if (lowerLabel.contains("extend")) {
                IExtend extend = factory.createExtend();
                extend.setFrom(fromModel);
                extend.setTo(toModel);
                extend.setName("extend");
                extend.addStereotype("extend");
                relationshipModel = extend;
            } else {
                IDependency dependency = factory.createDependency();
                dependency.setFrom(fromModel);
                dependency.setTo(toModel);
                dependency.setName(relation.label);
                relationshipModel = dependency;
            }

            int sourceY = useCaseCenterY.get(relation.from);
            int targetY = useCaseCenterY.get(relation.to);
            int laneX = packageX + packageWidth + 50 + relationLane * 14;
            relationLane++;
            java.awt.Point[] route = new java.awt.Point[] {
                new java.awt.Point(packageX + packageWidth, sourceY),
                new java.awt.Point(laneX, sourceY),
                new java.awt.Point(laneX, targetY),
                new java.awt.Point(packageX + packageWidth, targetY),
            };
            createConnector(
                diagramManager,
                diagram,
                relationshipModel,
                fromShape,
                toShape,
                route
            );
        }

        diagram.setGridVisible(false);
    }

    private static void createUseCasePage(
        String title,
        IPackage packageModel,
        List<UseCaseDef> useCases,
        List<ActorDef> actors,
        List<RelationDef> relations,
        Map<String, IModelElement> modelElements,
        Map<String, IActor> actorModels
    ) {
        DiagramManager diagramManager = ApplicationManager.instance().getDiagramManager();
        IModelElementFactory factory = IModelElementFactory.instance();

        IDiagramUIModel diagram =
            diagramManager.createDiagram(DiagramManager.DIAGRAM_TYPE_USE_CASE_DIAGRAM);
        diagram.setName(title);
        packageModel.addSubDiagram(diagram);

        int columns = useCases.size() <= 5 ? 1 : (useCases.size() <= 10 ? 2 : 3);
        int rows = (int) Math.ceil(useCases.size() / (double) columns);
        int useCaseWidth = 360;
        int useCaseHeight = 54;
        int gapX = 30;
        int gapY = 18;
        int innerLeft = 30;
        int innerTop = 50;
        int packageWidth = innerLeft * 2 + columns * useCaseWidth + (columns - 1) * gapX;
        int packageHeight = innerTop + rows * (useCaseHeight + gapY) + 20;
        int packageX = 280;
        int packageY = 50;

        IDiagramElement rawPackageShape =
            diagramManager.createDiagramElement(diagram, packageModel);
        IShapeUIModel packageShape = (IShapeUIModel) rawPackageShape;
        packageShape.setBounds(packageX, packageY, packageWidth, packageHeight);

        Map<String, IShapeUIModel> useCaseShapes = new LinkedHashMap<>();
        Map<String, Integer> useCaseCenterY = new HashMap<>();
        for (int index = 0; index < useCases.size(); index++) {
            UseCaseDef definition = useCases.get(index);
            IDiagramElement rawUseCaseShape =
                diagramManager.createDiagramElement(diagram, modelElements.get(definition.alias));
            IShapeUIModel useCaseShape = (IShapeUIModel) rawUseCaseShape;
            int column = index % columns;
            int row = index / columns;
            int relativeX = innerLeft + column * (useCaseWidth + gapX);
            int relativeY = innerTop + row * (useCaseHeight + gapY);
            useCaseShape.setBounds(relativeX, relativeY, useCaseWidth, useCaseHeight);
            packageShape.addChild(useCaseShape);
            useCaseShapes.put(definition.alias, useCaseShape);
            useCaseCenterY.put(definition.alias, packageY + relativeY + useCaseHeight / 2);
        }

        List<ActorDef> orderedActors = new ArrayList<>(actors);
        Map<String, Double> actorAverageY = new HashMap<>();
        for (ActorDef actor : orderedActors) {
            List<Integer> targetYs = new ArrayList<>();
            for (RelationDef relation : relations) {
                if (actor.alias.equals(relation.from) && useCaseCenterY.containsKey(relation.to)) {
                    targetYs.add(useCaseCenterY.get(relation.to));
                }
            }
            actorAverageY.put(
                actor.alias,
                targetYs.stream().mapToInt(Integer::intValue).average().orElse(packageY + 90.0)
            );
        }
        orderedActors.sort(Comparator.comparingDouble(actor -> actorAverageY.get(actor.alias)));

        Map<String, IShapeUIModel> actorShapes = new LinkedHashMap<>();
        int nextActorY = 55;
        int maximumActorY = Math.max(55, packageY + packageHeight - 78);
        for (ActorDef definition : orderedActors) {
            IActor actorModel = actorModels.get(definition.alias);
            if (actorModel == null) {
                continue;
            }
            IDiagramElement rawActorShape =
                diagramManager.createDiagramElement(diagram, actorModel);
            IShapeUIModel actorShape = (IShapeUIModel) rawActorShape;
            int desiredY = actorAverageY.get(definition.alias).intValue() - 39;
            int actorY = Math.min(maximumActorY, Math.max(nextActorY, desiredY));
            actorShape.setBounds(38, actorY, 150, 78);
            actorShapes.put(definition.alias, actorShape);
            nextActorY = actorY + 112;
        }

        for (RelationDef relation : relations) {
            IModelElement fromModel = modelElements.get(relation.from);
            IModelElement toModel = modelElements.get(relation.to);
            IShapeUIModel fromShape = shapeFor(relation.from, actorShapes, useCaseShapes);
            IShapeUIModel toShape = shapeFor(relation.to, actorShapes, useCaseShapes);

            if (fromModel == null || toModel == null || fromShape == null || toShape == null) {
                continue;
            }

            if (actorShapes.containsKey(relation.from) && useCaseShapes.containsKey(relation.to)) {
                IAssociation association = factory.createAssociation();
                association.setFrom(fromModel);
                association.setTo(toModel);
                createConnector(diagramManager, diagram, association, fromShape, toShape);
                continue;
            }

            if (!useCaseShapes.containsKey(relation.from) || !useCaseShapes.containsKey(relation.to)) {
                continue;
            }

            String lowerLabel = relation.label.toLowerCase();
            IModelElement relationshipModel;
            if (lowerLabel.contains("include")) {
                IInclude include = factory.createInclude();
                include.setFrom(fromModel);
                include.setTo(toModel);
                include.setName("include");
                include.addStereotype("include");
                relationshipModel = include;
            } else if (lowerLabel.contains("extend")) {
                IExtend extend = factory.createExtend();
                extend.setFrom(fromModel);
                extend.setTo(toModel);
                extend.setName("extend");
                extend.addStereotype("extend");
                relationshipModel = extend;
            } else {
                IDependency dependency = factory.createDependency();
                dependency.setFrom(fromModel);
                dependency.setTo(toModel);
                dependency.setName(relation.label);
                relationshipModel = dependency;
            }

            createConnector(diagramManager, diagram, relationshipModel, fromShape, toShape);
        }

        diagram.setGridVisible(false);
    }

    private static IShapeUIModel shapeFor(
        String alias,
        Map<String, IShapeUIModel> actorShapes,
        Map<String, IShapeUIModel> useCaseShapes
    ) {
        IShapeUIModel shape = actorShapes.get(alias);
        return shape != null ? shape : useCaseShapes.get(alias);
    }

    private static void createConnector(
        DiagramManager diagramManager,
        IDiagramUIModel diagram,
        IModelElement relationshipModel,
        IShapeUIModel fromShape,
        IShapeUIModel toShape
    ) {
        createConnector(
            diagramManager,
            diagram,
            relationshipModel,
            fromShape,
            toShape,
            new java.awt.Point[0]
        );
    }

    private static void createConnector(
        DiagramManager diagramManager,
        IDiagramUIModel diagram,
        IModelElement relationshipModel,
        IShapeUIModel fromShape,
        IShapeUIModel toShape,
        java.awt.Point[] route
    ) {
        IDiagramElement rawConnector = diagramManager.createConnector(
            diagram,
            relationshipModel,
            fromShape,
            toShape,
            route
        );
        if (rawConnector instanceof IConnectorUIModel) {
            IConnectorUIModel connector = (IConnectorUIModel) rawConnector;
            connector.setConnectorStyle(IConnectorUIModel.CS_OBLIQUE);
            connector.setConnectorLineJumps(IConnectorUIModel.CLJ_ARC);
            connector.setShowConnectorName(IDiagramUIModel.SHOW_CONNECTOR_NAME_YES);
            connector.setConnectorLabelOrientation(IConnectorUIModel.CLO_HORIZONTAL_ONLY);
            connector.setRequestResetCaption(true);
        }
    }

    private static int indexOfLowest(int[] values) {
        int index = 0;
        for (int i = 1; i < values.length; i++) {
            if (values[i] < values[index]) {
                index = i;
            }
        }
        return index;
    }

    private static String stripExtension(String name) {
        int dot = name.lastIndexOf('.');
        return dot < 0 ? name : name.substring(0, dot);
    }

    private static boolean hasActorTarget(
        List<RelationDef> relations,
        String actorAlias,
        Set<String> useCaseAliases
    ) {
        return relations.stream().anyMatch(
            relation -> actorAlias.equals(relation.from) && useCaseAliases.contains(relation.to)
        );
    }

    private static String shortTitle(String title) {
        return title
            .replace("Binusian Market - ", "")
            .replace("Use Case ", "")
            .replace("(As-Is)", "")
            .trim();
    }

    private static int leadingNumber(String name) {
        Matcher matcher = Pattern.compile("^(\\d+)").matcher(name);
        return matcher.find() ? Integer.parseInt(matcher.group(1)) : 0;
    }

    private static String unescape(String value) {
        return value.replace("\\n", " ").replace("\\\"", "\"");
    }

    private static final class ParsedDiagram {
        String title;
        String sourceName;
        int sourceNumber;
        Map<String, String> packages;
        Map<String, ActorDef> actors;
        Map<String, UseCaseDef> useCases;
        List<RelationDef> relations;
    }

    private static final class SourceModels {
        Map<String, IPackage> packages = new LinkedHashMap<>();
        Map<String, IModelElement> modelElements = new HashMap<>();
        Map<String, IActor> actorModels = new LinkedHashMap<>();
    }

    private static final class SvgLayout {
        Map<String, LayoutPackage> packages = new LinkedHashMap<>();
        List<LayoutNode> nodes = new ArrayList<>();
        List<LayoutLink> links = new ArrayList<>();
    }

    private static final class LayoutPackage {
        String name;
        double x;
        double y;
        double width;
        double height;
    }

    private static final class LayoutNode {
        String kind;
        String alias;
        String packageName;
        double x;
        double y;
        double width;
        double height;
    }

    private static final class LayoutLink {
        String from;
        String to;
        String kind;
        String label;
        List<java.awt.Point> points = new ArrayList<>();
    }

    private static final class ActorPage {
        String name;
        Map<String, UseCaseEntry> entries;
    }

    private static final class UseCaseEntry {
        String name;
        String stereotype;
        String groupName;
    }

    private static final class ActorDef {
        String alias;
        String name;
    }

    private static final class UseCaseDef {
        String alias;
        String name;
        String stereotype;
        String packageName;
        int indexInPackage;
    }

    private static final class RelationDef {
        String from;
        String to;
        String label;
    }
}
