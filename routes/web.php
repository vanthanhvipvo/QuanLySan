<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DatSanController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\LienHeController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SanController;
use App\Http\Controllers\LoaiSanController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ChatController;



/*
|--------------------------------------------------------------------------
| TRANG CÔNG KHAI
|--------------------------------------------------------------------------
*/

// Trang chủ
Route::get('/', function () {
    return view('index');
})->name('home');

// Đặt sân
Route::get('/dat-san', function () {
    $loaiSans = \App\Models\LoaiSan::with('sans')->get();
    return view('dat-san', compact('loaiSans'));
})->name('dat-san');

Route::post('/dat-san', [DatSanController::class, 'store'])->name('booking.store');
Route::get('/lich-dat', [DatSanController::class, 'lichDat']);
Route::get('/vnpay-return', [DatSanController::class, 'vnpayReturn'])->name('vnpay.return');
Route::get('/dat-san/thanh-cong/{iddatsan}', [DatSanController::class, 'thongBaoDatSan'])->name('dat-san.thanh-cong');


// Sân Pickleball
Route::get('/san-pickleball', function () {
    return view('san-pickleball');
});



// Tin tức
Route::get('/tin-tuc', [NewsController::class, 'index'])->name('tin-tuc');
Route::get('/tin-tuc/{slug}', [NewsController::class, 'show'])->name('tin-tuc.chi-tiet');

// Hướng dẫn
Route::get('/huong-dan', function () {
    return view('huong-dan');
});

// Liên hệ
Route::get('/lien-he', [LienHeController::class, 'index'])->name('lien-he');
Route::post('/lien-he', [LienHeController::class, 'send'])->name('lien-he.send');

/*
|--------------------------------------------------------------------------
| AUTHENTICATION
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Registration routes
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register/send-otp', [AuthController::class, 'sendOtp'])->name('register.send-otp');
Route::post('/resend-otp', [AuthController::class, 'resendOtp'])->name('resend-otp');
Route::post('/register', [AuthController::class, 'register']);

// Password reset routes
Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLinkEmail'])->name('password.email');

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->middleware('admin')
    ->group(function () {

        // Dashboard
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // ===== QUẢN LÝ SÂN =====
        Route::resource('san', SanController::class);

        // ===== QUẢN LÝ LOẠI SÂN =====
        Route::resource('loaisan', LoaiSanController::class);

        // ===== QUẢN LÝ ĐẶT SÂN =====
        Route::resource('datsan', DatSanController::class)
            ->only(['index', 'show', 'update', 'destroy']);

        // ===== QUẢN LÝ NGƯỜI DÙNG =====
        Route::resource('users', UserController::class)
            ->only(['index', 'edit', 'update', 'destroy']);

        // ===== QUẢN LÝ TIN TỨC =====
        Route::resource('news', NewsController::class);

        // ===== QUẢN LÝ CHAT =====
        Route::get('chat', [ChatController::class, 'index'])
            ->name('chat.index');
        
        Route::get('chat/history/{userId}', [ChatController::class, 'getAdminHistory'])
            ->name('chat.history');
        
        Route::post('chat/send', [ChatController::class, 'sendAdminMessage'])
            ->name('chat.send');

        // ===== CÀI ĐẶT =====
        Route::get('settings', [SettingController::class, 'index'])
            ->name('settings');

        Route::post('settings', [SettingController::class, 'update'])
            ->name('settings.update');
    });


/*
|--------------------------------------------------------------------------
| USER ACCOUNT
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/account', function () {
        return view('account.index');
    })->name('account.index');
    Route::patch('/account', [AuthController::class, 'updateProfile'])->name('account.update');

    // CHAT ROUTES
    Route::get('/chat/history', [ChatController::class, 'getHistory'])->name('chat.history');
    Route::post('/chat/send', [ChatController::class, 'sendMessage'])->name('chat.send');
    Route::get('/lich-su-dat', [DatSanController::class, 'lichSuDat'])
        ->name('lichsudat');
});
