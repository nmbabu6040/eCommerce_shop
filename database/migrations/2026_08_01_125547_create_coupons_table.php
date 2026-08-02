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
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->enum('type', ['fixed', 'percentage']); // fixed amount na percentage
            $table->decimal('value', 10, 2); // 100 taka ba 10%
            $table->decimal('min_order_amount', 10, 2)->nullable(); // minimum order hole use hobe
            $table->decimal('max_discount', 10, 2)->nullable(); // percentage hole max koto discount
            $table->integer('usage_limit')->nullable(); // total koybar use kora jabe
            $table->integer('used_count')->default(0);
            $table->date('expires_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};
