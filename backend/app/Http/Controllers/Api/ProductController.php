<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\JsonResponse;

class ProductController extends Controller
{
    public function index(): JsonResponse
    {
        $products = Product::query()
            ->with('category')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->map(fn (Product $p) => $this->transform($p));

        return response()->json(['data' => $products]);
    }

    public function show(string $slug): JsonResponse
    {
        $product = Product::query()
            ->with(['category', 'variants'])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        return response()->json(['data' => $this->transform($product, true)]);
    }

    private function transform(Product $product, bool $detailed = false): array
    {
        $data = [
            'id' => $product->id,
            'slug' => $product->slug,
            'title' => $product->title,
            'kind' => $product->kind,
            'category' => $product->category?->slug,
            'price' => $product->formattedPrice(),
            'price_cents' => $product->price_cents,
            'currency' => $product->currency,
            'cutout' => str_starts_with((string) $product->cutout_path, '/')
                ? $product->cutout_path
                : '/'.ltrim((string) $product->cutout_path, '/'),
        ];

        if ($detailed) {
            $data['description'] = $product->description;
            $data['variants'] = $product->variants;
        }

        return $data;
    }
}
