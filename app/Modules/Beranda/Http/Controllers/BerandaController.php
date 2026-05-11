<?php

declare(strict_types=1);

namespace App\Modules\Beranda\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Core\Services\SeoService;
use App\Modules\Dashboard\Services\DashboardService;
use App\Modules\Menu\Services\MenuService;
use Illuminate\View\View;

class BerandaController extends Controller
{
    public function __construct(
        private MenuService $menuService,
        private DashboardService $dashboardService,
    ) {}

    public function index(): View
    {
        SeoService::set(
            'MBG Insights Hub — Makan Bergizi Gratis',
            'Platform informasi program Makan Bergizi Gratis. Lihat menu, resep, dan dampak program untuk gizi anak Indonesia.'
        );

        return view('modules.beranda.index', [
            'menuPreview' => $this->menuService->preview(3),
            'stats'       => $this->dashboardService->latestStats(),
        ]);
    }
}
