<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddExpiryNotificationFieldsToServerHostingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('server_hostings', function (Blueprint $table) {
            $table->boolean('expiry_notification')->default(false);
            $table->integer('notification_days_before')->nullable();
            $table->enum('notification_time_unit', ['days', 'weeks', 'months'])->default('days');
            $table->timestamp('last_notification_sent')->nullable();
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
                'expiry_notification',
                'notification_days_before',
                'notification_time_unit',
                'last_notification_sent'
            ]);
        });
    }
}
