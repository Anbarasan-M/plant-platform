<?php

namespace App\Http\Controllers\API\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::where('status',1)->get();

        return response()->json([
            'success' => true,
            'data' => $categories
        ]);
    }
}