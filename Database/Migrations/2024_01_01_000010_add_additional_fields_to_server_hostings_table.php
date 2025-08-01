<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAdditionalFieldsToServerHostingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('server_hostings', function (Blueprint $table) {
            $table->string('cpanel_url')->nullable()->after('control_panel_url');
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
            $table->dropColumn(['cpanel_url', 'project', 'client']);
        });
    }
}
