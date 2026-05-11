<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory_items', function (Blueprint $table) {
            $table->id();
            $table->string('sku', 20)->unique();
            $table->string('name', 150);
            $table->string('category', 80);
            $table->string('supplier', 150);
            $table->unsignedInteger('stock')->default(0);
            $table->unsignedInteger('reorder_point')->default(0);
            $table->decimal('unit_price', 10, 2);
            $table->char('currency', 3)->default('IDR');
            $table->enum('status', ['active', 'backordered', 'discontinued'])->default('active');
            $table->timestamps();

            $table->index('category');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_items');
    }
};
