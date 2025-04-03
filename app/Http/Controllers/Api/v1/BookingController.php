<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Company;
use App\Models\TruckType;
use App\Models\DriverDetail;
use App\Models\Booking;
use App\Models\BookingHomeRelocation;
use App\Models\BookingPicture;
use App\Models\BookingQoute;
use App\Models\Category;
use Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\LaravelAdapter;
use DB;
use Carbon\Carbon;
use App\Mail\CustomerRequestMail;
use App\Mail\DriverRequestMail;
use App\Mail\DriverQoutedRequest;
use App\Models\BookingItemDelivery;
use App\Models\BookingOfficeRelocation;
use App\Models\BookingStorageService;
use App\Models\BookingVehicleRecovery;
use App\Models\BookingVehicleRelocation;
use App\Models\UserRating;
use Mail;

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    public function createBooking(Request $request)
    {
        $status = "1";
        $message = "Booking Created";
        $o_data = [];
        $errors = [];
        $rules = [
            'access_token' => 'required',
            'category_id' => 'required',
            'step_id' => 'required',
        ];        
        $messages = [
            'access_token.required' => trans('validation.access_token_required'),
        ];
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            $message = trans('validation.validation_error_occured');
            $errors = $validator->messages();
            return response()->json([
                'status' => "0",
                'message' => $message,
                'error' => (object) $errors,
            ], 200);
        }

        $category = Category::find($request->category_id);
        if(!$category){
            $message = "Invalid Category";
            $status = "0";
            return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 422);
        }

        $categorySlug = [
            1 => 'Domastic',
            2 => 'International',
            3 => 'Office',
            4 => 'Storage',
            5 => 'Vehicle',
            6 => 'Item',
        ];

        $methodName = 'create'.Category::staticCategorySlug[$request->category_id].'BookingStep'.$request->step_id;

        if(!method_exists($this, $methodName)){
            $message = "Invalid Action Requested";
            $status = "0";
            return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 200);
        }
        

        return $this->$methodName($request); 
        
        
    }

    public function createBookingStep1(Request $request)
    {
        $status = "1";
        $message = "Booking Created";
        $o_data = [];
        $errors = [];
        $rules = [
            'access_token' => 'required',
            'category_id' => 'required',
        ];        
        $messages = [
            'access_token.required' => trans('validation.access_token_required'),
        ];
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            $message = trans('validation.validation_error_occured');
            $errors = $validator->messages();
            return response()->json([
                'status' => "0",
                'message' => $message,
                'error' => (object) $errors,
            ], 200);
        }

        $category = Category::find($request->category_id);
        if(!$category){
            $message = "Invalid Category";
            $status = "0";
            return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 422);
        }

        $methodName = 'create'.Category::staticCategorySlug[$request->category_id].'BookingStep1';

        if(!method_exists($this, $methodName)){
            $message = "Invalid Action Requested";
            $status = "0";
            return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 422);
        }
        

        return $this->$methodName($request); 
        
        
    }

    public function createBookingStep2(Request $request)
    {
        $status = "1";
        $message = "Booking Created";
        $o_data = [];
        $errors = [];
        $rules = [
            'access_token' => 'required',
            'booking_id' => 'required',
        ];        
        $messages = [
            'access_token.required' => trans('validation.access_token_required'),
        ];
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            $message = trans('validation.validation_error_occured');
            $errors = $validator->messages();
            return response()->json([
                'status' => "0",
                'message' => $message,
                'error' => (object) $errors,
            ], 200);
        }

        $booking = Booking::find($request->booking_id);
        if(!$booking){
            $message = "Invalid Booking";
            $status = "0";
            return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 422);
        }

        $methodName = 'create'.Category::staticCategorySlug[$booking->category_id].'BookingStep2';

        if(!method_exists($this, $methodName)){
            $message = "Invalid Action Requested";
            $status = "0";
            return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 422);
        }
        

        return $this->$methodName($request); 
        
        
    }

    public function createBookingStep3(Request $request)
    {
        $status = "1";
        $message = "Booking Created";
        $o_data = [];
        $errors = [];
        $rules = [
            'access_token' => 'required',
            'booking_id' => 'required',
        ];        
        $messages = [
            'access_token.required' => trans('validation.access_token_required'),
        ];
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            $message = trans('validation.validation_error_occured');
            $errors = $validator->messages();
            return response()->json([
                'status' => "0",
                'message' => $message,
                'error' => (object) $errors,
            ], 200);
        }

        $booking = Booking::find($request->booking_id);
        if(!$booking){
            $message = "Invalid Booking";
            $status = "0";
            return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 422);
        }

        $methodName = 'create'.Category::staticCategorySlug[$booking->category_id].'BookingStep3';

        if(!method_exists($this, $methodName)){
            $message = "Invalid Action Requested";
            $status = "0";
            return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 422);
        }
        

        return $this->$methodName($request); 
        
        
    }

    public function createBookingStep4(Request $request)
    {
        $status = "1";
        $message = "Booking Created";
        $o_data = [];
        $errors = [];
        $rules = [
            'access_token' => 'required',
            'booking_id' => 'required',
        ];        
        $messages = [
            'access_token.required' => trans('validation.access_token_required'),
        ];
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            $message = trans('validation.validation_error_occured');
            $errors = $validator->messages();
            return response()->json([
                'status' => "0",
                'message' => $message,
                'error' => (object) $errors,
            ], 200);
        }

        $booking = Booking::find($request->booking_id);
        if(!$booking){
            $message = "Invalid Booking";
            $status = "0";
            return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 422);
        }

        $methodName = 'create'.Category::staticCategorySlug[$booking->category_id].'BookingStep4';

        if(!method_exists($this, $methodName)){
            $message = "Invalid Action Requested";
            $status = "0";
            return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 422);
        }
        

        return $this->$methodName($request); 
        
        
    }

    public function createBookingStep5(Request $request)
    {
        $status = "1";
        $message = "Booking Created";
        $o_data = [];
        $errors = [];
        $rules = [
            'access_token' => 'required',
            'booking_id' => 'required',
        ];        
        $messages = [
            'access_token.required' => trans('validation.access_token_required'),
        ];
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            $message = trans('validation.validation_error_occured');
            $errors = $validator->messages();
            return response()->json([
                'status' => "0",
                'message' => $message,
                'error' => (object) $errors,
            ], 200);
        }

        $booking = Booking::find($request->booking_id);
        if(!$booking){
            $message = "Invalid Booking";
            $status = "0";
            return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 422);
        }

        $methodName = 'create'.Category::staticCategorySlug[$booking->category_id].'BookingStep5';

        if(!method_exists($this, $methodName)){
            $message = "Invalid Action Requested";
            $status = "0";
            return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 422);
        }
        

        return $this->$methodName($request); 
        
        
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */

     public function createDomasticBookingStep5(Request $request)
     {
        $status = "1";
        $message = "Booking Created";
        $o_data = [];
        $errors = [];
        $rules = [
            'access_token' => 'required',
            'booking_id' => 'required',
        ];        
        $messages = [
            'access_token.required' => trans('validation.access_token_required'),
        ];
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            $message = trans('validation.validation_error_occured');
            $errors = $validator->messages();
            return response()->json([
                'status' => "0",
                'message' => $message,
                'error' => (object) $errors,
            ], 200);
        }
        $user = User::where(['user_access_token' => $request->access_token])->first();
        if (!$user) {
            
            return response()->json([
                'status' => "0",
                'message' => 'User Session Expired',
                'oData' => [],
                'errors' => (object) [],
            ],401);
        }
        
        $booking =Booking::find($request->booking_id);
        $booking->admin_response='pending';
        $booking->save();
      
        $relocation=BookingHomeRelocation::where('booking_id',$request->booking_id)->first();
        $pictures = BookingPicture::where('booking_id',$request->booking_id)->get();
        $o_data['booking'] = convert_all_elements_to_string($booking);
        $o_data['domastic_booking'] = convert_all_elements_to_string($relocation);
        $o_data['pictures']=convert_all_elements_to_string($pictures);

        return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 200); 

     }
    public function createDomasticBookingStep1(Request $request)
    {

        $status = "1";
        $message = "Booking Created";
        $o_data = [];
        $errors = [];
        $rules = [
            'access_token' => 'required',
            'category_id' => 'required',
        ];        
        $messages = [
            'access_token.required' => trans('validation.access_token_required'),
        ];
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            $message = trans('validation.validation_error_occured');
            $errors = $validator->messages();
            return response()->json([
                'status' => "0",
                'message' => $message,
                'error' => (object) $errors,
            ], 200);
        }
        $user = User::where(['user_access_token' => $request->access_token])->first();
        if (!$user) {
            
            return response()->json([
                'status' => "0",
                'message' => 'User Session Expired',
                'oData' => [],
                'errors' => (object) [],
            ],401);
        }

        $booking = new Booking();
        $booking->category_id=$request->category_id;
        $booking->sender_id=$user->id;
        $booking->admin_response='not_completed';
        $booking->status='customer_requested';
        $booking->is_paid='no';
        $booking->save();
        
        $formattedNumber = str_pad($booking->id, 6, '0', STR_PAD_LEFT);
        $booking->booking_number="#MZ-".$formattedNumber;
        $booking->save();
      
        $o_data['booking'] = convert_all_elements_to_string($booking);

        return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 200); 
        
        

       
    }

    public function createDomasticBookingStep2(Request $request)
    {

        $status = "1";
        $message = "Booking Created";
        $o_data = [];
        $errors = [];
        $rules = [
            'access_token' => 'required',
            'booking_id'=>'required',
            'move_out_date' => 'required',
            'city_from' => 'required',
            'area_from' => 'required',
            'building_from_name' => 'required',
            'address_from' => 'required',
            'latitude_from' => 'required',
            'longitude_from' => 'required',
            'property_from_type' => 'required',
            'no_of_bedrooms_from' => 'required',
            'details_of_items_to_be_excluded' => 'required',
            'handyman_services_to_dismantle' => 'required',
            'include_insurance' => 'required',
            'extra_details_from' => 'required',
            'building_from_no' => 'required',
        ];        
        $messages = [
            'access_token.required' => trans('validation.access_token_required'),
        ];
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            $message = trans('validation.validation_error_occured');
            $errors = $validator->messages();
            return response()->json([
                'status' => "0",
                'message' => $message,
                'error' => (object) $errors,
            ], 200);
        }
        $user = User::where(['user_access_token' => $request->access_token])->first();
        if (!$user) {
            
            return response()->json([
                'status' => "0",
                'message' => 'User Session Expired',
                'oData' => [],
                'errors' => (object) [],
            ],401);
        }
        
        $booking = Booking::find($request->booking_id);
      
        $relocation=new BookingHomeRelocation;
        $relocation->booking_id=$booking->id;
        $relocation->category_id=$booking->category_id;
        $relocation->move_out_date=$request->move_out_date;
        $relocation->move_in_date=$request->move_out_date;
        $relocation->city_from=$request->city_from;
        $relocation->area_from=$request->area_from;
        $relocation->building_from_name=$request->building_from_name;
        $relocation->address_from=$request->address_from;
        $relocation->latitude_from=$request->latitude_from;
        $relocation->longitude_from=$request->longitude_from;
        $relocation->property_from_type=$request->property_from_type;
        $relocation->no_of_bedrooms_from=$request->no_of_bedrooms_from;
        $relocation->details_of_items_to_be_excluded=$request->details_of_items_to_be_excluded;
        $relocation->handyman_services_to_dismantle=$request->handyman_services_to_dismantle;
        $relocation->include_insurance=$request->include_insurance;
        $relocation->extra_details_from=$request->extra_details_from;
        $relocation->building_from_no=$request->building_from_no;
        $relocation->save(); 

        $o_data['booking'] = convert_all_elements_to_string($booking);
        $o_data['domastic_booking'] = convert_all_elements_to_string($relocation);


        return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 200); 
        
        

       
    }
    public function deleteImage(Request $request){
        $status = "1";
        $message = "Booking deleted";
        $o_data = [];
        $errors = [];
        $rules = [
            'access_token' => 'required',
            'image_id' => 'required',
            
        ];        
        $messages = [
            'access_token.required' => trans('validation.access_token_required'),
        ];
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            $message = trans('validation.validation_error_occured');
            $errors = $validator->messages();
            return response()->json([
                'status' => "0",
                'message' => $message,
                'error' => (object) $errors,
            ], 200);
        }
        $user = User::where(['user_access_token' => $request->access_token])->first();
        if (!$user) {
            
            return response()->json([
                'status' => "0",
                'message' => 'User Session Expired',
                'oData' => [],
                'errors' => (object) [],
            ],401);
        }
        

        $picture = BookingPicture::find($request->image_id);
        $request->booking_id=$picture->booking_id;
        $picture->delete();
        $pictures = BookingPicture::where('booking_id',$request->booking_id)->get();
        $booking = Booking::find($request->booking_id);
        $relocation=BookingHomeRelocation::where('booking_id',$request->booking_id)->first();
        $o_data['booking'] = convert_all_elements_to_string($booking);
        $o_data['domastic_booking'] = convert_all_elements_to_string($relocation);
        $o_data['pictures']=convert_all_elements_to_string($pictures);
        return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 200); 
        

    }
    public function createDomasticBookingStep3(Request $request)
    {

        $status = "1";
        $message = "Booking Created";
        $o_data = [];
        $errors = [];
        $rules = [
            'access_token' => 'required',
            'pictures' => 'required',
            'booking_id' => 'required',
            
        ];        
        $messages = [
            'access_token.required' => trans('validation.access_token_required'),
        ];
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            $message = trans('validation.validation_error_occured');
            $errors = $validator->messages();
            return response()->json([
                'status' => "0",
                'message' => $message,
                'error' => (object) $errors,
            ], 200);
        }
        $user = User::where(['user_access_token' => $request->access_token])->first();
        if (!$user) {
            
            return response()->json([
                'status' => "0",
                'message' => 'User Session Expired',
                'oData' => [],
                'errors' => (object) [],
            ],401);
        }
        

       if ($request->hasFile('pictures')) {
            foreach ($request->file('pictures') as $file) {
                if ($file->isValid()) {
                    // Store the file and get the path
                    $storedPath = $file->store('booking_pictures', 'public');
                    
                    // Extract the filename from the stored path
                    $storedFilename = basename($storedPath);
        
                    // Create a new BookingPicture record
                    $picture = new BookingPicture;
                    $picture->booking_id = $request->booking_id;
                    $picture->picture = $storedFilename;
                    $picture->save();
                }
            }
        }
        $pictures = BookingPicture::where('booking_id',$request->booking_id)->get();
        $booking = Booking::find($request->booking_id);
        $relocation=BookingHomeRelocation::where('booking_id',$request->booking_id)->first();
        $o_data['booking'] = convert_all_elements_to_string($booking);
        $o_data['domastic_booking'] = convert_all_elements_to_string($relocation);
        $o_data['pictures']=convert_all_elements_to_string($pictures);
        return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 200); 
        
        

       
    }

    public function createDomasticBookingStep4(Request $request)
    {

        $status = "1";
        $message = "Booking Created";
        $o_data = [];
        $errors = [];
        $rules = [
            'access_token' => 'required',
            'move_in_date' => 'required',
            'city_to' => 'required',
            'area_to' => 'required',
            'building_to_name' => 'required',
            'address_to' => 'required',
            'latitude_to' => 'required',
            'longitude_to' => 'required',
            'property_to_type' => 'required',
            'no_of_bedrooms_to' => 'required',
            'handyman_services_to_assemble' => 'required',
            'extra_details_to' => 'required',
            'building_to_no' => 'required',
        ];        
        $messages = [
            'access_token.required' => trans('validation.access_token_required'),
        ];
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            $message = trans('validation.validation_error_occured');
            $errors = $validator->messages();
            return response()->json([
                'status' => "0",
                'message' => $message,
                'error' => (object) $errors,
            ], 200);
        }
        $user = User::where(['user_access_token' => $request->access_token])->first();
        if (!$user) {
            
            return response()->json([
                'status' => "0",
                'message' => 'User Session Expired',
                'oData' => [],
                'errors' => (object) [],
            ],401);
        }
        
        $relocation=BookingHomeRelocation::where('booking_id',$request->booking_id)->first();
        $relocation->move_in_date=$request->move_in_date;
        $relocation->city_to=$request->city_to;
        $relocation->area_to=$request->area_to;
        $relocation->building_to_name=$request->building_to_name;
        $relocation->address_to=$request->address_to;
        $relocation->latitude_to=$request->latitude_to;
        $relocation->longitude_to=$request->longitude_to;
        $relocation->property_to_type=$request->property_to_type;
        $relocation->no_of_bedrooms_to=$request->no_of_bedrooms_to;
        $relocation->handyman_services_to_assemble=$request->handyman_services_to_assemble;
        $relocation->extra_details_to=$request->extra_details_to;
        $relocation->building_to_no=$request->building_to_no;
        $relocation->save(); 

        $pictures = BookingPicture::where('booking_id',$request->booking_id)->get();
        $booking = Booking::find($request->booking_id);
        $o_data['booking'] = convert_all_elements_to_string($booking);
        $o_data['domastic_booking'] = convert_all_elements_to_string($relocation);
        $o_data['pictures']=convert_all_elements_to_string($pictures);

        return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 200); 
        
        

       
    }

    public function createInternationalBookingStep1(Request $request)
    {

        $status = "1";
        $message = "Booking Created";
        $o_data = [];
        $errors = [];
        $rules = [
            'access_token' => 'required',
            'category_id' => 'required',
        ];        
        $messages = [
            'access_token.required' => trans('validation.access_token_required'),
        ];
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            $message = trans('validation.validation_error_occured');
            $errors = $validator->messages();
            return response()->json([
                'status' => "0",
                'message' => $message,
                'error' => (object) $errors,
            ], 200);
        }
        $user = User::where(['user_access_token' => $request->access_token])->first();
        if (!$user) {
            
            return response()->json([
                'status' => "0",
                'message' => 'User Session Expired',
                'oData' => [],
                'errors' => (object) [],
            ],401);
        }

        $booking = new Booking();
        $booking->category_id=$request->category_id;
        $booking->sender_id=$user->id;
        $booking->admin_response='not_completed';
        $booking->status='customer_requested';
        $booking->is_paid='no';
        $booking->save();
        
        $formattedNumber = str_pad($booking->id, 6, '0', STR_PAD_LEFT);
        $booking->booking_number="#MZ-".$formattedNumber;
        $booking->save();
      
        $o_data['booking'] = convert_all_elements_to_string($booking);

        return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 200); 
        
        

       
    }

    public function createInternationalBookingStep2(Request $request)
    {

        $status = "1";
        $message = "Booking Created";
        $o_data = [];
        $errors = [];
        $rules = [
            'access_token' => 'required',
            'booking_id'=>'required',
            'move_out_date' => 'required',
            'country_from' => 'required',
            'city_from' => 'required',
            'area_from' => 'required',
            'building_from_name' => 'required',
            'address_from' => 'required',
            'latitude_from' => 'required',
            'longitude_from' => 'required',
            'property_from_type' => 'required',
            'no_of_bedrooms_from' => 'required',
            'details_of_items_to_be_excluded' => 'required',
            'handyman_services_to_dismantle' => 'required',
            'include_insurance' => 'required',
            'extra_details_from' => 'required',
            'building_from_no' => 'required',
        ];        
        $messages = [
            'access_token.required' => trans('validation.access_token_required'),
        ];
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            $message = trans('validation.validation_error_occured');
            $errors = $validator->messages();
            return response()->json([
                'status' => "0",
                'message' => $message,
                'error' => (object) $errors,
            ], 200);
        }
        $user = User::where(['user_access_token' => $request->access_token])->first();
        if (!$user) {
            
            return response()->json([
                'status' => "0",
                'message' => 'User Session Expired',
                'oData' => [],
                'errors' => (object) [],
            ],401);
        }
        
        $booking = Booking::find($request->booking_id);
      
        $relocation=new BookingHomeRelocation;
        $relocation->booking_id=$booking->id;
        $relocation->category_id=$booking->category_id;
        $relocation->move_out_date=$request->move_out_date;
        $relocation->move_in_date=$request->move_out_date;
        $relocation->country_from=$request->country_from;
        $relocation->city_from=$request->city_from;
        $relocation->area_from=$request->area_from;
        $relocation->building_from_name=$request->building_from_name;
        $relocation->address_from=$request->address_from;
        $relocation->latitude_from=$request->latitude_from;
        $relocation->longitude_from=$request->longitude_from;
        $relocation->property_from_type=$request->property_from_type;
        $relocation->no_of_bedrooms_from=$request->no_of_bedrooms_from;
        $relocation->details_of_items_to_be_excluded=$request->details_of_items_to_be_excluded;
        $relocation->handyman_services_to_dismantle=$request->handyman_services_to_dismantle;
        $relocation->include_insurance=$request->include_insurance;
        $relocation->extra_details_from=$request->extra_details_from;
        $relocation->building_from_no=$request->building_from_no;
        $relocation->save(); 

        $o_data['booking'] = convert_all_elements_to_string($booking);
        $o_data['international_booking'] = convert_all_elements_to_string($relocation);


        return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 200); 
        
        

       
    }

    public function createInternationalBookingStep3(Request $request)
    {

        $status = "1";
        $message = "Booking Created";
        $o_data = [];
        $errors = [];
        $rules = [
            'access_token' => 'required',
            'pictures' => 'required',
            'booking_id' => 'required',
            
        ];        
        $messages = [
            'access_token.required' => trans('validation.access_token_required'),
        ];
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            $message = trans('validation.validation_error_occured');
            $errors = $validator->messages();
            return response()->json([
                'status' => "0",
                'message' => $message,
                'error' => (object) $errors,
            ], 200);
        }
        $user = User::where(['user_access_token' => $request->access_token])->first();
        if (!$user) {
            
            return response()->json([
                'status' => "0",
                'message' => 'User Session Expired',
                'oData' => [],
                'errors' => (object) [],
            ],401);
        }
        

       if ($request->hasFile('pictures')) {
            foreach ($request->file('pictures') as $file) {
                if ($file->isValid()) {
                    // Store the file and get the path
                    $storedPath = $file->store('booking_pictures', 'public');
                    
                    // Extract the filename from the stored path
                    $storedFilename = basename($storedPath);
        
                    // Create a new BookingPicture record
                    $picture = new BookingPicture;
                    $picture->booking_id = $request->booking_id;
                    $picture->picture = $storedFilename;
                    $picture->save();
                }
            }
        }
        $pictures = BookingPicture::where('booking_id',$request->booking_id)->get();
        $booking = Booking::find($request->booking_id);
        $relocation=BookingHomeRelocation::where('booking_id',$request->booking_id)->first();
        $o_data['booking'] = convert_all_elements_to_string($booking);
        $o_data['international_booking'] = convert_all_elements_to_string($relocation);
        $o_data['pictures']=convert_all_elements_to_string($pictures);
        return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 200); 
        
        

       
    }

    public function createInternationalBookingStep4(Request $request)
    {

        $status = "1";
        $message = "Booking Created";
        $o_data = [];
        $errors = [];
        $rules = [
            'access_token' => 'required',
            'move_in_date' => 'required',
            'country_to' => 'required',
            'city_to' => 'required',
            'area_to' => 'required',
            'building_to_name' => 'required',
            'address_to' => 'required',
            'latitude_to' => 'required',
            'longitude_to' => 'required',
            'property_to_type' => 'required',
            'no_of_bedrooms_to' => 'required',
            'handyman_services_to_assemble' => 'required',
            'extra_details_to' => 'required',
            'building_to_no' => 'required',
        ];        
        $messages = [
            'access_token.required' => trans('validation.access_token_required'),
        ];
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            $message = trans('validation.validation_error_occured');
            $errors = $validator->messages();
            return response()->json([
                'status' => "0",
                'message' => $message,
                'error' => (object) $errors,
            ], 200);
        }
        $user = User::where(['user_access_token' => $request->access_token])->first();
        if (!$user) {
            
            return response()->json([
                'status' => "0",
                'message' => 'User Session Expired',
                'oData' => [],
                'errors' => (object) [],
            ],401);
        }
        
        $relocation=BookingHomeRelocation::where('booking_id',$request->booking_id)->first();
        $relocation->move_in_date=$request->move_in_date;
        $relocation->country_to=$request->country_to;
        $relocation->city_to=$request->city_to;
        $relocation->area_to=$request->area_to;
        $relocation->building_to_name=$request->building_to_name;
        $relocation->address_to=$request->address_to;
        $relocation->latitude_to=$request->latitude_to;
        $relocation->longitude_to=$request->longitude_to;
        $relocation->property_to_type=$request->property_to_type;
        $relocation->no_of_bedrooms_to=$request->no_of_bedrooms_to;
        $relocation->handyman_services_to_assemble=$request->handyman_services_to_assemble;
        $relocation->extra_details_to=$request->extra_details_to;
        $relocation->building_to_no=$request->building_to_no;
        $relocation->save(); 

        $pictures = BookingPicture::where('booking_id',$request->booking_id)->get();
        $booking = Booking::find($request->booking_id);
        $o_data['booking'] = convert_all_elements_to_string($booking);
        $o_data['international_booking'] = convert_all_elements_to_string($relocation);
        $o_data['pictures']=convert_all_elements_to_string($pictures);

        return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 200); 
        
        

       
    }

    public function createInternationalBookingStep5(Request $request)
     {
        $status = "1";
        $message = "Booking Created";
        $o_data = [];
        $errors = [];
        $rules = [
            'access_token' => 'required',
            'booking_id' => 'required',
        ];        
        $messages = [
            'access_token.required' => trans('validation.access_token_required'),
        ];
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            $message = trans('validation.validation_error_occured');
            $errors = $validator->messages();
            return response()->json([
                'status' => "0",
                'message' => $message,
                'error' => (object) $errors,
            ], 200);
        }
        $user = User::where(['user_access_token' => $request->access_token])->first();
        if (!$user) {
            
            return response()->json([
                'status' => "0",
                'message' => 'User Session Expired',
                'oData' => [],
                'errors' => (object) [],
            ],401);
        }
        
        $booking =Booking::find($request->booking_id);
        $booking->admin_response='pending';
        $booking->save();
      
        $relocation=BookingHomeRelocation::where('booking_id',$request->booking_id)->first();
        $pictures = BookingPicture::where('booking_id',$request->booking_id)->get();
        $o_data['booking'] = convert_all_elements_to_string($booking);
        $o_data['international_booking'] = convert_all_elements_to_string($relocation);
        $o_data['pictures']=convert_all_elements_to_string($pictures);

        return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 200); 

     }

     public function createOfficeBookingStep1(Request $request)
    {

        $status = "1";
        $message = "Booking Created";
        $o_data = [];
        $errors = [];
        $rules = [
            'access_token' => 'required',
            'category_id' => 'required',
        ];        
        $messages = [
            'access_token.required' => trans('validation.access_token_required'),
        ];
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            $message = trans('validation.validation_error_occured');
            $errors = $validator->messages();
            return response()->json([
                'status' => "0",
                'message' => $message,
                'error' => (object) $errors,
            ], 200);
        }
        $user = User::where(['user_access_token' => $request->access_token])->first();
        if (!$user) {
            
            return response()->json([
                'status' => "0",
                'message' => 'User Session Expired',
                'oData' => [],
                'errors' => (object) [],
            ],401);
        }

        $booking = new Booking();
        $booking->category_id=$request->category_id;
        $booking->sender_id=$user->id;
        $booking->admin_response='not_completed';
        $booking->status='customer_requested';
        $booking->is_paid='no';
        $booking->save();
        
        $formattedNumber = str_pad($booking->id, 6, '0', STR_PAD_LEFT);
        $booking->booking_number="#MZ-".$formattedNumber;
        $booking->save();
      
        $o_data['booking'] = convert_all_elements_to_string($booking);

        return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 200); 
        
        

       
    }

    public function createOfficeBookingStep2(Request $request)
    {

        $status = "1";
        $message = "Booking Created";
        $o_data = [];
        $errors = [];
        $rules = [
            'access_token' => 'required',
            'booking_id'=>'required',
            'move_out_date' => 'required',
            'country_from' => 'required',
            'city_from' => 'required',
            'area_from' => 'required',
            'building_from_name' => 'required',
            'address_from' => 'required',
            'latitude_from' => 'required',
            'longitude_from' => 'required',
            'details_of_items_to_be_excluded' => 'required',
            'handyman_services_to_dismantle' => 'required',
            'include_insurance' => 'required',
            'extra_details_from' => 'required',
            'building_from_no' => 'required',
        ];        
        $messages = [
            'access_token.required' => trans('validation.access_token_required'),
        ];
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            $message = trans('validation.validation_error_occured');
            $errors = $validator->messages();
            return response()->json([
                'status' => "0",
                'message' => $message,
                'error' => (object) $errors,
            ], 200);
        }
        $user = User::where(['user_access_token' => $request->access_token])->first();
        if (!$user) {
            
            return response()->json([
                'status' => "0",
                'message' => 'User Session Expired',
                'oData' => [],
                'errors' => (object) [],
            ],401);
        }
        
        $booking = Booking::find($request->booking_id);
      
        $relocation=new BookingOfficeRelocation();
        $relocation->booking_id=$booking->id;
        $relocation->category_id=$booking->category_id;
        $relocation->move_out_date=$request->move_out_date;
        $relocation->move_in_date=$request->move_out_date;
        $relocation->country_from=$request->country_from;
        $relocation->city_from=$request->city_from;
        $relocation->area_from=$request->area_from;
        $relocation->building_from_name=$request->building_from_name;
        $relocation->address_from=$request->address_from;
        $relocation->latitude_from=$request->latitude_from;
        $relocation->longitude_from=$request->longitude_from;
        $relocation->details_of_items_to_be_excluded=$request->details_of_items_to_be_excluded;
        $relocation->handyman_services_to_dismantle=$request->handyman_services_to_dismantle;
        $relocation->include_insurance=$request->include_insurance;
        $relocation->extra_details_from=$request->extra_details_from;
        $relocation->building_from_no=$request->building_from_no;
        $relocation->save(); 

        $o_data['booking'] = convert_all_elements_to_string($booking);
        $o_data['office_booking'] = convert_all_elements_to_string($relocation);


        return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 200); 
        
        

       
    }

    public function createOfficeBookingStep3(Request $request)
    {

        $status = "1";
        $message = "Booking Created";
        $o_data = [];
        $errors = [];
        $rules = [
            'access_token' => 'required',
            'pictures' => 'required',
            'booking_id' => 'required',
            
        ];        
        $messages = [
            'access_token.required' => trans('validation.access_token_required'),
        ];
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            $message = trans('validation.validation_error_occured');
            $errors = $validator->messages();
            return response()->json([
                'status' => "0",
                'message' => $message,
                'error' => (object) $errors,
            ], 200);
        }
        $user = User::where(['user_access_token' => $request->access_token])->first();
        if (!$user) {
            
            return response()->json([
                'status' => "0",
                'message' => 'User Session Expired',
                'oData' => [],
                'errors' => (object) [],
            ],401);
        }
        

       if ($request->hasFile('pictures')) {
            foreach ($request->file('pictures') as $file) {
                if ($file->isValid()) {
                    // Store the file and get the path
                    $storedPath = $file->store('booking_pictures', 'public');
                    
                    // Extract the filename from the stored path
                    $storedFilename = basename($storedPath);
        
                    // Create a new BookingPicture record
                    $picture = new BookingPicture;
                    $picture->booking_id = $request->booking_id;
                    $picture->picture = $storedFilename;
                    $picture->save();
                }
            }
        }
        $pictures = BookingPicture::where('booking_id',$request->booking_id)->get();
        $booking = Booking::find($request->booking_id);
        $relocation=BookingOfficeRelocation::where('booking_id',$request->booking_id)->first();
        $o_data['booking'] = convert_all_elements_to_string($booking);
        $o_data['office_booking'] = convert_all_elements_to_string($relocation);
        $o_data['pictures']=convert_all_elements_to_string($pictures);
        
        return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 200); 
    }

    public function createOfficeBookingStep4(Request $request)
    {

        $status = "1";
        $message = "Booking Created";
        $o_data = [];
        $errors = [];
        $rules = [
            'access_token' => 'required',
            'move_in_date' => 'required',
            'country_to' => 'required',
            'city_to' => 'required',
            'area_to' => 'required',
            'building_to_name' => 'required',
            'address_to' => 'required',
            'latitude_to' => 'required',
            'longitude_to' => 'required',
            'handyman_services_to_assemble' => 'required',
            'extra_details_to' => 'required',
            'building_to_no' => 'required',
        ];        
        $messages = [
            'access_token.required' => trans('validation.access_token_required'),
        ];
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            $message = trans('validation.validation_error_occured');
            $errors = $validator->messages();
            return response()->json([
                'status' => "0",
                'message' => $message,
                'error' => (object) $errors,
            ], 200);
        }
        $user = User::where(['user_access_token' => $request->access_token])->first();
        if (!$user) {
            
            return response()->json([
                'status' => "0",
                'message' => 'User Session Expired',
                'oData' => [],
                'errors' => (object) [],
            ],401);
        }
        
        $relocation=BookingOfficeRelocation::where('booking_id',$request->booking_id)->first();
        $relocation->move_in_date=$request->move_in_date;
        $relocation->country_to=$request->country_to;
        $relocation->city_to=$request->city_to;
        $relocation->area_to=$request->area_to;
        $relocation->building_to_name=$request->building_to_name;
        $relocation->address_to=$request->address_to;
        $relocation->latitude_to=$request->latitude_to;
        $relocation->longitude_to=$request->longitude_to;
        $relocation->handyman_services_to_assemble=$request->handyman_services_to_assemble;
        $relocation->extra_details_to=$request->extra_details_to;
        $relocation->building_to_no=$request->building_to_no;
        $relocation->save(); 

        $pictures = BookingPicture::where('booking_id',$request->booking_id)->get();
        $booking = Booking::find($request->booking_id);
        $o_data['booking'] = convert_all_elements_to_string($booking);
        $o_data['office_booking'] = convert_all_elements_to_string($relocation);
        $o_data['pictures']=convert_all_elements_to_string($pictures);

        return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 200); 
    }

    public function createOfficeBookingStep5(Request $request)
     {
        $status = "1";
        $message = "Booking Created";
        $o_data = [];
        $errors = [];
        $rules = [
            'access_token' => 'required',
            'booking_id' => 'required',
        ];        
        $messages = [
            'access_token.required' => trans('validation.access_token_required'),
        ];
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            $message = trans('validation.validation_error_occured');
            $errors = $validator->messages();
            return response()->json([
                'status' => "0",
                'message' => $message,
                'error' => (object) $errors,
            ], 200);
        }
        $user = User::where(['user_access_token' => $request->access_token])->first();
        if (!$user) {
            
            return response()->json([
                'status' => "0",
                'message' => 'User Session Expired',
                'oData' => [],
                'errors' => (object) [],
            ],401);
        }
        
        $booking =Booking::find($request->booking_id);
        $booking->admin_response='pending';
        $booking->save();
      
        $relocation=BookingOfficeRelocation::where('booking_id',$request->booking_id)->first();
        $pictures = BookingPicture::where('booking_id',$request->booking_id)->get();
        $o_data['booking'] = convert_all_elements_to_string($booking);
        $o_data['office_booking'] = convert_all_elements_to_string($relocation);
        $o_data['pictures']=convert_all_elements_to_string($pictures);

        return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 200); 

     }

    public function createStorageBookingStep1(Request $request)
    {

        $status = "1";
        $message = "Booking Created";
        $o_data = [];
        $errors = [];
        $rules = [
            'access_token' => 'required',
            'category_id' => 'required',
        ];        
        $messages = [
            'access_token.required' => trans('validation.access_token_required'),
        ];
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            $message = trans('validation.validation_error_occured');
            $errors = $validator->messages();
            return response()->json([
                'status' => "0",
                'message' => $message,
                'error' => (object) $errors,
            ], 200);
        }
        $user = User::where(['user_access_token' => $request->access_token])->first();
        if (!$user) {
            
            return response()->json([
                'status' => "0",
                'message' => 'User Session Expired',
                'oData' => [],
                'errors' => (object) [],
            ],401);
        }

        $booking = new Booking();
        $booking->category_id=$request->category_id;
        $booking->sender_id=$user->id;
        $booking->admin_response='not_completed';
        $booking->status='customer_requested';
        $booking->is_paid='no';
        $booking->save();
        
        $formattedNumber = str_pad($booking->id, 6, '0', STR_PAD_LEFT);
        $booking->booking_number="#MZ-".$formattedNumber;
        $booking->save();
      
        $o_data['booking'] = convert_all_elements_to_string($booking);

        return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 200); 
        
    }

    public function createStorageBookingStep2(Request $request)
    {

        $status = "1";
        $message = "Booking Created";
        $o_data = [];
        $errors = [];
        $rules = [
            'access_token' => 'required',
            'booking_id'=>'required',
            'pickup_date' => 'required',
            'start_date' => 'required',
            'end_date' => 'required',
            'country' => 'required',
            'city' => 'required',
            'area' => 'required',
            'building_name' => 'required',
            'building_no' => 'required',
            'address' => 'required',
            'latitude' => 'required',
            'longitude' => 'required',
            'items_to_be_collected' => 'required',
            'include_insurance' => 'required',
            'extra_details' => 'required',
            'storage_time_in'=>'required',
            'storage_time'=>'required'
        ];        
        $messages = [
            'access_token.required' => trans('validation.access_token_required'),
        ];
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            $message = trans('validation.validation_error_occured');
            $errors = $validator->messages();
            return response()->json([
                'status' => "0",
                'message' => $message,
                'error' => (object) $errors,
            ], 200);
        }
        $user = User::where(['user_access_token' => $request->access_token])->first();
        if (!$user) {
            
            return response()->json([
                'status' => "0",
                'message' => 'User Session Expired',
                'oData' => [],
                'errors' => (object) [],
            ],401);
        }
        
        $booking = Booking::find($request->booking_id);
      
        $relocation=new BookingStorageService();
        $relocation->booking_id=$booking->id;
        $relocation->category_id=$booking->category_id;
        $relocation->pickup_date=$request->pickup_date;
        $relocation->start_date=$request->start_date;
        $relocation->end_date=$request->end_date;
        $relocation->country=$request->country;
        $relocation->area=$request->area;
        $relocation->city=$request->city;
        $relocation->address=$request->address;
        $relocation->latitude=$request->latitude;
        $relocation->longitude=$request->longitude;
        $relocation->building_name=$request->building_name;
        $relocation->items_to_be_collected=$request->items_to_be_collected;
        $relocation->include_insurance=$request->include_insurance;
        $relocation->extra_details=$request->extra_details;
        $relocation->building_no=$request->building_no;
        $relocation->storage_time_in=$request->storage_time_in;
        $relocation->storage_time=$request->storage_time;
        $relocation->save(); 

        $o_data['booking'] = convert_all_elements_to_string($booking);
        $o_data['storage_booking'] = convert_all_elements_to_string($relocation);


        return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 200); 
        
        

       
    }

    public function createStorageBookingStep3(Request $request)
    {

        $status = "1";
        $message = "Booking Created";
        $o_data = [];
        $errors = [];
        $rules = [
            'access_token' => 'required',
            'pictures' => 'required',
            'booking_id' => 'required',
            
        ];        
        $messages = [
            'access_token.required' => trans('validation.access_token_required'),
        ];
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            $message = trans('validation.validation_error_occured');
            $errors = $validator->messages();
            return response()->json([
                'status' => "0",
                'message' => $message,
                'error' => (object) $errors,
            ], 200);
        }
        $user = User::where(['user_access_token' => $request->access_token])->first();
        if (!$user) {
            
            return response()->json([
                'status' => "0",
                'message' => 'User Session Expired',
                'oData' => [],
                'errors' => (object) [],
            ],401);
        }
        

       if ($request->hasFile('pictures')) {
            foreach ($request->file('pictures') as $file) {
                if ($file->isValid()) {
                    // Store the file and get the path
                    $storedPath = $file->store('booking_pictures', 'public');
                    
                    // Extract the filename from the stored path
                    $storedFilename = basename($storedPath);
        
                    // Create a new BookingPicture record
                    $picture = new BookingPicture;
                    $picture->booking_id = $request->booking_id;
                    $picture->picture = $storedFilename;
                    $picture->save();
                }
            }
        }
        $pictures = BookingPicture::where('booking_id',$request->booking_id)->get();
        $booking = Booking::find($request->booking_id);
        $relocation=BookingStorageService::where('booking_id',$request->booking_id)->first();
        $o_data['booking'] = convert_all_elements_to_string($booking);
        $o_data['sotrage_booking'] = convert_all_elements_to_string($relocation);
        $o_data['pictures']=convert_all_elements_to_string($pictures);
        
        return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 200); 
    }

    public function createStorageBookingStep5(Request $request)
     {
        $status = "1";
        $message = "Booking Created";
        $o_data = [];
        $errors = [];
        $rules = [
            'access_token' => 'required',
            'booking_id' => 'required',
        ];        
        $messages = [
            'access_token.required' => trans('validation.access_token_required'),
        ];
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            $message = trans('validation.validation_error_occured');
            $errors = $validator->messages();
            return response()->json([
                'status' => "0",
                'message' => $message,
                'error' => (object) $errors,
            ], 200);
        }
        $user = User::where(['user_access_token' => $request->access_token])->first();
        if (!$user) {
            
            return response()->json([
                'status' => "0",
                'message' => 'User Session Expired',
                'oData' => [],
                'errors' => (object) [],
            ],401);
        }
        
        $booking =Booking::find($request->booking_id);
        $booking->admin_response='pending';
        $booking->save();
      
        $relocation=BookingStorageService::where('booking_id',$request->booking_id)->first();
        $pictures = BookingPicture::where('booking_id',$request->booking_id)->get();
        $o_data['booking'] = convert_all_elements_to_string($booking);
        $o_data['storage_booking'] = convert_all_elements_to_string($relocation);
        $o_data['pictures']=convert_all_elements_to_string($pictures);

        return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 200); 

     }

    public function createVehicleBookingStep1(Request $request)
    {
 
         $status = "1";
         $message = "Booking Created";
         $o_data = [];
         $errors = [];
         $rules = [
             'access_token' => 'required',
             'category_id' => 'required',
         ];        
         $messages = [
             'access_token.required' => trans('validation.access_token_required'),
         ];
         $validator = Validator::make($request->all(), $rules, $messages);
 
         if ($validator->fails()) {
             $message = trans('validation.validation_error_occured');
             $errors = $validator->messages();
             return response()->json([
                 'status' => "0",
                 'message' => $message,
                 'error' => (object) $errors,
             ], 200);
         }
         $user = User::where(['user_access_token' => $request->access_token])->first();
         if (!$user) {
             
             return response()->json([
                 'status' => "0",
                 'message' => 'User Session Expired',
                 'oData' => [],
                 'errors' => (object) [],
             ],401);
         }
 
         $booking = new Booking();
         $booking->category_id=$request->category_id;
         $booking->sender_id=$user->id;
         $booking->admin_response='not_completed';
         $booking->status='customer_requested';
         $booking->is_paid='no';
         $booking->save();
         
         $formattedNumber = str_pad($booking->id, 6, '0', STR_PAD_LEFT);
         $booking->booking_number="#MZ-".$formattedNumber;
         $booking->save();
       
         $o_data['booking'] = convert_all_elements_to_string($booking);
 
         return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 200); 
         
    }

    public function createVehicleBookingStep2(Request $request)
    {

        $status = "1";
        $message = "Booking Created";
        $o_data = [];
        $errors = [];
        $rules = [
            'access_token' => 'required',
            'booking_id'=>'required',
            'pickup_date' => 'required',
            'collection_date' => 'required',
            'country_from' => 'required',
            'country_to' => 'required',
            'city_from' => 'required',
            'city_to' => 'required',
            'area_from' => 'required',
            'area_to' => 'required',
            'building_from_name' => 'required',
            'building_to_name' => 'required',
            'building_from_no' => 'required',
            'building_to_no' => 'required',
            'address_from' => 'required',
            'address_to' => 'required',
            'latitude_from' => 'required',
            'latitude_to' => 'required',
            'longitude_from' => 'required',
            'longitude_to' => 'required',
            'vehicle_model' => 'required',
            'vehicle_type' => 'required',
            'extra_details' => 'required',
        ];        
        $messages = [
            'access_token.required' => trans('validation.access_token_required'),
        ];
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            $message = trans('validation.validation_error_occured');
            $errors = $validator->messages();
            return response()->json([
                'status' => "0",
                'message' => $message,
                'error' => (object) $errors,
            ], 200);
        }
        $user = User::where(['user_access_token' => $request->access_token])->first();
        if (!$user) {
            
            return response()->json([
                'status' => "0",
                'message' => 'User Session Expired',
                'oData' => [],
                'errors' => (object) [],
            ],401);
        }
        
        $booking = Booking::find($request->booking_id);

        $relocation=new BookingVehicleRelocation();
        $relocation->booking_id=$booking->id;
        $relocation->category_id=$booking->category_id;
        $relocation->pickup_date=$request->pickup_date;
        $relocation->collection_date=$request->collection_date;
        $relocation->country_from=$request->country_from;
        $relocation->city_from=$request->city_from;
        $relocation->area_from=$request->area_from;
        $relocation->building_from_name=$request->building_from_name;
        $relocation->building_from_no=$request->building_from_no;
        $relocation->address_from=$request->address_from;
        $relocation->latitude_from=$request->latitude_from;
        $relocation->longitude_from=$request->longitude_from;
        $relocation->country_to=$request->country_to;
        $relocation->city_to=$request->city_to;
        $relocation->area_to=$request->area_to;
        $relocation->building_to_name=$request->building_to_name;
        $relocation->building_to_no=$request->building_to_no;
        $relocation->address_to=$request->address_to;
        $relocation->latitude_to=$request->latitude_to;
        $relocation->longitude_to=$request->longitude_to;
        $relocation->vehicle_model=$request->vehicle_model;
        $relocation->vehicle_type=$request->vehicle_type;
        $relocation->extra_details=$request->extra_details;
        $relocation->save();

        $o_data['booking'] = convert_all_elements_to_string($booking);
        $o_data['vehicle_booking'] = convert_all_elements_to_string($relocation);


        return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 200); 
        
        

       
    }

    public function createVehicleBookingStep3(Request $request)
    {

        $status = "1";
        $message = "Booking Created";
        $o_data = [];
        $errors = [];
        $rules = [
            'access_token' => 'required',
            'pictures' => 'required',
            'booking_id' => 'required',
            
        ];        
        $messages = [
            'access_token.required' => trans('validation.access_token_required'),
        ];
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            $message = trans('validation.validation_error_occured');
            $errors = $validator->messages();
            return response()->json([
                'status' => "0",
                'message' => $message,
                'error' => (object) $errors,
            ], 200);
        }
        $user = User::where(['user_access_token' => $request->access_token])->first();
        if (!$user) {
            
            return response()->json([
                'status' => "0",
                'message' => 'User Session Expired',
                'oData' => [],
                'errors' => (object) [],
            ],401);
        }
        

       if ($request->hasFile('pictures')) {
            foreach ($request->file('pictures') as $file) {
                if ($file->isValid()) {
                    // Store the file and get the path
                    $storedPath = $file->store('booking_pictures', 'public');
                    
                    // Extract the filename from the stored path
                    $storedFilename = basename($storedPath);
        
                    // Create a new BookingPicture record
                    $picture = new BookingPicture;
                    $picture->booking_id = $request->booking_id;
                    $picture->picture = $storedFilename;
                    $picture->save();
                }
            }
        }
        $pictures = BookingPicture::where('booking_id',$request->booking_id)->get();
        $booking = Booking::find($request->booking_id);
        $relocation=BookingVehicleRelocation::where('booking_id',$request->booking_id)->first();
        $o_data['booking'] = convert_all_elements_to_string($booking);
        $o_data['vehicle_booking'] = convert_all_elements_to_string($relocation);
        $o_data['pictures']=convert_all_elements_to_string($pictures);
        
        return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 200); 
    }

    public function createVehicleBookingStep5(Request $request)
     {
        $status = "1";
        $message = "Booking Created";
        $o_data = [];
        $errors = [];
        $rules = [
            'access_token' => 'required',
            'booking_id' => 'required',
        ];        
        $messages = [
            'access_token.required' => trans('validation.access_token_required'),
        ];
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            $message = trans('validation.validation_error_occured');
            $errors = $validator->messages();
            return response()->json([
                'status' => "0",
                'message' => $message,
                'error' => (object) $errors,
            ], 200);
        }
        $user = User::where(['user_access_token' => $request->access_token])->first();
        if (!$user) {
            
            return response()->json([
                'status' => "0",
                'message' => 'User Session Expired',
                'oData' => [],
                'errors' => (object) [],
            ],401);
        }
        
        $booking =Booking::find($request->booking_id);
        $booking->admin_response='pending';
        $booking->save();
      
        $relocation=BookingVehicleRelocation::where('booking_id',$request->booking_id)->first();
        $pictures = BookingPicture::where('booking_id',$request->booking_id)->get();
        $o_data['booking'] = convert_all_elements_to_string($booking);
        $o_data['vehicle_booking'] = convert_all_elements_to_string($relocation);
        $o_data['pictures']=convert_all_elements_to_string($pictures);

        return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 200); 

     }

     public function createVehicleRecoveryBookingStep1(Request $request)
    {

        $status = "1";
        $message = "Booking Created";
        $o_data = [];
        $errors = [];
        $rules = [
            'access_token' => 'required',
            'category_id' => 'required',
        ];        
        $messages = [
            'access_token.required' => trans('validation.access_token_required'),
        ];
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            $message = trans('validation.validation_error_occured');
            $errors = $validator->messages();
            return response()->json([
                'status' => "0",
                'message' => $message,
                'error' => (object) $errors,
            ], 200);
        }
        $user = User::where(['user_access_token' => $request->access_token])->first();
        if (!$user) {
            
            return response()->json([
                'status' => "0",
                'message' => 'User Session Expired',
                'oData' => [],
                'errors' => (object) [],
            ],401);
        }

        $booking = new Booking();
        $booking->category_id=$request->category_id;
        $booking->sender_id=$user->id;
        $booking->admin_response='not_completed';
        $booking->status='customer_requested';
        $booking->is_paid='no';
        $booking->save();
        
        $formattedNumber = str_pad($booking->id, 6, '0', STR_PAD_LEFT);
        $booking->booking_number="#MZ-".$formattedNumber;
        $booking->save();
      
        $o_data['booking'] = convert_all_elements_to_string($booking);

        return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 200); 
        
        

       
    }

    public function createVehicleRecoveryBookingStep2(Request $request)
    {

        $status = "1";
        $message = "Booking Created";
        $o_data = [];
        $errors = [];
        $rules = [
            'access_token' => 'required',
            'booking_id'=>'required',
            'pickup_date' => 'required',
            'country_from' => 'required',
            'city_from' => 'required',
            'area_from' => 'required',
            'building_from_name' => 'required',
            'building_from_no' => 'required',
            'address_from' => 'required',
            'latitude_from' => 'required',
            'longitude_from' => 'required',
            'vehicle_model' => 'required',
            'vehicle_type' => 'required',
            'extra_details_from' => 'required',
        ];        
        $messages = [
            'access_token.required' => trans('validation.access_token_required'),
        ];
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            $message = trans('validation.validation_error_occured');
            $errors = $validator->messages();
            return response()->json([
                'status' => "0",
                'message' => $message,
                'error' => (object) $errors,
            ], 200);
        }
        $user = User::where(['user_access_token' => $request->access_token])->first();
        if (!$user) {
            
            return response()->json([
                'status' => "0",
                'message' => 'User Session Expired',
                'oData' => [],
                'errors' => (object) [],
            ],401);
        }
        
        $booking = Booking::find($request->booking_id);
      
        $relocation=new BookingVehicleRecovery();
        $relocation->booking_id=$booking->id;
        $relocation->category_id=$booking->category_id;
        $relocation->pickup_date=$request->pickup_date;
        $relocation->collection_date=$request->pickup_date;
        $relocation->country_from=$request->country_from;
        $relocation->city_from=$request->city_from;
        $relocation->area_from=$request->area_from;
        $relocation->building_from_name=$request->building_from_name;
        $relocation->address_from=$request->address_from;
        $relocation->latitude_from=$request->latitude_from;
        $relocation->longitude_from=$request->longitude_from;
        $relocation->extra_details_from=$request->extra_details_from;
        $relocation->building_from_no=$request->building_from_no;
        $relocation->vehicle_model=$request->vehicle_model;
        $relocation->vehicle_type=$request->vehicle_type;
        $relocation->save(); 

        $o_data['booking'] = convert_all_elements_to_string($booking);
        $o_data['vehicle_recovery_booking'] = convert_all_elements_to_string($relocation);


        return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 200); 
        
        

       
    }

    public function createVehicleRecoveryBookingStep3(Request $request)
    {

        $status = "1";
        $message = "Booking Created";
        $o_data = [];
        $errors = [];
        $rules = [
            'access_token' => 'required',
            'pictures' => 'required',
            'booking_id' => 'required',
            
        ];        
        $messages = [
            'access_token.required' => trans('validation.access_token_required'),
        ];
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            $message = trans('validation.validation_error_occured');
            $errors = $validator->messages();
            return response()->json([
                'status' => "0",
                'message' => $message,
                'error' => (object) $errors,
            ], 200);
        }
        $user = User::where(['user_access_token' => $request->access_token])->first();
        if (!$user) {
            
            return response()->json([
                'status' => "0",
                'message' => 'User Session Expired',
                'oData' => [],
                'errors' => (object) [],
            ],401);
        }
        

       if ($request->hasFile('pictures')) {
            foreach ($request->file('pictures') as $file) {
                if ($file->isValid()) {
                    // Store the file and get the path
                    $storedPath = $file->store('booking_pictures', 'public');
                    
                    // Extract the filename from the stored path
                    $storedFilename = basename($storedPath);
        
                    // Create a new BookingPicture record
                    $picture = new BookingPicture;
                    $picture->booking_id = $request->booking_id;
                    $picture->picture = $storedFilename;
                    $picture->save();
                }
            }
        }
        $pictures = BookingPicture::where('booking_id',$request->booking_id)->get();
        $booking = Booking::find($request->booking_id);
        $relocation=BookingVehicleRecovery::where('booking_id',$request->booking_id)->first();
        $o_data['booking'] = convert_all_elements_to_string($booking);
        $o_data['vehicle_recovery_booking'] = convert_all_elements_to_string($relocation);
        $o_data['pictures']=convert_all_elements_to_string($pictures);
        return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 200); 
        
        

       
    }

    public function createVehicleRecoveryBookingStep4(Request $request)
    {

        $status = "1";
        $message = "Booking Created";
        $o_data = [];
        $errors = [];
        $rules = [
            'access_token' => 'required',
            'collection_date' => 'required',
            'country_to' => 'required',
            'city_to' => 'required',
            'area_to' => 'required',
            'building_to_name' => 'required',
            'address_to' => 'required',
            'latitude_to' => 'required',
            'longitude_to' => 'required',
            'extra_details_to' => 'required',
            'building_to_no' => 'required',
            'name_of_recipient' => 'required',
        ];        
        $messages = [
            'access_token.required' => trans('validation.access_token_required'),
        ];
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            $message = trans('validation.validation_error_occured');
            $errors = $validator->messages();
            return response()->json([
                'status' => "0",
                'message' => $message,
                'error' => (object) $errors,
            ], 200);
        }
        $user = User::where(['user_access_token' => $request->access_token])->first();
        if (!$user) {
            
            return response()->json([
                'status' => "0",
                'message' => 'User Session Expired',
                'oData' => [],
                'errors' => (object) [],
            ],401);
        }
        
        $relocation=BookingVehicleRecovery::where('booking_id',$request->booking_id)->first();
        $relocation->collection_date=$request->collection_date;
        $relocation->country_to=$request->country_to;
        $relocation->city_to=$request->city_to;
        $relocation->area_to=$request->area_to;
        $relocation->building_to_name=$request->building_to_name;
        $relocation->address_to=$request->address_to;
        $relocation->latitude_to=$request->latitude_to;
        $relocation->longitude_to=$request->longitude_to;
        $relocation->extra_details_to=$request->extra_details_to;
        $relocation->building_to_no=$request->building_to_no;
        $relocation->name_of_recipient=$request->name_of_recipient;
        $relocation->save(); 

        $pictures = BookingPicture::where('booking_id',$request->booking_id)->get();
        $booking = Booking::find($request->booking_id);
        $o_data['booking'] = convert_all_elements_to_string($booking);
        $o_data['vehicle_recovery_booking'] = convert_all_elements_to_string($relocation);
        $o_data['pictures']=convert_all_elements_to_string($pictures);

        return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 200); 
        
        

       
    }

    public function createVehicleRecoveryBookingStep5(Request $request)
     {
        $status = "1";
        $message = "Booking Created";
        $o_data = [];
        $errors = [];
        $rules = [
            'access_token' => 'required',
            'booking_id' => 'required',
        ];        
        $messages = [
            'access_token.required' => trans('validation.access_token_required'),
        ];
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            $message = trans('validation.validation_error_occured');
            $errors = $validator->messages();
            return response()->json([
                'status' => "0",
                'message' => $message,
                'error' => (object) $errors,
            ], 200);
        }
        $user = User::where(['user_access_token' => $request->access_token])->first();
        if (!$user) {
            
            return response()->json([
                'status' => "0",
                'message' => 'User Session Expired',
                'oData' => [],
                'errors' => (object) [],
            ],401);
        }
        
        $booking =Booking::find($request->booking_id);
        $booking->admin_response='pending';
        $booking->save();
      
        $relocation=BookingVehicleRecovery::where('booking_id',$request->booking_id)->first();
        $pictures = BookingPicture::where('booking_id',$request->booking_id)->get();
        $o_data['booking'] = convert_all_elements_to_string($booking);
        $o_data['vehicle_recovery_booking'] = convert_all_elements_to_string($relocation);
        $o_data['pictures']=convert_all_elements_to_string($pictures);

        return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 200); 

     }

     public function createItemBookingStep1(Request $request)
     {
 
         $status = "1";
         $message = "Booking Created";
         $o_data = [];
         $errors = [];
         $rules = [
             'access_token' => 'required',
             'category_id' => 'required',
         ];        
         $messages = [
             'access_token.required' => trans('validation.access_token_required'),
         ];
         $validator = Validator::make($request->all(), $rules, $messages);
 
         if ($validator->fails()) {
             $message = trans('validation.validation_error_occured');
             $errors = $validator->messages();
             return response()->json([
                 'status' => "0",
                 'message' => $message,
                 'error' => (object) $errors,
             ], 200);
         }
         $user = User::where(['user_access_token' => $request->access_token])->first();
         if (!$user) {
             
             return response()->json([
                 'status' => "0",
                 'message' => 'User Session Expired',
                 'oData' => [],
                 'errors' => (object) [],
             ],401);
         }
 
         $booking = new Booking();
         $booking->category_id=$request->category_id;
         $booking->sender_id=$user->id;
         $booking->admin_response='not_completed';
         $booking->status='customer_requested';
         $booking->is_paid='no';
         $booking->save();
         
         $formattedNumber = str_pad($booking->id, 6, '0', STR_PAD_LEFT);
         $booking->booking_number="#MZ-".$formattedNumber;
         $booking->save();
       
         $o_data['booking'] = convert_all_elements_to_string($booking);
 
         return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 200); 
         
         
 
        
     }
 
     public function createItemBookingStep2(Request $request)
     {
 
         $status = "1";
         $message = "Booking Created";
         $o_data = [];
         $errors = [];
         $rules = [
             'access_token' => 'required',
             'booking_id'=>'required',
             'pickup_date' => 'required',
             'country_from' => 'required',
             'city_from' => 'required',
             'area_from' => 'required',
             'building_from_name' => 'required',
             'building_from_no' => 'required',
             'address_from' => 'required',
             'latitude_from' => 'required',
             'longitude_from' => 'required',
             'no_of_items' => 'required',
             'item_description' => 'required',
             'extra_details_from' => 'required',
         ];        
         $messages = [
             'access_token.required' => trans('validation.access_token_required'),
         ];
         $validator = Validator::make($request->all(), $rules, $messages);
 
         if ($validator->fails()) {
             $message = trans('validation.validation_error_occured');
             $errors = $validator->messages();
             return response()->json([
                 'status' => "0",
                 'message' => $message,
                 'error' => (object) $errors,
             ], 200);
         }
         $user = User::where(['user_access_token' => $request->access_token])->first();
         if (!$user) {
             
             return response()->json([
                 'status' => "0",
                 'message' => 'User Session Expired',
                 'oData' => [],
                 'errors' => (object) [],
             ],401);
         }
         
         $booking = Booking::find($request->booking_id);
       
         $relocation=new BookingItemDelivery();
         $relocation->booking_id=$booking->id;
         $relocation->category_id=$booking->category_id;
         $relocation->pickup_date=$request->pickup_date;
         $relocation->dropoff_date=$request->pickup_date;
         $relocation->country_from=$request->country_from;
         $relocation->city_from=$request->city_from;
         $relocation->area_from=$request->area_from;
         $relocation->building_from_name=$request->building_from_name;
         $relocation->address_from=$request->address_from;
         $relocation->latitude_from=$request->latitude_from;
         $relocation->longitude_from=$request->longitude_from;
         $relocation->extra_details_from=$request->extra_details_from;
         $relocation->building_from_no=$request->building_from_no;
         $relocation->no_of_items=$request->no_of_items;
         $relocation->item_description=$request->item_description;
         $relocation->save(); 
 
         $o_data['booking'] = convert_all_elements_to_string($booking);
         $o_data['item_delivery_booking'] = convert_all_elements_to_string($relocation);
 
 
         return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 200); 
         
         
 
        
     }
 
     public function createItemBookingStep3(Request $request)
     {
 
         $status = "1";
         $message = "Booking Created";
         $o_data = [];
         $errors = [];
         $rules = [
             'access_token' => 'required',
             'pictures' => 'required',
             'booking_id' => 'required',
             
         ];        
         $messages = [
             'access_token.required' => trans('validation.access_token_required'),
         ];
         $validator = Validator::make($request->all(), $rules, $messages);
 
         if ($validator->fails()) {
             $message = trans('validation.validation_error_occured');
             $errors = $validator->messages();
             return response()->json([
                 'status' => "0",
                 'message' => $message,
                 'error' => (object) $errors,
             ], 200);
         }
         $user = User::where(['user_access_token' => $request->access_token])->first();
         if (!$user) {
             
             return response()->json([
                 'status' => "0",
                 'message' => 'User Session Expired',
                 'oData' => [],
                 'errors' => (object) [],
             ],401);
         }
         
 
        if ($request->hasFile('pictures')) {
             foreach ($request->file('pictures') as $file) {
                 if ($file->isValid()) {
                     // Store the file and get the path
                     $storedPath = $file->store('booking_pictures', 'public');
                     
                     // Extract the filename from the stored path
                     $storedFilename = basename($storedPath);
         
                     // Create a new BookingPicture record
                     $picture = new BookingPicture;
                     $picture->booking_id = $request->booking_id;
                     $picture->picture = $storedFilename;
                     $picture->save();
                 }
             }
         }
         $pictures = BookingPicture::where('booking_id',$request->booking_id)->get();
         $booking = Booking::find($request->booking_id);
         $relocation=BookingItemDelivery::where('booking_id',$request->booking_id)->first();
         $o_data['booking'] = convert_all_elements_to_string($booking);
         $o_data['item_delivery_booking'] = convert_all_elements_to_string($relocation);
         $o_data['pictures']=convert_all_elements_to_string($pictures);
         return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 200); 
         
         
 
        
     }
 
     public function createItemBookingStep4(Request $request)
     {
 
         $status = "1";
         $message = "Booking Created";
         $o_data = [];
         $errors = [];
         $rules = [
             'access_token' => 'required',
             'dropoff_date' => 'required',
             'country_to' => 'required',
             'city_to' => 'required',
             'area_to' => 'required',
             'building_to_name' => 'required',
             'address_to' => 'required',
             'latitude_to' => 'required',
             'longitude_to' => 'required',
             'extra_details_to' => 'required',
             'building_to_no' => 'required',
             'receiver_name' => 'required',
             'receiver_phone' => 'required',
             'receiver_dial_code' => 'required',
         ];        
         $messages = [
             'access_token.required' => trans('validation.access_token_required'),
         ];
         $validator = Validator::make($request->all(), $rules, $messages);
 
         if ($validator->fails()) {
             $message = trans('validation.validation_error_occured');
             $errors = $validator->messages();
             return response()->json([
                 'status' => "0",
                 'message' => $message,
                 'error' => (object) $errors,
             ], 200);
         }
         $user = User::where(['user_access_token' => $request->access_token])->first();
         if (!$user) {
             
             return response()->json([
                 'status' => "0",
                 'message' => 'User Session Expired',
                 'oData' => [],
                 'errors' => (object) [],
             ],401);
         }
         
         $relocation=BookingItemDelivery::where('booking_id',$request->booking_id)->first();
         $relocation->dropoff_date=$request->dropoff_date;
         $relocation->country_to=$request->country_to;
         $relocation->city_to=$request->city_to;
         $relocation->area_to=$request->area_to;
         $relocation->building_to_name=$request->building_to_name;
         $relocation->address_to=$request->address_to;
         $relocation->latitude_to=$request->latitude_to;
         $relocation->longitude_to=$request->longitude_to;
         $relocation->extra_details_to=$request->extra_details_to;
         $relocation->building_to_no=$request->building_to_no;
         $relocation->receiver_name=$request->receiver_name;
         $relocation->receiver_phone=$request->receiver_phone;
         $relocation->receiver_dial_code=$request->receiver_dial_code;
         $relocation->save(); 
 
         $pictures = BookingPicture::where('booking_id',$request->booking_id)->get();
         $booking = Booking::find($request->booking_id);
         $o_data['booking'] = convert_all_elements_to_string($booking);
         $o_data['item_delivery_booking'] = convert_all_elements_to_string($relocation);
         $o_data['pictures']=convert_all_elements_to_string($pictures);
 
         return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 200); 
         
         
 
        
     }
 
     public function createItemBookingStep5(Request $request)
      {
         $status = "1";
         $message = "Booking Created";
         $o_data = [];
         $errors = [];
         $rules = [
             'access_token' => 'required',
             'booking_id' => 'required',
         ];        
         $messages = [
             'access_token.required' => trans('validation.access_token_required'),
         ];
         $validator = Validator::make($request->all(), $rules, $messages);
 
         if ($validator->fails()) {
             $message = trans('validation.validation_error_occured');
             $errors = $validator->messages();
             return response()->json([
                 'status' => "0",
                 'message' => $message,
                 'error' => (object) $errors,
             ], 200);
         }
         $user = User::where(['user_access_token' => $request->access_token])->first();
         if (!$user) {
             
             return response()->json([
                 'status' => "0",
                 'message' => 'User Session Expired',
                 'oData' => [],
                 'errors' => (object) [],
             ],401);
         }
         
         $booking =Booking::find($request->booking_id);
         $booking->admin_response='pending';
         $booking->save();
       
         $relocation=BookingItemDelivery::where('booking_id',$request->booking_id)->first();
         $pictures = BookingPicture::where('booking_id',$request->booking_id)->get();
         $o_data['booking'] = convert_all_elements_to_string($booking);
         $o_data['item_delivery_booking'] = convert_all_elements_to_string($relocation);
         $o_data['pictures']=convert_all_elements_to_string($pictures);
 
         return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 200); 
 
      }

    
     /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $status     = "0";
        $message    = "";
        $o_data     = [];
        $errors     = [];
        
        $rules = [
            'customer' => 'required',
            'quantity' => 'required',
            'deligate_type' => 'required',
            'collection_address' => 'required',
            'deliver_address' => 'required',
            'receiver_name' => 'required',
            'receiver_email' => 'required',
            'receiver_phone' => 'required',
        ];

        if($request->deligate_type == 'truck'){
            $rule['truck_type'] = 'required';
        }
        $all = $request->all();
        $validator = Validator::make($request->all(),$rules);

        if ($validator->fails()) {
            $status = "0";
            $message = "Validation error occured";
            $errors = $validator->messages();
            
        }
        else{

            $deligate_details = [];
               
               $deligate = Deligate::where('slug',$request->deligate_type)->first();
               
               if(!empty($deligate->deligate_attributes)){

                    foreach($deligate->deligate_attributes as $attribute){
                        if(isset($all[$attribute->name])){
                            $deligate_details[$attribute->name] = $all[$attribute->name];    
                        }
                    }
               }

            $booking = Booking::create([
                'collection_address' => $request->collection_address,
                'deliver_address' => $request->deliver_address,
                'sender_id' => $request->customer,
                'receiver_name' => $request->receiver_name,
                'receiver_email'=> $request->receiver_email,
                'receiver_phone' => $request->receiver_phone,
                'deligate_id' => $deligate->id,
                'deligate_details' => json_encode($deligate_details),
                'truck_type_id' => $request->truck_type ?? null,
                'quantity' => $request->quantity,
                'admin_response' => 'pending',
                'status' => 'pending',
            ]);


            if(!empty($booking)){
                $booking_number = sprintf("%06d", $booking->id);
                $booking->booking_number = "#TX-".$booking_number;
                $booking->save();
            }

            if(!empty($booking) && !empty($booking_qoute)){
                $data['user'] = User::find($booking->sender_id);
                $data['booking'] = $booking;
               if(env('MAILS_ENABLE')){
                    Mail::to($data['user']->email)->send(new CustomerRequestMail($data));
                } 
            }

            if(!empty($booking)){
               
                $status = "1";
                $message = "Booking has been created successfully";
               
            }
            else
            {
                $status = "0";
                $message = "Booking could not be created";
            }

        }

        echo json_encode(['status' => $status, 'errors' => $errors, 'message' => $message, 'oData' => $o_data]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    

    public function bookingDetail(Request $request){
        $status = "1";
        $message = "Booking deleted";
        $o_data = [];
        $errors = [];
        $rules = [
            'access_token' => 'required',
            'booking_id' => 'required',
            
        ];        
        $messages = [
            'access_token.required' => trans('validation.access_token_required'),
        ];
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            $message = trans('validation.validation_error_occured');
            $errors = $validator->messages();
            return response()->json([
                'status' => "0",
                'message' => $message,
                'error' => (object) $errors,
            ], 200);
        }
        $user = User::where(['user_access_token' => $request->access_token])->first();
        if (!$user) {
            
            return response()->json([
                'status' => "0",
                'message' => 'User Session Expired',
                'oData' => [],
                'errors' => (object) [],
            ],401);
        }

        $booking =Booking::withCount('booking_qoutes')->with('category')->find($request->booking_id);
        
        $pictures = BookingPicture::where('booking_id',$request->booking_id)->get();
        $booking_qoute=BookingQoute::where('booking_id',$booking->id)
        ->where('company_id',$booking->company_id)->first();
        $o_data['booking'] = convert_all_elements_to_string($booking);
        $o_data['booking']['other_details'] = (object) []; 
        $o_data['booking']['category']=$booking->category;
        $o_data['booking']['booking_qoute']=$booking_qoute?$booking_qoute:(object) [];
            if ($booking->category_id == Category::DomesticHomeRelocation) {
                $o_data['booking']['other_details'] = $booking->booking_home_relocation;
            }

        else if($booking->category_id == Category::InternationalHomeRelocation){
            $o_data['booking']['other_details']=$booking->booking_home_relocation;
        }
        else if($booking->category_id == Category::OfficeRelocation){
            $o_data['booking']['other_details']=$booking->booking_office_relocation;
        }
        else if($booking->category_id == Category::StorageServices){
            $o_data['booking']['other_details']=$booking->booking_storage_services;
        }
        else if($booking->category_id == Category::VehicleRelocation){
            $o_data['booking']['other_details']=$booking->booking_vehicle_service;
        }

        else if($booking->category_id == Category::VehicleRecovery){
            $o_data['booking']['other_details']=$booking->booking_vehicle_recovery;
        }
        
        else if($booking->category_id == Category::ItemDelivery){
            $o_data['booking']['other_details']=$booking->booking_item_delivery;
        }
        $o_data['booking']['pictures']=convert_all_elements_to_string($pictures);
        return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 200); 
    }

    public function bookingRatingCheck(Request $request){
        $status = "1";
        $message = "Booking deleted";
        $o_data = [];
        $errors = [];
        $rules = [
            'access_token' => 'required',
            
        ];        
        $messages = [
            'access_token.required' => trans('validation.access_token_required'),
        ];
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            $message = trans('validation.validation_error_occured');
            $errors = $validator->messages();
            return response()->json([
                'status' => "0",
                'message' => $message,
                'error' => (object) $errors,
            ], 200);
        }
        $user = User::where(['user_access_token' => $request->access_token])->first();
        if (!$user) {
            
            return response()->json([
                'status' => "0",
                'message' => 'User Session Expired',
                'oData' => [],
                'errors' => (object) [],
            ],401);
        }

        $booking = Booking::where('status', 'customer_accepted')->with('company')
        ->whereNotIn('id', UserRating::pluck('booking_id'))->where('sender_id',$user->id)
        ->first();
        if(!empty($booking)){
        $pictures = BookingPicture::where('booking_id',$booking->id)->get();
        $booking_qoute=BookingQoute::where('booking_id',$booking->id)
        ->where('company_id',$booking->company_id)->first();
        $o_data['booking'] = convert_all_elements_to_string($booking);
        $o_data['booking']['other_details'] = (object) []; 
        $o_data['booking']['category']=$booking->category;
        $o_data['booking']['company']=$booking->company;
        $o_data['booking']['booking_qoute']= $booking_qoute;
            if ($booking->category_id == Category::DomesticHomeRelocation) {
                $o_data['booking']['other_details'] = $booking->booking_home_relocation;
            }

        else if($booking->category_id == Category::InternationalHomeRelocation){
            $o_data['booking']['other_details']=$booking->booking_home_relocation;
        }
        else if($booking->category_id == Category::OfficeRelocation){
            $o_data['booking']['other_details']=$booking->booking_office_relocation;
        }
        else if($booking->category_id == Category::StorageServices){
            $o_data['booking']['other_details']=$booking->booking_storage_services;
        }
        else if($booking->category_id == Category::VehicleRelocation){
            $o_data['booking']['other_details']=$booking->booking_vehicle_service;
        }

        else if($booking->category_id == Category::VehicleRecovery){
            $o_data['booking']['other_details']=$booking->booking_vehicle_recovery;
        }
        
        else if($booking->category_id == Category::ItemDelivery){
            $o_data['booking']['other_details']=$booking->booking_item_delivery;
        }
    
        $o_data['booking']['pictures']=convert_all_elements_to_string($pictures);
    }
    else{
        return response()->json([
            'status' => "0",
            'message' => 'No booking found',
            'oData' => [],
            'errors' => (object) [],
        ]);
    }
        return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 200); 
    }

    public function bookingList(Request $request){
        $status = "1";
        $message = "Booking list";
        $o_data = [];
        $errors = [];
        $rules = [
            'access_token' => 'required',
            
        ];        
        $messages = [
            'access_token.required' => trans('validation.access_token_required'),
        ];
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            $message = trans('validation.validation_error_occured');
            $errors = $validator->messages();
            return response()->json([
                'status' => "0",
                'message' => $message,
                'error' => (object) $errors,
            ], 200);
        }
        $user = User::where(['user_access_token' => $request->access_token])->first();
        if (!$user) {
            
            return response()->json([
                'status' => "0",
                'message' => 'User Session Expired',
                'oData' => [],
                'errors' => (object) [],
            ],401);
        }
        $all_bookings=[];

        $limit = isset($request->limit) ? $request->limit : 10;
        $offset = isset($request->page) ? ($request->page - 1) * $request->limit : 0;
    
        $bookings =Booking::withCount('booking_qoutes')->with('category')->where('admin_response','!=','not_completed')->where('sender_id',$user->id)->orderBy('id','desc')->limit($limit)->skip($offset)->get();
        if($bookings->count()>0){
            foreach($bookings as $booking){
                $booking->other_details=(object) [];
                $booking->pictures=(object) [];
                $booking->pictures = BookingPicture::where('booking_id',$booking->id)->get();
                if($booking->category_id == Category::DomesticHomeRelocation){
                    $booking->other_details=$booking->booking_home_relocation;
                }
                else if($booking->category_id == Category::InternationalHomeRelocation){
                    $booking->other_details=$booking->booking_home_relocation;
                }
                else if($booking->category_id == Category::OfficeRelocation){
                    $booking->other_details=$booking->booking_office_relocation;
                }
                else if($booking->category_id == Category::StorageServices){
                    $booking->other_details=$booking->booking_storage_services;
                }
                else if($booking->category_id == Category::VehicleRelocation){
                    $booking->other_details=$booking->booking_vehicle_service;
                }
        
                else if($booking->category_id == Category::VehicleRecovery){
                    $booking->other_details=$booking->booking_vehicle_recovery;
                }
                
                else if($booking->category_id == Category::ItemDelivery){
                    $booking->other_details=$booking->booking_item_delivery;
                }
                $all_bookings[]=$booking;
            }
        }
        $o_data['bookings']=convert_all_elements_to_string($all_bookings);

        return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 200); 
    }


    

    public function getOffers(Request $request){

        $status = "1";
        $message = "Booking deleted";
        $o_data = [];
        $errors = [];
        $rules = [
            'access_token' => 'required',
            'booking_id' => 'required',
            
        ];        
        $messages = [
            'access_token.required' => trans('validation.access_token_required'),
        ];
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            $message = trans('validation.validation_error_occured');
            $errors = $validator->messages();
            return response()->json([
                'status' => "0",
                'message' => $message,
                'error' => (object) $errors,
            ], 200);
        }
        $user = User::where(['user_access_token' => $request->access_token])->first();
        if (!$user) {
            
            return response()->json([
                'status' => "0",
                'message' => 'User Session Expired',
                'oData' => [],
                'errors' => (object) [],
            ],401);
        }


        $offers = BookingQoute::with('company.company')->orderBy('updated_at','desc')
        ->where('booking_id', $request->booking_id)
        ->get();

        
        $o_data['offers']=convert_all_elements_to_string($offers);
        return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 200); 

    }

    public function getSingleOffer(Request $request){

        $status = "1";
        $message = "Booking deleted";
        $o_data = [];
        $errors = [];
        $rules = [
            'access_token' => 'required',
            'offer_id' => 'required',
            
        ];        
        $messages = [
            'access_token.required' => trans('validation.access_token_required'),
        ];
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            $message = trans('validation.validation_error_occured');
            $errors = $validator->messages();
            return response()->json([
                'status' => "0",
                'message' => $message,
                'error' => (object) $errors,
            ], 200);
        }
        $user = User::where(['user_access_token' => $request->access_token])->first();
        if (!$user) {
            
            return response()->json([
                'status' => "0",
                'message' => 'User Session Expired',
                'oData' => [],
                'errors' => (object) [],
            ],401);
        }


        $offers = BookingQoute::with('company.company')
        ->where('id', $request->offer_id)
        ->first();
    
    


        
        $o_data['offer']=convert_all_elements_to_string($offers);
        return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 200); 

    }
    public function acceptOffer(Request $request){

        $status = "1";
         $message = "Offer Accepted";
         $o_data = [];
         $errors = [];
         $rules = [
             'access_token' => 'required',
             'offer_id' => 'required',
         ];        
         $messages = [
             'access_token.required' => trans('validation.access_token_required'),
         ];
         $validator = Validator::make($request->all(), $rules, $messages);
 
         if ($validator->fails()) {
             $message = trans('validation.validation_error_occured');
             $errors = $validator->messages();
             return response()->json([
                 'status' => "0",
                 'message' => $message,
                 'error' => (object) $errors,
             ], 200);
         }
         $user = User::where(['user_access_token' => $request->access_token])->first();
         if (!$user) {
             
             return response()->json([
                 'status' => "0",
                 'message' => 'User Session Expired',
                 'oData' => [],
                 'errors' => (object) [],
             ],401);
         }

         $offer = BookingQoute::find($request->offer_id);
         $offer->status='accepted';
         $offer->save();

         $booking =Booking::find($offer->booking_id);
         $booking->company_id=$offer->company_id;
         $booking->qouted_amount=$offer->price;
         $booking->status='customer_accepted';
         $booking->save();

        $link = url('portal');
        $mailbody =  view("mail.quote_accepted",compact('user','link'));
        $res = send_email($user->email,'Quote accepted successfully!!',$mailbody);
         
        $company=User::find($booking->company_id);
        
        $link = url('portal');
        $mailbody =  view("mail.company_quote_accepted",compact('booking','company','user','link'));
        $user=$company;
        $res = send_email($user->email,'The customer has accepted your offer!!',$mailbody);

        

         return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 200); 
 

    }

    public function rejectOffer(Request $request){

        $status = "1";
         $message = "Offer Rejected";
         $o_data = [];
         $errors = [];
         $rules = [
             'access_token' => 'required',
             'offer_id' => 'required',
         ];        
         $messages = [
             'access_token.required' => trans('validation.access_token_required'),
         ];
         $validator = Validator::make($request->all(), $rules, $messages);
 
         if ($validator->fails()) {
             $message = trans('validation.validation_error_occured');
             $errors = $validator->messages();
             return response()->json([
                 'status' => "0",
                 'message' => $message,
                 'error' => (object) $errors,
             ], 200);
         }
         $user = User::where(['user_access_token' => $request->access_token])->first();
         if (!$user) {
             
             return response()->json([
                 'status' => "0",
                 'message' => 'User Session Expired',
                 'oData' => [],
                 'errors' => (object) [],
             ],401);
         }

         $offer = BookingQoute::find($request->offer_id);
         $offer->status='rejected';
         $offer->save();

         return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 200); 
 

    }

    public function addRating(Request $request)
    {
        

            $status = "1";
            $message = "Booking Canceled";
            $o_data = [];
            $errors = [];
            $rules = [
                'access_token' => 'required',
                'booking_id' => 'required',
                'vendor_id' => 'required',
                'rating' => 'required|numeric|min:0|max:5'
            ];        
            $messages = [
                'access_token.required' => trans('validation.access_token_required'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
    
            if ($validator->fails()) {
                $message = trans('validation.validation_error_occured');
                $errors = $validator->messages();
                return response()->json([
                    'status' => "0",
                    'message' => $message,
                    'error' => (object) $errors,
                ], 200);
            }
            $user = User::where(['user_access_token' => $request->access_token])->first();
            if (!$user) {
                
                return response()->json([
                    'status' => "0",
                    'message' => 'User Session Expired',
                    'oData' => [],
                    'errors' => (object) [],
                ],401);
            }

            $exists_review = UserRating::where([
                'user_id' => $user->id,
                'vendor_id' => $request->vendor_id,
                'booking_id' => $request->booking_id
            ])->exists();

//            dd($exists_review);
            if ($exists_review) {
                return response()->json([
                    'status' => "0",
                    'message' => 'Rating already added',
                    'oData' => [],
                    'errors' => (object) [],
                ]);
            }

            UserRating::create([
                'rating' => $request->rating,
                'review' => $request->review,
                'user_id' => $user->id,
                'vendor_id' => $request->vendor_id,
                'booking_id' => $request->booking_id
            ]);

            $ratings = UserRating::where('vendor_id', $request->vendor_id);
            $total_ratings = $ratings->sum('rating');
            $total_count = $ratings->count();

            $average_rating = $total_ratings / $total_count;
            if ($average_rating > 5) {
                $average_rating = 5;
            }

            $booking = Booking::where('id', $request->booking_id)->first();
            $booking->rating=$request->rating;
            $booking->save();
            $vendor = User::find($request->vendor_id);
           
            $vendor->ratings = $average_rating;
            $vendor->total_ratings = $total_count;
            $vendor->save();

            $oData['booking'] = convert_all_elements_to_string($booking->toArray());
            $oData['vendor'] = convert_all_elements_to_string($vendor->toArray());

            return response()->json([
                'status' => "1",
                'message' => 'Rating added successfully ',
                'oData' => [],
                'errors' => (object) [],
            ]);
       
    }

    
    public function cancelBooking(Request $request)
      {
         $status = "1";
         $message = "Booking Canceled";
         $o_data = [];
         $errors = [];
         $rules = [
             'access_token' => 'required',
             'booking_id' => 'required',
         ];        
         $messages = [
             'access_token.required' => trans('validation.access_token_required'),
         ];
         $validator = Validator::make($request->all(), $rules, $messages);
 
         if ($validator->fails()) {
             $message = trans('validation.validation_error_occured');
             $errors = $validator->messages();
             return response()->json([
                 'status' => "0",
                 'message' => $message,
                 'error' => (object) $errors,
             ], 200);
         }
         $user = User::where(['user_access_token' => $request->access_token])->first();
         if (!$user) {
             
             return response()->json([
                 'status' => "0",
                 'message' => 'User Session Expired',
                 'oData' => [],
                 'errors' => (object) [],
             ],401);
         }
         
         $booking =Booking::find($request->booking_id);
         $booking->admin_response='canceled';
         $booking->status='canceled';
         $booking->save();
       
         $relocation=BookingItemDelivery::where('booking_id',$request->booking_id)->first();
         $pictures = BookingPicture::where('booking_id',$request->booking_id)->get();
         $o_data['booking'] = convert_all_elements_to_string($booking);
         $o_data['item_delivery_booking'] = convert_all_elements_to_string($relocation);
         $o_data['pictures']=convert_all_elements_to_string($pictures);
 
         return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 200); 
 
      }
}
