<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin user
        User::factory()->create([
            'name'     => 'Admin MBG',
            'email'    => 'admin@mbg.id',
            'password' => Hash::make('password'),
        ]);

        // Seed semua modul
        $this->call([
            MenuItemSeeder::class,
            RecipeSeeder::class,
            InventorySeeder::class,
            ProgramStatSeeder::class,
        ]);
    }
}
