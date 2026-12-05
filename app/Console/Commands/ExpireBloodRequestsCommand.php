<?php

namespace App\Console\Commands;

use App\Models\BloodRequest;
use Illuminate\Console\Command;

/**
 * Expires blood requests whose needed-by date has passed.
 *
 * The Render free plan does not guarantee a cron worker, so this command is
 * also invoked opportunistically whenever the application boots, and by the
 * scheduled task in routes/console.php when a scheduler is available.
 */
class ExpireBloodRequestsCommand extends Command
{
    protected $signature = 'requests:expire {--dry-run}';

    protected $description = 'Mark open blood requests as expired once their needed-by date has passed.';

    public function handle(): int
    {
        $graceDays = (int) config('bloodlagbe.expire_after_days', 1);

        $query = BloodRequest::query()
            ->open()
            ->whereDate('needed_by', '<', now()->subDays($graceDays)->toDateString());

        if ($this->option('dry-run')) {
            $count = (clone $query)->count();
            $this->info("Would expire {$count} request(s).");

            return self::SUCCESS;
        }

        $count = $query->update([
            'status' => BloodRequest::STATUS_EXPIRED,
            'updated_at' => now(),
        ]);

        $this->info("Expired {$count} request(s).");

        return self::SUCCESS;
    }
}
