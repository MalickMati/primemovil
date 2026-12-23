<?php

use App\Http\Controllers\AuditorController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TaxReportController;
use App\Http\Controllers\UserManagementController;
use App\Http\Middleware\EnsureAdmin;
use App\Http\Middleware\EnsureAssignedToShop;
use App\Http\Middleware\EnsureAuditor;
use App\Http\Middleware\SetUserLocale;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::middleware(['auth', EnsureAssignedToShop::class, SetUserLocale::class])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->withoutMiddleware(EnsureAssignedToShop::class)->name('logout');
    Route::post('/onboarding/complete', [AuthController::class, 'completeOnboarding'])->name('onboarding.complete');
    Route::post('/shop-switch', [CompanyController::class, 'switchShop'])->name('shop.switch');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('invoices', InvoiceController::class);
    Route::get('/invoices/{invoice}/print', [InvoiceController::class, 'print'])->name('invoices.print');
    Route::post('/invoices/{invoice}/payments', [InvoiceController::class, 'recordPayment'])->name('invoices.payment');
    Route::post('/invoices/{invoice}/convert', [InvoiceController::class, 'convertToInvoice'])->name('invoices.convert');

    Route::resource('contacts', ContactController::class)->except(['show']);
    Route::get('/contacts/{contact}/pending-payments', [ContactController::class, 'pendingPayments'])->name('contacts.pending_payments');
    Route::get('/contacts/{contact}/invoices', [ContactController::class, 'invoices'])->name('contacts.invoices');
    Route::resource('products', ProductController::class)->except(['show']);

    Route::get('/taxes/modelo-303', [TaxReportController::class, 'index'])->name('taxes.modelo303');
    Route::get('/taxes/modelo-303/export', [TaxReportController::class, 'exportCsv'])->name('taxes.modelo303.export');

    Route::get('/settings/profile', [AuthController::class, 'profile'])->name('settings.profile');
    Route::put('/settings/profile', [AuthController::class, 'updateProfile'])->name('settings.profile.update');
    Route::put('/settings/password', [AuthController::class, 'updatePassword'])->name('settings.password.update');

    Route::middleware(EnsureAdmin::class)->group(function () {
        Route::get('/settings/company', [CompanyController::class, 'edit'])->name('settings.company');
        Route::get('/settings/shops/create', [CompanyController::class, 'create'])->name('settings.company.create');
        Route::post('/settings/company', [CompanyController::class, 'store'])->name('settings.company.store');
        Route::put('/settings/company/{company}', [CompanyController::class, 'update'])->name('settings.company.update');

        Route::resource('users', UserManagementController::class)->except(['show', 'destroy']);
    });

    Route::middleware(EnsureAuditor::class)->prefix('auditor')->name('auditor.')->group(function () {
        Route::get('/logs', [AuditorController::class, 'logs'])->name('logs');
        Route::get('/companies', [AuditorController::class, 'companies'])->name('companies');
        Route::post('/companies/{company}/toggle', [AuditorController::class, 'toggleCompany'])->name('companies.toggle');
        Route::delete('/companies/{company}', [AuditorController::class, 'destroyCompany'])->name('companies.destroy');
        Route::get('/trash', [AuditorController::class, 'trash'])->name('trash');
        Route::post('/trash/{type}/{id}/restore', [AuditorController::class, 'restore'])->name('restore');
        Route::delete('/trash/{type}/{id}', [AuditorController::class, 'forceDelete'])->name('force_delete');
    });
});
