<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminDealerController;
use App\Http\Controllers\Dealer\DashboardController;
use App\Http\Controllers\DealerDetailController;
use App\Http\Controllers\DealerMapController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/dealers-map', [DealerMapController::class, 'index'])->name('dealers.map');
Route::get('/dealers/{dealer}', [DealerDetailController::class, 'show'])->name('dealers.show');

// Dealer Registration
Route::get('/register/dealer', function () {
    return view('auth.register');
})->name('dealer.register')->middleware('guest');

// Auth Routes (Login/Logout)
Route::get('/login', function () {
    return view('auth.login');
})->name('login')->middleware('guest');

Route::post('/login', function () {
    $credentials = request()->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (auth()->attempt($credentials, request()->boolean('remember'))) {
        request()->session()->regenerate();

        $user = auth()->user();
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('dealer.dashboard');
    }

    return back()->withErrors([
        'email' => 'The provided credentials do not match our records.',
    ]);
})->name('login.post');

Route::post('/logout', function () {
    auth()->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect()->route('home');
})->name('logout')->middleware('auth');

// Dealer Authenticated Routes
Route::middleware(['auth', 'dealer'])->prefix('dashboard')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dealer.dashboard');
});

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/dealers', [AdminDealerController::class, 'index'])->name('admin.dealers');
    Route::post('/dealers/{dealer}/approve', [AdminDealerController::class, 'approve'])->name('admin.dealers.approve');
    Route::post('/dealers/{dealer}/reject', [AdminDealerController::class, 'reject'])->name('admin.dealers.reject');
    Route::delete('/dealers/{dealer}', [AdminDealerController::class, 'destroy'])->name('admin.dealers.destroy');
});
