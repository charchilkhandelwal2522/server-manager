<?php

use Illuminate\Support\Facades\Route;
use Modules\ServerManager\Http\Controllers\ServerManagerController;
use Modules\ServerManager\Http\Controllers\HostingController;
use Modules\ServerManager\Http\Controllers\DomainController;
use Modules\ServerManager\Http\Controllers\ProviderController;

/*
|--------------------------------------------------------------------------
| Server Manager Module Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for the Server Manager module.
| These routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group.
|
*/

Route::group(['middleware' => 'auth', 'prefix' => 'account'], function () {

    // Test routes
    Route::get('server-manager/test-translations', function() {
        return view('servermanager::test-translations');
    })->name('server-manager.test-translations');

    Route::get('server-manager/test-sidebar', function() {
        return view('servermanager::test-sidebar');
    })->name('server-manager.test-sidebar');

    Route::get('server-manager/test-dns', function() {
        $dnsService = new \Modules\ServerManager\Services\DnsLookupService();
        $result = $dnsService->getFormattedDnsRecords('google.com');
        return response()->json($result);
    })->name('server-manager.test-dns');

    Route::get('server-manager/test-dns-simple', function() {
        $domain = 'google.com';

        // Test local DNS functions
        $aRecords = dns_get_record($domain, DNS_A);
        $mxRecords = dns_get_record($domain, DNS_MX);
        $nsRecords = dns_get_record($domain, DNS_NS);
        $txtRecords = dns_get_record($domain, DNS_TXT);

        $result = [
            'domain' => $domain,
            'timestamp' => now(),
            'records' => [
                'A' => $aRecords,
                'MX' => $mxRecords,
                'NS' => $nsRecords,
                'TXT' => $txtRecords
            ],
            'summary' => [
                'total_records' => count($aRecords) + count($mxRecords) + count($nsRecords) + count($txtRecords),
                'a_records' => count($aRecords),
                'mx_records' => count($mxRecords),
                'ns_records' => count($nsRecords),
                'txt_records' => count($txtRecords)
            ]
        ];

        return response()->json($result);
    })->name('server-manager.test-dns-simple');

    Route::get('server-manager/test-dns-service', function() {
        $dnsService = new \Modules\ServerManager\Services\DnsLookupService();
        $result = $dnsService->getFormattedDnsRecords('google.com');
        return response()->json($result);
    })->name('server-manager.test-dns-service');

    // Main Server Manager routes
    Route::get('server-manager', [ServerManagerController::class, 'index'])->name('server-manager.index');
    Route::get('server-manager/statistics', [ServerManagerController::class, 'getStatistics'])->name('server-manager.statistics');
    Route::get('server-manager/activities', [ServerManagerController::class, 'getRecentActivities'])->name('server-manager.activities');
    // Route::resource('server-manager', ServerManagerController::class);

    Route::get('server-manager/hosting/export-all', [HostingController::class, 'exportAllHostings'])->name('server-manager.hosting.export_all');
    Route::post('server-manager/hosting/apply-quick-action', [HostingController::class, 'applyQuickAction'])->name('server-manager.hosting.apply_quick_action');
    Route::post('server-manager/hosting/change-status', [HostingController::class, 'changeStatus'])->name('server-manager.hosting.change_status');
    Route::resource('server-manager/hosting', HostingController::class)->names([
        'index' => 'server-manager.hosting.index',
        'create' => 'server-manager.hosting.create',
        'store' => 'server-manager.hosting.store',
        'show' => 'server-manager.hosting.show',
        'edit' => 'server-manager.hosting.edit',
        'update' => 'server-manager.hosting.update',
        'destroy' => 'server-manager.hosting.destroy',
    ]);

    Route::get('server-manager/domain/export-all', [DomainController::class, 'exportAllDomains'])->name('server-manager.domain.export_all');
    Route::post('server-manager/domain/apply-quick-action', [DomainController::class, 'applyQuickAction'])->name('server-manager.domain.apply_quick_action');
    Route::post('server-manager/domain/change-status', [DomainController::class, 'changeStatus'])->name('server-manager.domain.change_status');

    // DNS lookup routes
    Route::get('server-manager/domain/{id}/dns-details', [DomainController::class, 'getDnsDetails'])->name('server-manager.domain.dns-details');
    Route::get('server-manager/domain/{id}/dns-health', [DomainController::class, 'getDnsHealth'])->name('server-manager.domain.dns-health');

    Route::resource('server-manager/domain', DomainController::class)->names([
        'index' => 'server-manager.domain.index',
        'create' => 'server-manager.domain.create',
        'store' => 'server-manager.domain.store',
        'show' => 'server-manager.domain.show',
        'edit' => 'server-manager.domain.edit',
        'update' => 'server-manager.domain.update',
        'destroy' => 'server-manager.domain.destroy',
    ]);


    Route::get('server-manager/provider/export-all', [ProviderController::class, 'exportAllProviders'])->name('server-manager.provider.export_all');
    Route::get('server-manager/provider/get-url', [ProviderController::class, 'getProviderUrl'])->name('server-manager.provider.get-url');
    Route::post('server-manager/provider/apply-quick-action', [ProviderController::class, 'applyQuickAction'])->name('server-manager.provider.apply_quick_action');
    Route::post('server-manager/provider/change-status', [ProviderController::class, 'changeStatus'])->name('server-manager.provider.change_status');
    Route::resource('server-manager/provider', ProviderController::class)->names([
        'index' => 'server-manager.provider.index',
        'create' => 'server-manager.provider.create',
        'store' => 'server-manager.provider.store',
        'show' => 'server-manager.provider.show',
        'edit' => 'server-manager.provider.edit',
        'update' => 'server-manager.provider.update',
        'destroy' => 'server-manager.provider.destroy',
    ]);

});

