<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookingVehicleRecovery extends Model
{
    use HasFactory;

    protected $with = ['vehicleType', 'vehicleModel'];

    public function booking(){
        return $this->BelongsTo(Booking::class);
    }

    public function vehicleType()
    {
        return $this->belongsTo(VehicleType::class, 'vehicle_type');
    }

    /**
     * Get the vehicle model associated with the relocation.
     */
    public function vehicleModel()
    {
        return $this->belongsTo(VehicleModel::class, 'vehicle_model');
    }
}
