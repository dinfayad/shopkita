<?php

namespace Database\Seeders;

use App\Models\User;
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
        User::factory()->create([
            'name' => 'Admin ShopKita',
            'email' => 'admin@shopkita.com',
            'password' => bcrypt('admin1234'),
            'is_admin' => true,
        ]);

        $this->call(ProductSeeder::class);
    }
}
