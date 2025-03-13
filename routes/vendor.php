<?php
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', 'Vendor\DashboardController@index')->name('vendor.dashboard');

Route::post('bookings/get_new_booking_list/{status}','Vendor\BookingController@getnewbookingList')->name('vendor.getnewbookingList');

Route::get('bookings/list_new','Vendor\BookingController@index_new')->name('vendor.bookings.list.new');
Route::get('bookings/list_rejected','Vendor\BookingController@index_rejected')->name('vendor.bookings.list.rejected');
Route::get('bookings/list_delivered','Vendor\BookingController@index_delivered')->name('vendor.bookings.list.delivered');
Route::post('bookings/getdeliveredbookingList','Vendor\BookingController@getdeliveredbookingList')->name('vendor.getdeliveredbookingList');

Route::get('bookings/list','Vendor\BookingController@index')->name('vendor.bookings.list');
Route::post('bookings/get_booking_list','Vendor\BookingController@getbookingList')->name('vendor.getbookingList');
Route::get('bookings/view/{id}','Vendor\BookingController@view')->name('vendor.bookings.view');

//Earnings
Route::get('earnings/list','Vendor\EarningController@index')->name('vendor.earnings.list');
Route::match(['get', 'post'], 'bookings/get_earning_list/{from?}/{to?}', 'Vendor\EarningController@getearningList')->name('vendor.getearningList');

//Vendor
Route::get('profile','Vendor\CompaniesController@create')->name('vendor.profile.edit');
Route::post('profile/submit','Vendor\CompaniesController@submit')->name('vendor.profile.submit');