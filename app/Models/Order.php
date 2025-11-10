<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'invoice_no',
        'name',
        'phone',
        'email',
        'address',
        'shipping_charge',
        'payment_method',
        'subtotal',
        'total',
        'delivery_status',
        'payment_status',
        'ip_address',
        'order_note',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
    public function firstImage()
    {
        return $this->hasOne(ProductImage::class)->oldest();
    }
}
