<?php

declare(strict_types=1);

namespace App\Modules\Kontak\Services;

use App\Modules\Kontak\Models\ContactMessage;

class KontakService
{
    /**
     * Simpan pesan kontak baru.
     */
    public function store(array $data): ContactMessage
    {
        return ContactMessage::create([
            'name'         => $data['name'],
            'email'        => $data['email'],
            'organization' => $data['organization'] ?? null,
            'type'         => $data['type'] ?? 'other',
            'message'      => $data['message'],
            'status'       => 'new',
        ]);
    }
}
