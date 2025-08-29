<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';

    protected $casts = [
        'ingredients' => 'array',
    ];

    protected $fillable = [
        'name',
        'unitPrice',
        'ingredients',
        'soldOut',
        'imageUrl',
    ];
}
