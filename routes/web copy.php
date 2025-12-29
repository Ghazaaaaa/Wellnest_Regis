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
    return view('index');
})->name('home');


Route::resource('visitor-registration', \App\Http\Controllers\Visitor\RegistrationController::class);
Route::resource('exhibitor-registration', \App\Http\Controllers\Exhibitor\RegistrationController::class);
Route::get('visitor-registration-success', function () {
    return view('visitor.registration.success');
})->name('visitor-registration.success');
Route::get('exhibitor-registration-success', function () {
    return view('exhibitor.registration.success');
})->name('exhibitor-registration.success');


Route::get('/under-construction', function () {
    return view('under-construction');
})->name('under-construction');