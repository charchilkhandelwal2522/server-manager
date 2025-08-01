<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyProjectClientFieldsInServerHostingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('server_hostings', function (Blueprint $table) {
            // Drop the existing string columns
            $table->dropColumn(['project', 'client']);
        });

        Schema::table('server_hostings', function (Blueprint $table) {
            // Add the new integer columns
            $table->unsignedInteger('project')->nullable()->after('cpanel_url');
            $table->unsignedInteger('client')->nullable()->after('project');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('server_hostings', function (Blueprint $table) {
            // Drop the integer columns
            $table->dropColumn(['project', 'client']);
        });

        Schema::table('server_hostings', function (Blueprint $table) {
            // Add back the string columns
            $table->string('project')->nullable()->after('cpanel_url');
            $table->string('client')->nullable()->after('project');
        });
    }
}
