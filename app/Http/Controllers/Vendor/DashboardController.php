<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;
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
        
        $user = Auth::user();
        
        $companyCategories = $user->company->categories->pluck('id')->toArray();
        $bookings = DB::table('bookings')
            ->where('bookings.created_at', '>', $user->created_at)
            ->whereIn('bookings.category_id', $companyCategories)
            ->get();

        
        $customerss = DB::table('users')->where('role_id' , 3)->orderBy('id','DESC')->take(7)->get();


        $roles = DB::table('bookings')
        ->whereIn('bookings.category_id', $companyCategories)
        ->where('admin_response','pending')
        ->where('bookings.created_at', '>', $user->created_at)
        ->count();

        $Inprogress = DB::table('bookings')
        ->whereIn('bookings.category_id', $companyCategories)
        ->where('admin_response', 'approved')
        ->where('bookings.status', '=', 'customer_accepted')
        ->where('bookings.company_id', $user->id)
        ->where('bookings.created_at', '>', $user->created_at)
        ->where('bookings.is_paid', '!=', 'yes')
        ->count();

        $Completed = DB::table('bookings')
        ->whereIn('bookings.category_id', $companyCategories)
        ->where('admin_response', 'approved')
        ->where('bookings.company_id', $user->id)
        ->where('bookings.is_paid','yes')
        ->count();
                    

        $customersss = DB::table('users')->where('role_id' , 3)
                    ->select(DB::raw('created_at as month'), DB::raw('COUNT(*) as count'))
                    ->groupBy('month')
                    ->get();

        
        return view('vendor.dashboard', compact('page_heading','Completed','Inprogress','bookings','customerData','customersss','driverData','bookings','bookingData','customerss','roles'));
    }
}
