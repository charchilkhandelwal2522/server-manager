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

        // Define Provider permissions
        $providerPermissions = [
            [
                'name' => 'view_provider',
                'display_name' => 'View Provider',
                'allowed_permissions' => json_encode(['all' => 4, 'added' => 1, 'owned' => 2, 'both' => 3, 'none' => 5]),
                'is_custom' => 1,
            ],
            [
                'name' => 'add_provider',
                'display_name' => 'Add Provider',
                'allowed_permissions' => json_encode(['all' => 4, 'added' => 1, 'none' => 5]),
                'is_custom' => 1,
            ],
            [
                'name' => 'edit_provider',
                'display_name' => 'Edit Provider',
                'allowed_permissions' => json_encode(['all' => 4, 'added' => 1, 'owned' => 2, 'both' => 3, 'none' => 5]),
                'is_custom' => 1,
            ],
            [
                'name' => 'delete_provider',
                'display_name' => 'Delete Provider',
                'allowed_permissions' => json_encode(['all' => 4, 'added' => 1, 'owned' => 2, 'both' => 3, 'none' => 5]),
                'is_custom' => 1,
            ],
            [
                'name' => 'export_provider',
                'display_name' => 'Export Provider',
                'allowed_permissions' => json_encode(['all' => 4, 'added' => 1, 'owned' => 2, 'both' => 3, 'none' => 5]),
                'is_custom' => 1,
            ],
        ];

        // Create or update permissions
        foreach ($providerPermissions as $permissionData) {
            $permission = Permission::updateOrCreate(
                [
                    'name' => $permissionData['name'],
                    'module_id' => $module->id,
                ],
                [
                    'display_name' => $permissionData['display_name'],
                    'allowed_permissions' => $permissionData['allowed_permissions'],
                    'is_custom' => $permissionData['is_custom'],
                ]
            );
        }

        // Get all companies
        $companies = Company::all();

        foreach ($companies as $company) {
            // Get admin role for this company
            $adminRole = Role::where('company_id', $company->id)
                ->where('name', 'admin')
                ->first();

            if ($adminRole) {
                // Get all provider permissions for this module
                $providerPermissions = Permission::where('module_id', $module->id)
                    ->whereIn('name', ['view_provider', 'add_provider', 'edit_provider', 'delete_provider', 'export_provider'])
                    ->get();

                // Assign all permissions to admin role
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

        // Get provider permissions
        $providerPermissions = Permission::where('module_id', $module->id)
            ->whereIn('name', ['view_provider', 'add_provider', 'edit_provider', 'delete_provider', 'export_provider'])
            ->get();

        // Delete permission roles
        foreach ($providerPermissions as $permission) {
            PermissionRole::where('permission_id', $permission->id)->delete();
        }

        // Delete permissions
        foreach ($providerPermissions as $permission) {
            $permission->delete();
        }
    }
};
