<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Response extends Model
{
    protected $fillable = [
        'name',
        'favorite_menu',
        'suggested_menu',
        'feedback',
        'rating'
    ];
}