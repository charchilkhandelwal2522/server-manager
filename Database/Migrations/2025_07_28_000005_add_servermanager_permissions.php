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

class AddServermanagerPermissions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // First, ensure the module exists in the modules table
        $module = Module::updateOrCreate(
            ['module_name' => 'servermanager'],
            ['description' => 'Server Manager for hosting and domain management']
        );

        // Define Server Manager permissions
        $serverManagerPermissions = [
            [
                'name' => 'view_hosting',
                'display_name' => 'View Hosting',
                'allowed_permissions' => json_encode(['all' => 4, 'added' => 1, 'none' => 5]),
                'is_custom' => 1,
            ],
            [
                'name' => 'add_hosting',
                'display_name' => 'Add Hosting',
                'allowed_permissions' => json_encode(['all' => 4, 'none' => 5]),
                'is_custom' => 1,
            ],
            [
                'name' => 'edit_hosting',
                'display_name' => 'Edit Hosting',
                'allowed_permissions' => json_encode(['all' => 4, 'added' => 1, 'none' => 5]),
                'is_custom' => 1,
            ],
            [
                'name' => 'delete_hosting',
                'display_name' => 'Delete Hosting',
                'allowed_permissions' => json_encode(['all' => 4, 'added' => 1, 'none' => 5]),
                'is_custom' => 1,
            ],
            [
                'name' => 'view_domain',
                'display_name' => 'View Domain',
                'allowed_permissions' => json_encode(['all' => 4, 'added' => 1, 'none' => 5]),
                'is_custom' => 1,
            ],
            [
                'name' => 'add_domain',
                'display_name' => 'Add Domain',
                'allowed_permissions' => json_encode(['all' => 4, 'none' => 5]),
                'is_custom' => 1,
            ],
            [
                'name' => 'edit_domain',
                'display_name' => 'Edit Domain',
                'allowed_permissions' => json_encode(['all' => 4, 'added' => 1, 'none' => 5]),
                'is_custom' => 1,
            ],
            [
                'name' => 'delete_domain',
                'display_name' => 'Delete Domain',
                'allowed_permissions' => json_encode(['all' => 4, 'added' => 1, 'none' => 5]),
                'is_custom' => 1,
            ],
        ];

        // Create or update permissions
        foreach ($serverManagerPermissions as $permissionData) {
            Permission::updateOrCreate(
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

        // Get all companies and assign permissions to roles (admin and employee only)
        $companies = Company::all();

        foreach ($companies as $company) {
            // Get admin and employee roles only
            $adminRole = Role::where('name', 'admin')->where('company_id', $company->id)->first();
            $employeeRole = Role::where('name', 'employee')->where('company_id', $company->id)->first();

            // Get all Server Manager permissions
            $serverManagerPermissions = Permission::where('module_id', $module->id)->get();

            // Assign all permissions to admin role using upsert
            if ($adminRole) {
                $adminRolePermissions = [];
                foreach ($serverManagerPermissions as $permission) {
                    $adminRolePermissions[] = [
                        'permission_id' => $permission->id,
                        'role_id' => $adminRole->id,
                        'permission_type_id' => 4, // All permissions
                    ];
                }

                if (!empty($adminRolePermissions)) {
                    PermissionRole::upsert(
                        $adminRolePermissions,
                        ['permission_id', 'role_id'],
                        ['permission_type_id']
                    );
                }

                // Assign permissions to admin users using upsert
                $adminUsers = User::whereHas('roles', function ($query) use ($adminRole) {
                    $query->where('role_id', $adminRole->id);
                })->get();

                foreach ($adminUsers as $adminUser) {
                    $adminUserPermissions = [];
                    foreach ($serverManagerPermissions as $permission) {
                        $adminUserPermissions[] = [
                            'permission_id' => $permission->id,
                            'user_id' => $adminUser->id,
                            'permission_type_id' => 4, // All permissions
                        ];
                    }

                    if (!empty($adminUserPermissions)) {
                        UserPermission::upsert(
                            $adminUserPermissions,
                            ['permission_id', 'user_id'],
                            ['permission_type_id']
                        );
                    }
                }
            }

            // Assign view permissions to employee role (more restricted) using upsert
            if ($employeeRole) {
                $viewPermissions = $serverManagerPermissions->whereIn('name', [
                    'view_hosting',
                    'view_domain'
                ]);

                $employeeRolePermissions = [];
                foreach ($viewPermissions as $permission) {
                    $employeeRolePermissions[] = [
                        'permission_id' => $permission->id,
                        'role_id' => $employeeRole->id,
                        'permission_type_id' => 5, // None by default, can be changed by admin
                    ];
                }

                if (!empty($employeeRolePermissions)) {
                    PermissionRole::upsert(
                        $employeeRolePermissions,
                        ['permission_id', 'role_id'],
                        ['permission_type_id']
                    );
                }

                // Assign permissions to employee users using upsert
                $employeeUsers = User::whereHas('roles', function ($query) use ($employeeRole) {
                    $query->where('role_id', $employeeRole->id);
                })->get();

                foreach ($employeeUsers as $employeeUser) {
                    $employeeUserPermissions = [];
                    foreach ($viewPermissions as $permission) {
                        $employeeUserPermissions[] = [
                            'permission_id' => $permission->id,
                            'user_id' => $employeeUser->id,
                            'permission_type_id' => 5, // None by default
                        ];
                    }

                    if (!empty($employeeUserPermissions)) {
                        UserPermission::upsert(
                            $employeeUserPermissions,
                            ['permission_id', 'user_id'],
                            ['permission_type_id']
                        );
                    }
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Get the Server Manager module
        $module = Module::where('module_name', 'servermanager')->first();

        if ($module) {
            // Delete all Server Manager permissions
            Permission::where('module_id', $module->id)->delete();
        }
    }
}
