<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;
use Illuminate\Support\Facades\Auth;
use App\Models\JoinRequest;
use Yajra\DataTables\Facades\DataTables;
use DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Kreait\Firebase\Contract\Database;


class JoinRequestController extends Controller
{
    //
    public function index(REQUEST $request) {
        $page_heading = "Join Requests";
        $list = JoinRequest::orderBy('created_at','desc')->get();
        $mode="List";
        return view('admin.join_request.list',compact('page_heading','mode','list'));
    }


    public function view($id){
        $page_heading = 'Request To Join Query';
        $mode = "View";
        $id = decrypt($id);
        
        $query = JoinRequest::findOrFail($id);

        return view('admin.join_request.form',compact('mode', 'page_heading', 'query'));

    }
}
