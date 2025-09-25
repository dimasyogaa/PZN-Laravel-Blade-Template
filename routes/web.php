<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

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


// _05_ HTML Encoding
Route::get('/html-encoding', function (Request $request) {
    return view('_05_HTML_Encoding.html-encoding', ["name" => $request->input("name")]);
});

