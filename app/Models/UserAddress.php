<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserAddress extends Model
{
    use HasFactory;
    protected $table = "user_address";
    public static function get_address_list($user_id)
    {

        $list = UserAddress::where(['status' => 1, 'user_id' => $user_id])->orderBy('is_default','desc')->orderBy('id', 'DESC')->get();

        return $list->count() ? convert_all_elements_to_string($list) : [];
    }
    public static function get_address_details($address_id)
    {
        $adress = UserAddress::where(['user_address.id' => $address_id])->first();
        return $adress;//convert_all_elements_to_string($adress);
    }

    public static function get_user_default_address($userid)
    {

        $adress = UserAddress::where(['status' => 1, 'user_id' => $userid])->where('is_default', 1)->first();
        if (!$adress) {
            $adress = UserAddress::where(['status' => 1, 'user_id' => $userid])->orderBy('id', 'DESC')->first();
        }

        return $adress ?? new UserAddress();
    }

}
