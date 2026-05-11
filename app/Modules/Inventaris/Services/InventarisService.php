<?php

declare(strict_types=1);

namespace App\Modules\Inventaris\Services;

use App\Modules\Inventaris\Models\InventoryItem;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;

class InventarisService
{
    /**
     * Semua inventory items.
     */
    public function all(): Collection
    {
        return InventoryItem::orderBy('name')->get();
    }

    /**
     * Distribusi kategori inventaris (persentase per kategori).
     */
    public function categoryDistribution(): array
    {
        return Cache::remember('inventaris.category_dist', 21600, function () {
            $items = InventoryItem::where('status', '!=', 'discontinued')->get();
            $total = $items->count();

            if ($total === 0) return [];

            return $items->groupBy('category')
                ->map(fn ($group) => round(($group->count() / $total) * 100, 1))
                ->sortDesc()
                ->toArray();
        });
    }

    /**
     * Statistik inventaris.
     */
    public function stats(): array
    {
        $items = InventoryItem::all();
        return [
            'total_sku'    => $items->count(),
            'needs_reorder'=> $items->filter(fn ($i) => $i->isLowStock())->count(),
            'total_stock'  => $items->sum('stock'),
        ];
    }
}
