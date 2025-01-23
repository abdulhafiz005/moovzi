<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactUsRequest extends Model
{
    use HasFactory;

    // Define the table associated with the model
    protected $table = 'contact_us_requests';

    // Define the fillable attributes (which can be mass assigned)
    protected $fillable = [
        'name',
        'email',
        'phone',
        'subject',
        'message',
    ];
}
