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

        $user = User::findOrFail(decrypt($request->token));

        // if ($request->password === config('global.temp_password')) {
        //     return back()->withErrors([
        //         'password' => 'You cannot use the temporary password. Please choose a new one.'
        //     ])->withInput();
        // }

        if (Hash::check($request->password, $user->password)) {
            return back()->withErrors([
                'password' => 'You cannot reuse this password. Please choose a new one.'
            ])->withInput();
        }

        $user->update([
            'password' => Hash::make($request->password)
        ]);

        return redirect()->route('vendor.login')->with('success', 'Password set successfully!');
    }
}