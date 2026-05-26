<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\AchievementController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\WhyChooseController;
use App\Http\Controllers\WhyChooseFeatureController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index']);

Auth::routes();

Route::get('/home', [HomeController::class, 'home'])->name('home');
// web.php

Route::get('/shop', [HomeController::class, 'shop'])->name('shop');
Route::get('/shop-detail/{slug}', [HomeController::class, 'shopDetail'])->name('shop.detail');
Route::get('/about-us', [HomeController::class, 'aboutUs'])->name('about-us');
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
    Route::resource('testimonial', TestimonialController::class);
    Route::resource('blog', BlogController::class);
});
