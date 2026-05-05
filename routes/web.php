<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('beranda', function () {
    return view('blog_malikussaleh/Beranda');
});
Route::get('arc', function () {
    return view('blog_malikussaleh/Arc');
});
Route::get('film', function () {
    return view('blog_malikussaleh/film');
});

Route::get('profil', function () {
    return view('blog_malikussaleh/profil');
});

Route::get('porto', function () {
    return view('blog_malikussaleh/portofolio');
});
