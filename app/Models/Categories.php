<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name'
    ];

    // Relasi: 1 category punya banyak menu
    public function menus()
    {
        return $this->hasMany(Menu::class);
    }
}