<?php

use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
Route::get('/robots.txt', function () {
    return response("User-agent: *\nAllow: /\n\nSitemap: ".rtrim(config('app.url'), '/')."/sitemap.xml\n",
        200, ['Content-Type' => 'text/plain; charset=UTF-8']);
});
Route::permanentRedirect('/about-us', '/tentang-kami');
Route::permanentRedirect('/contact-us', '/kontak');
Route::view('/tentang-kami', 'about')->name('about');
Route::view('/kontak', 'contact')->name('contact');
Route::redirect('/layanan', '/layanan/design-engineering')->name('services.index');
Route::get('/layanan/{service}', ServiceController::class)->name('services.show');
Route::get('/proyek/{project?}', ProjectController::class)->name('projects.show');
