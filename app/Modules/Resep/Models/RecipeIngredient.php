<?php

declare(strict_types=1);

namespace App\Modules\Resep\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model RecipeIngredient — bahan-bahan resep.
 *
 * @property int $id
 * @property int $recipe_id
 * @property string $name
 * @property int $order
 */
class RecipeIngredient extends Model
{
    protected $table = 'recipe_ingredients';

    public $timestamps = false;

    protected $fillable = [
        'recipe_id',
        'name',
        'order',
    ];

    protected $casts = [
        'order' => 'integer',
    ];

    /**
     * Relasi: bahan milik satu resep.
     */
    public function recipe(): BelongsTo
    {
        return $this->belongsTo(Recipe::class);
    }
}
