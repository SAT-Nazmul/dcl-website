<?php

use App\Http\Controllers\Frontend\EnquiryController;
use App\Http\Controllers\Frontend\HealthController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\PageController;
use App\Support\PublicSite;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/services/{slug}', [PageController::class, 'service'])->name('services.show');
Route::get('/blog', [PageController::class, 'blog'])->name('blog');
Route::get('/blog/category/{category}', [PageController::class, 'blog'])->name('blog.category');
Route::get('/blog/{slug}', [PageController::class, 'article'])->name('blog.show');
Route::redirect('/updates', '/blog');
Route::get('/updates/{slug}', fn (string $slug) => redirect()->route('blog.show', $slug));
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/consultation', [PageController::class, 'consultation'])->name('consultation');
Route::post('/enquiries', [EnquiryController::class, 'store'])->middleware('throttle:5,1')->name('enquiries.store');
Route::get('/health', HealthController::class)->name('health');

Route::fallback(function () {
    if (request()->is('admin') || request()->is('admin/*')) {
        abort(404);
    }

    return response()->view('frontend.not-found', app(PublicSite::class)->data(), 404);
});

require __DIR__.'/admin.php';
