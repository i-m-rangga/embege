<?php

declare(strict_types=1);

namespace App\Modules\Resep\Services;

use App\Modules\Resep\Models\Recipe;
use Illuminate\Database\Eloquent\Collection;

class ResepService
{
    /**
     * Semua resep dengan relasi bahan & langkah.
     */
    public function all(): Collection
    {
        return Recipe::with(['ingredients', 'steps'])
            ->orderByDesc('created_at')
            ->get();
    }

    /**
     * Detail resep berdasarkan ID.
     */
    public function find(int $id): Recipe
    {
        return Recipe::with(['ingredients', 'steps'])->findOrFail($id);
    }
}
