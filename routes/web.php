<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('home');

// });
route::redirect('/','/user');
Route::resource('/user',UserController::class);
