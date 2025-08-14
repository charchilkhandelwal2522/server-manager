<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class FixServerTypesSlugUniqueConstraint extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('server_types', function (Blueprint $table) {
            // Drop the existing unique constraint on slug
            $table->dropUnique(['slug']);

            // Add a new unique constraint on company_id and slug combination
            $table->unique(['company_id', 'slug'], 'server_types_company_slug_unique');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('server_types', function (Blueprint $table) {
            // Drop the company_id + slug unique constraint
            $table->dropUnique('server_types_company_slug_unique');

            // Restore the original unique constraint on slug
            $table->unique(['slug']);
        });
    }
}
