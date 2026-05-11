<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class RecipeSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        // Resep 1: Nasi Merah Organik
        $recipeId1 = DB::table('recipes')->insertGetId([
            'name'         => 'Nasi Merah Organik Kukus',
            'time_minutes' => 45,
            'servings'     => 50,
            'description'  => 'Resep nasi merah organik untuk 50 porsi dengan teknik kukus agar nutrisi tetap terjaga.',
            'created_at'   => $now,
            'updated_at'   => $now,
        ]);

        DB::table('recipe_ingredients')->insert([
            ['recipe_id' => $recipeId1, 'name' => 'Beras merah organik 10 kg', 'order' => 1],
            ['recipe_id' => $recipeId1, 'name' => 'Air bersih 15 liter', 'order' => 2],
            ['recipe_id' => $recipeId1, 'name' => 'Garam halus 3 sdm', 'order' => 3],
            ['recipe_id' => $recipeId1, 'name' => 'Daun pandan 10 lembar', 'order' => 4],
        ]);

        DB::table('recipe_steps')->insert([
            ['recipe_id' => $recipeId1, 'instruction' => 'Cuci beras merah hingga air cucian jernih, rendam selama 30 menit.', 'order' => 1],
            ['recipe_id' => $recipeId1, 'instruction' => 'Tiriskan beras, masukkan ke dalam dandang kukusan besar.', 'order' => 2],
            ['recipe_id' => $recipeId1, 'instruction' => 'Tambahkan daun pandan dan garam, aduk rata.', 'order' => 3],
            ['recipe_id' => $recipeId1, 'instruction' => 'Kukus selama 35-40 menit hingga nasi merah matang sempurna.', 'order' => 4],
            ['recipe_id' => $recipeId1, 'instruction' => 'Aduk nasi setiap 15 menit agar matang merata. Sajikan hangat.', 'order' => 5],
        ]);

        // Resep 2: Ayam Bakar Bumbu Rujak
        $recipeId2 = DB::table('recipes')->insertGetId([
            'name'         => 'Ayam Bakar Bumbu Rujak',
            'time_minutes' => 90,
            'servings'     => 50,
            'description'  => 'Ayam kampung bakar dengan bumbu rujak pedas manis khas Nusantara, cocok untuk menu protein utama.',
            'created_at'   => $now,
            'updated_at'   => $now,
        ]);

        DB::table('recipe_ingredients')->insert([
            ['recipe_id' => $recipeId2, 'name' => 'Ayam kampung potong 25 ekor', 'order' => 1],
            ['recipe_id' => $recipeId2, 'name' => 'Cabai merah besar 500 g', 'order' => 2],
            ['recipe_id' => $recipeId2, 'name' => 'Bawang merah 300 g', 'order' => 3],
            ['recipe_id' => $recipeId2, 'name' => 'Bawang putih 150 g', 'order' => 4],
            ['recipe_id' => $recipeId2, 'name' => 'Gula merah 200 g', 'order' => 5],
            ['recipe_id' => $recipeId2, 'name' => 'Kecap manis 250 ml', 'order' => 6],
            ['recipe_id' => $recipeId2, 'name' => 'Asam jawa 50 g', 'order' => 7],
            ['recipe_id' => $recipeId2, 'name' => 'Garam, terasi, minyak goreng secukupnya', 'order' => 8],
        ]);

        DB::table('recipe_steps')->insert([
            ['recipe_id' => $recipeId2, 'instruction' => 'Haluskan bumbu rujak: cabai, bawang merah, bawang putih, gula merah, asam jawa, terasi, dan garam.', 'order' => 1],
            ['recipe_id' => $recipeId2, 'instruction' => 'Tumis bumbu halus hingga harum, tambahkan kecap manis, aduk rata.', 'order' => 2],
            ['recipe_id' => $recipeId2, 'instruction' => 'Lumuri ayam dengan bumbu rujak, diamkan minimal 30 menit.', 'order' => 3],
            ['recipe_id' => $recipeId2, 'instruction' => 'Panggang ayam di atas bara api sedang selama 20-25 menit per sisi.', 'order' => 4],
            ['recipe_id' => $recipeId2, 'instruction' => 'Olesi sisa bumbu selama memanggang. Sajikan dengan sambal dan lalapan.', 'order' => 5],
        ]);

        // Resep 3: Sayur Bayam Jagung
        $recipeId3 = DB::table('recipes')->insertGetId([
            'name'         => 'Sayur Bayam Jagung Bening',
            'time_minutes' => 25,
            'servings'     => 50,
            'description'  => 'Sayur bening bayam dan jagung manis yang segar, kaya zat besi dan vitamin.',
            'created_at'   => $now,
            'updated_at'   => $now,
        ]);

        DB::table('recipe_ingredients')->insert([
            ['recipe_id' => $recipeId3, 'name' => 'Bayam segar 5 kg', 'order' => 1],
            ['recipe_id' => $recipeId3, 'name' => 'Jagung manis 20 tongkol', 'order' => 2],
            ['recipe_id' => $recipeId3, 'name' => 'Bawang merah 200 g', 'order' => 3],
            ['recipe_id' => $recipeId3, 'name' => 'Air kaldu ayam 20 liter', 'order' => 4],
            ['recipe_id' => $recipeId3, 'name' => 'Garam dan gula secukupnya', 'order' => 5],
            ['recipe_id' => $recipeId3, 'name' => 'Daun salam 10 lembar', 'order' => 6],
        ]);

        DB::table('recipe_steps')->insert([
            ['recipe_id' => $recipeId3, 'instruction' => 'Pipil jagung manis, iris bawang merah tipis.', 'order' => 1],
            ['recipe_id' => $recipeId3, 'instruction' => 'Didihkan air kaldu, masukkan jagung pipil dan daun salam. Masak 10 menit.', 'order' => 2],
            ['recipe_id' => $recipeId3, 'instruction' => 'Tambahkan bawang merah, garam, dan gula. Aduk rata.', 'order' => 3],
            ['recipe_id' => $recipeId3, 'instruction' => 'Masukkan bayam segar, masak 2-3 menit saja agar tidak layu berlebihan.', 'order' => 4],
            ['recipe_id' => $recipeId3, 'instruction' => 'Koreksi rasa, angkat dan sajikan hangat.', 'order' => 5],
        ]);

        // Resep 4: Tempe Goreng Tepung
        $recipeId4 = DB::table('recipes')->insertGetId([
            'name'         => 'Tempe Goreng Tepung Renyah',
            'time_minutes' => 35,
            'servings'     => 50,
            'description'  => 'Tempe goreng tepung renyah yang kaya protein nabati, favorit anak-anak.',
            'created_at'   => $now,
            'updated_at'   => $now,
        ]);

        DB::table('recipe_ingredients')->insert([
            ['recipe_id' => $recipeId4, 'name' => 'Tempe segar 8 kg', 'order' => 1],
            ['recipe_id' => $recipeId4, 'name' => 'Tepung terigu 2 kg', 'order' => 2],
            ['recipe_id' => $recipeId4, 'name' => 'Tepung beras 500 g', 'order' => 3],
            ['recipe_id' => $recipeId4, 'name' => 'Bawang putih bubuk 50 g', 'order' => 4],
            ['recipe_id' => $recipeId4, 'name' => 'Ketumbar bubuk 30 g', 'order' => 5],
            ['recipe_id' => $recipeId4, 'name' => 'Garam, kunyit bubuk secukupnya', 'order' => 6],
            ['recipe_id' => $recipeId4, 'name' => 'Minyak goreng 5 liter', 'order' => 7],
        ]);

        DB::table('recipe_steps')->insert([
            ['recipe_id' => $recipeId4, 'instruction' => 'Iris tempe tipis-tipis (ketebalan 0.5 cm), beri sedikit garam.', 'order' => 1],
            ['recipe_id' => $recipeId4, 'instruction' => 'Campur tepung terigu, tepung beras, bawang putih bubuk, ketumbar, kunyit, dan garam.', 'order' => 2],
            ['recipe_id' => $recipeId4, 'instruction' => 'Tambahkan air sedikit demi sedikit hingga adonan tepung kental.', 'order' => 3],
            ['recipe_id' => $recipeId4, 'instruction' => 'Celupkan irisan tempe ke dalam adonan tepung, goreng dalam minyak panas.', 'order' => 4],
            ['recipe_id' => $recipeId4, 'instruction' => 'Goreng hingga kuning keemasan, angkat dan tiriskan. Sajikan renyah.', 'order' => 5],
        ]);
    }
}
