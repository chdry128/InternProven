<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Internship;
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
     * Helper: Check if a milestone task is unlocked for a given student.
     * Milestone 1 is always unlocked.
     * Milestone K (K > 1) is unlocked IF AND ONLY IF all prior milestones (task_number < K)
     * have approved submissions by this user.
     */
    public static function checkTaskUnlocked(int $userId, Task $task): bool
    {
        $priorTasks = Task::where('internship_id', $task->internship_id)
            ->where('task_number', '<', $task->task_number)
            ->get();

        if ($priorTasks->isEmpty()) {
            return true;
        }

        $priorTaskIds = $priorTasks->pluck('id')->toArray();
        $approvedCount = Submission::where('user_id', $userId)
            ->where('internship_id', $task->internship_id)
            ->whereIn('task_id', $priorTaskIds)
            ->where('status', 'approved')
            ->count();

        return $approvedCount === count($priorTaskIds);
    }

    /**
     * Helper: Resolve the active unlocked task for an enrolled student.
     * Returns null if the internship has no tasks published.
     */
    public static function getActiveUnlockedTask(int $userId, string $internshipId): ?Task
    {
        $allTasks = Task::where('internship_id', $internshipId)
            ->orderBy('task_number', 'asc')
            ->get();

        if ($allTasks->isEmpty()) {
            return null;
        }

        $userSubs = Submission::where('user_id', $userId)
            ->where('internship_id', $internshipId)
            ->get();

        // Priority 1: A task needing revision
        $revSub = $userSubs->firstWhere('status', 'revision_requested');
        if ($revSub) {
            $t = $allTasks->firstWhere('id', $revSub->task_id);
            if ($t) {
                return $t;
            }
        }

        // Priority 2: The earliest unlocked task not yet approved
        $approvedTaskIds = $userSubs->where('status', 'approved')->pluck('task_id')->toArray();
        foreach ($allTasks as $t) {
            if (! in_array($t->id, $approvedTaskIds)) {
                return $t;
            }
        }

        return $allTasks->last();
    }

    /**
     * Display the task workspace with instructions, rubric, and submission format.
     */
    public function show(Request $request, ?string $id = null): Response|RedirectResponse
    {
        $user = $request->user();
        $isAdmin = $user->role === 'admin';

        // 1. Enrolled internships for this student
        $enrollments = Enrollment::with('internship')
            ->where('user_id', $user->id)
            ->get();

        $enrolledPrograms = $enrollments->filter(fn ($e) => $e->internship !== null)->map(function ($e) {
            return [
                'id' => $e->internship->id,
                'slug' => $e->internship->slug,
                'title' => $e->internship->title,
                'discipline' => $e->internship->discipline,
            ];
        })->values();

        $requestedProgramSlug = $request->query('internship') ?? $request->query('program');

        // 2. Resolve Target Internship
        $targetInternship = null;
        $taskModel = null;

        if ($id) {
            $taskModel = Task::with('internship')->find($id);
            if (! $taskModel) {
                return redirect()->route('internships.my')
                    ->with('error', 'The requested milestone task does not exist.');
            }
            $targetInternship = $taskModel->internship;
        } elseif ($requestedProgramSlug) {
            $targetInternship = Internship::where('slug', $requestedProgramSlug)
                ->orWhere('id', $requestedProgramSlug)
                ->first();

            if (! $targetInternship) {
                return redirect()->route('internships.my')
                    ->with('error', "The requested internship program could not be found.");
            }
        } else {
            if ($enrollments->isEmpty() && ! $isAdmin) {
                return redirect()->route('internships.explore')
                    ->with('info', 'Please enroll in an internship program to begin working on tasks.');
            }

            // Deterministic active program selection
            $userSubmissions = Submission::where('user_id', $user->id)->get();
            $revisionSub = $userSubmissions->where('status', 'revision_requested')->first();

            $activeEnrollment = null;
            if ($revisionSub) {
                $activeEnrollment = $enrollments->firstWhere('internship_id', $revisionSub->internship_id);
            }
            if (! $activeEnrollment) {
                $activeEnrollment = $enrollments->firstWhere('status', 'in_progress')
                    ?? $enrollments->firstWhere('status', 'enrolled')
                    ?? $enrollments->first();
            }

            if ($activeEnrollment && $activeEnrollment->internship) {
                $targetInternship = $activeEnrollment->internship;
            } elseif ($isAdmin) {
                $targetInternship = Internship::first();
            }
        }

        if (! $targetInternship) {
            return redirect()->route('internships.explore')
                ->with('info', 'Please enroll in an internship program to begin working on tasks.');
        }

        // 3. Strict Enrollment Authorization Check (Eliminates unenrolled task access & IDOR)
        $enrollment = Enrollment::where('user_id', $user->id)
            ->where('internship_id', $targetInternship->id)
            ->first();

        if (! $enrollment && ! $isAdmin) {
            return redirect()->route('internships.show', $targetInternship->slug)
                ->with('warning', 'You must enroll in this program to access its task workspace.');
        }

        // 4. Query all tasks in target internship
        $allTasksCollection = Task::where('internship_id', $targetInternship->id)
            ->orderBy('task_number', 'asc')
            ->get();

        // SCENARIO B: Empty Internship (0 published tasks) — Render graceful empty state
        if ($allTasksCollection->isEmpty()) {
            return Inertia::render('student/TaskWorkspace', [
                'activeTask' => null,
                'activeProgram' => [
                    'id' => $targetInternship->id,
                    'slug' => $targetInternship->slug,
                    'title' => $targetInternship->title,
                    'discipline' => $targetInternship->discipline,
                    'totalTasks' => 0,
                ],
                'enrolledPrograms' => $enrolledPrograms,
                'programTasks' => [],
                'existingSubmission' => null,
                'isReadOnlyPreview' => $isAdmin && ! $enrollment,
                'isAllCompleted' => false,
                'emptyState' => [
                    'title' => 'Curriculum In Preparation',
                    'message' => "Technical mentors are currently finalizing milestone briefs, rubrics, and deliverables for {$targetInternship->title}. Please check back shortly or explore other enrolled programs.",
                ],
            ]);
        }

        // 5. Resolve active task model
        if ($id) {
            // Strict sequential lock check: if task is locked, redirect to active unlocked task
            if (! $isAdmin && ! self::checkTaskUnlocked($user->id, $taskModel)) {
                $activeTask = self::getActiveUnlockedTask($user->id, $targetInternship->id);
                if ($activeTask && $activeTask->id !== $taskModel->id) {
                    return redirect()->route('tasks.workspace', ['id' => $activeTask->id])
                        ->with('warning', "Milestone {$taskModel->task_number} is locked. You must receive mentor approval on previous milestones before accessing this task.");
                }
                return redirect()->route('internships.show', $targetInternship->slug)
                    ->with('warning', "Milestone {$taskModel->task_number} is locked.");
            }
        } else {
            $taskModel = self::getActiveUnlockedTask($user->id, $targetInternship->id) ?? $allTasksCollection->first();
        }

        // 6. Submissions and completion calculations
        $userSubmissions = Submission::where('user_id', $user->id)
            ->where('internship_id', $targetInternship->id)
            ->get()
            ->keyBy('task_id');

        $approvedCount = $userSubmissions->where('status', 'approved')->count();
        $isAllCompleted = $allTasksCollection->count() > 0 && $approvedCount >= $allTasksCollection->count();

        // 7. Dynamic Task Statuses: derived from student's real submissions & sequence rules
        $allTasks = $allTasksCollection->map(function ($t) use ($userSubmissions, $taskModel, $user, $isAdmin) {
            $sub = $userSubmissions->get($t->id);
            $isUnlocked = $isAdmin || self::checkTaskUnlocked($user->id, $t);

            if (! $isUnlocked) {
                $status = 'locked';
            } elseif ($sub) {
                $status = match ($sub->status) {
                    'approved' => 'approved',
                    'revision_requested' => 'revision_requested',
                    'under_review' => 'under_review',
                    'submitted' => 'submitted',
                    default => 'in_progress',
                };
            } elseif ($taskModel && $t->id === $taskModel->id) {
                $status = 'in_progress';
            } else {
                $status = 'available';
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
                'isLocked' => ! $isUnlocked,
            ];
        });

        // 8. Existing submission for the active task
        $submission = $taskModel ? Submission::where('user_id', $user->id)
            ->where('task_id', $taskModel->id)
            ->first() : null;

        $isActiveUnlocked = $isAdmin || ($taskModel && self::checkTaskUnlocked($user->id, $taskModel));
        $taskStatus = ! $isActiveUnlocked ? 'locked' : ($submission ? $submission->status : 'in_progress');

        $task = $taskModel ? [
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
            'status' => $taskStatus,
            'isLocked' => ! $isActiveUnlocked,
        ] : null;

        return Inertia::render('student/TaskWorkspace', [
            'activeTask' => $task,
            'activeProgram' => [
                'id' => $targetInternship->id,
                'slug' => $targetInternship->slug,
                'title' => $targetInternship->title,
                'discipline' => $targetInternship->discipline,
                'totalTasks' => $targetInternship->total_tasks,
            ],
            'enrolledPrograms' => $enrolledPrograms,
            'programTasks' => $allTasks,
            'existingSubmission' => $submission ? [
                'id' => $submission->id,
                'status' => $submission->status,
                'payload' => $submission->submission_payload,
                'submittedAt' => $submission->submitted_at?->diffForHumans() ?? 'Recently',
                'generalNotes' => $submission->general_notes,
                'revisionInstructions' => $submission->revision_instructions,
                'score' => $submission->score,
                'rubricScores' => $submission->rubric_scores,
                'reviewerName' => $submission->reviewer_name,
                'reviewedAt' => $submission->reviewed_at?->format('M d, Y h:i A'),
            ] : null,
            'isReadOnlyPreview' => $isAdmin && ! $enrollment,
            'isAllCompleted' => $isAllCompleted,
            'emptyState' => null,
        ]);
    }

    /**
     * Submit assignment for evaluation with transactional integrity,
     * status-locked concurrency checks, and sequential milestone gating.
     */
    public function submit(Request $request, string $id): RedirectResponse
    {
        $user = $request->user();

        if ($user->role !== 'student') {
            return back()->with('error', 'Only students can submit assignments.');
        }

        $task = Task::with('internship')->findOrFail($id);

        // 1. Verify student is enrolled in the internship
        $enrollment = Enrollment::where('user_id', $user->id)
            ->where('internship_id', $task->internship_id)
            ->first();

        if (! $enrollment) {
            return redirect()->route('internships.show', $task->internship->slug)
                ->with('error', 'You must be enrolled in this internship to submit tasks.');
        }

        // 2. Strict Sequential Milestone Check: Prior milestones must be approved
        if (! self::checkTaskUnlocked($user->id, $task)) {
            return back()->with('error', 'This milestone is locked. Complete and receive approval on preceding milestones first.');
        }

        $payload = $request->input('payload', $request->all());

        // 3. Process deliverable file upload if present with strict security validations
        if ($request->hasFile('file')) {
            $file = $request->file('file');

            // 3a. Block dangerous executable and script extensions
            $blockedExtensions = ['php', 'phtml', 'exe', 'sh', 'bat', 'js', 'html', 'htm', 'py', 'cmd', 'vbs', 'dll'];
            $extension = strtolower($file->getClientOriginalExtension());
            if (in_array($extension, $blockedExtensions)) {
                abort(422, 'File extension is blocked.');
            }

            // 3b. Validate file extension and size (max 10MB = 10240KB)
            if ($file->getSize() > 10 * 1024 * 1024) {
                abort(422, 'File size exceeds maximum allowed limit of 10MB.');
            }

            $request->validate([
                'file' => 'required|file|mimes:pdf,doc,docx,xlsx,zip,txt,png,jpg,jpeg|max:10240',
            ]);

            // 3c. Content-based MIME inspection (detect spoofed file headers e.g. .exe named .pdf)
            if (function_exists('finfo_open')) {
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $actualMime = finfo_file($finfo, $file->path());
                finfo_close($finfo);

                $allowedMimes = [
                    'application/pdf',
                    'application/msword',
                    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                    'application/zip',
                    'application/x-zip-compressed',
                    'text/plain',
                    'image/png',
                    'image/jpeg',
                ];

                if (!in_array($actualMime, $allowedMimes)) {
                    abort(422, 'Invalid file content: Spoofed or forbidden MIME type.');
                }
            }

            // 3d. Store outside web root using randomized hash filename
            $storedPath = $file->store('deliverables', 'local');
            $payload = [
                'fileName' => $file->getClientOriginalName(),
                'fileSize' => round($file->getSize() / 1024, 1) . ' KB',
                'filePath' => $storedPath,
                'mimeType' => $file->getClientMimeType(),
                'studentNotes' => $request->input('notes', $request->input('studentNotes', '')),
                'notes' => $request->input('notes', $request->input('studentNotes', '')),
            ];
        }

        // 4. Transactional state machine with row-level concurrency lock
        try {
            DB::transaction(function () use ($user, $task, $payload) {
                $existingSubmission = Submission::where('user_id', $user->id)
                    ->where('task_id', $task->id)
                    ->lockForUpdate()
                    ->first();

                if ($existingSubmission) {
                    // Rule: Lock form and reject resubmissions while pending review
                    if (in_array($existingSubmission->status, ['submitted', 'under_review'])) {
                        throw new \DomainException('This task is currently awaiting mentor review. Duplicate submissions are not permitted.');
                    }

                    // Rule: Terminal state. Approved tasks cannot be resubmitted
                    if ($existingSubmission->status === 'approved') {
                        throw new \DomainException('This milestone has already been evaluated and approved. Resubmission is disabled.');
                    }

                    // Rule: Revision requested allows resubmission while preserving version history
                    if ($existingSubmission->status === 'revision_requested') {
                        $existingPayload = $existingSubmission->submission_payload ?? [];
                        $history = $existingPayload['version_history'] ?? [];
                        $history[] = [
                            'version' => count($history) + 1,
                            'submitted_at' => $existingSubmission->submitted_at?->toISOString() ?? now()->toISOString(),
                            'payload' => $existingPayload,
                            'reviewer_notes' => $existingSubmission->general_notes,
                            'revision_instructions' => $existingSubmission->revision_instructions,
                            'score' => $existingSubmission->score,
                        ];
                        $payload['version_history'] = $history;

                        $existingSubmission->update([
                            'status' => 'submitted',
                            'submission_type' => $task->submission_type,
                            'submission_payload' => $payload,
                            'submitted_at' => now(),
                            'revision_required' => false,
                        ]);

                        $subId = $existingSubmission->id;
                    } else {
                        // Other states (e.g. rejected or reset)
                        $existingSubmission->update([
                            'status' => 'submitted',
                            'submission_type' => $task->submission_type,
                            'submission_payload' => $payload,
                            'submitted_at' => now(),
                            'revision_required' => false,
                        ]);
                        $subId = $existingSubmission->id;
                    }
                } else {
                    $subId = 'sub_' . strtolower(Str::random(10));
                    Submission::create([
                        'id' => $subId,
                        'user_id' => $user->id,
                        'task_id' => $task->id,
                        'internship_id' => $task->internship_id,
                        'status' => 'submitted',
                        'submission_type' => $task->submission_type,
                        'submission_payload' => $payload,
                        'submitted_at' => now(),
                        'revision_required' => false,
                    ]);
                }

                // Recompute progress strictly on approved tasks
                Enrollment::recalculateProgress($user->id, $task->internship_id);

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
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Your assignment has been submitted successfully for mentor evaluation!');
    }
}
