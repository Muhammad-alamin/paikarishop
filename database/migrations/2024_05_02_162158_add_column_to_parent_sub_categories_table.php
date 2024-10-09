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
        Schema::table('parent_sub_categories', function (Blueprint $table) {
            $table->string('sub_cat_banner_title')->after('sub_cat_image')->nullable();
            $table->string('sub_cat_banner_title_arabic')->after('sub_cat_banner_title')->nullable();
            $table->longText('sub_cat_banner_description')->after('sub_cat_banner_title_arabic')->nullable();
            $table->longText('sub_cat_banner_description_arabic')->after('sub_cat_banner_description')->nullable();
            $table->longText('sub_cat_banner_image')->after('sub_cat_banner_description_arabic')->nullable();
            $table->enum('sub_cat_banner_status',['on','off'])->default('on')->after('sub_cat_banner_image');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('parent_sub_categories', function (Blueprint $table) {
            //
        });
    }
};
