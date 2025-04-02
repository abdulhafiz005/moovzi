<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Company;
use Validator;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;
use DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Models\NewNotification;
use Kreait\Firebase\Contract\Database;


class NotificationController extends Controller
{
    //
    public function __construct(Database $database)
    {
        $this->database = $database;
    }
        public function index(){
            $page_heading = "Notifications";
            $mode="List";
            return view('admin.notificaiton.list',compact('mode', 'page_heading'));
        }

        public function getNotiList(Request $request){


         

        $sqlBuilder = NewNotification::select([
                'new_notifications.title',
                'new_notifications.description as customer_desc',
                'new_notifications.status',
                'new_notifications.created_at',
                'new_notifications.id',
                'users.name as user_name'
            ])
            ->Join('users', 'new_notifications.user_id', '=', 'users.id')
            ->orderBy('new_notifications.id', 'DESC');

            return DataTables::of($sqlBuilder)
        ->editColumn('created_at',function($data){
                return (new Carbon($data['created_at']))->format('d/m/y H:i A');
            })->editColumn('status_text', function ($data) {
                $statusTextHtml = '';
                if ($data["status"] == 'active') {
                    $statusTextHtml = '<div class="ticket active">
                    <i class="fas fa-check-circle text-success"></i>'. ucfirst($data["status"]).' </div>';
                } else {
                    $statusTextHtml = '<div class="ticket disabled">
                    <i class="fas fa-times-circle text-danger"></i> Disabled
                    </div>';
                }
                return $statusTextHtml;
                
            })
             ->filterColumn('customer_desc', function ($query, $keyword) {
                // Apply search to the cust_name column in the database
                $query->orWhere('description', 'ilike', "%{$keyword}%");
            })
            ->filterColumn('user_name', function ($query, $keyword) {
                // Apply search to the cust_name column in the database
                $query->orWhere('users.name', 'ilike', "%{$keyword}%");
            })
             ->filterColumn('status_text', function ($query, $keyword) {
                // Apply search to the cust_name column in the database
                $query->orWhere('status', 'ilike', "%{$keyword}%");
            })
            ->editColumn('status',function($data){
                if(get_user_permission('notifications','u')){
                    $checked = ($data["status"]=='active')?"checked":"";
                        $html= '<label class="switch s-icons s-outline  s-outline-warning  mb-4 mr-2">
                            <input type="checkbox" data-role="active-switch"
                                data-href="'.route('notification.status_change', ['id' => encrypt($data['id'])]).'"
                                '.$checked.' >
                            <span class="slider round"></span>
                        </label>';
                }else{
                    $checked = ($data["status"]=='active')?"Active":"InActive";
                    $class = ($data["status"]=='active')?"badge-success":"badge-danger";
                    $html = '<span class="badge '.$class.'" '.$checked.' </span>';
                }
              return $html;
            })->editColumn('customer_desc',function($data){
                $desciption = substr($data['customer_desc'],0,50).'...!';
                return $desciption;
            })->addColumn('action', function($data) {
                $html = '<div class="dropdown custom-dropdown">
                    <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink7"
                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                        <i class="flaticon-dot-three"></i>
                    </a>
    
                    <div class="dropdown-menu" aria-labelledby="dropdownMenuLink7">';
                        if(get_user_permission('notifications','u')){
                        $html.='<a class="dropdown-item"
                            href="'.route('notification.edit',['id'=>encrypt($data['id'])]).'"><i
                                class="flaticon-pencil-1"></i> Edit</a>';
                        }
                        
                        if(get_user_permission('notifications','d')){
                            $html.='<a class="dropdown-item" data-role="unlink"
                                data-message="Do you want to remove this category?"
                                href="'.route('notification.delete',['id'=>encrypt($data['id'])]).'"><i
                                    class="flaticon-delete-1"></i> Delete</a>';
                            }                             
                        
    
                $html.='</div>
                </div>';
                return $html;
            }) ->rawColumns(['status_text','action','created_at','status'])
        ->make(true);
            
        }

        public function create($id=''){
            $page_heading = 'Notification Create';
            $mode = "Create";
            $site_modules = config('crud.site_modules');
            $operations   = config('crud.operations');

            
            $users = User::where('phone_verified', 1)
            ->whereIn('role_id', [2, 3])->get();
            $route_back = route('notification.list');

            return view('admin.notificaiton.create',compact('mode', 'page_heading','operations','site_modules','users','route_back'));
    
        }


        public function edit($id){
            $id = decrypt($id);


            $noti = NewNotification::find($id);
            $noti->image = url(Storage::url('notificaiton/'.$noti->image));
            $id = $noti->id;
            $title = $noti->title;
            $desc = $noti->description;
            $image = $noti->image;
            $status = $noti->status;

            $page_heading = 'Notification Edit';
            $mode = "Detail";
            $site_modules = config('crud.site_modules');
            $operations   = config('crud.operations');
            $route_back = route('notification.list');
            
            return view('admin.notificaiton.edit',compact('id','mode', 'page_heading','operations','site_modules','title','desc','image','status','route_back'));
    
        }



        public function submit(REQUEST $request){
        
            $status     = "0";
            $message    = "";
            $o_data     = [];
            $errors     = [];
            $o_data['redirect'] = route('notification.list');
            $rules = [
                'title' => 'required',
                'desc' => 'required',
                'image' => 'required',
                'status' => 'required',
                
            ];
    
            $validator = Validator::make($request->all(),$rules);
    
            if ($validator->fails()) {
                $status = "0";
                $message = "Validation error occured";
                $errors = $validator->messages();
            }
            else {
    
        foreach($request->options as $user_id){
                        $noti = new NewNotification();
                        $noti->user_id = $user_id;
                        $noti->title = $request->title;
                        $noti->status = $request->status;
                        $noti->description = $request->desc;

                        $response = image_upload($request,'notificaiton','image');
                                
                        if($response['status']){
                            $noti->image= $response['link'];
                        }
                        
                        $noti->save();

                        $order_no=$request->title;
                        $title = $request->title;
                        $status = '1';
                        
                        $description = $request->desc;
                        $notification_id = time();
                        $ntype = 'public_notification';
                        $order_id=$noti->id;
                        $user=User::find($user_id);
                        $image=  asset("storage/notificaiton/{$noti->image}");
                    
                        if (!empty($user->firebase_user_key)) {

                            $notification_data["Notifications/" . $user->firebase_user_key . "/" . $notification_id] = [
                                "title" => $title,
                                "description" => $description,
                                "notificationType" => $ntype,
                                "createdAt" => gmdate("d-m-Y H:i:s", $notification_id),
                                "orderId" => "",
                                "status" => (string)$status,
                                "url" => "",
                                "imageURL" => $image,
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
                                "orderId" => "",
                                "status" => (string) $status,
                                "imageURL" => $image,
                            ]
                        );
                            }
                        
                    };

                $status = "1";
                $message = "Notification Sent Successfully";
    
        }
            echo json_encode(['status' => $status, 'errors' => $errors, 'message' => $message, 'oData' => $o_data]);
    }

    public function getListUser(Request $request){
        $option = $request->option;
        if($option == 0){

            $output  = "";
            $datas = User::where('phone_verified', 1)
            ->whereIn('role_id', [2, 3])->get();
    
            foreach($datas as $data){

                $output .= 
                    "<tr>
                        <td> " .
                            "<span class='custom-checkbox'>"
                                . "<input type='checkbox' id='checkbox1' class='select-customers' name='options[]' value='$data->id'> 
                            </span> 
                        </td>



                        <td> " . $data->name . "</td>
                        <td> " . $data->email . "</td>
                    </tr>";
            }
        }else{

            $output  = "";
            $datas = User::where('phone_verified', 1)
            ->whereIn('role_id', [2, 3])->get();
    
            foreach($datas as $data){
                $output .= 
                    "<tr>
                        <td> " .
                            "<span class='custom-checkbox'>"
                                . "<input type='checkbox' id='checkbox1' class='select-customers' name='options[]' value=' $data->id '> 
                            </span> 
                        </td>

                        <td> " . $data->name . "</td>
                        <td> " . $data->email . "</td>
                    </tr>";
            }
        }
        
        return response($output);
        
    }

    public function getSearchUser(Request $request){
        $option = $request->option; 
        $search = $request->search;
        if($option == 0){

            $output  = "";
            $datas = User::where('name', 'like', '%'.$search.'%')->get();
    
            foreach($datas as $data){

                $output .= 
                    "<tr>
                        <td> " .
                            "<span class='custom-checkbox'>"
                                . "<input type='checkbox' id='checkbox1' name='options[]' value='$data->id'> 
                            </span> 
                        </td>



                        <td> " . $data->name . "</td>
                        <td> " . $data->email . "</td>
                    </tr>";
            }
        }else{

            $output  = "";
            $datas = User::where('name', 'like', '%'.$search.'%')->where('role_id' , $request->option)->get();
    
            foreach($datas as $data){
                $output .= 
                    "<tr>
                        <td> " .
                            "<span class='custom-checkbox'>"
                                . "<input type='checkbox' id='checkbox1' name='options[]' value=' $data->id '> 
                            </span> 
                        </td>

                        <td> " . $data->name . "</td>
                        <td> " . $data->email . "</td>
                    </tr>";
            }
        }
        
        return response($output);
        
    }


    public function update(REQUEST $request){
        
        $status     = "0";
        $message    = "";
        $o_data     = [];
        $errors     = [];
        $o_data['redirect'] = route('notification.list');
       
            $title  = $request->title;
            $desc= $request->desc;
            $id         = $request->id;
            $status         = $request->status;
            $image         = $request->image;
           
                if($id){

                    $rules = [
                        'title' => 'required',
                        'desc' => 'required',
                        'status' => 'required',
                    ];
            
                    $validator = Validator::make($request->all(),$rules);
            
                    if ($validator->fails()) {
                        $status = "0";
                        $message = "Validation error occured";
                        $errors = $validator->messages();
                    }
                    else {

                        if($request->file("image") != null ){
                            $noti   = NewNotification::find($id);
                            $noti->title    = $title;
                            $noti->description  = $desc;
                            $noti->status  = $status;

                                $response = image_upload($request,'notificaiton','image');
                                
                                if($response['status']){
                                    $noti->image= $response['link'];
                                }
                                
                                $noti->save();
                        }
                        else{
                            $noti   = NewNotification::find($id);
                            $noti->title    = $title;
                            $noti->description  = $desc;
                            $noti->status  = $status;
                            $noti->save();
                        }

                        


                        $status = "1";
                        $message = "Notification Updated Successfully";
                    }
                }
        

        echo json_encode(['status' => $status, 'errors' => $errors, 'message' => $message, 'oData' => $o_data]);
    }
    
    
    public function change_status(REQUEST $request,$id){
        $status = "0";
        $message = "";
        $o_data  = [];
        $errors = [];

        $id = decrypt($id);

        $item = NewNotification::where(['id'=>$id])->get();
 
        if($item->count() > 0){

            NewNotification::where('id','=',$id)->update(['status'=>$request->status == '1'?'active':'inactive']);
            $status = "1";
            $message= "Status changed successfully";
        }else{
            $message = "Faild to change status";
        }

        echo json_encode(['status' => $status, 'errors' => $errors, 'message' => $message, 'oData' => $o_data]);

    }

    public function delete(REQUEST $request,$id) {
        $status = "0";
        $message = "";

        $id = decrypt( $id );

        $noti = NewNotification::where(['id' => $id])->first();

        if( $noti ) {
            NewNotification::where(['id' => $id])->delete();
            $message = "Notification deleted successfully";
            $status = "1";
        }
        else {
            $message = "Invalid Notification data";
        }

        echo json_encode([
            'status' => $status , 'message' => $message
        ]);
    }
}
