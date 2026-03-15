<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Category;

class Product extends Model
{
    protected $fillable = [
        'name_en',
        'name_ta',
        'description_en',
        'description_ta',
        'category_id',
        'seller_id',
        'price',
        'stock',
        'type',
        'image',
        'status'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

}