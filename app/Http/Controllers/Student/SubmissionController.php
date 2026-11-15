<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class SubmissionController extends Controller
{
    /**
     * Display student submission history and status overview.
     */
    public function index(Request $request): Response
    {
        $user = $request->user();
        $initialProgramSlug = $request->query('internship') ?? $request->query('program');

        // Fetch user's enrollments with internship & tasks
        $enrollments = \App\Models\Enrollment::with(['internship.tasks' => function ($q) {
            $q->orderBy('task_number', 'asc');
        }])
            ->where('user_id', $user->id)
            ->get();

        $allUserSubmissions = Submission::with(['task', 'internship'])
            ->where('user_id', $user->id)
            ->orderBy('submitted_at', 'desc')
            ->get();

        $enrolledPrograms = $enrollments->map(function ($enrollment) use ($allUserSubmissions) {
            $program = $enrollment->internship;
            if (! $program) {
                return null;
            }

            $subs = $allUserSubmissions->where('internship_id', $program->id);

            return [
                'id' => $program->id,
                'slug' => $program->slug,
                'title' => $program->title,
                'discipline' => $program->discipline,
                'firstTaskId' => $program->tasks->first()?->id,
                'totalTasks' => $program->tasks->count() > 0 ? $program->tasks->count() : $program->total_tasks,
                'totalSubmissions' => $subs->count(),
                'approvedCount' => $subs->where('status', 'approved')->count(),
                'awaitingReviewCount' => $subs->whereIn('status', ['submitted', 'under_review'])->count(),
                'revisionRequestedCount' => $subs->where('status', 'revision_requested')->count(),
            ];
        })->filter()->values();

        $submissions = $allUserSubmissions->map(function ($sub) {
            $statusKey = match ($sub->status) {
                'approved' => 'approved',
                'under_review', 'submitted' => 'review',
                'revision_requested' => 'revision',
                default => 'draft',
            };

            $payload = $sub->submission_payload ?? [];
            $deliverableName = $payload['fileName'] ?? ($payload['githubUrl'] ?? ($payload['repositoryUrl'] ?? ($payload['liveUrl'] ?? null)));
            $downloadUrl = ! empty($payload['filePath']) ? route('submissions.download', $sub->id) : null;
            $githubUrl = $payload['githubUrl'] ?? ($payload['repositoryUrl'] ?? null);

            return [
                'id' => $sub->id,
                'uid' => '#' . strtoupper(substr($sub->task_id, 0, 2)) . '-' . str_pad($sub->task?->task_number ?? 1, 2, '0', STR_PAD_LEFT) . '-' . substr($sub->id, -2),
                'taskId' => $sub->task_id,
                'taskNumber' => $sub->task?->task_number ?? 1,
                'taskTitle' => $sub->task ? "Task {$sub->task->task_number} — {$sub->task->title}" : "Task {$sub->task_id}",
                'programId' => $sub->internship_id,
                'programSlug' => $sub->internship?->slug,
                'program' => $sub->internship?->title ?? 'Internship',
                'programKey' => $sub->internship?->slug ?? '',
                'submittedAt' => $sub->submitted_at?->format('M d, Y') ?? 'Recently',
                'status' => $statusKey,
                'statusRaw' => $sub->status,
                'statusLabel' => match ($statusKey) {
                    'approved' => 'Approved',
                    'review' => 'In review',
                    'revision' => 'Revision requested',
                    default => 'Draft',
                },
                'submissionType' => $sub->submission_type,
                'icon' => match ($sub->submission_type) {
                    'github_url' => 'code',
                    'spreadsheet' => 'table_chart',
                    'written_answer' => 'edit_note',
                    'cybersecurity_report' => 'security',
                    default => 'upload_file',
                },
                'deliverableName' => $deliverableName,
                'downloadUrl' => $downloadUrl,
                'githubUrl' => $githubUrl,
                'feedbackNotes' => $sub->general_notes,
                'revisionInstructions' => $sub->revision_instructions,
                'evaluation' => $sub->status === 'approved' ? '100% (Passed)' : ($sub->status === 'revision_requested' ? 'Action needed' : 'Pending review'),
                'reviewer' => $sub->reviewer_name ?? 'Review Committee',
            ];
        });

        return Inertia::render('student/MySubmissions', [
            'enrolledPrograms' => $enrolledPrograms,
            'submissions' => $submissions,
            'initialProgramSlug' => $initialProgramSlug,
        ]);
    }

    /**
     * Display submission feedback, rubric scorecards, and revision notes with IDOR protection.
     */
    public function show(Request $request, string $id): Response
    {
        $user = $request->user();

        $submissionModel = Submission::with(['task', 'internship', 'user'])
            ->where('id', $id)
            ->firstOrFail();

        // Strict IDOR Protection: only submission owner or platform admin can view
        if ($submissionModel->user_id !== $user->id && $user->role !== 'admin') {
            abort(403, 'Unauthorized: You do not have permission to view this submission.');
        }

        $submission = [
            'id' => $submissionModel->id,
            'taskId' => $submissionModel->task_id,
            'taskNumber' => $submissionModel->task->task_number,
            'taskTitle' => $submissionModel->task->title,
            'programId' => $submissionModel->internship_id,
            'programTitle' => $submissionModel->internship->title,
            'discipline' => $submissionModel->internship->discipline,
            'submittedAt' => $submissionModel->submitted_at?->format('M d, Y h:i A') ?? 'Recently',
            'status' => $submissionModel->status,
            'submissionType' => $submissionModel->submission_type,
            'submissionPayload' => $submissionModel->submission_payload ?? [],
            'feedback' => $submissionModel->reviewed_at ? [
                'reviewerName' => $submissionModel->reviewer_name,
                'reviewerRole' => $submissionModel->reviewer_role,
                'reviewedAt' => $submissionModel->reviewed_at?->diffForHumans(),
                'generalNotes' => $submissionModel->general_notes,
                'revisionRequired' => (bool) $submissionModel->revision_required,
                'revisionInstructions' => $submissionModel->revision_instructions,
                'rubricScores' => $submissionModel->rubric_scores ?? [],
            ] : null,
        ];

        return Inertia::render('student/SubmissionDetailAndFeedback', [
            'id' => $submissionModel->id,
            'submission' => $submission,
        ]);
    }

    /**
     * Download or view deliverable file with IDOR ownership and admin authorization.
     */
    public function download(Request $request, string $id)
    {
        $user = $request->user();
        $submission = Submission::findOrFail($id);

        if ($submission->user_id !== $user->id && $user->role !== 'admin') {
            abort(403, 'Unauthorized access to deliverable file.');
        }

        $payload = $submission->submission_payload;
        $path = $payload['filePath'] ?? $payload['fileUrl'] ?? null;

        if (! $path || ! Storage::disk('local')->exists($path)) {
            return back()->with('error', 'File not found or storage path has expired.');
        }

        return Storage::disk('local')->download($path, $payload['fileName'] ?? 'submission-deliverable');
    }
}
