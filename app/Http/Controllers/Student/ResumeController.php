<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Resume;
use App\Rules\NoLongWords;
use App\Services\ResumeAutoFillService;
use App\Services\ResumePdfService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

class ResumeController extends Controller
{
    public function __construct(
        private ResumeAutoFillService $autoFillService,
        private ResumePdfService $pdfService
    ) {}

    /**
     * Display a list of the authenticated user's resumes.
     */
    public function index(): Response
    {
        $user = auth()->user();

        $resumes = $user->resumes()
            ->orderBy('updated_at', 'desc')
            ->get()
            ->map(fn ($resume) => $this->formatResumeForList($resume));

        return Inertia::render('student/ResumeList', [
            'resumes' => $resumes,
            'can_create' => true,
            'available_templates' => Resume::getAvailableTemplates(),
        ]);
    }

    /**
     * Show the form for creating a new resume.
     */
    public function create(): Response
    {
        $user = auth()->user();

        // Preview what auto-fill would produce
        $autoFillPreview = $this->autoFillService->previewAutoFill($user);

        return Inertia::render('student/ResumeCreate', [
            'auto_fill_preview' => $autoFillPreview,
            'available_templates' => Resume::getAvailableTemplates(),
            'default_template' => 'modern',
        ]);
    }

    /**
     * Store a newly created resume in storage.
     * Always auto-fills on creation (user can edit afterward).
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:100',
            'template' => ['required', Rule::in(['modern', 'classic', 'minimal'])],
            'auto_fill' => 'boolean',
        ]);

        $user = auth()->user();

        $resume = new Resume([
            'user_id' => $user->id,
            'title' => $validated['title'],
            'template' => $validated['template'],
        ]);

        if ($validated['auto_fill'] ?? true) {
            $this->autoFillService->autoFill($resume);
        }

        $resume->save();

        return redirect()
            ->route('resume.edit', $resume->id)
            ->with('success', 'Resume created. Auto-filled with your InternProven data — edit any field to make it yours.');
    }

    /**
     * Display the specified resume (edit view).
     */
    public function show(Resume $resume): Response
    {
        $this->authorizeAccess($resume);

        return $this->renderEditor($resume);
    }

    /**
     * Show the form for editing the specified resume.
     * (Alias for show — same view, semantically clearer route name.)
     */
    public function edit(Resume $resume): Response
    {
        $this->authorizeAccess($resume);

        return $this->renderEditor($resume);
    }

    /**
     * Update the specified resume in storage.
     */
    public function update(Request $request, Resume $resume): JsonResponse
    {
        $this->authorizeAccess($resume);

        // Concurrent edit detection
        $clientUpdatedAt = $request->header('X-Resume-Updated-At');
        if ($clientUpdatedAt) {
            $isMismatch = false;
            try {
                $clientTime = Carbon::parse($clientUpdatedAt);
                if ($resume->updated_at && $clientTime->timestamp !== $resume->updated_at->timestamp) {
                    $isMismatch = true;
                }
            } catch (\Throwable $e) {
                if ($resume->updated_at && $clientUpdatedAt !== $resume->updated_at->toIso8601String()) {
                    $isMismatch = true;
                }
            }

            if ($isMismatch) {
                return response()->json([
                    'success' => false,
                    'error' => 'concurrent_edit',
                    'message' => 'This resume was modified elsewhere. Please refresh to get the latest version.',
                    'server_updated_at' => $resume->updated_at?->toIso8601String(),
                ], 409);
            }
        }

        $validated = $request->validate([
            'title' => 'sometimes|string|max:100',
            'template' => ['sometimes', Rule::in(['modern', 'classic', 'minimal'])],
            'personal_info' => 'sometimes|array',
            'personal_info.full_name' => ['nullable', 'string', 'max:100', 'regex:/^[\pL\pM\pZ\pP\pN]+$/u'],
            'personal_info.email' => 'nullable|email|max:100',
            'personal_info.phone' => 'nullable|string|max:30',
            'personal_info.location' => 'nullable|string|max:100',
            'personal_info.website' => ['nullable', 'url', 'max:255', 'regex:/^https?:\/\//'],
            'personal_info.linkedin' => ['nullable', 'url', 'max:255', 'regex:/^https?:\/\/(www\.)?linkedin\.com\//'],
            'personal_info.github' => ['nullable', 'url', 'max:255', 'regex:/^https?:\/\/(www\.)?github\.com\//'],
            'personal_info.summary_headline' => 'nullable|string|max:200',
            'summary' => ['sometimes', 'nullable', 'string', 'max:2000', new NoLongWords(80)],
            'education' => 'sometimes|array',
            'education.*.id' => 'required|string',
            'education.*.institution' => 'required|string|max:200',
            'education.*.degree' => 'required|string|max:200',
            'education.*.field' => 'nullable|string|max:100',
            'education.*.start_date' => 'nullable|string|max:20',
            'education.*.end_date' => 'nullable|string|max:20',
            'education.*.description' => ['nullable', 'string', 'max:500', new NoLongWords(80)],
            'education.*.order' => 'integer',
            'experience' => 'sometimes|array',
            'experience.*.id' => 'required|string',
            'experience.*.company' => 'required|string|max:200',
            'experience.*.position' => 'required|string|max:200',
            'experience.*.start_date' => 'nullable|string|max:20',
            'experience.*.end_date' => 'nullable|string|max:20',
            'experience.*.current' => 'boolean',
            'experience.*.description' => ['nullable', 'string', 'max:1000', new NoLongWords(80)],
            'experience.*.order' => 'integer',
            'skills' => 'sometimes|array',
            'skills.*.id' => 'required|string',
            'skills.*.name' => 'required|string|max:100',
            'skills.*.category' => 'nullable|string|max:100',
            'skills.*.order' => 'integer',
            'projects' => 'sometimes|array',
            'projects.*.id' => 'required|string',
            'projects.*.title' => 'required|string|max:200',
            'projects.*.description' => ['nullable', 'string', 'max:1000', new NoLongWords(80)],
            'projects.*.url' => ['nullable', 'url', 'max:255', 'regex:/^https?:\/\//'],
            'projects.*.technologies' => 'nullable|array',
            'projects.*.technologies.*' => 'string|max:100',
            'projects.*.date' => 'nullable|string|max:20',
            'projects.*.order' => 'integer',
            'certifications' => 'sometimes|array',
            'certifications.*.id' => 'required|string',
            'certifications.*.name' => 'required|string|max:200',
            'certifications.*.issuer' => 'required|string|max:200',
            'certifications.*.date' => 'nullable|string|max:20',
            'certifications.*.credential_id' => 'nullable|string|max:100',
            'certifications.*.url' => ['nullable', 'url', 'max:255', 'regex:/^https?:\/\//'],
            'certifications.*.order' => 'integer',
        ]);

        if (isset($validated['summary'])) {
            $validated['summary'] = strip_tags($validated['summary']);
        }

        $resume->update($validated);
        $fresh = $resume->fresh();

        return response()->json([
            'success' => true,
            'resume' => $fresh,
            'updated_at' => $fresh->updated_at?->toIso8601String(),
        ]);
    }

    /**
     * Remove the specified resume from storage.
     */
    public function destroy(Resume $resume): RedirectResponse
    {
        $this->authorizeAccess($resume);

        $resumeTitle = $resume->title;
        $resume->delete();

        return redirect()
            ->route('resume.index')
            ->with('success', "Resume '{$resumeTitle}' deleted.");
    }

    /**
     * Re-run auto-fill on the specified resume.
     * OVERWRITES manual edits — use with warning in UI.
     */
    public function autoFill(Resume $resume): JsonResponse
    {
        $this->authorizeAccess($resume);

        $this->autoFillService->autoFill($resume);
        $resume->save();

        return response()->json([
            'success' => true,
            'resume' => $resume->fresh(),
            'message' => 'Resume re-filled from your InternProven data. All manual edits were overwritten.',
        ]);
    }

    /**
     * Download the resume as a PDF.
     */
    public function download(Resume $resume, Request $request): SymfonyResponse
    {
        $this->authorizeAccess($resume);

        $template = $request->query('template');
        $inline = $request->boolean('inline');

        if ($inline) {
            return $this->pdfService->stream($resume, $template);
        }

        return $this->pdfService->download($resume, $template);
    }

    /**
     * Preview what auto-fill would produce, without saving.
     */
    public function previewAutoFill(): JsonResponse
    {
        $user = auth()->user();

        $preview = $this->autoFillService->previewAutoFill($user);

        return response()->json([
            'preview' => $preview,
        ]);
    }

    /**
     * Validate that a template name is valid.
     */
    public function validateTemplate(Request $request): JsonResponse
    {
        $template = $request->input('template');
        $valid = in_array($template, ['modern', 'classic', 'minimal']);

        return response()->json([
            'valid' => $valid,
            'available' => Resume::getAvailableTemplates(),
        ]);
    }

    /**
     * Authorize that the authenticated user owns the resume or is an admin.
     */
    private function authorizeAccess(Resume $resume): void
    {
        $user = auth()->user();
        if ($resume->user_id !== $user?->id && $user?->role !== 'admin') {
            abort(403, 'You do not have access to this resume.');
        }
    }

    /**
     * Format a resume for the list view (lightweight, no heavy JSON).
     */
    private function formatResumeForList(Resume $resume): array
    {
        return [
            'id' => $resume->id,
            'title' => $resume->title,
            'template' => $resume->template,
            'updated_at' => $resume->updated_at?->toIso8601String(),
            'created_at' => $resume->created_at?->toIso8601String(),
            'last_auto_fill_at' => $resume->last_auto_fill_at?->toIso8601String(),
            'download_count' => (int) ($resume->download_count ?? 0),
            'last_downloaded_at' => $resume->last_downloaded_at?->toIso8601String(),
            'sections_summary' => [
                'education_count' => count($resume->getSection('education')),
                'experience_count' => count($resume->getSection('experience')),
                'skills_count' => count($resume->getSection('skills')),
                'projects_count' => count($resume->getSection('projects')),
                'certifications_count' => count($resume->getSection('certifications')),
            ],
        ];
    }

    /**
     * Render the editor view with all necessary props.
     */
    private function renderEditor(Resume $resume): Response
    {
        $user = auth()->user();

        return Inertia::render('student/ResumeEditor', [
            'resume' => $resume,
            'available_templates' => Resume::getAvailableTemplates(),
            'auto_fill_preview' => $this->autoFillService->previewAutoFill($user),
        ]);
    }
}

