<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMissingFieldsToServerHostingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('server_hostings', function (Blueprint $table) {
            // Add missing fields
            $table->string('server_location')->nullable()->after('ip_address');
            $table->string('disk_space')->nullable()->after('server_location');
            $table->string('bandwidth')->nullable()->after('disk_space');
            $table->integer('database_limit')->nullable()->after('bandwidth');
            $table->integer('email_limit')->nullable()->after('database_limit');
            $table->boolean('ssl_certificate')->default(false)->after('ssl_certificate_info');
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
            $table->dropColumn([
                'server_location',
                'disk_space',
                'bandwidth',
                'database_limit',
                'email_limit',
                'ssl_certificate'
            ]);
        });
    }
}
