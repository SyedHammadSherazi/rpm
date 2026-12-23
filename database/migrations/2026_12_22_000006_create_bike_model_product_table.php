<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bike_model_product', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bike_model_id')->constrained('bike_models')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();

            $table->unique(['bike_model_id', 'product_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bike_model_product');
    }
};
