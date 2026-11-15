<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Internship;
use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PaymentVerificationController extends Controller
{
    public function __construct(
        private PaymentService $paymentService
    ) {}

    /**
     * Display the admin payment verification queue with statistics and filters.
     */
    public function index(Request $request): Response
    {
        $statusFilter = $request->query('status');
        $internshipFilter = $request->query('internship');
        $search = $request->query('search');

        $query = Payment::with(['user', 'internship', 'verifiedBy'])
            ->orderBy('created_at', 'desc');

        if ($statusFilter && $statusFilter !== 'all') {
            $query->where('status', $statusFilter);
        }

        if ($internshipFilter && $internshipFilter !== 'all') {
            $query->where('internship_id', $internshipFilter);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('payment_reference', 'like', "%{$search}%")
                    ->orWhere('transaction_id', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    })
                    ->orWhereHas('internship', function ($iq) use ($search) {
                        $iq->where('title', 'like', "%{$search}%");
                    });
            });
        }

        $payments = $query->get()->map(function ($p) {
            return [
                'id' => $p->id,
                'paymentReference' => $p->payment_reference,
                'student' => [
                    'id' => $p->user?->id,
                    'name' => $p->user?->name ?? 'Unknown Student',
                    'email' => $p->user?->email,
                ],
                'internship' => [
                    'id' => $p->internship?->id,
                    'title' => $p->internship?->title ?? 'Internship Program',
                    'slug' => $p->internship?->slug,
                    'discipline' => $p->internship?->discipline,
                ],
                'amount' => (float) $p->amount,
                'currency' => $p->currency,
                'transactionId' => $p->transaction_id,
                'paymentDate' => $p->payment_date?->format('M d, Y'),
                'submittedAt' => $p->submitted_at?->format('M d, Y h:i A'),
                'status' => $p->status,
                'adminNote' => $p->admin_note,
                'verifiedBy' => $p->verifiedBy?->name,
                'verifiedAt' => $p->verified_at?->format('M d, Y h:i A'),
                'hasScreenshot' => !empty($p->payment_screenshot_path),
                'screenshotUrl' => !empty($p->payment_screenshot_path) ? route('admin.payments.screenshot', $p->id) : null,
            ];
        });

        // Compute dashboard statistics from actual database records
        $totalPayments = Payment::count();
        $pendingCount = Payment::where('status', Payment::STATUS_PENDING)->count();
        $underReviewCount = Payment::where('status', Payment::STATUS_UNDER_REVIEW)->count();
        $approvedCount = Payment::where('status', Payment::STATUS_APPROVED)->count();
        $rejectedCount = Payment::where('status', Payment::STATUS_REJECTED)->count();
        $totalCollectedNpr = (float) Payment::where('status', Payment::STATUS_APPROVED)
            ->where('currency', 'NPR')
            ->sum('amount');

        $internshipsList = Internship::select('id', 'title')->get();

        return Inertia::render('admin/PaymentVerificationQueue', [
            'payments' => $payments,
            'stats' => [
                'totalPayments' => $totalPayments,
                'pendingCount' => $pendingCount,
                'underReviewCount' => $underReviewCount,
                'approvedCount' => $approvedCount,
                'rejectedCount' => $rejectedCount,
                'totalCollectedNpr' => $totalCollectedNpr,
            ],
            'filters' => [
                'status' => $statusFilter ?: 'all',
                'internship' => $internshipFilter ?: 'all',
                'search' => $search ?: '',
            ],
            'internships' => $internshipsList,
        ]);
    }

    /**
     * Show detailed review page for a single payment.
     */
    public function show(string $id): Response
    {
        $payment = Payment::with(['user', 'internship', 'verifiedBy'])->findOrFail($id);

        $existingEnrollment = Enrollment::where('user_id', $payment->user_id)
            ->where('internship_id', $payment->internship_id)
            ->first();

        return Inertia::render('admin/PaymentDetail', [
            'payment' => [
                'id' => $payment->id,
                'paymentReference' => $payment->payment_reference,
                'amount' => (float) $payment->amount,
                'currency' => $payment->currency,
                'provider' => $payment->provider,
                'transactionId' => $payment->transaction_id,
                'paymentDate' => $payment->payment_date?->format('M d, Y'),
                'submittedAt' => $payment->submitted_at?->format('M d, Y h:i A'),
                'status' => $payment->status,
                'adminNote' => $payment->admin_note,
                'verifiedBy' => $payment->verifiedBy?->name,
                'verifiedAt' => $payment->verified_at?->format('M d, Y h:i A'),
                'hasScreenshot' => !empty($payment->payment_screenshot_path),
                'screenshotUrl' => !empty($payment->payment_screenshot_path) ? route('admin.payments.screenshot', $payment->id) : null,
                'resubmissionHistory' => $payment->resubmission_history ?? [],
            ],
            'student' => [
                'id' => $payment->user?->id,
                'name' => $payment->user?->name,
                'email' => $payment->user?->email,
                'institution' => $payment->user?->institution ?? 'Tribhuvan University',
                'degree' => $payment->user?->degree ?? 'Student',
            ],
            'internship' => [
                'id' => $payment->internship?->id,
                'slug' => $payment->internship?->slug,
                'title' => $payment->internship?->title,
                'discipline' => $payment->internship?->discipline,
                'fee' => (float) $payment->internship?->enrollment_fee,
            ],
            'existingEnrollment' => $existingEnrollment ? [
                'id' => $existingEnrollment->id,
                'status' => $existingEnrollment->status,
                'progressPercent' => (float) $existingEnrollment->progress_percent,
            ] : null,
        ]);
    }

    /**
     * Approve a payment and activate enrollment.
     */
    public function approve(Request $request, string $id): RedirectResponse
    {
        $payment = Payment::with(['internship', 'user'])->findOrFail($id);
        $admin = $request->user();

        $validated = $request->validate([
            'note' => 'nullable|string|max:500',
        ]);

        $result = $this->paymentService->approvePayment($payment, $admin, $validated['note'] ?? null);

        if ($result['already_approved']) {
            return redirect()->back()->with('info', "Payment {$payment->payment_reference} is already approved.");
        }

        return redirect()->back()->with('success', "Payment {$payment->payment_reference} verified. Enrollment in '{$payment->internship->title}' is now active.");
    }

    /**
     * Reject a payment with a mandatory reason.
     */
    public function reject(Request $request, string $id): RedirectResponse
    {
        $payment = Payment::with(['internship', 'user'])->findOrFail($id);
        $admin = $request->user();

        $validated = $request->validate([
            'reason' => 'nullable|string|max:1000',
            'note' => 'nullable|string|max:1000',
        ]);

        $reason = $validated['reason'] ?? $validated['note'] ?? null;
        if (empty($reason)) {
            return redirect()->back()->withErrors(['reason' => 'A rejection reason is required.']);
        }

        $this->paymentService->rejectPayment($payment, $admin, $reason);

        return redirect()->back()->with('warning', "Payment {$payment->payment_reference} rejected. Student has been notified to correct and resubmit.");
    }

    /**
     * Authorize and serve private payment screenshot to admin.
     */
    public function screenshot(Request $request, string $id): BinaryFileResponse
    {
        $payment = Payment::findOrFail($id);

        $path = $payment->payment_screenshot_path;
        if (!$path || !Storage::disk('local')->exists($path)) {
            abort(404, 'Payment receipt screenshot file not found.');
        }

        return response()->file(Storage::disk('local')->path($path));
    }
}
