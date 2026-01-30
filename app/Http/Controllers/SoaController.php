<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Jobs\SoaDelay;
use Illuminate\Support\Facades\Log;

class SoaController extends Controller
{
    public function soaGeneration()
    {
        $accounts = $this->getAccountsForSOA();

        return view('soa.index', [
            'accounts' => $accounts
        ]);
    }

    public function generateAllSOAs()
    {
        $accounts = $this->getAccountsForSOA();

        $delayInSeconds = 0; // start immediately

        foreach ($accounts as $account) {
            Log::info(
                "Dispatching SOA job | Account ID: {$account->id} | Delay: {$delayInSeconds}s"
            );

            SoaDelay::dispatch($account->id)
                ->delay(now()->addSeconds($delayInSeconds));

            // add 5 seconds for the next customer
            $delayInSeconds += 5;
        }

        return redirect()
            ->route('soa.index')
            ->with(
                'status',
                'All SOAs have been queued and will be sent with 5-second intervals.'
            );
    }

    private function getAccountsForSOA()
    {
        return Account::whereDay('start_date', 25)->get();
        // return Account::whereDay('start_date', now()->addDays(10)->day)->get();
    }
}
