<?php

use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('index');
})->name('inicio');
Route::get('formulario', function () {
    return view('formulario');
})->name('formulario');

route::post('/store', 'RegisterController@store')->name('registroPost');

Auth::routes();

Route::get('/home', 'HomeController@index')->name('home');
