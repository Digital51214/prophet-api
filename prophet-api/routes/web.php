<?php

use Illuminate\Support\Facades\Route;


Route::get('/', function () { return view('login'); });
Route::get('/signup', function () { return view('signup'); });
Route::get('/dashboard', function () { return view('prophet-dashboard'); });