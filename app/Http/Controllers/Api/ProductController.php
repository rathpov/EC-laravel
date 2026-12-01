<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Models\Product; // ហៅ Model ផលិតផលរបស់អ្នក
use App\Http\Controllers\Controller;

class ProductController extends Controller
{
    public function search(Request $request)
    {
        $keyword = $request->input('query'); // យកតម្លៃដែលអ្នកប្រើប្រាស់វាយបញ្ចូល

        // ស្វែងរកផលិតផលតាមឈ្មោះ (name) ឬ category
        $products = Product::where('name', 'LIKE', "%{$keyword}%")
                           ->orWhere('category', 'LIKE', "%{$keyword}%")
                           ->get();

        return response()->json([
            'status' => true,
            'message' => 'Search results retrieved successfully',
            'data' => $products
        ], 200);
    }
}
