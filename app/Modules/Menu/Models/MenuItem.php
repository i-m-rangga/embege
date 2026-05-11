<?php

declare(strict_types=1);

namespace App\Modules\Menu\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model MenuItem — representasi item menu MBG.
 *
 * @property int $id
 * @property string $name
 * @property string $category
 * @property int $calories
 * @property float $protein
 * @property float $fat
 * @property float $carbs
 * @property float $fiber
 * @property string|null $description
 * @property string|null $emoji
 * @property bool $is_active
 */
class MenuItem extends Model
{
    protected $table = 'menu_items';

    protected $fillable = [
        'name',
        'category',
        'calories',
        'protein',
        'fat',
        'carbs',
        'fiber',
        'description',
        'emoji',
        'is_active',
    ];

    protected $casts = [
        'calories'  => 'integer',
        'protein'   => 'decimal:1',
        'fat'       => 'decimal:1',
        'carbs'     => 'decimal:1',
        'fiber'     => 'decimal:1',
        'is_active' => 'boolean',
    ];

    /**
     * Scope: hanya menu aktif.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope: filter berdasarkan kategori.
     */
    public function scopeCategory($query, string $category)
    {
        if ($category !== 'Semua') {
            return $query->where('category', $category);
        }

        return $query;
    }
}
