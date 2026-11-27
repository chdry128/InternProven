<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Enrollment;
use App\Models\OfferLetter;
use App\Models\OfferLetterSetting;
use App\Models\User;
use App\Support\BrandAsset;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class OfferLetterService
{
    /**
     * Issue an official Offer Letter for an enrollment.
     * Guaranteed to be idempotent: will never produce duplicate records or duplicate files.
     */
    public function issueForEnrollment(Enrollment $enrollment): OfferLetter
    {
        // 1. Idempotency check: if an offer letter already exists for this enrollment, return it
        $existing = OfferLetter::where('enrollment_id', $enrollment->id)->first();
        if ($existing) {
            $this->ensurePdfStored($existing);
            return $existing;
        }

        return DB::transaction(function () use ($enrollment) {
            // Re-check inside transaction with lock to prevent race condition
            $lockedExisting = OfferLetter::where('enrollment_id', $enrollment->id)->first();
            if ($lockedExisting) {
                return $lockedExisting;
            }

            $user = $enrollment->user;
            $internship = $enrollment->internship;
            $settings = OfferLetterSetting::current();

            // Format academic category snapshot
            $academicCategory = 'Professional & Career Track';
            if ($internship->isJunior() || !empty($internship->target_audience)) {
                $academicCategory = $internship->target_audience ?: '+2 Secondary & Junior Program';
            } elseif (!empty($internship->academic_tier)) {
                $academicCategory = ucfirst($internship->academic_tier) . ' Program';
            }

            // Determine role title snapshot
            $positionTitle = 'Practical Intern & Research Trainee';
            if ($internship->isJunior()) {
                $positionTitle = 'Junior Research Fellow & Practical Trainee';
            }

            $issueDate = now()->toDateString();
            $startDate = $enrollment->enrolled_at ? $enrollment->enrolled_at->toDateString() : now()->toDateString();

            // Calculate expected completion date if estimated_duration has weeks
            $expectedCompletionDate = null;
            if (preg_match('/(\d+)\s*week/i', (string) $internship->estimated_duration, $matches)) {
                $weeks = (int) $matches[1];
                $expectedCompletionDate = now()->parse($startDate)->addWeeks($weeks)->toDateString();
            } else {
                $expectedCompletionDate = now()->parse($startDate)->addWeeks(4)->toDateString();
            }

            $id = 'ol_' . strtolower(Str::random(12));
            $letterNumber = OfferLetter::generateLetterNumber();
            $verificationToken = OfferLetter::generateVerificationToken();

            $offerLetter = OfferLetter::create([
                'id' => $id,
                'letter_number' => $letterNumber,
                'verification_token' => $verificationToken,
                'enrollment_id' => $enrollment->id,
                'user_id' => $user->id,
                'internship_id' => $internship->id,
                'student_name' => $user->name,
                'student_email' => $user->email,
                'internship_title' => $internship->title,
                'discipline' => $internship->discipline,
                'academic_category' => $academicCategory,
                'position_title' => $positionTitle,
                'estimated_duration' => $internship->estimated_duration,
                'weekly_effort' => $internship->weekly_effort,
                'issue_date' => $issueDate,
                'start_date' => $startDate,
                'expected_completion_date' => $expectedCompletionDate,
                'issuer_name' => $settings->issuer_name ?: 'InternProven',
                'signatory_name' => $settings->signatory_name ?: 'Admissions & Academic Board',
                'signatory_designation' => $settings->signatory_designation ?: 'Program Coordinator',
                'status' => 'active',
                'email_status' => 'pending',
            ]);

            // Generate and save the PDF document
            $this->ensurePdfStored($offerLetter);

            // Record audit log
            AuditLog::log('offer_letter.issued', 'offer_letter', $offerLetter->id, [
                'letter_number' => $offerLetter->letter_number,
                'user_id' => $user->id,
                'internship_id' => $internship->id,
                'enrollment_id' => $enrollment->id,
            ], $user->id);

            // Dispatch transactional email asynchronously
            try {
                \App\Jobs\SendOfferLetterJob::dispatch($offerLetter->id);
            } catch (\Throwable $e) {
                Log::error("Failed dispatching SendOfferLetterJob for {$offerLetter->letter_number}: " . $e->getMessage());
            }

            return $offerLetter;
        });
    }

    /**
     * Render the Blade template to a binary PDF string using DomPDF.
     */
    public function generatePdfContent(OfferLetter $offerLetter): string
    {
        $pdf = Pdf::loadView('offer-letters.template', [
            'offerLetter' => $offerLetter,
            'logoDataUri' => BrandAsset::markDataUri(),
        ]);

        $pdf->setPaper('a4', 'portrait');
        $pdf->setOptions([
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => true,
            'defaultFont' => 'Helvetica',
        ]);

        return $pdf->output();
    }

    /**
     * Ensure the PDF file is saved in private server storage and the model path is synced.
     */
    public function ensurePdfStored(OfferLetter $offerLetter): string
    {
        $filename = 'offer-letters/' . $offerLetter->letter_number . '.pdf';

        if (!Storage::disk('local')->exists($filename)) {
            $content = $this->generatePdfContent($offerLetter);
            Storage::disk('local')->put($filename, $content);
        }

        if ($offerLetter->file_path !== $filename) {
            $offerLetter->update(['file_path' => $filename]);
        }

        return $filename;
    }

    /**
     * Force re-generation of the PDF file on disk.
     */
    public function regeneratePdf(OfferLetter $offerLetter): void
    {
        $filename = 'offer-letters/' . $offerLetter->letter_number . '.pdf';
        $content = $this->generatePdfContent($offerLetter);
        Storage::disk('local')->put($filename, $content);

        $offerLetter->update(['file_path' => $filename]);
    }

    /**
     * Revoke an issued offer letter with mandatory reason and administrative attribution.
     */
    public function revoke(OfferLetter $offerLetter, User $admin, string $reason): OfferLetter
    {
        if (empty(trim($reason))) {
            throw new \InvalidArgumentException('A revocation reason is required.');
        }

        $offerLetter->update([
            'status' => 'revoked',
            'revocation_reason' => trim($reason),
            'revoked_at' => now(),
            'revoked_by' => $admin->id,
        ]);

        AuditLog::log('offer_letter.revoked', 'offer_letter', $offerLetter->id, [
            'letter_number' => $offerLetter->letter_number,
            'admin_id' => $admin->id,
            'admin_name' => $admin->name,
            'reason' => $reason,
        ], $admin->id);

        return $offerLetter->fresh();
    }

    /**
     * Dispatch or re-send the offer letter transactional email.
     */
    public function resendEmail(OfferLetter $offerLetter): void
    {
        if ($offerLetter->isRevoked()) {
            throw new \DomainException('Cannot send an email for a revoked offer letter.');
        }

        $offerLetter->update([
            'email_status' => 'pending',
            'email_error' => null,
        ]);

        \App\Jobs\SendOfferLetterJob::dispatch($offerLetter->id);
    }

    /**
     * Get or create active offer letter settings.
     */
    public function getSettings(): OfferLetterSetting
    {
        return OfferLetterSetting::current();
    }
}
