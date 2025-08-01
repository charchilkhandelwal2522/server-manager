<?php

namespace Modules\ServerManager\Observers;

use Modules\ServerManager\Entities\ServerHosting;
use Modules\ServerManager\Entities\ServerLog;
use Modules\ServerManager\Events\HostingCreated;
use Modules\ServerManager\Events\HostingUpdated;

class ServerHostingObserver
{
    /**
     * Handle the ServerHosting "created" event.
     */
    public function created(ServerHosting $serverHosting): void
    {
        // Log the creation
        ServerLog::create([
            'company_id' => company() ? company()->id : $serverHosting->company_id,
            'entity_type' => ServerHosting::class,
            'entity_id' => $serverHosting->id,
            'action' => 'created',
            'performed_by' => user() ? user()->id : null,
            'description' => 'Hosting "' . $serverHosting->name . '" was created',
        ]);

        // Dispatch event
        event(new HostingCreated($serverHosting));
    }

    /**
     * Handle the ServerHosting "updated" event.
     */
    public function updated(ServerHosting $serverHosting): void
    {
        // Log the update
        ServerLog::create([
            'company_id' => company() ? company()->id : $serverHosting->company_id,
            'entity_type' => ServerHosting::class,
            'entity_id' => $serverHosting->id,
            'action' => 'updated',
            'performed_by' => user() ? user()->id : null,
            'description' => 'Hosting "' . $serverHosting->name . '" was updated',
        ]);

        // Get changes
        $changes = $serverHosting->getChanges();
        unset($changes['updated_at']);

        // Dispatch event
        event(new HostingUpdated($serverHosting, $changes));
    }

    /**
     * Handle the ServerHosting "deleted" event.
     */
    public function deleted(ServerHosting $serverHosting): void
    {
        // Log the deletion
        ServerLog::create([
            'company_id' => company() ? company()->id : $serverHosting->company_id,
            'entity_type' => ServerHosting::class,
            'entity_id' => $serverHosting->id,
            'action' => 'deleted',
            'performed_by' => user() ? user()->id : null,
            'description' => 'Hosting "' . $serverHosting->name . '" was deleted',
        ]);
    }

    /**
     * Handle the ServerHosting "restored" event.
     */
    public function restored(ServerHosting $serverHosting): void
    {
        // Log the restoration
        ServerLog::create([
            'company_id' => company() ? company()->id : $serverHosting->company_id,
            'entity_type' => ServerHosting::class,
            'entity_id' => $serverHosting->id,
            'action' => 'restored',
            'performed_by' => user() ? user()->id : null,
            'description' => 'Hosting "' . $serverHosting->name . '" was restored',
        ]);
    }

    /**
     * Handle the ServerHosting "force deleted" event.
     */
    public function forceDeleted(ServerHosting $serverHosting): void
    {
        // Log the force deletion
        ServerLog::create([
            'company_id' => company() ? company()->id : $serverHosting->company_id,
            'entity_type' => ServerHosting::class,
            'entity_id' => $serverHosting->id,
            'action' => 'force_deleted',
            'performed_by' => user() ? user()->id : null,
            'description' => 'Hosting "' . $serverHosting->name . '" was force deleted',
        ]);
    }
}
