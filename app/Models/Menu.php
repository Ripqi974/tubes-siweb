<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $fillable = [
        'name',
        'description',
        'image',
        'price',
        'category_id'
    ];

    // Relasi: menu milik 1 category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relasi: many-to-many ke promo
    public function promos()
    {
        return $this->belongsToMany(Promo::class, 'menu_promo');
    }
}