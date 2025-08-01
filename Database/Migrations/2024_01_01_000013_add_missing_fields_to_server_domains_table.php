<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMissingFieldsToServerDomainsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('server_domains', function (Blueprint $table) {
            // Add missing fields from create form
            $table->string('provider_url')->nullable()->after('domain_provider');
            $table->string('username')->nullable()->after('renewal_date');
            $table->text('password')->nullable()->after('username'); // encrypted
            $table->string('registrar_status')->nullable()->after('registrar_password');
            $table->unsignedInteger('project_id')->nullable()->after('registrar_status');
            $table->unsignedInteger('client_id')->nullable()->after('project_id');
            $table->string('dns_status')->nullable()->after('dns_provider');

            // Add foreign key constraints
            $table->foreign('project_id')->references('id')->on('projects')->onDelete('set null');
            $table->foreign('client_id')->references('id')->on('client_details')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('server_domains', function (Blueprint $table) {
            // Drop foreign keys first
            $table->dropForeign(['project_id']);
            $table->dropForeign(['client_id']);

            // Drop columns
            $table->dropColumn([
                'provider_url',
                'username',
                'password',
                'registrar_status',
                'project_id',
                'client_id',
                'dns_status'
            ]);
        });
    }
}
