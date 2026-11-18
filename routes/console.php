<?php

use App\Jobs\ProcessEmailSequenceJob;
use App\Models\EmailAccount;
use Illuminate\Support\Facades\Schedule;

Schedule::job(new ProcessEmailSequenceJob)->everyFiveMinutes();

// Reset hourly email limit counters
Schedule::call(function () {
    EmailAccount::query()->update(['sent_this_hour' => 0]);
})->hourly();

// Reset daily email limit counters and advance warmup day
Schedule::call(function () {
    EmailAccount::query()->update(['sent_today' => 0]);
    EmailAccount::where('warmup_enabled', true)->increment('warmup_day');
    // Increment warmup limit safely up to daily limit
    foreach (EmailAccount::where('warmup_enabled', true)->get() as $account) {
        $newLimit = min($account->daily_limit, $account->warmup_daily_limit + 10);
        $account->update(['warmup_daily_limit' => $newLimit]);
    }
})->daily();
