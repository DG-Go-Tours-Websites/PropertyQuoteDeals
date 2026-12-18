<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::controller(SiteController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/services', 'services')->name('services');
    Route::get('/services/{slug}', 'service')->name('service');
    Route::get('/areas', 'areas')->name('areas');
    Route::get('/areas/{slug}', 'area')->name('area');
    Route::get('/faqs', 'faqs')->name('faqs');
    Route::get('/reviews', 'reviews')->name('reviews');
    Route::get('/contact', 'contact')->name('contact');
    Route::get('/about', 'page')->defaults('slug', 'about')->name('about');
    Route::get('/privacy-policy', 'page')->defaults('slug', 'privacy-policy')->name('privacy');
    Route::get('/terms', 'page')->defaults('slug', 'terms')->name('terms');
    Route::get('/sitemap.xml', 'sitemap');
    Route::get('/robots.txt', 'robots');
});

// URLs used by the previous WordPress site.
Route::permanentRedirect('/about-us', '/about');
Route::permanentRedirect('/contact-us', '/contact');
Route::redirect('/login', '/admin/login');

Route::post('/enquiry/{category}', [EnquiryController::class, 'store'])->middleware('throttle:enquiry')->name('enquiry.store');
Route::get('/thank-you', [EnquiryController::class, 'thankYou'])->name('thank-you');

Route::prefix('admin')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [Admin\AuthController::class, 'show'])->name('login');
        Route::post('/login', [Admin\AuthController::class, 'login'])->middleware('throttle:login');
    });

    Route::middleware(['auth', 'admin'])->name('admin.')->group(function () {
        Route::post('/logout', [Admin\AuthController::class, 'logout'])->name('logout');
        Route::get('/', Admin\DashboardController::class)->name('dashboard');

        Route::controller(Admin\EnquiryController::class)->prefix('enquiries')->name('enquiries.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/export', 'export')->name('export');
            Route::get('/{enquiry}', 'show')->name('show');
            Route::put('/{enquiry}', 'update')->name('update');
            Route::delete('/{enquiry}', 'destroy')->middleware('admin:admin')->name('destroy');
            Route::post('/{enquiry}/notes', 'note')->name('note');
            Route::post('/{enquiry}/send', 'send')->name('send');
            Route::post('/{enquiry}/retry-crm', 'retry')->name('retry');
            Route::get('/{enquiry}/files/{file}', 'file')->name('file');
        });

        Route::middleware('admin:admin')->group(function () {
            Route::get('/settings/{section?}', [Admin\SettingsController::class, 'edit'])->name('settings');
            Route::put('/settings', [Admin\SettingsController::class, 'update'])->name('settings.update');

            Route::controller(Admin\LeadSheetController::class)->prefix('lead-sheet')->name('lead-sheet.')->group(function () {
                Route::get('/', 'edit')->name('edit');
                Route::put('/', 'update')->name('update');
                Route::post('/test', 'test')->name('test');
                Route::post('/sync', 'sync')->name('sync');
                Route::delete('/', 'disconnect')->name('disconnect');
            });
        });

        // Website content: administrators and editors. Contributors work on enquiries only.
        Route::middleware('admin:editor')->group(function () {
            Route::controller(Admin\MediaController::class)->prefix('media')->name('media.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::post('/', 'store')->name('store');
                Route::delete('/{media}', 'destroy')->name('destroy');
            });

            // Services, categories, areas, pages, testimonials, FAQs, companies (users: administrators only).
            Route::controller(Admin\ResourceController::class)->prefix('manage/{resource}')->name('resource.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{id}/edit', 'edit')->name('edit');
                Route::put('/{id}', 'update')->name('update');
                Route::delete('/{id}', 'destroy')->name('destroy');
                Route::post('/{id}/toggle/{field}', 'toggle')->name('toggle');
                Route::post('/{id}/move/{direction}', 'move')->name('move');
            });
        });
    });
});
