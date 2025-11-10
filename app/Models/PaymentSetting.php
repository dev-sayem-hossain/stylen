<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentSetting extends Model
{
    protected $fillable = [
        'cod',
        'bkash',
        'nagad',
        'delivery_fee_inside_dhaka_status',
        'delivery_fee_outside_dhaka_status',
        'delivery_fee_dhaka_sub_urban_status',
        'delivery_fee_dhaka_sub_urban',
        'delivery_fee_inside_dhaka',
        'delivery_fee_outside_dhaka',
    ];
}
