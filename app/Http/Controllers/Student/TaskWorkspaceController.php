<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Submission;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TaskWorkspaceController extends Controller
{
    /**
     * Display the task workspace with instructions, rubric, and submission format.
     */
    public function show(Request $request, string $id = 'task_fe_06'): Response
    {
        $user = $request->user() ?: User::where('role', 'student')->first();
        $taskModel = Task::with('internship')->where('id', $id)->first()
            ?? Task::with('internship')->where('id', 'task_fe_06')->first()
            ?? Task::with('internship')->first();

        $allTasks = Task::where('internship_id', $taskModel->internship_id)
            ->orderBy('task_number')
            ->get()
            ->map(function ($t) {
                return [
                    'id' => $t->id,
                    'programId' => $t->internship_id,
                    'taskNumber' => $t->task_number,
                    'title' => $t->title,
                    'shortDescription' => $t->short_description,
                    'instructions' => $t->instructions,
                    'estimatedHours' => $t->estimated_hours,
                    'submissionType' => $t->submission_type,
                    'status' => $t->task_number <= 5 ? 'approved' : ($t->task_number === 6 ? 'in_progress' : 'locked'),
                ];
            });

        $submission = Submission::where('user_id', $user?->id)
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
            'status' => $submission?->status ?? 'in_progress',
        ];

        $program = [
            'id' => $taskModel->internship->id,
            'slug' => $taskModel->internship->slug,
            'title' => $taskModel->internship->title,
            'discipline' => $taskModel->internship->discipline,
        ];

        return Inertia::render('student/TaskWorkspace', [
            'taskId' => $taskModel->id,
            'task' => $task,
            'program' => $program,
            'allTasks' => $allTasks,
            'existingSubmission' => $submission ? [
                'id' => $submission->id,
                'status' => $submission->status,
                'payload' => $submission->submission_payload,
                'submittedAt' => $submission->submitted_at?->diffForHumans() ?? 'Recently',
            ] : null,
        ]);
    }

    /**
     * Submit assignment for evaluation.
     */
    public function submit(Request $request, string $id): RedirectResponse
    {
        $user = $request->user() ?: User::where('role', 'student')->first();
        $task = Task::findOrFail($id);

        $payload = $request->input('payload', $request->all());

        Submission::updateOrCreate(
            [
                'user_id' => $user->id,
                'task_id' => $task->id,
                'internship_id' => $task->internship_id,
            ],
            [
                'id' => 'sub_' . uniqid(),
                'status' => 'submitted',
                'submission_type' => $task->submission_type,
                'submission_payload' => $payload,
                'submitted_at' => now(),
            ]
        );

        return back()->with('success', 'Your assignment has been submitted successfully for mentor review!');
    }
}

