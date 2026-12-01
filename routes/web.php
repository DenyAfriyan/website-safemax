<?php

use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::view('/tentang-kami', 'about')->name('about');
Route::view('/kontak', 'contact')->name('contact');
Route::redirect('/layanan', '/layanan/design-engineering')->name('services.index');
Route::get('/layanan/{service}', ServiceController::class)->name('services.show');
Route::get('/proyek/{project?}', ProjectController::class)->name('projects.show');
