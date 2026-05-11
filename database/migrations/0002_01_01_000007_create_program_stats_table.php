<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('program_stats', function (Blueprint $table) {
            $table->id();
            $table->date('recorded_date')->unique();
            $table->unsignedInteger('schools')->default(0);
            $table->unsignedInteger('students_per_day')->default(0);
            $table->unsignedSmallInteger('partners')->default(0);
            $table->unsignedBigInteger('meals_served')->default(0);
            $table->unsignedInteger('portions_today')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('program_stats');
    }
};
