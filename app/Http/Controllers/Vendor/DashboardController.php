<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use App\Models\Booking;
use Carbon\Carbon;

class DashboardController extends Controller
{
    //
    public function index()
    {
        $page_heading = "Dashboard";
        
        $customerData = DB::table('users')->where('role_id' , 3)->count();
        $driverData = DB::table('users')->where('role_id' , 4)->count();
        $bookingData = DB::table('bookings')->count();

        $bookings = DB::table('bookings')
                    ->select(DB::raw('created_at as month'), DB::raw('COUNT(*) as count'))
                    ->groupBy('month')
                    ->get();
        
        $customerss = DB::table('users')->where('role_id' , 3)->orderBy('id','DESC')->take(7)->get();


        $roles = DB::table('bookings')
                    ->where('admin_response','pending')
                    ->count();
                    

        $customersss = DB::table('users')->where('role_id' , 3)
                    ->select(DB::raw('created_at as month'), DB::raw('COUNT(*) as count'))
                    ->groupBy('month')
                    ->get();

        
        return view('vendor.dashboard', compact('page_heading','customerData','customersss','driverData','bookings','bookingData','customerss','roles'));
    }
}
