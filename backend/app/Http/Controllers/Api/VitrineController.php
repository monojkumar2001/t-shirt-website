<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DeliverySetting;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class VitrineController extends Controller
{
    /**
     * Items payload shaped for the Vitrine 3D room (same as preview data-items).
     * Title, category, brand, sizes and colors all come from the product's
     * own backend data, so the storefront panel stays fully dynamic.
     */
    public function __invoke(): JsonResponse
    {
        // This payload is read on every storefront visit but only changes
        // when catalog/theme data changes; those models forget this key on
        // save/delete (see AppServiceProvider), so prices never go stale.
        $payload = Cache::rememberForever('vitrine.payload', fn (): array => $this->buildPayload());

        return response()->json($payload);
    }

    /**
     * @return array{brand: string, slogan: string, theme: array<string, mixed>, items: mixed}
     */
    private function buildPayload(): array
    {
        $products = Product::query()
            ->with([
                'category',
                'brand',
                'colors',
                'sizes',
                'variants',
                'images' => fn ($query) => $query->orderBy('sort_order'),
            ])
            ->where('is_active', true)
            ->where('show_in_vitrine', true)
            ->orderBy('sort_order')
            ->get();

        $shopSetting = DeliverySetting::current();

        $items = $products->map(function (Product $product) use ($shopSetting) {
            // "Maintain Stock" (Shop Setting): no stock left = sold out in
            // the room, whatever the variant flags say.
            $inStock = ! $shopSetting->maintain_stock || (int) ($product->stock_quantity ?? 0) > 0;
            $price = $product->formattedPrice();
            // Old (compare-at) price shown struck through next to the selling
            // price — only when admin set one higher than the selling price.
            $was = $product->old_price_cents !== null && $product->old_price_cents > $product->price_cents
                ? (string) $product->formattedOldPrice()
                : '';
            // Relative /cutouts/... so the Next.js storefront can load textures same-origin (WebGL needs CORS otherwise).
            $imageUrl = str_starts_with((string) $product->cutout_path, '/')
                ? $product->cutout_path
                : '/'.ltrim((string) $product->cutout_path, '/');
            $firstVariant = $product->variants->first();

            // Admin has no per-variant pricing: the product's selling price is
            // the single source of truth (orders charge it too), so a stale
            // variant price_cents (e.g. from seeding) must never override it.
            $realVariants = $product->variants->map(function ($variant) use ($price, $was, $inStock) {
                return [
                    'id' => $variant->id,
                    'options' => $variant->options,
                    'available' => $variant->available && $inStock,
                    'price' => $price,
                    'was' => $was,
                    'min' => 1,
                    'step' => 1,
                    'max' => 0,
                    'img' => null,
                ];
            })->values();

            // Sizes: the product's own assigned sizes win, otherwise fall back
            // to the sizes its variants already use.
            $variantSizes = $product->variants
                ->flatMap(fn ($v) => $v->options)
                ->unique()
                ->values()
                ->all();

            $sizeNames = $product->sizes->isNotEmpty()
                ? $product->sizes->pluck('name')->values()->all()
                : $variantSizes;

            if ($sizeNames === []) {
                $sizeNames = ['S', 'M', 'L', 'XL'];
            }

            $colorNames = $product->colors->pluck('name')->values()->all();
            $colorHexes = $product->colors->pluck('hex_code')->values()->all();

            $hasOwnOptions = $product->sizes->isNotEmpty() || $product->colors->isNotEmpty();

            if (! $hasOwnOptions) {
                $options = ['Size'];
                $values = [$sizeNames];
                $swatches = [array_fill(0, count($sizeNames), null)];
                $variants = $realVariants;
                $selected = $firstVariant?->id;
            } else {
                // Build Size + Color options from this product's own data, and
                // one selectable variant per size/color combination so the
                // storefront's option picker works for both together.
                $options = [];
                $values = [];
                $swatches = [];

                if ($sizeNames !== []) {
                    $options[] = 'Size';
                    $values[] = $sizeNames;
                    $swatches[] = array_fill(0, count($sizeNames), null);
                }

                if ($colorNames !== []) {
                    $options[] = 'Color';
                    $values[] = $colorNames;
                    $swatches[] = collect($colorHexes)
                        ->map(fn ($hex) => $hex ? ['color' => $hex] : null)
                        ->all();
                }

                $sizeChoices = in_array('Size', $options, true) ? $sizeNames : [null];
                $colorChoices = in_array('Color', $options, true) ? $colorNames : [null];

                $variants = collect();
                $comboIndex = 0;
                foreach ($sizeChoices as $sizeChoice) {
                    foreach ($colorChoices as $colorChoice) {
                        $comboIndex++;
                        $matching = $sizeChoice !== null
                            ? $product->variants->first(fn ($v) => in_array($sizeChoice, $v->options ?? [], true))
                            : $firstVariant;

                        $comboOptions = [];
                        if ($sizeChoice !== null) {
                            $comboOptions[] = $sizeChoice;
                        }
                        if ($colorChoice !== null) {
                            $comboOptions[] = $colorChoice;
                        }

                        $variants->push([
                            'id' => $matching ? ($matching->id * 1000) + $comboIndex : ($product->id * 1000) + $comboIndex,
                            'options' => $comboOptions,
                            'available' => ($matching ? (bool) $matching->available : true) && $inStock,
                            'price' => $price,
                            'was' => $was,
                            'min' => 1,
                            'step' => 1,
                            'max' => 0,
                            'img' => null,
                        ]);
                    }
                }
                $selected = $variants->first()['id'] ?? $firstVariant?->id;
            }

            return [
                'block' => null,
                'cat' => $product->category->slug,
                'category' => $product->category->slug,
                'category_name' => $product->category->name,
                'title' => $product->title,
                'kind' => $product->kind,
                'brand' => $product->brand?->name,
                'swap' => false,
                'image' => $imageUrl,
                'thumb' => $imageUrl,
                'px' => [$product->cutout_width, $product->cutout_height],
                'product' => [
                    'id' => $product->id,
                    'url' => '/products/'.$product->slug,
                    'price' => $price,
                    'was' => $was,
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
                    ])->values()->all(),
                    'sizes' => collect($sizeNames)->map(fn ($name) => ['name' => $name])->values()->all(),
                    'options' => $options,
                    'values' => $values,
                    'swatches' => $swatches,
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
                    // "X sold" display — only sent when the admin enabled
                    // "Show Sold Count" in Shop Setting.
                    'sold_count' => $shopSetting->show_sold_count ? (int) ($product->sold_count ?? 0) : null,
                    'single' => false,
                    'plans' => [],
                    'needsPlan' => false,
                    'selected' => $selected,
                    'variants' => collect($variants)->values()->all(),
                ],
            ];
        })->values();

        $theme = Setting::theme();

        return [
            'brand' => config('app.name', 'vibesveste'),
            'slogan' => 'Made to be worn · since 2026',
            'theme' => $theme,
            // Plain arrays only: the payload is cached via serialize(), and
            // Collection objects come back as __PHP_Incomplete_Class.
            'items' => $items->values()->all(),
        ];
    }
}
