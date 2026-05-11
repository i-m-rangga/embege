<?php

declare(strict_types=1);

namespace App\Modules\Inventaris\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model InventoryItem — stok bahan baku dapur MBG.
 *
 * @property int $id
 * @property string $sku
 * @property string $name
 * @property string $category
 * @property string $supplier
 * @property int $stock
 * @property int $reorder_point
 * @property float $unit_price
 * @property string $currency
 * @property string $status
 */
class InventoryItem extends Model
{
    protected $table = 'inventory_items';

    protected $fillable = [
        'sku',
        'name',
        'category',
        'supplier',
        'stock',
        'reorder_point',
        'unit_price',
        'currency',
        'status',
    ];

    protected $casts = [
        'stock'         => 'integer',
        'reorder_point' => 'integer',
        'unit_price'    => 'decimal:2',
    ];

    /**
     * Apakah stok di bawah reorder point?
     */
    public function isLowStock(): bool
    {
        return $this->stock < $this->reorder_point;
    }

    /**
     * Scope: hanya item aktif.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope: item yang perlu reorder.
     */
    public function scopeNeedsReorder($query)
    {
        return $query->whereColumn('stock', '<', 'reorder_point');
    }
}
