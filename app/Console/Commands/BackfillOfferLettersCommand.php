<?php

namespace App\Console\Commands;

use App\Jobs\SendOfferLetterJob;
use App\Models\Enrollment;
use App\Models\OfferLetter;
use App\Services\OfferLetterService;
use Illuminate\Console\Command;

class BackfillOfferLettersCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'offer-letters:backfill 
                            {--dry-run : Simulate backfill without persisting records} 
                            {--send-email : Also dispatch transactional emails for backfilled offer letters}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Safely issue offer letters for existing active enrollments that do not have one';

    /**
     * Execute the console command.
     */
    public function handle(OfferLetterService $service): int
    {
        $dryRun = $this->option('dry-run');
        $sendEmail = $this->option('send-email');

        $this->info('========================================================');
        $this->info('  InternProven — Offer Letter Backfill Utility          ');
        $this->info('========================================================');

        if ($dryRun) {
            $this->warn('MODE: DRY-RUN (Simulation only — no changes will be written)');
        } else {
            $this->info('MODE: LIVE EXECUTION');
        }

        // Find all enrollments without an offer letter
        $enrollments = Enrollment::whereDoesntHave('offerLetter')
            ->with(['user', 'internship'])
            ->get();

        $total = $enrollments->count();

        if ($total === 0) {
            $this->info('All active enrollments already have an issued offer letter. Zero backfill needed.');
            return Command::SUCCESS;
        }

        $this->info("Found {$total} enrollment(s) missing an offer letter.");

        if ($dryRun) {
            $rows = $enrollments->map(function ($enr) {
                return [
                    'Enrollment ID' => $enr->id,
                    'Student' => $enr->user?->name ?: 'N/A',
                    'Email' => $enr->user?->email ?: 'N/A',
                    'Program' => $enr->internship?->title ?: 'N/A',
                    'Status' => $enr->status,
                ];
            });

            $this->table(['Enrollment ID', 'Student', 'Email', 'Program', 'Status'], $rows);
            $this->info("Dry run complete. Run without --dry-run to issue {$total} offer letters.");
            return Command::SUCCESS;
        }

        $bar = $this->output->createProgressBar($total);
        $bar->start();

        $successCount = 0;
        $failCount = 0;

        foreach ($enrollments as $enrollment) {
            try {
                $offerLetter = $service->issueForEnrollment($enrollment);

                if ($sendEmail && $offerLetter->status === 'active') {
                    SendOfferLetterJob::dispatch($offerLetter->id);
                }

                $successCount++;
            } catch (\Throwable $e) {
                $failCount++;
                $this->error("\nError on enrollment #{$enrollment->id}: " . $e->getMessage());
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);

        $this->info("Backfill summary:");
        $this->info(" - Successfully issued: {$successCount}");
        if ($failCount > 0) {
            $this->warn(" - Failed: {$failCount}");
        }
        $this->info(" - Emails dispatched: " . ($sendEmail ? $successCount : 'None (pass --send-email if desired)'));

        return Command::SUCCESS;
    }
}
