<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Notification;
use App\Models\Submission;
use App\Services\CertificateService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class SubmissionReviewController extends Controller
{
    /**
     * Display the admin submissions review queue.
     */
    public function index(Request $request): Response
    {
        $statusFilter = $request->query('status', 'all');
        $search = $request->query('search');

        $query = Submission::with(['user', 'task', 'internship'])
            ->orderBy('submitted_at', 'desc');

        if ($statusFilter && $statusFilter !== 'all') {
            if ($statusFilter === 'pending') {
                $query->whereIn('status', ['submitted', 'under_review']);
            } else {
                $query->where('status', $statusFilter);
            }
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', function ($uq) use ($search) {
                    $uq->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                })->orWhereHas('task', function ($tq) use ($search) {
                    $tq->where('title', 'like', "%{$search}%");
                })->orWhereHas('internship', function ($iq) use ($search) {
                    $iq->where('title', 'like', "%{$search}%");
                });
            });
        }

        $submissions = $query->get()->map(function ($sub) {
            return [
                'id' => $sub->id,
                'studentName' => $sub->user->name,
                'studentEmail' => $sub->user->email,
                'studentAvatar' => $sub->user->avatar ?? null,
                'programTitle' => $sub->internship->title,
                'discipline' => $sub->internship->discipline,
                'taskNumber' => $sub->task->task_number,
                'taskTitle' => $sub->task->title,
                'submissionType' => $sub->submission_type,
                'status' => $sub->status,
                'submittedAt' => $sub->submitted_at?->diffForHumans() ?? 'Recently',
                'reviewedAt' => $sub->reviewed_at?->diffForHumans(),
                'reviewerName' => $sub->reviewer_name,
                'revisionRequired' => (bool) $sub->revision_required,
            ];
        });

        $counts = [
            'all' => Submission::count(),
            'pending' => Submission::whereIn('status', ['submitted', 'under_review'])->count(),
            'revision_requested' => Submission::where('status', 'revision_requested')->count(),
            'approved' => Submission::where('status', 'approved')->count(),
        ];

        return Inertia::render('admin/ReviewQueue', [
            'submissions' => $submissions,
            'counts' => $counts,
            'filters' => [
                'status' => $statusFilter,
                'search' => $search ?: '',
            ],
        ]);
    }

    /**
     * Display a specific submission in the evaluation console.
     */
    public function show(string $id): Response
    {
        $submission = Submission::with(['user', 'task', 'internship'])
            ->where('id', $id)
            ->firstOrFail();

        // Mark as under_review if currently submitted
        if ($submission->status === 'submitted') {
            $submission->update(['status' => 'under_review']);
        }

        $taskRubric = $submission->task->rubric ?? [
            ['criterion' => 'Requirements & Completeness', 'points' => 5],
            ['criterion' => 'Technical Execution & Accuracy', 'points' => 5],
            ['criterion' => 'Documentation & Structure', 'points' => 5],
        ];

        return Inertia::render('admin/ReviewDetail', [
            'submission' => [
                'id' => $submission->id,
                'status' => $submission->status,
                'submissionType' => $submission->submission_type,
                'submissionPayload' => $submission->submission_payload ?? [],
                'submittedAt' => $submission->submitted_at?->format('M d, Y h:i A') ?? 'Recently',
                'reviewedAt' => $submission->reviewed_at?->format('M d, Y h:i A'),
                'reviewerName' => $submission->reviewer_name ?? 'Dr. Aruna Shakya',
                'reviewerRole' => $submission->reviewer_role ?? 'Senior Academic Evaluator',
                'generalNotes' => $submission->general_notes,
                'revisionRequired' => (bool) $submission->revision_required,
                'revisionInstructions' => $submission->revision_instructions,
                'rubricScores' => $submission->rubric_scores ?? [],
                'student' => [
                    'id' => $submission->user->id,
                    'name' => $submission->user->name,
                    'email' => $submission->user->email,
                    'institution' => $submission->user->institution,
                    'degree' => $submission->user->degree,
                ],
                'task' => [
                    'id' => $submission->task->id,
                    'taskNumber' => $submission->task->task_number,
                    'title' => $submission->task->title,
                    'shortDescription' => $submission->task->short_description,
                    'instructions' => $submission->task->instructions,
                    'submissionType' => $submission->task->submission_type,
                    'deliverables' => $submission->task->deliverables ?? [],
                    'rubric' => $taskRubric,
                ],
                'internship' => [
                    'id' => $submission->internship->id,
                    'title' => $submission->internship->title,
                    'discipline' => $submission->internship->discipline,
                    'totalTasks' => $submission->internship->total_tasks,
                ],
            ],
        ]);
    }

    /**
     * Submit an evaluation (Approval or Revision Request) with rubric scores.
     */
    public function evaluate(Request $request, string $id): RedirectResponse
    {
        $submission = Submission::with(['user', 'task', 'internship'])
            ->where('id', $id)
            ->firstOrFail();

        $validated = $request->validate([
            'decision' => 'nullable|in:approved,revision_requested',
            'status' => 'nullable|in:approved,revision_requested',
            'reviewer_name' => 'nullable|string|max:255',
            'reviewerName' => 'nullable|string|max:255',
            'reviewer_role' => 'nullable|string|max:255',
            'reviewerRole' => 'nullable|string|max:255',
            'general_notes' => 'nullable|string',
            'generalNotes' => 'nullable|string',
            'revision_instructions' => 'nullable|string',
            'revisionInstructions' => 'nullable|string',
            'rubric_scores' => 'nullable|array',
            'rubricScores' => 'nullable|array',
        ]);

        $decision = $validated['decision'] ?? $validated['status'] ?? 'approved';
        $reviewerName = $validated['reviewer_name'] ?? $validated['reviewerName'] ?? ($request->user()?->name ?? 'Dr. Aruna Shakya');
        $reviewerRole = $validated['reviewer_role'] ?? $validated['reviewerRole'] ?? 'Senior Academic Evaluator';
        $generalNotes = $validated['general_notes'] ?? $validated['generalNotes'] ?? 'Submission evaluated.';
        $revisionInstructions = $validated['revision_instructions'] ?? $validated['revisionInstructions'] ?? $generalNotes;
        $rubricScores = $validated['rubric_scores'] ?? $validated['rubricScores'] ?? [];

        $isApproved = $decision === 'approved';

        DB::transaction(function () use ($submission, $decision, $reviewerName, $reviewerRole, $generalNotes, $revisionInstructions, $rubricScores, $isApproved) {
            $submission->update([
                'status' => $decision,
                'reviewed_at' => now(),
                'reviewer_name' => $reviewerName,
                'reviewer_role' => $reviewerRole,
                'general_notes' => $generalNotes,
                'revision_required' => ! $isApproved,
                'revision_instructions' => ! $isApproved ? $revisionInstructions : null,
                'rubric_scores' => $rubricScores,
            ]);

            $user = $submission->user;
            $internship = $submission->internship;
            $task = $submission->task;

            if ($isApproved) {
                // Update enrollment progress
                $enrollment = Enrollment::where('user_id', $user->id)
                    ->where('internship_id', $internship->id)
                    ->first();

                if ($enrollment) {
                    // Count distinct approved tasks for this user & internship
                    $approvedTasksCount = Submission::where('user_id', $user->id)
                        ->where('internship_id', $internship->id)
                        ->where('status', 'approved')
                        ->distinct('task_id')
                        ->count('task_id');

                    $enrollment->completed_tasks = $approvedTasksCount;

                    $totalTasks = max(1, $internship->total_tasks ?: 1);
                    $progressPercent = min(100.0, round(($approvedTasksCount / $totalTasks) * 100, 2));
                    $enrollment->progress_percent = $progressPercent;

                    // Check for certificate milestone completion
                    if ($approvedTasksCount >= $internship->total_tasks && $internship->total_tasks > 0) {
                        $enrollment->status = 'completed';
                        $enrollment->completed_at = now();
                        $enrollment->save();

                        // Automatically generate and issue certificate
                        CertificateService::issueForEnrollment($enrollment);
                    } else {
                        $enrollment->save();
                    }
                }

                // Send notification to student
                Notification::create([
                    'id' => 'notif_' . strtolower(Str::random(10)),
                    'user_id' => $user->id,
                    'type' => 'submission_approved',
                    'title' => "Task {$task->task_number} Approved: {$task->title}",
                    'message' => "Excellent work! Your submission has been approved by {$reviewerName}.",
                    'is_read' => false,
                    'link_path' => "/submissions/{$submission->id}",
                    'action_text' => 'View Scorecard',
                ]);
            } else {
                // Send revision request notification
                $notesSnippet = Str::limit($generalNotes, 120);
                Notification::create([
                    'id' => 'notif_' . strtolower(Str::random(10)),
                    'user_id' => $user->id,
                    'type' => 'revision_requested',
                    'title' => "Revision Requested: Task {$task->task_number}",
                    'message' => "Mentor {$reviewerName} requested a revision: \"{$notesSnippet}\"",
                    'is_read' => false,
                    'link_path' => "/submissions/{$submission->id}",
                    'action_text' => 'Review & Resubmit',
                ]);
            }
        });

        if ($isApproved) {
            return redirect()->route('admin.submissions.index')
                ->with('success', "Submission for '{$submission->task->title}' approved successfully.");
        } else {
            return redirect()->route('admin.submissions.index')
                ->with('warning', "Revision requested for '{$submission->task->title}'. Student has been notified.");
        }
    }
}

