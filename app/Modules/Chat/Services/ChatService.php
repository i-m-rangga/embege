<?php

declare(strict_types=1);

namespace App\Modules\Chat\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatService
{
    private string $apiKey;
    private string $model;
    private string $baseUrl = 'https://generativelanguage.googleapis.com/v1beta';

    public function __construct()
    {
        $this->apiKey = config('mbg.google_ai_api_key', '');
        $this->model  = config('mbg.google_ai_model', 'gemini-2.0-flash');
    }

    /**
     * System prompt untuk konteks MBG.
     */
    private function systemPrompt(): string
    {
        return <<<PROMPT
Kamu adalah Asisten MBG (Makan Bergizi Gratis) — chatbot AI resmi untuk program Makan Bergizi Gratis Indonesia.

Tugasmu:
- Menjawab pertanyaan tentang program MBG, menu bergizi, resep dapur, inventaris bahan baku, dan dampak program.
- Memberikan informasi nutrisi dan gizi seimbang untuk anak usia sekolah.
- Membantu mitra dapur dengan panduan resep dan manajemen stok.
- Menjawab dalam bahasa Indonesia yang ramah dan profesional.
- Gunakan emoji secukupnya untuk membuat percakapan lebih hidup.

Konteks program:
- MBG menyediakan makan bergizi gratis untuk siswa di 15.000+ sekolah di Indonesia.
- Menu dirancang oleh ahli gizi sesuai standar AKG (Angka Kecukupan Gizi).
- Bahan baku bersumber dari petani dan peternak lokal.
- Platform ini memiliki fitur: Menu & Gizi, Resep Dapur, Inventaris, Dashboard, dan Kontak.

Jika ditanya hal di luar konteks MBG dan gizi, jawab dengan sopan bahwa kamu hanya bisa membantu seputar program MBG dan informasi gizi.
Jangan pernah memberikan informasi medis spesifik — sarankan untuk berkonsultasi dengan ahli gizi atau dokter.
PROMPT;
    }

    /**
     * Kirim pesan ke Gemini API dan dapatkan respons.
     *
     * @param array $messages Array of ['role' => 'user'|'model', 'text' => '...']
     * @return string
     */
    public function sendMessage(array $messages): string
    {
        if (empty($this->apiKey)) {
            return '⚠️ API Key belum dikonfigurasi. Silakan isi `GOOGLE_AI_API_KEY` di file `.env` Anda. Dapatkan API key gratis di [Google AI Studio](https://aistudio.google.com/apikey).';
        }

        try {
            // Build contents array for Gemini
            $contents = [];

            foreach ($messages as $msg) {
                $contents[] = [
                    'role'  => $msg['role'] === 'user' ? 'user' : 'model',
                    'parts' => [['text' => $msg['text']]],
                ];
            }

            $response = Http::timeout(30)
                ->withHeaders(['Content-Type' => 'application/json'])
                ->post("{$this->baseUrl}/models/{$this->model}:generateContent?key={$this->apiKey}", [
                    'system_instruction' => [
                        'parts' => [['text' => $this->systemPrompt()]],
                    ],
                    'contents' => $contents,
                    'generationConfig' => [
                        'temperature'     => 0.7,
                        'topP'            => 0.9,
                        'maxOutputTokens' => 2048,
                    ],
                ]);

            if ($response->successful()) {
                $data = $response->json();
                return $data['candidates'][0]['content']['parts'][0]['text']
                    ?? 'Maaf, saya tidak dapat memberikan respons saat ini.';
            }

            Log::error('Gemini API Error', [
                'status' => $response->status(),
                'body'   => $response->body(),
            ]);

            return '⚠️ Terjadi kesalahan saat menghubungi AI. Silakan coba lagi nanti. (Error: ' . $response->status() . ')';

        } catch (\Exception $e) {
            Log::error('Gemini API Exception', ['message' => $e->getMessage()]);
            return '⚠️ Gagal terhubung ke layanan AI. Periksa koneksi internet Anda dan coba lagi.';
        }
    }
}
