<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('canteens', function (Blueprint $table) {
            if (!Schema::hasColumn('canteens', 'currency_symbol')) {
                $table->string('currency_symbol', 16)->default('₹')->after('theme_preset');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('canteens', function (Blueprint $table) {
            if (Schema::hasColumn('canteens', 'currency_symbol')) {
                $table->dropColumn('currency_symbol');
            }
        });
    }
};
