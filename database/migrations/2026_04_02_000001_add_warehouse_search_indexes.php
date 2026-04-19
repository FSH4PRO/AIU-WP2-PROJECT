<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Add search-performance indexes to warehouses table — Block 4.
 * WP2 Project — Arab International University 2025–2026
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('warehouses', function (Blueprint $table) {
            $table->index('city',       'idx_wh_city');
            $table->index('manager_id', 'idx_wh_manager');
            $table->index('name',       'idx_wh_name');
        });
    }

    public function down(): void
    {
        Schema::table('warehouses', function (Blueprint $table) {
            $table->dropIndex('idx_wh_city');
            $table->dropIndex('idx_wh_manager');
            $table->dropIndex('idx_wh_name');
        });
    }
};
