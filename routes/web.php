<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\AchievementController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index']);

Auth::routes();

Route::get('/home', [HomeController::class, 'home'])->name('home');

Route::get('logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');

Route::group(['middleware' => ['auth', 'role:admin|superadmin']], function () {

    Route::get('/admin/dashboard', [HomeController::class, 'adminDashboard'])->name('adminDashboard');

    Route::get('/superadmin/dashboard', [HomeController::class, 'superadminDashboard'])->name('superadminDashboard');

    Route::resource('banner', BannerController::class);
    Route::resource('category', CategoryController::class);
    Route::resource('product', ProductController::class);
    Route::resource('achievement', AchievementController::class);
    Route::resource('about', AboutController::class);
    Route::resource('whychoose', WhyChooseController::class);

Route::resource('whychoosefeature', WhyChooseFeatureController::class);
});
