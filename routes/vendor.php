<?php

use Illuminate\Support\Facades\Route;

Route::post('profile/submit', 'Vendor\CompaniesController@submit')->name('vendor.profile.submit');

Route::get('bookings/view/{id}', 'Vendor\BookingController@view')->name('vendor.bookings.view');

Route::post("save_user_cards", "Vendor\UserCardController@store")->name('user_cards.store');

Route::middleware(['vendor.auth'])->group(function () {
    
    
    

    Route::get('/dashboard', 'Vendor\DashboardController@index')->name('vendor.dashboard');

    Route::post('bookings/get_new_booking_list/{status}', 'Vendor\BookingController@getnewbookingList')->name('vendor.getnewbookingList');

    Route::get('bookings/list_new', 'Vendor\BookingController@index_new')->name('vendor.bookings.list.new');
    Route::get('bookings/list_rejected', 'Vendor\BookingController@index_rejected')->name('vendor.bookings.list.rejected');
    Route::get('bookings/list_delivered', 'Vendor\BookingController@index_delivered')->name('vendor.bookings.list.delivered');
    Route::post('bookings/getdeliveredbookingList', 'Vendor\BookingController@getdeliveredbookingList')->name('vendor.getdeliveredbookingList');

    Route::get('bookings/list', 'Vendor\BookingController@index')->name('vendor.bookings.list');
    Route::post('bookings/get_booking_list', 'Vendor\BookingController@getbookingList')->name('vendor.getbookingList');
    Route::get('bookings/qoutes/{id}/{type}', 'Vendor\BookingController@booking_qoutes')->name('vendor.booking.qoutes');
    Route::post('bookings/get_booking_qoutes/{id}', 'Vendor\BookingController@getBookingQouteList')->name('vendor.getBookingQouteList');
    Route::get('bookings/send/qoutes/{id}', 'Vendor\BookingController@send_quote')->name('vendor.booking.sendquote');
    Route::post('bookings/send/qoute/{id}', 'Vendor\BookingController@submit_quote')->name('vendor.quote.submit');

    # Earnings
    Route::get('earnings/list', 'Vendor\EarningController@index')->name('vendor.earnings.list');
    Route::match(['get', 'post'], 'bookings/get_earning_list/{from?}/{to?}', 'Vendor\EarningController@getearningList')->name('vendor.getearningList');

    # Vendor
    Route::get('profile', 'Vendor\CompaniesController@create')->name('vendor.profile.edit');

    # User Cards
    Route::get("user_cards", "Vendor\UserCardController@index")->name('user_cards.list');
    Route::post("user_cards/getdeligateList", "Vendor\UserCardController@getcategoryList")->name('getuser_cards');
    Route::get("user_cards/create", "Vendor\UserCardController@create")->name('user_cards.create');
    Route::post("categories/change_status", "Vendor\UserCardController@change_status")->name('categories.change_status');
    Route::get("user_cards/edit/{id}", "Vendor\UserCardController@edit")->name('user_cards.edit');
    Route::get("user_cards/delete/{id}", "Vendor\UserCardController@destroy")->name('user_cards.destroy');
    Route::get("user_cards/make_default/{id}", "Vendor\UserCardController@make_default")->name('user_cards.make_default');

    # Users
    Route::prefix('vendor_users')->group(function () {

        Route::get("/", "Vendor\UserController@index")->name('vendor_users.list');
        Route::get("/create", "Vendor\UserController@create")->name('vendor_users.create');
        Route::post("/store", "Vendor\UserController@store")->name('vendor_users.store');
        Route::post("/update/{id}", "Vendor\UserController@update")->name('vendor_users.update');
        Route::get("/edit/{id}", "Vendor\UserController@edit")->name('vendor_users.edit');
        Route::get("/delete/{id}", "Vendor\UserController@destroy")->name('vendor_users.destroy');

    });

});

Route::get('create-password/{token}', [App\Http\Controllers\Vendor\VendorPasswordController::class, 'showResetForm'])->name('vendor-password.reset');
Route::post('set-password', [App\Http\Controllers\Vendor\VendorPasswordController::class, 'resetPassword'])->name('vendor-password.update');