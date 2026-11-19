<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\PaymentSetting;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PaymentCheckoutController extends Controller
{
    public function __construct(
        private PaymentService $paymentService
    ) {}

    /**
     * Resolve latest active payment checkout for student if accessed without reference.
     */
    public function latestCheckout(Request $request): RedirectResponse
    {
        $user = $request->user();
        $latestPayment = Payment::where('user_id', $user->id)
            ->whereIn('status', [Payment::STATUS_PENDING, Payment::STATUS_UNDER_REVIEW, Payment::STATUS_REJECTED])
            ->latest()
            ->first();

        if ($latestPayment) {
            return redirect()->route('payments.checkout', $latestPayment->payment_reference);
        }

        return redirect()->route('explore')->with('info', 'Please select an internship to enroll.');
    }

    /**
     * Display the QR payment checkout and submission screen for a student.
     */
    public function checkout(Request $request, string $paymentReference): Response|RedirectResponse
    {
        $user = $request->user();

        // Gracefully recover if student hits /payments/checkout/undefined or empty reference
        if ($paymentReference === 'undefined' || empty(trim($paymentReference))) {
            $latestPayment = Payment::where('user_id', $user->id)
                ->whereIn('status', [Payment::STATUS_PENDING, Payment::STATUS_UNDER_REVIEW, Payment::STATUS_REJECTED])
                ->latest()
                ->first();

            if ($latestPayment) {
                return redirect()->route('payments.checkout', $latestPayment->payment_reference);
            }

            return redirect()->route('explore')->with('info', 'Please select an internship to enroll.');
        }

        $payment = Payment::with('internship')
            ->where('payment_reference', $paymentReference)
            ->firstOrFail();

        // IDOR Authorization: only payment owner or admin can view checkout
        if ($payment->user_id !== $user->id && $user->role !== 'admin') {
            abort(403, 'Unauthorized access to payment checkout.');
        }

        // If payment is already approved, student is already enrolled
        if ($payment->isApproved()) {
            return redirect()->route('internships.show', $payment->internship->slug)
                ->with('success', 'Your payment has already been verified and your enrollment is active.');
        }

        $settings = PaymentSetting::getSettings();

        return Inertia::render('student/PaymentCheckout', [
            'payment' => [
                'id' => $payment->id,
                'paymentReference' => $payment->payment_reference,
                'reference' => $payment->payment_reference,
                'payment_reference' => $payment->payment_reference,
                'amount' => (float) $payment->amount,
                'currency' => $payment->currency,
                'status' => $payment->status,
                'transactionId' => $payment->transaction_id,
                'paymentDate' => $payment->payment_date?->format('Y-m-d'),
                'submittedAt' => $payment->submitted_at?->format('M d, Y h:i A'),
                'adminNote' => $payment->admin_note,
                'hasScreenshot' => !empty($payment->payment_screenshot_path),
                'resubmissionCount' => count($payment->resubmission_history ?? []),
            ],
            'internship' => [
                'id' => $payment->internship->id,
                'slug' => $payment->internship->slug,
                'title' => $payment->internship->title,
                'discipline' => $payment->internship->discipline,
                'estimatedDuration' => $payment->internship->estimated_duration,
                'description' => $payment->internship->description,
                'shortDescription' => $payment->internship->short_description,
            ],
            'settings' => [
                'merchantName' => $settings->merchant_name,
                'providerName' => $settings->provider_name,
                'accountInformation' => $settings->account_information,
                'paymentInstructions' => $settings->payment_instructions,
                'qrImageUrl' => $settings->qr_image_url,
                'paymentMethodEnabled' => (bool) $settings->payment_method_enabled,
            ],
        ]);
    }

    /**
     * Handle submission of transaction reference and payment screenshot.
     */
    public function submit(Request $request, string $paymentReference): RedirectResponse
    {
        $user = $request->user();

        $payment = Payment::with('internship')
            ->where('payment_reference', $paymentReference)
            ->firstOrFail();

        // IDOR Check
        if ($payment->user_id !== $user->id) {
            abort(403, 'Unauthorized access to submit payment.');
        }

        $validated = $request->validate([
            'transaction_id' => 'required|string|max:100',
            'payment_date' => 'required|date|before_or_equal:today',
            'screenshot' => 'required|file|mimes:png,jpg,jpeg,webp|max:10240',
        ]);

        $this->paymentService->submitPayment(
            $payment,
            $validated['transaction_id'],
            $validated['payment_date'],
            $request->file('screenshot')
        );

        return redirect()->route('payments.checkout', $payment->payment_reference)
            ->with('success', 'Your payment details have been submitted. Our team will verify your payment before activating your internship enrollment.');
    }

    /**
     * Display student's own payment transaction history.
     */
    public function history(Request $request): Response
    {
        $user = $request->user();

        $payments = Payment::with('internship')
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($p) {
                return [
                    'id' => $p->id,
                    'paymentReference' => $p->payment_reference,
                    'reference' => $p->payment_reference,
                    'payment_reference' => $p->payment_reference,
                    'internshipTitle' => $p->internship?->title ?? 'Internship Program',
                    'internshipSlug' => $p->internship?->slug,
                    'amount' => (float) $p->amount,
                    'currency' => $p->currency,
                    'transactionId' => $p->transaction_id,
                    'paymentDate' => $p->payment_date?->format('M d, Y'),
                    'submittedAt' => $p->submitted_at?->format('M d, Y h:i A'),
                    'status' => $p->status,
                    'adminNote' => $p->admin_note,
                    'hasScreenshot' => !empty($p->payment_screenshot_path),
                ];
            });

        return Inertia::render('student/PaymentHistory', [
            'payments' => $payments,
        ]);
    }

    /**
     * Securely download or view payment screenshot with authorization check.
     */
    public function downloadScreenshot(Request $request, string $paymentReference): BinaryFileResponse
    {
        $user = $request->user();

        $payment = Payment::where('payment_reference', $paymentReference)->firstOrFail();

        if ($payment->user_id !== $user->id && $user->role !== 'admin') {
            abort(403, 'Unauthorized access to payment receipt screenshot.');
        }

        $path = $payment->payment_screenshot_path;
        if (!$path || !Storage::disk('local')->exists($path)) {
            abort(404, 'Payment receipt screenshot file not found.');
        }

        return response()->file(Storage::disk('local')->path($path));
    }
}

