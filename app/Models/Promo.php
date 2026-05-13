<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Promo extends Model
{
    protected $fillable = [
        'title',
        'description',
        'image',
        'start_date',
        'end_date'
    ];

    // Relasi: many-to-many ke menu
    public function menus()
    {
        return $this->belongsToMany(Menu::class, 'menu_promo');
    }
}