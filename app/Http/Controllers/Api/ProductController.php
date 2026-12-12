<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Kreait\Firebase\Contract\Database;

class ProductController extends Controller
{
    public function __construct(private Database $database)
    {
    }

    public function index(Request $request)
    {
        try {
            $rawProducts = $this->database->getReference('products')->getValue() ?? [];
            if (!is_array($rawProducts)) {
                $rawProducts = [];
            }

            $categoryId   = trim((string) $request->query('category_id', ''));
            $categoryName = mb_strtolower(trim((string) $request->query('category', '')));

            $products = [];

            foreach ($rawProducts as $key => $item) {
                if (!is_array($item)) {
                    continue;
                }

                $product = array_merge([
                    'id' => $item['id'] ?? $key,
                ], $item);

                if ($categoryId !== '') {
                    $itemCatId = (string) ($product['category_id'] ?? '');
                    if ($itemCatId !== $categoryId) {
                        continue;
                    }
                }

                if ($categoryName !== '') {
                    $itemCat = mb_strtolower((string) ($product['category'] ?? ''));
                    if ($itemCat !== $categoryName) {
                        continue;
                    }
                }

                $products[] = $product;
            }

            return response()->json([
                'status'  => true,
                'message' => 'Products retrieved successfully',
                'data'    => $products,
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Failed to load products: ' . $e->getMessage(),
                'data'    => [],
            ], 500);
        }
    }

    public function search(Request $request)
    {
        try {
            $keyword = mb_strtolower(trim((string) $request->input('query', $request->query('q', ''))));

            $rawProducts = $this->database->getReference('products')->getValue() ?? [];
            if (!is_array($rawProducts)) {
                $rawProducts = [];
            }

            $results = [];

            foreach ($rawProducts as $key => $item) {
                if (!is_array($item)) {
                    continue;
                }

                $name     = (string) ($item['name'] ?? '');
                $category = (string) ($item['category'] ?? '');

                $matches = $keyword === ''
                    || mb_strpos(mb_strtolower($name), $keyword) !== false
                    || mb_strpos(mb_strtolower($category), $keyword) !== false;

                if ($matches) {
                    $results[] = array_merge([
                        'id' => $item['id'] ?? $key,
                    ], $item);
                }
            }

            return response()->json([
                'status'  => true,
                'message' => 'Search results retrieved successfully',
                'data'    => $results,
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Search failed: ' . $e->getMessage(),
                'data'    => [],
            ], 500);
        }
    }
}