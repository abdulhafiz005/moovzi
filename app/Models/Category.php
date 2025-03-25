<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Category extends Model
{
    use HasFactory,SoftDeletes;

    const DomesticHomeRelocation = 1;
    const InternationalHomeRelocation = 2;
    const OfficeRelocation = 3;
    const StorageServices = 4;
    const VehicleRelocation = 5;
    const VehicleRecovery = 6;
    const ItemDelivery = 7;

    const staticCategorySlug = [
        1 => 'Domastic',
        2 => 'International',
        3 => 'Office',
        4 => 'Storage',
        5 => 'Vehicle',
        6 => 'VehicleRecovery',
        7 => 'Item',
    ];

    protected $table = "categories";
    public $hidden = ['created_at','deleted_at','updated_at'];

    protected $fillable = ['name','icon','image','status','description'];

    public function getIconAttribute($icon){

        return get_uploaded_image_url( $icon, 'category_image_upload_dir', 'placeholder.png' );
        
    }
    public function getImageAttribute($image)
    {
        return get_uploaded_image_url($image, 'category_image_upload_dir', 'placeholder.png');
    }

    public function companies()
    {
        return $this->belongsToMany(Company::class, 'company_categories');
    }

    public function booking()
    {
        return $this->hasMany(Booking::class);
    }
}
