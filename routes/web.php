<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});


// _03_ Menampilkan View
Route::get('/hello', function () {
    return view('_03_Menampilkan_View.hello', [
        "name" => "Yoga"
    ]);
});

Route::get('/world', function () {
    return view('_03_Menampilkan_View.hello.world', [
        "name" => "Yoga"
    ]);
});

