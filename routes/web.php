<?php

// This is the web routes file.

use Illuminate\Support\Facades\Route;

// Landing page
Route::view('/', 'welcome')->name('home');

// Login route for authentication redirect
Route::get('/login', fn () => redirect('/admin'))->name('login');
