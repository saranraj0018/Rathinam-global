<?php

use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\ScholarApplicationController;
use App\Http\Controllers\Web\NewPasswordController;
use App\Http\Controllers\Web\PasswordResetLinkController;
use App\Http\Controllers\Web\RegisterController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;

Route::get('/', function () {
    return redirect()->route('scholar.create');
});

require __DIR__ . '/admin.php';


Route::get('/clear-cache', function () {
    Artisan::call('cache:clear');
    Artisan::call('config:clear');
    Artisan::call('route:clear');
    Artisan::call('view:clear');

    return 'Cache cleared successfully!';
});

Route::view('/login', 'auth.login')->name('auth.login');
Route::post('declaration/confirm', [RegisterController::class, 'confirmDeclaration'])->name('auth.declaration.confirm');
Route::view('/register', 'auth.register')->name('auth.register');
Route::post('/register', [RegisterController::class, 'userRegisterUpdate'])->name('auth.register.store');
Route::post('/login', [RegisterController::class, 'userAuthenticate'])->name('auth.login.store');
Route::post('/logout', [RegisterController::class, 'userLogout'])->name('auth.logout');

//forgot password
Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');
Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
Route::post('reset-password', [NewPasswordController::class, 'store'])->name('password.update');

Route::middleware(['auth:user', 'declaration.agreed'])->group(function () {
    Route::get('/apply',                    [ScholarApplicationController::class, 'create'])->name('scholar.create');
    Route::get('/apply/draft',              [ScholarApplicationController::class, 'draft'])->name('scholar.draft');
    Route::post('/apply/step/{step}',       [ScholarApplicationController::class, 'saveStep'])->name('scholar.step');
    Route::post('/apply/initiate-payment',  [PaymentController::class, 'initiatePayment'])->name('scholar.payment.initiate');
    Route::get('/payment/debug',            [PaymentController::class, 'debug'])->name('payment.debug');
    Route::match(['get', 'post'], '/payment/razorpay-return', [PaymentController::class, 'razorpayReturn'])
    ->name('payment.razorpay.return');
    Route::post('/apply/submit',            [ScholarApplicationController::class, 'submit'])->name('scholar.submit');
    Route::get('/apply/download',           [ScholarApplicationController::class, 'downloadPdf'])->name('scholar.download');
    Route::get('/apply/thankyou',           [ScholarApplicationController::class, 'thankyou'])->name('scholar.thankyou');
     Route::post('/payment/verify',          [PaymentController::class, 'verifyCheckout'])->name('payment.verify');
    Route::get('/payment/status',           [PaymentController::class, 'status'])->name('payment.status');
});

// Razorpay server-to-server webhook (no session / CSRF; verified by HMAC signature)
Route::post('/payment/razorpay-webhook', [PaymentController::class, 'webhook'])->name('payment.razorpay.webhook');
