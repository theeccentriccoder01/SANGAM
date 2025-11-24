<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect('/profile'));
Route::get('/profile', function () { return view('profile'); });
