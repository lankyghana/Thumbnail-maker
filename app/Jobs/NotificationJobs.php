<?php

namespace App\Jobs;

use App\Models\Generation;
use App\Notifications\GenerationCompleteNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendGenerationCompleteNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public int $generationId
    ) {
    $this->onQueue(config('thumbnail_maker.queue_settings.notification_queue', 'notifications'));
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $generation = Generation::with('user')->find($this->generationId);
        
        if ($generation && $generation->user) {
            $generation->user->notify(new GenerationCompleteNotification($generation));
        }
    }
}