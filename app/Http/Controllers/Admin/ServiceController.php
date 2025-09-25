<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;
use Validator;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;
use DB;
use Carbon\Carbon;

class ServiceController extends Controller
{
    //
    public function index(REQUEST $request) {
        $page_heading = "Web Services";
        $list = Service::orderBy('created_at','desc')->get();
        $mode="List";
        return view('admin.service.list',compact('page_heading','mode','list'));
    }

    public function create()
    {
        $page_heading = "Web Service Create";
        $mode = "create";
        $id = "";
        $title = "";
        $details = "";
        $image = "";
        $status = "1";
        $route_back = route('service.list');
        return view("admin.service.form", compact('page_heading', 'mode', 'id', 'title', 'details', 'image', 'status','route_back'));
    }

    public function store(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];
        $redirectUrl = '';

        $rules = [
            'title' => 'required',
            'details' => 'required'
        ];

        if(!$request->id){
            $rules['image'] = 'required';
        }
                
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $status = "0";
            $message = "Validation error occured";
            $errors = $validator->messages();
        } else {
            $input = $request->all();

            $check_exist = Service::where(['title' => $request->title])->where('id', '!=', $request->id)->get()->toArray();
            if (empty($check_exist)) {
                $ins = [
                    'title' => $request->title,
                    'details' => $request->details,
                    'updated_at' => gmdate('Y-m-d H:i:s'),
                    'status' => $request->status,
                ];

                if($request->file("image")){
                    $response = image_upload($request,'service_images','image');
                    if($response['status']){
                        $ins['image'] = $response['link'];
                    }
                }

                if ($request->id != "") {
                    $category = Service::find($request->id);
                    $category->update($ins);

                    $status = "1";
                    $message = "Web Service updated succesfully";
                } else {
                    $ins['created_at'] = gmdate('Y-m-d H:i:s');
                    $category = Service::create($ins);

                    $status = "1";
                    $message = "Web Service added successfully";
                }
            } else {
                $status = "0";
                $message = "Service Title should be unique";
                $errors['name'] = $request->name . " already added";
            }

        }
        echo json_encode(['status' => $status, 'message' => $message, 'errors' => $errors]);
    }

    public function edit($id)
    {

        $id = $id;
        $datamain = Service::find($id);

        if ($datamain) {
            $page_heading = "Web Service Edit";
            $mode = "edit";
            $id = $datamain->id;
            $title = $datamain->title;
            $details = $datamain->details;
            $image = $datamain->image;
            $status = $datamain->status;

        return view("admin.service.form", compact('page_heading', 'mode', 'id', 'title', 'details', 'image', 'status'));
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
        $category = Service::find($id);
        if ($category) {
            $category->delete();
             $status = "1";
            $message = "Web Service removed successfully";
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
        if (Service::where('id', $id)->update(['status' => $request->status == '1'?'1':'0'])) {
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

        $category_data = Service::where(['id' => $id])->first();

        if( $category_data ) {
            Service::destroy($id);

            $message = "Web Service deleted successfully";
            $status = "1";
        }
        else {
            $message = "Invalid Service data";
        }

        echo json_encode([
            'status' => $status , 'message' => $message
        ]);
    }
}
