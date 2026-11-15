<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Enrollment;
use App\Models\Internship;
use App\Models\Notification;
use App\Models\Submission;
use App\Models\Task;
use App\Models\User;
use App\Services\CertificateService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class SubmissionReviewController extends Controller
{
    /**
     * Display the admin submissions review queue supporting 4-level navigation:
     * - Level 1: Student Directory (default)
     * - Level 2: Selected Student Profile & Enrolled Programs (?student={id})
     * - Level 3: Selected Internship Task Status Matrix (?student={id}&internship={id})
     * - Flat Feed View: Global Submissions Stream (?view=feed)
     */
    public function index(Request $request): Response
    {
        $studentId = $request->query('student');
        $internshipId = $request->query('internship');
        $view = $request->query('view');

        // LEVEL 3 — Selected Internship Task Status Matrix
        if ($studentId && $internshipId) {
            $student = User::where('id', $studentId)
                ->where('role', 'student')
                ->firstOrFail();

            $internship = Internship::with(['tasks' => fn ($q) => $q->orderBy('task_number', 'asc')])
                ->where('id', $internshipId)
                ->orWhere('slug', $internshipId)
                ->firstOrFail();

            $enrollment = Enrollment::where('user_id', $student->id)
                ->where('internship_id', $internship->id)
                ->first();

            $submissions = Submission::where('user_id', $student->id)
                ->where('internship_id', $internship->id)
                ->get()
                ->keyBy('task_id');

            $tasksMatrix = $internship->tasks->map(function ($task) use ($submissions) {
                $sub = $submissions->get($task->id);
                $status = $sub ? $sub->status : 'not_started';
                $payload = $sub?->submission_payload ?? [];

                return [
                    'taskId' => $task->id,
                    'taskNumber' => $task->task_number,
                    'title' => $task->title,
                    'shortDescription' => $task->short_description,
                    'submissionType' => $task->submission_type,
                    'estimatedHours' => $task->estimated_hours,
                    'deliverables' => $task->deliverables ?? [],
                    'status' => $status,
                    'submission' => $sub ? [
                        'id' => $sub->id,
                        'status' => $sub->status,
                        'submittedAt' => $sub->submitted_at?->format('M d, Y h:i A') ?? 'Recently',
                        'reviewedAt' => $sub->reviewed_at?->format('M d, Y h:i A'),
                        'reviewerName' => $sub->reviewer_name,
                        'revisionRequired' => (bool) $sub->revision_required,
                        'generalNotes' => $sub->general_notes,
                        'revisionInstructions' => $sub->revision_instructions,
                        'deliverableName' => $payload['fileName'] ?? ($payload['githubUrl'] ?? ($payload['repoUrl'] ?? 'Deliverable Document')),
                    ] : null,
                ];
            });

            return Inertia::render('admin/ReviewQueue', [
                'viewLevel' => 3,
                'student' => [
                    'id' => $student->id,
                    'name' => $student->name,
                    'email' => $student->email,
                    'institution' => $student->institution ?? 'Tribhuvan University',
                    'degree' => $student->degree ?? 'B.Sc. Computer Science',
                    'avatar' => $student->avatar,
                ],
                'internship' => [
                    'id' => $internship->id,
                    'slug' => $internship->slug,
                    'title' => $internship->title,
                    'discipline' => $internship->discipline,
                    'level' => $internship->level,
                    'totalTasks' => $internship->tasks->count(),
                    'completedTasks' => $enrollment?->completed_tasks ?? 0,
                    'progressPercent' => (float) ($enrollment?->progress_percent ?? 0),
                    'enrollmentStatus' => $enrollment?->status ?? 'in_progress',
                ],
                'tasksMatrix' => $tasksMatrix,
            ]);
        }

        // LEVEL 2 — Selected Student Profile & Enrolled Programs
        if ($studentId && ! $internshipId) {
            $student = User::where('id', $studentId)
                ->where('role', 'student')
                ->firstOrFail();

            $enrollments = Enrollment::with(['internship.tasks'])
                ->where('user_id', $student->id)
                ->get();

            $studentSubmissions = Submission::where('user_id', $student->id)->get();

            $programs = $enrollments->map(function ($enrollment) use ($studentSubmissions) {
                $internship = $enrollment->internship;
                $progSubs = $studentSubmissions->where('internship_id', $internship->id);

                $totalTasks = $internship->tasks->count() > 0 ? $internship->tasks->count() : $internship->total_tasks;
                $approvedCount = $progSubs->where('status', 'approved')->count();
                $pendingCount = $progSubs->whereIn('status', ['submitted', 'under_review'])->count();
                $revisionsCount = $progSubs->where('status', 'revision_requested')->count();

                return [
                    'enrollmentId' => $enrollment->id,
                    'internshipId' => $internship->id,
                    'slug' => $internship->slug,
                    'title' => $internship->title,
                    'discipline' => $internship->discipline,
                    'level' => $internship->level,
                    'totalTasks' => $totalTasks,
                    'completedTasks' => $enrollment->completed_tasks ?? $approvedCount,
                    'progressPercent' => (float) $enrollment->progress_percent,
                    'status' => $enrollment->status,
                    'pendingCount' => $pendingCount,
                    'revisionsCount' => $revisionsCount,
                    'approvedCount' => $approvedCount,
                    'enrolledAt' => $enrollment->enrolled_at?->format('M d, Y') ?? 'Recently',
                    'completedAt' => $enrollment->completed_at?->format('M d, Y'),
                ];
            });

            return Inertia::render('admin/ReviewQueue', [
                'viewLevel' => 2,
                'student' => [
                    'id' => $student->id,
                    'name' => $student->name,
                    'email' => $student->email,
                    'institution' => $student->institution ?? 'Tribhuvan University',
                    'degree' => $student->degree ?? 'B.Sc. Computer Science',
                    'avatar' => $student->avatar,
                    'totalPrograms' => $enrollments->count(),
                    'totalApprovedTasks' => $studentSubmissions->where('status', 'approved')->count(),
                    'totalPendingReviews' => $studentSubmissions->whereIn('status', ['submitted', 'under_review'])->count(),
                    'totalRevisions' => $studentSubmissions->where('status', 'revision_requested')->count(),
                ],
                'programs' => $programs,
            ]);
        }

        // GLOBAL FEED VIEW (Optional flat stream for admins)
        if ($view === 'feed') {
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
                    'studentId' => $sub->user->id,
                    'studentName' => $sub->user->name,
                    'studentEmail' => $sub->user->email,
                    'studentAvatar' => $sub->user->avatar ?? null,
                    'programId' => $sub->internship->id,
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
                'viewLevel' => 1,
                'viewMode' => 'feed',
                'submissions' => $submissions,
                'counts' => $counts,
                'filters' => [
                    'status' => $statusFilter,
                    'search' => $search ?: '',
                ],
            ]);
        }

        // LEVEL 1 — STUDENT DIRECTORY (Default Admin Review Queue Experience)
        $statusFilter = $request->query('status', 'all');
        $search = $request->query('search');

        $studentsQuery = User::where('role', 'student')
            ->with(['enrollments.internship', 'submissions']);

        if ($search) {
            $studentsQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('institution', 'like', "%{$search}%");
            });
        }

        $allStudents = $studentsQuery->get();

        $students = $allStudents->map(function ($student) {
            $enrolledCount = $student->enrollments->count();
            $pendingCount = $student->submissions->whereIn('status', ['submitted', 'under_review'])->count();
            $revisionsCount = $student->submissions->where('status', 'revision_requested')->count();
            $approvedCount = $student->submissions->where('status', 'approved')->count();
            $completedCount = $student->enrollments->where('status', 'completed')->count();

            return [
                'id' => $student->id,
                'name' => $student->name,
                'email' => $student->email,
                'institution' => $student->institution ?? 'Tribhuvan University',
                'degree' => $student->degree ?? 'B.Sc. Computer Science',
                'avatar' => $student->avatar,
                'enrolledCount' => $enrolledCount,
                'pendingCount' => $pendingCount,
                'revisionsCount' => $revisionsCount,
                'approvedCount' => $approvedCount,
                'completedCount' => $completedCount,
                'lastSubmission' => $student->submissions->sortByDesc('submitted_at')->first()?->submitted_at?->diffForHumans() ?? 'No submissions',
            ];
        });

        if ($statusFilter === 'pending') {
            $students = $students->filter(fn ($s) => $s['pendingCount'] > 0)->values();
        } elseif ($statusFilter === 'revision_requested') {
            $students = $students->filter(fn ($s) => $s['revisionsCount'] > 0)->values();
        } elseif ($statusFilter === 'approved') {
            $students = $students->filter(fn ($s) => $s['approvedCount'] > 0)->values();
        } elseif ($statusFilter === 'completed') {
            $students = $students->filter(fn ($s) => $s['completedCount'] > 0)->values();
        }

        $counts = [
            'all' => $allStudents->count(),
            'pending' => $allStudents->filter(fn ($s) => $s->submissions->whereIn('status', ['submitted', 'under_review'])->count() > 0)->count(),
            'revision_requested' => $allStudents->filter(fn ($s) => $s->submissions->where('status', 'revision_requested')->count() > 0)->count(),
            'approved' => $allStudents->filter(fn ($s) => $s->submissions->where('status', 'approved')->count() > 0)->count(),
            'completed' => $allStudents->filter(fn ($s) => $s->enrollments->where('status', 'completed')->count() > 0)->count(),
        ];

        return Inertia::render('admin/ReviewQueue', [
            'viewLevel' => 1,
            'viewMode' => 'directory',
            'students' => $students,
            'counts' => $counts,
            'filters' => [
                'status' => $statusFilter,
                'search' => $search ?: '',
            ],
        ]);
    }

    /**
     * Display a specific submission in the evaluation console (Level 4 Workspace).
     */
    public function show(Request $request, string $id): Response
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

        $payload = $submission->submission_payload ?? [];
        $hasFile = ! empty($payload['filePath']) || ! empty($payload['fileUrl']);
        $downloadUrl = $hasFile ? route('admin.submissions.download', $submission->id) : null;

        return Inertia::render('admin/ReviewDetail', [
            'submission' => [
                'id' => $submission->id,
                'status' => $submission->status,
                'submissionType' => $submission->submission_type,
                'submissionPayload' => $payload,
                'downloadUrl' => $downloadUrl,
                'submittedAt' => $submission->submitted_at?->format('M d, Y h:i A') ?? 'Recently',
                'reviewedAt' => $submission->reviewed_at?->format('M d, Y h:i A'),
                'reviewerName' => $submission->reviewer_name ?? ($request->user()?->name ?? 'Dr. Aruna Shakya'),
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
                    'slug' => $submission->internship->slug,
                    'title' => $submission->internship->title,
                    'discipline' => $submission->internship->discipline,
                    'totalTasks' => $submission->internship->total_tasks,
                ],
            ],
        ]);
    }

    /**
     * Download deliverable file for administrative inspection with path traversal protection.
     */
    public function download(Request $request, string $id)
    {
        $user = $request->user();
        if (! $user || $user->role !== 'admin') {
            abort(403, 'Unauthorized access: Admin role required to inspect deliverables.');
        }

        $submission = Submission::findOrFail($id);
        $payload = $submission->submission_payload ?? [];
        $path = $payload['filePath'] ?? $payload['fileUrl'] ?? null;

        if (! $path) {
            return back()->with('error', 'No downloadable file was uploaded for this deliverable.');
        }

        // Strict path traversal defense
        if (str_contains($path, '..') || str_starts_with($path, '/') || str_starts_with($path, '\\')) {
            abort(403, 'Invalid file path: Directory traversal detected.');
        }

        if (! Storage::disk('local')->exists($path)) {
            return back()->with('error', 'The requested file could not be found in storage or has expired.');
        }

        $storageRoot = realpath(Storage::disk('local')->path(''));
        $fullPath = realpath(Storage::disk('local')->path($path));

        if (! $fullPath || ! str_starts_with($fullPath, $storageRoot)) {
            abort(403, 'Unauthorized file path traversal.');
        }

        $fileName = $payload['fileName'] ?? $payload['reportFileName'] ?? "deliverable-{$submission->id}." . pathinfo($path, PATHINFO_EXTENSION);

        return Storage::disk('local')->download($path, $fileName);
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

        AuditLog::log('submission.evaluated', 'submission', $submission->id, [
            'decision' => $decision,
            'reviewer_name' => $reviewerName,
            'student_id' => $submission->user_id,
            'internship_id' => $submission->internship_id,
            'task_id' => $submission->task_id,
        ]);

        if ($isApproved) {
            return redirect()->route('admin.submissions.index', [
                'student' => $submission->user_id,
                'internship' => $submission->internship_id,
            ])->with('success', "Submission for '{$submission->task->title}' approved successfully.");
        } else {
            return redirect()->route('admin.submissions.index', [
                'student' => $submission->user_id,
                'internship' => $submission->internship_id,
            ])->with('warning', "Revision requested for '{$submission->task->title}'. Student has been notified.");
        }
    }
}
