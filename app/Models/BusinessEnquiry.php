<?php

// app/Models/ReportedArtist.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusinessEnquiry extends Model
{
    use HasFactory;

    protected $table = "business_enquiries";

    protected $fillable = [
        'name',
        'email',
        'phone',
        'subject',
        'message',
        'message',
        'vendor_id'
    ];

    
}
