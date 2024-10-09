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
        Schema::table('categories', function (Blueprint $table) {
            $table->string('category_banner_title')->after('category_image')->nullable();
            $table->longText('category_banner_description')->after('category_banner_title')->nullable();
            $table->longText('category_banner_image')->after('category_banner_description')->nullable();
            $table->enum('category_banner_status',['on','off'])->default('on')->after('category_banner_image');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            //
        });
    }
};
