<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\UserCard;
use App\Models\CategoryLanguages;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;
use DB;
use Carbon\Carbon;

class UserController extends Controller
{
    //
    public function index(REQUEST $request) {
        $page_heading = "Users";
        $list = User::where('vendor_id',auth()->id())->orderBy('created_at','desc')->get();
        $mode="List";
        return view('vendor.users.list',compact('page_heading','mode','list'));
    }

    public function create()
    {
        $page_heading = "Users";
        $mode = "Create";
        $id = "";
        $name = "";
        $image = "";
        $status = "1";
        $route_back = route('vendor_users.list');
        $user = Auth::user();
        return view("vendor.users.create", compact('page_heading', 'mode', 'id', 'name', 'image', 'status','route_back','user'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email'=>'required|unique:users,email',
            'first_name'=>'required',
            'last_name'=>'required',
            'password'=>'required|min:6',
        ]);
        if ($validator->fails()) {
            return back()->with('error', $validator->messages()->first());

        } else {

            User::create([
               'vendor_id' => auth()->id(),
               'role_id' => 5,
               'name' => $request->first_name . ' '. $request->last_name,
               'first_name' => $request->first_name,
               'last_name' =>  $request->last_name,
                'status' =>  'active',
                'email' => $request->email,
               'password' => bcrypt($request->password),
               'dial_code' => $request->dial_code,
               'phone' => $request->phone,
               'permissions' => $request->permissions ?? []
            ]);

        }
        return redirect()->route('vendor_users.list');
    }

    public function edit($id)
    {

        $user = User::find($id)->load('vendor');

            $page_heading = "Edit User";
            $mode = "Edit";


        return view("vendor.users.edit", compact('page_heading', 'mode', 'id', 'user'));

    }
    public function update($id, Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email'=>'required|unique:users,email,'.$request->id,
            'first_name'=>'required',
            'last_name'=>'required',
        ]);
        if ($validator->fails()) {
            return back()->with('error', $validator->messages()->first());

        } else {
            $user = User::find($id);
            $user->update([
                'name' => $request->first_name . ' '. $request->last_name,
                'first_name' => $request->first_name,
                'last_name' =>  $request->last_name,
                'status' =>  'active',
                'email' => $request->email,
                'password' => $request->password ? bcrypt($request->password) : $user->password,
                'dial_code' => $request->dial_code,
                'phone' => $request->phone,
                'permissions' => $request->permissions ?? []
            ]);

        }
        return redirect()->route('vendor_users.list');
    }
    public function destroy($id)
    {
        User::destroy($id);

        return redirect()->route('vendor_users.list');

    }


}
