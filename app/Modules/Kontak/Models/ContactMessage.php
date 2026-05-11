<?php

declare(strict_types=1);

namespace App\Modules\Kontak\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model ContactMessage — pesan kontak & kemitraan.
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string|null $organization
 * @property string $type
 * @property string $message
 * @property string $status
 */
class ContactMessage extends Model
{
    protected $table = 'contact_messages';

    protected $fillable = [
        'name',
        'email',
        'organization',
        'type',
        'message',
        'status',
    ];

    /**
     * Scope: pesan baru (belum dibaca).
     */
    public function scopeNew($query)
    {
        return $query->where('status', 'new');
    }

    /**
     * Scope: filter berdasarkan status.
     */
    public function scopeOfStatus($query, string $status)
    {
        return $query->where('status', $status);
    }
}
