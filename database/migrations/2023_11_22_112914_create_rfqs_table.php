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
        Schema::create('rfqs', function (Blueprint $table) {
            $table->id();
            $table->string('customer_id')->nullable();
            $table->string('product_name_rfq')->nullable();
            $table->string('product_form_rfq')->nullable();
            $table->string('product_quantity_rfq')->nullable();
            $table->longText('product_description_rfq')->nullable();
            $table->longText('product_file_rfq')->nullable();
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rfqs');
    }
};
