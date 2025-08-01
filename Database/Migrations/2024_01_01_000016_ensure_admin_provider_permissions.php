<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Company;
use App\Models\Module;
use App\Models\Permission;
use App\Models\PermissionRole;
use App\Models\Role;
use App\Models\User;
use App\Models\UserPermission;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Get the Server Manager module
        $module = Module::where('module_name', 'servermanager')->first();

        if (!$module) {
            return;
        }

        // Get all provider permissions
        $providerPermissions = Permission::where('module_id', $module->id)
            ->whereIn('name', ['view_provider', 'add_provider', 'edit_provider', 'delete_provider', 'export_provider'])
            ->get();

        if ($providerPermissions->isEmpty()) {
            return;
        }

        // Get all companies
        $companies = Company::all();

        foreach ($companies as $company) {
            // Get admin role for this company
            $adminRole = Role::where('company_id', $company->id)
                ->where('name', 'admin')
                ->first();

            if ($adminRole) {
                // Ensure admin role has "all" permissions for providers
                foreach ($providerPermissions as $permission) {
                    PermissionRole::updateOrCreate(
                        [
                            'permission_id' => $permission->id,
                            'role_id' => $adminRole->id,
                        ],
                        [
                            'permission_type_id' => 4, // 'all' permission
                        ]
                    );
                }

                // Get all admin users for this company
                $adminUsers = User::whereHas('roles', function($query) use ($adminRole) {
                    $query->where('role_id', $adminRole->id);
                })->get();

                // Ensure admin users have "all" permissions for providers
                foreach ($adminUsers as $adminUser) {
                    foreach ($providerPermissions as $permission) {
                        UserPermission::updateOrCreate(
                            [
                                'permission_id' => $permission->id,
                                'user_id' => $adminUser->id,
                            ],
                            [
                                'permission_type_id' => 4, // 'all' permission
                            ]
                        );
                    }
                }

                echo "Set " . count($providerPermissions) . " provider permissions to 'all' for admin role and " . count($adminUsers) . " admin users in company " . $company->id . "\n";
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Get the Server Manager module
        $module = Module::where('module_name', 'servermanager')->first();

        if (!$module) {
            return;
        }

        // Get all provider permissions
        $providerPermissions = Permission::where('module_id', $module->id)
            ->whereIn('name', ['view_provider', 'add_provider', 'edit_provider', 'delete_provider', 'export_provider'])
            ->get();

        if ($providerPermissions->isEmpty()) {
            return;
        }

        // Get all companies
        $companies = Company::all();

        foreach ($companies as $company) {
            // Get admin role for this company
            $adminRole = Role::where('company_id', $company->id)
                ->where('name', 'admin')
                ->first();

            if ($adminRole) {
                // Reset admin role provider permissions to "none" (permission_type_id = 5)
                foreach ($providerPermissions as $permission) {
                    PermissionRole::where('permission_id', $permission->id)
                        ->where('role_id', $adminRole->id)
                        ->update(['permission_type_id' => 5]);
                }

                // Get all admin users for this company
                $adminUsers = User::whereHas('roles', function($query) use ($adminRole) {
                    $query->where('role_id', $adminRole->id);
                })->get();

                // Reset admin user provider permissions to "none" (permission_type_id = 5)
                foreach ($adminUsers as $adminUser) {
                    foreach ($providerPermissions as $permission) {
                        UserPermission::where('permission_id', $permission->id)
                            ->where('user_id', $adminUser->id)
                            ->update(['permission_type_id' => 5]);
                    }
                }
            }
        }
    }
};
