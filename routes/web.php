<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

//Route::get('/', function () {
//    return view('index');
//})->name('home');

Route::get('/', [ProductController::class, 'home']);
Route::get('/about', [ProductController::class, 'about']);
Route::get('/menu', [ProductController::class, 'menu']);
Route::get('/review', [ProductController::class, 'review']);
Route::get('/contact', [ProductController::class, 'contact']);
Route::get('/register', [ProductController::class, 'register']);
Route::get('/login', [ProductController::class, 'login']);
Route::post('/contact_submit', [ProductController::class, 'contact_submit'])
    ->name('contact.submit');
Route::post('/register_submit', [ProductController::class, 'register_submit'])
    ->name('register.submit');
