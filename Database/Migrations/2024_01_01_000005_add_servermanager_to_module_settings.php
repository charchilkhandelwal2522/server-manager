<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Company;
use App\Models\ModuleSetting;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Get all companies
        $companies = Company::all();

        foreach ($companies as $company) {
            // Add Server Manager module for admin users
            ModuleSetting::firstOrCreate([
                'company_id' => $company->id,
                'module_name' => 'servermanager',
                'type' => 'admin',
            ], [
                'status' => 'active',
            ]);

            // Add Server Manager module for employee users
            ModuleSetting::firstOrCreate([
                'company_id' => $company->id,
                'module_name' => 'servermanager',
                'type' => 'employee',
            ], [
                'status' => 'active',
            ]);

            // Server Manager module is not available for client users
            // Only admin and employee users can access this module
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove Server Manager module settings
        ModuleSetting::where('module_name', 'servermanager')->delete();
    }
};
