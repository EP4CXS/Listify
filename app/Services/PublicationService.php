<?php

namespace App\Services;

use App\Jobs\PublishDeanListerJob;
use App\Models\DeanLister;

class PublicationService
{
    public function dispatchPublish(DeanLister $deanLister): void
    {
        PublishDeanListerJob::dispatch($deanLister->id);
    }
}
