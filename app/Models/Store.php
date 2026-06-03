<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Store extends Model
{
    protected $fillable = [

        'store_name',

        'address',

        'phone',

        'open_hour',

        'maps_link'
    ];
}