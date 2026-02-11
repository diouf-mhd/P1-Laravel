<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::get('/login', function () {
    return view('login');
});

//////////////////////////////////////////////////////////

Route::get('/register', function () {
    return view('register');
});

/////////////////////////////////////////////////////////

Route::get('/forgot-password', function () {
    return view('forgot-password');
});
///////////////////////////////
Route::get('/tables', function () {
    return view('tables');
});
/////////////////////////////////////////////////////////

Route::get('/cards', function () {
    return view('cards');
});

//////////////////////////////////////////
Route::get('/utilities-other', function () {
    return view('utilities-other');
});
