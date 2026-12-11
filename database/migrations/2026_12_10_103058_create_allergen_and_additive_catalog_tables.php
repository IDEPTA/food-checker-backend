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
        Schema::create('allergens', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('source_tag')->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('additives', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('source_tag')->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('allergen_product', function (Blueprint $table) {
            $table->foreignUuid('allergen_id')
                ->constrained('allergens')
                ->cascadeOnDelete();
            $table->foreignUuid('product_id')
                ->constrained('products')
                ->cascadeOnDelete();
            $table->primary([
                'allergen_id',
                'product_id',
            ]);
            $table->index('product_id');
        });

        Schema::create('allergen_trace_product', function (Blueprint $table) {
            $table->foreignUuid('allergen_id')
                ->constrained('allergens')
                ->cascadeOnDelete();
            $table->foreignUuid('product_id')
                ->constrained('products')
                ->cascadeOnDelete();
            $table->primary(['allergen_id', 'product_id']);
            $table->index('product_id');
        });

        Schema::create('additive_product', function (Blueprint $table) {
            $table->foreignUuid('additive_id')
                ->constrained('additives')
                ->cascadeOnDelete();
            $table->foreignUuid('product_id')
                ->constrained('products')
                ->cascadeOnDelete();
            $table->primary([
                'additive_id',
                'product_id',
            ]);
            $table->index('product_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('additive_product');
        Schema::dropIfExists('allergen_trace_product');
        Schema::dropIfExists('allergen_product');
        Schema::dropIfExists('additives');
        Schema::dropIfExists('allergens');
    }
};
