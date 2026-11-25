<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\CurriculumVersion;
use App\Models\Enrollment;
use App\Models\Internship;
use App\Models\Payment;
use App\Models\Submission;
use App\Models\Task;
use App\Services\PaymentService;
use App\Services\ProgramContentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class InternshipController extends Controller
{
    /**
     * Display the multi-disciplinary catalog.
     */
    public function explore(Request $request): Response
    {
        $user = $request->user();
        $selectedDiscipline = $request->query('discipline', 'All');
        $selectedTier = $request->query('tier', 'all');
        $search = $request->query('search');

        $query = Internship::with('tasks');

        // Only show published programs to guests and prospective students (admins can see all programs)
        if (! $user || $user->role !== 'admin') {
            $query->where('status', 'published');
        }

        if ($selectedTier === 'junior') {
            $query->where('academic_tier', 'junior');
        } elseif ($selectedTier === 'bachelor') {
            $query->where(function ($q) {
                $q->where('academic_tier', 'bachelor')->orWhereNull('academic_tier');
            });
        }

        if ($selectedDiscipline && $selectedDiscipline !== 'All') {
            $query->where('discipline', $selectedDiscipline);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('discipline', 'like', "%{$search}%");
            });
        }

        $enrolledInternshipIds = Enrollment::where('user_id', $user->id)
            ->pluck('internship_id')
            ->toArray();

        $programs = $query->get()->map(function ($p) use ($enrolledInternshipIds) {
            $isEnrolled = in_array($p->id, $enrolledInternshipIds);
            return [
                'id' => $p->id,
                'slug' => $p->slug,
                'title' => $p->title,
                'discipline' => $p->discipline,
                'level' => $p->level,
                'academicTier' => $p->academic_tier ?? 'bachelor',
                'academic_tier' => $p->academic_tier ?? 'bachelor',
                'targetAudience' => $p->target_audience,
                'target_audience' => $p->target_audience,
                'finalProjectTitle' => $p->final_project_title,
                'final_project_title' => $p->final_project_title,
                'curriculumConnections' => $p->curriculum_connections,
                'curriculum_connections' => $p->curriculum_connections,
                'programStatus' => $p->status ?? 'published',
                'totalTasks' => $p->total_tasks,
                'completedTasks' => 0,
                'estimatedDuration' => $p->estimated_duration,
                'weeklyEffort' => $p->weekly_effort,
                'status' => $isEnrolled ? 'enrolled' : 'available',
                'progressPercent' => 0,
                'featured' => (bool) $p->featured,
                'recommended' => (bool) $p->recommended,
                'description' => $p->description,
                'enrollmentFee' => (float) ($p->enrollment_fee ?? 0.00),
                'enrollment_fee' => (float) ($p->enrollment_fee ?? 0.00),
                'currency' => $p->currency ?? 'NPR',
                'isFree' => (float) ($p->enrollment_fee ?? 0.00) <= 0.00,
                'is_free' => (float) ($p->enrollment_fee ?? 0.00) <= 0.00,
                'learningOutcomes' => $p->learning_outcomes ?? [],
                'prerequisites' => $p->prerequisites ?? [],
                'instructor' => [
                    'name' => $p->instructor_name,
                    'title' => $p->instructor_title,
                    'organization' => $p->instructor_organization,
                ],
                'isEnrolled' => $isEnrolled,
            ];
        });

        $disciplines = Internship::distinct()->pluck('discipline')->values();

        return Inertia::render('student/ExploreInternships', [
            'programs' => $programs,
            'disciplines' => $disciplines,
            'filters' => [
                'discipline' => $selectedDiscipline,
                'tier' => $selectedTier,
                'search' => $search ?: '',
            ],
        ]);
    }

    /**
     * Display detailed syllabus and milestones for a specific program.
     */
    public function show(Request $request, ?string $slug = null): Response|RedirectResponse
    {
        $user = $request->user();

        if (! $slug) {
            return $user ? redirect()->route('internships.my') : redirect()->route('home');
        }

        $programModel = Internship::with(['tasks' => function ($q) {
            $q->orderBy('task_number', 'asc');
        }])->where('slug', $slug)->first()
            ?? Internship::with(['tasks' => function ($q) {
                $q->orderBy('task_number', 'asc');
            }])->where('id', $slug)->first();

        if (! $programModel) {
            abort(404, 'Internship program not found.');
        }

        // State 4: Admin → redirect to admin portal
        if ($user && $user->role === 'admin') {
            return redirect()->route('admin.programs.show', $programModel->id);
        }

        // Only published programs are accessible to the public or prospective students
        if ($programModel->status !== 'published') {
            $isEnrolled = $user && Enrollment::where('user_id', $user->id)
                ->where('internship_id', $programModel->id)
                ->whereIn('status', ['enrolled', 'in_progress', 'completed', 'active'])
                ->exists();

            if (! $isEnrolled) {
                abort(404, 'Internship program not found.');
            }
        }

        // Resolve curriculum version tasks: use enrollment's version if enrolled, otherwise current published version
        $enrollment = $user ? Enrollment::where('user_id', $user->id)->where('internship_id', $programModel->id)->first() : null;
        $targetVersionId = $enrollment?->curriculum_version_id ?? $programModel->currentCurriculumVersion()?->id;

        $versionTasks = $targetVersionId
            ? Task::where('curriculum_version_id', $targetVersionId)->orderBy('task_number', 'asc')->get()
            : $programModel->tasks;

        if ($versionTasks->isEmpty()) {
            $versionTasks = $programModel->tasks()->orderBy('task_number', 'asc')->get();
        }

        // State 1 & 2: Public Task Titles & Briefs (NO rubrics, instructions, or starter templates exposed)
        $taskTitles = $versionTasks->map(function ($task) {
            $briefDesc = $task->short_description ?? Str::limit(strip_tags($task->instructions ?? ''), 150);
            return [
                'id' => $task->id,
                'number' => $task->task_number,
                'taskNumber' => $task->task_number,
                'title' => $task->title,
                'brief_description' => $briefDesc,
                'short_description' => $briefDesc,
                'shortDescription' => $briefDesc,
                'estimated_hours' => $task->estimated_hours ?? '4-6 hours',
                'estimatedHours' => $task->estimated_hours ?? '4-6 hours',
                'estimated_minutes' => 60,
                'difficulty' => 'Intermediate',
                'submissionType' => match ($task->submission_type) {
                    'github_url' => 'GitHub URL',
                    'code' => 'Code submission',
                    'spreadsheet' => 'Spreadsheet (.xlsx)',
                    'cybersecurity_report' => 'Security report',
                    'written_answer' => 'Executive brief',
                    default => 'File upload',
                },
                'icon' => match ($task->submission_type) {
                    'github_url' => 'link',
                    'code' => 'code',
                    'spreadsheet' => 'table_chart',
                    'cybersecurity_report' => 'security',
                    'written_answer' => 'edit_note',
                    default => 'upload_file',
                },
                'status' => 'locked',
                'isLocked' => true,
            ];
        })->values();

        $userState = 'guest';
        $enrollment = null;
        $fullTasks = null;
        $userSubmissions = null;
        $tasks = $taskTitles;
        $isEnrolled = false;
        $nextTaskId = null;

        if ($user) {
            $enrollment = Enrollment::where('user_id', $user->id)
                ->where('internship_id', $programModel->id)
                ->first();

            if ($enrollment && in_array($enrollment->status, ['enrolled', 'in_progress', 'completed', 'active'])) {
                // State 3: Logged-in enrolled student — full task data with rubrics and submissions
                $userState = 'student_enrolled';
                $isEnrolled = true;
                $fullTasks = $programModel->tasks;

                $userSubmissions = Submission::where('user_id', $user->id)
                    ->where('internship_id', $programModel->id)
                    ->get()
                    ->keyBy('task_id');

                $approvedTaskIds = $userSubmissions->where('status', 'approved')->pluck('task_id')->toArray();
                $revisionSub = $userSubmissions->where('status', 'revision_requested')->first();
                if ($revisionSub) {
                    $nextTaskId = $revisionSub->task_id;
                } else {
                    $nextTask = $programModel->tasks->whereNotIn('id', $approvedTaskIds)->first();
                    $nextTaskId = $nextTask?->id ?? $programModel->tasks->first()?->id;
                }

                // Dynamic task timeline with unlocked/submission status (in-memory evaluation avoids N+1 queries)
                $tasks = $versionTasks->map(function ($task) use ($versionTasks, $userSubmissions, $approvedTaskIds) {
                    $sub = $userSubmissions->get($task->id);
                    $priorTasks = $versionTasks->where('task_number', '<', $task->task_number);
                    $isUnlocked = $priorTasks->isEmpty() || $priorTasks->every(fn ($pt) => in_array($pt->id, $approvedTaskIds));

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
                    } else {
                        $status = 'available';
                    }

                    $briefDesc = $task->short_description ?? Str::limit(strip_tags($task->instructions ?? ''), 150);

                    return [
                        'id' => $task->id,
                        'number' => $task->task_number,
                        'taskNumber' => $task->task_number,
                        'title' => $task->title,
                        'brief_description' => $briefDesc,
                        'short_description' => $briefDesc,
                        'shortDescription' => $briefDesc,
                        'estimatedHours' => $task->estimated_hours ?? '4-6 hours',
                        'estimated_hours' => $task->estimated_hours ?? '4-6 hours',
                        'submissionType' => match ($task->submission_type) {
                            'github_url' => 'GitHub URL',
                            'code' => 'Code submission',
                            'spreadsheet' => 'Spreadsheet (.xlsx)',
                            'cybersecurity_report' => 'Security report',
                            'written_answer' => 'Executive brief',
                            default => 'File upload',
                        },
                        'icon' => match ($task->submission_type) {
                            'github_url' => 'link',
                            'code' => 'code',
                            'spreadsheet' => 'table_chart',
                            'cybersecurity_report' => 'security',
                            'written_answer' => 'edit_note',
                            default => 'upload_file',
                        },
                        'status' => $status,
                        'isLocked' => ! $isUnlocked,
                        'instructions' => $task->instructions,
                        'rubric' => $task->rubric ?? [],
                        'deliverables' => $task->deliverables ?? [],
                    ];
                })->values();
            } else {
                // State 2: Logged-in but not enrolled
                $userState = 'student_not_enrolled';
            }
        }

        $studentPayment = $user && !$isEnrolled ? Payment::where('user_id', $user->id)
            ->where('internship_id', $programModel->id)
            ->whereIn('status', [Payment::STATUS_PENDING, Payment::STATUS_UNDER_REVIEW, Payment::STATUS_REJECTED])
            ->latest()
            ->first() : null;

        $enriched = ProgramContentService::enrich($programModel);
        $schemaJson = ProgramContentService::generateCourseSchema($programModel);

        $baseUrl = rtrim((string) config('app.url', 'https://internproven.in'), '/');
        if (empty($baseUrl) || str_contains($baseUrl, 'localhost') || str_contains($baseUrl, '127.0.0.1')) {
            $baseUrl = 'https://internproven.in';
        }
        $canonical = $baseUrl . '/internships/' . $programModel->slug;

        $program = [
            'id' => $programModel->id,
            'slug' => $programModel->slug,
            'title' => $programModel->title,
            'discipline' => $programModel->discipline,
            'level' => $programModel->level,
            'academicTier' => $programModel->academic_tier ?? ($enriched['academicTier'] ?? 'bachelor'),
            'academic_tier' => $programModel->academic_tier ?? ($enriched['academicTier'] ?? 'bachelor'),
            'academicTierLabel' => $enriched['academicTierLabel'] ?? 'Bachelor / Career Track',
            'targetAudience' => $enriched['targetAudience'] ?? $programModel->target_audience,
            'target_audience' => $enriched['targetAudience'] ?? $programModel->target_audience,
            'finalProjectTitle' => $enriched['finalProjectTitle'] ?? $programModel->final_project_title,
            'final_project_title' => $enriched['finalProjectTitle'] ?? $programModel->final_project_title,
            'tagline' => $enriched['tagline'] ?? $programModel->short_description,
            'simulatedScenario' => $enriched['simulatedScenario'] ?? '',
            'simulated_scenario' => $enriched['simulatedScenario'] ?? '',
            'practicalSkills' => $enriched['practicalSkills'] ?? ($programModel->learning_outcomes ?? []),
            'practical_skills' => $enriched['practicalSkills'] ?? ($programModel->learning_outcomes ?? []),
            'weeklyBreakdown' => $enriched['weeklyBreakdown'] ?? [],
            'weekly_breakdown' => $enriched['weeklyBreakdown'] ?? [],
            'assessmentMethod' => $enriched['assessmentMethod'] ?? '100-point rubric, 60 passing score',
            'assessment_method' => $enriched['assessmentMethod'] ?? '100-point rubric, 60 passing score',
            'passingScore' => $enriched['passingScore'] ?? 60,
            'credential' => $enriched['credential'] ?? 'Platform Completion Certificate & Verified Skill Passport',
            'accreditationDisclaimer' => $enriched['accreditationDisclaimer'] ?? '',
            'curriculumConnections' => $programModel->curriculum_connections,
            'curriculum_connections' => $programModel->curriculum_connections,
            'programStatus' => $programModel->status ?? 'published',
            'enrollmentFee' => (float) ($programModel->enrollment_fee ?? 0.00),
            'enrollment_fee' => (float) ($programModel->enrollment_fee ?? 0.00),
            'currency' => $programModel->currency ?? 'NPR',
            'isFree' => (float) ($programModel->enrollment_fee ?? 0.00) <= 0.00,
            'is_free' => (float) ($programModel->enrollment_fee ?? 0.00) <= 0.00,
            'totalTasks' => $versionTasks->count() > 0 ? $versionTasks->count() : $programModel->total_tasks,
            'completedTasks' => $enrollment?->completed_tasks ?? 0,
            'estimatedDuration' => $programModel->estimated_duration ?: ($programModel->duration_weeks ? "{$programModel->duration_weeks} weeks" : '6-8 weeks'),
            'weeklyEffort' => $programModel->weekly_effort ?: '6–8 hours per week',
            'status' => $enrollment?->status ?? 'available',
            'progressPercent' => (float) ($enrollment?->progress_percent ?? 0),
            'featured' => (bool) ($programModel->is_featured ?? $programModel->featured),
            'is_featured' => (bool) ($programModel->is_featured ?? $programModel->featured),
            'short_description' => $enriched['tagline'] ?: ($programModel->short_description ?: Str::limit(strip_tags($programModel->description), 160)),
            'shortDescription' => $enriched['tagline'] ?: ($programModel->short_description ?: Str::limit(strip_tags($programModel->description), 160)),
            'recommended' => (bool) $programModel->recommended,
            'nextTaskTitle' => $programModel->next_task_title,
            'nextTaskId' => $nextTaskId,
            'description' => $enriched['overview'] ?: $programModel->description,
            'learningOutcomes' => !empty($enriched['practicalSkills']) ? $enriched['practicalSkills'] : ($programModel->learning_outcomes ?? []),
            'prerequisites' => $programModel->prerequisites && count($programModel->prerequisites) > 0 ? $programModel->prerequisites : [$enriched['prerequisitesSummary'] ?? 'Basic computer knowledge and commitment to weekly milestones'],
            'instructor' => [
                'name' => $programModel->instructor_name,
                'title' => $programModel->instructor_title,
                'organization' => $programModel->instructor_organization,
            ],
            'schemaJson' => $schemaJson,
        ];

        // SEO metadata (dynamic per internship)
        $seoDesc = $program['short_description'];
        $seo = [
            'title' => $programModel->title . ' — Practical Internship | InternProven',
            'description' => $seoDesc,
            'canonical' => $canonical,
            'ogTitle' => $programModel->title . ' — InternProven',
            'ogDescription' => $seoDesc,
            'ogType' => 'website',
            'ogUrl' => $canonical,
            'ogImage' => $baseUrl . '/og-image.png',
            'twitterCard' => 'summary_large_image',
            'twitterTitle' => $programModel->title . ' — InternProven',
            'twitterDescription' => $seoDesc,
            'twitterImage' => $baseUrl . '/og-image.png',
        ];

        return Inertia::render('student/InternshipDetail', [
            'slug' => $programModel->slug,
            'internship' => $programModel,
            'program' => $program,
            'enrollmentFee' => (float) ($programModel->enrollment_fee ?? 0.00),
            'currency' => $programModel->currency ?? 'NPR',
            'isFree' => (float) ($programModel->enrollment_fee ?? 0.00) <= 0.00,
            'tasks' => $tasks,
            'taskTitles' => $taskTitles,
            'fullTasks' => $fullTasks,
            'userSubmissions' => $userSubmissions,
            'userState' => $userState,
            'enrollment' => $enrollment,
            'enrollmentStatus' => $enrollment?->status,
            'isEnrolled' => $isEnrolled,
            'studentPayment' => $studentPayment ? [
                'id' => $studentPayment->id,
                'paymentReference' => $studentPayment->payment_reference,
                'reference' => $studentPayment->payment_reference,
                'payment_reference' => $studentPayment->payment_reference,
                'status' => $studentPayment->status,
                'amount' => (float) $studentPayment->amount,
                'currency' => $studentPayment->currency,
                'transactionId' => $studentPayment->transaction_id,
                'submittedAt' => $studentPayment->submitted_at?->format('M d, Y h:i A'),
                'adminNote' => $studentPayment->admin_note,
            ] : null,
            'seo' => $seo,
            'schemaJson' => $schemaJson,
        ]);
    }

    /**
     * Download official internship syllabus as a branded PDF document.
     */
    public function downloadSyllabus(Request $request, string $slug)
    {
        $internship = Internship::where('slug', $slug)
            ->orWhere('id', $slug)
            ->with(['tasks' => function ($query) {
                $query->orderBy('task_number', 'asc');
            }])
            ->firstOrFail();

        $user = $request->user();
        if ($internship->status !== 'published') {
            $isEnrolled = $user && Enrollment::where('user_id', $user->id)
                ->where('internship_id', $internship->id)
                ->exists();

            if (! $user || ($user->role !== 'admin' && ! $isEnrolled)) {
                abort(404, 'Syllabus not found.');
            }
        }

        $pdfContent = \App\Services\SyllabusPdfService::generate($internship);
        $filename = 'InternProven-Syllabus-' . Str::slug($internship->title) . '.pdf';

        return response($pdfContent, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Content-Length' => strlen($pdfContent),
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    /**
     * Enroll authenticated user in an internship with transactional integrity.
     */
    public function enroll(Request $request, string $id, PaymentService $paymentService): RedirectResponse
    {
        $user = $request->user();

        if ($user->role !== 'student') {
            return back()->with('error', 'Only students can enroll in internship programs.');
        }

        $internship = Internship::findOrFail($id);

        // 1. If student is already enrolled (or grandfathered), redirect back
        $existingEnrollment = Enrollment::where('user_id', $user->id)
            ->where('internship_id', $internship->id)
            ->first();

        if ($existingEnrollment) {
            return redirect()->route('internships.show', $internship->slug)
                ->with('info', "You are already enrolled in {$internship->title}.");
        }

        // Validate that an open batch exists for enrollment
        $openBatch = $internship->openBatch();
        if (! $openBatch) {
            return back()->with('error', "Enrollment is currently closed for {$internship->title}. Please check back for the upcoming batch.");
        }

        // 2. Free internship: instant enrollment
        if ($internship->isFree()) {
            $enrollment = DB::transaction(function () use ($user, $internship, $openBatch) {
                return Enrollment::firstOrCreate(
                    [
                        'user_id' => $user->id,
                        'internship_id' => $internship->id,
                    ],
                    [
                        'curriculum_version_id' => $openBatch->id,
                        'status' => 'in_progress',
                        'progress_percent' => 0.0,
                        'completed_tasks' => 0,
                        'enrolled_at' => now(),
                    ]
                );
            });

            // Automatically issue formal Offer Letter & trigger delivery
            try {
                $offerLetterService = app(\App\Services\OfferLetterService::class);
                $offerLetterService->issueForEnrollment($enrollment);
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::error("Failed auto-issuing offer letter for free enrollment #{$enrollment->id}: " . $e->getMessage());
            }

            return redirect()->route('internships.show', $internship->slug)->with('success', "Enrolled in {$internship->title} successfully! Your official offer letter has been generated.");
        }

        // 3. Paid internship: create/retrieve pending payment and redirect to QR checkout
        $payment = $paymentService->getOrCreatePendingPayment($user, $internship);

        return redirect()->route('payments.checkout', $payment->payment_reference);
    }

    /**
     * Display enrolled internships for the authenticated user.
     */
    public function myInternships(Request $request): Response
    {
        $user = $request->user();

        $enrollments = Enrollment::with([
            'internship.tasks' => function ($q) {
                $q->orderBy('task_number', 'asc');
            },
            'offerLetter',
        ])
            ->where('user_id', $user->id)
            ->get();

        $userSubmissions = Submission::where('user_id', $user->id)->get();

        $enrolledPrograms = $enrollments->map(function ($enrollment) use ($userSubmissions) {
            $program = $enrollment->internship;
            if (! $program) {
                return null;
            }

            $subs = $userSubmissions->where('internship_id', $program->id);
            $approvedTaskIds = $subs->where('status', 'approved')->pluck('task_id')->toArray();
            $revisionSub = $subs->where('status', 'revision_requested')->first();
            $underReviewSub = $subs->whereIn('status', ['submitted', 'under_review'])->first();

            $nextTaskId = null;
            $nextNote = 'Continue program';

            if ($revisionSub) {
                $revTask = $program->tasks->firstWhere('id', $revisionSub->task_id);
                $nextTaskId = $revTask?->id;
                $nextNote = $revTask ? "Action required: Revise Task {$revTask->task_number}" : 'Action required: Task revision';
            } elseif ($underReviewSub) {
                $revTask = $program->tasks->firstWhere('id', $underReviewSub->task_id);
                $nextTaskId = $revTask?->id;
                $nextNote = $revTask ? "Task {$revTask->task_number} under review" : 'Deliverable under review';
            } else {
                $nextTask = $program->tasks->whereNotIn('id', $approvedTaskIds)->first();
                if ($nextTask) {
                    $nextTaskId = $nextTask->id;
                    $nextNote = "Next: Task {$nextTask->task_number} — {$nextTask->title}";
                } else {
                    $nextNote = $program->tasks->isEmpty() ? 'Curriculum in preparation' : 'All tasks completed';
                }
            }

            $statusKey = $enrollment->status === 'completed'
                ? 'completed'
                : ($underReviewSub ? 'awaiting' : 'in-progress');

            $offerLetter = $enrollment->offerLetter;
            if (!$offerLetter) {
                try {
                    $offerLetter = app(\App\Services\OfferLetterService::class)->issueForEnrollment($enrollment);
                } catch (\Throwable $e) {
                    \Illuminate\Support\Facades\Log::warning("On-the-fly offer letter issue for enrollment #{$enrollment->id}: " . $e->getMessage());
                }
            }

            $offerLetterData = $offerLetter ? [
                'id' => $offerLetter->id,
                'letterNumber' => $offerLetter->letter_number,
                'status' => $offerLetter->status,
                'downloadUrl' => route('offer-letters.download', $offerLetter->id),
            ] : null;

            return [
                'id' => $program->id,
                'slug' => $program->slug,
                'title' => $program->title,
                'discipline' => $program->discipline,
                'subtitle' => $program->description,
                'description' => $program->description,
                'level' => $program->level,
                'totalTasks' => $program->tasks->count() > 0 ? $program->tasks->count() : $program->total_tasks,
                'completedTasks' => (int) $enrollment->completed_tasks,
                'estimatedDuration' => $program->estimated_duration,
                'weeklyEffort' => $program->weekly_effort,
                'status' => $statusKey,
                'statusLabel' => match ($statusKey) {
                    'completed' => 'Completed',
                    'awaiting' => 'Awaiting review',
                    default => 'In progress',
                },
                'statusColorClass' => match ($statusKey) {
                    'completed' => 'bg-primary-fixed text-on-primary-fixed-variant',
                    'awaiting' => 'bg-tertiary-fixed text-on-tertiary-fixed-variant',
                    default => 'bg-surface-container text-on-secondary-container',
                },
                'progressPercent' => (float) $enrollment->progress_percent,
                'nextNote' => $nextNote,
                'nextTaskId' => $nextTaskId,
                'isCertificateIssued' => $enrollment->status === 'completed',
                'offerLetter' => $offerLetterData,
                'instructor' => [
                    'name' => $program->instructor_name,
                    'title' => $program->instructor_title,
                    'organization' => $program->instructor_organization,
                ],
            ];
        })->filter()->values();

        return Inertia::render('student/MyInternships', [
            'enrolledPrograms' => $enrolledPrograms,
        ]);
    }
}
