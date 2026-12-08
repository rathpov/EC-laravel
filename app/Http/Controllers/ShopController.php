<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Kreait\Firebase\Contract\Database;

class ShopController extends Controller
{
    public function __construct(private Database $database)
    {
    }

    public function index(Request $request)
    {
        $rawProducts = $this->database->getReference('products')->getValue() ?? [];
        if (!is_array($rawProducts)) {
            $rawProducts = [];
        }

        $allRows = [];
        foreach ($rawProducts as $key => $item) {
            if (!is_array($item)) {
                continue;
            }

            $status = strtolower((string) ($item['status'] ?? 'active'));
            $stock = (int) ($item['stock'] ?? 0);
            if ($status === 'out_of_stock' || $stock <= 0) {
                continue;
            }

            $row = $item;
            $row['id'] = $item['id'] ?? $key;
            $allRows[] = $this->formatProduct($row);
        }

        // បង្ហាញផលិតផលថ្មីៗនៅខាងលើគេ (បើមាន created_at ឬ order ពី Firebase)
        $allRows = array_reverse($allRows);

        $newArrivals = array_values(array_filter($allRows, function ($item) {
            $target = strtolower((string) ($item['display_target'] ?? ''));
            $badge = strtolower((string) ($item['badge'] ?? ''));
            return in_array($target, ['new_arrivals', 'both'], true) || $badge === 'new';
        }));

        if (empty($newArrivals)) {
            $newArrivals = array_slice($allRows, 0, 8);
        }

        $filteredAllProducts = $this->filterProducts($allRows, $request);

        return view('shop', [
            'newArrivals' => $newArrivals,
            'apiProducts' => $newArrivals,
            'allProducts' => $filteredAllProducts,
        ]);
    }

    private function formatProduct(array $row): array
    {
        $price = is_numeric($row['price'] ?? null) ? (float) $row['price'] : 0.0;
        $oldPriceRaw = $row['old_price'] ?? ($row['oldPrice'] ?? null);
        $oldPrice = (is_numeric($oldPriceRaw) && (float) $oldPriceRaw > $price)
            ? (float) $oldPriceRaw
            : null;

        $badge = $row['badge']
            ?? $row['discount_tag']
            ?? (isset($row['stock']) && (int) $row['stock'] > 0 ? 'In Stock' : 'New');

        return [
            'id'             => $row['id'] ?? null,
            'name'           => $row['name'] ?? $row['title'] ?? 'Product',
            'price'          => $price,
            'old_price'      => $oldPrice,
            'image'          => $row['image'] ?? '',
            'category'       => $row['category'] ?? 'fashion',
            'badge'          => $badge,
            'stock'          => isset($row['stock']) ? (int) $row['stock'] : 0,
            'rating'         => isset($row['rating']) ? (int) round((float) $row['rating']) : 5,
            'reviews'        => isset($row['reviews_count']) ? (int) $row['reviews_count'] : (int) ($row['reviews'] ?? 100),
            'display_target' => $row['display_target'] ?? 'all_products',
        ];
    }

    private function filterProducts(array $products, Request $request): array
    {
        $category = strtolower(trim((string) $request->query('category', '')));
        $search = strtolower(trim((string) $request->query('search', '')));
        $sale = $request->query('sale');

        return array_values(array_filter($products, function ($item) use ($category, $search, $sale) {
            if (!is_array($item)) {
                return false;
            }

            if ($category !== '' && $category !== 'all') {
                $itemCat = strtolower((string) ($item['category'] ?? ''));
                $itemName = strtolower((string) ($item['name'] ?? ''));
                if (!str_contains($itemCat, $category) && !str_contains($itemName, $category)) {
                    return false;
                }
            }

            if ($search !== '') {
                $haystack = strtolower(
                    ($item['name'] ?? '') . ' ' .
                    ($item['category'] ?? '') . ' ' .
                    ($item['badge'] ?? '')
                );
                if (!str_contains($haystack, $search)) {
                    return false;
                }
            }

            if ($sale) {
                $price = is_numeric($item['price'] ?? null) ? (float) $item['price'] : 0;
                $oldPrice = is_numeric($item['old_price'] ?? null) ? (float) $item['old_price'] : 0;
                $badge = strtolower((string) ($item['badge'] ?? ''));
                $hasDiscount = ($oldPrice > $price) || str_contains($badge, '%');
                if (!$hasDiscount) {
                    return false;
                }
            }

            return true;
        }));
    }
}