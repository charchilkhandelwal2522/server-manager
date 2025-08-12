<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AddServermanagerToModulesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Add servermanager module to modules table
        DB::table('modules')->insert([
            'module_name' => 'ServerManager',
            // 'display_name' => 'Server Manager',
            'description' => 'Manage server hostings, domains, and related services',
            // 'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::table('modules')->where('name', 'ServerManager')->delete();
    }
}
