<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::group(['middleware' => 'isLogin', 'cekRole:admin,user'], function () {
    Route::prefix('/')->group(function () {
        Route::get('/admindash', [DashboardController::class, 'admin'])->name('layouts.index');;

    });

});

Route::get('/login', [AuthController::class, 'index']);
Route::post('/login/auth', [AuthController::class, 'auth'])->name('login.auth');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'index']);
Route::post('/register/store', [RegisterController::class, 'store'])->name('student.store');


Route::get('/', [BerandaController::class, 'index'])->name('layouts.user.master');;
// Route::get('/admin', [DashboardController::class, 'admin']);

Route::resource('categories', CategoryController::class);
// Route::resource('news', NewsController::class);

Route::controller(NewsController::class)->prefix('news')->group(function(){
    Route::get('/', 'index')->name('news.index');
    Route::get('/create', 'create')->name('news.create');
    Route::get('/edit/{news}', 'edit')->name('news.edit');
    Route::post('/store', 'store')->name('news.store');
    Route::put('/update/{news}', 'update')->name('news.update');
    Route::post('/upload-img', 'uploadImage')->name('news.uploadImage');
    Route::delete('/delete/{news}', 'destroy')->name('news.destroy');
});






