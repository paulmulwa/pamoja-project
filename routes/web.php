<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Backend\AboutController;
use App\Http\Controllers\Backend\ChoseUsController;
use App\Http\Controllers\Backend\FrontendController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\ProfileController;
use App\Models\AboutUs;
use App\Models\ChoseUs;
use Illuminate\Support\Facades\Route;





Route::get('/', function () {
    return view('home.index');
});
Route::get('/dashboard', function () {
    return view('admin.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
require __DIR__.'/auth.php';
Route::get('/admin/logout', [AdminController::class, 'AdminLogout'])->name('admin.logout');
Route::post('/admin/login', [AdminController::class, 'AdminLogin'])->name('admin.login');
Route::get('/verify', [AdminController::class, 'ShowVerification'])->name('custom.verification.form');
Route::post('/verify', [AdminController::class, 'VerificationVerify'])->name('custom.verification.verify');
Route::middleware('auth')->group(function () {
Route::get('/profile', [AdminController::class, 'AdminProfile'])->name('admin.profile');
Route::post('/profile/store', [AdminController::class, 'ProfileStore'])->name('profile.store');
Route::post('/admin/password/update', [AdminController::class, 'PasswordUpdate'])->name('admin.password.update');

});


Route::controller(FrontendController::class)->group(function(){
    Route::get('/get/slider', 'GetSlider')->name('get.slider');
    Route::post('/update/slider/{id}', 'UpdateSlider')->name('update.slider');
    Route::get('/get/about', 'GetAbout')->name('get.about');
    Route::post('/update/about/{id}', 'UpdateAbout')->name('update.about');
});

Route::controller(AboutController::class)->group(function(){
    Route::get('/get/about', 'GetAbout')->name('get.about');
    Route::post('/update/about/{id}', 'UpdateAbout')->name('update.about');
});

Route::controller(ChoseUsController::class)->group(function(){
    Route::get('/all/chose', 'AllChoseUs')->name('all.chose');
    Route::get('/add/chose', 'AddChoseUs')->name('add.chose');
    Route::post('/store/chose', 'StoreChoseUs')->name('store.chose');
    Route::get('/edit/chose/{id}', 'EditChoseUs')->name('edit.chose');
    Route::post('/update/chose', 'UpdateChoseUs')->name('update.chose');
    Route::get('/delete/chose/{id}', 'DeleteChoseUs')->name('delete.chose');

});



Route::controller(IndexController::class)->group(function () {
    Route::get('/about', 'About')->name('about.page');
    Route::get('/contact', 'Contact')->name('contact.page');
    Route::get('/project', 'Projects')->name('project.page');
    Route::get('/blog', 'Blog')->name('blog.page');
});
Route::get('/home', function () {
    return view('home.index');
})->name('home.index');

