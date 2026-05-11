<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menu_items', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->enum('category', ['Menu Utama', 'Pelengkap']);
            $table->unsignedSmallInteger('calories');
            $table->decimal('protein', 5, 1);
            $table->decimal('fat', 5, 1);
            $table->decimal('carbs', 5, 1);
            $table->decimal('fiber', 5, 1);
            $table->text('description')->nullable();
            $table->string('emoji', 10)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_items');
    }
};
