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
        Schema::table('server_hostings', function (Blueprint $table) {
            $table->string('provider_url')->nullable()->after('hosting_provider');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('server_hostings', function (Blueprint $table) {
            $table->dropColumn('provider_url');
        });
    }
};
