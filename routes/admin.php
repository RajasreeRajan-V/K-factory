<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\AboutUsController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\FeatureController;
use App\Http\Controllers\Admin\AdvertisementController;
use App\Http\Controllers\Admin\ContactsUsController;
use App\Http\Controllers\Admin\ProductController;

use Illuminate\Support\Facades\Route;

Route::name('admin.')->group(function () {
    Route::post("/do-login", [LoginController::class,'doLogin'])->name('do.login');


     Route::middleware(['auth:admin'])->group(function () {
        Route::get("/dashboard", [DashboardController::class,'dashboard'])->name('dashboard');

        Route::resource('/about-us', AboutUsController::class);
        Route::resource("/gallery", GalleryController::class);
        Route::resource("/services", ServiceController::class);
        Route::resource("/feature", FeatureController::class);
        Route::resource("/ads", AdvertisementController::class);
        Route::resource("/contactUs", ContactsUsController::class);

        Route::post('/contactUs/reply', [ContactsUsController::class, 'reply'])->name('contactUs.reply');
        // Add logout route (optional)
        Route::post("/logout", [LoginController::class,'logout'])->name('logout');

        Route::resource("/products", ProductController::class);
    });

});