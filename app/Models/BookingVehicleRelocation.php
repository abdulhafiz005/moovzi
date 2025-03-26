<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookingVehicleRelocation extends Model
{
    use HasFactory;

    public function booking(){
        return $this->BelongsTo(Booking::class);
    }
    public function vehicleType()
    {
        return $this->belongsTo(VehicleType::class, 'vehicle_type');
    }

    // Define the relationship with VehicleModel
    public function vehicleModel()
    {
        return $this->belongsTo(VehicleModel::class, 'vehicle_model');
    }
}
