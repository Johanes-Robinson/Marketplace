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
import com.vp.plugin.diagram.shape.ITextBoxUIModel;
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
import java.util.ArrayList;
import java.util.LinkedHashMap;
import java.util.List;
import java.util.Map;

/**
 * Headless Visual Paradigm plug-in that creates the Binusian Market purchase
 * activity diagram as editable UML model elements.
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
            if (parts.length < 1) {
                throw new IllegalArgumentException("Expected pluginargs: OUTPUT_VPP|TITLE");
            }

            File outputFile = new File(parts[0]);
            String title = parts.length >= 2 && !parts[1].isBlank()
                ? parts[1].trim()
                : "Activity Diagram - Alur Pembelian Produk";
            createDiagram(outputFile, title);
        } catch (Exception exception) {
            exception.printStackTrace(System.err);
            throw new RuntimeException("Visual Paradigm activity import failed", exception);
        }
    }

    private static void createDiagram(File outputFile, String title) throws Exception {
        ProjectManager projectManager = ApplicationManager.instance().getProjectManager();
        if (projectManager.getProject() == null) {
            throw new IllegalStateException(
                "Open an empty Visual Paradigm project before invoking the importer."
            );
        }

        DiagramManager diagramManager = ApplicationManager.instance().getDiagramManager();
        IModelElementFactory factory = IModelElementFactory.instance();

        IPackage modelRoot = factory.createPackage();
        modelRoot.setName("Activity Diagrams");

        IActivity activity = factory.createActivity();
        activity.setName(title);
        modelRoot.addChild(activity);

        IDiagramUIModel diagram =
            diagramManager.createDiagram(DiagramManager.DIAGRAM_TYPE_ACTIVITY_DIAGRAM);
        diagram.setName(title);
        diagram.setGridVisible(false);
        diagram.setShowActivityStateNodeCaption(1);
        modelRoot.addSubDiagram(diagram);

        FlowBuilder flow = new FlowBuilder(diagramManager, diagram, activity);

        IInitialNode start = flow.initial("Mulai", 40, 40);
        IActivityAction browse = flow.action(
            "Pembeli: Membuka katalog dan mencari produk",
            40, 130
        );
        IActivityAction selectProduct = flow.action(
            "Pembeli: Membuka detail dan menambahkan produk ke keranjang",
            40, 220
        );
        IActivityAction openCart = flow.action(
            "Pembeli: Membuka keranjang dan memilih checkout",
            40, 310
        );
        IDecisionNode cartDecision = flow.decision(
            "Keranjang berisi produk?",
            40, 405, 70
        );

        IActivityAction emptyCart = flow.action(
            "Sistem: Menampilkan pesan keranjang kosong",
            520, 405
        );
        IActivityFinalNode emptyEnd = flow.finalNode(
            "Selesai",
            1_210, 420
        );

        IActivityAction submitCheckout = flow.action(
            "Pembeli: Mengisi data pengiriman dan mengajukan checkout",
            40, 510
        );
        IActivityAction validateStock = flow.action(
            "Sistem: Memvalidasi stok setiap produk",
            40, 600
        );
        IDecisionNode stockDecision = flow.decision(
            "Stok mencukupi?",
            40, 695, 70
        );

        IActivityAction stockError = flow.action(
            "Sistem: Menampilkan stok tidak mencukupi",
            580, 695
        );
        IActivityAction adjustCart = flow.action(
            "Pembeli: Mengubah jumlah atau menghapus item",
            580, 785
        );

        IActivityAction createOrder = flow.action(
            "Sistem: Membuat pesanan dan mengurangi stok",
            40, 800
        );
        IActivityAction clearCart = flow.action(
            "Sistem: Mengosongkan keranjang dan memberi notifikasi seller",
            40, 890
        );
        IActivityAction showPayment = flow.action(
            "Pembeli: Membuka halaman pembayaran QRIS",
            40, 980
        );
        IActivityAction uploadProof = flow.action(
            "Pembeli: Mengunggah bukti transfer",
            40, 1_070
        );
        IActivityAction saveProof = flow.action(
            "Sistem: Menyimpan bukti dan memberi notifikasi seller",
            40, 1_160
        );
        IActivityAction reviewProof = flow.action(
            "Seller: Memeriksa bukti pembayaran",
            40, 1_250
        );
        IDecisionNode proofDecision = flow.decision(
            "Bukti pembayaran valid?",
            40, 1_345, 70
        );

        IActivityAction rejectProof = flow.action(
            "Seller: Menolak bukti dan mengisi alasan",
            620, 1_345
        );
        IActivityAction notifyRejected = flow.action(
            "Sistem: Mengirim notifikasi penolakan ke pembeli",
            620, 1_435
        );

        IActivityAction approveProof = flow.action(
            "Seller: Menyetujui pembayaran",
            40, 1_450
        );
        IActivityAction completeOrder = flow.action(
            "Sistem: Menandai pesanan selesai dan memberi notifikasi",
            40, 1_540
        );
        IActivityFinalNode end = flow.finalNode(
            "Selesai",
            875, 1_555
        );

        flow.connect(start, browse, "");
        flow.connect(browse, selectProduct, "");
        flow.connect(selectProduct, openCart, "");
        flow.connect(openCart, cartDecision, "");
        flow.connect(cartDecision, emptyCart, "Tidak");
        flow.connect(emptyCart, emptyEnd, "");
        flow.connect(cartDecision, submitCheckout, "Ya");
        flow.connect(submitCheckout, validateStock, "");
        flow.connect(validateStock, stockDecision, "");
        flow.connect(stockDecision, stockError, "Tidak");
        flow.connect(stockError, adjustCart, "");
        flow.connect(adjustCart, cartDecision, "", new Point[] {
            new Point(910, 825),
            new Point(1_070, 825),
            new Point(1_070, 440),
            new Point(120, 440),
        });
        flow.connect(stockDecision, createOrder, "Ya");
        flow.connect(createOrder, clearCart, "");
        flow.connect(clearCart, showPayment, "");
        flow.connect(showPayment, uploadProof, "");
        flow.connect(uploadProof, saveProof, "");
        flow.connect(saveProof, reviewProof, "");
        flow.connect(reviewProof, proofDecision, "");
        flow.connect(proofDecision, rejectProof, "Tidak");
        flow.connect(rejectProof, notifyRejected, "");
        flow.connect(notifyRejected, uploadProof, "", new Point[] {
            new Point(950, 1_475),
            new Point(1_070, 1_475),
            new Point(1_070, 1_110),
            new Point(400, 1_110),
        });
        flow.connect(proofDecision, approveProof, "Ya");
        flow.connect(approveProof, completeOrder, "");
        flow.connect(completeOrder, end, "");

        File parent = outputFile.getParentFile();
        if (parent != null && !parent.isDirectory() && !parent.mkdirs()) {
            throw new IllegalStateException("Cannot create output directory: " + parent);
        }
        if (!projectManager.saveProjectAs(outputFile)) {
            throw new IllegalStateException(
                "Visual Paradigm failed to save project: " + outputFile
            );
        }

        System.out.println("Saved activity diagram: " + outputFile.getAbsolutePath());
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

        private IInitialNode initial(String name, int x, int y) {
            IInitialNode model = factory.createInitialNode();
            model.setName(name);
            activity.addInitialNode(model);
            shapes.put(model, shape(model, x, y, 34, 34));
            return model;
        }

        private IActivityAction action(String name, int x, int y) {
            IActivityAction model = factory.createActivityAction();
            model.setName(name);
            activity.addActivityAction(model);
            shapes.put(
                model,
                shape(model, x, y, ACTION_WIDTH, ACTION_HEIGHT)
            );
            return model;
        }

        private IDecisionNode decision(String name, int x, int y, int size) {
            IDecisionNode model = factory.createDecisionNode();
            model.setName(name);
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
            if (width > 70) {
                IDiagramElement rawText =
                    diagramManager.createDiagramElement(diagram, "TextBox");
                if (rawText instanceof ITextBoxUIModel) {
                    ITextBoxUIModel textBox = (ITextBoxUIModel) rawText;
                    textBox.setPlainText(model.getName());
                    textBox.setBounds(x + 12, y + 8, width - 24, height - 16);
                }
            }
            return shape;
        }

        private void connect(
            IModelElement from,
            IModelElement to,
            String label
        ) {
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
