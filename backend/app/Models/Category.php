<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name_en',
        'name_ta',
        'description_en',
        'description_ta',
        'image',
        'status'
    ];
}