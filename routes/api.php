<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::namespace('Api\v1')->prefix("v1")->name("api.v1.")->group(function(){

    //basic
    Route::post('country_list','BasicController@country_list')->name('country_list');
    Route::post('language_list','BasicController@language_list')->name('language_list');
    Route::post('activity_list','BasicController@activity_list')->name('activity_list');


    Route::post('register','AuthController@register')->name('register');
    Route::post('resend_otp','AuthController@resend_otp')->name('resend_otp');
    Route::post('verify_otp','AuthController@verify_otp')->name('verify_otp');
    Route::post('user_image_submit','AuthController@user_image_submit')->name('user_image_submit');

    Route::post('login_with_phone','AuthController@login_with_phone')->name('login_with_phone');
    Route::post('verify_login_otp','AuthController@verify_login_otp')->name('verify_login_otp');


    Route::post('bookings/store','Customer\BookingController@store')->name('bookings.store');

    Route::get('bookings/qoutes/{id}','Customer\BookingController@qoutes')->name('bookings.qoutes');

    Route::post('bookings/approve_qoute/{id}','Customer\BookingController@approve_qoute')->name('bookings.approve.qoutes');
    
});


   


//Facebook
Route::get('/login/facebook', [App\Http\Controllers\Api\v1\AuthController::class, 'redirectToFacebook'])->name('login.facebook');
Route::get('/login/facebook/callback', [App\Http\Controllers\Api\v1\AuthController::class, 'handleFacebookCallback']);
