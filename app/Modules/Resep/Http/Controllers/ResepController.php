<?php

declare(strict_types=1);

namespace App\Modules\Resep\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Core\Services\SeoService;
use App\Modules\Resep\Services\ResepService;
use Illuminate\View\View;

class ResepController extends Controller
{
    public function __construct(private ResepService $service) {}

    public function index(): View
    {
        SeoService::set(
            'Resep Dapur — MBG',
            'Kumpulan resep dapur standar program Makan Bergizi Gratis. Resep skala 50 porsi untuk dapur mitra.'
        );

        return view('modules.resep.index', [
            'recipes' => $this->service->all(),
        ]);
    }

    public function show(int $id): View
    {
        $recipe = $this->service->find($id);

        SeoService::set(
            "{$recipe->name} — Resep MBG",
            "Resep {$recipe->name}: {$recipe->servings} porsi, {$recipe->time_minutes} menit."
        );

        return view('modules.resep.show', [
            'recipe' => $recipe,
        ]);
    }
}
