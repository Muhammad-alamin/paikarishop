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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('category_id');
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
            $table->unsignedBigInteger('sub_category_id');
            $table->foreign('sub_category_id')->references('id')->on('parent_sub_categories')->onDelete('cascade');
            $table->unsignedBigInteger('vendor_id');
            $table->foreign('vendor_id')->references('id')->on('users')->onDelete('cascade');
            $table->string('product_name',255);
            $table->text('product_description')->nullable();
            $table->string('sku')->nullable();
            $table->string('product_code')->nullable();
            $table->string('product_form')->nullable();
            $table->string('order_min_quantity')->nullable();
            $table->string('product_buying_date')->nullable();
            $table->string('product_image')->nullable();
            $table->string('product_thumbnail_image')->nullable();
            $table->string('video')->nullable();
            $table->float('product_regular_price',9,2)->nullable();
            $table->integer('stock')->nullable();
            $table->enum('product_status',['Active','Inactive'])->default('Active');
            $table->string('featured_products')->nullable();
            $table->string('best_selling_products')->nullable();
            $table->string('popular_products')->nullable();
            $table->timestamp('created_at')->default(\DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(\DB::raw('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'));
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
