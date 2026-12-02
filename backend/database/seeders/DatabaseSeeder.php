<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@vitrine.test',
            'password' => 'password',
        ]);

        Setting::putValue('theme', Setting::themeDefaults());

        $this->call(CatalogOptionsSeeder::class);
        $this->call(VitrineSeeder::class);
    }
}
