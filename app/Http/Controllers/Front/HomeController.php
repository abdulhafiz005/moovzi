<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\JoinRequest;
use App\Models\ContactUsRequest;
use App\Models\Category;
use App\Models\Webbanner;
use App\Models\Page;
use Illuminate\Http\Request;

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

    public function creatAccount()
    {
        $page_heading = 'Company';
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
        return view('front.company_create',compact('mode', 'page_heading','company_license','id','company_name','first_name','last_name','account_type','company_status','logo','banner','about_us','operations','site_modules','address','latitude','longitude','company_email','dial_code','company_email','phone','categories','is_approved','admin_share','company_share','route_back'));
    }
}
