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
            $table->longText('sub_cat_banner_link')->after('sub_cat_banner_status')->nullable();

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
