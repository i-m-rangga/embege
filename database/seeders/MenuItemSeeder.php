<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MenuItemSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        DB::table('menu_items')->insert([
            [
                'name'        => 'Nasi Merah Organik',
                'category'    => 'Menu Utama',
                'calories'    => 380,
                'protein'     => 8.5,
                'fat'         => 2.0,
                'carbs'       => 78.0,
                'fiber'       => 3.5,
                'description' => 'Nasi merah organik dari petani lokal, kaya serat dan mineral. Dimasak dengan teknik kukus untuk menjaga nutrisi.',
                'emoji'       => '🍚',
                'is_active'   => true,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'name'        => 'Ayam Bakar Bumbu Rujak',
                'category'    => 'Menu Utama',
                'calories'    => 450,
                'protein'     => 35.0,
                'fat'         => 18.0,
                'carbs'       => 12.0,
                'fiber'       => 1.0,
                'description' => 'Ayam kampung bakar dengan bumbu rujak khas Nusantara. Tinggi protein untuk pertumbuhan anak.',
                'emoji'       => '🍗',
                'is_active'   => true,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'name'        => 'Ikan Panggang Kecap',
                'category'    => 'Menu Utama',
                'calories'    => 320,
                'protein'     => 28.0,
                'fat'         => 12.0,
                'carbs'       => 8.0,
                'fiber'       => 0.5,
                'description' => 'Ikan segar panggang dengan saus kecap manis, sumber omega-3 dan protein hewani berkualitas.',
                'emoji'       => '🐟',
                'is_active'   => true,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'name'        => 'Tempe Goreng Tepung',
                'category'    => 'Menu Utama',
                'calories'    => 280,
                'protein'     => 20.0,
                'fat'         => 14.0,
                'carbs'       => 18.0,
                'fiber'       => 4.0,
                'description' => 'Tempe pilihan digoreng dengan tepung renyah. Sumber protein nabati terbaik Indonesia.',
                'emoji'       => '🫘',
                'is_active'   => true,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'name'        => 'Sayur Bayam Jagung',
                'category'    => 'Pelengkap',
                'calories'    => 85,
                'protein'     => 4.0,
                'fat'         => 2.0,
                'carbs'       => 12.0,
                'fiber'       => 5.0,
                'description' => 'Sayur bayam segar dengan jagung manis, kaya zat besi dan vitamin A untuk daya tahan tubuh.',
                'emoji'       => '🥬',
                'is_active'   => true,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'name'        => 'Sup Wortel Kentang',
                'category'    => 'Pelengkap',
                'calories'    => 95,
                'protein'     => 3.0,
                'fat'         => 1.5,
                'carbs'       => 18.0,
                'fiber'       => 4.0,
                'description' => 'Sup hangat dengan wortel dan kentang lokal. Kaya vitamin A dan karbohidrat kompleks.',
                'emoji'       => '🥕',
                'is_active'   => true,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'name'        => 'Buah Pisang',
                'category'    => 'Pelengkap',
                'calories'    => 105,
                'protein'     => 1.3,
                'fat'         => 0.4,
                'carbs'       => 27.0,
                'fiber'       => 3.1,
                'description' => 'Pisang segar dari kebun lokal, sumber kalium dan energi alami untuk aktivitas belajar.',
                'emoji'       => '🍌',
                'is_active'   => true,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'name'        => 'Sambal Matah',
                'category'    => 'Pelengkap',
                'calories'    => 45,
                'protein'     => 0.8,
                'fat'         => 3.0,
                'carbs'       => 4.0,
                'fiber'       => 1.2,
                'description' => 'Sambal matah segar khas Bali dengan bawang merah, serai, dan cabai rawit. Pendamping sempurna.',
                'emoji'       => '🌶️',
                'is_active'   => true,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
        ]);
    }
}
