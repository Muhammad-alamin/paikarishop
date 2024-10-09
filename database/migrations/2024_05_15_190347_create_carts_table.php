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
        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('category_id')->nullable();
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
            $table->unsignedBigInteger('sub_category_id')->nullable();
            $table->foreign('sub_category_id')->references('id')->on('parent_sub_categories')->onDelete('cascade');
            $table->unsignedBigInteger('product_id')->nullable();
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
            $table->unsignedBigInteger('vendor_id')->nullable();
            $table->foreign('vendor_id')->references('id')->on('users')->onDelete('cascade');
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->foreign('customer_id')->references('id')->on('users')->onDelete('cascade');
            $table->string('spilit_parchentage')->nullable();
            $table->longText('attribute_id')->nullable();
            $table->longText('price_range_id')->nullable();
            $table->longText('product_name')->nullable();
            $table->string('pro_code')->nullable();
            $table->string('pro_sku')->nullable();
            $table->longText('message')->nullable();
            $table->string('shipping_country')->nullable();
            $table->string('shipping_negotiate_amount')->nullable();
            $table->string('total_product_quantity')->nullable();
            $table->string('advance_payment')->nullable();
            $table->string('due_payment')->nullable();
            $table->string('each_product_price')->nullable();
            $table->string('total_product_price')->nullable();
            $table->enum('status',['Pending','Send','Paid'])->default('Pending');
            $table->string('session_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('carts');
    }
};
