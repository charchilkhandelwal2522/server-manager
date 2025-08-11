<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Module;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add ServerManager module to modules table
        Module::firstOrCreate([
            'module_name' => 'servermanager',
        ], [
            'description' => 'Comprehensive server management module for hosting and domain management',
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove ServerManager module from modules table
        Module::where('module_name', 'servermanager')->delete();
    }
};
