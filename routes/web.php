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


Route::get('/', [App\Http\Controllers\Front\HomeController::class, 'index'])->name('home');
Route::get('/contactus', [App\Http\Controllers\Front\HomeController::class, 'contactus'])->name('contactus');
Route::get('/privacy-policy', [App\Http\Controllers\Front\HomeController::class, 'privacypolicy'])->name('privacy-policy');
Route::get('/terms-and-conditions', [App\Http\Controllers\Front\HomeController::class, 'termsandconditions'])->name('terms-and-conditions');
Route::post('/join-request', [App\Http\Controllers\Front\HomeController::class, 'storeJoinRequest'])->name('join_request.store');
Route::post('/contact-us', [App\Http\Controllers\Front\HomeController::class, 'storecontactus'])->name('contactus.submit');
Route::get('/access-restricted', 'Admin\AuthController@access_restricted')->name('admin.access_restricted');
Route::get('/admin', 'Admin\AuthController@login')->name('admin.login');
Route::post('admin/check_login', 'Admin\AuthController@check_login')->name('admin.check_login');
Route::get('/admin/logout', 'Admin\AuthController@logout')->name('admin.logout');

Route::get('company/create',[App\Http\Controllers\Front\HomeController::class, 'creatAccount'])->name('company.fornt.create');
Route::post('company/submit',[App\Http\Controllers\Front\HomeController::class, 'submit'])->name('company.fornt.submit');

//vendor auth routes
Route::get('/vendor', 'Vendor\AuthController@login')->name('vendor.login');
Route::post('vendor/check_login', 'Vendor\AuthController@check_login')->name('vendor.check_login');
Route::get('/vendor/logout', 'Vendor\AuthController@logout')->name('vendor.logout');

// socail login page
Route::get('/login', 'User\SocailLoginController@userLogin')->name('user.login');

//Customer Reset Password
Route::get('/resetPassword/{token}', 'User\AuthController@reset_password')->name('user.reset.password');

Route::post('/setPassword', 'User\AuthController@set_password')->name('user.password_set');




//Google
Route::get('/login/google', [App\Http\Controllers\User\SocailLoginController::class, 'redirectToGoogle'])->name('login.google');
Route::get('/login/google/callback', [App\Http\Controllers\User\SocailLoginController::class, 'handleGoogleCallback']);
//Facebook
Route::get('/login/facebook', [App\Http\Controllers\User\SocailLoginController::class, 'redirectToFacebook'])->name('login.facebook');
Route::get('/login/facebook/callback', [App\Http\Controllers\User\SocailLoginController::class, 'handleFacebookCallback']);
//apple
Route::get('/login/apple', [App\Http\Controllers\User\SocailLoginController::class, 'redirectToApple'])->name('login.apple');
Route::get('/login/apple/callback', [App\Http\Controllers\User\SocailLoginController::class, 'handleAppleCallback']);


Route::get('/encrypt', function(){
    return encrypt(1);
});