<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * marketing_assignments — links marketing officers (employees) to customers.
 * Block 2: Customer Management & Marketing
 * WP2 Project — Arab International University 2025–2026
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('marketing_assignments', function (Blueprint $table) {
            $table->id();

            // Customer (record in personal_information with customer_type_id set)
            $table->unsignedBigInteger('customer_id');
            $table->foreign('customer_id')
                  ->references('id')
                  ->on('personal_information')
                  ->cascadeOnDelete();

            // Marketing officer (employee in personal_information)
            $table->unsignedBigInteger('officer_id');
            $table->foreign('officer_id')
                  ->references('id')
                  ->on('personal_information')
                  ->cascadeOnDelete();

            $table->unique(['customer_id', 'officer_id']);
            $table->timestamps();
        });

        // Index to speed up marketing officer lookups (requirement: search indexes)
        Schema::table('marketing_assignments', function (Blueprint $table) {
            $table->index('officer_id', 'idx_marketing_officer');
            $table->index('customer_id', 'idx_marketing_customer');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('marketing_assignments');
    }
};
