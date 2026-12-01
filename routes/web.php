<?php

use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\SiteController;
use App\Http\Controllers\Admin\ApplianceController;
use App\Http\Controllers\Admin\TestRecordController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Client\ComplianceController;
use App\Http\Controllers\Admin\ServiceJobController;
use App\Http\Controllers\Technician\JobController;


// No public home page, so visitors go straight to login
Route::redirect('/', '/login');

// Pages for visitors who are not logged in
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');

    // Maximum 5 attempts per minute, to slow down password guessing (UC-01, E2)
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:5,1');
});

// Pages for logged-in users only
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    // Send each user to the start page for their role (UC-01, step 6)
    Route::get('/dashboard', function () {
        $user = auth()->user();

        if ($user->isAdministrator()) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->isTechnician()) {
            return redirect()->route('technician.jobs');
        }

        return redirect()->route('client.compliance');
    })->name('dashboard');

    // Administrator pages
    Route::middleware('role:administrator')->group(function () {
            Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

        // Client management (FR-06)
        Route::get('/admin/clients', [ClientController::class, 'index'])->name('admin.clients.index');
        Route::get('/admin/clients/create', [ClientController::class, 'create'])->name('admin.clients.create');
        Route::post('/admin/clients', [ClientController::class, 'store'])->name('admin.clients.store');
        Route::get('/admin/clients/{client}', [ClientController::class, 'show'])->name('admin.clients.show');
        Route::get('/admin/clients/{client}/edit', [ClientController::class, 'edit'])->name('admin.clients.edit');
        Route::put('/admin/clients/{client}', [ClientController::class, 'update'])->name('admin.clients.update');

        // Site management (FR-07, FR-09)
        Route::get('/admin/clients/{client}/sites/create', [SiteController::class, 'create'])->name('admin.sites.create');
        Route::post('/admin/clients/{client}/sites', [SiteController::class, 'store'])->name('admin.sites.store');
        Route::get('/admin/sites/{site}/edit', [SiteController::class, 'edit'])->name('admin.sites.edit');
        Route::put('/admin/sites/{site}', [SiteController::class, 'update'])->name('admin.sites.update');

        // Appliance register (FR-10)
        Route::get('/admin/sites/{site}/appliances', [ApplianceController::class, 'index'])->name('admin.appliances.index');
        Route::get('/admin/sites/{site}/appliances/create', [ApplianceController::class, 'create'])->name('admin.appliances.create');
        Route::post('/admin/sites/{site}/appliances', [ApplianceController::class, 'store'])->name('admin.appliances.store');

        // Test recording and history (FR-22 to FR-29)
        Route::get('/admin/appliances/{appliance}/tests', [TestRecordController::class, 'index'])->name('admin.tests.index');
        Route::get('/admin/appliances/{appliance}/tests/create', [TestRecordController::class, 'create'])->name('admin.tests.create');
        Route::post('/admin/appliances/{appliance}/tests', [TestRecordController::class, 'store'])->name('admin.tests.store');

        // Job booking (US-07)
        Route::get('/admin/jobs', [ServiceJobController::class, 'index'])->name('admin.jobs.index');
        Route::get('/admin/jobs/create', [ServiceJobController::class, 'create'])->name('admin.jobs.create');
        Route::post('/admin/jobs', [ServiceJobController::class, 'store'])->name('admin.jobs.store');
    });

    // Technician pages
    Route::middleware('role:technician')->group(function () {
        Route::get('/technician/jobs', [JobController::class, 'index'])->name('technician.jobs');
    });

    // Client pages
    Route::middleware('role:client')->group(function () {
        Route::get('/client/compliance', [ComplianceController::class, 'index'])->name('client.compliance');
    });
});