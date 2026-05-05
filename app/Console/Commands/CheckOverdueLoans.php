<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Loan;
use Carbon\Carbon;

class CheckOverdueLoans extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'loans:check-overdue';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Mengecek dan mengubah status peminjaman yang melewati batas waktu menjadi overdue';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $overdueLoans = Loan::where('status', 'borrowed')
            ->where('return_date', '<', Carbon::now())
            ->get();

        $count = 0;
        foreach ($overdueLoans as $loan) {
            $loan->update(['status' => 'overdue']);
            $count++;
        }

        $this->info("Berhasil mengupdate {$count} peminjaman menjadi overdue.");
    }
}
