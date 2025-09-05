<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Update server_hostings table - only add foreign key if it doesn't exist
        Schema::table('server_hostings', function (Blueprint $table) {
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
        });

        // Update server_domains table
        Schema::table('server_domains', function (Blueprint $table) {
            $table->dropForeign(['created_by']);
            $table->unsignedInteger('created_by')->nullable()->change();
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
        });

        // Update server_logs table
        Schema::table('server_logs', function (Blueprint $table) {
            $table->foreign('performed_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert server_hostings table
        Schema::table('server_hostings', function (Blueprint $table) {
            $table->dropForeign(['created_by']);
        });

        // Revert server_domains table
        Schema::table('server_domains', function (Blueprint $table) {
            $table->dropForeign(['created_by']);
            $table->unsignedInteger('created_by')->nullable(false)->change();
            $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');
        });

        // Revert server_logs table
        Schema::table('server_logs', function (Blueprint $table) {
            $table->dropForeign(['performed_by']);
        });
    }
};
