<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\Cities;
use App\Models\CountryModel;
use App\Models\Vehicle;
use App\Models\States;
use App\Models\SkinColors;
use App\Models\Area;
use App\Models\VehicleType;
use App\Models\VehicleModel;
use App\Models\Manufacturer;
use App\Models\Categories;
use App\Models\Booking;
use Illuminate\Http\Request;
use Validator;
use App\Models\User;
use App\Models\RequestReceived;


class VehicleController extends Controller
{
    public function vehicle_make(Request $request)
    {
        $data = Manufacturer::where('status',1)->get();
        
        return response()->json([
            'status' => (string) 1,
            'message' => trans('validation.data_fetched_successfully'),
            'errors' => [],
            'oData' => convert_all_elements_to_string($data),
        ], 200);
    }
    public function vehicle_model(Request $request)
    {
        $data = VehicleModel::where('status',1);
        if(!empty($request->make_id))
        {
            $data->where('manufacturer_id',$request->make_id);
        }
        $data = $data->get();
           
        return response()->json([
            'status' => (string) 1,
            'message' => trans('validation.data_fetched_successfully'),
            'errors' => [],
            'oData' => convert_all_elements_to_string($data),
        ], 200);
    }
    public function vehicle_type(Request $request)
    {
        $data = VehicleType::where('status',1)->get();
        
        return response()->json([
            'status' => (string) 1,
            'message' => trans('validation.data_fetched_successfully'),
            'errors' => [],
            'oData' => convert_all_elements_to_string($data),
        ], 200);
    }
    public function vehicle_color(Request $request)
    {
        $data = SkinColors::where(['deleted' => 0,'active'=>1])->get();
        
        return response()->json([
            'status' => (string) 1,
            'message' => trans('validation.data_fetched_successfully'),
            'errors' => [],
            'oData' => convert_all_elements_to_string($data),
        ], 200);
    }
    public function year(Request $request)
    {
        
        for ($x = 2000; $x <= date('Y'); $x++) {
            $data[] = ['id'=>$x,'year'=>$x];
        }
        
        return response()->json([
            'status' => (string) 1,
            'message' => trans('validation.data_fetched_successfully'),
            'errors' => [],
            'oData' => convert_all_elements_to_string($data),
        ], 200);
    }

    public function add_a_car(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = (object) [];
        $redirectUrl = '';
        $validator = Validator::make($request->all(), [
           'access_token' => 'required',
            'plate_number' => 'required',
            'manufacturer' => 'required',
            'model' => 'required',
            'year' => 'required',
            'country_id' => 'required',
            'state_id' => 'required',
            'city_id' => 'required',
        ]);
        if ($validator->fails()) {
            $status = (string) 0;
            $message = $validator->messages()->first();
            $errors = $validator->messages();
        } else {

            $user_id = $this->validateAccesToken($request->access_token);

            $check = Vehicle::where('plate_number',$request->plate_number)->where('user_id',$user_id)->where('plate_code',$request->plate_code)
            ->where('city_id',$request->city_id)->get()->count();
            if($check == 0)
            {
            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $dir = config('global.upload_path') . "/" . config('global.vehicle_image_upload_dir');
                $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                $file->move($dir, $file_name);
                
            }else{
                $file_name = "";
            }
         
            Vehicle::create([
                //'name' => $request->name,
                'type_id' => $request->type_id,
                'color_id' => $request->color_id,
               // 'chassis_number' => $request->chassis_number,
                'plate_number' => $request->plate_number,
                'plate_code' => $request->plate_code,
                'manufacturer_id' => $request->manufacturer,
                'model_id' => $request->model,
                'country_id' => $request->country_id,
                'state_id' => $request->state_id,
                'city_id' => $request->city_id,
                'year' => $request->year,
                'user_id' => $user_id,
                'image' => $file_name
            ]);
            $status = "1";
            $message = trans('validation.vehicle_added_successfully');
        }
    else
    {
        $status = "0";
        $message = trans('validation.vehicle_already_added');
    }
          }
        return response()->json([
            'status' => (string) $status,
            'message' => $message,
            'errors' => $errors,
            'oData' => [],
        ], 200);
    }

    public function edit_car(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = (object) [];
        $redirectUrl = '';
        $validator = Validator::make($request->all(), [
           'access_token' => 'required',
           'id' => 'required',
            'plate_number' => 'required',
            'manufacturer' => 'required',
            'model' => 'required',
            'year' => 'required',
            'country_id' => 'required',
            'state_id' => 'required',
            'city_id' => 'required',
        ]);
        if ($validator->fails()) {
            $status = (string) 0;
            $message = $validator->messages()->first();
            $errors = $validator->messages();
        } else {

            $user_id = $this->validateAccesToken($request->access_token);

            $check = Vehicle::where('plate_number',$request->plate_number)->where('id','!=',$request->id)->where('user_id',$user_id)->where('plate_code',$request->plate_code)
            ->where('city_id',$request->city_id)->get()->count();
            if($check == 0)
            {

            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $dir = config('global.upload_path') . "/" . config('global.vehicle_image_upload_dir');
                $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                $file->move($dir, $file_name);
                
            }

            $datains = [
                //'name' => $request->name,
                'type_id' => $request->type_id,
                'color_id' => $request->color_id,
               // 'chassis_number' => $request->chassis_number,
                'plate_number' => $request->plate_number,
                'plate_code' => $request->plate_code,
                'manufacturer_id' => $request->manufacturer,
                'model_id' => $request->model,
                'country_id' => $request->country_id,
                'state_id' => $request->state_id,
                'city_id' => $request->city_id,
                'year' => $request->year,
                'user_id' => $user_id,
            ];
            if(!empty($file_name))
            {
                $datains['image'] = $file_name;
            }
            
         
            Vehicle::find($request->id)->update($datains);
            $status = "1";
            $message = trans('validation.vehicle_updated_successfully');
        }
        else
        {
            $status = "0";
        $message = trans('validation.vehicle_already_added');
        }
        }
        return response()->json([
            'status' => (string) $status,
            'message' => $message,
            'errors' => $errors,
            'oData' => [],
        ], 200);
    }

    public function my_vehicles(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = (object) [];
        $redirectUrl = '';
        $validator = Validator::make($request->all(), [
            'access_token' => 'required',
        ]);
        if ($validator->fails()) {
            $status = (string) 0;
            $message = trans('validation.validation_error_occured');
            $errors = $validator->messages();
        } else {

            $user_id = $this->validateAccesToken($request->access_token);

            $datamain = Vehicle::with('manufacturer','model','country_data','state_data','city_data')
            ->orderBy('id','desc')
            ->where('user_id',$user_id)->get();

            foreach ($datamain as $key => $value) {
                $datamain[$key]->color_name = SkinColors::find($value->color_id)->name??'';
                $datamain[$key]->type_name = VehicleType::find($value->type_id)->model??'';
            }

            $datamain = convert_all_elements_to_string($datamain->toArray());


            foreach ($datamain as $key => $value) {
                if(empty($datamain[$key]['city_data']))
                    {
                        $datamain[$key]['city_data'] = (object) [];
                    }
            }
           
           
           
            $status = "1";
            $message = trans('validation.data_fetched_successfully');
        }
        return response()->json([
            'status' => (string) $status,
            'message' => $message,
            'errors' => $errors,
            'oData' => $datamain,
        ], 200);
    }
    public function my_vehicle_details(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = (object) [];
        $redirectUrl = '';
        $validator = Validator::make($request->all(), [
            'access_token' => 'required',
            'id' => 'required',
        ]);
        if ($validator->fails()) {
            $status = (string) 0;
            $message = trans('validation.validation_error_occured');
            $errors = $validator->messages();
        } else {

            $user_id = $this->validateAccesToken($request->access_token);

            $datamain = Vehicle::with('manufacturer','model','country_data','state_data','city_data')
            ->where('id',$request->id)
            ->where('user_id',$user_id)->first();

            
                $datamain->color_name = SkinColors::find($datamain->color_id)->name??'';
                $datamain->type_name = VehicleType::find($datamain->type_id)->model??'';

                $datamain =  convert_all_elements_to_string($datamain->toArray());
                if(empty($datamain['city_data']))
                        {
                            $datamain['city_data'] = (object) [];
                        }
         
           
            $status = "1";
            $message = trans('validation.data_fetched_successfully');
        }
        return response()->json([
            'status' => (string) $status,
            'message' => $message,
            'errors' => $errors,
            'oData' => $datamain,
        ], 200);
    }
    private function validateAccesToken($access_token)
    {

        $user = User::where(['user_access_token' => $access_token])->get();

        if ($user->count() == 0) {
            http_response_code(401);
            echo json_encode([
                'status' => (string) 0,
                'message' => login_message(),
                'oData' => (object) array(),
                'errors' => (object) [],
            ]);
            exit;
        } else {
            $user = $user->first();
            if ($user->active == 1) {
                return $user->id;
            } else {
                http_response_code(401);
                echo json_encode([
                    'status' => (string) 0,
                    'message' => login_message(),
                    'oData' => (object) array(),
                    'errors' => (object) [],
                ]);
                exit;
                return response()->json([
                    'status' => (string) 0,
                    'message' => login_message(),
                    'oData' => (object) array(),
                    'errors' => (object) [],
                ], 401);
                exit;
            }
        }
    }

    public function delete_car(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = (object) [];
        $redirectUrl = '';
        $validator = Validator::make($request->all(), [
           'access_token' => 'required',
           'id' => 'required',
        ]);
        if ($validator->fails()) {
            $status = (string) 0;
            $message = trans('validation.validation_error_occured');
            $errors = $validator->messages();
        } else {

            $user_id = $this->validateAccesToken($request->access_token);
            $check = Booking::where('vehicle_id',$request->id)->get()->count();
            if($check > 0)
            {
                $status = "0";
                $message = trans('validation.vehicle_already_used_to_booking_unable_to_delete');
            }
            else
            {
            Vehicle::find($request->id)->delete();
            $status = "1";
            $message = trans('validation.vehicle_deleted_successfully');
            }
            
        }
        return response()->json([
            'status' => (string) $status,
            'message' => $message,
            'errors' => $errors,
            'oData' => [],
        ], 200);
    }
}