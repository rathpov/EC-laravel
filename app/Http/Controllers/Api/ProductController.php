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

    public function search(Request $request)
    {
        $keyword = mb_strtolower(trim((string) $request->input('query', '')));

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
    }
}

