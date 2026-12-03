<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DeliverySetting;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        // ?detailed=1 returns description/details/SEO per product in one
        // call (used by the llms-full.txt and facebook-catalog feeds, so
        // they don't need one request per product).
        $detailed = $request->boolean('detailed');

        $products = Product::query()
            ->with([
                'category',
                'brand',
                'colors',
                'sizes',
                'variants',
                'details' => fn ($query) => $query->orderBy('sort_order'),
                'images' => fn ($query) => $query->orderBy('sort_order'),
            ])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->map(fn (Product $p) => $this->transform($p, $detailed));

        return response()->json(['data' => $products]);
    }

    public function show(string $slug): JsonResponse
    {
        $product = Product::query()
            ->with([
                'category',
                'brand',
                'colors',
                'sizes',
                'variants',
                'details' => fn ($query) => $query->orderBy('sort_order'),
                'images' => fn ($query) => $query->orderBy('sort_order'),
            ])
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
            'product_code' => $product->product_code,
            'title' => $product->title,
            'kind' => $product->kind,
            'category' => $product->category?->slug,
            'brand' => $product->brand ? [
                'id' => $product->brand->id,
                'name' => $product->brand->name,
                'slug' => $product->brand->slug,
            ] : null,
            'colors' => $product->colors->map(fn ($color) => [
                'id' => $color->id,
                'name' => $color->name,
                'slug' => $color->slug,
                'hex_code' => $color->hex_code,
            ])->values(),
            'sizes' => $product->sizes->map(fn ($size) => [
                'id' => $size->id,
                'name' => $size->name,
                'slug' => $size->slug,
            ])->values(),
            'price' => $product->formattedPrice(),
            'price_cents' => $product->price_cents,
            'old_price' => $product->formattedOldPrice(),
            'old_price_cents' => $product->old_price_cents,
            'stock_quantity' => $product->stock_quantity,
            'sold_count' => $product->sold_count,
            // Same rule as the storefront: any available variant = in
            // stock — and with "Maintain Stock" on, an empty stockroom
            // means sold out even if variants are flagged available.
            'in_stock' => ($product->variants->isEmpty()
                || $product->variants->contains('available', true))
                && DeliverySetting::current()->stockAllows($product),
            'currency' => $product->currency,
            'cutout' => str_starts_with((string) $product->cutout_path, '/')
                ? $product->cutout_path
                : '/'.ltrim((string) $product->cutout_path, '/'),
        ];

        if ($detailed) {
            $data['description'] = $product->description;
            $data['warranty'] = $product->warranty;
            $data['return_policy'] = $product->return_policy;
            $data['whatsapp_number'] = $product->whatsapp_number;
            $data['delivery_time'] = $product->delivery_time;
            $data['details'] = $product->details->map(fn ($detail) => [
                'detail_type' => $detail->detail_type,
                'description' => $detail->description,
            ])->values();
            $data['images'] = $product->images->map(fn ($image) => [
                'path' => str_starts_with((string) $image->path, '/')
                    ? $image->path
                    : '/'.ltrim((string) $image->path, '/'),
                'alt_text' => $image->alt_text,
            ])->values();
            $data['seo'] = [
                'title' => $product->seo_title,
                'description' => $product->seo_description,
                'keywords' => $product->seo_keywords,
            ];
            $data['variants'] = $product->variants;
        }

        return $data;
    }
}
