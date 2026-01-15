<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use Database\Seeders\SEOSeeder;
use Illuminate\Database\Seeder;
use Database\Seeders\NewsSeeder;
use Database\Seeders\AboutusSeeder;
use Database\Seeders\ContactSeeder;
use Database\Seeders\CategorySeeder;
use Database\Seeders\ProductsSeeder;
use Database\Seeders\ProjectsSeeder;
use Database\Seeders\ServicesSeeder;
use Illuminate\Support\Facades\Hash;
use Database\Seeders\SubCategorySeeder;
use Database\Seeders\ServiceDetailsSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        User::create([
            'name' => 'admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        $this->call([
            CategorySeeder::class,
            SubCategorySeeder::class,
            ProjectsSeeder::class,
            ServicesSeeder::class,
            // NewsSeeder::class,
            ContactSeeder::class,
            AboutusSeeder::class,
            SEOSeeder::class,
            ProductsSeeder::class,
        ]);
    }
}
