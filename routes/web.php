<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ETributeController;

/*
|--------------------------------------------------------------------------
| E-Tribute Portal Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application.
| These routes are loaded by the RouteServiceProvider and all of them
| will be assigned to the "web" middleware group.
|
*/

// Main Landing Page
Route::get('/', [ETributeController::class, 'index'])->name('home');

// Submit Tribute (POST) - FIXED: Changed name to 'tribute.submit'
// Route::post('/tribute/submit', [ETributeController::class, 'store'])->name('tribute.submit');
Route::post('/tribute-submit', [ETributeController::class, 'submit'])->name('tribute.submit');

// Get Live Tributes (AJAX) - FIXED: Changed name to 'tribute.live'
Route::get('/tribute/live', [ETributeController::class, 'getLiveTributes'])->name('tribute.live');

// View Certificate
Route::get('/certificate/{id}', [ETributeController::class, 'download'])->name('certificate.download');

Route::get('/message', [ETributeController::class, 'message'])->name('message');
Route::get('/biography', [ETributeController::class, 'biography'])->name('biography');
Route::get('/about-us', [ETributeController::class, 'about'])->name('about');
Route::get('/gallery', [ETributeController::class, 'gallery'])->name('gallery');
Route::get('/contact', [ETributeController::class, 'contact'])->name('contact');