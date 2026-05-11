<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ProgramStatSeeder extends Seeder
{
    public function run(): void
    {
        $baseDate = Carbon::today();

        for ($i = 6; $i >= 0; $i--) {
            $date = $baseDate->copy()->subDays($i);
            $isWeekend = $date->isWeekend();

            DB::table('program_stats')->insert([
                'recorded_date'   => $date->toDateString(),
                'schools'         => 15234,
                'students_per_day'=> $isWeekend ? 0 : rand(2800000, 3200000),
                'partners'        => 487,
                'meals_served'    => 45000000 + ($i * 320000),
                'portions_today'  => $isWeekend ? 0 : rand(2900000, 3100000),
                'created_at'      => $date,
                'updated_at'      => $date,
            ]);
        }
    }
}
