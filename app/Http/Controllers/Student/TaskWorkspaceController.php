<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Notification;
use App\Models\Submission;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class TaskWorkspaceController extends Controller
{
    /**
     * Display the task workspace with instructions, rubric, and submission format.
     */
    public function show(Request $request, ?string $id = null): Response|RedirectResponse
    {
        $user = $request->user();

        // 1. Resolve task
        if ($id) {
            $taskModel = Task::with('internship')->where('id', $id)->firstOrFail();
        } else {
            // Find student's earliest incomplete enrolled task
            $firstEnrollment = Enrollment::where('user_id', $user->id)
                ->where('status', '!=', 'completed')
                ->first();

            if (! $firstEnrollment) {
                // If unenrolled, redirect to explore catalog
                return redirect()->route('internships.explore')
                    ->with('info', 'Please enroll in an internship program to begin working on tasks.');
            }

            $approvedTaskIds = Submission::where('user_id', $user->id)
                ->where('status', 'approved')
                ->pluck('task_id')
                ->toArray();

            $taskModel = Task::with('internship')
                ->where('internship_id', $firstEnrollment->internship_id)
                ->whereNotIn('id', $approvedTaskIds)
                ->orderBy('task_number', 'asc')
                ->first()
                ?? Task::with('internship')->where('internship_id', $firstEnrollment->internship_id)->firstOrFail();
        }

        // 2. Strict Enrollment Authorization Check (Eliminates unenrolled task access & IDOR)
        $enrollment = Enrollment::where('user_id', $user->id)
            ->where('internship_id', $taskModel->internship_id)
            ->first();

        $isAdmin = $user->role === 'admin';

        if (! $enrollment && ! $isAdmin) {
            return redirect()->route('internships.show', $taskModel->internship->slug)
                ->with('warning', 'You must enroll in this program to access its task workspace.');
        }

        // 3. Dynamic Task Statuses: derived from student's real submissions
        $userSubmissions = Submission::where('user_id', $user->id)
            ->where('internship_id', $taskModel->internship_id)
            ->get()
            ->keyBy('task_id');

        $allTasks = Task::where('internship_id', $taskModel->internship_id)
            ->orderBy('task_number', 'asc')
            ->get()
            ->map(function ($t) use ($userSubmissions, $taskModel) {
                $sub = $userSubmissions->get($t->id);
                $status = 'available';

                if ($sub) {
                    $status = match ($sub->status) {
                        'approved' => 'approved',
                        'revision_requested' => 'revision_requested',
                        'under_review', 'submitted' => 'in_progress',
                        default => 'in_progress',
                    };
                } elseif ($t->id === $taskModel->id) {
                    $status = 'in_progress';
                }

                return [
                    'id' => $t->id,
                    'programId' => $t->internship_id,
                    'taskNumber' => $t->task_number,
                    'title' => $t->title,
                    'shortDescription' => $t->short_description,
                    'instructions' => $t->instructions,
                    'estimatedHours' => $t->estimated_hours,
                    'submissionType' => $t->submission_type,
                    'status' => $status,
                ];
            });

        // 4. Existing submission for the active task
        $submission = Submission::where('user_id', $user->id)
            ->where('task_id', $taskModel->id)
            ->first();

        $task = [
            'id' => $taskModel->id,
            'programId' => $taskModel->internship_id,
            'taskNumber' => $taskModel->task_number,
            'title' => $taskModel->title,
            'shortDescription' => $taskModel->short_description,
            'instructions' => $taskModel->instructions,
            'backgroundContext' => $taskModel->background_context,
            'estimatedHours' => $taskModel->estimated_hours,
            'dueInDays' => $taskModel->due_in_days,
            'dueDate' => $taskModel->due_date?->format('M j, Y') ?? 'Nov 2, 2026',
            'submissionType' => $taskModel->submission_type,
            'submissionConfig' => $taskModel->submission_config ?? [],
            'deliverables' => $taskModel->deliverables ?? [],
            'rubric' => $taskModel->rubric ?? [],
            'status' => $submission ? $submission->status : 'in_progress',
        ];

        return Inertia::render('student/TaskWorkspace', [
            'activeTask' => $task,
            'activeProgram' => [
                'id' => $taskModel->internship->id,
                'slug' => $taskModel->internship->slug,
                'title' => $taskModel->internship->title,
                'discipline' => $taskModel->internship->discipline,
                'totalTasks' => $taskModel->internship->total_tasks,
            ],
            'programTasks' => $allTasks,
            'existingSubmission' => $submission ? [
                'id' => $submission->id,
                'status' => $submission->status,
                'payload' => $submission->submission_payload,
                'submittedAt' => $submission->submitted_at?->diffForHumans() ?? 'Recently',
                'generalNotes' => $submission->general_notes,
                'revisionInstructions' => $submission->revision_instructions,
            ] : null,
            'isReadOnlyPreview' => $isAdmin && ! $enrollment,
        ]);
    }

    /**
     * Submit assignment for evaluation with transactional integrity.
     */
    public function submit(Request $request, string $id): RedirectResponse
    {
        $user = $request->user();

        if ($user->role !== 'student') {
            return back()->with('error', 'Only students can submit assignments.');
        }

        $task = Task::with('internship')->findOrFail($id);

        // Verify student is enrolled in the internship
        $enrollment = Enrollment::where('user_id', $user->id)
            ->where('internship_id', $task->internship_id)
            ->first();

        if (! $enrollment) {
            return redirect()->route('internships.show', $task->internship->slug)
                ->with('error', 'You must be enrolled in this internship to submit tasks.');
        }

        $payload = $request->input('payload', $request->all());

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $request->validate([
                'file' => 'required|file|mimes:pdf,docx,xlsx,zip,txt|max:15360',
            ]);
            $storedPath = $file->store('deliverables', 'local');
            $payload = [
                'fileName' => $file->getClientOriginalName(),
                'fileSize' => round($file->getSize() / 1024, 1) . ' KB',
                'filePath' => $storedPath,
                'studentNotes' => $request->input('notes', $request->input('studentNotes', '')),
                'notes' => $request->input('notes', $request->input('studentNotes', '')),
            ];
        }

        DB::transaction(function () use ($user, $task, $payload) {
            $submission = Submission::where('user_id', $user->id)
                ->where('task_id', $task->id)
                ->first();

            $subId = $submission ? $submission->id : 'sub_' . strtolower(Str::random(10));

            Submission::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'task_id' => $task->id,
                    'internship_id' => $task->internship_id,
                ],
                [
                    'id' => $subId,
                    'status' => 'submitted',
                    'submission_type' => $task->submission_type,
                    'submission_payload' => $payload,
                    'submitted_at' => now(),
                    'revision_required' => false,
                ]
            );

            // Generate notification for student confirmation
            Notification::create([
                'id' => 'notif_' . strtolower(Str::random(10)),
                'user_id' => $user->id,
                'type' => 'new_task_available',
                'title' => "Submission Received: Task {$task->task_number}",
                'message' => "Your deliverable for {$task->title} has been submitted and placed in the mentor evaluation queue.",
                'is_read' => false,
                'link_path' => "/submissions/{$subId}",
                'action_text' => 'View Submission',
            ]);
        });

        return back()->with('success', 'Your assignment has been submitted successfully for mentor evaluation!');
    }
}
