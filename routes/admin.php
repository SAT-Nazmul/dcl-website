<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Backend\BlogController;
use App\Http\Controllers\Backend\ClientController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\EmailController;
use App\Http\Controllers\Backend\EnquiryController;
use App\Http\Controllers\Backend\ServiceController;
use App\Http\Controllers\Backend\SettingsController;
use App\Http\Controllers\Backend\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [LoginController::class, 'create'])->name('login');
        Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:5,1');
    });

    Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

    Route::middleware(['auth', 'permission:dashboard.view'])->group(function () {
        Route::get('/', DashboardController::class)->name('admin.dashboard');
    });

    Route::middleware(['auth', 'permission:clients.view'])->group(function () {
        Route::get('/clients', [ClientController::class, 'index'])->name('admin.clients.index');
        Route::get('/clients/import', [ClientController::class, 'importForm'])->middleware('permission:clients.import')->name('admin.clients.import');
        Route::post('/clients/import', [ClientController::class, 'import'])->middleware('permission:clients.import')->name('admin.clients.import.store');
        Route::get('/clients/template', [ClientController::class, 'template'])->middleware('permission:clients.import')->name('admin.clients.template');
        Route::get('/clients/new', [ClientController::class, 'create'])->middleware('permission:clients.manage')->name('admin.clients.create');
        Route::post('/clients', [ClientController::class, 'store'])->middleware('permission:clients.manage')->name('admin.clients.store');
        Route::get('/clients/{client}/email', [ClientController::class, 'emailForm'])->middleware('permission:clients.manage')->name('admin.clients.email');
        Route::post('/clients/{client}/email', [ClientController::class, 'sendEmail'])->middleware('permission:clients.manage')->name('admin.clients.email.send');
        Route::get('/clients/{client}', [ClientController::class, 'edit'])->name('admin.clients.edit');
        Route::put('/clients/{client}', [ClientController::class, 'update'])->middleware('permission:clients.manage')->name('admin.clients.update');
        Route::delete('/clients/{client}', [ClientController::class, 'destroy'])->middleware('permission:clients.manage')->name('admin.clients.destroy');
    });

    Route::middleware(['auth', 'permission:enquiries.view'])->group(function () {
        Route::get('/enquiries', [EnquiryController::class, 'index'])->name('admin.enquiries.index');
        Route::get('/enquiries/{enquiry}', [EnquiryController::class, 'show'])->name('admin.enquiries.show');
    });

    Route::middleware(['auth', 'permission:reminders.view'])->group(function () {
        Route::get('/email', [EmailController::class, 'upcoming'])->name('admin.email.upcoming');
        Route::get('/email/items', [EmailController::class, 'items'])->name('admin.email.items');
        Route::get('/email/items/new', [EmailController::class, 'createItem'])->middleware('permission:reminders.manage')->name('admin.email.items.create');
        Route::post('/email/items', [EmailController::class, 'storeItem'])->middleware('permission:reminders.manage')->name('admin.email.items.store');
        Route::get('/email/items/{item}', [EmailController::class, 'editItem'])->name('admin.email.items.edit');
        Route::put('/email/items/{item}', [EmailController::class, 'updateItem'])->middleware('permission:reminders.manage')->name('admin.email.items.update');
        Route::post('/email/items/{item}/send', [EmailController::class, 'send'])->middleware('permission:reminders.manage')->name('admin.email.items.send');
        Route::get('/email/rules', [EmailController::class, 'rules'])->name('admin.email.rules');
        Route::get('/email/rules/new', [EmailController::class, 'createRule'])->middleware('permission:reminders.manage')->name('admin.email.rules.create');
        Route::post('/email/rules', [EmailController::class, 'storeRule'])->middleware('permission:reminders.manage')->name('admin.email.rules.store');
        Route::get('/email/rules/{rule}', [EmailController::class, 'editRule'])->name('admin.email.rules.edit');
        Route::put('/email/rules/{rule}', [EmailController::class, 'updateRule'])->middleware('permission:reminders.manage')->name('admin.email.rules.update');
        Route::get('/email/templates', [EmailController::class, 'templates'])->name('admin.email.templates');
        Route::get('/email/templates/new', [EmailController::class, 'createTemplate'])->middleware('permission:reminders.manage')->name('admin.email.templates.create');
        Route::post('/email/templates', [EmailController::class, 'storeTemplate'])->middleware('permission:reminders.manage')->name('admin.email.templates.store');
        Route::get('/email/templates/{template}', [EmailController::class, 'editTemplate'])->name('admin.email.templates.edit');
        Route::put('/email/templates/{template}', [EmailController::class, 'updateTemplate'])->middleware('permission:reminders.manage')->name('admin.email.templates.update');
        Route::get('/email/log', [EmailController::class, 'log'])->name('admin.email.log');
        Route::get('/email/log/{email}', [EmailController::class, 'showLog'])->name('admin.email.log.show');
    });

    Route::middleware(['auth', 'permission:services.manage'])->group(function () {
        Route::get('/services', [ServiceController::class, 'index'])->name('admin.services.index');
        Route::get('/services/new', [ServiceController::class, 'create'])->name('admin.services.create');
        Route::post('/services', [ServiceController::class, 'store'])->name('admin.services.store');
        Route::get('/services/{service}', [ServiceController::class, 'edit'])->name('admin.services.edit');
        Route::put('/services/{service}', [ServiceController::class, 'update'])->name('admin.services.update');
        Route::delete('/services/{service}', [ServiceController::class, 'destroy'])->name('admin.services.destroy');
    });

    Route::middleware(['auth', 'permission:blogs.manage'])->group(function () {
        Route::get('/blog', [BlogController::class, 'index'])->name('admin.blog.index');
        Route::get('/blog/new', [BlogController::class, 'create'])->name('admin.blog.create');
        Route::post('/blog', [BlogController::class, 'store'])->name('admin.blog.store');
        Route::get('/blog/{blog}', [BlogController::class, 'edit'])->name('admin.blog.edit');
        Route::put('/blog/{blog}', [BlogController::class, 'update'])->name('admin.blog.update');
        Route::delete('/blog/{blog}', [BlogController::class, 'destroy'])->name('admin.blog.destroy');
    });

    Route::middleware(['auth', 'permission:users.manage'])->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('admin.users.index');
        Route::get('/users/new', [UserController::class, 'create'])->name('admin.users.create');
        Route::post('/users', [UserController::class, 'store'])->name('admin.users.store');
        Route::get('/users/{user}', [UserController::class, 'edit'])->name('admin.users.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('admin.users.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('admin.users.destroy');
    });

    Route::middleware(['auth', 'permission:settings.manage'])->group(function () {
        Route::get('/settings', [SettingsController::class, 'index'])->name('admin.settings.index');
        Route::get('/settings/contact', [SettingsController::class, 'contact'])->name('admin.settings.contact');
        Route::put('/settings/contact', [SettingsController::class, 'updateContact'])->name('admin.settings.contact.update');
        Route::get('/settings/office', [SettingsController::class, 'office'])->name('admin.settings.office');
        Route::put('/settings/office', [SettingsController::class, 'updateOffice'])->name('admin.settings.office.update');
        Route::get('/settings/seo', [SettingsController::class, 'seo'])->name('admin.settings.seo');
        Route::put('/settings/seo', [SettingsController::class, 'updateSeo'])->name('admin.settings.seo.update');
        Route::get('/settings/enquiries', [SettingsController::class, 'enquiries'])->name('admin.settings.enquiries');
        Route::put('/settings/enquiries', [SettingsController::class, 'updateEnquiries'])->name('admin.settings.enquiries.update');
        Route::get('/settings/banner', [SettingsController::class, 'banner'])->name('admin.settings.banner');
        Route::put('/settings/banner', [SettingsController::class, 'updateBanner'])->name('admin.settings.banner.update');
        Route::get('/settings/social', [SettingsController::class, 'social'])->name('admin.settings.social');
        Route::put('/settings/social', [SettingsController::class, 'updateSocial'])->name('admin.settings.social.update');
    });
});
