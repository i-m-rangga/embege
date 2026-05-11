<?php

declare(strict_types=1);

namespace App\Modules\Resep\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model RecipeStep — langkah-langkah memasak resep.
 *
 * @property int $id
 * @property int $recipe_id
 * @property string $instruction
 * @property int $order
 */
class RecipeStep extends Model
{
    protected $table = 'recipe_steps';

    public $timestamps = false;

    protected $fillable = [
        'recipe_id',
        'instruction',
        'order',
    ];

    protected $casts = [
        'order' => 'integer',
    ];

    /**
     * Relasi: langkah milik satu resep.
     */
    public function recipe(): BelongsTo
    {
        return $this->belongsTo(Recipe::class);
    }
}
