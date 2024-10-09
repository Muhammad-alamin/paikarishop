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
        Schema::create('trade_assurance_contents', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('trade_assurance_category_id')->nullable();
            $table->foreign('trade_assurance_category_id')->references('id')->on('trade_assurances');
            $table->longText('content_title')->nullable();
            $table->longText('content_arabic_title')->nullable();
            $table->longText('content')->nullable();
            $table->longText('arabic_content')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trade_assurance_contents');
    }
};
