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
        Schema::create('bid_rfqs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('rfq_id');
            $table->foreign('rfq_id')->references('id')->on('rfqs')->onDelete('cascade');
            $table->unsignedBigInteger('rfq_customer_id');
            $table->foreign('rfq_customer_id')->references('id')->on('users')->onDelete('cascade');
            $table->unsignedBigInteger('rfq_vendor_id');
            $table->foreign('rfq_vendor_id')->references('id')->on('users')->onDelete('cascade');
            $table->unsignedBigInteger('rfq_pro_id');
            $table->foreign('rfq_pro_id')->references('id')->on('products')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bid_rfqs');
    }
};
