<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\JoinRequest;
use App\Models\ContactUsRequest;
use App\Models\Category;
use App\Models\Webbanner;
use App\Models\Page;
use Illuminate\Http\Request;
use App\Models\Settings;
use App\Models\Company;
use App\Models\User;
use Validator;
use Hash;
use LVR\CreditCard\CardNumber;
use LVR\CreditCard\CardExpirationMonth;
use LVR\CreditCard\CardExpirationYear;
use LVR\CreditCard\CardCvc;
use Carbon\Carbon;
use Stripe\PaymentIntent;
use Stripe\Stripe;

class HomeController extends Controller
{
    public function index()
    {
        $page_title = "WE GET THINGS MOVING - Moovzy";
        $banners = Webbanner::orderBy('created_at','desc')->get();
        $services = Category::orderBy('created_at','desc')->get();
        
        
        
        return view('front.home',compact('page_title','banners','services'));
    }

    public function contactus()
    {
        $page_title = "Contact Us";
        
        return view('front.contactus',compact('page_title'));
    }

    public function privacypolicy()
    {
     $page_title = "Privacy Policy";
     $page = Page::where('slug','privacy-policy')->get()->first();
      return view('front.privacypolicy',compact('page_title','page'));
    }
    public function termsandconditions()
    {
     $page_title = "Terms & Conditions";
     $page = Page::where('slug','terms-and-conditions')->get()->first();
      return view('front.termsandconditions',compact('page_title','page'));
    }

    public function storeJoinRequest(Request $request)
    {
        // Validate the request data
        $validated = $request->validate([
            'name' => 'required|min:3',
            'company_name' => 'required|min:3',
            'contact_number' => 'required|digits:10',
            'company_description' => 'required|min:10',
        ]);

        // Create the join request record
        $joinRequest = JoinRequest::create([
            'name' => $request->name,
            'company_name' => $request->company_name,
            'contact_number' => $request->contact_number,
            'company_description' => $request->company_description,
        ]);

        // Return success response
        return response()->json(['success' => true, 'message' => 'Your application has been submitted successfully.']);
    }

    public function storecontactus(Request $request)
    {
        // Validate incoming data
        $validated = $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email',
            'phone' => 'required|numeric',
            'subject' => 'nullable|max:255',
            'message' => 'required|min:10',
        ],[
            'name.required' => 'Please enter your name.',
            'name.min' => 'Your name must be at least 3 characters.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please provide a valid email address.',
            'phone.required' => 'Please enter your phone number.',
            'phone.numeric' => 'The phone number must be numeric.',
            'phone.min' => 'Phone number must be at least 10 digits.',
            'subject.max' => 'The subject may not be greater than 255 characters.',
            'message.required' => 'Please enter your message.',
            'message.min' => 'Your message must be at least 10 characters long.',
        ]);

        // Store the contact request in the database
        ContactUsRequest::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'subject' => $validated['subject'],
            'message' => $validated['message'],
        ]);

        return response()->json(['success' => true, 'message' => 'Your message has been sent!']);
    }

    public function creatAccount($id="")
    {
        $page_heading = 'Company';
         $page_title = "Create an Account";
        $mode = "Create";

        $first_name  = '';
        $last_name  = '';
        $account_type  = '';
        $company_name  = '';
        $company_email = '';
        $dial_code = '';
        $phone = '';
        $company_status = '';
        $address = '';
        $latitude = '';
        $longitude = '';
        $logo= '';
        $banner = '';
        $about_us = '';
        $company_license= '';
        $categories = [];
        $permissions= [];
        $is_approved = '';
        $datamain = Settings::find('1');
        
        $admin_share = $datamain->service_charge;
        $company_share = '';
       
        $site_modules = config('crud.site_modules');
        $operations   = config('crud.operations');
        $route_back = route('company.list');
        return view('front.company_create',compact('mode', 'page_heading','page_title','company_license','id','company_name','first_name','last_name','account_type','company_status','logo','banner','about_us','operations','site_modules','address','latitude','longitude','company_email','dial_code','company_email','phone','categories','is_approved','admin_share','company_share','route_back'));
    }
    
    public function submit(REQUEST $request){
        
        $status     = "0";
        $message    = "";
        $o_data     = [];
        $errors     = [];
        $o_data['redirect'] = route('company.list');
        $id = $request->id;

            if($request->account_type == '' || $request->account_type == null){
                // $message = "Company Already Addded";
                // $errors['company_name'] = 'Company Already Exists With Same Name';
                $message = 'Validation error';
                $errors['account_type'] = 'Account type is required';
            }else{
                if($id){

                    if($request->account_type == '0'){
            
                        $rules = [
                            'categories'   => 'required',
                            'account_type' => 'required',
                            'first_name' => 'required',
                            'last_name' => 'required',
                            'email' => 'required|unique:users,email,'.$id,
                            'dial_code' => 'required',
                            'phone' => 'required|unique:users,phone,'.$id,
                            'address' => 'required',
                            'latitude' => 'required',
                            'longitude' => 'required',
                            'about_us' => 'required',
                        ];
                    }else{
                        $rules = [
                            'categories'   => 'required',
                            'account_type' => 'required',
                            'company_name' => 'required',
                            'email' => 'required|unique:users,email,'.$id,
                            'dial_code' => 'required',
                            'phone' => 'required|unique:users,phone,'.$id,
                            'address' => 'required',
                            'latitude' => 'required',
                            'longitude' => 'required',
                            'about_us' => 'required',
                        ];
                    }

                    $validator = Validator::make($request->all(),$rules);
            
                    if ($validator->fails()) {
                        $status = "0";
                        $message = "Validation error occured";
                        $errors = $validator->messages();
                    }
                    else {

                        if($request->file("logo") != null || $request->file("company_license") != null || $request->file("banner") != null){

                            $user = User::find($id);
                            $user->name = $request->company_name ?? ($request->first_name." ".$request->last_name);
                            $user->email = $request->email;
                            if($request->password != null){
                                $user->password = Hash::make($request->password);
                            }
                            $user->dial_code = $request->dial_code;
                            $user->phone = $request->phone;
                            $user->phone_verified = 1;
                            $user->role_id = 4;
                            $user->status = $request->company_status;
                            $user->address = $request->address;
                            $user->latitude = $request->latitude;
                            $user->longitude = $request->longitude;
                            $user->save();

                            if(!empty($user)){
                            
                                $company   = Company::where('user_id',$id)->first();
                                $company->name    = $request->company_name;
                                $company->first_name    = $request->first_name;
                                $company->last_name    = $request->last_name;
                                $company->account_type  = $request->account_type;
                                $company->status  = $request->company_status;
                                $company->about_us  = $request->about_us;
                                $company->admin_share  =5;
                                $company->company_share  = ($request->company_share)?$request->company_share:0;
                                $response = image_upload($request,'comapny','logo');
                                
                                if($response['status']){
                                    $company->logo= $response['link'];
                                }

                                $response = image_upload($request,'comapny','banner');
                                
                                if($response['status']){
                                    $company->banner = $response['link'];
                                }
                                    
                                $response = image_upload($request,'comapny','company_license');
                                
                                if($response['status']){
                                    $company->company_license= $response['link'];
                                }
                                    
                                $company->save();

                                $selectedCategories = $request->categories;
                                $allCategories = $company->categories->pluck('id');
                                if(count($allCategories) > 0){
                                    $allCategories = $allCategories->toArray();
                                }else{
                                    $allCategories = [];
                                }
                                
                                // Filter out unselected categories
                                $unselectedCategories = array_diff($allCategories, $selectedCategories);
                               
                                // Update selected categories
                                $company->categories()->sync($selectedCategories);

                                // Remove unselected categories
                                $company->categories()->detach($unselectedCategories);
                            }
                        }
                        else{   

                            $user = User::find($id);
                            $user->name = $request->company_name ?? ($request->first_name." ".$request->last_name);
                            $user->email = $request->email;
                            if($request->password != null){
                                $user->password = Hash::make($request->password);
                            }
                            $user->dial_code = $request->dial_code;
                            $user->phone = $request->phone;
                            $user->phone_verified = 1;
                            $user->role_id = 4;
                            $user->status = $request->company_status;
                            $user->address = $request->address;
                            $user->latitude = $request->latitude;
                            $user->longitude = $request->longitude;
                            $user->save();

                            if(!empty($user)){
                                $company   = Company::where('user_id',$id)->first();
                                $company->name    = $request->company_name;
                                $company->first_name    = $request->first_name;
                                $company->last_name    = $request->last_name;
                                $company->account_type  = $request->account_type;
                                $company->about_us  = $request->about_us;
                                $company->admin_share  = 5;
                                $company->company_share  = ($request->company_share)?$request->company_share:0;
                                $company->status  = $request->company_status;
                                $company->save();     

                                $selectedCategories = $request->categories;
                                $allCategories = $company->categories->pluck('id');
                                if(count($allCategories) > 0){
                                    $allCategories = $allCategories->toArray();
                                }else{
                                    $allCategories = [];
                                }

                                // Filter out unselected categories
                                $unselectedCategories = array_diff($allCategories, $selectedCategories);
                               
                                // Update selected categories
                                $company->categories()->sync($selectedCategories);

                                // Remove unselected categories
                                $company->categories()->detach($unselectedCategories);
                            }


                        }

                        $status = "1";
                        $message = "Company Updated Successfully";
                    }
                }else{

                    if($request->account_type == '0'){
                       
                        $rules = [
                            'categories'   => 'required',
                            'account_type' => 'required',
                            'first_name' => 'required',
                            'last_name' => 'required',
                            'email'     => 'required|unique:users',
                            'password'  => 'required',
                            'dial_code' => 'required',
                            'phone'     => 'required|unique:users',
                            'address' => 'required',
                            'latitude' => 'required',
                            'longitude' => 'required',
                            'about_us' => 'required',
                            'card_number' => ['required', new CardNumber],
                            'expiration_month' => ['required', new CardExpirationMonth($request->get('expiration_year'))],
                            'expiration_year' => ['required', new CardExpirationYear($request->get('expiration_month'))],
                            'cvc' => ['required', new CardCvc($request->get('card_number'))],
                        ];

                    }else{

                        $rules = [
                            'categories'   => 'required',
                            'account_type' => 'required',
                            'company_name' => 'required',
                            'email'     => 'required|unique:users',
                            'password'  => 'required',
                            'dial_code' => 'required',
                            'phone'     => 'required|unique:users',
                            'logo' => 'required',
                            'banner' => 'required',
                            'company_license' => 'required',
                            'address' => 'required',
                            'latitude' => 'required',
                            'longitude' => 'required',
                            'about_us' => 'required',
                            'card_number' => ['required', new CardNumber],
                            'expiration_month' => ['required', new CardExpirationMonth($request->expiration_year)],
                            'expiration_year' => ['required', new CardExpirationYear($request->expiration_month)],
                            'cvc' => ['required', new CardCvc($request->card_number)],
                        ];
                    }

                    $validator = Validator::make($request->all(),$rules);
            
                    if ($validator->fails()) {
                        $status = "0";
                        $message = "Validation error occured";
                        $errors = $validator->messages();
                    }
                    else {
                        Stripe::setApiKey(env('STRIPE_SECRET'));
                        
                        $user = new User();
                        $user->name = $request->company_name ?? ($request->first_name." ".$request->last_name);
                        $user->email = $request->email;
                        $user->password = Hash::make($request->password);
                        $user->dial_code = $request->dial_code;
                        $user->phone = $request->phone;
                        $user->phone_verified = 1;
                        $user->role_id = 4;
                        $user->email_verified_at = Carbon::now();
                        $user->status ='inactive';
                        $user->address = $request->address;
                        $user->latitude = $request->latitude;
                        $user->longitude = $request->longitude;
                        $user->save();

                        $paymentMethod = \Stripe\PaymentMethod::create([
                            'type' => 'card',
                            'card' => [
                                'number' => $request->card_number,
                                'exp_month' => $request->card_number,
                                'exp_year' => $request->expiration_year,
                                'cvc' =>$request-> cvc,
                            ],
                            'billing_details' => [
                                'name' => $request->first_name." ".$request->last_name,
                                'email' => $user->email,
                                // Include other billing details if required
                            ],
                        ]);
                        $customer = \Stripe\Customer::create([
                            'email' => $user->email,
                            'name' => $request->first_name." ".$request->last_name,
                            'payment_method' => $paymentMethod->id,
                            // Add other relevant customer information
                        ]);
                        
                        $customerId = $customer->id;

                        \Stripe\Customer::update(
                            $customerId,
                            [
                                'invoice_settings' => [
                                    'default_payment_method' => $paymentMethod->id,
                                ],
                            ]
                        );
                        
                        

                        if(!empty($user)){
                            $user->stripe_customer_id=$customerId;
                            $user->save();
                            $company   = new Company();
                            $company->name    = $request->company_name;
                            $company->first_name    = $request->first_name;
                            $company->last_name    = $request->last_name;
                            $company->account_type  = $request->account_type;
                            $company->status  ='inactive';
                            $company->about_us  = $request->about_us;
                            $company->admin_share  = 5;
                            $company->company_share  = ($request->company_share)?$request->company_share:0;
                            $company->user_id  = $user->id;

                            if($request->file("logo") != null){
                                $response = image_upload($request,'comapny','logo');
                                
                                if($response['status']){
                                    $company->logo= $response['link'];
                                }
                            }

                            if($request->file("banner") != null){
                                $response = image_upload($request,'comapny','banner');
                                
                                if($response['status']){
                                    $company->banner= $response['link'];
                                }
                            }

                            if($request->file("company_license") != null){
                                $response = image_upload($request,'comapny','company_license');
                                
                                if($response['status']){
                                    $company->company_license= $response['link'];
                                }
                            }

                            $company->save();

                            $selectedCategories = $request->categories;
                           
                            $selectedCategories = array_filter($request->categories);

                            $company->categories()->sync($selectedCategories);
                            $status = "1";
                            $msg = "Successfully verified";
                
                            $link = url('portal');
                            $mailbody =  view("mail.registration_successful",compact('user','link'));
                            $res = send_email($user->email,'Vendor Registration Completed Successfully!!',$mailbody);
                            $status = "1";
                            $message = "Company Created Successfully";
                        }
                        else{
                            $status = "0";
                            $message = "Company Could Not Created";
                        }    
                    }

                }
            
        }

        echo json_encode(['status' => $status, 'errors' => $errors, 'message' => $message, 'oData' => $o_data]);
    }
}
