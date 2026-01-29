<?php

namespace App\Http\Controllers;

use App\Jobs\SoaJob;
use Illuminate\Http\Request;
use App\Models\Account;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ManagementController extends Controller
{
    public function soaGeneration()
    {
        $accounts = $this->getAccountsForSOA();

        return view('soa.index',[
            'accounts' => $accounts
        ]);
    }

    public function generateAllSOAs()
    {
        $accounts = $this->getAccountsForSOA();
        $delaySeconds = 0;

        foreach ($accounts as $account) {

            Log::info("Generating SOA for Account ID: {$account->id}, Account Number: {$account->account_number}");

            // $mail = new \App\Mail\StatementOfAccountMail($account);
            // Mail::to($account->customer->email)->queue($mail);

            SoaJob::dispatch($account)
            ->delay(now()
            ->addSeconds($delaySeconds));

            $delaySeconds += rand(1, 10);

        }

        return redirect()->route('soa.index')->with('status', 'All SOAs have been generated successfully.');
    }

    private function getAccountsForSOA()
    {
        // return Account::whereDay('start_date', 23)->get();
        return Account::whereDay('start_date', \Carbon\Carbon::now()->addDays(10)->day)->get();
    }
}
