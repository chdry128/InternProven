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

        $submissions = Submission::with(['task', 'internship'])
            ->where('user_id', $user->id)
            ->orderBy('submitted_at', 'desc')
            ->get()
            ->map(function ($sub) {
                $statusKey = match ($sub->status) {
                    'approved' => 'approved',
                    'under_review' => 'review',
                    'revision_requested' => 'revision',
                    default => 'draft',
                };

                return [
                    'id' => $sub->id,
                    'uid' => '#' . strtoupper(substr($sub->task_id, 0, 2)) . '-' . str_pad($sub->task->task_number, 2, '0', STR_PAD_LEFT) . '-' . substr($sub->id, -2),
                    'taskTitle' => "Task {$sub->task->task_number} — {$sub->task->title}",
                    'program' => $sub->internship->title,
                    'programKey' => strtolower(explode(' ', $sub->internship->title)[0]),
                    'submittedAt' => $sub->submitted_at?->format('M d') ?? 'Recently',
                    'status' => $statusKey,
                    'statusLabel' => ucfirst(str_replace('_', ' ', $sub->status)),
                    'icon' => match ($sub->submission_type) {
                        'github_url' => 'code',
                        'spreadsheet' => 'table_chart',
                        'written_answer' => 'edit_note',
                        'cybersecurity_report' => 'security',
                        default => 'upload_file',
                    },
                    'feedbackNotes' => $sub->general_notes ?? 'In queue for mentor evaluation.',
                    'evaluation' => $sub->status === 'approved' ? '100% (Passed)' : ($sub->status === 'revision_requested' ? 'Action needed' : 'Pending review'),
                    'reviewer' => $sub->reviewer_name ?? 'Review Committee',
                ];
            });

        return Inertia::render('student/MySubmissions', [
            'submissions' => $submissions,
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
