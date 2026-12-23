<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Replaced by the bike_model_product pivot table. */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('compatible_models');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('compatible_models', 500)->nullable()->after('description');
        });
    }
};
