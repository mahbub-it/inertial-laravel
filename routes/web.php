<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::inertia('/', 'Welcome')->name('welcome');

// Route::get('/', function () {
//     return view('welcome');
// });
