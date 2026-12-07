<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\Object\CartController;
use App\Http\Controllers\Object\ChatController;
use App\Http\Controllers\Object\CustomerController;
use App\Http\Controllers\Object\DiscussionController;
use App\Http\Controllers\Object\LecturerController;
use App\Http\Controllers\Object\Product_catalogController;
use App\Http\Controllers\Object\SellerController;
use App\Http\Controllers\Object\SellerTargetController;
use App\Http\Controllers\Object\ShopController;
use App\Http\Controllers\Object\TrainingController;
use App\Http\Controllers\Object\TransactionController;
use App\Http\Controllers\ProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;

Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
Route::post('register', [RegisteredUserController::class, 'store'])->name('register.store');
Route::get('media/{path}', [MediaController::class, 'show'])
    ->where('path', '.*')
    ->name('media.show');

Route::middleware('guest')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('homepage');
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'login'])->name('login.submit');

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');

    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');

    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->name('password.store');
});

Route::middleware('auth')->group(function () {
    Route::get('verify-email', EmailVerificationPromptController::class)
        ->name('verification.notice');

    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm');

    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    Route::put('password', [PasswordController::class, 'update'])->name('password.update');

    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('password/edit', [ProfileController::class, 'edit'])->name('password.edit');
    Route::get('account/delete', [ProfileController::class, 'edit'])->name('account.delete.confirm');

    // Notifikasi generik (dipakai lintas role, mis. dashboard seller).
    Route::post('notifications/read-all', [CustomerController::class, 'markAllNotificationsAsRead'])->name('notifications.readAll');
    Route::post('notifications/{id}/read', [CustomerController::class, 'markNotificationAsRead'])->name('notifications.read');

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});

Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
    ->middleware(['signed', 'throttle:6,1'])
    ->name('verification.verify');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', function () {
        return match (Auth::user()->role) {
            'seller' => redirect()->route('seller.dashboard'),
            'lecturer' => redirect()->route('lecturer.dashboard'),
            default => redirect()->route('customer.dashboard'),
        };
    })->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Live Chat (semua role)
    |--------------------------------------------------------------------------
    */
    Route::get('chat', [ChatController::class, 'index'])->name('chat.index');
    Route::get('chat/start/{userId}', [ChatController::class, 'start'])->name('chat.start');
    Route::get('chat/{conversation}', [ChatController::class, 'show'])->whereNumber('conversation')->name('chat.show');
    Route::get('chat/{conversation}/messages', [ChatController::class, 'fetch'])->whereNumber('conversation')->name('chat.fetch');
    Route::post('chat/{conversation}/messages', [ChatController::class, 'store'])->whereNumber('conversation')->name('chat.store');

    /*
    |--------------------------------------------------------------------------
    | Area Customer
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:customer')->group(function () {
        Route::get('customer/dashboard', [CustomerController::class, 'index'])->name('customer.dashboard');
        Route::get('buyer/dashboard', [CustomerController::class, 'index'])->name('dashboard.customer');

        Route::get('customer/search-suggestions', [CustomerController::class, 'searchSuggestions'])->name('customer.search.suggestions');
        Route::get('customer/products', [CustomerController::class, 'products'])->name('customer.products');
        Route::get('customer/products/category/{category}', [CustomerController::class, 'productsByCategory'])->name('customer.products.category');
        Route::get('customer/products/{productId}', [CustomerController::class, 'showProduct'])->name('customer.products.show');
        Route::post('customer/notifications/read-all', [CustomerController::class, 'markAllNotificationsAsRead'])->name('customer.notifications.readAll');
        Route::post('customer/notifications/{id}/read', [CustomerController::class, 'markNotificationAsRead'])->name('customer.notifications.read');

        Route::get('customer/cart', [CartController::class, 'index'])->name('cart.index');
        Route::post('customer/cart/{productId}', [CartController::class, 'addToCart'])->name('cart.add');
        Route::patch('customer/cart/{cartId}', [CartController::class, 'update'])->name('cart.update');
        Route::delete('customer/cart/{cartId}', [CartController::class, 'remove'])->name('cart.remove');

        Route::get('customer/checkout', [TransactionController::class, 'checkout'])->name('checkout.index');
        Route::post('customer/checkout', [TransactionController::class, 'process'])->name('checkout.process');
        Route::get('customer/payment/{id}', [TransactionController::class, 'payment'])->name('payment.page');
        Route::get('customer/payment/{id}/status', [TransactionController::class, 'paymentStatus'])->name('payment.status');
        Route::post('customer/payment/{id}/finish', [TransactionController::class, 'finishPayment'])->name('payment.finish');

        Route::get('customer/profile', fn () => view('User_Profile.customer_profile'))->name('customer.profile');
        Route::get('customer/profile/edit', fn () => view('Profile_Editor.customer_edit'))->name('customer.profile.edit');
        Route::put('customer/profile', function (Request $request) {
            $user = $request->user();
            $request->merge(['email' => strtolower((string) $request->email)]);

            $validated = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->custom_id, 'custom_id')],
                'phoneNumber' => ['required', 'string', 'regex:/^[0-9]{10,15}$/'],
            ]);

            DB::transaction(function () use ($user, $validated) {
                $user->forceFill($validated);

                if ($user->isDirty('email')) {
                    $user->email_verified_at = null;
                }

                $user->save();

                DB::table('buyers')
                    ->where('BuyerID', $user->custom_id)
                    ->update([
                        'Username' => $validated['name'],
                        'Email' => $validated['email'],
                        'PhoneNumber' => $validated['phoneNumber'],
                        'updated_at' => now(),
                    ]);
            });

            return redirect()->route('customer.profile')->with('status', 'profile-updated');
        })->name('customer.profile.update');
    });

    /*
    |--------------------------------------------------------------------------
    | Area Seller
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:seller')->group(function () {
        Route::get('seller/dashboard', [SellerController::class, 'index'])->name('seller.dashboard');

        Route::get('seller/profile', [SellerController::class, 'profile'])->name('seller.profile');
        Route::get('seller/profile/edit', [SellerController::class, 'editProfile'])->name('seller.profile.edit');
        Route::put('seller/profile', [SellerController::class, 'updateProfile'])->name('seller.profile.update');

        Route::get('seller/training', [TrainingController::class, 'index'])->name('seller.training.index');
        Route::get('seller/training/{trainingId}', [TrainingController::class, 'show'])->name('seller.training.show');
        Route::post('seller/training/{trainingId}/join', [TrainingController::class, 'enroll'])->name('seller.training.join');

        // Target harian penjual.
        Route::post('seller/target', [SellerTargetController::class, 'update'])->name('seller.target.update');
        Route::delete('seller/target', [SellerTargetController::class, 'destroy'])->name('seller.target.destroy');

        /*
        | Pembukaan toko dan pengelolaan produk hanya tersedia setelah
        | seller menyelesaikan pelatihan (status Certified).
        */
        Route::middleware('certified-seller')->group(function () {
            Route::get('seller/create-shop', [SellerController::class, 'createShopForm'])->name('seller.shop.create');
            Route::post('seller/shop', [ShopController::class, 'store'])->name('seller.shop.store');

            Route::get('seller/products', [SellerController::class, 'products'])->name('seller.product.index');
            Route::get('seller/products/create', [SellerController::class, 'createProduct'])->name('seller.product.create');
            Route::get('seller/products/{productId}/edit', [Product_catalogController::class, 'edit'])->name('seller.product.edit');
            Route::post('seller/products', [Product_catalogController::class, 'store'])->name('seller.product.store');
            Route::put('seller/products/{productId}', [Product_catalogController::class, 'update'])->name('seller.product.update');
        });

        Route::get('seller/payments', [SellerController::class, 'payments'])->name('seller.payments');
        Route::post('seller/payments/{id}/review', [TransactionController::class, 'reviewPayment'])->name('seller.payments.review');

        /*
        | Ruang Diskusi UMKM: forum obrolan grup antar pelaku UMKM (seller).
        */
        Route::get('diskusi', [DiscussionController::class, 'index'])->name('discussion.index');
        Route::post('diskusi', [DiscussionController::class, 'store'])->name('discussion.store');
        Route::post('diskusi/{room}/keluar', [DiscussionController::class, 'leave'])->whereNumber('room')->name('discussion.leave');
        Route::delete('diskusi/{room}', [DiscussionController::class, 'destroy'])->whereNumber('room')->name('discussion.destroy');
        Route::get('diskusi/{room}/pesan', [DiscussionController::class, 'fetch'])->whereNumber('room')->name('discussion.fetch');
        Route::post('diskusi/{room}/pesan', [DiscussionController::class, 'storeMessage'])->whereNumber('room')->name('discussion.message.store');
        Route::get('diskusi/{room}', [DiscussionController::class, 'show'])->whereNumber('room')->name('discussion.show');
    });

    /*
    |--------------------------------------------------------------------------
    | Area Lecturer
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:lecturer')->group(function () {
        Route::get('lecturer/dashboard', [LecturerController::class, 'index'])->name('lecturer.dashboard');

        Route::get('lecturer/profile', [LecturerController::class, 'profile'])->name('lecturer.profile');
        Route::get('lecturer/profile/edit', [LecturerController::class, 'editProfile'])->name('lecturer.profile.edit');
        Route::put('lecturer/profile', [LecturerController::class, 'updateProfile'])->name('lecturer.profile.update');

        Route::post('lecturer/training', [LecturerController::class, 'storeTraining'])->name('lecturer.training.store');
        Route::get('lecturer/training/{trainingId}/edit', [LecturerController::class, 'editTraining'])->name('lecturer.training.edit');
        Route::put('lecturer/training/{trainingId}', [LecturerController::class, 'updateTraining'])->name('lecturer.training.update');
        Route::post('lecturer/training/{trainingId}/attendance/{sellerId}', [LecturerController::class, 'markAttendance'])->name('lecturer.training.attendance');
        Route::post('lecturer/training/{trainingId}/close', [LecturerController::class, 'closeTraining'])->name('lecturer.training.close');
        Route::post('lecturer/sellers/{sellerId}/certificate', [LecturerController::class, 'uploadCertificate'])->name('lecturer.upload-certificate');
    });

    // Sertifikat boleh diunduh oleh seller pemiliknya maupun dosen.
    Route::get('seller/certificate/{sellerId}', [LecturerController::class, 'downloadCertificate'])
        ->middleware('role:seller,lecturer')
        ->name('seller.certificate.download');

    Route::get('payment/{id}/proof', [TransactionController::class, 'paymentProof'])
        ->middleware('role:customer,seller')
        ->name('payment.proof');
});
