<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Enrollment;
use App\Models\Internship;
use App\Models\Notification;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PaymentService
{
    /**
     * Create or retrieve an existing pending/under_review payment for this student & internship.
     * Guaranteed to use the server-side internship enrollment fee.
     */
    public function getOrCreatePendingPayment(User $user, Internship $internship): Payment
    {
        // 1. If student is already enrolled, do not create payment
        $existingEnrollment = Enrollment::where('user_id', $user->id)
            ->where('internship_id', $internship->id)
            ->first();

        if ($existingEnrollment) {
            throw new \DomainException('You are already enrolled in this internship program.');
        }

        // 2. Look for an existing payment in 'pending' or 'under_review' status
        $existingPayment = Payment::where('user_id', $user->id)
            ->where('internship_id', $internship->id)
            ->whereIn('status', [Payment::STATUS_PENDING, Payment::STATUS_UNDER_REVIEW])
            ->first();

        if ($existingPayment) {
            return $existingPayment;
        }

        // 3. Look for a rejected payment to allow resubmission on the same record
        $rejectedPayment = Payment::where('user_id', $user->id)
            ->where('internship_id', $internship->id)
            ->where('status', Payment::STATUS_REJECTED)
            ->latest()
            ->first();

        if ($rejectedPayment) {
            return $rejectedPayment;
        }

        // 4. Create a fresh payment record
        $payment = Payment::create([
            'payment_reference' => Payment::generatePaymentReference(),
            'user_id' => $user->id,
            'internship_id' => $internship->id,
            'amount' => (float) $internship->enrollment_fee,
            'currency' => $internship->currency ?: 'NPR',
            'provider' => Payment::PROVIDER_MANUAL_QR,
            'status' => Payment::STATUS_PENDING,
        ]);

        AuditLog::log('payment.created', 'payment', $payment->id, [
            'payment_reference' => $payment->payment_reference,
            'internship_id' => $internship->id,
            'amount' => $payment->amount,
            'currency' => $payment->currency,
        ], $user->id);

        return $payment;
    }

    /**
     * Submit payment details (transaction ID, payment date, and receipt screenshot).
     * Transitions payment status to 'under_review'.
     */
    public function submitPayment(
        Payment $payment,
        string $transactionId,
        string $paymentDate,
        UploadedFile $screenshot
    ): Payment {
        if ($payment->status === Payment::STATUS_APPROVED) {
            throw new \DomainException('This payment has already been approved.');
        }

        // Validate image extension
        $blockedExtensions = ['php', 'phtml', 'exe', 'sh', 'bat', 'js', 'html', 'htm', 'py', 'cmd', 'vbs', 'dll'];
        $extension = strtolower($screenshot->getClientOriginalExtension());
        if (in_array($extension, $blockedExtensions)) {
            abort(422, 'Invalid file format: script and executable extensions are blocked.');
        }

        $allowedExtensions = ['png', 'jpg', 'jpeg', 'webp'];
        if (!in_array($extension, $allowedExtensions)) {
            abort(422, 'Payment screenshot must be an image (PNG, JPG, JPEG, or WEBP).');
        }

        // Check file size (max 10MB)
        if ($screenshot->getSize() > 10 * 1024 * 1024) {
            abort(422, 'Payment screenshot cannot exceed 10MB.');
        }

        // Content-based MIME inspection
        if (function_exists('finfo_open')) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $actualMime = finfo_file($finfo, $screenshot->path());
            finfo_close($finfo);

            $allowedMimes = ['image/png', 'image/jpeg', 'image/webp'];
            if (!in_array($actualMime, $allowedMimes)) {
                abort(422, 'Invalid file content: Spoofed or forbidden MIME type.');
            }
        }

        // Store privately on 'local' disk
        $storedPath = $screenshot->store('payment_screenshots', 'local');

        // Archive previous submission if resubmitting after rejection
        $history = $payment->resubmission_history ?? [];
        if ($payment->transaction_id || $payment->payment_screenshot_path) {
            $history[] = [
                'transaction_id' => $payment->transaction_id,
                'previous_transaction_id' => $payment->transaction_id,
                'payment_date' => $payment->payment_date?->format('Y-m-d'),
                'payment_screenshot_path' => $payment->payment_screenshot_path,
                'previous_screenshot_path' => $payment->payment_screenshot_path,
                'submitted_at' => $payment->submitted_at?->toIso8601String(),
                'status_before' => $payment->status,
                'previous_admin_note' => $payment->admin_note,
            ];
        }

        $payment->update([
            'transaction_id' => trim($transactionId),
            'payment_date' => $paymentDate,
            'payment_screenshot_path' => $storedPath,
            'status' => Payment::STATUS_UNDER_REVIEW,
            'submitted_at' => now(),
            'admin_note' => null, // Clear previous rejection note on fresh submission
            'resubmission_history' => $history,
        ]);

        // Notify student of successful submission
        Notification::create([
            'id' => 'notif_pay_' . strtolower(Str::random(10)),
            'user_id' => $payment->user_id,
            'type' => 'payment_submitted',
            'title' => 'Payment Submitted for Verification',
            'message' => "Your payment of NPR " . number_format($payment->amount, 2) . " for {$payment->internship->title} (Ref: {$payment->payment_reference}) was submitted and is now awaiting verification by our admissions team.",
            'is_read' => false,
            'link_path' => '/payments',
            'action_text' => 'View Payment',
        ]);

        AuditLog::log('payment.submitted', 'payment', $payment->id, [
            'payment_reference' => $payment->payment_reference,
            'transaction_id' => $payment->transaction_id,
            'amount' => $payment->amount,
        ], $payment->user_id);

        return $payment->fresh();
    }

    /**
     * Approve a payment and activate student's enrollment in the internship.
     * Atomic, row-locked, and idempotent.
     */
    public function approvePayment(Payment $payment, User $admin, ?string $note = null): array
    {
        return DB::transaction(function () use ($payment, $admin, $note) {
            // Lock payment record for update to prevent concurrent duplicate approvals
            $lockedPayment = Payment::where('id', $payment->id)->lockForUpdate()->firstOrFail();

            if ($lockedPayment->status === Payment::STATUS_APPROVED) {
                return [
                    'payment' => $lockedPayment,
                    'already_approved' => true,
                ];
            }

            // 1. Activate or create enrollment record
            $openBatch = $lockedPayment->internship?->openBatch() ?? $lockedPayment->internship?->currentCurriculumVersion();
            $enrollment = Enrollment::firstOrCreate(
                [
                    'user_id' => $lockedPayment->user_id,
                    'internship_id' => $lockedPayment->internship_id,
                ],
                [
                    'curriculum_version_id' => $openBatch?->id,
                    'status' => 'in_progress',
                    'progress_percent' => 0.0,
                    'completed_tasks' => 0,
                    'enrolled_at' => now(),
                ]
            );

            // Ensure status is active/in_progress
            if ($enrollment->status !== 'completed') {
                $enrollment->update([
                    'status' => 'in_progress',
                ]);
            }

            // 2. Mark payment as approved
            $lockedPayment->update([
                'status' => Payment::STATUS_APPROVED,
                'verified_by' => $admin->id,
                'verified_at' => now(),
                'admin_note' => $note,
            ]);

            // 3. Notify student
            Notification::create([
                'id' => 'notif_appr_' . strtolower(Str::random(10)),
                'user_id' => $lockedPayment->user_id,
                'type' => 'payment_approved',
                'title' => 'Payment Verified — Enrollment Active!',
                'message' => "Congratulations! Your payment for {$lockedPayment->internship->title} has been verified. Your curriculum workspace is now unlocked.",
                'is_read' => false,
                'link_path' => "/internships/{$lockedPayment->internship->slug}",
                'action_text' => 'Start Internship',
            ]);

            // 4. Audit Log
            AuditLog::log('payment.approved', 'payment', $lockedPayment->id, [
                'payment_reference' => $lockedPayment->payment_reference,
                'amount' => $lockedPayment->amount,
                'currency' => $lockedPayment->currency,
                'student_id' => $lockedPayment->user_id,
                'internship_id' => $lockedPayment->internship_id,
                'admin_id' => $admin->id,
                'admin_name' => $admin->name,
            ], $admin->id);

            // 5. Automatically issue formal Offer Letter & trigger delivery
            try {
                $offerLetterService = app(OfferLetterService::class);
                $offerLetterService->issueForEnrollment($enrollment);
            } catch (\Throwable $e) {
                Log::error("Failed auto-issuing offer letter for verified payment {$lockedPayment->payment_reference}: " . $e->getMessage());
            }

            return [
                'payment' => $lockedPayment->fresh(),
                'enrollment' => $enrollment,
                'already_approved' => false,
            ];
        });
    }

    /**
     * Reject a payment submission with a mandatory reason.
     */
    public function rejectPayment(Payment $payment, User $admin, string $reason): Payment
    {
        if (empty(trim($reason))) {
            throw new \InvalidArgumentException('A rejection reason is required.');
        }

        return DB::transaction(function () use ($payment, $admin, $reason) {
            $lockedPayment = Payment::where('id', $payment->id)->lockForUpdate()->firstOrFail();

            $lockedPayment->update([
                'status' => Payment::STATUS_REJECTED,
                'admin_note' => trim($reason),
                'verified_by' => $admin->id,
                'verified_at' => now(),
            ]);

            Notification::create([
                'id' => 'notif_rej_' . strtolower(Str::random(10)),
                'user_id' => $lockedPayment->user_id,
                'type' => 'payment_rejected',
                'title' => 'Payment Verification Action Needed',
                'message' => "Your payment submission for {$lockedPayment->internship->title} could not be verified: \"{$reason}\". Please check your transaction details and resubmit.",
                'is_read' => false,
                'link_path' => "/payments/checkout/{$lockedPayment->payment_reference}",
                'action_text' => 'Review & Resubmit',
            ]);

            AuditLog::log('payment.rejected', 'payment', $lockedPayment->id, [
                'payment_reference' => $lockedPayment->payment_reference,
                'reason' => $reason,
                'admin_id' => $admin->id,
            ], $admin->id);

            return $lockedPayment->fresh();
        });
    }
}
