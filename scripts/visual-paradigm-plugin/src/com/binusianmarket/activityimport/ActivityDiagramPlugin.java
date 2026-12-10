package com.binusianmarket.activityimport;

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

import java.awt.Point;
import java.io.File;
import java.util.LinkedHashMap;
import java.util.Map;

/**
 * Creates the six key Binusian Market activity diagrams as editable Visual
 * Paradigm UML model elements.
 */
public class ActivityDiagramPlugin implements VPPlugin, VPPluginCommandLineSupport {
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
            if (parts.length < 1 || parts[0].isBlank()) {
                throw new IllegalArgumentException("Expected pluginargs: OUTPUT_VPP");
            }
            createDiagrams(new File(parts[0]));
        } catch (Exception exception) {
            exception.printStackTrace(System.err);
            throw new RuntimeException("Visual Paradigm activity import failed", exception);
        }
    }

    private static void createDiagrams(File outputFile) throws Exception {
        ProjectManager projectManager = ApplicationManager.instance().getProjectManager();
        if (projectManager.getProject() == null) {
            throw new IllegalStateException(
                "Open an empty Visual Paradigm project before invoking the importer."
            );
        }

        IPackage modelRoot = IModelElementFactory.instance().createPackage();
        modelRoot.setName("Binusian Market - Key Activity Diagrams");

        createAuthDiagram(modelRoot);
        createPurchaseDiagram(modelRoot);
        createSellerDiagram(modelRoot);
        createTrainingDiagram(modelRoot);
        createCommunicationDiagram(modelRoot);
        createTargetDiagram(modelRoot);

        File parent = outputFile.getParentFile();
        if (parent != null && !parent.isDirectory() && !parent.mkdirs()) {
            throw new IllegalStateException("Cannot create output directory: " + parent);
        }
        if (!projectManager.saveProjectAs(outputFile)) {
            throw new IllegalStateException(
                "Visual Paradigm failed to save project: " + outputFile
            );
        }
        System.out.println("Saved activity diagrams: " + outputFile.getAbsolutePath());
    }

    private static void createAuthDiagram(IPackage root) {
        Canvas canvas = canvas(
            root,
            "01 - Akun dan Akses",
            "Activity Diagram - Akun dan Akses"
        );
        Flow flow = canvas.flow;

        IInitialNode start = flow.initial(220, 35);
        IActivityAction register = flow.action(
            "Pengguna: Membuka halaman registrasi",
            40, 100
        );
        IActivityAction input = flow.action(
            "Pengguna: Memilih peran dan mengisi data akun",
            40, 190
        );
        IActivityAction validate = flow.action(
            "Sistem: Memvalidasi akun dan data Lecturer",
            40, 280
        );
        IDecisionNode valid = flow.decision(185, 375, 70);
        IActivityAction invalid = flow.action(
            "Sistem: Menampilkan kesalahan validasi",
            620, 375
        );
        IActivityFinalNode invalidEnd = flow.finalNode(1_080, 390);
        IActivityAction save = flow.action(
            "Sistem: Menyimpan akun dan mengirim verifikasi email",
            40, 480
        );
        IActivityAction verify = flow.action(
            "Pengguna: Membuka tautan verifikasi email",
            40, 570
        );
        IDecisionNode verified = flow.decision(185, 665, 70);
        IActivityAction unverified = flow.action(
            "Sistem: Membatasi akses dan menampilkan status verifikasi",
            620, 665
        );
        IActivityFinalNode unverifiedEnd = flow.finalNode(1_080, 680);
        IActivityAction login = flow.action(
            "Pengguna: Mengisi email dan kata sandi",
            40, 770
        );
        IActivityAction credentials = flow.action(
            "Sistem: Memvalidasi kredensial",
            40, 860
        );
        IDecisionNode credentialValid = flow.decision(185, 955, 70);
        IActivityAction loginFailed = flow.action(
            "Sistem: Menampilkan login gagal dan opsi reset",
            620, 955
        );
        IActivityAction requestReset = flow.action(
            "Pengguna: Meminta tautan reset kata sandi",
            620, 1_045
        );
        IActivityAction sendReset = flow.action(
            "Sistem: Mengirim tautan reset",
            620, 1_135
        );
        IActivityAction newPassword = flow.action(
            "Pengguna: Membuat kata sandi baru",
            620, 1_225
        );
        IActivityAction session = flow.action(
            "Sistem: Membuat sesi dan membuka dashboard",
            40, 1_060
        );
        IActivityFinalNode end = flow.finalNode(220, 1_170);

        flow.connect(start, register, "");
        flow.connect(register, input, "");
        flow.connect(input, validate, "");
        flow.connect(validate, valid, "Data valid?");
        flow.connect(valid, invalid, "Tidak");
        flow.connect(invalid, invalidEnd, "");
        flow.connect(valid, save, "Ya");
        flow.connect(save, verify, "");
        flow.connect(verify, verified, "Email terverifikasi?");
        flow.connect(verified, unverified, "Tidak");
        flow.connect(unverified, unverifiedEnd, "");
        flow.connect(verified, login, "Ya");
        flow.connect(login, credentials, "");
        flow.connect(credentials, credentialValid, "Kredensial valid?");
        flow.connect(credentialValid, loginFailed, "Tidak");
        flow.connect(loginFailed, requestReset, "");
        flow.connect(requestReset, sendReset, "");
        flow.connect(sendReset, newPassword, "");
        flow.connect(newPassword, login, "", new Point[] {
            new Point(980, 1_257),
            new Point(1_060, 1_257),
            new Point(1_060, 805),
            new Point(400, 805),
        });
        flow.connect(credentialValid, session, "Ya");
        flow.connect(session, end, "");
    }

    private static void createPurchaseDiagram(IPackage root) {
        Canvas canvas = canvas(
            root,
            "02 - Pembelian Produk",
            "Activity Diagram - Pembelian Produk"
        );
        Flow flow = canvas.flow;

        IInitialNode start = flow.initial(220, 35);
        IActivityAction browse = flow.action(
            "Pembeli: Mencari dan memilih produk",
            40, 100
        );
        IActivityAction addCart = flow.action(
            "Pembeli: Menambahkan produk ke keranjang",
            40, 190
        );
        IActivityAction openCart = flow.action(
            "Pembeli: Membuka keranjang dan memilih checkout",
            40, 280
        );
        IDecisionNode cartHasItem = flow.decision(185, 375, 70);
        IActivityAction emptyCart = flow.action(
            "Sistem: Menampilkan pesan keranjang kosong",
            620, 375
        );
        IActivityFinalNode emptyEnd = flow.finalNode(1_080, 390);
        IActivityAction checkout = flow.action(
            "Pembeli: Mengisi data pengiriman dan mengajukan checkout",
            40, 480
        );
        IActivityAction validateStock = flow.action(
            "Sistem: Memvalidasi stok setiap produk",
            40, 570
        );
        IDecisionNode stockEnough = flow.decision(185, 665, 70);
        IActivityAction stockError = flow.action(
            "Sistem: Menampilkan stok tidak mencukupi",
            620, 665
        );
        IActivityAction adjustCart = flow.action(
            "Pembeli: Mengubah jumlah atau menghapus item",
            620, 755
        );
        IActivityAction createOrder = flow.action(
            "Sistem: Membuat pesanan dan mengurangi stok",
            40, 770
        );
        IActivityAction clearCart = flow.action(
            "Sistem: Mengosongkan keranjang dan memberi notifikasi seller",
            40, 860
        );
        IActivityAction showQris = flow.action(
            "Pembeli: Membuka pembayaran QRIS",
            40, 950
        );
        IActivityAction uploadProof = flow.action(
            "Pembeli: Mengunggah bukti transfer",
            40, 1_040
        );
        IActivityAction saveProof = flow.action(
            "Sistem: Menyimpan bukti dan memberi notifikasi seller",
            40, 1_130
        );
        IActivityAction review = flow.action(
            "Seller: Memeriksa bukti pembayaran",
            40, 1_220
        );
        IDecisionNode proofValid = flow.decision(185, 1_315, 70);
        IActivityAction reject = flow.action(
            "Seller: Menolak bukti dan mengisi alasan",
            620, 1_315
        );
        IActivityAction notifyRejected = flow.action(
            "Sistem: Mengirim notifikasi penolakan",
            620, 1_405
        );
        IActivityAction approve = flow.action(
            "Seller: Menyetujui pembayaran",
            40, 1_420
        );
        IActivityAction complete = flow.action(
            "Sistem: Menandai pesanan selesai dan memberi notifikasi",
            40, 1_510
        );
        IActivityFinalNode end = flow.finalNode(220, 1_620);

        flow.connect(start, browse, "");
        flow.connect(browse, addCart, "");
        flow.connect(addCart, openCart, "");
        flow.connect(openCart, cartHasItem, "Keranjang berisi produk?");
        flow.connect(cartHasItem, emptyCart, "Tidak");
        flow.connect(emptyCart, emptyEnd, "");
        flow.connect(cartHasItem, checkout, "Ya");
        flow.connect(checkout, validateStock, "");
        flow.connect(validateStock, stockEnough, "Stok mencukupi?");
        flow.connect(stockEnough, stockError, "Tidak");
        flow.connect(stockError, adjustCart, "");
        flow.connect(adjustCart, cartHasItem, "", new Point[] {
            new Point(980, 787),
            new Point(1_060, 787),
            new Point(1_060, 410),
            new Point(220, 410),
        });
        flow.connect(stockEnough, createOrder, "Ya");
        flow.connect(createOrder, clearCart, "");
        flow.connect(clearCart, showQris, "");
        flow.connect(showQris, uploadProof, "");
        flow.connect(uploadProof, saveProof, "");
        flow.connect(saveProof, review, "");
        flow.connect(review, proofValid, "Bukti pembayaran valid?");
        flow.connect(proofValid, reject, "Tidak");
        flow.connect(reject, notifyRejected, "");
        flow.connect(notifyRejected, uploadProof, "", new Point[] {
            new Point(980, 1_437),
            new Point(1_060, 1_437),
            new Point(1_060, 1_072),
            new Point(400, 1_072),
        });
        flow.connect(proofValid, approve, "Ya");
        flow.connect(approve, complete, "");
        flow.connect(complete, end, "");
    }

    private static void createSellerDiagram(IPackage root) {
        Canvas canvas = canvas(
            root,
            "03 - Operasional Seller",
            "Activity Diagram - Operasional Seller"
        );
        Flow flow = canvas.flow;

        IInitialNode start = flow.initial(220, 35);
        IActivityAction checkCertified = flow.action(
            "Sistem: Memeriksa status Certified seller",
            40, 110
        );
        IDecisionNode certified = flow.decision(185, 205, 70);
        IActivityAction training = flow.action(
            "Seller: Menyelesaikan pelatihan dan sertifikasi",
            620, 205
        );
        IActivityFinalNode noStore = flow.finalNode(1_080, 220);
        IActivityAction openShop = flow.action(
            "Seller: Membuka toko",
            40, 310
        );
        IActivityAction qris = flow.action(
            "Seller: Mengunggah QRIS dan profil toko",
            40, 400
        );
        IActivityAction products = flow.action(
            "Seller: Menambah atau mengubah produk",
            40, 490
        );
        IActivityAction price = flow.action(
            "Seller: Mengatur harga, stok, dan gambar",
            40, 580
        );
        IActivityAction orders = flow.action(
            "Seller: Melihat pesanan baru",
            40, 670
        );
        IActivityAction payment = flow.action(
            "Seller: Memeriksa bukti pembayaran",
            40, 760
        );
        IDecisionNode valid = flow.decision(185, 855, 70);
        IActivityAction reject = flow.action(
            "Seller: Menolak pembayaran dan memberi alasan",
            620, 855
        );
        IActivityAction notifyReject = flow.action(
            "Sistem: Mengirim notifikasi penolakan",
            620, 945
        );
        IActivityFinalNode rejectedEnd = flow.finalNode(1_080, 960);
        IActivityAction approve = flow.action(
            "Seller: Menyetujui pembayaran",
            40, 960
        );
        IActivityAction complete = flow.action(
            "Sistem: Memperbarui status pesanan menjadi completed",
            40, 1_050
        );
        IActivityAction notify = flow.action(
            "Sistem: Mengirim notifikasi ke pembeli",
            40, 1_140
        );
        IActivityFinalNode end = flow.finalNode(220, 1_250);

        flow.connect(start, checkCertified, "");
        flow.connect(checkCertified, certified, "Seller Certified?");
        flow.connect(certified, training, "Tidak");
        flow.connect(training, noStore, "");
        flow.connect(certified, openShop, "Ya");
        flow.connect(openShop, qris, "");
        flow.connect(qris, products, "");
        flow.connect(products, price, "");
        flow.connect(price, orders, "");
        flow.connect(orders, payment, "");
        flow.connect(payment, valid, "Pembayaran valid?");
        flow.connect(valid, reject, "Tidak");
        flow.connect(reject, notifyReject, "");
        flow.connect(notifyReject, rejectedEnd, "");
        flow.connect(valid, approve, "Ya");
        flow.connect(approve, complete, "");
        flow.connect(complete, notify, "");
        flow.connect(notify, end, "");
    }

    private static void createTrainingDiagram(IPackage root) {
        Canvas canvas = canvas(
            root,
            "04 - Pelatihan dan Sertifikasi",
            "Activity Diagram - Pelatihan dan Sertifikasi"
        );
        Flow flow = canvas.flow;

        IInitialNode start = flow.initial(220, 35);
        IActivityAction catalog = flow.action(
            "Seller: Membuka katalog pelatihan",
            40, 110
        );
        IActivityAction register = flow.action(
            "Seller: Mendaftar pelatihan",
            40, 200
        );
        IActivityAction eligibility = flow.action(
            "Sistem: Memvalidasi kelayakan peserta",
            40, 290
        );
        IDecisionNode eligible = flow.decision(185, 385, 70);
        IActivityAction notEligible = flow.action(
            "Sistem: Menampilkan alasan tidak eligible",
            620, 385
        );
        IActivityFinalNode notEligibleEnd = flow.finalNode(1_080, 400);
        IActivityAction materials = flow.action(
            "Seller: Mempelajari materi pelatihan",
            40, 490
        );
        IActivityAction sessions = flow.action(
            "Seller: Mengikuti sesi pelatihan",
            40, 580
        );
        IActivityAction attendance = flow.action(
            "Dosen: Mencatat absensi dan menilai peserta",
            40, 670
        );
        IDecisionNode complete = flow.decision(185, 765, 70);
        IActivityAction incomplete = flow.action(
            "Sistem: Menampilkan progres atau absensi belum lengkap",
            620, 765
        );
        IActivityFinalNode incompleteEnd = flow.finalNode(1_080, 780);
        IActivityAction feedback = flow.action(
            "Dosen: Memberi umpan balik",
            40, 870
        );
        IActivityAction certificate = flow.action(
            "Sistem: Menerbitkan sertifikat",
            40, 960
        );
        IActivityAction sync = flow.action(
            "Sistem: Menyinkronkan status Certified",
            40, 1_050
        );
        IActivityAction access = flow.action(
            "Sistem: Mengaktifkan akses toko",
            40, 1_140
        );
        IActivityFinalNode end = flow.finalNode(220, 1_250);

        flow.connect(start, catalog, "");
        flow.connect(catalog, register, "");
        flow.connect(register, eligibility, "");
        flow.connect(eligibility, eligible, "Peserta eligible?");
        flow.connect(eligible, notEligible, "Tidak");
        flow.connect(notEligible, notEligibleEnd, "");
        flow.connect(eligible, materials, "Ya");
        flow.connect(materials, sessions, "");
        flow.connect(sessions, attendance, "");
        flow.connect(attendance, complete, "Progres dan absensi lengkap?");
        flow.connect(complete, incomplete, "Tidak");
        flow.connect(incomplete, incompleteEnd, "");
        flow.connect(complete, feedback, "Ya");
        flow.connect(feedback, certificate, "");
        flow.connect(certificate, sync, "");
        flow.connect(sync, access, "");
        flow.connect(access, end, "");
    }

    private static void createCommunicationDiagram(IPackage root) {
        Canvas canvas = canvas(
            root,
            "05 - Chat dan Diskusi",
            "Activity Diagram - Chat dan Diskusi"
        );
        Flow flow = canvas.flow;

        IInitialNode start = flow.initial(220, 35);
        IActivityAction open = flow.action(
            "Pengguna: Membuka chat atau ruang diskusi",
            40, 110
        );
        IActivityAction accessCheck = flow.action(
            "Sistem: Memeriksa akses percakapan",
            40, 200
        );
        IDecisionNode allowed = flow.decision(185, 295, 70);
        IActivityAction denied = flow.action(
            "Sistem: Menolak akses",
            620, 295
        );
        IActivityFinalNode deniedEnd = flow.finalNode(1_080, 310);
        IActivityAction history = flow.action(
            "Sistem: Memuat riwayat pesan",
            40, 400
        );
        IActivityAction compose = flow.action(
            "Pengguna: Menulis pesan",
            40, 490
        );
        IActivityAction save = flow.action(
            "Sistem: Menyimpan pesan",
            40, 580
        );
        IActivityAction deliver = flow.action(
            "Sistem: Mengirim pembaruan real-time atau polling",
            40, 670
        );
        IActivityAction read = flow.action(
            "Pengguna: Menandai pesan terbaca",
            40, 760
        );
        IActivityFinalNode end = flow.finalNode(220, 870);

        flow.connect(start, open, "");
        flow.connect(open, accessCheck, "");
        flow.connect(accessCheck, allowed, "Akses valid?");
        flow.connect(allowed, denied, "Tidak");
        flow.connect(denied, deniedEnd, "");
        flow.connect(allowed, history, "Ya");
        flow.connect(history, compose, "");
        flow.connect(compose, save, "");
        flow.connect(save, deliver, "");
        flow.connect(deliver, read, "");
        flow.connect(read, end, "");
    }

    private static void createTargetDiagram(IPackage root) {
        Canvas canvas = canvas(
            root,
            "06 - Target Harian dan Notifikasi",
            "Activity Diagram - Target Harian dan Notifikasi"
        );
        Flow flow = canvas.flow;

        IInitialNode start = flow.initial(220, 35);
        IActivityAction dashboard = flow.action(
            "Seller: Membuka dashboard",
            40, 110
        );
        IActivityAction progress = flow.action(
            "Sistem: Menghitung progres target hari ini",
            40, 200
        );
        IActivityAction setTarget = flow.action(
            "Seller: Menetapkan atau memperbarui target",
            40, 290
        );
        IActivityAction validate = flow.action(
            "Sistem: Memvalidasi target dan periode",
            40, 380
        );
        IDecisionNode valid = flow.decision(185, 475, 70);
        IActivityAction invalid = flow.action(
            "Sistem: Menampilkan kesalahan target",
            620, 475
        );
        IActivityFinalNode invalidEnd = flow.finalNode(1_080, 490);
        IActivityAction save = flow.action(
            "Sistem: Menyimpan target",
            40, 580
        );
        IActivityAction monitor = flow.action(
            "Sistem: Memantau angka penjualan",
            40, 670
        );
        IDecisionNode achieved = flow.decision(185, 765, 70);
        IActivityAction reminder = flow.action(
            "Sistem: Mengirim pengingat target",
            620, 765
        );
        IActivityFinalNode reminderEnd = flow.finalNode(1_080, 780);
        IActivityAction notify = flow.action(
            "Sistem: Mengirim notifikasi target tercapai",
            40, 870
        );
        IActivityAction openNotification = flow.action(
            "Seller: Membuka notifikasi",
            40, 960
        );
        IActivityAction markRead = flow.action(
            "Seller: Menandai notifikasi terbaca",
            40, 1_050
        );
        IActivityFinalNode end = flow.finalNode(220, 1_160);

        flow.connect(start, dashboard, "");
        flow.connect(dashboard, progress, "");
        flow.connect(progress, setTarget, "");
        flow.connect(setTarget, validate, "");
        flow.connect(validate, valid, "Target valid?");
        flow.connect(valid, invalid, "Tidak");
        flow.connect(invalid, invalidEnd, "");
        flow.connect(valid, save, "Ya");
        flow.connect(save, monitor, "");
        flow.connect(monitor, achieved, "Target tercapai?");
        flow.connect(achieved, reminder, "Tidak");
        flow.connect(reminder, reminderEnd, "");
        flow.connect(achieved, notify, "Ya");
        flow.connect(notify, openNotification, "");
        flow.connect(openNotification, markRead, "");
        flow.connect(markRead, end, "");
    }

    private static Canvas canvas(IPackage root, String packageName, String title) {
        DiagramManager diagramManager = ApplicationManager.instance().getDiagramManager();
        IModelElementFactory factory = IModelElementFactory.instance();

        IPackage modelPackage = factory.createPackage();
        modelPackage.setName(packageName);
        root.addChild(modelPackage);

        IActivity activity = factory.createActivity();
        activity.setName(title);
        modelPackage.addChild(activity);

        IDiagramUIModel diagram =
            diagramManager.createDiagram(DiagramManager.DIAGRAM_TYPE_ACTIVITY_DIAGRAM);
        diagram.setName(title);
        diagram.setGridVisible(false);
        diagram.setShowActivityStateNodeCaption(1);
        modelPackage.addSubDiagram(diagram);

        return new Canvas(
            new Flow(diagramManager, diagram, activity)
        );
    }

    private static final class Canvas {
        private final Flow flow;

        private Canvas(Flow flow) {
            this.flow = flow;
        }
    }

    private static final class Flow {
        private static final int ACTION_WIDTH = 360;
        private static final int ACTION_HEIGHT = 64;

        private final DiagramManager diagramManager;
        private final IDiagramUIModel diagram;
        private final IActivity activity;
        private final IModelElementFactory factory = IModelElementFactory.instance();
        private final Map<IModelElement, IShapeUIModel> shapes = new LinkedHashMap<>();

        private Flow(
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

        private IActivityFinalNode finalNode(int x, int y) {
            IActivityFinalNode model = factory.createActivityFinalNode();
            model.setName("Selesai");
            activity.addActivityFinalNode(model);
            shapes.put(model, shape(model, x, y, 44, 44));
            return model;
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
            connect(from, to, label, new Point[0]);
        }

        private void connect(
            IModelElement from,
            IModelElement to,
            String label,
            Point[] route
        ) {
            IControlFlow controlFlow = factory.createControlFlow();
            controlFlow.setFrom(from);
            controlFlow.setTo(to);
            controlFlow.setName(label);

            IDiagramElement raw = diagramManager.createConnector(
                diagram,
                controlFlow,
                shapes.get(from),
                shapes.get(to),
                route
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
