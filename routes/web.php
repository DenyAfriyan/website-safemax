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

Route::view('/about', 'about')->name('about');
Route::view('/contact', 'contact')->name('contact');
Route::redirect('/services', '/services/design-engineering')->name('services.index');
Route::get('/services/{service}', ServiceController::class)->name('services.show');
Route::get('/projects/{project?}', ProjectController::class)->name('projects.show');
