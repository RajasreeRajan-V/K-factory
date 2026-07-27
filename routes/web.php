<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserInteriorController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\AboutUsController;
use App\Http\Controllers\ContactUsController;


use Illuminate\Support\Facades\Route;
Route::get('/symlink', [UserInteriorController::class, 'handleSymlink']);



Route::get('/', [UserInteriorController::class, 'index'])->name('welcome'); 
Route::get('/about', [UserInteriorController::class, 'about'])->name('about'); 
Route::get('/services', [UserInteriorController::class, 'services'])->name('services'); 
Route::get('/gallery', [UserInteriorController::class, 'gallery'])->name('gallery'); 
Route::get('/single/{id}', [UserInteriorController::class, 'single_gallery'])->name('single');

Route::resource('contact', ContactUsController::class);

Route::get('/single/{id}', [UserInteriorController::class, 'single_gallery'])->name('single');

Route::get('/projects', [UserInteriorController::class, 'projects'])->name('projects');




require __DIR__.'/auth.php';
