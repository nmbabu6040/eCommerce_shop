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
        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('size')->nullable();      // S, M, L, XL etc
            $table->string('color')->nullable();      // Red, Blue etc
            $table->string('color_code')->nullable(); // #FF0000 (swatch dekhanor jonno)
            $table->string('sku')->nullable()->unique();
            $table->decimal('price_adjustment', 10, 2)->default(0); // variant er jonno extra/kom price
            $table->integer('stock')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_variants');
    }
};
