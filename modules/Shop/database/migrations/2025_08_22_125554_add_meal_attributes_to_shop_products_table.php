<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shop_products', function (Blueprint $table) {
            $table->string('proteins')->nullable()->after('price');
            $table->string('fats')->nullable()->after('proteins');
            $table->string('carbohydrates')->nullable()->after('fats');
            $table->string('kcal')->nullable()->after('carbohydrates');
        });
    }

    public function down(): void
    {
        Schema::table('shop_products', function (Blueprint $table) {
            $table->dropColumn('kcal');
            $table->dropColumn('carbohydrates');
            $table->dropColumn('fats');
            $table->dropColumn('proteins');
        });
    }
};
