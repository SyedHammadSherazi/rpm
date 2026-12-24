<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->string('name_ur', 100)->nullable()->after('name');
            $table->string('description_ur', 500)->nullable()->after('description');
        });

        Schema::table('brands', function (Blueprint $table) {
            $table->string('description_ur', 500)->nullable()->after('description');
        });

        Schema::table('bike_models', function (Blueprint $table) {
            $table->string('description_ur', 500)->nullable()->after('description');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->string('name_ur', 255)->nullable()->after('name');
            $table->text('description_ur')->nullable()->after('description');
        });
    }

    public function down(): void
    {
        Schema::table('categories', fn (Blueprint $t) => $t->dropColumn(['name_ur', 'description_ur']));
        Schema::table('brands', fn (Blueprint $t) => $t->dropColumn('description_ur'));
        Schema::table('bike_models', fn (Blueprint $t) => $t->dropColumn('description_ur'));
        Schema::table('products', fn (Blueprint $t) => $t->dropColumn(['name_ur', 'description_ur']));
    }
};
