package com.binusianmarket.classdiagram;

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
import com.vp.plugin.model.IAssociation;
import com.vp.plugin.model.IAssociationEnd;
import com.vp.plugin.model.IAttribute;
import com.vp.plugin.model.IClass;
import com.vp.plugin.model.IDependency;
import com.vp.plugin.model.IModelElement;
import com.vp.plugin.model.IPackage;
import com.vp.plugin.model.IRelationshipEnd;
import com.vp.plugin.model.factory.IModelElementFactory;

import java.awt.Color;
import java.io.File;
import java.util.LinkedHashMap;
import java.util.Map;

/**
 * Creates the main Binusian Market domain class diagram as editable Visual
 * Paradigm UML model elements.
 */
public class ClassDiagramPlugin implements VPPlugin, VPPluginCommandLineSupport {
    private static final Color ACCOUNT_COLOR = new Color(198, 225, 255);
    private static final Color MARKET_COLOR = new Color(204, 242, 214);
    private static final Color TRAINING_COLOR = new Color(255, 230, 190);
    private static final Color COMMUNICATION_COLOR = new Color(230, 214, 250);
    private static final Color TARGET_COLOR = new Color(255, 245, 190);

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
            createClassDiagram(new File(parts[0]));
        } catch (Exception exception) {
            exception.printStackTrace(System.err);
            throw new RuntimeException("Visual Paradigm class diagram import failed", exception);
        }
    }

    private static void createClassDiagram(File outputFile) throws Exception {
        ProjectManager projectManager = ApplicationManager.instance().getProjectManager();
        if (projectManager.getProject() == null) {
            throw new IllegalStateException(
                "Open an empty Visual Paradigm project before invoking the importer."
            );
        }

        DiagramManager diagramManager = ApplicationManager.instance().getDiagramManager();
        IModelElementFactory factory = IModelElementFactory.instance();

        IPackage modelRoot = factory.createPackage();
        modelRoot.setName("Binusian Market - Domain Model");

        IDiagramUIModel diagram =
            diagramManager.createDiagram(DiagramManager.DIAGRAM_TYPE_CLASS_DIAGRAM);
        diagram.setName("Class Diagram - Binusian Market");
        diagram.setGridVisible(false);
        modelRoot.addSubDiagram(diagram);

        ClassCanvas canvas = new ClassCanvas(diagramManager, diagram, modelRoot);

        IClass user = canvas.addClass(
            "User", 40, 40, ACCOUNT_COLOR,
            "+ custom_id : string {PK}",
            "+ name : string",
            "+ email : string",
            "+ password : string",
            "+ role : enum",
            "+ phoneNumber : string",
            "+ email_verified_at : datetime",
            "+ Faculty : string",
            "+ profile_photo_path : string"
        );
        IClass buyer = canvas.addClass(
            "Buyer", 340, 40, ACCOUNT_COLOR,
            "+ BuyerID : string {PK}",
            "+ Username : string",
            "+ Email : string",
            "+ PhoneNumber : string",
            "+ Role : enum",
            "+ created_at : datetime",
            "+ updated_at : datetime"
        );
        IClass seller = canvas.addClass(
            "Seller", 640, 40, ACCOUNT_COLOR,
            "+ SellerID : string {PK}",
            "+ Username : string",
            "+ Email : string",
            "+ PhoneNumber : string",
            "+ Role : enum",
            "+ Certified : boolean",
            "+ certificate_path : string",
            "+ created_at : datetime",
            "+ updated_at : datetime"
        );
        IClass lecturer = canvas.addClass(
            "Lecturer", 940, 40, ACCOUNT_COLOR,
            "+ LecturerID : string {PK}",
            "+ Username : string",
            "+ Email : string",
            "+ PhoneNumber : string",
            "+ Faculty : string",
            "+ created_at : datetime",
            "+ updated_at : datetime"
        );

        IClass lectureMaster = canvas.addClass(
            "LectureMaster", 40, 310, ACCOUNT_COLOR,
            "+ lecture_id : string {PK}",
            "+ username : string",
            "+ faculty : string"
        );
        IClass shop = canvas.addClass(
            "Shop", 340, 310, MARKET_COLOR,
            "+ ShopID : string {PK}",
            "+ Shopname : string",
            "+ SellerID : string {FK}",
            "+ Description : text",
            "+ Logo : string",
            "+ QRISPath : string",
            "+ created_at : datetime",
            "+ updated_at : datetime"
        );
        IClass productCatalog = canvas.addClass(
            "Product_Catalog", 640, 310, MARKET_COLOR,
            "+ ProductID : string {PK}",
            "+ Productname : string",
            "+ ProductDescription : text",
            "+ ProductCategory : string",
            "+ PictureURL : string",
            "+ ShopID : string {FK}",
            "+ created_at : datetime",
            "+ updated_at : datetime"
        );
        IClass productSupply = canvas.addClass(
            "Product_Supply", 940, 310, MARKET_COLOR,
            "+ ProductID : string {PK, FK}",
            "+ ShopID : string {PK, FK}",
            "+ Quantity : integer",
            "+ Price : decimal"
        );

        IClass cart = canvas.addClass(
            "Cart", 40, 560, MARKET_COLOR,
            "+ CartID : string {PK}",
            "+ ProductID : string {FK}",
            "+ Quantity : integer",
            "+ BuyerID : string {FK}",
            "+ created_at : datetime",
            "+ updated_at : datetime"
        );
        IClass transaction = canvas.addClass(
            "Transaction", 340, 560, MARKET_COLOR,
            "+ transactionID : string {PK}",
            "+ order_id : string",
            "+ product_id : string {FK}",
            "+ buyerID : string {FK}",
            "+ SellerID : string {FK}",
            "+ quantity : integer",
            "+ total_price : decimal",
            "+ status : enum",
            "+ payment_proof_path : string",
            "+ payment_proof_uploaded_at : datetime",
            "+ payment_proof_status : enum",
            "+ payment_rejection_reason : text",
            "+ payment_confirmed_by : string",
            "+ payment_confirmed_at : datetime",
            "+ created_at : date"
        );
        IClass dailyTarget = canvas.addClass(
            "SellerDailyTarget", 640, 560, TARGET_COLOR,
            "+ id : bigint {PK}",
            "+ seller_id : string {FK}",
            "+ type : enum",
            "+ target_value : integer",
            "+ reminder_enabled : boolean",
            "+ last_reminded_on : date",
            "+ last_celebrated_on : date"
        );
        IClass training = canvas.addClass(
            "Training", 940, 560, TRAINING_COLOR,
            "+ TrainingID : string {PK}",
            "+ LecturerID : string {FK}",
            "+ Topic : string",
            "+ Faculty : string",
            "+ Schedule : datetime",
            "+ Locations : string",
            "+ Description : text",
            "+ session_status : enum",
            "+ closed_at : datetime"
        );

        IClass register = canvas.addClass(
            "Register", 40, 910, TRAINING_COLOR,
            "+ TrainingID : string {PK, FK}",
            "+ SellerID : string {PK, FK}",
            "+ attendance_status : enum",
            "+ attended_at : datetime",
            "+ marked_by : string",
            "+ marked_at : datetime"
        );
        IClass conversation = canvas.addClass(
            "Conversation", 340, 910, COMMUNICATION_COLOR,
            "+ id : bigint {PK}",
            "+ type : enum",
            "+ participant_one : string {FK}",
            "+ participant_two : string {FK}",
            "+ order_id : string",
            "+ last_message_at : datetime"
        );
        IClass message = canvas.addClass(
            "Message", 640, 910, COMMUNICATION_COLOR,
            "+ id : bigint {PK}",
            "+ conversation_id : bigint {FK}",
            "+ sender_id : string {FK}",
            "+ body : text",
            "+ read_at : datetime"
        );
        IClass discussionRoom = canvas.addClass(
            "DiscussionRoom", 940, 910, COMMUNICATION_COLOR,
            "+ id : bigint {PK}",
            "+ title : string",
            "+ category : string",
            "+ description : text",
            "+ creator_id : string {FK}",
            "+ last_message_at : datetime"
        );

        IClass roomMember = canvas.addClass(
            "DiscussionRoomMember", 340, 1_140, COMMUNICATION_COLOR,
            "+ id : bigint {PK}",
            "+ room_id : bigint {FK}",
            "+ user_id : string {FK}",
            "+ last_read_message_id : bigint"
        );
        IClass discussionMessage = canvas.addClass(
            "DiscussionMessage", 640, 1_140, COMMUNICATION_COLOR,
            "+ id : bigint {PK}",
            "+ room_id : bigint {FK}",
            "+ sender_id : string {FK}",
            "+ body : text",
            "+ created_at : datetime",
            "+ updated_at : datetime"
        );

        canvas.association(user, buyer, "memiliki profil", "1", "0..1");
        canvas.association(user, seller, "memiliki profil", "1", "0..1");
        canvas.association(user, lecturer, "memiliki profil", "1", "0..1");
        canvas.dependency(lecturer, lectureMaster, "memvalidasi data dosen");

        canvas.association(seller, shop, "memiliki", "1", "0..*");
        canvas.association(shop, productCatalog, "menampilkan", "1", "0..*");
        canvas.association(productCatalog, productSupply, "menyediakan", "1", "0..*");
        canvas.association(shop, productSupply, "menyimpan stok", "1", "0..*");

        canvas.association(buyer, cart, "memiliki", "1", "0..*");
        canvas.association(productCatalog, cart, "ditambahkan", "1", "0..*");
        canvas.association(buyer, transaction, "melakukan", "1", "0..*");
        canvas.association(seller, transaction, "menerima", "1", "0..*");
        canvas.association(productCatalog, transaction, "tercatat dalam", "1", "0..*");
        canvas.association(seller, dailyTarget, "menetapkan", "1", "0..1");

        canvas.association(lecturer, training, "mengelola", "1", "0..*");
        canvas.association(training, register, "memiliki peserta", "1", "0..*");
        canvas.association(seller, register, "mendaftar", "1", "0..*");

        canvas.association(user, conversation, "participant_one", "1", "0..*");
        canvas.association(user, conversation, "participant_two", "1", "0..*");
        canvas.association(conversation, message, "berisi", "1", "0..*");
        canvas.association(user, message, "mengirim", "1", "0..*");

        canvas.association(user, discussionRoom, "membuat", "1", "0..*");
        canvas.association(discussionRoom, roomMember, "memiliki anggota", "1", "0..*");
        canvas.association(user, roomMember, "bergabung", "1", "0..*");
        canvas.association(discussionRoom, discussionMessage, "berisi", "1", "0..*");
        canvas.association(user, discussionMessage, "mengirim", "1", "0..*");

        File parent = outputFile.getParentFile();
        if (parent != null && !parent.isDirectory() && !parent.mkdirs()) {
            throw new IllegalStateException("Cannot create output directory: " + parent);
        }
        if (!projectManager.saveProjectAs(outputFile)) {
            throw new IllegalStateException(
                "Visual Paradigm failed to save project: " + outputFile
            );
        }

        System.out.println("Saved class diagram: " + outputFile.getAbsolutePath());
    }

    private static final class ClassCanvas {
        private static final int CLASS_WIDTH = 270;
        private static final int LINE_HEIGHT = 18;
        private static final int HEADER_AND_PADDING = 58;

        private final DiagramManager diagramManager;
        private final IDiagramUIModel diagram;
        private final IPackage modelPackage;
        private final IModelElementFactory factory = IModelElementFactory.instance();
        private final Map<String, IClass> classes = new LinkedHashMap<>();
        private final Map<IModelElement, IShapeUIModel> shapes = new LinkedHashMap<>();

        private ClassCanvas(
            DiagramManager diagramManager,
            IDiagramUIModel diagram,
            IPackage modelPackage
        ) {
            this.diagramManager = diagramManager;
            this.diagram = diagram;
            this.modelPackage = modelPackage;
        }

        private IClass addClass(
            String name,
            int x,
            int y,
            Color color,
            String... attributes
        ) {
            IClass model = factory.createClass();
            model.setName(name);
            model.addStereotype("Eloquent Model");
            modelPackage.addChild(model);

            for (String attributeText : attributes) {
                IAttribute attribute = model.createAttribute();
                attribute.setName(
                    attributeText.startsWith("+ ")
                        ? attributeText.substring(2)
                        : attributeText
                );
                attribute.setVisibility(IAttribute.VISIBILITY_PUBLIC);
                model.addAttribute(attribute);
            }

            IDiagramElement raw = diagramManager.createDiagramElement(diagram, model);
            if (!(raw instanceof IShapeUIModel)) {
                throw new IllegalStateException(
                    "Visual Paradigm did not create a class shape for " + name
                );
            }
            IShapeUIModel shape = (IShapeUIModel) raw;
            int height = HEADER_AND_PADDING + attributes.length * LINE_HEIGHT;
            shape.setBounds(x, y, CLASS_WIDTH, height);
            shape.setBackground(color);
            shape.setForeground(Color.BLACK);
            shape.setRequestResetCaption(true);

            classes.put(name, model);
            shapes.put(model, shape);
            return model;
        }

        private void association(
            IClass from,
            IClass to,
            String name,
            String fromMultiplicity,
            String toMultiplicity
        ) {
            IAssociation association = factory.createAssociation();
            association.setFrom(from);
            association.setTo(to);
            association.setName(name);

            IRelationshipEnd fromEnd = association.getFromEnd();
            IRelationshipEnd toEnd = association.getToEnd();
            if (fromEnd instanceof IAssociationEnd) {
                ((IAssociationEnd) fromEnd).setMultiplicity(fromMultiplicity);
            }
            if (toEnd instanceof IAssociationEnd) {
                ((IAssociationEnd) toEnd).setMultiplicity(toMultiplicity);
            }

            createConnector(association, from, to);
        }

        private void dependency(IClass from, IClass to, String name) {
            IDependency dependency = factory.createDependency();
            dependency.setFrom(from);
            dependency.setTo(to);
            dependency.setName(name);
            createConnector(dependency, from, to);
        }

        private void createConnector(
            IModelElement relationship,
            IClass from,
            IClass to
        ) {
            IDiagramElement raw = diagramManager.createConnector(
                diagram,
                relationship,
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
