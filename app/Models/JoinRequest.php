<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JoinRequest extends Model
{
    protected $fillable = [
        'name', 'company_name', 'contact_number', 'company_description',
    ];
}
