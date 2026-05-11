<?php

declare(strict_types=1);

namespace App\Modules\Chat\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Chat\Services\ChatService;
use App\Modules\Core\Services\SeoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ChatController extends Controller
{
    public function __construct(private ChatService $service) {}

    /**
     * Tampilkan halaman chat.
     */
    public function index(): View
    {
        SeoService::set(
            'Asisten MBG — Chat AI',
            'Tanyakan apa saja seputar program Makan Bergizi Gratis kepada asisten AI kami.'
        );

        return view('modules.chat.index');
    }

    /**
     * Kirim pesan ke AI dan terima respons.
     */
    public function send(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'messages'          => 'required|array|min:1',
            'messages.*.role'   => 'required|in:user,model',
            'messages.*.text'   => 'required|string|max:4000',
        ]);

        $reply = $this->service->sendMessage($validated['messages']);

        return response()->json([
            'success' => true,
            'reply'   => $reply,
        ]);
    }
}
