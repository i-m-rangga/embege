<?php

declare(strict_types=1);

namespace App\Modules\Resep\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model Recipe — resep dapur standar MBG.
 *
 * @property int $id
 * @property string $name
 * @property int $time_minutes
 * @property int $servings
 * @property string|null $description
 */
class Recipe extends Model
{
    protected $table = 'recipes';

    protected $fillable = [
        'name',
        'time_minutes',
        'servings',
        'description',
    ];

    protected $casts = [
        'time_minutes' => 'integer',
        'servings'     => 'integer',
    ];

    /**
     * Relasi: satu resep memiliki banyak bahan.
     */
    public function ingredients(): HasMany
    {
        return $this->hasMany(RecipeIngredient::class)->orderBy('order');
    }

    /**
     * Relasi: satu resep memiliki banyak langkah.
     */
    public function steps(): HasMany
    {
        return $this->hasMany(RecipeStep::class)->orderBy('order');
    }
}
