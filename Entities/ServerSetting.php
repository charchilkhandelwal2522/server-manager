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
        ModuleSetting::createRoleSettingEntry(self::MODULE_NAME, $roles, $company);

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
