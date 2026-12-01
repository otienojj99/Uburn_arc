<?php

namespace Database\Seeders;

use App\Models\User;
use Database\Seeders\CategorySeeder;
use Database\Seeders\HighTopProductSeeder;
use Database\Seeders\MidTopProductSeeder;
use Database\Seeders\ProductSeeder;
use Database\Seeders\RemainingSneakersSeeder;
use Database\Seeders\SuperAdminSeeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $this->call([
            SuperAdminSeeder::class,
            CategorySeeder::class,
            ProductSeeder::class,
            HighTopProductSeeder::class,
            MidTopProductSeeder::class,
            RemainingSneakersSeeder::class,
        ]);
    }
}
