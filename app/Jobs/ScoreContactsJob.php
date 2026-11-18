<?php

namespace App\Jobs;

use App\Models\Contact;
use App\Services\LeadScoringService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ScoreContactsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public array $contactIds;

    public function __construct(array $contactIds)
    {
        $this->contactIds = $contactIds;
    }

    public function handle(LeadScoringService $scoringService): void
    {
        $contacts = Contact::whereIn('id', $this->contactIds)->get();

        foreach ($contacts as $contact) {
            $scoringService->scoreContact($contact);
        }
    }
}
