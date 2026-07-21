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
        Schema::table('cars', function (Blueprint $table) {
            // Ubah plate_number menjadi nullable atau beri default value
            $table->string('plate_number')->nullable()->change();
            // Atau bisa juga dengan default value
            // $table->string('plate_number')->default('N/A')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cars', function (Blueprint $table) {
            $table->string('plate_number')->nullable(false)->change();
        });
    }
};