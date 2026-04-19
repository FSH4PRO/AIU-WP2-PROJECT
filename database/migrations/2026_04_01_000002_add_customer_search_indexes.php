<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Add search performance indexes on personal_information for customer queries.
 * Block 2: Customer Management & Marketing
 * WP2 Project — Arab International University 2025–2026
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('personal_information', function (Blueprint $table) {
            // Improve customer search queries
            $table->index('customer_type_id',   'idx_pi_customer_type');
            $table->index('customer_status_id', 'idx_pi_customer_status');
            $table->index('email',              'idx_pi_email');
            $table->index('phone',              'idx_pi_phone');
        });
    }

    public function down(): void
    {
        Schema::table('personal_information', function (Blueprint $table) {
            $table->dropIndex('idx_pi_customer_type');
            $table->dropIndex('idx_pi_customer_status');
            $table->dropIndex('idx_pi_email');
            $table->dropIndex('idx_pi_phone');
        });
    }
};
