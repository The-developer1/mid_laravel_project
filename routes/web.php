<?php

use App\Http\Controllers\ClientController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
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

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::middleware('auth')->group(function () {
    Route::view('about', 'about')->name('about');

    Route::get('users', [\App\Http\Controllers\UserController::class, 'index'])->name('users.index');

    Route::get('profile', [\App\Http\Controllers\ProfileController::class, 'show'])->name('profile.show');
    Route::put('profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');

    Route::resource('roles', RoleController::class);
    Route::resource('users', UserController::class);
    Route::resource('clients', ClientController::class);

    Route::get('getDT', [\App\Http\Controllers\ClientController::class, 'getDT'])->name('clients.getDT');
    Route::post('clients_delete_ajax', [\App\Http\Controllers\ClientController::class, 'client_delete'])->name('clients.delete.ajax');

});







use App\Http\Controllers\TestController;

Route::get('/send-test-email', [TestController::class, 'testSendEmail']);










use App\Http\Controllers\PasswordResetController;

// صفحة طلب الرمز
Route::get('forgot-password', function(){ return view('forgot-password'); })->name('password.request');
Route::post('forgot-password', [PasswordResetController::class, 'sendCode'])->name('password.sendCode');

// صفحة إدخال الرمز وتغيير كلمة السر
Route::get('reset-password', function(){ return view('reset-password'); })->name('password.reset');
Route::post('reset-password', [PasswordResetController::class, 'verifyCode'])->name('password.verifyCode');
