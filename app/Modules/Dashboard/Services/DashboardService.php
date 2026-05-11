<?php

declare(strict_types=1);

namespace App\Modules\Dashboard\Services;

use App\Modules\Dashboard\Models\ProgramStat;
use App\Modules\Inventaris\Models\InventoryItem;
use App\Modules\Menu\Models\MenuItem;
use Illuminate\Support\Facades\Cache;

class DashboardService
{
    /**
     * Porsi tersaji 7 hari terakhir (untuk chart).
     *
     * @return array<int, int> 7 angka portions_today
     */
    public function weeklyPortions(): array
    {
        return Cache::remember('dashboard.weekly', 3600, function () {
            $stats = ProgramStat::orderBy('recorded_date')
                ->limit(7)
                ->pluck('portions_today')
                ->toArray();

            // Pad to 7 if less
            return array_pad($stats, 7, 0);
        });
    }

    /**
     * KPI summary: schools, students, stock total, rata-rata kalori.
     */
    public function kpiSummary(): array
    {
        return Cache::remember('dashboard.kpi', 3600, function () {
            $latestStat = ProgramStat::orderByDesc('recorded_date')->first();

            return [
                'schools'   => $latestStat?->schools ?? 0,
                'students'  => $latestStat?->students_per_day ?? 0,
                'stock'     => (int) InventoryItem::where('status', 'active')->sum('stock'),
                'avg_cal'   => (int) round((float) (MenuItem::active()->avg('calories') ?? 0)),
            ];
        });
    }

    /**
     * Data statistik terbaru (untuk beranda).
     */
    public function latestStats(): array
    {
        return Cache::remember('dashboard.latest', 3600, function () {
            $stat = ProgramStat::orderByDesc('recorded_date')->first();

            return [
                'schools'         => $stat?->schools ?? 0,
                'students_per_day'=> $stat?->students_per_day ?? 0,
                'partners'        => $stat?->partners ?? 0,
                'meals_served'    => $stat?->meals_served ?? 0,
            ];
        });
    }

    /**
     * Distribusi kategori inventaris.
     */
    public function categoryDistribution(): array
    {
        return app(\App\Modules\Inventaris\Services\InventarisService::class)
            ->categoryDistribution();
    }
}
