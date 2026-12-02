<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;

class VitrineController extends Controller
{
    /**
     * Items payload shaped for the Vitrine 3D room (same as preview data-items).
     */
    public function __invoke(): JsonResponse
    {
        $products = Product::query()
            ->with([
                'category',
                'variants',
                'images' => fn ($query) => $query->orderBy('sort_order'),
            ])
            ->where('is_active', true)
            ->where('show_in_vitrine', true)
            ->orderBy('sort_order')
            ->get();

        $items = $products->map(function (Product $product) {
            $price = $product->formattedPrice();
            // Relative /cutouts/... so the Next.js storefront can load textures same-origin (WebGL needs CORS otherwise).
            $imageUrl = str_starts_with((string) $product->cutout_path, '/')
                ? $product->cutout_path
                : '/'.ltrim((string) $product->cutout_path, '/');
            $firstVariant = $product->variants->first();

            $variants = $product->variants->map(function ($variant) use ($price) {
                return [
                    'id' => $variant->id,
                    'options' => $variant->options,
                    'available' => $variant->available,
                    'price' => $variant->price_cents
                        ? Product::formatMoney($variant->price_cents)
                        : $price,
                    'was' => '',
                    'min' => 1,
                    'step' => 1,
                    'max' => 0,
                    'img' => null,
                ];
            })->values();

            $sizes = $product->variants
                ->flatMap(fn ($v) => $v->options)
                ->unique()
                ->values()
                ->all();

            if ($sizes === []) {
                $sizes = ['S', 'M', 'L', 'XL'];
            }

            return [
                'block' => null,
                'cat' => $product->category->slug,
                'title' => $product->title,
                'kind' => $product->kind,
                'swap' => false,
                'image' => $imageUrl,
                'thumb' => $imageUrl,
                'px' => [$product->cutout_width, $product->cutout_height],
                'product' => [
                    'id' => $product->id,
                    'url' => '/products/'.$product->slug,
                    'price' => $price,
                    'options' => ['Size'],
                    'values' => [$sizes],
                    'swatches' => [array_fill(0, count($sizes), null)],
                    'images' => $product->images->isNotEmpty()
                        ? $product->images->map(fn ($image) => [
                            'id' => $image->id,
                            'src' => str_starts_with((string) $image->path, '/')
                                ? $image->path
                                : '/'.ltrim((string) $image->path, '/'),
                            'thumb' => str_starts_with((string) $image->path, '/')
                                ? $image->path
                                : '/'.ltrim((string) $image->path, '/'),
                            'alt' => $image->alt_text ?? $product->title,
                        ])->values()->all()
                        : [[
                            'id' => $product->id,
                            'src' => $imageUrl,
                            'thumb' => $imageUrl,
                            'alt' => $product->title,
                        ]],
                    'description' => $product->description,
                    'single' => false,
                    'plans' => [],
                    'needsPlan' => false,
                    'selected' => $firstVariant?->id,
                    'variants' => $variants,
                ],
            ];
        })->values();

        $theme = Setting::theme();

        return response()->json([
            'brand' => config('app.name', 'vibesveste'),
            'slogan' => 'Made to be worn · since 2026',
            'theme' => $theme,
            'items' => $items,
        ]);
    }
}
