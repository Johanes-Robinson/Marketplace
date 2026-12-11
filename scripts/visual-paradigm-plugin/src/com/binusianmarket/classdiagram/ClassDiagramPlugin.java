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
import com.vp.plugin.model.IGeneralization;
import com.vp.plugin.model.IModelElement;
import com.vp.plugin.model.IOperation;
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
        modelRoot.setName("Binusian Market - Application Class Diagrams");

        createApplicationArchitectureDiagram(modelRoot);

        File parent = outputFile.getParentFile();
        if (parent != null && !parent.isDirectory() && !parent.mkdirs()) {
            throw new IllegalStateException("Cannot create output directory: " + parent);
        }
        if (!projectManager.saveProjectAs(outputFile)) {
            throw new IllegalStateException(
                "Visual Paradigm failed to save project: " + outputFile
            );
        }
        System.out.println("Saved class diagrams: " + outputFile.getAbsolutePath());
    }

    private static void createApplicationArchitectureDiagram(IPackage modelRoot) {
        DiagramManager diagramManager = ApplicationManager.instance().getDiagramManager();
        IDiagramUIModel diagram =
            diagramManager.createDiagram(DiagramManager.DIAGRAM_TYPE_CLASS_DIAGRAM);
        diagram.setName("Class Diagram - Binusian Market");
        diagram.setGridVisible(false);
        modelRoot.addSubDiagram(diagram);

        ClassCanvas canvas = new ClassCanvas(diagramManager, diagram, modelRoot);
        Color controllerColor = new Color(198, 225, 255);
        Color requestColor = new Color(255, 224, 178);
        Color middlewareColor = new Color(255, 245, 157);
        Color supportColor = new Color(204, 242, 214);
        Color eventColor = new Color(230, 214, 250);
        Color notificationColor = new Color(255, 204, 213);
        Color modelColor = new Color(232, 232, 232);

        IClass baseController = canvas.methodClass(
            "Controller", 40, 40, controllerColor, "Controller", true
        );
        IClass authenticatedSession = canvas.methodClass(
            "AuthenticatedSessionController", 40, 190, controllerColor, "Controller",
            "create()", "store()", "destroy()"
        );
        IClass confirmablePassword = canvas.methodClass(
            "ConfirmablePasswordController", 320, 190, controllerColor, "Controller",
            "show()", "store()"
        );
        IClass emailNotification = canvas.methodClass(
            "EmailVerificationNotificationController", 600, 190, controllerColor, "Controller",
            "store()"
        );
        IClass emailPrompt = canvas.methodClass(
            "EmailVerificationPromptController", 880, 190, controllerColor, "Controller",
            "__invoke()"
        );
        IClass login = canvas.methodClass(
            "LoginController", 40, 320, controllerColor, "Controller",
            "showLoginForm()", "login()", "authenticated()",
            "showForgotPasswordForm()", "showRegistrationForm()"
        );
        IClass newPassword = canvas.methodClass(
            "NewPasswordController", 320, 320, controllerColor, "Controller",
            "create()", "store()"
        );
        IClass password = canvas.methodClass(
            "PasswordController", 600, 320, controllerColor, "Controller",
            "update()"
        );
        IClass resetLink = canvas.methodClass(
            "PasswordResetLinkController", 880, 320, controllerColor, "Controller",
            "create()", "store()"
        );
        IClass registeredUser = canvas.methodClass(
            "RegisteredUserController", 40, 450, controllerColor, "Controller",
            "create()", "store()"
        );
        IClass verifyEmail = canvas.methodClass(
            "VerifyEmailController", 320, 450, controllerColor, "Controller",
            "__invoke()"
        );
        IClass home = canvas.methodClass(
            "HomeController", 600, 450, controllerColor, "Controller",
            "index()"
        );
        IClass mediaController = canvas.methodClass(
            "MediaController", 880, 450, controllerColor, "Controller",
            "show()"
        );
        IClass profile = canvas.methodClass(
            "App\\Http\\Controllers\\ProfileController", 1_160, 190, controllerColor, "Controller",
            "edit()", "update()", "destroy()"
        );
        IClass customerPage = canvas.methodClass(
            "App\\Http\\Controllers\\Page\\Customer_DashboardController", 1_160, 320, controllerColor, "Page Controller"
        );

        IClass cart = canvas.methodClass(
            "CartController", 40, 580, controllerColor, "Object Controller",
            "index()", "addToCart()", "update()", "remove()"
        );
        IClass customer = canvas.methodClass(
            "CustomerController", 320, 580, controllerColor, "Object Controller",
            "index()", "searchSuggestions()", "products()",
            "showProduct()", "markNotificationsAsRead()"
        );
        IClass productCatalog = canvas.methodClass(
            "Product_catalogController", 600, 580, controllerColor, "Object Controller",
            "store()", "update()"
        );
        IClass shop = canvas.methodClass(
            "ShopController", 880, 580, controllerColor, "Object Controller",
            "index()", "store()", "edit()", "update()"
        );
        IClass seller = canvas.methodClass(
            "SellerController", 1_160, 580, controllerColor, "Object Controller",
            "index()", "profile()", "editProfile()", "updateProfile()",
            "payments()"
        );
        IClass chat = canvas.methodClass(
            "ChatController", 40, 710, controllerColor, "Object Controller",
            "index()", "start()", "show()", "store()", "fetch()"
        );
        IClass discussion = canvas.methodClass(
            "DiscussionController", 320, 710, controllerColor, "Object Controller",
            "index()", "store()", "show()", "storeMessage()",
            "fetch()", "leave()", "destroy()"
        );
        IClass lecturer = canvas.methodClass(
            "LecturerController", 600, 710, controllerColor, "Object Controller",
            "index()", "profile()", "editProfile()", "updateProfile()",
            "storeTraining()", "markAttendance()", "closeTraining()",
            "updateTraining()", "downloadCertificate()"
        );
        IClass sellerTarget = canvas.methodClass(
            "SellerTargetController", 880, 710, controllerColor, "Object Controller",
            "index()", "update()"
        );
        IClass trainingController = canvas.methodClass(
            "TrainingController", 1_160, 710, controllerColor, "Object Controller",
            "index()", "show()", "register()", "learn()", "progress()"
        );
        IClass registerController = canvas.methodClass(
            "RegisterController", 40, 840, controllerColor, "Object Controller",
            "store()"
        );
        IClass objectProfile = canvas.methodClass(
            "App\\Http\\Controllers\\Object\\ProfileController", 320, 840, controllerColor, "Object Controller",
            "edit()", "update()", "destroy()"
        );
        IClass transaction = canvas.methodClass(
            "TransactionController", 600, 840, controllerColor, "Object Controller",
            "checkout()", "process()", "payment()", "paymentStatus()",
            "finishPayment()", "reviewPayment()", "paymentProof()"
        );

        IClass loginRequest = canvas.methodClass(
            "LoginRequest", 1_440, 190, requestColor, "Form Request",
            "authorize()", "rules()", "authenticate()", "throttleKey()"
        );
        IClass profileRequest = canvas.methodClass(
            "ProfileUpdateRequest", 1_720, 190, requestColor, "Form Request",
            "rules()"
        );
        IClass roleMiddleware = canvas.methodClass(
            "EnsureUserRole", 1_440, 320, middlewareColor, "Middleware",
            "handle()"
        );
        IClass certifiedMiddleware = canvas.methodClass(
            "EnsureSellerIsCertified", 1_720, 320, middlewareColor, "Middleware",
            "handle()"
        );
        IClass media = canvas.methodClass(
            "Media", 1_440, 450, supportColor, "Support"
        );
        IClass notifier = canvas.methodClass(
            "Notifier", 1_720, 450, supportColor, "Support"
        );
        IClass progress = canvas.methodClass(
            "TrainingProgress", 1_440, 580, supportColor, "Support"
        );
        IClass messageSent = canvas.methodClass(
            "MessageSent", 1_720, 580, eventColor, "Event",
            "broadcastOn()", "broadcastAs()", "broadcastWith()"
        );
        IClass discussionMessageSent = canvas.methodClass(
            "DiscussionMessageSent", 1_440, 710, eventColor, "Event",
            "broadcastOn()", "broadcastAs()", "broadcastWith()"
        );
        IClass resetNotification = canvas.methodClass(
            "ResetPasswordNotification", 1_720, 710, notificationColor, "Notification",
            "buildMailMessage()"
        );
        IClass verifyNotification = canvas.methodClass(
            "VerifyEmailNotification", 1_440, 840, notificationColor, "Notification",
            "buildMailMessage()"
        );
        IClass provider = canvas.methodClass(
            "AppServiceProvider", 1_720, 840, eventColor, "Provider",
            "register()", "boot()"
        );
        IClass appLayout = canvas.methodClass(
            "AppLayout", 1_440, 970, controllerColor, "View Component",
            "render()"
        );
        IClass guestLayout = canvas.methodClass(
            "GuestLayout", 1_720, 970, controllerColor, "View Component",
            "render()"
        );

        IClass user = canvas.compactClass("User", 40, 1_100, modelColor, "Model");
        IClass buyer = canvas.compactClass("Buyer", 300, 1_100, modelColor, "Model");
        IClass sellerModel = canvas.compactClass("Seller", 560, 1_100, modelColor, "Model");
        IClass lecturerModel = canvas.compactClass("Lecturer", 820, 1_100, modelColor, "Model");
        IClass lectureMaster = canvas.compactClass("LectureMaster", 1_080, 1_100, modelColor, "Model");
        IClass shopModel = canvas.compactClass("Shop", 1_340, 1_100, modelColor, "Model");
        IClass productCatalogModel = canvas.compactClass("Product_Catalog", 1_600, 1_100, modelColor, "Model");
        IClass productSupply = canvas.compactClass("Product_Supply", 40, 1_230, modelColor, "Model");
        IClass cartModel = canvas.compactClass("Cart", 300, 1_230, modelColor, "Model");
        IClass transactionModel = canvas.compactClass("Transaction", 560, 1_230, modelColor, "Model");
        IClass dailyTarget = canvas.compactClass("SellerDailyTarget", 820, 1_230, modelColor, "Model");
        IClass trainingModel = canvas.compactClass("Training", 1_080, 1_230, modelColor, "Model");
        IClass register = canvas.compactClass("Register", 1_340, 1_230, modelColor, "Model");
        IClass conversation = canvas.compactClass("Conversation", 1_600, 1_230, modelColor, "Model");
        IClass message = canvas.compactClass("Message", 40, 1_360, modelColor, "Model");
        IClass discussionRoom = canvas.compactClass("DiscussionRoom", 300, 1_360, modelColor, "Model");
        IClass roomMember = canvas.compactClass("DiscussionRoomMember", 560, 1_360, modelColor, "Model");
        IClass discussionMessage = canvas.compactClass("DiscussionMessage", 820, 1_360, modelColor, "Model");

        canvas.generalization(authenticatedSession, baseController);
        canvas.generalization(confirmablePassword, baseController);
        canvas.generalization(emailNotification, baseController);
        canvas.generalization(emailPrompt, baseController);
        canvas.generalization(login, baseController);
        canvas.generalization(newPassword, baseController);
        canvas.generalization(password, baseController);
        canvas.generalization(resetLink, baseController);
        canvas.generalization(registeredUser, baseController);
        canvas.generalization(verifyEmail, baseController);
        canvas.generalization(home, baseController);
        canvas.generalization(mediaController, baseController);
        canvas.generalization(profile, baseController);
        canvas.generalization(cart, baseController);
        canvas.generalization(customer, baseController);
        canvas.generalization(productCatalog, baseController);
        canvas.generalization(shop, baseController);
        canvas.generalization(seller, baseController);
        canvas.generalization(chat, baseController);
        canvas.generalization(discussion, baseController);
        canvas.generalization(lecturer, baseController);
        canvas.generalization(sellerTarget, baseController);
        canvas.generalization(trainingController, baseController);
        canvas.generalization(registerController, baseController);
        canvas.generalization(objectProfile, baseController);
        canvas.generalization(transaction, baseController);
        canvas.generalization(customerPage, customer);

        canvas.dependency(authenticatedSession, loginRequest, "uses");
        canvas.dependency(profile, profileRequest, "uses");
        canvas.dependency(objectProfile, profileRequest, "uses");
        canvas.dependency(mediaController, media, "uses");
        canvas.dependency(registeredUser, user, "creates");
        canvas.dependency(registeredUser, buyer, "creates");
        canvas.dependency(registeredUser, sellerModel, "creates");
        canvas.dependency(registeredUser, lecturerModel, "creates");
        canvas.dependency(login, user, "uses");
        canvas.dependency(login, buyer, "uses");
        canvas.dependency(cart, cartModel, "uses");
        canvas.dependency(customer, conversation, "uses");
        canvas.dependency(customer, productCatalogModel, "uses");
        canvas.dependency(productCatalog, media, "uses");
        canvas.dependency(productCatalog, productCatalogModel, "uses");
        canvas.dependency(shop, trainingController, "delegates");
        canvas.dependency(shop, progress, "uses");
        canvas.dependency(seller, conversation, "uses");
        canvas.dependency(seller, discussionMessage, "uses");
        canvas.dependency(seller, dailyTarget, "uses");
        canvas.dependency(seller, notifier, "uses");
        canvas.dependency(seller, progress, "uses");
        canvas.dependency(chat, conversation, "uses");
        canvas.dependency(chat, message, "uses");
        canvas.dependency(chat, messageSent, "broadcasts");
        canvas.dependency(chat, notifier, "uses");
        canvas.dependency(discussion, discussionRoom, "uses");
        canvas.dependency(discussion, roomMember, "uses");
        canvas.dependency(discussion, discussionMessage, "uses");
        canvas.dependency(discussion, discussionMessageSent, "broadcasts");
        canvas.dependency(discussion, notifier, "uses");
        canvas.dependency(lecturer, conversation, "uses");
        canvas.dependency(lecturer, notifier, "uses");
        canvas.dependency(lecturer, progress, "uses");
        canvas.dependency(lecturer, trainingModel, "uses");
        canvas.dependency(sellerTarget, dailyTarget, "uses");
        canvas.dependency(trainingController, notifier, "uses");
        canvas.dependency(trainingController, progress, "uses");
        canvas.dependency(trainingController, trainingModel, "uses");
        canvas.dependency(transaction, notifier, "uses");
        canvas.dependency(transaction, transactionModel, "uses");
        canvas.dependency(certifiedMiddleware, progress, "uses");
        canvas.dependency(notifier, user, "notifies");
        canvas.dependency(messageSent, message, "broadcasts");
        canvas.dependency(discussionMessageSent, discussionMessage, "broadcasts");
        canvas.dependency(user, resetNotification, "sends");
        canvas.dependency(user, verifyNotification, "sends");

        canvas.association(user, buyer, "profil", "1", "0..1");
        canvas.association(user, sellerModel, "profil", "1", "0..1");
        canvas.association(user, lecturerModel, "profil", "1", "0..1");
        canvas.association(sellerModel, shopModel, "memiliki", "1", "0..*");
        canvas.association(shopModel, productCatalogModel, "menampilkan", "1", "0..*");
        canvas.association(productCatalogModel, productSupply, "stok", "1", "0..*");
        canvas.association(buyer, cartModel, "keranjang", "1", "0..*");
        canvas.association(productCatalogModel, cartModel, "ditambahkan", "1", "0..*");
        canvas.association(buyer, transactionModel, "membeli", "1", "0..*");
        canvas.association(sellerModel, transactionModel, "menerima", "1", "0..*");
        canvas.association(productCatalogModel, transactionModel, "tercatat", "1", "0..*");
        canvas.association(sellerModel, dailyTarget, "target", "1", "0..1");
        canvas.association(lecturerModel, trainingModel, "mengelola", "1", "0..*");
        canvas.association(trainingModel, register, "peserta", "1", "0..*");
        canvas.association(sellerModel, register, "mendaftar", "1", "0..*");
        canvas.association(user, conversation, "chat", "1", "0..*");
        canvas.association(conversation, message, "berisi", "1", "0..*");
        canvas.association(user, message, "mengirim", "1", "0..*");
        canvas.association(user, discussionRoom, "membuat", "1", "0..*");
        canvas.association(discussionRoom, roomMember, "anggota", "1", "0..*");
        canvas.association(user, roomMember, "bergabung", "1", "0..*");
        canvas.association(discussionRoom, discussionMessage, "berisi", "1", "0..*");
        canvas.association(user, discussionMessage, "mengirim", "1", "0..*");

        canvas.dependency(appLayout, baseController, "presentation");
        canvas.dependency(guestLayout, baseController, "presentation");
    }

    private static void createAuthClassDiagram(IPackage modelRoot) {
        ClassCanvas canvas = classCanvas(modelRoot, "Class Diagram - Authentication and Profile");
        Color c = new Color(198, 225, 255);
        Color r = new Color(255, 224, 178);
        Color m = new Color(255, 245, 157);
        Color n = new Color(255, 204, 213);
        Color model = new Color(232, 232, 232);

        IClass base = canvas.methodClass("Controller", 40, 40, c, "Controller", true);
        IClass session = canvas.methodClass("AuthenticatedSessionController", 360, 40, c, "Auth Controller", "create()", "store()", "destroy()");
        IClass confirm = canvas.methodClass("ConfirmablePasswordController", 680, 40, c, "Auth Controller", "show()", "store()");
        IClass prompt = canvas.methodClass("EmailVerificationPromptController", 1_000, 40, c, "Auth Controller", "__invoke()");
        IClass notification = canvas.methodClass("EmailVerificationNotificationController", 40, 210, c, "Auth Controller", "store()");
        IClass login = canvas.methodClass("LoginController", 360, 210, c, "Auth Controller", "showLoginForm()", "login()", "authenticated()", "showForgotPasswordForm()", "showRegistrationForm()");
        IClass newPassword = canvas.methodClass("NewPasswordController", 680, 210, c, "Auth Controller", "create()", "store()");
        IClass password = canvas.methodClass("PasswordController", 1_000, 210, c, "Auth Controller", "update()");
        IClass reset = canvas.methodClass("PasswordResetLinkController", 40, 390, c, "Auth Controller", "create()", "store()");
        IClass registered = canvas.methodClass("RegisteredUserController", 360, 390, c, "Auth Controller", "create()", "store()");
        IClass verify = canvas.methodClass("VerifyEmailController", 680, 390, c, "Auth Controller", "__invoke()");
        IClass profile = canvas.methodClass("App\\Http\\Controllers\\ProfileController", 1_000, 390, c, "Profile Controller", "edit()", "update()", "destroy()");
        IClass objectProfile = canvas.methodClass("App\\Http\\Controllers\\Object\\ProfileController", 40, 570, c, "Profile Controller", "edit()", "update()", "destroy()");
        IClass home = canvas.methodClass("HomeController", 360, 570, c, "Web Controller", "index()");
        IClass page = canvas.methodClass("App\\Http\\Controllers\\Page\\Customer_DashboardController", 680, 570, c, "Page Controller");

        IClass loginRequest = canvas.methodClass("LoginRequest", 1_000, 570, r, "Form Request", "authorize()", "rules()", "authenticate()", "throttleKey()");
        IClass profileRequest = canvas.methodClass("ProfileUpdateRequest", 40, 750, r, "Form Request", "rules()");
        IClass role = canvas.methodClass("EnsureUserRole", 360, 750, m, "Middleware", "handle()");
        IClass resetMail = canvas.methodClass("ResetPasswordNotification", 680, 750, n, "Notification", "buildMailMessage()");
        IClass verifyMail = canvas.methodClass("VerifyEmailNotification", 1_000, 750, n, "Notification", "buildMailMessage()");

        IClass user = canvas.compactClass("User", 40, 930, model, "Model");
        IClass buyer = canvas.compactClass("Buyer", 300, 930, model, "Model");
        IClass seller = canvas.compactClass("Seller", 560, 930, model, "Model");
        IClass lecturer = canvas.compactClass("Lecturer", 820, 930, model, "Model");
        IClass master = canvas.compactClass("LectureMaster", 1_080, 930, model, "Model");

        canvas.generalization(session, base);
        canvas.generalization(confirm, base);
        canvas.generalization(prompt, base);
        canvas.generalization(notification, base);
        canvas.generalization(login, base);
        canvas.generalization(newPassword, base);
        canvas.generalization(password, base);
        canvas.generalization(reset, base);
        canvas.generalization(registered, base);
        canvas.generalization(verify, base);
        canvas.generalization(profile, base);
        canvas.generalization(objectProfile, base);
        canvas.generalization(home, base);
        canvas.generalization(page, home);
        canvas.dependency(session, loginRequest, "uses");
        canvas.dependency(profile, profileRequest, "uses");
        canvas.dependency(objectProfile, profileRequest, "uses");
        canvas.dependency(registered, user, "creates");
        canvas.dependency(registered, buyer, "creates");
        canvas.dependency(registered, seller, "creates");
        canvas.dependency(registered, lecturer, "creates");
        canvas.dependency(lecturer, master, "validates");
        canvas.dependency(login, user, "uses");
        canvas.dependency(user, resetMail, "sends");
        canvas.dependency(user, verifyMail, "sends");
    }

    private static void createMarketplaceClassDiagram(IPackage modelRoot) {
        ClassCanvas canvas = classCanvas(modelRoot, "Class Diagram - Marketplace and Seller");
        Color c = new Color(198, 225, 255);
        Color s = new Color(204, 242, 214);
        Color model = new Color(232, 232, 232);

        IClass base = canvas.methodClass("Controller", 40, 40, c, "Controller", true);
        IClass home = canvas.methodClass("HomeController", 360, 40, c, "Web Controller", "index()");
        IClass customer = canvas.methodClass("CustomerController", 680, 40, c, "Marketplace Controller", "index()", "searchSuggestions()", "products()", "showProduct()", "markNotificationsAsRead()");
        IClass page = canvas.methodClass("App\\Http\\Controllers\\Page\\Customer_DashboardController", 1_000, 40, c, "Page Controller");
        IClass cart = canvas.methodClass("CartController", 40, 240, c, "Marketplace Controller", "index()", "addToCart()", "update()", "remove()");
        IClass product = canvas.methodClass("Product_catalogController", 360, 240, c, "Seller Controller", "store()", "update()");
        IClass shop = canvas.methodClass("ShopController", 680, 240, c, "Seller Controller", "index()", "store()", "edit()", "update()");
        IClass seller = canvas.methodClass("SellerController", 1_000, 240, c, "Seller Controller", "index()", "profile()", "editProfile()", "updateProfile()", "payments()");
        IClass target = canvas.methodClass("SellerTargetController", 40, 440, c, "Seller Controller", "index()", "update()");
        IClass transaction = canvas.methodClass("TransactionController", 360, 440, c, "Marketplace Controller", "checkout()", "process()", "payment()", "paymentStatus()", "finishPayment()", "reviewPayment()", "paymentProof()");
        IClass media = canvas.methodClass("Media", 680, 440, s, "Support");
        IClass notifier = canvas.methodClass("Notifier", 1_000, 440, s, "Support");

        IClass buyer = canvas.compactClass("Buyer", 40, 700, model, "Model");
        IClass sellerModel = canvas.compactClass("Seller", 300, 700, model, "Model");
        IClass shopModel = canvas.compactClass("Shop", 560, 700, model, "Model");
        IClass productModel = canvas.compactClass("Product_Catalog", 820, 700, model, "Model");
        IClass supply = canvas.compactClass("Product_Supply", 1_080, 700, model, "Model");
        IClass cartModel = canvas.compactClass("Cart", 40, 830, model, "Model");
        IClass transactionModel = canvas.compactClass("Transaction", 300, 830, model, "Model");
        IClass daily = canvas.compactClass("SellerDailyTarget", 560, 830, model, "Model");
        IClass conversation = canvas.compactClass("Conversation", 820, 830, model, "Model");

        canvas.generalization(home, base);
        canvas.generalization(customer, base);
        canvas.generalization(cart, base);
        canvas.generalization(product, base);
        canvas.generalization(shop, base);
        canvas.generalization(seller, base);
        canvas.generalization(target, base);
        canvas.generalization(transaction, base);
        canvas.generalization(page, customer);
        canvas.dependency(cart, cartModel, "uses");
        canvas.dependency(customer, productModel, "uses");
        canvas.dependency(product, media, "uses");
        canvas.dependency(product, productModel, "uses");
        canvas.dependency(shop, notifier, "uses");
        canvas.dependency(shop, shopModel, "uses");
        canvas.dependency(seller, conversation, "uses");
        canvas.dependency(seller, daily, "uses");
        canvas.dependency(seller, notifier, "uses");
        canvas.dependency(target, daily, "uses");
        canvas.dependency(transaction, notifier, "uses");
        canvas.dependency(transaction, transactionModel, "uses");
    }

    private static void createTrainingCommunicationClassDiagram(IPackage modelRoot) {
        ClassCanvas canvas = classCanvas(modelRoot, "Class Diagram - Training and Communication");
        Color c = new Color(198, 225, 255);
        Color middle = new Color(255, 245, 157);
        Color support = new Color(204, 242, 214);
        Color event = new Color(230, 214, 250);
        Color model = new Color(232, 232, 232);

        IClass base = canvas.methodClass("Controller", 40, 40, c, "Controller", true);
        IClass register = canvas.methodClass("RegisterController", 360, 40, c, "Training Controller", "store()");
        IClass training = canvas.methodClass("TrainingController", 680, 40, c, "Training Controller", "index()", "show()", "register()", "learn()", "progress()");
        IClass lecturer = canvas.methodClass("LecturerController", 1_000, 40, c, "Training Controller", "index()", "profile()", "editProfile()", "updateProfile()", "storeTraining()", "markAttendance()", "closeTraining()", "updateTraining()", "downloadCertificate()");
        IClass chat = canvas.methodClass("ChatController", 40, 290, c, "Communication Controller", "index()", "start()", "show()", "store()", "fetch()");
        IClass discussion = canvas.methodClass("DiscussionController", 360, 290, c, "Communication Controller", "index()", "store()", "show()", "storeMessage()", "fetch()", "leave()", "destroy()");
        IClass certified = canvas.methodClass("EnsureSellerIsCertified", 680, 290, middle, "Middleware", "handle()");
        IClass progress = canvas.methodClass("TrainingProgress", 1_000, 290, support, "Support");
        IClass notifier = canvas.methodClass("Notifier", 40, 500, support, "Support");
        IClass messageSent = canvas.methodClass("MessageSent", 360, 500, event, "Event", "broadcastOn()", "broadcastAs()", "broadcastWith()");
        IClass discussionSent = canvas.methodClass("DiscussionMessageSent", 680, 500, event, "Event", "broadcastOn()", "broadcastAs()", "broadcastWith()");

        IClass trainingModel = canvas.compactClass("Training", 1_000, 500, model, "Model");
        IClass registerModel = canvas.compactClass("Register", 40, 700, model, "Model");
        IClass lecturerModel = canvas.compactClass("Lecturer", 300, 700, model, "Model");
        IClass sellerModel = canvas.compactClass("Seller", 560, 700, model, "Model");
        IClass buyerModel = canvas.compactClass("Buyer", 820, 700, model, "Model");
        IClass conversation = canvas.compactClass("Conversation", 1_080, 700, model, "Model");
        IClass message = canvas.compactClass("Message", 40, 830, model, "Model");
        IClass room = canvas.compactClass("DiscussionRoom", 300, 830, model, "Model");
        IClass member = canvas.compactClass("DiscussionRoomMember", 560, 830, model, "Model");
        IClass discussionMessage = canvas.compactClass("DiscussionMessage", 820, 830, model, "Model");

        canvas.generalization(register, base);
        canvas.generalization(training, base);
        canvas.generalization(lecturer, base);
        canvas.generalization(chat, base);
        canvas.generalization(discussion, base);
        canvas.dependency(register, trainingModel, "uses");
        canvas.dependency(training, progress, "uses");
        canvas.dependency(training, notifier, "uses");
        canvas.dependency(training, trainingModel, "uses");
        canvas.dependency(lecturer, progress, "uses");
        canvas.dependency(lecturer, notifier, "uses");
        canvas.dependency(lecturer, trainingModel, "uses");
        canvas.dependency(certified, progress, "uses");
        canvas.dependency(chat, conversation, "uses");
        canvas.dependency(chat, message, "uses");
        canvas.dependency(chat, messageSent, "broadcasts");
        canvas.dependency(chat, notifier, "uses");
        canvas.dependency(discussion, room, "uses");
        canvas.dependency(discussion, member, "uses");
        canvas.dependency(discussion, discussionMessage, "uses");
        canvas.dependency(discussion, discussionSent, "broadcasts");
        canvas.dependency(discussion, notifier, "uses");
        canvas.dependency(messageSent, message, "broadcasts");
        canvas.dependency(discussionSent, discussionMessage, "broadcasts");
    }

    private static ClassCanvas classCanvas(IPackage modelRoot, String title) {
        DiagramManager diagramManager = ApplicationManager.instance().getDiagramManager();
        IDiagramUIModel diagram =
            diagramManager.createDiagram(DiagramManager.DIAGRAM_TYPE_CLASS_DIAGRAM);
        diagram.setName(title);
        diagram.setGridVisible(false);
        modelRoot.addSubDiagram(diagram);
        return new ClassCanvas(diagramManager, diagram, modelRoot);
    }

    private static void createDomainDiagram(IPackage modelRoot) {
        DiagramManager diagramManager = ApplicationManager.instance().getDiagramManager();
        IModelElementFactory factory = IModelElementFactory.instance();
        IDiagramUIModel diagram =
            diagramManager.createDiagram(DiagramManager.DIAGRAM_TYPE_CLASS_DIAGRAM);
        diagram.setName("Class Diagram - Domain Model");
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

        private IClass methodClass(
            String name,
            int x,
            int y,
            Color color,
            String stereotype,
            String... methods
        ) {
            return methodClass(name, x, y, color, stereotype, false, methods);
        }

        private IClass methodClass(
            String name,
            int x,
            int y,
            Color color,
            String stereotype,
            boolean abstractClass,
            String... methods
        ) {
            IClass model = factory.createClass();
            model.setName(name);
            model.setAbstract(abstractClass);
            model.addStereotype(stereotype);
            modelPackage.addChild(model);

            for (String methodName : methods) {
                IOperation operation = model.createOperation();
                operation.setName(
                    methodName.endsWith("()")
                        ? methodName.substring(0, methodName.length() - 2)
                        : methodName
                );
                operation.setVisibility(IClass.VISIBILITY_PUBLIC);
                model.addOperation(operation);
            }

            IShapeUIModel shape = createShape(
                model,
                name,
                x,
                y,
                color,
                HEADER_AND_PADDING + methods.length * LINE_HEIGHT
            );
            classes.put(name, model);
            shapes.put(model, shape);
            return model;
        }

        private IClass compactClass(
            String name,
            int x,
            int y,
            Color color,
            String stereotype
        ) {
            IClass model = factory.createClass();
            model.setName(name);
            model.addStereotype(stereotype);
            modelPackage.addChild(model);

            IShapeUIModel shape = createShape(
                model,
                name,
                x,
                y,
                color,
                HEADER_AND_PADDING
            );
            classes.put(name, model);
            shapes.put(model, shape);
            return model;
        }

        private IShapeUIModel createShape(
            IClass model,
            String name,
            int x,
            int y,
            Color color,
            int height
        ) {
            IDiagramElement raw = diagramManager.createDiagramElement(diagram, model);
            if (!(raw instanceof IShapeUIModel)) {
                throw new IllegalStateException(
                    "Visual Paradigm did not create a class shape for " + name
                );
            }
            IShapeUIModel shape = (IShapeUIModel) raw;
            shape.setBounds(x, y, CLASS_WIDTH, height);
            shape.setBackground(color);
            shape.setForeground(Color.BLACK);
            shape.setRequestResetCaption(true);
            return shape;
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

        private void generalization(IClass child, IClass parent) {
            IGeneralization generalization = factory.createGeneralization();
            generalization.setFrom(child);
            generalization.setTo(parent);
            createConnector(generalization, child, parent);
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
