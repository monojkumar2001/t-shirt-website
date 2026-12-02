<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class VitrineSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('data/vitrine-items.json');
        $items = json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);

        $categoryNames = [
            'clothing' => 'Clothing',
            'footwear' => 'Footwear',
            'accessories' => 'Accessories',
            'posters' => 'Posters',
            'bags' => 'Bags',
            'caps' => 'Caps',
        ];

        $categories = [];
        $sort = 0;
        foreach (collect($items)->pluck('cat')->unique()->values() as $slug) {
            $categories[$slug] = Category::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $categoryNames[$slug] ?? Str::title($slug),
                    'sort_order' => $sort++,
                ]
            );
        }

        ProductVariant::query()->delete();
        Product::query()->delete();

        foreach ($items as $index => $item) {
            $filename = basename((string) $item['image']);
            $priceLabel = (string) ($item['product']['price'] ?? '$0.00');
            $priceCents = (int) round((float) preg_replace('/[^0-9.]/', '', $priceLabel) * 100);

            $baseSlug = Str::slug($item['title']);
            $slug = $baseSlug;
            $n = 2;
            while (Product::query()->where('slug', $slug)->exists()) {
                $slug = $baseSlug.'-'.$n;
                $n++;
            }

            $product = Product::query()->create([
                'category_id' => $categories[$item['cat']]->id,
                'slug' => $slug,
                'title' => $item['title'],
                'kind' => $item['kind'] ?? null,
                'description' => null,
                'price_cents' => $priceCents,
                'currency' => 'INR',
                'cutout_path' => '/cutouts/'.$filename,
                'cutout_width' => (int) ($item['px'][0] ?? 600),
                'cutout_height' => (int) ($item['px'][1] ?? 900),
                'is_active' => true,
                'show_in_vitrine' => true,
                'sort_order' => $index,
            ]);

            foreach ($item['product']['variants'] ?? [] as $variant) {
                $variantPrice = (string) ($variant['price'] ?? $priceLabel);
                $variantCents = (int) round((float) preg_replace('/[^0-9.]/', '', $variantPrice) * 100);

                ProductVariant::query()->create([
                    'product_id' => $product->id,
                    'sku' => strtoupper($slug.'-'.implode('-', $variant['options'] ?? [])),
                    'options' => $variant['options'] ?? [],
                    'price_cents' => $variantCents,
                    'available' => (bool) ($variant['available'] ?? true),
                    'stock' => null,
                ]);
            }
        }
    }
}
