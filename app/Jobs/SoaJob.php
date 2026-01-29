<?php

namespace App\Jobs;

use App\Mail\StatementOfAccountMail;
use App\Models\Account;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;
class SoaJob implements ShouldQueue
{
    use Queueable, SerializesModels, InteractsWithQueue;
    protected Account $account;
    public $backoff = [10, 20, 30];
    public $tries = 3;

    /**
     * Create a new job instance.
     */
    public function __construct(Account $account)
    {
        $this->account = $account;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $this->account->loadMissing('customer', 'transactions');
        Mail::to($this->account->customer->email)
            ->send(new StatementOfAccountMail($this->account));
    }
}
