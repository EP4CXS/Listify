<?php

namespace App\Jobs;

use App\Models\Announcement;
use App\Models\DeanLister;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Carbon;

class PublishDeanListerJob implements ShouldQueue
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

        $publishedAt = Carbon::now();
        $deanLister->update([
            'status' => 'published',
            'published_at' => $deanLister->published_at ?? $publishedAt,
        ]);

        Announcement::query()->create([
            'title' => 'New Dean Lister Published',
            'body' => "{$deanLister->student_name} was published to the dean lister feed.",
            'dean_lister_id' => $deanLister->id,
            'status' => 'published',
            'published_at' => $publishedAt,
        ]);

        NotifyStudentsOfDeanListerJob::dispatch($deanLister->id);
    }
}
