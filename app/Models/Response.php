<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Response extends Model
{
    protected $fillable = [

        'name',

        'email',

        'type',

        'menu_name',

        'message'
    ];
}