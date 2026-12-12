<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

use App\Http\Controllers\PublicApplicationController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ApplicationController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\LogController;

// ══════════════════════════════════════════════════════════════════
// Public
// ══════════════════════════════════════════════════════════════════
Route::get('/', fn () => redirect()->route('apply'));

Route::get('/apply',                [PublicApplicationController::class, 'create'])->name('apply');
Route::post('/apply',               [PublicApplicationController::class, 'store'])->name('apply.store');
Route::get('/apply/success/{code}', [PublicApplicationController::class, 'success'])->name('apply.success');
Route::get('/track',                [PublicApplicationController::class, 'trackForm'])->name('track');
Route::post('/track',               [PublicApplicationController::class, 'trackStatus'])->name('track.status');

// ══════════════════════════════════════════════════════════════════
// Auth
// ══════════════════════════════════════════════════════════════════
Route::middleware('guest')->group(function () {
    Route::get('/login', fn () => view('auth.login'))->name('login');
    Route::post('/login', function (Request $request) {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'));
        }

        return back()
            ->withErrors(['email' => 'Barua pepe au nenosiri si sahihi.'])
            ->onlyInput('email');
    })->name('login.attempt');
});

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('login');
})->middleware('auth')->name('logout');

// ══════════════════════════════════════════════════════════════════
// Admin
// ══════════════════════════════════════════════════════════════════
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('applications', ApplicationController::class)->only(['index', 'show', 'destroy']);
    Route::post('applications/{application}/approve', [ApplicationController::class, 'approve'])->name('applications.approve');
    Route::post('applications/{application}/reject',  [ApplicationController::class, 'reject'])->name('applications.reject');
    Route::get('applications/{application}/pdf',      [ApplicationController::class, 'downloadPdf'])->name('applications.pdf');

    Route::resource('users', UserController::class);
    Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
    Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
    Route::get('logs',     [LogController::class, 'index'])->name('logs.index');
});