<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('diet_types', function (Blueprint $table) {
            $table->decimal('price_five', 8, 2)->after('sort_order');
            $table->decimal('price_seven', 8, 2)->after('price_five');
            $table->decimal('price_twenty', 8, 2)->after('price_seven');
            $table->decimal('price_twenty_eight', 8, 2)->after('price_twenty');
        });
    }

    public function down(): void
    {
        Schema::table('diet_types', function (Blueprint $table) {
            $table->dropColumn('price_five');
            $table->dropColumn('price_seven');
            $table->dropColumn('price_twenty');
            $table->dropColumn('price_twenty_eight');
        });
    }
};
