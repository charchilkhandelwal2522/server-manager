<?php

namespace Modules\ServerManager\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Company;
use App\Models\ModuleSetting;

class ServerSetting extends Model
{
    const MODULE_NAME = 'servermanager';

    protected $fillable = [
        'company_id',
        'setting_key',
        'setting_value',
        'setting_type',
        'description',
    ];

    /**
     * Get the company that owns the setting.
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Get the setting value with proper casting.
     */
    public function getValueAttribute()
    {
        return match ($this->setting_type) {
            'integer' => (int) $this->setting_value,
            'boolean' => (bool) $this->setting_value,
            'json' => json_decode($this->setting_value, true),
            default => $this->setting_value,
        };
    }

    /**
     * Set the setting value with proper encoding.
     */
    public function setValueAttribute($value)
    {
        $this->setting_value = match ($this->setting_type) {
            'json' => json_encode($value),
            default => (string) $value,
        };
    }

    /**
     * Add module settings for a company
     */
    public static function addModuleSetting($company)
    {
        self::permissions($company);
        self::defaultSettings($company);
        self::seedInitialData($company);
    }

    /**
     * Add permissions for the module
     */
    private static function permissions($company)
    {
        $roles = ['employee', 'admin'];

        // Use custom permission handling to avoid duplicate key issues
        self::createCustomRoleSettingEntry($company);

        // Activate the module for all roles
        foreach ($roles as $role) {
            ModuleSetting::withoutGlobalScope(\App\Scopes\CompanyScope::class)
                ->where('module_name', self::MODULE_NAME)
                ->where('type', $role)
                ->where('company_id', $company->id)
                ->update(['status' => 'active']);
        }
    }

    /**
     * Custom method to handle ServerManager module permissions without duplicate key issues
     */
    private static function createCustomRoleSettingEntry($company)
    {
        // Add company ID to null module settings if needed
        if ($company->id == 1) {
            \App\Models\ModuleSetting::withoutGlobalScope(\App\Scopes\CompanyScope::class)
                ->where('module_name', self::MODULE_NAME)
                ->whereNull('company_id')
                ->update(['company_id' => $company->id]);
        }

        // Get module permissions
        $modulePermissions = \App\Models\Module::withoutGlobalScope(\App\Scopes\SuperAdminModuleScope::class)
            ->with('permissionsAll')
            ->where('module_name', self::MODULE_NAME)
            ->first();

        if (!$modulePermissions) {
            return;
        }

        // Get package modules
        $moduleInPackage = collect(json_decode($company->package->module_in_package ?? '[]'));

        // Create module settings for each role
        $roles = ['employee', 'admin'];
        foreach ($roles as $role) {
            $data = \App\Models\ModuleSetting::withoutGlobalScope(\App\Scopes\CompanyScope::class)
                ->where('module_name', self::MODULE_NAME)
                ->where('type', $role)
                ->where('company_id', $company->id)
                ->first();

            if (!$data) {
                \App\Models\ModuleSetting::create([
                    'module_name' => self::MODULE_NAME,
                    'type' => $role,
                    'company_id' => $company->id,
                    'status' => 'active',
                    'is_allowed' => $moduleInPackage->contains(self::MODULE_NAME) ? 1 : 0,
                ]);
            }
        }

        // Handle role permissions
        self::handleRolePermissions($modulePermissions, $company);
    }

    /**
     * Handle role permissions with duplicate-safe user permission creation
     */
    private static function handleRolePermissions($modulePermissions, $company)
    {
        // Handle admin role
        $adminRole = \App\Models\Role::withoutGlobalScope(\App\Scopes\CompanyScope::class)
            ->with('roleuser', 'roleuser.user.roles')
            ->where('name', 'admin')
            ->where('company_id', $company->id)
            ->first();

        if ($adminRole) {
            // Delete existing permission roles for this module
            \App\Models\PermissionRole::whereHas('permission', function ($query) use ($modulePermissions) {
                $query->where('module_id', $modulePermissions->id);
            })->where('role_id', $adminRole->id)->delete();

            // Create new permission roles
            foreach ($modulePermissions->permissionsAll as $permission) {
                \App\Models\PermissionRole::create([
                    'permission_id' => $permission->id,
                    'role_id' => $adminRole->id,
                    'permission_type_id' => \App\Models\PermissionType::ALL
                ]);
            }

            // Handle admin user permissions safely
            foreach ($adminRole->roleuser as $roleuser) {
                foreach ($modulePermissions->permissionsAll as $permission) {
                    \App\Models\UserPermission::firstOrCreate([
                        'permission_id' => $permission->id,
                        'user_id' => $roleuser->user_id,
                    ], [
                        'permission_type_id' => \App\Models\PermissionType::ALL
                    ]);
                }
            }
        }

        // Handle other roles
        $otherRoles = \App\Models\Role::withoutGlobalScope(\App\Scopes\CompanyScope::class)
            ->with('roleuser', 'roleuser.user.roles')
            ->where('name', '<>', 'admin')
            ->where('company_id', $company->id)
            ->get();

        foreach ($otherRoles as $role) {
            // Create permission roles if they don't exist
            foreach ($modulePermissions->permissionsAll as $permission) {
                $permissionRole = \App\Models\PermissionRole::where('permission_id', $permission->id)
                    ->where('role_id', $role->id)
                    ->first();

                if (!$permissionRole) {
                    \App\Models\PermissionRole::create([
                        'permission_id' => $permission->id,
                        'role_id' => $role->id,
                        'permission_type_id' => \App\Models\PermissionType::NONE
                    ]);
                }
            }

            // Handle user permissions safely
            foreach ($role->roleuser as $roleuser) {
                foreach ($modulePermissions->permissionsAll as $permission) {
                    \App\Models\UserPermission::firstOrCreate([
                        'permission_id' => $permission->id,
                        'user_id' => $roleuser->user_id,
                    ], [
                        'permission_type_id' => \App\Models\PermissionType::NONE
                    ]);
                }
            }
        }
    }

    /**
     * Add default settings for the module
     */
    private static function defaultSettings($company)
    {
        $defaultSettings = [
            [
                'setting_key' => 'module_enabled',
                'setting_value' => '1',
                'setting_type' => 'boolean',
                'description' => 'Enable Server Manager module',
            ],
            [
                'setting_key' => 'expiry_reminder_days',
                'setting_value' => '30',
                'setting_type' => 'integer',
                'description' => 'Days before expiry to send reminders',
            ],
            [
                'setting_key' => 'auto_backup_enabled',
                'setting_value' => '1',
                'setting_type' => 'boolean',
                'description' => 'Enable automatic backup reminders',
            ],
        ];

        foreach ($defaultSettings as $setting) {
            self::firstOrCreate([
                'company_id' => $company->id,
                'setting_key' => $setting['setting_key'],
            ], [
                'setting_value' => $setting['setting_value'],
                'setting_type' => $setting['setting_type'],
                'description' => $setting['description'],
            ]);
        }
    }

    /**
     * Seed initial data for the module
     */
    private static function seedInitialData($company)
    {
        // Seed server providers
        $providerSeeder = new \Modules\ServerManager\Database\Seeders\ServerProviderSeeder();
        $providerSeeder->seedProvidersForCompany($company->id);

        // Seed server types
        $serverTypeSeeder = new \Modules\ServerManager\Database\Seeders\ServerTypeSeeder();
        $serverTypeSeeder->seedServerTypesForCompany($company->id);
    }
}
