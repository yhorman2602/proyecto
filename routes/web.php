<?php

use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('layout/index');
});
Route::get('/nosotros', function () {
    return view('nosotros');
});
Route::get('/logros', function () {
    return view('logros');
});
Route::get('/primaria', function () {
    return view('primaria');
});
Route::get('/secundaria', function () {
    return view('secundaria');
});
Route::get('/areas', function () {
    return view('areas');
});
Route::get('/contacto', function () {
    return view('contacto');
});
Route::get('/noticias', function () {
    return view('noticias');
});