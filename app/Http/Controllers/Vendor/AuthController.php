<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use DB;

class AuthController extends Controller
{
    //
    public function login()
    {
        if (Auth::check() && (Auth::user()->role_id == '4' || Auth::user()->role_id == '5')) {
            return redirect()->route('vendor.dashboard');
        }
        $page_title='Vendor Login';
        return view('vendor.login',compact('page_title'));
    }
    public function check_login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => 'required',
        ]);

        // Validate request
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
           
            if (Auth::check() && (Auth::user()->role_id == '4' || Auth::user()->role_id == '5')) {
                if(Auth::user()->status !== 'active'){
                    session()->pull("user_id");
        Auth::logout();
                    return Redirect::back()->withErrors(['message' => 'Your account is not active. Please contact admin.']);
                 //   return response()->json(['success' => true, 'message' => "Your account is not active. Please contact admin."]);
                   }
                $request->session()->put('user_id',Auth::user()->id);
                if($request->timezone){
                    $request->session()->put('user_timezone',$request->timezone);
                }
                return redirect()->intended('/vendor');
                return response()->json(['success' => true, 'message' => "Logged in successfully."]);
            } else {
                return Redirect::back()->withErrors(['message' => 'Invalid Credentials!']);
            }

        }

        return Redirect::back()->withErrors(['message' => 'Invalid Credentials!']);
    }
    public function logout(){
        session()->pull("user_id");
        Auth::logout();
        return redirect()->route('vendor.login');
    }
    public function access_restricted(){
        $page_heading = "Access Restricted";
        return view('vendor.access_restricted',compact('page_heading'));
    }






}
