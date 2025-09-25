<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use App\Models\Booking;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    //
    public function index()
    {
        $page_heading = "Dashboard";
        
        $customerData = DB::table('users')->whereIn('role_id', [2, 3])->where('phone_verified' , 1)->count();
       $driverData = User::leftJoin('companies', 'companies.user_id', '=', 'users.id')
    ->where('users.role_id', 4)
    ->whereNotIn('users.id', function($query) {
        $query->select('user_id')
              ->from('blacklists')
              ->whereColumn('users.id','=','blacklists.user_id');
    })
    ->distinct('users.id') // eliminate duplicates
    ->count('users.id');


       $bookingData = Booking::join('users as customers','customers.id','=','bookings.sender_id')
    ->join('categories','categories.id','=','bookings.category_id')
    
    ->distinct('bookings.id')
    ->count('bookings.id');

        $bookings = DB::table('bookings')
            ->select(
                DB::raw("TO_CHAR(created_at, 'YYYY-MM') as month"),
                DB::raw("COUNT(*) as count")
            )
            ->groupBy('month')
            ->orderBy('month')
            ->get();
        // return $bookings;
        $customerss = DB::table('users')->where('role_id' , 3)->orderBy('id','DESC')->take(7)->get();


        $roles = DB::table('bookings')
                    ->where('admin_response','pending')
                    ->count();
                    

        $customersss = DB::table('users')->where('role_id' , 3)
                    ->select(DB::raw('created_at as month'), DB::raw('COUNT(*) as count'))
                    ->groupBy('month')
                    ->get();

        
        return view('admin.dashboard', compact('page_heading','customerData','customersss','driverData','bookings','bookingData','customerss','roles'));
    }
}
