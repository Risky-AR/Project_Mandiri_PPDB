<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');

// Custom Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);

    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

// Logout
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// ========== TEST ROUTE ==========
// Tempatkan DI SINI untuk testing middleware
// URL: http://127.0.0.1:8000/test-middleware
Route::get('/test-middleware', function () {
    return 'Middleware test: ' . (auth()->check() ? auth()->user()->email : 'Guest');
})->middleware(['auth', 'admin']);
// ================================

// Protected Routes
Route::middleware(['auth'])->group(function () {
    // Dashboard redirect based on role
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');

    // Admin Routes
    Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

        // PPDB CRUD
        Route::get('/ppdb', [AdminController::class, 'index'])->name('ppdb.index');
        Route::get('/ppdb/create', [AdminController::class, 'create'])->name('ppdb.create');
        Route::post('/ppdb', [AdminController::class, 'store'])->name('ppdb.store');
        Route::get('/ppdb/{ppdb}', [AdminController::class, 'show'])->name('ppdb.show');
        Route::get('/ppdb/{ppdb}/edit', [AdminController::class, 'edit'])->name('ppdb.edit');
        Route::put('/ppdb/{ppdb}', [AdminController::class, 'update'])->name('ppdb.update');
        Route::delete('/ppdb/{ppdb}', [AdminController::class, 'destroy'])->name('ppdb.destroy');

        // Soft Delete Management
        Route::get('/ppdb/trash/tutut', [AdminController::class, 'trash'])->name('ppdb.trash.tutut');
        Route::post('/ppdb/{id}/restore', [AdminController::class, 'restore'])->name('ppdb.restore');
        Route::delete('/ppdb/{id}/force-delete', [AdminController::class, 'forceDelete'])->name('ppdb.forceDelete');

        // Export
        Route::get('/ppdb/export/excel', [AdminController::class, 'exportExcel'])->name('ppdb.export.excel');
       

        // Payment Verification
        Route::post('/ppdb/{ppdb}/verify-payment', [AdminController::class, 'verifyPayment'])->name('ppdb.verifyPayment');
        Route::post('/ppdb/{ppdb}/reject-payment', [AdminController::class, 'rejectPayment'])->name('ppdb.rejectPayment');
    });

    // User Routes
    Route::middleware(['auth', 'user'])->prefix('user')->name('user.')->group(function () {
        Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');

        // PPDB Form
        Route::get('/ppdb/create', [UserController::class, 'create'])->name('ppdb.create');
        Route::post('/ppdb', [UserController::class, 'store'])->name('ppdb.store');
        Route::get('/ppdb/edit', [UserController::class, 'edit'])->name('ppdb.edit');
        Route::put('/ppdb/update', [UserController::class, 'update'])->name('ppdb.update');
    });
});

// Debug Route
Route::get('/debug-edit', function() {
    $user = \App\Models\User::where('email', 'user@example.com')->first();
    $ppdb = \App\Models\Ppdb::where('user_id', $user->id)->first();

    if (!$ppdb) {
        return "Tidak ada data PPDB";
    }

    return response()->json([
        'user_id' => $user->id,
        'ppdb_id' => $ppdb->id,
        'nama' => $ppdb->nama_lengkap,
        'email' => $ppdb->email,
        'view_exists' => view()->exists('user.ppdb.edit')
    ]);
});
