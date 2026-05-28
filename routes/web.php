<?php

use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//   return view('welcome');
// })->name('home');

Route::get('/', [SiteController::class, 'index'])->name('home');
Route::get('/about-us', [SiteController::class, 'aboutus'])->name('about');
Route::get('/services', [SiteController::class, 'services'])->name('services');
Route::get('/projects', [SiteController::class, 'projects'])->name('projects');
Route::get('/contact-us', [SiteController::class, 'contactus'])->name('contact');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

require __DIR__.'/settings.php';
