<?php

declare(strict_types=1);

namespace App\Modules\Dashboard\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model ProgramStat — statistik harian program MBG.
 *
 * @property int $id
 * @property string $recorded_date
 * @property int $schools
 * @property int $students_per_day
 * @property int $partners
 * @property int $meals_served
 * @property int $portions_today
 */
class ProgramStat extends Model
{
    protected $table = 'program_stats';

    protected $fillable = [
        'recorded_date',
        'schools',
        'students_per_day',
        'partners',
        'meals_served',
        'portions_today',
    ];

    protected $casts = [
        'recorded_date'   => 'date',
        'schools'         => 'integer',
        'students_per_day' => 'integer',
        'partners'        => 'integer',
        'meals_served'    => 'integer',
        'portions_today'  => 'integer',
    ];

    /**
     * Get statistik terbaru.
     */
    public static function latest(): ?self
    {
        return static::query()->orderByDesc('recorded_date')->first();
    }
}
