<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Services\WhatsAppService;
use App\Models\Brunch;

class SendBrunchWhatsAppNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $brunch;

    /**
     * Create a new job instance.
     */
    public function __construct(Brunch $brunch)
    {
        $this->brunch = $brunch;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        app(WhatsAppService::class)->notificarBrunch($this->brunch);
    }
}
