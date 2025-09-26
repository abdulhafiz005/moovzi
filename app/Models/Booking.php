<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'collection_address',
        'deliver_address',
        'sender_id',
        'receiver_name',
        'receiver_email',
        'receiver_phone',
        'deligate_id',
        'deligate_details',
        'truck_type_id',
        'quantity',
        'admin_response',
        'qouted_amount',
        'comission_amount',
        'customer_signature',
        'delivery_note',
        'driver_id',
        'status',
        'is_paid',
        'booking_number',
        'invoice_number',
        'total_amount',
        'shipping_method_id',
        'invoice_number'
    ];

    public function customer(){
        return $this->belongsTo(User::class,'sender_id','id');
    }

    public function driver(){
        return $this->belongsTo(User::class,'driver_id','id');
    }

    public function booking_qoutes(){
        return $this->hasMany(BookingQoute::class);
    }

    public function truck_type(){
        return $this->belongsTo(TruckType::class);
    }

    public function booking_charges(){
        return $this->hasMany(BookingAdditionalCharge::class);
    }

    public function booking_status_trackings(){
        return $this->hasMany(BookingStatusTracking::class);
    }

    public function booking_pictures(){
        return $this->hasMany(BookingPicture::class);
    }

    public function booking_home_relocation(){
        return $this->hasOne(BookingHomeRelocation::class);
    }

    public function booking_office_relocation(){
        return $this->hasOne(BookingOfficeRelocation::class);
    }

    public function booking_storage_services(){
        return $this->hasOne(BookingStorageService::class);
    }

    public function booking_vehicle_service(){
        return $this->hasOne(BookingVehicleRelocation::class);
    }

    public function booking_vehicle_recovery(){
        return $this->hasOne(BookingVehicleRecovery::class);
    }

    public function booking_item_delivery(){
        return $this->hasOne(BookingItemDelivery::class);
    }

    

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class,'company_id','user_id');
    }

    public function details()
    {
        return $this->morphTo();
    }

    public function getBookingDetails()
    {
        if ($this->booking_home_relocation) {
            return [
                'date' => $this->booking_home_relocation->move_out_date,
                'area' => $this->booking_home_relocation->area_from,
                'city' => $this->booking_home_relocation->city_from,
            ];
        }

        if ($this->booking_office_relocation) {
            return [
                'date' => $this->booking_office_relocation->move_out_date,
                'area' => $this->booking_office_relocation->area_from,
                'city' => $this->booking_office_relocation->city_from,
            ];
        }

        if ($this->booking_storage_services) {
            return [
                'date' => $this->booking_storage_services->pickup_date,
                'area' => $this->booking_storage_services->area,
                'city' => $this->booking_storage_services->city,
            ];
        }

        if ($this->booking_vehicle_service) {
            return [
                'date' => $this->booking_vehicle_service->pickup_date,
                'area' => $this->booking_vehicle_service->area_from,
                'city' => $this->booking_vehicle_service->city_from,
            ];
        }

        if ($this->booking_vehicle_recovery) {
            return [
                'date' => $this->booking_vehicle_recovery->pickup_date,
                'area' => $this->booking_vehicle_recovery->area_from,
                'city' => $this->booking_vehicle_recovery->city_from,
            ];
        }

        if ($this->booking_item_delivery) {
            return [
                'date' => $this->booking_item_delivery->pickup_date,
                'area' => $this->booking_item_delivery->area_from,
                'city' => $this->booking_item_delivery->city_from,
            ];
        }

        return [
            'date' => '-',
            'area' => '-',
            'city' => '-',
        ];
    }

}
