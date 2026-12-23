<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bike_models', function (Blueprint $table) {
            $table->id();
            $table->string('make', 50);
            $table->string('name', 100);
            $table->unsignedSmallInteger('engine_cc')->nullable();
            $table->string('description', 500)->nullable();
            $table->timestamps();

            $table->unique(['make', 'name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bike_models');
    }
};
