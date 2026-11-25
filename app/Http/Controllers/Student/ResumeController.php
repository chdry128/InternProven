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
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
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
     * Normalize optional user-entered URLs before Laravel validation.
     * Empty strings become null; scheme-less domain values (e.g. github.com/user)
     * get https:// prepended, while explicit non-http(s) schemes (e.g. javascript:)
     * are preserved untouched so validation rejects them cleanly.
     */
    private function normalizeOptionalUrl(mixed $value): ?string
    {
        if (!is_string($value)) {
            return null;
        }

        $trimmed = trim($value);
        if ($trimmed === '') {
            return null;
        }

        if (preg_match('/^[a-z][a-z0-9+.-]*:/i', $trimmed)) {
            return $trimmed;
        }

        if (preg_match('/^[^\s\/]+\.[^\s]+$/i', $trimmed)) {
            return 'https://' . ltrim($trimmed, '/');
        }

        return $trimmed;
    }

    /**
     * Normalize optional nullable string fields so empty strings become null.
     */
    private function normalizeOptionalString(mixed $value): ?string
    {
        if (!is_string($value)) {
            return null;
        }

        $trimmed = trim($value);
        return $trimmed === '' ? null : $trimmed;
    }

    /**
     * Pre-normalize nested URL and optional text inputs on the request before validating.
     */
    private function normalizeResumeUpdateRequest(Request $request): void
    {
        $payload = [];

        if ($request->has('personal_info') && is_array($request->input('personal_info'))) {
            $pi = $request->input('personal_info');
            foreach (['full_name', 'email', 'phone', 'location', 'summary_headline'] as $field) {
                if (array_key_exists($field, $pi)) {
                    $pi[$field] = $this->normalizeOptionalString($pi[$field]);
                }
            }
            foreach (['website', 'linkedin', 'github'] as $urlField) {
                if (array_key_exists($urlField, $pi)) {
                    $pi[$urlField] = $this->normalizeOptionalUrl($pi[$urlField]);
                }
            }
            $payload['personal_info'] = $pi;
        }

        if ($request->has('projects') && is_array($request->input('projects'))) {
            $projects = $request->input('projects');
            foreach ($projects as $idx => $proj) {
                if (!is_array($proj)) {
                    continue;
                }
                if (array_key_exists('url', $proj)) {
                    $projects[$idx]['url'] = $this->normalizeOptionalUrl($proj['url']);
                }
                foreach (['description', 'date'] as $field) {
                    if (array_key_exists($field, $proj)) {
                        $projects[$idx][$field] = $this->normalizeOptionalString($proj[$field]);
                    }
                }
            }
            $payload['projects'] = $projects;
        }

        if ($request->has('certifications') && is_array($request->input('certifications'))) {
            $certs = $request->input('certifications');
            foreach ($certs as $idx => $cert) {
                if (!is_array($cert)) {
                    continue;
                }
                if (array_key_exists('url', $cert)) {
                    $certs[$idx]['url'] = $this->normalizeOptionalUrl($cert['url']);
                }
                foreach (['date', 'credential_id'] as $field) {
                    if (array_key_exists($field, $cert)) {
                        $certs[$idx][$field] = $this->normalizeOptionalString($cert[$field]);
                    }
                }
            }
            $payload['certifications'] = $certs;
        }

        foreach (['education', 'experience'] as $sec) {
            if ($request->has($sec) && is_array($request->input($sec))) {
                $entries = $request->input($sec);
                foreach ($entries as $idx => $entry) {
                    if (!is_array($entry)) {
                        continue;
                    }
                    foreach (['field', 'start_date', 'end_date', 'description'] as $field) {
                        if (array_key_exists($field, $entry)) {
                            $entries[$idx][$field] = $this->normalizeOptionalString($entry[$field]);
                        }
                    }
                }
                $payload[$sec] = $entries;
            }
        }

        if (!empty($payload)) {
            $request->merge($payload);
        }
    }

    /**
     * Attach safe photo_url to resume personal_info for client rendering without modifying DB state.
     */
    private function enrichResumeForClient(Resume $resume): Resume
    {
        $pi = is_array($resume->personal_info) ? $resume->personal_info : [];
        $photoPath = $pi['photo_path'] ?? null;

        if ($photoPath && Storage::disk('local')->exists($photoPath)) {
            $version = ($resume->updated_at?->timestamp ?? time()) . '_' . substr(md5($photoPath), 0, 6);
            $pi['photo_url'] = route('resume.photo.show', ['resume' => $resume->id], false) . '?v=' . $version;
        } else {
            unset($pi['photo_url']);
        }

        $resume->setAttribute('personal_info', $pi);
        return $resume;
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

        $this->normalizeResumeUpdateRequest($request);

        $validated = $request->validate([
            'title' => 'sometimes|string|max:100',
            'template' => ['sometimes', Rule::in(['modern', 'classic', 'minimal'])],
            'personal_info' => 'sometimes|array',
            'personal_info.full_name' => ['nullable', 'string', 'max:100', 'regex:/^[\pL\pM\pZ\pP\pN]+$/u'],
            'personal_info.email' => 'nullable|email|max:100',
            'personal_info.phone' => 'nullable|string|max:30',
            'personal_info.location' => 'nullable|string|max:100',
            'personal_info.website' => ['nullable', 'url', 'max:255', 'regex:/^https?:\/\//i'],
            'personal_info.linkedin' => ['nullable', 'url', 'max:255', 'regex:/^https?:\/\/([a-z0-9-]+\.)?linkedin\.com(\/|$)/i'],
            'personal_info.github' => ['nullable', 'url', 'max:255', 'regex:/^https?:\/\/([a-z0-9-]+\.)?github\.com(\/|$)/i'],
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
            'projects.*.url' => ['nullable', 'url', 'max:255', 'regex:/^https?:\/\//i'],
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
            'certifications.*.url' => ['nullable', 'url', 'max:255', 'regex:/^https?:\/\//i'],
            'certifications.*.order' => 'integer',
        ]);

        if (isset($validated['summary'])) {
            $validated['summary'] = strip_tags($validated['summary']);
        }

        // Always preserve uploaded passport photo path inside personal_info
        if (isset($validated['personal_info'])) {
            $existingPhotoPath = is_array($resume->personal_info) ? ($resume->personal_info['photo_path'] ?? null) : null;
            if ($existingPhotoPath) {
                $validated['personal_info']['photo_path'] = $existingPhotoPath;
            }
        }

        $resume->update($validated);
        $fresh = $this->enrichResumeForClient($resume->fresh());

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

        $photoPath = is_array($resume->personal_info) ? ($resume->personal_info['photo_path'] ?? null) : null;
        if ($photoPath && Storage::disk('local')->exists($photoPath)) {
            Storage::disk('local')->delete($photoPath);
        }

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
            'resume' => $this->enrichResumeForClient($resume->fresh()),
            'message' => 'Resume re-filled from your InternProven data. All manual edits were overwritten.',
        ]);
    }

    /**
     * Upload and center-crop/store a passport-size photo for the resume.
     */
    public function uploadPhoto(Request $request, Resume $resume): JsonResponse
    {
        $this->authorizeAccess($resume);

        $request->validate([
            'photo' => 'required|file|mimes:png,jpg,jpeg|max:3072',
        ]);

        $file = $request->file('photo');
        $extension = strtolower($file->getClientOriginalExtension());
        if (!in_array($extension, ['png', 'jpg', 'jpeg'])) {
            abort(422, 'Passport photo must be a PNG or JPG image.');
        }

        if (function_exists('finfo_open')) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $actualMime = finfo_file($finfo, $file->path());
            finfo_close($finfo);
            if (!in_array($actualMime, ['image/png', 'image/jpeg'])) {
                abort(422, 'Uploaded file is not a valid PNG or JPG image.');
            }
        }

        Storage::disk('local')->makeDirectory('resume_photos');

        $oldPath = is_array($resume->personal_info) ? ($resume->personal_info['photo_path'] ?? null) : null;
        $storedPath = null;

        // When GD is available, normalize to crisp 350x450 (7:9 passport ratio) & strip EXIF
        if (extension_loaded('gd')) {
            $storedPath = $this->processPassportPhotoWithGd($file->path(), $resume->id);
        }

        if (!$storedPath) {
            $storedPath = $file->store('resume_photos', 'local');
        }

        if (!$storedPath || !Storage::disk('local')->exists($storedPath)) {
            return response()->json([
                'success' => false,
                'message' => 'Could not save uploaded passport photo.',
            ], 500);
        }

        if ($oldPath && $oldPath !== $storedPath && Storage::disk('local')->exists($oldPath)) {
            Storage::disk('local')->delete($oldPath);
        }

        $personalInfo = is_array($resume->personal_info) ? $resume->personal_info : [];
        $personalInfo['photo_path'] = $storedPath;
        $resume->personal_info = $personalInfo;
        $resume->touch();
        $resume->save();

        $fresh = $this->enrichResumeForClient($resume->fresh());

        return response()->json([
            'success' => true,
            'resume' => $fresh,
            'photo_url' => $fresh->personal_info['photo_url'] ?? null,
            'updated_at' => $fresh->updated_at?->toIso8601String(),
        ]);
    }

    /**
     * Delete the passport-size photo attached to the resume.
     */
    public function deletePhoto(Resume $resume): JsonResponse
    {
        $this->authorizeAccess($resume);

        $personalInfo = is_array($resume->personal_info) ? $resume->personal_info : [];
        $oldPath = $personalInfo['photo_path'] ?? null;

        if ($oldPath && Storage::disk('local')->exists($oldPath)) {
            Storage::disk('local')->delete($oldPath);
        }

        unset($personalInfo['photo_path'], $personalInfo['photo_url']);
        $resume->personal_info = $personalInfo;
        $resume->touch();
        $resume->save();

        $fresh = $this->enrichResumeForClient($resume->fresh());

        return response()->json([
            'success' => true,
            'resume' => $fresh,
            'updated_at' => $fresh->updated_at?->toIso8601String(),
        ]);
    }

    /**
     * Stream the private passport photo for authorized resume owner or admin.
     */
    public function showPhoto(Resume $resume): BinaryFileResponse
    {
        $this->authorizeAccess($resume);

        $photoPath = is_array($resume->personal_info) ? ($resume->personal_info['photo_path'] ?? null) : null;
        if (!$photoPath || !Storage::disk('local')->exists($photoPath)) {
            abort(404, 'Passport photo not found.');
        }

        $absolutePath = Storage::disk('local')->path($photoPath);
        $mime = function_exists('mime_content_type') ? (string) mime_content_type($absolutePath) : '';
        if (!str_starts_with($mime, 'image/')) {
            $mime = str_ends_with(strtolower($absolutePath), '.png') ? 'image/png' : 'image/jpeg';
        }

        return response()->file($absolutePath, [
            'Content-Type' => $mime,
            'Cache-Control' => 'private, max-age=3600',
        ]);
    }

    /**
     * Center-crop and resize a passport photo to standard 350x450 (7:9 ratio) using GD.
     */
    private function processPassportPhotoWithGd(string $sourcePath, mixed $resumeId): ?string
    {
        try {
            $info = @getimagesize($sourcePath);
            if (!$info) {
                return null;
            }

            [$srcW, $srcH, $type] = $info;
            if ($srcW <= 0 || $srcH <= 0) {
                return null;
            }

            $srcImg = match ($type) {
                IMAGETYPE_JPEG => @imagecreatefromjpeg($sourcePath),
                IMAGETYPE_PNG => @imagecreatefrompng($sourcePath),
                default => null,
            };

            if (!$srcImg) {
                return null;
            }

            $targetW = 350;
            $targetH = 450;
            $targetRatio = $targetW / $targetH;
            $srcRatio = $srcW / $srcH;

            if ($srcRatio > $targetRatio) {
                $cropH = $srcH;
                $cropW = (int) round($srcH * $targetRatio);
                $cropX = (int) floor(($srcW - $cropW) / 2);
                $cropY = 0;
            } else {
                $cropW = $srcW;
                $cropH = (int) round($srcW / $targetRatio);
                $cropX = 0;
                $cropY = (int) floor(($srcH - $cropH) / 4); // Bias slightly upward for portrait headrooms
            }

            $destImg = imagecreatetruecolor($targetW, $targetH);
            $white = imagecolorallocate($destImg, 255, 255, 255);
            imagefill($destImg, 0, 0, $white);
            imagecopyresampled($destImg, $srcImg, 0, 0, $cropX, $cropY, $targetW, $targetH, $cropW, $cropH);

            $filename = "resume_photos/resume_{$resumeId}_" . Str::lower(Str::random(12)) . '.jpg';
            $destPath = Storage::disk('local')->path($filename);
            $saved = @imagejpeg($destImg, $destPath, 90);

            imagedestroy($srcImg);
            imagedestroy($destImg);

            return $saved ? $filename : null;
        } catch (\Throwable) {
            return null;
        }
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
            'resume' => $this->enrichResumeForClient($resume),
            'available_templates' => Resume::getAvailableTemplates(),
            'auto_fill_preview' => $this->autoFillService->previewAutoFill($user),
        ]);
    }
}

