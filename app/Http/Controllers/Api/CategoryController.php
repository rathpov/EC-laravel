<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // បន្ថែម method នេះក្នុង CategoryController.php របស់អ្នក
    public function show($id)
    {
        // ស្វែងរក Category តាម ID រួមទាំងទាញយកផលិតផលប្រចាំ Category นั้นមកជាមួយ (Eager Loading)
        // (បញ្ជាក់៖ ត្រូវធានាថា Model Category មាន Relate ទៅ Product ឈ្មោះ products())
        $category = Category::with('products')->find($id);

        if (!$category) {
            return response()->json([
                'status' => false,
                'message' => 'Category not found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Products retrieved successfully by category',
            'data' => $category
        ], 200);
    }
}
