<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [

        'invoice_number',
        'customer_name',
        'customer_email',
        'phone',
        'table_number',
        'total_price',
        'payment_method',
        'status',
        'payment_status'
    ];

    public function items()
    {
        return $this->hasMany(
            OrderItem::class
        );
    }
}