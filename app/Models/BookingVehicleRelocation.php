<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BookingVehicleRelocation extends Model
{
    use HasFactory;

    /**
     * The relationships that should always be loaded.
     *
     * @var array
     */
    protected $with = ['vehicleType', 'vehicleModel'];

    /**
     * Get the booking that owns the relocation.
     */
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    /**
     * Get the vehicle type associated with the relocation.
     */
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

