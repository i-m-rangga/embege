<?php

declare(strict_types=1);

namespace App\Modules\Inventaris\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Core\Services\SeoService;
use App\Modules\Inventaris\Services\InventarisService;
use Illuminate\View\View;

class InventarisController extends Controller
{
    public function __construct(private InventarisService $service) {}

    public function index(): View
    {
        SeoService::set(
            'Inventaris — MBG',
            'Monitoring stok bahan baku dapur program Makan Bergizi Gratis secara real-time.'
        );

        return view('modules.inventaris.index', [
            'items' => $this->service->all(),
            'stats' => $this->service->stats(),
        ]);
    }
}
