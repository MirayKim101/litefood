<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('diet_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('diet_type_id')->constrained('diet_types')->onDelete('cascade');
            $table->unsignedTinyInteger('week_number');
            $table->unsignedTinyInteger('day_of_week');
            $table->timestamps();

            $table->unique(['diet_type_id', 'week_number', 'day_of_week']);
        });

        Schema::create('diet_schedule_shop_product', function (Blueprint $table) {
            $table->id();
            $table->foreignId('diet_schedule_id')->constrained()->onDelete('cascade');
            $table->foreignId('shop_product_id')->constrained('shop_products')->onDelete('cascade');
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('diet_schedule_shop_product');
        Schema::dropIfExists('diet_schedules');
    }
};
