<?php

declare(strict_types=1);

namespace App\Modules\Kontak\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Core\Services\SeoService;
use App\Modules\Kontak\Services\KontakService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KontakController extends Controller
{
    public function __construct(private KontakService $service) {}

    public function index(): View
    {
        SeoService::set(
            'Kontak & Kemitraan — MBG',
            'Hubungi tim MBG untuk informasi kemitraan, suplai bahan, atau pertanyaan seputar program.'
        );

        return view('modules.kontak.index');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:100',
            'email'        => 'required|email|max:150',
            'organization' => 'nullable|string|max:150',
            'type'         => 'nullable|in:school,supplier,other',
            'message'      => 'required|string|min:10|max:2000',
        ]);

        $this->service->store($validated);

        return redirect()->back()->with('success', 'Terima kasih, pesan Anda diterima. Tim kami akan segera menghubungi.');
    }
}
