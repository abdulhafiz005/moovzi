<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\CategoryLanguages;
use Validator;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;
use DB;
use Carbon\Carbon;

class CategoryController extends Controller
{
    //
    
    public function getCategoryList(Request $request){

        $status = "1";
        $message = "Booking Created";
        $o_data = [];
        $errors = [];

        $categories = Category::orderBy('id', 'asc')->get();
        $o_data['categories']=convert_all_elements_to_string($categories);

        return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 200);
            
    }


    
}
