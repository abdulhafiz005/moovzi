<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TempUser extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'email',
        'dial_code',
        'phone',
        'phone_verified',
        'active',
        'email_verified',
        'password',
        'email_verified_at',
        'role',
        'first_name',
        'last_name',
        'user_image',
        'user_phone_otp',
        'user_email_otp',
        'user_device_token',
        'user_device_type',
        'user_access_token',
        'firebase_user_key',
        'trade_license',
        'device_cart_id'
    ];
    
    protected $table = 'temp_users';
    protected $primaryKey = 'id';
}
