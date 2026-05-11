<?php

declare(strict_types=1);

namespace App\Modules\Dashboard\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Core\Services\SeoService;
use App\Modules\Dashboard\Services\DashboardService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private DashboardService $service) {}

    public function index(): View
    {
        SeoService::set(
            'Dashboard — MBG',
            'Dashboard dampak program Makan Bergizi Gratis: statistik sekolah, siswa, dan porsi tersaji.'
        );

        return view('modules.dashboard.index', [
            'kpi'          => $this->service->kpiSummary(),
            'weekly'       => $this->service->weeklyPortions(),
            'distribution' => $this->service->categoryDistribution(),
        ]);
    }
}
