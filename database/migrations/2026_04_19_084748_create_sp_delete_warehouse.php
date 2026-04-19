<?php

use Illuminate\Database\Migrations\Migration;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */

    public function up()
    {
        $path = database_path('block4_stored_procedures.sql');
        $procedure = file_get_contents($path);
        DB::unprepared($procedure);

        $path = database_path('block2_stored_procedures.sql');
        $procedure = file_get_contents($path);
        DB::unprepared($procedure);
         
        $path = database_path('block1_stored_procedures.sql');
        $procedure = file_get_contents($path);
        DB::unprepared($procedure);
        


    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::unprepared('DROP PROCEDURE IF EXISTS sp_delete_warehouse');
        DB::unprepared('DROP PROCEDURE IF EXISTS sp_delete_store');
        DB::unprepared('DROP PROCEDURE IF EXISTS sp_delete_employee');
    }
};
