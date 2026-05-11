<?php

declare(strict_types=1);

namespace App\Modules\Menu\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Core\Services\SeoService;
use App\Modules\Menu\Services\MenuService;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function __construct(private MenuService $service) {}

    public function index(): View
    {
        SeoService::set(
            'Menu & Gizi — MBG',
            'Daftar menu bergizi seimbang program Makan Bergizi Gratis. Lihat informasi kalori, protein, dan nutrisi.'
        );

        return view('modules.menu.index', [
            'stats' => $this->service->stats(),
        ]);
    }

    public function show(int $id): View
    {
        $item = $this->service->find($id);

        SeoService::set(
            "{$item->name} — Menu MBG",
            "Informasi nutrisi lengkap {$item->name}: {$item->calories} kkal, {$item->protein}g protein."
        );

        return view('modules.menu.show', [
            'item' => $item,
        ]);
    }
}
