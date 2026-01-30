<?php

namespace App\Jobs;

use App\Mail\SoaManagement;
use App\Models\Account;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SoaDelay implements ShouldQueue
{
    use Queueable;

    protected int $accountId;

    /**
     * Create a new job instance.
     */
    public function __construct(int $accountId)
    {
        $this->accountId = $accountId;
        Log::info("SoaDelay job created for Account ID: {$accountId}");
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::info("Processing SOA job for Account ID: {$this->accountId}");

        $account = Account::with('customer')->find($this->accountId);

        if (!$account) {
            Log::error("Account not found | ID: {$this->accountId}");
            return;
        }

        if (!$account->customer || !$account->customer->email) {
            Log::error("Missing customer or email | Account ID: {$this->accountId}");
            return;
        }

        try {
            Mail::to($account->customer->email)
                ->send(new SoaManagement($account));

            Log::info("SOA email sent to {$account->customer->email}");
        } catch (\Exception $e) {
            Log::error(
                "Failed sending SOA | Account ID: {$this->accountId} | Error: {$e->getMessage()}"
            );
        }
    }
}
