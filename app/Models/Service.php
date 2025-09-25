<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'image', 'details', 'status',
    ];

    public function getIconAttribute($image){

        return get_uploaded_image_url( $image, 'service_image_upload_dir', 'placeholder.png' );
        
    }
}
