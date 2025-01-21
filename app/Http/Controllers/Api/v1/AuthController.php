<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TempUser;
use App\Models\User;
use App\Models\TempGallery;
use App\Models\Album;
use App\Models\UserCategories;
use Validator;
use DB;
use Auth;
use Socialite;
use Kreait\Firebase\Contract\Database;

class AuthController extends Controller
{
    //
    public function __construct(Database $database)
    {
        $this->database = $database;
    }
    public function register(REQUEST $request){
        $status   = "0";
        $message  = "";
        $o_data   = [];
        $errors   = [];
        $access_token = '';

        $rules= [
            'step' => 'required|numeric'
        ];

        if($request->step == 1){
            $rules['login_type'] ='required';
            if($request->login_type == 'google'){
                $rules['google_id'] = 'required';
            }else if($request->login_type == 'facebook'){
                $rules['facebook_id'] = 'required';
            }else if($request->login_type == 'apple'){
                $rules['apple_id'] = 'required';
            }else{
                $rules['dial_code'] = 'required';
                $rules['phone'] = 'required';
            }
        }else if($request->step ==2){
            $rules['email'] = 'required';
            $rules['temp_user_id'] = 'required';
        }else if($request->step ==4){
            $rules['full_name'] = 'required';
            $rules['temp_user_id'] = 'required';
        }else if($request->step ==5){
            $rules['dob'] = 'required';
            $rules['temp_user_id'] = 'required';
        }else if($request->step ==6){
            $rules['gender'] = 'required';
            $rules['intrest_gender'] = 'required';
            $rules['temp_user_id'] = 'required';
        }else if($request->step ==7){
            $rules['about_me'] = 'required';
            $rules['temp_user_id'] = 'required';
        }else if($request->step ==9){
            $rules['category_ids'] = 'required';
            $rules['temp_user_id'] = 'required';
        }else if($request->step ==10){
            $rules['location_name'] = 'required';
            $rules['latitude'] = 'required';
            $rules['longitude'] = 'required';
            $rules['temp_user_id'] = 'required';
        }else if($request->step ==11){
            $rules['enable_notification'] = 'required';
            $rules['temp_user_id'] = 'required';
        }
        $validator = Validator::make($request->all(), $rules);
  
        if ($validator->fails()) {
            $status = "0";
            $message = "Validation error occured";
            $errors = $validator->messages();
        }else{
            DB::beginTransaction();
            try{
                $temp_user_id = $request->temp_user_id??0;
                if($request->step == 1){
                    $phone = $request->phone;
                    $dial_code = $request->dial_code;
                    $user_device_type = $request->user_device_type;

                    //check already exist
                    $check_phone = User::where(['dial_code'=>$dial_code,'phone'=>$phone])->get();
                    if( $check_phone->count() > 0 ){
                        $errors['phone'] = "Phone number is already used in another account";
                    }else{
                        $check_temp_phone = TempUser::where(['dial_code'=>$dial_code,'phone'=>$phone])->get();
                        if($check_temp_phone->count() > 0){
                            $temp_user = TempUser::find($check_temp_phone->first()->temp_user_id);
                        }else{
                            $temp_user = new TempUser();
                            $temp_user->created_at = gmdate('Y-m-d H:i:s');
                        }
                        $otp = generate_otp();
                            $temp_user->dial_code  = $dial_code;
                            $temp_user->phone      = $phone;
                            $temp_user->user_phone_otp = $otp;
                            $temp_user->user_device_type = $user_device_type;
                            $temp_user->user_type = 3;
                            $temp_user->save();

                            send_normal_SMS(
                                "OTP for verifying your account at ".env('APP_NAME')." is ".$otp,
                                $dial_code.$phone
                            );

                            if($temp_user->temp_user_id > 0){
                                $status = "1";
                                $message = "Please Verify Your Phone Number";
                                $temp_user=TempUser::find($temp_user->temp_user_id);
                                $o_data =  $temp_user->toArray();
                            }else{
                                $message = "Faild to register please try again";
                            }
                            
                    }
                }else if($request->step == 2){
                    $email = $request->email;
                    
                    //check already exist
                    $check_email = User::where(['email'=>$email])->get();
                    if( $check_email->count() > 0 ){
                        $errors['email'] = "email is already used in another account";
                        $message = "email is already used in another account";
                    }else{
                        $temp_user = TempUser::find($temp_user_id);
                        $temp_user->email = $email;
                        $temp_user->save();
                        $message = "EmailId updated successfully";
                        $status = "1";
                        $o_data = $temp_user->toArray();
                    }
                }else if($request->step == 3){
                    $temp_user = TempUser::find($temp_user_id);
                    if($request->google_id){
                        $temp_user->google_id = $request->google_id;
                    }
                    if($request->facebook_id){
                        $temp_user->facebook_id = $request->facebook_id;
                    }
                    if($request->apple_id){
                        $temp_user->apple_id = $request->apple_id;
                    }
                    $temp_user->save();
                    $message = "Social media account updated successfully";
                    $status = "1";
                    $o_data = $temp_user->toArray();
                }else if($request->step == 4){
                    $full_name = $request->full_name;
                    $temp_user = TempUser::find($temp_user_id);
                    $temp_user->name = $full_name;
                    $name_split = explode(" ",$full_name);
                    $temp_user->first_name = $name_split[0]??'';
                    $last_name = str_replace($temp_user->first_name,'',$full_name);
                    $temp_user->last_name = $last_name;
                    $temp_user->save();
                    $message = "Name updated successfully";
                    $status = "1";
                    $o_data = $temp_user->toArray();
                }else if($request->step == 5){
                    $dob = $request->dob;
                    $dob = gmdate('Y-m-d',strtotime($dob));
                    $temp_user = TempUser::find($temp_user_id);
                    $temp_user->dob = $dob;
                    $temp_user->save();
                    $message = "Dob updated successfully";
                    $status = "1";
                    $o_data = $temp_user->toArray();
                }else if($request->step == 6){
                    $gender = $request->gender;
                    $intrest_gender = $request->intrest_gender;
                    $nationality = $request->nationality??0;
                    $languages = $request->languages;
                    $current_status = $request->current_status;
                    $temp_user = TempUser::find($temp_user_id);
                    $temp_user->gender = $gender;
                    $temp_user->intrest_gender = $intrest_gender;
                    $temp_user->nationality = $nationality;
                    $temp_user->language_ids = json_encode($languages);
                    $temp_user->current_status = $current_status??0;
                    $temp_user->save();
                    $message = "Details updated successfully";
                    $status = "1";
                    $o_data = $temp_user->toArray();
                }else if($request->step == 7){
                    $about_me = $request->about_me;
                    $temp_user = TempUser::find($temp_user_id);
                    $temp_user->about_me = $about_me;
                    $temp_user->save();
                    $message = "About me updated successfully";
                    $status = "1";
                    $o_data = $temp_user->toArray();
                }else if($request->step == 9){
                    $category_ids = $request->category_ids;
                    $temp_user = TempUser::find($temp_user_id);
                    $temp_user->category_ids = json_encode($category_ids);
                    $temp_user->save();
                    $message = "Data updated successfully";
                    $status = "1";
                    $o_data = $temp_user->toArray();
                }else if($request->step == 10){
                    $location_name = $request->location_name;
                    $latitude      = $request->latitude;
                    $longitude     = $request->longitude;
                    $temp_user = TempUser::find($temp_user_id);
                    $temp_user->location = $location_name;
                    $temp_user->lattitude = $latitude;
                    $temp_user->longitude = $longitude;
                    $temp_user->save();
                    $message = "Location Permission updated successfully";
                    $status = "1";
                    $o_data = $temp_user->toArray();
                }else if($request->step == 11){
                    $enable_nnotification = $request->enable_notification;
                    $temp_user = TempUser::find($temp_user_id);
                    $temp_user->enable_notification = $enable_nnotification;
                    $temp_user->save();
                    $message = "Notification Permission updated successfully";
                    $status = "1";
                    $o_data = $temp_user->toArray();
                }else if($request->step == 12){
                    $user_device_token = $request->user_device_token;
                    $temp_user = TempUser::find($temp_user_id);
                    $temp_user->user_device_token = $user_device_token;
                    $temp_user->save();
                    $resp = $this->sync_temp_user($temp_user->temp_user_id);
                    if( $resp ){
                        $user = User::find($resp);
                        $tokenResult = $user->createToken('Personal Access Token')->accessToken;
                        $token = $tokenResult->token;
                        $user->user_access_token = $token;
                        $access_token = $token;
                        $user->save();
                        if ($user->firebase_user_key == null) {
                            $fb_user_refrence = $this->database->getReference('Users/')
                                ->push([
                                    'fcm_token' => $user->user_device_token,
                                    'user_name' => $user->name,
                                    'email' => $user->email,
                                    'dial_code' => $user->dial_code,
                                    'phone' => $user->phone,
                                    'user_id' => $user->id,
                                    'user_image' => $user->user_image,
                                    'last_login' => time()
                                ]);
                            $user->firebase_user_key = $fb_user_refrence->getKey();
                        } else {
                            $this->database->getReference('Users/' . $user->firebase_user_key . '/')->update(['fcm_token' => $user->user_device_token]);
                        }
                        $user->save();
                        $message = "Registration completed successfully";
                        $status = "1";
                        TempUser::where(['temp_user_id'=>$temp_user_id])->delete();
                        TempGallery::where(['temp_user_id'=>$temp_user_id])->delete();
                    }else{
                        $message = "Faild to complete registration please try again";
                    }
                }
                DB::commit();
            }catch (\Exception $e) {
                DB::rollback();
                $message = "Transaction Faild: ".$e->getMessage();
            }
        }
        $o_data = convert_all_elements_to_string($o_data);
        return response()->json(['status' => (string)$status, 'error' => (object)$errors, 'message' => $message, 'oData' => (object)$o_data,'access_token'=>$access_token], 200);
      }

      private function firebase_success($user){
        
      }

      private function sync_temp_user($temp_user_id=''){
        $temp_user = TempUser::find($temp_user_id);
        if($temp_user){
            $user                           = new User();
            $user->name                     = $temp_user->name;
            $user->email                    = $temp_user->email;
            $user->dial_code                = $temp_user->dial_code;
            $user->phone                    = $temp_user->phone;
            $user->phone_verified           = $temp_user->phone_verified;
            $user->password                 = \Illuminate\Support\Facades\Hash::make($temp_user->phone);
            $user->role_id                  = 0;
            $user->user_type                = $temp_user->user_type;
            $user->first_name               = $temp_user->first_name;
            $user->last_name                = $temp_user->last_name;
            $user->user_image               = $temp_user->user_image;
            $user->user_phone_otp           = '';
            $user->user_device_token        = $temp_user->user_device_token;
            $user->user_device_type         = $temp_user->user_device_type;
            //$user->user_access_token        = $temp_user->user_access_token;
            //$user->firebase_user_key        = $temp_user->firebase_user_key;
            $user->dob                      = $temp_user->dob;
            $user->gender                   = $temp_user->gender;
            $user->intrest_gender           = $temp_user->intrest_gender;
            $user->nationality              = $temp_user->nationality;
            $user->current_status           = $temp_user->current_status;
            $user->about_me                 = $temp_user->about_me;
            $user->save();

            $user_id = $user->id;

            $cats = json_decode($temp_user->category_ids);
            foreach($cats as $cat_id){
                $user_cat = new UserCategories();
                $user_cat->user_id = $user_id;
                $user_cat->category_id = $cat_id;
                $user_cat->created_at = gmdate('Y-m-d H:i:s');
                $user_cat->updated_at = gmdate('Y-m-d H:i:s');
                $user_cat->save();
            }

            //images
            $images = TempGallery::where(['temp_user_id'=>$temp_user_id])->get();
            foreach($images as $im){
                $album = new Album();
                $album->user_id = $user_id;
                $album->file_path = $im->file_path;
                $album->extension = $im->extension;
                $album->type  = 'user_images';
                $album->is_default = $im->is_default;
                $album->created_at = gmdate('Y-m-d H:i:s');
                $album->updated_at = gmdate('Y-m-d H:i:s');
                $album->save();
            }
            return $user_id;

        }else{
            return false;
        }
      }

      public function resend_otp(REQUEST $request){
        $status   = "0";
        $message  = "";
        $o_data   = [];
        $errors   = [];

        $rules= [
            'type' => 'required' 
        ];

        if($request->type == 'email'){
            $rules['email'] = 'required';
        }else{
            $rules['dial_code'] = 'required';
            $rules['phone']     = 'required';
        }
  
        $validator = Validator::make($request->all(), $rules);
  
        if ($validator->fails()) {
            $status = "0";
            $message = "Validation error occured";
            $errors = $validator->messages();
        }else{
            if($request->temp_user_id > 0){
                $user = TempUser::find($request->temp_user_id);
            }else{
                $check = TempUser::where(['dial_code'=>$request->dial_code,'phone'=>$request->phone])->get();
                if($check->count() > 0){
                    $user = TempUser::find($check->first()->temp_user_id);
                }else{
                    $user = [];
                    $message = "Invalid Request";
                }
            }
            if($user){
                $otp = generate_otp();
                $user->user_phone_otp = $otp;
                send_normal_SMS(
                    "OTP for verifying your account at ".env('APP_NAME')." is ".$otp,
                    $request->dial_code.$request->phone
                );
                $user->save();
                $status = "1";
                $message = "OTP sent your phone number";
                $o_data['temp_user_id'] = $user->temp_user_id;
            }
        }
        $o_data = convert_all_elements_to_string($o_data);
        return response()->json(['status' => (string)$status, 'error' => (object)$errors, 'message' => $message, 'oData' => (object)$o_data], 200);
      }
      public function verify_otp(REQUEST $request){
        $status   = "0";
        $message  = "";
        $o_data   = [];
        $errors   = [];

        $rules= [
            'otp' => 'required',
            'temp_user_id' => 'required'
        ];

  
        $validator = Validator::make($request->all(), $rules);
  
        if ($validator->fails()) {
            $status = "0";
            $message = "Validation error occured";
            $errors = $validator->messages();
        }else{
            $user = TempUser::find($request->temp_user_id);
            if($user != null){
                if( $user->user_phone_otp == $request->otp ){
                    $user->user_phone_otp = '';
                    $user->phone_verified = 1;
                    $user->updated_at = gmdate('Y-m-d H:i:s');
                    $user->save();
                    $status = "1";
                    $message = "OTP verified successfully";
                }else{
                    $message = "OTP not matching";
                }
                $o_data = TempUser::where(['temp_user_id'=>$request->temp_user_id])->get()->first()->toArray();
            }else{
                $message ="Invalid request";
            }
        }
        $o_data = convert_all_elements_to_string($o_data);
        return response()->json(['status' => (string)$status, 'error' => (object)$errors, 'message' => $message, 'oData' => (object)$o_data], 200);
      }
      public function user_image_submit(REQUEST $request){
        $status   = "0";
        $message  = "";
        $o_data   = [];
        $errors   = [];

        $rules= [
            'temp_user_id'=>'required',
            'default_image_index'=>'required',
            'pics.*'    => function ($attribute, $value, $fail) {
                if (!$value) {
                    $fail(':attribute required.');
                }
                $is_image = Validator::make(
                    ['upload' => $value],
                    ['upload' => 'image']
                )->passes();
    
    
                if (!$is_image) {
                    $fail(':attribute must be image.');
                }
    
                if ($is_image) {
                    $validator = Validator::make(
                        ['image' => $value],
                        ['image' => "max:5500"]
                    );
                    if ($validator->fails()) {
                        $fail(":attribute must be one megabyte or less.");
                    }
                }
            }
        ];

  
        $validator = Validator::make($request->all(), $rules);
  
        if ($validator->fails()) {
            $status = "0";
            $message = "Validation error occured";
            $errors = $validator->messages();
        }else{
            $user = TempUser::find($request->temp_user_id);
            if($user){
                $extra_file_names = [];
                if($request->hasfile('pics')) {
                    foreach($request->file('pics') as $file)
                    {
                        $dir = config('global.upload_path')."/".config('global.user_image_upload_dir');
                        $file_name2 = time().uniqid().".".$file->getClientOriginalExtension();
                        $file->storeAs(config('global.user_image_upload_dir'),$file_name2,config('global.upload_bucket'));
                        $extra_file_names[] = $file_name2;
                    }
                }
                $default_image = '';
                if(!empty($extra_file_names)){
                    foreach($extra_file_names as $index=> $image){
                        $file_path = get_uploaded_image_url($image,'user_image_upload_dir'); 
                        $extension = pathinfo($file_path, PATHINFO_EXTENSION);

                        $gallery = new TempGallery();
                        
                        if( $index == $request->default_image_index ){
                            $gallery->is_default = 1;
                            $default_image = $image;
                        }
                        $gallery->extension = $extension;
                        $gallery->temp_user_id = $request->temp_user_id;
                        $gallery->file_path = $image;
                        $gallery->save();
                    }
                    $user->blur_pics =  $request->blur_pics;
                    if($default_image){
                        $user->user_image = $default_image;
                    }else{
                        $user->user_image = $extra_file_names[0]??0;
                    }
                    $user->save();
                    $status = "1";
                    $message = "Image uploaded successfully";
                }else{
                    $message = "Faild to upload images";
                }
            }
        }
        return response()->json(['status' => (string)$status, 'error' => (object)$errors, 'message' => $message, 'oData' => (object)$o_data], 200);
      }

      public function login_with_phone(REQUEST $request){
        $status   = "0";
        $message  = "";
        $o_data   = [];
        $errors   = [];

        $rules= [
            'dial_code'=>'required',
            'phone'=>'required',
        ];

  
        $validator = Validator::make($request->all(), $rules);
  
        if ($validator->fails()) {
            $status = "0";
            $message = "Validation error occured";
            $errors = $validator->messages();
        }else{
            $dial_code = $request->dial_code;
            $phone     = $request->phone;
            $user = User::where(['dial_code'=>$dial_code,'phone'=>$phone])->get();
            if($user->count() > 0){
                $otp = generate_otp();
                $user = User::find($user->first()->id);
                $user->user_phone_otp = $otp;
                send_normal_SMS(
                    "OTP for login your account at ".env('APP_NAME')." is ".$otp,
                    $request->dial_code.$request->phone
                );
                $user->save();
                $status  = "1";
                $message = "Otp sent successfully";
            }else{
                $message = "Invalid user";
            }
        }
        return response()->json(['status' => (string)$status, 'error' => (object)$errors, 'message' => $message, 'oData' => (object)$o_data], 200);
      }
      public function verify_login_otp(REQUEST $request){
        $status   = "0";
        $message  = "";
        $o_data   = [];
        $errors   = [];
        $access_token = '';

        $rules= [
            'dial_code'=>'required',
            'phone'=>'required',
            'otp'  => 'required'
        ];

  
        $validator = Validator::make($request->all(), $rules);
  
        if ($validator->fails()) {
            $status = "0";
            $message = "Validation error occured";
            $errors = $validator->messages();
        }else{
            $dial_code = $request->dial_code;
            $phone     = $request->phone;
            $otp       = $request->otp;
            $user = User::where(['dial_code'=>$dial_code,'phone'=>$phone])->get();
            if($user->count() > 0){
                
                $user = $user->first();
                if($user->user_phone_otp == $otp){
                    
                    $status = "1";
                    $message = "You have successfully loged in";
                    $data= $this->login_success($user->id);
                    $access_token = $data['access_token'];
                    $o_data = convert_all_elements_to_string($data['user']);
                }else{
                    $message = "Otp not match";
                }
                
            }else{
                $message = "Invalid Request";
            }
        }
        return response()->json(['status' => (string)$status, 'error' => (object)$errors, 'message' => $message, 'oData' => (object)$o_data,'access_token'=>(string)$access_token], 200);
      }
      private function login_success($user_id){
        $user = User::find($user_id);
        if ($user->firebase_user_key == null) {
            $fb_user_refrence = $this->database->getReference('Users/')
                ->push([
                    'fcm_token' => $user->user_device_token,
                    'user_name' => $user->name,
                    'email' => $user->email,
                    'dial_code' => $user->dial_code,
                    'phone' => $user->phone,
                    'user_id' => $user->id,
                    'user_image' => $user->user_image,
                    'last_login' => time()
                ]);
            $user->firebase_user_key = $fb_user_refrence->getKey();
        } else {
            $this->database->getReference('Users/' . $user->firebase_user_key . '/')->update(['fcm_token' => $user->user_device_token,'last_login' => time()]);
        }
        $tokenResult = $user->createToken('Personal Access Token')->accessToken;
        $token = $tokenResult->token;
        $user->user_access_token = $token;
        $access_token = $token;
        $user->user_phone_otp='';
        $user->save();
        return ['user'=>$user->toArray(),'access_token'=>$access_token];
      }




      protected function _registerOrLoginUser($data){
        $user = User::where('email',$data->email)->first();
          if(!$user){
             $user = new User();
             $user->name = $data->name;
             $user->email = $data->email;
             $user->provider_id = $data->id;
             $user->avatar = $data->avatar;
             $user->save();
          }
        Auth::login($user);
        }

        


    //Facebook Login
        public function redirectToFacebook(){
            return Socialite::driver('facebook')->stateless()->redirect();
            $message = "suucess";
            return response()->json( $message, 200);
        }
        
        //facebook callback  
        public function handleFacebookCallback(){
        $user = Socialite::driver('facebook')->stateless()->user();
          $this->_registerorLoginUser($user);
        }
}
