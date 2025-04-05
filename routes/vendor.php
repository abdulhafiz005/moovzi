<?php
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', 'Vendor\DashboardController@index')->name('vendor.dashboard')->middleware('vendor.auth');

Route::post('bookings/get_new_booking_list/{status}','Vendor\BookingController@getnewbookingList')->name('vendor.getnewbookingList')->middleware('vendor.auth');

Route::get('bookings/list_new','Vendor\BookingController@index_new')->name('vendor.bookings.list.new')->middleware('vendor.auth');
Route::get('bookings/list_rejected','Vendor\BookingController@index_rejected')->name('vendor.bookings.list.rejected')->middleware('vendor.auth');
Route::get('bookings/list_delivered','Vendor\BookingController@index_delivered')->name('vendor.bookings.list.delivered')->middleware('vendor.auth');
Route::post('bookings/getdeliveredbookingList','Vendor\BookingController@getdeliveredbookingList')->name('vendor.getdeliveredbookingList')->middleware('vendor.auth');

Route::get('bookings/list','Vendor\BookingController@index')->name('vendor.bookings.list')->middleware('vendor.auth');
Route::post('bookings/get_booking_list','Vendor\BookingController@getbookingList')->name('vendor.getbookingList')->middleware('vendor.auth');
Route::get('bookings/view/{id}','Vendor\BookingController@view')->name('vendor.bookings.view');
Route::get('bookings/qoutes/{id}/{type}','Vendor\BookingController@booking_qoutes')->name('vendor.booking.qoutes')->middleware('vendor.auth');
Route::post('bookings/get_booking_qoutes/{id}','Vendor\BookingController@getBookingQouteList')->name('vendor.getBookingQouteList')->middleware('vendor.auth');
Route::get('bookings/send/qoutes/{id}','Vendor\BookingController@send_quote')->name('vendor.booking.sendquote')->middleware('vendor.auth');
Route::post('bookings/send/qoute/{id}','Vendor\BookingController@submit_quote')->name('vendor.quote.submit')->middleware('vendor.auth');

//Earnings
Route::get('earnings/list','Vendor\EarningController@index')->name('vendor.earnings.list')->middleware('vendor.auth');
Route::match(['get', 'post'], 'bookings/get_earning_list/{from?}/{to?}', 'Vendor\EarningController@getearningList')->name('vendor.getearningList')->middleware('vendor.auth');

//Vendor
Route::get('profile','Vendor\CompaniesController@create')->name('vendor.profile.edit')->middleware('vendor.auth');
Route::post('profile/submit','Vendor\CompaniesController@submit')->name('vendor.profile.submit')->middleware('vendor.auth');


Route::get("user_cards", "Vendor\UserCardController@index")->name('user_cards.list')->middleware('vendor.auth');
Route::post("user_cards/getdeligateList", "Vendor\UserCardController@getcategoryList")->name('getuser_cards')->middleware('vendor.auth');
Route::get("user_cards/create", "Vendor\UserCardController@create")->name('user_cards.create')->middleware('vendor.auth');
Route::post("categories/change_status", "Vendor\UserCardController@change_status")->name('categories.change_status')->middleware('vendor.auth');
Route::get("user_cards/edit/{id}", "Vendor\UserCardController@edit")->name('user_cards.edit')->middleware('vendor.auth');
Route::get("user_cards/delete/{id}", "Vendor\UserCardController@destroy")->name('user_cards.destroy')->middleware('vendor.auth');
Route::get("user_cards/make_default/{id}", "Vendor\UserCardController@make_default")->name('user_cards.make_default')->middleware('vendor.auth');
Route::post("save_user_cards", "Vendor\UserCardController@store")->name('user_cards.store')->middleware('vendor.auth');