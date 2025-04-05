<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UserCard;
use App\Models\CategoryLanguages;
use Validator;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;
use DB;
use Carbon\Carbon;

class UserCardController extends Controller
{
    //
    public function index(REQUEST $request) {
        $user = Auth::user();
        $page_heading = "User Cards";
        $list = UserCard::orderBy('created_at','desc')->where('users_id',$user->id)->get();
        $mode="List";
        return view('vendor.user_cards.list',compact('page_heading','mode','list'));
    }

    public function create()
    {
        $page_heading = "Web Banner Create";
        $mode = "create";
        $id = "";
        $name = "";
        $image = "";
        $status = "1";
        $route_back = route('user_cards.list');
        return view("vendor.user_cards.create", compact('page_heading', 'mode', 'id', 'name', 'image', 'status','route_back'));
    }

    public function store(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];
        $redirectUrl = '';

        $rules = [
            'name' => 'required',
        ];

        if($request->id == null || $request->id == ''){
            $rules['image'] = 'required';
        }
        $all = $request->all();
                
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $status = "0";
            $message = "Validation error occured";
            $errors = $validator->messages();
        } else {
            $input = $request->all();

            $check_exist = UserCard::where(['name' => $request->name])->where('id', '!=', $request->id)->get()->toArray();
            if (empty($check_exist)) {
                $ins = [
                    'name' => $request->name,
                    'updated_at' => gmdate('Y-m-d H:i:s'),
                    'status' => $request->status,
                ];

                if($request->file("image")){
                    $response = image_upload($request,'banner_images','image');
                    if($response['status']){
                        $ins['image'] = $response['link'];
                    }
                }

                if ($request->id != "") {
                    $category = Webbanner::find($request->id);
                    $category->update($ins);

                    $status = "1";
                    $message = "Web Banner updated succesfully";
                } else {
                    $ins['created_at'] = gmdate('Y-m-d H:i:s');
                    $category = Webbanner::create($ins);

                    $status = "1";
                    $message = "Web Banner added successfully";
                }
            } else {
                $status = "0";
                $message = "Banner Name should be unique";
                $errors['name'] = $request->name . " already added";
            }

        }
        echo json_encode(['status' => $status, 'message' => $message, 'errors' => $errors]);
    }

    public function edit($id)
    {

        $id = $id;
        $datamain = Webbanner::find($id);

        if ($datamain) {
            $page_heading = "Web Banner Edit";
            $mode = "edit";
            $id = $datamain->id;
            $name = $datamain->name;
            $image = $datamain->image;
            $status = $datamain->status;

        return view("vendor.user_cards.create", compact('page_heading', 'mode', 'id', 'name', 'image', 'status'));
        } else {
            abort(404);
        }
    }

    public function destroy($id)
    {

        $status = "0";
        $message = "";
        $o_data = [];
        $id = decrypt($id);
        $category = Webbanner::find($id);
        if ($category) {
            $category->delete();
             $status = "1";
            $message = "WebBanner removed successfully";
        } else {
            $message = "Sorry!.. You cant do this?";
        }

        return redirect()->back();

    }


    public function change_status(Request $request)
    {   
        $status = "0";
        $message = "";

        $id = decrypt($request->id);
        if (Webbanner::where('id', $id)->update(['status' => $request->status == '1'?'1':'0'])) {
            $status = "1";
            $msg = "Successfully activated";
            if (!$request->status) {
                $msg = "Successfully deactivated";
            }
            $message = $msg;
        } else {
            $message = "Something went wrong";
        }
        echo json_encode(['status' => $status, 'message' => $message]);
    }

   


    public function delete(REQUEST $request,$id) {
        $status = "0";
        $message = "";


        $id = decrypt( $id );

        $category_data = Webbanner::where(['id' => $id])->first();

        if( $category_data ) {
            Webbanner::destroy($id);

            $message = "Web Banner deleted successfully";
            $status = "1";
        }
        else {
            $message = "Invalid category data";
        }

        echo json_encode([
            'status' => $status , 'message' => $message
        ]);
    }
}
