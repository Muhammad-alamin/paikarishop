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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_id')->nullable();
            $table->string('order_request_id')->nullable();
            $table->string('category_id')->nullable();
            $table->string('sub_category_id')->nullable();
            $table->string('product_id')->nullable();
            $table->string('vendor_id')->nullable();
            $table->string('customer_id')->nullable();
            $table->longText('attribute_id')->nullable();
            $table->longText('price_range_id')->nullable();
            $table->string('product_name',255)->nullable();
            $table->string('pro_code')->nullable();
            $table->string('pro_sku')->nullable();
            $table->string('shipping_country')->nullable();
            $table->string('shipping_negotiate_amount')->nullable();
            $table->string('total_product_quantity')->nullable();
            $table->string('each_product_price')->nullable();
            $table->string('total_product_price')->nullable();
            $table->enum('status',['Pending','Processing','Paid','Delivered','Shipped','Canceled','in_courier'])->default('Pending');
            $table->string('order_date')->nullable();
            $table->string('order_month')->nullable();
            $table->string('order_year')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
