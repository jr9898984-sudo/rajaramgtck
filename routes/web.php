<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('website_view/header');
});

Route::get('/about-us', function () {
    return view('website_view/header');
});

Route::get('/service', function () {
    return view('website_view/header');
});

Route::get('/contact', function () {
    return view('website_view/header');
});

Route::post('/sendDeatils', function () {
    return view('website_view/header');
});
