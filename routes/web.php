<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

use App\Http\Controllers\PropertyController;
use App\Http\Controllers\FrontendController;
Route::get('/', [FrontendController::class, 'index'])->name('home');
Route::post('/inquire', [FrontendController::class, 'inquire'])->name('home.inquire');


// Add this right below Route::post('/inquire', ...) in routes/web.php
Route::post('/chat/send', [FrontendController::class, 'chat'])->name('home.chat');

// Admin Panel (All grouped cleanly under /admin and admin.* names)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn () => redirect()->route('admin.properties.index'));
    Route::resource('properties', PropertyController::class);
    Route::get('leads', [PropertyController::class, 'leads'])->name('leads.index');
    Route::get('appointments', [PropertyController::class, 'appointments'])->name('appointments.index');
});
