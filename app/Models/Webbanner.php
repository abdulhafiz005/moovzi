<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Webbanner extends Model
{
    use HasFactory;

    const DomesticHomeRelocation = 1;
    const InternationalHomeRelocation = 2;
    const OfficeRelocation = 3;
    const StorageServices = 4;
    const VehicleRelocation = 5;
    const ItemRemoval = 5;
    const ItemDelivery = 5;

    protected $table = "webbanners";
    public $hidden = ['created_at','deleted_at','updated_at'];

    protected $fillable = ['name','image','status'];

    public function getIconAttribute($image){

        return get_uploaded_image_url( $image, 'banner_image_upload_dir', 'placeholder.png' );
        
    }

   
}
