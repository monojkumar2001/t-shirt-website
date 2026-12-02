<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Color;
use App\Models\Size;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CatalogOptionsSeeder extends Seeder
{
    public function run(): void
    {
        $brands = ['VibesVeste', 'Nike', 'Adidas', 'Puma', 'Levi\'s', 'H&M', 'Zara', 'Uniqlo'];

        foreach ($brands as $index => $name) {
            Brand::query()->updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'sort_order' => $index],
            );
        }

        $colors = [
            ['name' => 'Black', 'hex_code' => '#000000'],
            ['name' => 'White', 'hex_code' => '#FFFFFF'],
            ['name' => 'Red', 'hex_code' => '#E53935'],
            ['name' => 'Blue', 'hex_code' => '#1E88E5'],
            ['name' => 'Navy', 'hex_code' => '#1A237E'],
            ['name' => 'Green', 'hex_code' => '#43A047'],
            ['name' => 'Olive', 'hex_code' => '#808000'],
            ['name' => 'Grey', 'hex_code' => '#9E9E9E'],
            ['name' => 'Yellow', 'hex_code' => '#FDD835'],
            ['name' => 'Pink', 'hex_code' => '#EC407A'],
        ];

        foreach ($colors as $index => $color) {
            Color::query()->updateOrCreate(
                ['slug' => Str::slug($color['name'])],
                ['name' => $color['name'], 'hex_code' => $color['hex_code'], 'sort_order' => $index],
            );
        }

        $sizes = ['XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL'];

        foreach ($sizes as $index => $name) {
            Size::query()->updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'sort_order' => $index],
            );
        }
    }
}
