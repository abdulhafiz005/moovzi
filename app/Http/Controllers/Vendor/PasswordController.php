<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Models\User;
use Carbon\Carbon;

class PasswordResetController extends Controller
{

    public function showResetForm($token)
    {
        User::findOrFail(decrypt($token));
        return view('vendor.password.form', ['token' => $token]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'password' => 'required|confirmed|min:6',
        ]);

        User::findOrFail(decrypt($token))->update([
            'password' => Hash::make($request->password)
        ]);

        return redirect()->route('vendor.login')->with('success', 'Password set successfully!');
    }
}