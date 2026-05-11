<?php

declare(strict_types=1);

namespace App\Modules\Menu\Services;

use App\Modules\Menu\Models\MenuItem;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;

class MenuService
{
    /**
     * Ambil preview menu untuk beranda (cached 1 jam).
     */
    public function preview(int $limit = 3): Collection
    {
        return Cache::remember('menu.preview', 3600, function () use ($limit) {
            return MenuItem::active()
                ->orderByDesc('created_at')
                ->limit($limit)
                ->get();
        });
    }

    /**
     * Statistik menu: total aktif, rata-rata kalori.
     */
    public function stats(): array
    {
        return Cache::remember('menu.stats', 1800, function () {
            $items = MenuItem::active()->get();
            return [
                'total'    => $items->count(),
                'avg_cal'  => round($items->avg('calories'), 0),
                'avg_prot' => round($items->avg('protein'), 1),
            ];
        });
    }

    /**
     * Semua menu items (untuk halaman menu).
     */
    public function all(): Collection
    {
        return MenuItem::active()->orderByDesc('created_at')->get();
    }

    /**
     * Cari menu item berdasarkan ID.
     */
    public function find(int $id): ?MenuItem
    {
        return MenuItem::findOrFail($id);
    }
}
