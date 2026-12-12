<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Kreait\Firebase\Contract\Database;

class CategoryController extends Controller
{
    public function __construct(private Database $database)
    {
    }

    public function show($id)
    {
        try {
            $category = $this->database->getReference("categories/{$id}")->getValue();

            if (!is_array($category)) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Category not found',
                ], 404);
            }

            $category['id'] = $category['id'] ?? $id;

            $rawProducts = $this->database->getReference('products')->getValue() ?? [];
            $products = [];

            if (is_array($rawProducts)) {
                foreach ($rawProducts as $key => $item) {
                    if (!is_array($item)) {
                        continue;
                    }

                    $productCategoryId = (string) ($item['category_id'] ?? '');
                    if ($productCategoryId === (string) $id) {
                        $products[] = array_merge([
                            'id' => $item['id'] ?? $key,
                        ], $item);
                    }
                }
            }

            $category['products'] = $products;

            return response()->json([
                'status'  => true,
                'message' => 'Products retrieved successfully by category',
                'data'    => $category,
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Failed to load category: ' . $e->getMessage(),
            ], 500);
        }
    }
}