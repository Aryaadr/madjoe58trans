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
            // Tambahkan kolom yang hilang
            if (!Schema::hasColumn('cars', 'seats')) {
                $table->integer('seats')->default(5)->after('year');
            }
            
            if (!Schema::hasColumn('cars', 'transmission')) {
                $table->string('transmission')->default('Manual')->after('seats');
            }
            
            if (!Schema::hasColumn('cars', 'price_per_day')) {
                $table->decimal('price_per_day', 10, 2)->default(0)->after('transmission');
            }
            
            if (!Schema::hasColumn('cars', 'status')) {
                $table->enum('status', ['Tersedia', 'Disewa'])->default('Tersedia')->after('price_per_day');
            }
            
            if (!Schema::hasColumn('cars', 'description')) {
                $table->text('description')->nullable()->after('status');
            }
            
            if (!Schema::hasColumn('cars', 'image')) {
                $table->string('image')->nullable()->after('description');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cars', function (Blueprint $table) {
            $columns = ['seats', 'transmission', 'price_per_day', 'status', 'description', 'image'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('cars', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};