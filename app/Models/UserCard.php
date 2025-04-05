<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserCard extends Model
{
    use HasFactory;
    protected $fillable = [
        'stripe_customer_id',
        'card_number',
        'user_id',
        'is_default'
    ];


    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }
}
