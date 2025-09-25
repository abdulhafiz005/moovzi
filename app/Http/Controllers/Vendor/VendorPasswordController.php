<?php

namespace App\Http\Controllers\Vendor;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Models\User;
use Carbon\Carbon;
use App\Http\Controllers\Controller;

class VendorPasswordController extends Controller
{

    public function showResetForm($token)
    {
        User::findOrFail(decrypt($token));
        $page_title='Create Password';
        return view('vendor.password.form', ['token' => $token, 'page_title' => $page_title, 'page_heading' => $page_title]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'password' => 'required|confirmed|min:6',
        ]);

        User::findOrFail(decrypt($request->token))->update([
            'password' => Hash::make($request->password)
        ]);

        return redirect()->route('vendor.login')->with('success', 'Password set successfully!');
    }
}