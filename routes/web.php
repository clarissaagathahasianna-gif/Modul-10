<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return ('selamat datang di halaman utama!');
});

Route::get('/hello', function () {
    return 'Hello, Clarissa Agatha';
});

Route::get('/user/{clarissa}', function ($name){
    return "Nama saya $name";
});

Route::get('/greet/{name?}', function ($name = 'Agatha') {
    return "Halo, $name";
});

Route::get('/profile',function () {
    return view('profile');
});

Route::get('about', function() {
    return view('about', ['name' => 'Clarissa Agatha']);
});

Route::get('/home', function () {
    return 'Halo, Ini adalah halaman Home';
}) ->name('home.page');
