<?php

namespace App\Console\Commands;

use App\Services\DailyProfitService;
use Carbon\Carbon;
use Illuminate\Console\Command;

class CreditDailyProfitsCommand extends Command
{
    protected $signature = 'profits:credit {--date= : Date to credit (YYYY-MM-DD), defaults to today}';

    protected $description = 'Credit daily profit to all approved active investor package requests';

    public function handle(DailyProfitService $service): int
    {
        $dateOption = $this->option('date');
        $date = $dateOption ? Carbon::parse($dateOption) : now();

        $result = $service->creditForDate($date);

        $this->info(
            "Daily profits for {$result['date']}: credited {$result['credited_count']} package(s), "
            . "total ৳" . number_format($result['total_amount'], 2)
            . " (skipped {$result['skipped_count']})."
        );

        return self::SUCCESS;
    }
}
