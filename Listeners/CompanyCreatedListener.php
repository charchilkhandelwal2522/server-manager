<?php

namespace Modules\ServerManager\Listeners;

use App\Events\NewCompanyCreatedEvent;
use Modules\ServerManager\Entities\ServerSetting;


class CompanyCreatedListener
{
    /**
     * Handle the event.
     *
     * @param NewCompanyCreatedEvent $event
     * @return void
     */
    public function handle(NewCompanyCreatedEvent $event)
    {
        $company = $event->company;

        if (isRunningInConsoleOrSeeding()) {
            return;
        }

        // Initialize ServerManager module settings for the new company
        ServerSetting::addModuleSetting($company);

        ServerSetting::seedInitialData($company);
    }
}
