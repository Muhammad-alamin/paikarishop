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
        Schema::create('child_footers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('parent_footer_id')->nullable();
            $table->foreign('parent_footer_id')->references('id')->on('parent_footers');
            $table->string('child_footer_name')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('child_footers');
    }
};
