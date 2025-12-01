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
        Schema::create('vouchers', function (Blueprint $table) {
            $table->id();
            $table->string('voucher_name');
            $table->enum('voucher_type', ['discount','free','cashback'])->default('discount');
            $table->date('voucher_start');
            $table->date('voucher_end');
            $table->integer('voucher_quantity');
            $table->integer('voucher_discount')->nullable()->default(0);
            $table->integer('voucher_cashback')->nullable()->default(0);
            $table->integer('voucher_minimum_spend')->nullable()->default(0);
            $table->foreignId('voucher_discounted_product_id')->nullable()->constrained('products')->onDelete('set null');
            $table->foreignId('voucher_free_product_id')->nullable()->constrained('products')->onDelete('set null');
            $table->integer('voucher_required_points')->nullable()->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vouchers');
    }
};
