<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('login');
// });

Route::get('/login',[MainController::class,'showlogin']);
Route::post('/login',[MainController::class,'login'])->name('login');

Route::get('/',[MainController::class,'showregister'])->name('showregister');
Route::post('/register',[MainController::class,'register'])->name('register');

// user ka route hai
Route::get('/index',[UserController::class,'index'])->name('user.index');


// admin ka route hai
Route::get('/admin_index',[AdminController::class,'index'])->name('admin.index');

