<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Company;
use App\Models\TruckType;
use App\Models\Wallet;
use App\Models\ShippingMethod;
use App\Models\DriverDetail;
use App\Models\Booking;
use App\Models\Category;
use App\Models\Deligate;
use App\Models\user_wallet_transactions;
use App\Models\CompanyCategory;
use App\Models\BookingQoute;
use App\Models\BookingAdditionalCharge;
use App\Models\BookingStatusTracking;
use Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
// use Ozdemir\Datatables\Datatables;
// use Ozdemir\Datatables\DB\LaravelAdapter;
use Yajra\DataTables\Facades\DataTables;
use DB;
use Carbon\Carbon;
use App\Mail\CustomerRequestMail;
use App\Mail\DriverRequestMail;
use App\Mail\DriverQoutedRequest;
use App\Mail\CustomerRequestUpdateMail;
use Kreait\Firebase\Contract\Database;
use Mail;

class BookingController extends Controller
{
    public function __construct(Database $database)
    {
        $this->database = $database;
    }
    public function index(REQUEST $request)
    {
        $page_heading = "In Progress Requests";
        $mode = "List";
        return view('vendor.bookings.list', compact('mode', 'page_heading'));
    }

    public function index_total(REQUEST $request)
    {
        $page_heading = "All Requests";
        $mode = "List";
        return view('vendor.bookings.list_total', compact('mode', 'page_heading'));
    }

    public function gettotalbookingList(){

        $sqlBuilder = Booking::join('users as customers','customers.id','=','bookings.sender_id')->join('categories','categories.id','=','bookings.category_id')->leftJoin('users as companies','companies.id','=','bookings.company_id')
        ->select(
            [
            DB::raw('bookings.id::text as id'),
            DB::raw('bookings.booking_number::text as booking_number'),
            DB::raw('customers.name::text as customer_name'),
            DB::raw('companies.name::text as company_name'),
            DB::raw('categories.id::text as category_id'),
            DB::raw('categories.name::text as category_name'),
            DB::raw('bookings.status::text as booking_status'),
            DB::raw('bookings.created_at::text as created_at'),
            DB::raw('bookings.admin_response::text as admin_response'),
            DB::raw('bookings.qouted_amount::text as qouted_amount'),
            DB::raw('bookings.is_paid::text as is_paid'),
            DB::raw('bookings.created_at::text as created_at'),
        ])->addSelect(['total_companies' => CompanyCategory::selectRaw('count(*) as total_categories')
        ->whereColumn('categories.id', 'company_categories.category_id')])->orderBy('bookings.id','DESC');//
        $dt = new Datatables(new LaravelAdapter);

        $dt->query($sqlBuilder);

        $dt->edit('booking_number', function ($data) {
            $html = '';
            $html .= $data['booking_number'];
            return $html;
        });    

        $dt->edit('created_at', function ($data) {
            return (new Carbon($data['created_at']))->format('d/m/y H:i A');
        });

        $dt->edit('category_name', function ($data) {
            $html = '';
            $html .= '<b>'.$data['category_name'].'</b>';
            $html .= '<br><small> Total Companies ('.$data['total_companies'].') </small>';
            return $html;
       });

        $dt->edit('qouted_amount', function ($data) {
            $html = '';
            $html .= $data['company_name'] ?? 'Not Approved Yet';
            $html .= '<br />';
            $html .= '('.(number_format($data['qouted_amount'],2) ?? number_format(0)).')';
            return $html;
        });

        $dt->edit('is_paid', function ($data) {
            $status = '';
            $status_color = '';
            if($data['is_paid']!='yes'){
                $status = 'UNPAID';
                $status_color = 'danger';
            }
            else {
                $status = 'PAID';
                $status_color = 'info';
            }

            $statuses = ['unpaid','paid'];

            $html = '';

            $html = '<span class="badge badge-'.$status_color.'">'.$status.'</span>';
 
            return $html;
        });

        $dt->edit('booking_status', function ($data) {
            $status = '';
            $status_color = '';
            if($data['booking_status'] == 'customer_requested'){
                $status = 'Customer Requested';
                $status_color = 'secondary';
            }
            else if($data['booking_status'] == 'company_qouted'){
                $status = 'Company Quoted';
                $status_color = 'warning';
            }
            else if($data['booking_status'] == 'customer_accepted'){
                $status = 'Customer Quote Accepted';
                $status_color = 'success';
            }
            else if($data['booking_status'] == 'journey_started'){
                $status = 'Journey Started';
                $status_color = 'info';
            }
            else if($data['booking_status'] == 'item_collected'){
                $status = 'Item Collected';
                $status_color = 'info';
            }
            else if($data['booking_status'] == 'on_the_way'){
                $status = 'On The Way';
                $status_color = 'info';
            }
            else if($data['booking_status'] == 'delivered'){
                $status = 'Delivered';
                $status_color = 'primary';
            }
            $statuses = ['customer_requested','company_qouted','customer_accepted','item_collected','on_the_way','delivered'];

            $html = '';
            if (get_user_permission('bookings', 'u')) {
               
                $html = '<span class="badge badge-'.$status_color.'">'.ucwords($status).'</span>';
            }else{
                $html = '<span class="badge badge-'.$status_color.'">'.ucwords($status).'</span>';
            } 
            return $html;
        });


        $dt->add('action', function ($data) {
            $html = '<div class="dropdown custom-dropdown">
                <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink7"
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                    <i class="flaticon-dot-three"></i>
                </a>

                <div class="dropdown-menu" aria-labelledby="dropdownMenuLink7">';
            if (get_user_permission('bookings', 'v')) {
                $html .= '<a class="dropdown-item"
                        href="' . route('vendor.bookings.view', ['id' => encrypt($data['id'])]) . '"><i
                            class="bx bx-show"></i> View</a>';
            }  

            $html .= '</div>
            </div>';
            return $html;
        });

        return $dt->generate();

    }

    public function create(){

        $page_heading = "Create Booking";
        $mode = "create";
        $customers = User::where('status','active')->where('role_id',3)->get();
        $trucks = TruckType::where('status','active')->get();
        $shipping_methods = ShippingMethod::where('status','active')->get();
        return view('vendor.bookings.create',compact('customers','page_heading','mode','trucks','shipping_methods'));

    }

    public function store(Request $request){
        
        $status     = "0";
        $message    = "";
        $o_data     = [];
        $errors     = [];
        $o_data['redirect'] = route('bookings.list');
        $rules = [
            'customer' => 'required',
            'truck_type' => 'required',
            'drivers' => 'required',
            'shipping_method' => 'required',
            'quantity' => 'required',
            'dial_code' => 'required',
            'collection_address' => 'required',
            'deliver_address' => 'required',
            'receiver_name' => 'required',
            'receiver_email' => 'required',
            'receiver_phone' => 'required',
        ];

        $validator = Validator::make($request->all(),$rules);

        if ($validator->fails()) {
            $status = "0";
            $message = "Validation error occured";
            $errors = $validator->messages();
            
        }
        else{

            $deligate = Deligate::where('slug','truck')->first();

            $booking = Booking::create([
                'collection_address' => $request->collection_address,
                'deliver_address' => $request->deliver_address,
                'sender_id' => $request->customer,
                'receiver_name' => $request->receiver_name,
                'receiver_email'=> $request->receiver_email,
                'receiver_phone' => ($request->dial_code." ".$request->receiver_phone),
                'deligate_id' => $deligate->id,
                'deligate_details' => 'truck',
                'truck_type_id' => $request->truck_type,
                'shipping_method_id' => $request->shipping_method,
                'invoice_number' => $request->invoice_number,
                'quantity' => $request->quantity,
                'admin_response' => 'ask_for_qoute',
                'status' => 'pending',
            ]);

            if(!empty($booking)){
                $booking_number = sprintf("%06d", $booking->id);
                $booking->booking_number = "#TX-".$booking_number;
                $booking->save();

                if($booking->status == 'pending'){
                    $status_booking = 'request_created';
                }
                else{
                    $status_booking = $booking->status;
                }

                BookingStatusTracking::updateOrCreate(['booking_id' => $booking->id,'status_tracking' => $status_booking],['status_tracking' => $status_booking]);
            }

            if(!empty($booking) && count($request->drivers) > 0){
                
                foreach($request->drivers as $driver){
                    
                    $booking_qoute = new BookingQoute();
                    $booking_qoute->booking_id = $booking->id;
                    $booking_qoute->driver_id = $driver;
                    $booking_qoute->price = 0.00;
                    $booking_qoute->hours = 0;
                    $booking_qoute->status = 'pending';
                    $booking_qoute->save(); 
                    $data['driver'] = User::find($booking_qoute->driver_id);
                    $data['booking'] = $booking;
                    if(env('MAILS_ENABLE')){
                        Mail::to($data['driver']->email)->send(new DriverRequestMail($data));
                    }
                }
    
            }

            if(!empty($booking) && !empty($booking_qoute)){
                $data['user'] = User::find($booking->sender_id);
                $data['booking'] = $booking;
               if(env('MAILS_ENABLE')){
                    Mail::to($data['user']->email)->send(new CustomerRequestMail($data));
                } 
            }

            if(!empty($booking) && !empty($booking_qoute)){
               
                $status = "1";
                $message = "Booking has been created successfully";
               
            }
            else
            {
                $status = "0";
                $message = "Booking could not be created";
            }   

        }

         echo json_encode(['status' => $status, 'errors' => $errors, 'message' => $message, 'oData' => $o_data]);
    }


    public function edit($id){
        $id = decrypt($id);
        $booking = Booking::find($id);
        if(empty($booking)){
            abort(404);
        }
        $deligate = Deligate::where('id',$booking->deligate_id)->first();
        $page_heading = "Edit Booking";
        $mode = "edit";
        $shipping_methods = ShippingMethod::where('status','active')->get();
        $drivers = User::where('status','active')->where('role_id',2)->get();
        $customers = User::where('status','active')->where('role_id',3)->get();
        $trucks = TruckType::where('status','active')->get();
        $selected_drivers = $booking->booking_qoutes->pluck('driver_id')->toArray();

        return view('vendor.bookings.edit',compact('customers','page_heading','mode','trucks','booking','drivers','selected_drivers','deligate','shipping_methods'));

    }


    public function view(Request $request,$id){
        
        $id = decrypt($id);
        $booking = Booking::find($id);
       
        $view = '';
        $compact = [];
        $compact['page_heading'] = "List";
        //$compact['page_heading'] = "Request Details For ".$booking->category->name;
        $compact['image_heading'] = '<img src = "'.$booking->category->icon.'" width = "100" class = "category-img">';
        $compact['mode'] = "view";
        

        if(url()->previous() != url()->current()){
            $compact['route_back'] = url()->previous();
        }else{
            $compact['route_back'] = route('vendor.bookings.list.new');
        }
        
        if(empty($booking)){
            abort(404);
        }else{

            if($booking->category_id == Category::DomesticHomeRelocation){
                $view = 'vendor.bookings.domestic_home_relocation';
                $compact['booking'] = $booking;
            }
            else if($booking->category_id == Category::InternationalHomeRelocation){
                $view = 'vendor.bookings.international_home_relocation';
                $compact['booking'] = $booking;
            }
            else if($booking->category_id == Category::OfficeRelocation){
                $view = 'vendor.bookings.office_relocation';
                $compact['booking'] = $booking;
            }
            else if($booking->category_id == Category::StorageServices){
                $view = 'vendor.bookings.storage_services';
                $compact['booking'] = $booking;
            }
            else if($booking->category_id == Category::VehicleRelocation){
                $view = 'vendor.bookings.vehicle_shipping';
                $compact['booking'] = $booking;
            }
    
            else if($booking->category_id == Category::VehicleRecovery){
                $view = 'vendor.bookings.vehicle_recovery';
                $compact['booking'] = $booking;
            }
            
            else if($booking->category_id == Category::ItemDelivery){
                $view = 'vendor.bookings.item_delivery';
                $compact['booking'] = $booking;
            }
            else{
                abort(404);
            }



        }
       
        if($request->acknowledge==1 && $booking->is_paid!='yes' ){
        $user =  User::find($booking->sender_id);
         
        $company=User::find($booking->company_id);
        $share=isset($booking->company->admin_share)?$booking->company->admin_share:5;
        $booking->comission_amount=intval(get_commission_amount($booking->qouted_amount,$share));
        $booking->total_amount=intval($booking->comission_amount+$booking->qouted_amount);
        $booking->is_paid='yes';
        $booking->save();
      
        if(!empty($company->stripe_customer_id)){
        $balance= $booking->comission_amount;
        \Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));
        $charge = \Stripe\Charge::create([
            'amount' => ceil($balance) * 100, // Amount in cents
            'currency' => 'AED',
            'customer' => $company->stripe_customer_id,
            'metadata' => [
                    'booking_id' => $booking->booking_number, // Replace with the actual booking ID variable
                ],
        ]);
        }
        $link = url('portal');
        $mailbody =  view("mail.company_quote_confirmed",compact('booking','company','user','link'));
        $res = send_email($company->email,'Quote awarded successfully!!',$mailbody);
        $company = Auth::user();
       
        
        }
        $auth_id =isset(Auth::user()->id);
        
         if(empty($auth_id) && $request->acknowledge==1){
         $page_title='Vendor Login';
        return view('vendor.login',compact('page_title'));
        }
       
       
       // dd($view);
        return view($view,$compact);

    }


     public function update(Request $request,$id){
        
        $status     = "0";
        $message    = "";
        $o_data     = [];
        $errors     = [];
        $o_data['redirect'] = route('bookings.list');
        $rules = [
            'customer' => 'required',
//            'truck_type' => 'required',
//            'drivers' => 'required',
            'shipping_method' => 'required',
            'quantity' => 'required',
            'dial_code' => 'required',
            'collection_address' => 'required',
            'deliver_address' => 'required',
            'receiver_name' => 'required',
            'receiver_email' => 'required',
            'receiver_phone' => 'required',
        ];

        $validator = Validator::make($request->all(),$rules);

        if ($validator->fails()) {
            $status = "0";
            $message = "Validation error occured";
            $errors = $validator->messages();
            
        }
        else{
            $booking_number = sprintf("%06d", $id);
            $booking = Booking::where('id',$id)->update([
                'collection_address' => $request->collection_address,
                'deliver_address' => $request->deliver_address,
                'sender_id' => $request->customer,
                'receiver_name' => $request->receiver_name,
                'receiver_email'=> $request->receiver_email,
                'receiver_phone' => ($request->dial_code." ".$request->receiver_phone),
                'shipping_method_id' => $request->shipping_method,
                'invoice_number' => $request->invoice_number,
                'truck_type_id' => $request->truck_type,
                'quantity' => $request->quantity,
                'delivery_note' => $request->delivery_note,
                'booking_number' => "#TX-".$booking_number
            ]);

            
            if(!empty($booking) && ($request->drivers != null && count($request->drivers) > 0)){
                
                Booking::where('id',$id)->update([
                    'admin_response' => 'ask_for_qoute',
                ]);
                foreach($request->drivers as $driver){
                    
                    $booking_qoute = new BookingQoute();
                    $booking_qoute->booking_id = $id;
                    $booking_qoute->driver_id = $driver;
                    $booking_qoute->price = 0.00;
                    $booking_qoute->hours = 0;
                    $booking_qoute->status = 'pending';
                    $booking_qoute->save(); 
                    $data['driver'] = User::find($booking_qoute->driver_id);
                    $data['booking'] = $booking;
                    if(env('MAILS_ENABLE')){
                        Mail::to($data['driver']->email)->send(new DriverRequestMail($data));
                    }
                }
    
             }
            /////////


            if(!empty($booking)){
                $booking = Booking::find($id);
                $data['user'] = User::find($booking->sender_id);
                $data['booking'] = $booking;
               if(env('MAILS_ENABLE')){
                    Mail::to($data['user']->email)->send(new CustomerRequestUpdateMail($data));
                } 
            }

            if(!empty($booking)){
               
                $status = "1";
                $message = "Booking has been updated successfully";
               
            }
            else
            {
                $status = "0";
                $message = "Booking could not be updated";
            }   

        }

         echo json_encode(['status' => $status, 'errors' => $errors, 'message' => $message, 'oData' => $o_data]);
    }


    public function get_drivers(Request $request){

        $truck_id = $request->truck_id;
        $drivers = User::whereIn('id',function($query) use ($truck_id){
            $query->select('user_id')
                    ->from('driver_details')
                    ->where('truck_type_id',$truck_id);
        })->where('role_id',2)->get();

        $options = view('vendor.bookings.drivers',compact('drivers'))->render();
        return response()->json(['options' => $options],200);        
    }

    public function getbookingList(Request $request){
    
       $sqlBuilder = Booking::select([
            'bookings.id',
            'bookings.booking_number as booking_number',
            'customers.name as customer_name',
            'companies.name as company_name',
            'categories.id as category_id',
            'categories.name as category_name',
            'bookings.status as booking_status',
            'bookings.qouted_amount as qouted_amount',
            'bookings.comission_amount as comission_amount',
            'bookings.is_paid as is_paid',
            'bookings.created_at as created_at'
        ])
         ->where('admin_response', 'approved')
        ->where('bookings.status', '!=', 'delivered')
        ->where('bookings.is_paid', '!=', 'yes')
        ->join('users as customers', 'customers.id', '=', 'bookings.sender_id')
            ->join('categories', 'categories.id', '=', 'bookings.category_id')
        ->leftJoin('users as companies', 'companies.id', '=', 'bookings.company_id');
        
        $user = Auth::user();
        if ($user && $user->company) {
                $sqlBuilder->where('bookings.company_id', $user->id);
        }
    
        return DataTables::of($sqlBuilder)
        ->editColumn('booking_number', function ($data) {
            $html = '';
            $html .= $data['booking_number'];
            return $html;
        })
          ->filterColumn('category_name',  function ($query, $keyword) {
                // Apply search to the cust_name column in the database
                $query->orWhere('categories.name', 'ilike', "%{$keyword}%");
            })
            ->filterColumn('customer_name', function ($query, $keyword) {
                // Apply search to the cust_name column in the database
                $query->orWhere('customers.name', 'ilike', "%{$keyword}%");
            })
            ->filterColumn('booking_status', function ($query, $keyword) {
                // Apply search to the cust_name column in the database
                $query->orWhere('bookings.status', 'ilike', "%{$keyword}%");
            })
        ->editColumn('created_at', function ($data) {
            return (new Carbon($data['created_at']))->format('d/m/y H:i A');
        })

        ->editColumn('qouted_amount', function ($data) {
            $html = '';
            $html .= $data['company_name'] ?? 'Not Approved Yet';
            $html .= '<br />';
            $html .= '('.(number_format($data['qouted_amount'],2) ?? number_format(0)).')';
            return $html;
        })

        ->editColumn('is_paid', function ($data) {
            $status = '';
            $status_color = '';
            if($data['is_paid']!='yes'){
                $status = 'UNPAID';
                $status_color = 'danger';
            }
            else {
                $status = 'PAID';
                $status_color = 'info';
            }

            $statuses = ['unpaid','paid'];

            $html = '';

            $html = '<span class="badge badge-'.$status_color.'">'.$status.'</span>';
 
            return $html;
        })

        ->editColumn('booking_status', function ($data) {
            $status = '';
            $status_color = '';
            if($data['booking_status'] == 'customer_requested'){
                $status = 'Customer Requested';
                $status_color = 'secondary';
            }
            else if($data['booking_status'] == 'company_qouted'){
                $status = 'Company Quoted';
                $status_color = 'warning';
            }
            else if($data['booking_status'] == 'customer_accepted'){
                $status = 'Customer Quote Accepted';
                $status_color = 'success';
            }
            else if($data['booking_status'] == 'journey_started'){
                $status = 'Journey Started';
                $status_color = 'info';
            }
            else if($data['booking_status'] == 'item_collected'){
                $status = 'Item Collected';
                $status_color = 'info';
            }
            else if($data['booking_status'] == 'on_the_way'){
                $status = 'On The Way';
                $status_color = 'info';
            }
            else if($data['booking_status'] == 'delivered'){
                $status = 'Delivered';
                $status_color = 'primary';
            }
            $statuses = ['customer_requested','company_qouted','customer_accepted','item_collected','on_the_way','delivered'];

            $html = '';
            if (get_user_permission('bookings', 'u')) {
               
                $html = '<span class="badge badge-'.$status_color.'">'.ucwords($status).'</span>';

                // $html .= '<div class="dropdown" >';
                // $html .=            '<button class="btn btn-'.$status_color.' dropdown-toggle" type="button" data-toggle="dropdown">
                //                 '. $status.'
                //             <span class="caret"></span></button>';

                // $html .=   '<ul class="dropdown-menu">';
                // foreach($statuses as $st){
                //     if(strtoupper(str_replace('_',' ',$st)) == $status){
                //         continue;
                //     }

                //     $route = route('booking_status',['id' => $data['id'],'status' => $st]);
                //     $html .= '<li><a class="dropdown-item" href="'.$route.'">'.strtoupper(str_replace('_',' ',$st)) .'</a></li>';
                // }
                
                // $html .=    '</ul>';
                // $html .=    '</div>';
            }else{
                $html = '<span class="badge badge-'.$status_color.'">'.ucwords($status).'</span>';
            } 
            return $html;
        })
         ->addColumn('action', function ($data) {
            $user = Auth::user();
            $booking_qoute = BookingQoute::where('booking_id',$data['id'])->where('company_id', $user->id)->first();
            $html = '<div class="dropdown custom-dropdown">
                <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink7"
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                    <i class="flaticon-dot-three"></i>
                </a>

                <div class="dropdown-menu" aria-labelledby="dropdownMenuLink7">';
                $html .= '<a class="dropdown-item"
                        href="' . route('vendor.bookings.view', ['id' => encrypt($data['id'])]) . '"><i
                            class="bx bx-show"></i> View</a>';
                if(empty($booking_qoute)){ 
                    if($data['booking_status'] != 'customer_accepted'){         
                    $html .= '<a class="dropdown-item"
                                href="' . route('vendor.booking.sendquote', ['id' => encrypt($data['id']), 'type'=>'Companies']) . '"><i
                            class="bx bxs-dollar"></i> Send Quote</a>';
                        }
                   
                    }
                    else{
                          $html .= '<a class="dropdown-item"
                                href="#"><i
                            class="bx bxs-dollar"></i>Quote Amount ('.$booking_qoute->price.')</a>';
                    }
                $html .= '<a class="dropdown-item"
                            href="' . route('vendor.booking.qoutes', ['id' => encrypt($data['id']), 'type'=>'Companies']) . '"><i
                        class="bx bxs-truck"></i> Company Quotes</a>';
            $html .= '</div>
            </div>';
            return $html;
        })

        

         ->rawColumns(['booking_status','is_paid', 'action','qouted_amount','category_name'])
        ->make(true);

    }

    public function change_status($id,$status){
        
        Booking::where('id',$id)->update(['status' => $status]);

        $booking = Booking::find($id);
        
        if($booking->status == 'pending'){  
            $status_booking = 'request_created';
        }
        else{
            $status_booking = $booking->status;
        }

        BookingStatusTracking::updateOrCreate(['booking_id' => $booking->id,'status_tracking' => $status_booking],['status_tracking' => $status_booking]);

        return redirect()->back();
    }

    public function payment_status($id,$status){
        
        Booking::where('id',$id)->update(['is_paid' => ($status == 'paid')?'yes':'no']);
    if($status == 'paid'){
        
        $data = Booking::where('id',$id)->first();
        $sender_id = $data->sender_id;
        $qouted_amount = $data->qouted_amount;
        $comission_amount = $data->comission_amount;

        $result_com = ($comission_amount / 100) * $qouted_amount;
        

        $total_amt = $qouted_amount + $result_com;

        $wallet = Wallet::where('user_id',$sender_id)->first();

        $wall_amt = $wallet->amount;

        $upd_amount = $wall_amt - $total_amt;


        $value = [
            'amount'  => $upd_amount ,
        ];
        DB::table('user_wallets')->where('user_id',$sender_id)->update($value);
       


        $auth_id = Auth::user()->id;


        $wallet_new = new user_wallet_transactions();
        $wallet_new->user_wallet_id = $sender_id;
        $wallet_new->amount = $total_amt;
        $wallet_new->type = 'debit';
        $wallet_new->created_by = $auth_id;
        $wallet_new->save();



  

        return redirect()->back();
    }
        else{
            return redirect()->back();
        }
    }

    public function booking_qoutes($id,$type){
        $id = decrypt($id);

        $booking = Booking::find($id);

        $page_heading = $type;
        $mode = "Request Quotes against ".$booking->booking_number;;
        $exist_drivers = $booking->booking_qoutes->pluck('driver_id')->toArray();
        $drivers = User::join('driver_details' ,'driver_details.user_id','=','users.id')->where('truck_type_id',$booking->truck_type_id)->whereNotIn('users.id',$exist_drivers)->where('users.id',Auth::user()->id)->where('users.status','active')->get();

        return view('vendor.bookings.qoutes', compact('mode', 'page_heading','id','drivers'));
    }

    public function getBookingQouteList($id){
        
        $sqlBuilder = BookingQoute::join('users as companies','companies.id','=','booking_qoutes.company_id')->select([
            'booking_qoutes.id as id',
            'booking_qoutes.booking_id as booking_id',
            'companies.name as company_name',
            'booking_qoutes.price as qouted_amount',
            'booking_qoutes.hours as hours',
            'booking_qoutes.status as qoute_status',
            'booking_qoutes.comission_amount as comission_amount',
            'booking_qoutes.created_at as created_at',
            'booking_qoutes.is_admin_approved as is_admin_approved',
        ])->where('booking_qoutes.booking_id',$id)
        ->where('companies.id',Auth::user()->id)
        ->orderBy('booking_qoutes.id','DESC');

        return DataTables::of($sqlBuilder)
       
        ->filterColumn('qoute_status',  function ($query, $keyword) {
            // Apply search to the cust_name column in the database
            $query->orWhere('booking_qoutes.status', 'ilike', "%{$keyword}%");
        })
        ->filterColumn('company_name',  function ($query, $keyword) {
            // Apply search to the cust_name column in the database
            $query->orWhere('companies.name', 'ilike', "%{$keyword}%");
        })

        ->filterColumn('qouted_amount',  function ($query, $keyword) {
            // Apply search to the cust_name column in the database
            $query->orWhere('booking_qoutes.price', 'ilike', "%{$keyword}%");
        })
        ->editColumn('comission_amount', function ($data) {
            return $data['comission_amount'] ?? 0.00;
        })
        ->editColumn('qouted_amount', function ($data) {
            return number_format($data['qouted_amount'] ?? 0.00, 2, '.', '');
        })
        ->editColumn('qoute_status', function ($data) {
            $status = '';
            if($data['qoute_status'] == 'pending'){
                $status = '<span class="badge badge-secondary">PENDING</span>';
            }
            else if($data['qoute_status'] == 'qouted'){

                $status = '<span class="badge badge-success">QOUTED</span>';
            }
            else if($data['qoute_status'] == 'accepted'){
                $status = '<span class="badge badge-info">ACCEPTED</span>';
            }
            else if($data['qoute_status'] == 'rejected'){
                $status = '<span class="badge badge-primary">REJECTED</span>';
            }
            return $status;
        })->addColumn('check_all', function ($data) {
            if($data['qoute_status'] == 'qouted'){

                if($data['is_admin_approved'] == 'yes'){
                    $html = '<input type = "checkbox" name = "ids[]" value = "'.$data['id'].'" class = "checked" checked = "checked" onclick="this.checked=!this.checked;">';
                }else{
                    $html = '<input type = "checkbox" name = "ids[]" value = "'.$data['id'].'" class = "check_all">';
                }

            }else{
                $html = '<input type = "checkbox" name = "ids[]" value = "" disabled = "disabled">';
            }
            
            return $html;
        }) ->rawColumns(['qoute_status','is_paid', 'action','qouted_amount','category_name'])
        ->make(true);
    }


    public function approve_qoutes(Request $request){
                
        $status     = "0";
        $message    = "";
        $o_data     = [];
        $errors     = [];
        $o_data['redirect'] = route('bookings.list');
        $rules = [
            'ids' => 'required',
            'booking_id' => 'required'
        ];

        $validator = Validator::make($request->all(),$rules);

        if ($validator->fails()) {
            $status = "0";
            $message = "Validation error occured";
            $errors = $validator->messages();
        } 
        else{

            $bool = BookingQoute::whereIn('id',$request->ids)->update(['is_admin_approved' => 'yes']);
            
            if($bool){
                $booking_bool = Booking::where('id',$request->booking_id)->update(['status' => 'qouted','admin_response' => 'approved_by_admin']);

                if($booking_bool){
                    $booking = Booking::find($request->booking_id);
                    $data['user'] = User::find($booking->sender_id);
                    $data['booking'] = $booking;
                    if(env('MAILS_ENABLE')){
                        Mail::to($data['user']->email)->send(new DriverQoutedRequest($data));
                    }
                    $status     = "1";
                    $message    = "The Following Quotes have been approved and sent to customer";

                }
                else{
                    $status     = "0";
                    $message    = "Sorry The Following Quotes could not approved";     
                }

            }
            else{
                $status     = "0";
                $message    = "Sorry The Following Quotes could not approved";   
            }
        }

         echo json_encode(['status' => $status, 'errors' => $errors, 'message' => $message, 'oData' => $o_data]);
    }

    public function add_commission(Request $request){
                
        $html = '';
        $status     = "0";
        $message    = "";
        $o_data     = [];
        $errors     = [];
        $o_data['redirect'] = '';
        $rules = [
            'commission_amount' => 'required',
            'booking_id' => 'required'
        ];

        $validator = Validator::make($request->all(),$rules);

        if ($validator->fails()) {
            $status = "0";
            $message = "Validation error occured";
            $errors = $validator->messages();
        } 
        else{
            
            $booking = Booking::find($request->booking_id);
            $booking->comission_amount = $request->commission_amount;
            $booking->save();

            $total_amount = get_total_calculate($booking->qouted_amount,$booking->comission_amount);
            $booking->total_amount = $total_amount;
            $booking->save();

            if($booking){

                $status     = "1";
                $message    = "The commission amount has been added to the booking";

                $html .= (number_format($request->commission_amount,2) ?? number_format(0));
                $html .= '<i data-id = "'.$request->booking_id.'" class = "edit-commission fa fa-pencil float-right"></i>';
            }
            else{
                $status     = "0";
                $message    = "Sorry! The following commission amount could not added";   
            }

        }
        echo json_encode(['status' => $status, 'errors' => $errors, 'message' => $message, 'oData' => $o_data,'html' => $html]);
    }
    

    public function assign_drvivers(Request $request,$id){

        $status     = "0";
        $message    = "";
        $o_data     = [];
        $errors     = [];
        $o_data['redirect'] = '';
        $rules = [
            'drivers' => 'required'
        ];

        $validator = Validator::make($request->all(),$rules);

        if ($validator->fails()) {
            $status = "0";
            $message = "Validation error occured";
            $errors = $validator->messages();
            
        }
        else{
            
            $booking = Booking::find($id);
            $booking->admin_response = 'ask_for_qoute';
            $booking->save();

            if(!empty($booking) && count($request->drivers) > 0){
                
                foreach($request->drivers as $driver){
                    
                    $booking_qoute = new BookingQoute();
                    $booking_qoute->booking_id = $booking->id;
                    $booking_qoute->driver_id = $driver;
                    $booking_qoute->price = 0.00;
                    $booking_qoute->hours = 0;
                    $booking_qoute->status = 'pending';
                    $booking_qoute->save(); 
                    $data['driver'] = User::find($booking_qoute->driver_id);
                    $data['booking'] = $booking;
                    if(env('MAILS_ENABLE')){
                        Mail::to($data['driver']->email)->send(new DriverRequestMail($data));
                    }
                }
    
            }

            if(!empty($booking) && !empty($booking_qoute)){
               
                $status = "1";
                $message = "Drivers assigned successfully";
               
            }
            else
            {
                $status = "0";
                $message = "Drivers could not be assigned";
            }            

        }

        echo json_encode(['status' => $status, 'errors' => $errors, 'message' => $message, 'oData' => $o_data]);

    }    

    public function get_booking_charges(Request $request){

        $status     = "0";
        $message    = "";
        $o_data     = [];
        $errors     = [];
        $o_data['redirect'] = '';
    
        $booking = Booking::find($request->booking_id);
        
        if(empty($booking)){
            $status = "0";
            $o_data['html'] = "Booking Not Found";
        }else{
            $status = "1";
            $o_data['booking_number'] = $booking->booking_number;
            $o_data['html'] = view('vendor.bookings.charges',compact('booking'))->render();     
        }        
        
        echo json_encode(['status' => $status, 'errors' => $errors, 'message' => $message, 'oData' => $o_data]);
    }


    public function add_booking_charges(Request $request){

        $status     = "0";
        $message    = "";
        $o_data     = [];
        $errors     = [];
        $o_data['redirect'] = '';
        $rules = [
            'booking_id'    => 'required',
            'qouted_amount' => 'required|numeric',
            'commission' => 'required|numeric',
            'shipping_charges' => 'required|numeric',
            'cost_of_truck' => 'required|numeric',
            'border_charges' => 'required|numeric',
            'custom_charges' => 'required|numeric',
            'waiting_charges' => 'required|numeric'
        ];

        
        $validator = Validator::make($request->all(),$rules);

        if ($validator->fails()) {
            $status = "0";
            $message = "Validation error occured";
            $errors = $validator->messages(); 
        }
        else{

            $booking = Booking::find($request->booking_id);
        
            if(empty($booking)){
                $status = "0";
                $o_data['html'] = "Booking Not Found";
            }else{
                $status = "1";
                $booking->comission_amount = $request->commission;
                $booking->shipping_charges = $request->shipping_charges;
                $booking->cost_of_truck = $request->cost_of_truck;
                $booking->border_charges = $request->border_charges;
                $booking->custom_charges = $request->custom_charges;
                $booking->waiting_charges = $request->waiting_charges;
                $booking->save();

                for($i = 0;isset($request->charges_name[$i]) && isset($request->amount[$i]);$i++){
                    
                  $new_charge = new BookingAdditionalCharge();
                  $new_charge->booking_id = $booking->id;
                  $new_charge->charges_name = $request->charges_name[$i];
                  $new_charge->charges_amount = $request->amount[$i];
                  $new_charge->save();

                }

                if($request->old_charges_name != null && count($request->old_charges_name) > 0){
                    foreach($request->old_charges_name as $key => $value){
                        if(isset($request->old_charges_name[$key]) && isset($request->old_amount[$key])){
                            
                            $old_charge = BookingAdditionalCharge::find($key);
                            $old_charge->booking_id = $booking->id;
                            $old_charge->charges_name = $request->old_charges_name[$key];
                            $old_charge->charges_amount = $request->old_amount[$key];
                            $old_charge->save();     

                        }
                    }
                }
                $booking_additional_charges = BookingAdditionalCharge::where('booking_id',$booking->id)->sum('charges_amount');
                $total_amount = get_total_calculate($booking->qouted_amount,$booking->comission_amount);    
                $grand_total = ($total_amount + $booking->shipping_charges + $booking->cost_of_truck + $booking->border_charges + $booking->custom_charges + $booking->waiting_charges + $booking_additional_charges);
                $booking->total_amount = $grand_total;
                $booking->save();

                $o_data['html'] = view('vendor.bookings.charges',compact('booking'))->render();
            }

        }
        
        echo json_encode(['status' => $status, 'errors' => $errors, 'message' => $message, 'oData' => $o_data]);

    }

    public function remove_booking_charges(Request $request){

        $status     = "0";
        $message    = "";
        $o_data     = [];
        $errors     = [];
        $o_data['redirect'] = '';
        $rules = [
            'id'    => 'required',
        ];

        
        $validator = Validator::make($request->all(),$rules);

        if ($validator->fails()) {
            $status = "0";
            $message = "Validation error occured";
            $errors = $validator->messages(); 
        }
        else{

            $charges = BookingAdditionalCharge::find($request->id);
        
            if(empty($charges)){
                $status = "0";
                $o_data['html'] = "Booking Charges Not Found";
            }else{
                $status = "1";
                $charges->delete();    

                $booking = Booking::find($charges->booking_id);

                $booking_additional_charges = BookingAdditionalCharge::where('booking_id',$booking->id)->sum('charges_amount');
                $total_amount = get_total_calculate($booking->qouted_amount,$booking->comission_amount);    
                $grand_total = ($total_amount + $booking->shipping_charges + $booking->cost_of_truck + $booking->border_charges + $booking->custom_charges + $booking->waiting_charges + $booking_additional_charges);
                $booking->total_amount = $grand_total;
                $booking->save();

                $o_data['html'] = view('vendor.bookings.charges',compact('booking'))->render();     
            }

        }
        
        echo json_encode(['status' => $status, 'errors' => $errors, 'message' => $message, 'oData' => $o_data]);

    }

    public function index_new(REQUEST $request)
    {
        $page_heading = "New Requests";
        $mode = "List";
        return view('vendor.bookings.new', compact('mode', 'page_heading'));
    }

    public function index_delivered(REQUEST $request)
    {
        $page_heading = "Delivered Requests";
        $mode = "List";
        return view('vendor.bookings.delivered', compact('mode', 'page_heading'));
    }

    

    public function index_rejected(REQUEST $request)
    {
        $page_heading = "Rejcted Requests";
        $mode = "List";
        return view('vendor.bookings.rejected', compact('mode', 'page_heading'));
    }
    
    
    public function getnewbookingList($status){
        $user = Auth::user();
        $sqlBuilder = Booking::join('users as customers','customers.id','=','bookings.sender_id')->join('categories','categories.id','=','bookings.category_id')->
        select([
            DB::raw('bookings.id::text as id'),
            DB::raw('bookings.booking_number::text as booking_number'),
            DB::raw('categories.id::text as category_id'),
            DB::raw('categories.name::text as category_name'),
            DB::raw('customers.name::text as customer_name'),
            DB::raw('bookings.created_at::text as created_at'),
            DB::raw('bookings.status::text as booking_status'),
            DB::raw('bookings.admin_response::text as admin_response'),
        ])->addSelect(['total_companies' => CompanyCategory::selectRaw('count(*) as total_categories')
            ->whereColumn('categories.id', 'company_categories.category_id')])
            ->where('admin_response','approved')
            ->where('bookings.created_at', '>', $user->created_at)
        ->where('bookings.status', '!=', 'customer_accepted')
            ->orderBy('bookings.id','DESC');
        
        
        if ($user && $user->company) {
                $companyCategories = $user->company->categories->pluck('id')->toArray();
                $sqlBuilder->whereIn('bookings.category_id', $companyCategories);
        }

       return DataTables::of($sqlBuilder)
       ->editColumn('created_at', function ($data) {
            return (new Carbon($data['created_at']))->format('d/m/y H:i A');
        })
         ->filterColumn('category_name',  function ($query, $keyword) {
                // Apply search to the cust_name column in the database
                $query->orWhere('categories.name', 'ilike', "%{$keyword}%");
            })
            ->filterColumn('customer_name', function ($query, $keyword) {
                // Apply search to the cust_name column in the database
                $query->orWhere('customers.name', 'ilike', "%{$keyword}%");
            })
            ->filterColumn('booking_status', function ($query, $keyword) {
                // Apply search to the cust_name column in the database
                $query->orWhere('bookings.status', 'ilike', "%{$keyword}%");
            })

        ->editColumn('category_name', function ($data) {
             $html = '';
             $html .= '<b>'.$data['category_name'].'</b>';
             $html .= '<br><small> Total Companies ('.$data['total_companies'].') </small>';
             return $html;
        })


        ->addColumn('action', function ($data) {
            $user = Auth::user();
            $booking_qoute = BookingQoute::where('booking_id',$data['id'])->where('company_id', $user->id)->first();
               
            $html = '<div class="dropdown custom-dropdown">
                <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink7"
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                    <i class="flaticon-dot-three"></i>
                </a>

                <div class="dropdown-menu" aria-labelledby="dropdownMenuLink7">';
                $html .= '<a class="dropdown-item"
                        href="' . route('vendor.bookings.view', ['id' => encrypt($data['id'])]) . '"><i
                            class="bx bx-show"></i> View</a>';
                if(empty($booking_qoute)){ 
                if($data['booking_status'] != 'customer_accepted'){         
                $html .= '<a class="dropdown-item"
                            href="' . route('vendor.booking.sendquote', ['id' => encrypt($data['id']), 'type'=>'Companies']) . '"><i
                        class="bx bxs-dollar"></i> Send Quote</a>';
                    }
               
                }
                else{
                      $html .= '<a class="dropdown-item"
                            href="#" title="'.$booking_qoute['comments'].'"><i
                        class="bx bxs-dollar"></i>Quote Amount ('.$booking_qoute->price.')</a>';
                }
            $html .= '</div>
            </div>';
            return $html;
        }) 
        ->rawColumns(['booking_status','is_paid', 'action','qouted_amount','category_name'])
        ->make(true);

    }


    public function getdeliveredbookingList(){

        $sqlBuilder = Booking::join('users as customers','customers.id','=','bookings.sender_id')->join('categories','categories.id','=','bookings.category_id')
        ->leftJoin('users as companies','companies.id','=','bookings.company_id')
        ->select([
            DB::raw('bookings.id::text as id'),
            DB::raw('bookings.booking_number::text as booking_number'),
            DB::raw('customers.name::text as customer_name'),
            DB::raw('companies.name::text as company_name'),
            DB::raw('categories.id::text as category_id'),
            DB::raw('categories.name::text as category_name'),
            DB::raw('bookings.status::text as booking_status'),
            DB::raw('bookings.qouted_amount::text as qouted_amount'),
            DB::raw('bookings.comission_amount::text as comission_amount'),
            DB::raw('bookings.is_paid::text as is_paid'),
            DB::raw('bookings.created_at::text as created_at'),
        ])->where('admin_response','approved')->where('bookings.status','customer_accepted')->where('bookings.is_paid','yes');
        
        $user = Auth::user();
        if ($user && $user->company) {
                $sqlBuilder->where('bookings.company_id', $user->id);
        }
        $sqlBuilder->orderBy('bookings.id','DESC');
        
    return DataTables::of($sqlBuilder)
        ->editColumn('booking_number', function ($data) {
            $html = '';
            $html .= $data['booking_number'];
            return $html;
        })
        ->filterColumn('category_name',  function ($query, $keyword) {
                // Apply search to the cust_name column in the database
                $query->orWhere('categories.name', 'ilike', "%{$keyword}%");
            })
            ->filterColumn('customer_name', function ($query, $keyword) {
                // Apply search to the cust_name column in the database
                $query->orWhere('customers.name', 'ilike', "%{$keyword}%");
            })
            ->filterColumn('booking_status', function ($query, $keyword) {
                // Apply search to the cust_name column in the database
                $query->orWhere('bookings.status', 'ilike', "%{$keyword}%");
            })->editColumn('created_at', function ($data) {
            return (new Carbon($data['created_at']))->format('d/m/y H:i A');
        })->editColumn('qouted_amount', function ($data) {
            $html = '';
            $html .= $data['company_name'] ?? 'Not Approved Yet';
            $html .= '<br />';
            $html .= '('.(number_format($data['qouted_amount'],2) ?? number_format(0)).')';
            return $html;
        })->editColumn('is_paid', function ($data) {
            $status = '';
            $status_color = '';
            if($data['is_paid']!='yes'){
                $status = 'UNPAID';
                $status_color = 'danger';
            }
            else {
                $status = 'PAID';
                $status_color = 'info';
            }

            $statuses = ['unpaid','paid'];

            $html = '';

            $html = '<span class="badge badge-'.$status_color.'">'.$status.'</span>';
 
            return $html;
        })->editColumn('booking_status', function ($data) {
            $status = '';
            $status_color = '';
            if($data['booking_status'] == 'customer_requested'){
                $status = 'Customer Requested';
                $status_color = 'secondary';
            }
            else if($data['booking_status'] == 'company_qouted'){
                $status = 'Company Quoted';
                $status_color = 'warning';
            }
            else if($data['booking_status'] == 'customer_accepted'){
                $status = 'Customer Quote Accepted';
                $status_color = 'success';
            }
            else if($data['booking_status'] == 'journey_started'){
                $status = 'Journey Started';
                $status_color = 'info';
            }
            else if($data['booking_status'] == 'item_collected'){
                $status = 'Item Collected';
                $status_color = 'info';
            }
            else if($data['booking_status'] == 'on_the_way'){
                $status = 'On The Way';
                $status_color = 'info';
            }
            else if($data['booking_status'] == 'delivered'){
                $status = 'Delivered';
                $status_color = 'primary';
            }
            $statuses = ['customer_requested','company_qouted','customer_accepted','item_collected','on_the_way','delivered'];

            $html = '';
            if (get_user_permission('bookings', 'u')) {
               
                $html = '<span class="badge badge-'.$status_color.'">'.$status.'</span>';

                // $html .= '<div class="dropdown" >';
                // $html .=            '<button class="btn btn-'.$status_color.' dropdown-toggle" type="button" data-toggle="dropdown">
                //                 '. $status.'
                //             <span class="caret"></span></button>';

                // $html .=   '<ul class="dropdown-menu">';
                // foreach($statuses as $st){
                //     if(strtoupper(str_replace('_',' ',$st)) == $status){
                //         continue;
                //     }

                //     $route = route('booking_status',['id' => $data['id'],'status' => $st]);
                //     $html .= '<li><a class="dropdown-item" href="'.$route.'">'.strtoupper(str_replace('_',' ',$st)) .'</a></li>';
                // }
                
                // $html .=    '</ul>';
                // $html .=    '</div>';
            }else{
                $html = '<span class="badge badge-'.$status_color.'">'.$status.'</span>';
            } 
            return $html;
        })
        ->addColumn('action', function ($data) {
            $html = '<div class="dropdown custom-dropdown">
                <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink7"
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                    <i class="flaticon-dot-three"></i>
                </a>

                <div class="dropdown-menu" aria-labelledby="dropdownMenuLink7">';
                $html .= '<a class="dropdown-item"
                        href="' . route('vendor.bookings.view', ['id' => encrypt($data['id'])]) . '"><i
                            class="bx bx-show"></i> View</a>';
                $html .= '<a class="dropdown-item"
                            href="' . route('vendor.booking.qoutes', ['id' => encrypt($data['id']), 'type'=>'Companies']) . '"><i
                        class="bx bxs-truck"></i> Company Quotes</a>';
            $html .= '</div>
            </div>';
            return $html;
        })

        ->rawColumns(['booking_status','is_paid', 'action','qouted_amount','category_name'])
        ->make(true);

    }

    public function booking_approve($id){
        
        $id = decrypt($id);
        $booking = Booking::find($id);

        if(!empty($booking)){
            $booking->admin_response = 'approved';
            $booking->save();
            if($booking){
                
                $companies = CompanyCategory::where('category_id',$booking->category_id)->pluck('company_id');

                if(!empty($booking) && count($companies) > 0){
                    
                    $companies = Company::whereIn('id',$companies->toArray())->pluck('user_id');
                    

                    foreach($companies as $company_id){
                        
                        $booking_qoute = new BookingQoute();
                        $booking_qoute->booking_id = $booking->id;
                        $booking_qoute->company_id = $company_id;
                        $booking_qoute->price = 0.00;
                        $booking_qoute->hours = 0;
                        $booking_qoute->status = 'pending';
                        $booking_qoute->save(); 
                        $data['company'] = User::find($booking_qoute->company_id);
                        $data['booking'] = $booking;
                        if(env('MAILS_ENABLE')){
                            Mail::to($data['company']->email)->send(new DriverRequestMail($data));
                        }
                    }
        
                }

                session()->flash('success','Customer Request Approved Successfully');
            }
            else{
                session()->flash('error','Customer Request Could Not Approve');
            }
        }
        else{
            session()->flash('error','Customer Request Could Not Approve');
        }
        return redirect()->back();

    }

    public function booking_reject($id){
        
        $id = decrypt($id);

        $booking = Booking::find($id);

        if(!empty($booking)){
            $booking->admin_response = 'rejected';
            $booking->save();
            if($booking){
                session()->flash('success','Customer Request Rejected Successfully');
            }
            else{
                session()->flash('error','Customer Request Could Not Reject');
            }
        }
        else{
            session()->flash('error','Customer Request Could Not Reject');
        }

        return redirect()->back();
    }

    public function send_quote($id){
        $page_heading = "Quote Request";
        $mode = "Send";
        $id = decrypt($id);
        $booking = Booking::find($id);
        $id = encrypt($id);
        return view('vendor.bookings.quote',compact('page_heading','mode','booking','id'));

    }

    public function submit_quote(Request $request, $id){

        $id = decrypt($id);
        $booking = Booking::find($id);

            if($booking){

                $rules = [
                    'quote_amount' => 'required',
                ];
        
                $validator = Validator::make($request->all(),$rules);
        
                if ($validator->fails()) {
                    $status = "0";
                    $message = "Validation error occured";
                    $errors = $validator->messages();
                    
                }

                $user = User::find(Auth::user()->id);
                $booking_qoute = new BookingQoute();
                $booking_qoute->booking_id = $booking->id;
                $booking_qoute->company_id = $user->id;
                $booking_qoute->price = $request->get('quote_amount');
                $booking_qoute->comments = $request->get('comments');
                $booking_qoute->hours = 0;
                $booking_qoute->status = 'pending';
                $booking_qoute->save(); 
                $data['company'] = User::find($booking_qoute->company_id);
                $data['booking'] = $booking;
                if(env('MAILS_ENABLE')){
                    Mail::to($data['company']->email)->send(new DriverRequestMail($data));
                }

                $o_data['redirect'] = route('vendor.bookings.list.new');
                $status = "1";
                $message = "Quote Sent Successfully";
                $errors     = [];
                
                 $user_id=$booking->sender_id;

                $order_no='Offer Received';
                $title = $order_no;
                $status = '1';
                
                $description = "Offer has been received on your booking";
                $notification_id = time();
                $ntype = 'offer_received';
                $order_id=$booking->id;
                $user=User::find($user_id);
               
                if (!empty($user->firebase_user_key)) {

                    $notification_data["Notifications/" . $user->firebase_user_key . "/" . $notification_id] = [
                        "title" => $title,
                        "description" => $description,
                        "notificationType" => $ntype,
                        "createdAt" => gmdate("d-m-Y H:i:s", $notification_id),
                        "orderId" => (string)$order_id,
                        "status" => (string)$status,
                        "qoute_id"=>$booking_qoute->id,
                        "url" => "",
                        "imageURL" => '',
                        "read" => "0",
                        "seen" => "0",
                    ];
                    $this->database->getReference()->update($notification_data);
                }
    
                    
                    if (!empty($user->user_device_token)) {
               
                $res = send_single_notification(
                    $user->user_device_token,
                    [
                        "title" => $title,
                        "body" => $description,
                        "icon" => 'myicon',
                        "sound" => 'default',
                        "click_action" => "EcomNotification"
                    ],
                    [
                        "type" => $ntype,
                        "notificationID" => $notification_id,
                        "orderId" => (string)$order_id,
                        "qoute_id"=>$booking_qoute->id,
                        "status" => (string) $status,
                        "imageURL" => "",
                    ]
                );
                    }

                    $customer = $booking->customer;
                    $customerEmail = $booking->customer->email;
                    $quote = $booking_qoute;
                    $company = auth()->user()->company;
                    $mailbody = view("mail.quote_send",compact('company','quote','booking', 'customer'));
                    $res = send_email($customerEmail,'New Quote Received',$mailbody);

                return json_encode(['status' => $status, 'errors' => $errors, 'message' => $message, 'oData' => $o_data]);
            } else {
            session()->flash('error','Quotation Could Not Send');
        }

    }
    
}
