<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Country;
use App\Models\Languages;
use App\Models\Category;

class BasicController extends Controller
{
    //
    public function country_list(REQUEST $request){
        $status   = "0";
        $message  = "";
        $o_data   = [];
        $errors   = [];

        $country_list = Country::where(['country_status'=>1,'deleted_at'=>NULL])->orderBy('country_name','asc')->get()->toArray();
        if(!empty($country_list)){
            $status = "1";
            $message = "success";
            $o_data['list'] = $country_list;
        }else{
            $message = "no data to list";
        }
        $o_data = convert_all_elements_to_string($o_data);
        return response()->json(['status' => (string)$status, 'error' => (object)$errors, 'message' => $message, 'oData' => (object)$o_data], 200);
    }
    public function language_list(REQUEST $request){
        $status   = "0";
        $message  = "";
        $o_data   = [];
        $errors   = [];

        $country_list = Languages::where(['language_status'=>1,'deleted_at'=>NULL])->orderBy('language_name','asc')->get()->toArray();
        if(!empty($country_list)){
            $status = "1";
            $message = "success";
            $o_data['list'] = $country_list;
        }else{
            $message = "no data to list";
        }
        $o_data = convert_all_elements_to_string($o_data);
        return response()->json(['status' => (string)$status, 'error' => (object)$errors, 'message' => $message, 'oData' => (object)$o_data], 200);
    }
    public function activity_list(REQUEST $request){
        $status   = "0";
        $message  = "";
        $o_data   = [];
        $errors   = [];

        $country_list = Category::with('children')->where(['category_status'=>1,'deleted_at'=>NULL,'parent_category_id'=>0])->orderBy('category_name','asc')->get()->toArray();
        if(!empty($country_list)){
            $status = "1";
            $message = "success";
            $o_data['list'] = $country_list;
        }else{
            $message = "no data to list";
        }
        $o_data = convert_all_elements_to_string($o_data);
        return response()->json(['status' => (string)$status, 'error' => (object)$errors, 'message' => $message, 'oData' => (object)$o_data], 200);
    }
}
