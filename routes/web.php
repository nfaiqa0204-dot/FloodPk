<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::get('/login', function () {
    return view('login');
});

Route::get('/register', function () {
    return view('register');
});

Route::get('/forgot-password', function () {
    return view('forgot-password');
});

Route::get('/reset-password', function () {
    return view('reset-password');
});

Route::get('/dashboard', function () {
    // If not logged in, redirect to login? Or let view handle it like before.
    // Original handled it in JS. Keeping it simple.
    return view('user-dashboard');
});

Route::get('/volunteer-dashboard', function () {
    return view('volunteer-dashboard');
});

Route::get('/admin-dashboard', function () {
    return view('admin-dashboard');
});

Route::get('/report-flood', function () {
    return view('report-flood');
});

Route::get('/view-map', function () {
    return view('view-map');
});

Route::get('/edit-profile', function () {
    return view('edit-profile');
});
