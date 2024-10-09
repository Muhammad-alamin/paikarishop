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
        Schema::table('header_contents', function (Blueprint $table) {
            $table->longText('address_arabic')->after('email')->nullable();
            $table->string('phone_arabic')->after('address_arabic')->nullable();
            $table->string('email_arabic')->after('phone_arabic')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('header_contents', function (Blueprint $table) {
            //
        });
    }
};
