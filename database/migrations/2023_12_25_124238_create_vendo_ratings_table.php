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
        Schema::create('vendo_ratings', function (Blueprint $table) {
            $table->id();
            $table->integer('customer_id');
            $table->integer('vendor_id');
            $table->text('review');
            $table->integer('rating');
            $table->string('rating_image')->nullable();
            $table->enum('rating_status',['Active','Inactive'])->default('Active')->nullable();
            $table->enum('rating_approval',['Approved','Unapproved'])->default('Approved')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vendo_ratings');
    }
};
