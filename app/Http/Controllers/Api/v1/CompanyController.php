<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\TempUser;
use App\Models\Booking;
use App\Models\BookingStatusTracking;
use App\Models\BookingHomeRelocation;
use App\Models\BookingItemDelivery;
use App\Models\BookingOfficeRelocation;
use App\Models\BookingStorageService;
use App\Models\BookingVehicleRecovery;
use App\Models\BookingVehicleRelocation;
use App\Models\UserRating;
use App\Models\CategoryLanguages;
use Validator;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;
use DB;
use Carbon\Carbon;

class CompanyController extends Controller
{
    //
    
    public function getCompanyDetail(Request $request){
        
        // BookingStatusTracking::truncate();
        // Booking::truncate();
        // BookingPicture::truncate();
        // BookingHomeRelocation::truncate();
        // BookingItemDelivery::truncate();
        // BookingOfficeRelocation::truncate();
        // BookingStorageService::truncate();
        // BookingVehicleRecovery::truncate();
        // BookingVehicleRelocation::truncate();
        // UserRating::truncate();
        

        $status = "1";
        $message = "Company Detail";
        $o_data = [];
        $errors = [];
        $rules = [
            'company_id' => 'required',
            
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
        
        $company = User::with('vendor_rating')->with('vendor_rating.user')->with('company')->find($request->company_id);
        $o_data['company']=$company;

        return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 200);
            
    }


    
}
