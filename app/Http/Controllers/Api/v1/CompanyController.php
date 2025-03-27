<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\BookingQoute;
use App\Models\CategoryLanguages;
use App\Models\UserRating;
use Validator;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;
use DB;
use Carbon\Carbon;

class CompanyController extends Controller
{
    //
    
    public function getCompanyDetail(Request $request){
        
        BookingQoute::truncate();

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
