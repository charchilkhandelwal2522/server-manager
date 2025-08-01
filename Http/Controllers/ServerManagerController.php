<?php

namespace Modules\ServerManager\Http\Controllers;

use App\Http\Controllers\AccountBaseController;
// use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\ServerManager\Entities\ServerHosting;
use Modules\ServerManager\Entities\ServerDomain;
use Modules\ServerManager\Entities\ServerLog;
use Modules\ServerManager\Entities\ServerSetting;
use App\Helper\Reply;
use Illuminate\Support\Facades\Request;

class ServerManagerController extends AccountBaseController
{
    public $pageTitle;

    public function __construct()
    {
        parent::__construct();
        $this->pageTitle = __('servermanager::app.menu.serverManager');
        $this->middleware(function ($request, $next) {
            abort_403(!in_array(ServerSetting::MODULE_NAME, $this->user->modules));

            return $next($request);
        });
    }


    /**
     * Display the server manager dashboard.
     */
    public function index()
    {
        $viewPermission = user()->permission('view_hosting');
        abort_403(!in_array($viewPermission, ['all', 'added', 'owned', 'both']));

        $this->pageTitle = __('servermanager::app.menu.serverManager');
        $this->loggedEmployee = user();

        // Get statistics
        $this->totalHostings = ServerHosting::where('company_id', company()->id)->count();
        $this->activeHostings = ServerHosting::where('company_id', company()->id)
            ->where('status', 'active')
            ->count();
        $this->expiringHostings = ServerHosting::where('company_id', company()->id)
            ->where('status', 'active')
            ->where('renewal_date', '>=', now())
            ->where('renewal_date', '<=', now()->addDays(30))
            ->count();

        $this->totalDomains = ServerDomain::where('company_id', company()->id)->count();
        $this->activeDomains = ServerDomain::where('company_id', company()->id)
            ->where('status', 'active')
            ->count();
        $this->expiringDomains = ServerDomain::where('company_id', company()->id)
            ->where('status', 'active')
            ->where('expiry_date', '>=', now())
            ->where('expiry_date', '<=', now()->addDays(30))
            ->count();

        // Get recent activities
        $this->recentLogs = ServerLog::where('company_id', company()->id)
            ->with(['performedBy', 'entity'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Get expiring items
        $this->expiringHostingsList = ServerHosting::where('company_id', company()->id)
            ->where('status', 'active')
            ->where('renewal_date', '>=', now())
            ->where('renewal_date', '<=', now()->addDays(30))
            ->orderBy('renewal_date', 'asc')
            ->limit(5)
            ->get();

        $this->expiringDomainsList = ServerDomain::where('company_id', company()->id)
            ->where('status', 'active')
            ->where('expiry_date', '>=', now())
            ->where('expiry_date', '<=', now()->addDays(30))
            ->orderBy('expiry_date', 'asc')
            ->limit(5)
            ->get();

        // Ensure pageTitle is included in the data array
        $this->data['pageTitle'] = $this->pageTitle;

        return view('servermanager::dashboard.index', $this->data);
    }

    /**
     * Get server manager statistics for AJAX requests.
     */
    public function getStatistics()
    {
        $viewPermission = user()->permission('view_server_statistics');
        abort_403(!in_array($viewPermission, ['all', 'added', 'owned', 'both']));
        $companyId = company()->id;

        $statistics = [
            'hostings' => [
                'total' => ServerHosting::where('company_id', $companyId)->count(),
                'active' => ServerHosting::where('company_id', $companyId)
                    ->where('status', 'active')
                    ->count(),
                'expiring' => ServerHosting::where('company_id', $companyId)
                    ->where('renewal_date', '<=', now()->addDays(30))
                    ->count(),
            ],
            'domains' => [
                'total' => ServerDomain::where('company_id', $companyId)->count(),
                'active' => ServerDomain::where('company_id', $companyId)
                    ->where('status', 'active')
                    ->count(),
                'expiring' => ServerDomain::where('company_id', $companyId)
                    ->where('expiry_date', '<=', now()->addDays(30))
                    ->count(),
            ],
        ];

        return Reply::dataOnly($statistics);
    }

    /**
     * Get recent activities for AJAX requests.
     */
    public function getRecentActivities()
    {
        $viewPermission = user()->permission('view_server_activities');
        abort_403(!in_array($viewPermission, ['all', 'added', 'owned', 'both']));
        $companyId = company()->id;

        $activities = ServerLog::where('company_id', $companyId)
            ->with(['performedBy'])
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get()
            ->map(function ($log) {
                return [
                    'id' => $log->id,
                    'action' => $log->action,
                    'entity_type' => $log->entity_type,
                    'description' => $log->description,
                    'performed_by' => $log->performedBy->name ?? 'System',
                    'created_at' => $log->created_at->format('M d, Y H:i'),
                    'badge_class' => $log->getActionBadgeClass(),
                ];
            });

        return Reply::dataOnly($activities);
    }


}