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
        Schema::create('home_page_seos', function (Blueprint $table) {
            $table->id();
            $table->longText('mainpage_seo_title')->nullable();
            $table->longText('mainpage_seo_keywords')->nullable();
            $table->longText('mainpage_seo_description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('home_page_seos');
    }
};
