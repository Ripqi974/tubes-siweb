<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservasi extends Model
{
    protected $fillable = [

        'name',

        'phone',

        'total_people',

        'reservation_date',

        'reservation_time',

        'notes',

        'status'
    ];
}