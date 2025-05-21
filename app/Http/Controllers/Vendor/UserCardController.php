<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UserCard;
use App\Models\CategoryLanguages;
use Validator;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;
use DB;
use Carbon\Carbon;

class UserCardController extends Controller
{
    //
    public function index(REQUEST $request) {
        $user = Auth::user();
        $page_heading = "Bank Cards";
        $list = UserCard::orderBy('created_at','desc')->where('user_id',$user->id)->get();
        $mode="List";
        return view('vendor.user_cards.list',compact('page_heading','mode','list'));
    }

    public function create()
    {
        $page_heading = "Bank Card Create";
        $mode = "Add Card Details";
        $id = "";
        $name = "";
        $image = "";
        $status = "1";
        $route_back = route('user_cards.list');
        $user = Auth::user();
        return view("vendor.user_cards.create", compact('page_heading', 'mode', 'id', 'name', 'image', 'status','route_back','user'));
    }

    public function store(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];
        $redirectUrl = '';

        $rules = [
            'stripeToken'=>'required',
            'last4'=>'required',
        ];

        $all = $request->all();
                
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $status = "0";
            $message = "Validation error occured";
            $errors = $validator->messages();
        } else {
            $input = $request->all();

            $user_card = new UserCard();
            
            $user = Auth::user();
             \Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));
            $customer = \Stripe\Customer::create([
                'email'  => $user->email,
                'source' => $request->stripeToken,
              ]);
             $user_card->user_id=$user->id;
             $user_card->stripe_customer_id=$customer->id;
             $user_card->card_number='xxxxxxxxxxxx'.$request->last4;
             $list = UserCard::orderBy('created_at','desc')->where('user_id',$user->id)->first();
              
             $user_card->is_default=($list )?'0':'1';
             $user_card->save();
             
             if(empty($list)){
              $user->stripe_customer_id=$user_card->stripe_customer_id;
              $user->card_saved=1;
              $user->save();
             }
        

                    $status = "1";
                    $message = "Card added successfully";

        }
        echo json_encode(['status' => $status, 'message' => $message, 'errors' => $errors]);
    }

    public function edit($id)
    {

        $id = $id;
        $datamain = Webbanner::find($id);

        if ($datamain) {
            $page_heading = "Web Banner Edit";
            $mode = "edit";
            $id = $datamain->id;
            $name = $datamain->name;
            $image = $datamain->image;
            $status = $datamain->status;

        return view("vendor.user_cards.create", compact('page_heading', 'mode', 'id', 'name', 'image', 'status'));
        } else {
            abort(404);
        }
    }

    public function destroy($id)
    {

        $status = "0";
        $message = "";
        $o_data = [];
        $id = decrypt($id);
        $category = UserCard::find($id);
        if ($category) {
            $category->delete();
             $status = "1";
            $message = "Bank Card removed successfully";
        } else {
            $message = "Sorry!.. You cant do this?";
        }

        return redirect()->back();

    }
    
    public function make_default($id)
    {

        $status = "0";
        $message = "";
        $o_data = [];
        $id = decrypt($id);
        
        $user = Auth::user();
        UserCard::where('user_id', $user->id)->update(['is_default' => 0]);
        $user_card = UserCard::find($id);
        if ($user_card) {
             $user_card->is_default='1';
             $user_card->save();
            
              $user->stripe_customer_id=$user_card->stripe_customer_id;
              $user->save();
             
             $status = "1";
            $message = "WebBanner removed successfully";
        } else {
            $message = "Sorry!.. You cant do this?";
        }

        return redirect()->back();

    }


    public function change_status(Request $request)
    {   
        $status = "0";
        $message = "";

        $id = decrypt($request->id);
        if (Webbanner::where('id', $id)->update(['status' => $request->status == '1'?'1':'0'])) {
            $status = "1";
            $msg = "Successfully activated";
            if (!$request->status) {
                $msg = "Successfully deactivated";
            }
            $message = $msg;
        } else {
            $message = "Something went wrong";
        }
        echo json_encode(['status' => $status, 'message' => $message]);
    }

   


    public function delete(REQUEST $request,$id) {
        $status = "0";
        $message = "";


        $id = decrypt( $id );

        $category_data = Webbanner::where(['id' => $id])->first();

        if( $category_data ) {
            Webbanner::destroy($id);

            $message = "Web Banner deleted successfully";
            $status = "1";
        }
        else {
            $message = "Invalid category data";
        }

        echo json_encode([
            'status' => $status , 'message' => $message
        ]);
    }
}
