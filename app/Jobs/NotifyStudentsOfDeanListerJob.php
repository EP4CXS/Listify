<?php

namespace App\Jobs;

use App\Models\DeanLister;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class NotifyStudentsOfDeanListerJob implements ShouldQueue
{
    use Queueable;

    public function __construct(public int $deanListerId)
    {
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $deanLister = DeanLister::query()->find($this->deanListerId);
        if (! $deanLister) {
            return;
        }

        Log::info('Dean lister published notification queued.', [
            'dean_lister_id' => $deanLister->id,
            'student_name' => $deanLister->student_name,
        ]);
    }
}
