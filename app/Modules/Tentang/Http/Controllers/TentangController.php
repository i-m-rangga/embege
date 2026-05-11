<?php

declare(strict_types=1);

namespace App\Modules\Tentang\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Core\Services\SeoService;
use Illuminate\View\View;

class TentangController extends Controller
{
    public function index(): View
    {
        SeoService::set(
            'Tentang Program — MBG',
            'Informasi lengkap tentang program Makan Bergizi Gratis: visi, misi, kebijakan, mitra, dan keberlanjutan.'
        );

        return view('modules.tentang.index');
    }
}
