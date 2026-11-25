import { useState, useRef, useEffect, useCallback } from 'react';
import { Head, Link, router } from '@inertiajs/react';
import {
  ArrowLeft,
  Layers,
  Sparkles,
  Trash2,
  AlertTriangle,
  Eye,
  User,
  AlignLeft,
  GraduationCap,
  Briefcase,
  FolderGit2,
  Award,
  ChevronDown,
  ChevronUp,
  Download,
  ExternalLink,
  X,
} from 'lucide-react';
import type { Resume, ResumeTemplate, AutoFillPreview, PersonalInfo, EducationEntry, ExperienceEntry, SkillEntry, ProjectEntry, CertificationEntry } from '../../types/resume';
import { normalizeOptionalUrl } from '../../types/resume';
import { SaveStatusIndicator, SaveStatus } from '../../components/resume-editor/SaveStatusIndicator';
import { trackEvent } from '../../lib/analytics';
import { TemplatePicker } from '../../components/resume-editor/TemplatePicker';
import { PersonalInfoEditor } from '../../components/resume-editor/PersonalInfoEditor';
import { SummaryEditor } from '../../components/resume-editor/SummaryEditor';
import { EducationEditor } from '../../components/resume-editor/EducationEditor';
import { ExperienceEditor } from '../../components/resume-editor/ExperienceEditor';
import { SkillsEditor } from '../../components/resume-editor/SkillsEditor';
import { ProjectsEditor } from '../../components/resume-editor/ProjectsEditor';
import { CertificationsEditor } from '../../components/resume-editor/CertificationsEditor';
import { AutoFillButton } from '../../components/resume-editor/AutoFillButton';
import { LivePreview } from '../../components/resume-editor/LivePreview';

interface ResumeEditorProps {
  resume: Resume;
  available_templates: Record<ResumeTemplate, string>;
  auto_fill_preview?: AutoFillPreview;
}

export default function ResumeEditorPage({
  resume: initialResume,
  available_templates,
  auto_fill_preview,
}: ResumeEditorProps) {
  // Local active resume state
  const [resume, setResume] = useState<Resume>(initialResume);
  const [saveStatus, setSaveStatus] = useState<SaveStatus>('idle');
  const [saveErrorMessage, setSaveErrorMessage] = useState('');
  const [saveQueue, setSaveQueue] = useState<Array<{ section: string; data: any }>>([]);
  const [isDeleting, setIsDeleting] = useState(false);
  const [showDeleteModal, setShowDeleteModal] = useState(false);
  const [showDownloadModal, setShowDownloadModal] = useState(false);
  const [showInlinePdfPreview, setShowInlinePdfPreview] = useState(false);
  const [downloadTemplate, setDownloadTemplate] = useState<ResumeTemplate>(initialResume.template || 'modern');
  const [showConcurrentEditModal, setShowConcurrentEditModal] = useState(false);

  // Section accordion toggle states
  const [openSections, setOpenSections] = useState<Record<string, boolean>>({
    personal_info: true,
    summary: true,
    experience: true,
    education: true,
    skills: true,
    projects: true,
    certifications: true,
  });

  const toggleSection = (sec: string) => {
    setOpenSections((prev) => ({ ...prev, [sec]: !prev[sec] }));
  };

  // Debounced autosave ref and queue management
  const saveTimeoutRef = useRef<NodeJS.Timeout | null>(null);
  const retryTimerRef = useRef<NodeJS.Timeout | null>(null);
  const saveQueueRef = useRef<Array<{ section: string; data: any }>>([]);
  saveQueueRef.current = saveQueue;
  const resumeUpdatedAtRef = useRef<string>(initialResume.updated_at);

  const getXsrfToken = () => {
    if (typeof document === 'undefined') return '';
    const match = document.cookie.match(new RegExp('(^|;\\s*)XSRF-TOKEN=([^;]*)'));
    return match ? decodeURIComponent(match[2]) : '';
  };

  // Sanitize a section payload before sending to backend validation
  const sanitizeSectionForSave = (sectionName: string, sectionData: any): any => {
    if (sectionName === 'personal_info' && sectionData && typeof sectionData === 'object') {
      const pi = { ...sectionData };
      delete pi.photo_url;
      delete pi.photo_path;
      for (const field of ['website', 'linkedin', 'github'] as const) {
        if (pi[field] !== undefined && pi[field] !== null) {
          const normalized = normalizeOptionalUrl(String(pi[field]));
          pi[field] = normalized || null;
        }
      }
      return pi;
    }

    if (sectionName === 'projects' && Array.isArray(sectionData)) {
      return sectionData
        .filter((p: ProjectEntry) => Boolean(p.title?.trim()))
        .map((p: ProjectEntry, idx: number) => ({
          ...p,
          url: normalizeOptionalUrl(p.url) || null,
          order: idx,
        }));
    }

    if (sectionName === 'certifications' && Array.isArray(sectionData)) {
      return sectionData
        .filter((c: CertificationEntry) => Boolean(c.name?.trim()) && Boolean(c.issuer?.trim()))
        .map((c: CertificationEntry, idx: number) => ({
          ...c,
          url: normalizeOptionalUrl(c.url) || null,
          order: idx,
        }));
    }

    if (sectionName === 'education' && Array.isArray(sectionData)) {
      return sectionData
        .filter((e: EducationEntry) => Boolean(e.institution?.trim()) && Boolean(e.degree?.trim()))
        .map((e: EducationEntry, idx: number) => ({ ...e, order: idx }));
    }

    if (sectionName === 'experience' && Array.isArray(sectionData)) {
      return sectionData
        .filter((e: ExperienceEntry) => Boolean(e.company?.trim()) && Boolean(e.position?.trim()))
        .map((e: ExperienceEntry, idx: number) => ({ ...e, order: idx }));
    }

    if (sectionName === 'skills' && Array.isArray(sectionData)) {
      return sectionData
        .filter((s: SkillEntry) => Boolean(s.name?.trim()))
        .map((s: SkillEntry, idx: number) => ({ ...s, order: idx }));
    }

    return sectionData;
  };

  // Perform PATCH request with batched queued sections
  const processSaveQueue = useCallback(async (forceSave = false): Promise<boolean> => {
    if (saveQueueRef.current.length === 0) return true;

    setSaveStatus('saving');
    setSaveErrorMessage('');

    const itemsToSave = [...saveQueueRef.current];
    const mergedPayload = itemsToSave.reduce((acc, item) => {
      acc[item.section] = sanitizeSectionForSave(item.section, item.data);
      return acc;
    }, {} as Record<string, any>);

    const headers: Record<string, string> = {
      'Content-Type': 'application/json',
      Accept: 'application/json',
      'X-XSRF-TOKEN': getXsrfToken(),
    };

    if (!forceSave && resumeUpdatedAtRef.current) {
      headers['X-Resume-Updated-At'] = resumeUpdatedAtRef.current;
    }

    try {
      const res = await fetch(`/resume/${initialResume.id}`, {
        method: 'PATCH',
        headers,
        body: JSON.stringify(mergedPayload),
      });

      if (res.status === 409) {
        setShowConcurrentEditModal(true);
        setSaveStatus('error');
        setSaveErrorMessage('Modified in another tab');
        return false;
      }

      if (!res.ok) {
        const errorJson = await res.json().catch(() => ({}));
        const firstFieldErr = Object.values(errorJson.errors || {}).flat()[0];
        const msg = firstFieldErr || errorJson.message || 'Save failed';
        throw new Error(String(msg));
      }

      const json = await res.json();
      if (json.resume) {
        setResume((prev) => ({
          ...json.resume,
          // Keep any still-in-progress local blank draft cards that haven't filled required fields yet
          education: prev.education && prev.education.length > (json.resume.education?.length ?? 0)
            ? [...(json.resume.education || []), ...prev.education.filter((e) => !e.institution?.trim() || !e.degree?.trim())]
            : json.resume.education,
          experience: prev.experience && prev.experience.length > (json.resume.experience?.length ?? 0)
            ? [...(json.resume.experience || []), ...prev.experience.filter((e) => !e.company?.trim() || !e.position?.trim())]
            : json.resume.experience,
          projects: prev.projects && prev.projects.length > (json.resume.projects?.length ?? 0)
            ? [...(json.resume.projects || []), ...prev.projects.filter((p) => !p.title?.trim())]
            : json.resume.projects,
          certifications: prev.certifications && prev.certifications.length > (json.resume.certifications?.length ?? 0)
            ? [...(json.resume.certifications || []), ...prev.certifications.filter((c) => !c.name?.trim() || !c.issuer?.trim())]
            : json.resume.certifications,
        }));
        if (json.updated_at) {
          resumeUpdatedAtRef.current = json.updated_at;
        }
      }

      // Remove saved items from queue
      setSaveQueue((prev) => prev.filter((item) => !itemsToSave.includes(item)));
      setSaveStatus('saved');

      setTimeout(() => {
        setSaveStatus((prev) => (prev === 'saved' ? 'idle' : prev));
      }, 3000);
      return true;
    } catch (err: any) {
      setSaveStatus('error');
      setSaveErrorMessage(err.message || 'Auto-save failed');

      // Auto-retry after 5 seconds
      if (retryTimerRef.current) clearTimeout(retryTimerRef.current);
      retryTimerRef.current = setTimeout(() => {
        processSaveQueue();
      }, 5000);
      return false;
    }
  }, [initialResume.id]);

  // Schedule debounced autosave (800ms) with queue
  const scheduleAutosave = useCallback(
    (sectionName: string, sectionData: any) => {
      // Optimistic state update
      setResume((prev) => ({ ...prev, [sectionName]: sectionData }));

      // Add to queue (replace existing entry for same section)
      setSaveQueue((prev) => {
        const filtered = prev.filter((item) => item.section !== sectionName);
        return [...filtered, { section: sectionName, data: sectionData }];
      });

      // Clear any pending retry
      if (retryTimerRef.current) {
        clearTimeout(retryTimerRef.current);
      }

      // Schedule partial PATCH
      if (saveTimeoutRef.current) {
        clearTimeout(saveTimeoutRef.current);
      }
      saveTimeoutRef.current = setTimeout(() => {
        processSaveQueue();
      }, 800);
    },
    [processSaveQueue]
  );

  // Clean up timers on unmount
  useEffect(() => {
    return () => {
      if (saveTimeoutRef.current) clearTimeout(saveTimeoutRef.current);
      if (retryTimerRef.current) clearTimeout(retryTimerRef.current);
    };
  }, []);

  // Beforeunload warning if unsaved changes exist
  useEffect(() => {
    const handleBeforeUnload = (e: BeforeUnloadEvent) => {
      if (saveQueue.length > 0 || saveStatus === 'saving') {
        e.preventDefault();
        e.returnValue = '';
      }
    };
    window.addEventListener('beforeunload', handleBeforeUnload);
    return () => window.removeEventListener('beforeunload', handleBeforeUnload);
  }, [saveQueue.length, saveStatus]);

  const handleRetrySave = () => {
    processSaveQueue();
  };

  // Quick auto-fill handler for empty banner
  const handleQuickAutoFill = async () => {
    setSaveStatus('saving');
    try {
      const res = await fetch(`/resume/${resume.id}/auto-fill`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          Accept: 'application/json',
          'X-XSRF-TOKEN': getXsrfToken(),
        },
      });
      if (res.ok) {
        const json = await res.json();
        if (json.resume) {
          setResume(json.resume);
          if (json.updated_at) {
            resumeUpdatedAtRef.current = json.updated_at;
          }
        }
        setSaveStatus('saved');
        setTimeout(() => setSaveStatus('idle'), 2500);
      } else {
        setSaveStatus('error');
        setSaveErrorMessage('Auto-fill request failed');
      }
    } catch {
      setSaveStatus('error');
      setSaveErrorMessage('Auto-fill request failed');
    }
  };

  // Delete resume
  const confirmDelete = () => {
    setIsDeleting(true);
    router.delete(`/resume/${resume.id}`, {
      onFinish: () => setIsDeleting(false),
    });
  };

  // Passport Photo upload & delete handlers
  const handleUploadPhoto = async (file: File) => {
    const formData = new FormData();
    formData.append('photo', file);

    const res = await fetch(`/resume/${initialResume.id}/photo`, {
      method: 'POST',
      headers: {
        Accept: 'application/json',
        'X-XSRF-TOKEN': getXsrfToken(),
      },
      body: formData,
    });

    const json = await res.json().catch(() => ({}));
    if (!res.ok) {
      const firstErr = Object.values(json.errors || {}).flat()[0];
      throw new Error(String(firstErr || json.message || 'Failed to upload photo.'));
    }

    if (json.resume) {
      setResume(json.resume);
    }
    if (json.updated_at) {
      resumeUpdatedAtRef.current = json.updated_at;
    }
  };

  const handleDeletePhoto = async () => {
    const res = await fetch(`/resume/${initialResume.id}/photo`, {
      method: 'DELETE',
      headers: {
        Accept: 'application/json',
        'X-XSRF-TOKEN': getXsrfToken(),
      },
    });

    const json = await res.json().catch(() => ({}));
    if (!res.ok) {
      throw new Error(String(json.message || 'Failed to remove photo.'));
    }

    if (json.resume) {
      setResume(json.resume);
    }
    if (json.updated_at) {
      resumeUpdatedAtRef.current = json.updated_at;
    }
  };

  // PDF Export Handlers (flush queued saves first so downloaded PDF always matches editor state)
  const handleOpenDownloadModal = async () => {
    if (saveQueueRef.current.length > 0) {
      if (saveTimeoutRef.current) clearTimeout(saveTimeoutRef.current);
      await processSaveQueue();
    }
    setDownloadTemplate(resume.template);
    setShowDownloadModal(true);
  };

  const handleDownloadPdf = async () => {
    if (saveQueueRef.current.length > 0) {
      if (saveTimeoutRef.current) clearTimeout(saveTimeoutRef.current);
      await processSaveQueue();
    }
    trackEvent('resume_downloaded', { template: downloadTemplate });
    const url = `/resume/${resume.id}/download?template=${downloadTemplate}`;
    window.location.href = url;
    setShowDownloadModal(false);
  };

  const handlePreviewPdfInTab = async () => {
    if (saveQueueRef.current.length > 0) {
      if (saveTimeoutRef.current) clearTimeout(saveTimeoutRef.current);
      await processSaveQueue();
    }
    const url = `/resume/${resume.id}/download?template=${downloadTemplate}&inline=1`;
    window.open(url, '_blank');
  };

  // Scroll to preview on mobile
  const scrollToPreview = () => {
    const el = document.getElementById('live-preview-section');
    if (el) {
      el.scrollIntoView({ behavior: 'smooth' });
    }
  };

  const isResumeEmpty = !resume.summary?.trim()
    && (!resume.education || resume.education.length === 0)
    && (!resume.experience || resume.experience.length === 0)
    && (!resume.skills || resume.skills.length === 0)
    && (!resume.projects || resume.projects.length === 0)
    && (!resume.certifications || resume.certifications.length === 0);

  return (
    <>
      <Head title={`${resume.title} — Resume Editor`} />

      <div className="flex flex-col w-full max-w-7xl mx-auto pb-20">
        {/* Top Header Bar */}
        <div className="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-200/80 pb-4">
          <div className="flex items-center gap-3">
            <Link
              href="/resume"
              className="p-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 transition-colors cursor-pointer min-h-[44px] min-w-[44px] flex items-center justify-center"
              aria-label="Back to all resumes"
            >
              <ArrowLeft className="w-5 h-5" />
            </Link>

            <div>
              <div className="flex items-center gap-2">
                <h1 className="text-xl sm:text-2xl font-extrabold text-[#142B4A] tracking-tight">
                  {resume.title}
                </h1>
              </div>
              <p className="text-xs text-slate-500 mt-0.5">
                Template: <span className="capitalize font-semibold text-slate-700">{resume.template}</span> · Changes autosave automatically.
              </p>
            </div>
          </div>

          {/* Right Header Status & Actions */}
          <div className="flex items-center gap-3 self-end sm:self-center">
            {/* Download PDF CTA */}
            <button
              type="button"
              onClick={handleOpenDownloadModal}
              className="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-[#187A63] hover:bg-[#13614F] text-white text-xs sm:text-sm font-bold shadow-xs hover:shadow-sm transition-all cursor-pointer min-h-[44px]"
            >
              <Download className="w-4 h-4" />
              <span>Download PDF</span>
            </button>

            {/* Mobile Jump-to-Preview Button */}
            <button
              type="button"
              onClick={scrollToPreview}
              className="lg:hidden inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold cursor-pointer min-h-[44px]"
            >
              <Eye className="w-4 h-4 text-[#187A63]" />
              <span>Preview ↓</span>
            </button>

            {/* Autosave Status Indicator */}
            <SaveStatusIndicator
              status={saveStatus}
              errorMessage={saveErrorMessage}
              onRetry={handleRetrySave}
            />
          </div>
        </div>

        {/* Main Grid: 2-Column Desktop / Stacked Mobile */}
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
          {/* LEFT COLUMN: EDITORS (60% on desktop) */}
          <div className="lg:col-span-7 flex flex-col gap-6">
            {/* Empty Resume Banner */}
            {isResumeEmpty && (
              <div className="bg-blue-50 border border-blue-200 rounded-2xl p-4 sm:p-5 flex items-start gap-3.5">
                <div className="flex-1">
                  <p className="text-blue-900 font-bold text-sm sm:text-base">Your resume is empty</p>
                  <p className="text-blue-700 text-xs sm:text-sm mt-1">
                    Add your information manually below, or{' '}
                    <button
                      type="button"
                      onClick={handleQuickAutoFill}
                      className="underline font-semibold hover:text-blue-900 cursor-pointer"
                    >
                      auto-fill from your InternProven data
                    </button>.
                  </p>
                </div>
              </div>
            )}

            {/* Resume Settings Card */}
            <div className="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-4">
              <span className="text-xs font-extrabold uppercase tracking-wider text-[#142B4A] flex items-center gap-1.5">
                <Layers className="w-4 h-4 text-[#187A63]" />
                <span>Resume Settings</span>
              </span>

              <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                {/* Title */}
                <div>
                  <label htmlFor="edit-title" className="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                    Resume Title
                  </label>
                  <input
                    id="edit-title"
                    type="text"
                    maxLength={100}
                    value={resume.title}
                    onChange={(e) => scheduleAutosave('title', e.target.value)}
                    className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-hidden focus:ring-2 focus:ring-[#187A63] focus:border-[#187A63]"
                  />
                </div>

                {/* Template Selector */}
                <div>
                  <label htmlFor="edit-template" className="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                    Active Template
                  </label>
                  <select
                    id="edit-template"
                    value={resume.template}
                    onChange={(e) => scheduleAutosave('template', e.target.value as ResumeTemplate)}
                    className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white font-medium text-slate-700 focus:outline-hidden focus:ring-2 focus:ring-[#187A63]"
                  >
                    {Object.entries(available_templates).map(([key, label]) => (
                      <option key={key} value={key}>
                        {label}
                      </option>
                    ))}
                  </select>
                </div>
              </div>
            </div>

            {/* SECTION 1: Personal Info */}
            <div className="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
              <button
                type="button"
                onClick={() => toggleSection('personal_info')}
                className="w-full p-4 sm:p-5 flex items-center justify-between text-left hover:bg-slate-50/50 transition-colors cursor-pointer"
              >
                <div className="flex items-center gap-2.5">
                  <div className="w-8 h-8 rounded-xl bg-slate-100 flex items-center justify-center text-[#142B4A]">
                    <User className="w-4 h-4 text-[#187A63]" />
                  </div>
                  <div>
                    <h2 className="text-sm sm:text-base font-bold text-[#142B4A]">Personal Information</h2>
                    <p className="text-xs text-slate-500">Name, contact details, and career headline</p>
                  </div>
                </div>
                {openSections.personal_info ? <ChevronUp className="w-5 h-5 text-slate-400" /> : <ChevronDown className="w-5 h-5 text-slate-400" />}
              </button>

              {openSections.personal_info && (
                <div className="p-4 sm:p-6 border-t border-slate-100 bg-white">
                  <PersonalInfoEditor
                    personalInfo={resume.personal_info}
                    onChange={(updated: PersonalInfo) => scheduleAutosave('personal_info', updated)}
                    onUploadPhoto={handleUploadPhoto}
                    onDeletePhoto={handleDeletePhoto}
                  />
                </div>
              )}
            </div>

            {/* SECTION 2: Professional Summary */}
            <div className="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
              <button
                type="button"
                onClick={() => toggleSection('summary')}
                className="w-full p-4 sm:p-5 flex items-center justify-between text-left hover:bg-slate-50/50 transition-colors cursor-pointer"
              >
                <div className="flex items-center gap-2.5">
                  <div className="w-8 h-8 rounded-xl bg-slate-100 flex items-center justify-center text-[#142B4A]">
                    <AlignLeft className="w-4 h-4 text-[#187A63]" />
                  </div>
                  <div>
                    <h2 className="text-sm sm:text-base font-bold text-[#142B4A]">Professional Summary</h2>
                    <p className="text-xs text-slate-500">Executive summary introducing your qualifications</p>
                  </div>
                </div>
                {openSections.summary ? <ChevronUp className="w-5 h-5 text-slate-400" /> : <ChevronDown className="w-5 h-5 text-slate-400" />}
              </button>

              {openSections.summary && (
                <div className="p-4 sm:p-6 border-t border-slate-100 bg-white">
                  <SummaryEditor
                    summary={resume.summary}
                    onChange={(updated: string) => scheduleAutosave('summary', updated)}
                  />
                </div>
              )}
            </div>

            {/* SECTION 3: Experience */}
            <div className="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
              <button
                type="button"
                onClick={() => toggleSection('experience')}
                className="w-full p-4 sm:p-5 flex items-center justify-between text-left hover:bg-slate-50/50 transition-colors cursor-pointer"
              >
                <div className="flex items-center gap-2.5">
                  <div className="w-8 h-8 rounded-xl bg-slate-100 flex items-center justify-center text-[#142B4A]">
                    <Briefcase className="w-4 h-4 text-[#187A63]" />
                  </div>
                  <div>
                    <h2 className="text-sm sm:text-base font-bold text-[#142B4A]">
                      Experience ({resume.experience?.length || 0})
                    </h2>
                    <p className="text-xs text-slate-500">Virtual internships, freelance, and previous roles</p>
                  </div>
                </div>
                {openSections.experience ? <ChevronUp className="w-5 h-5 text-slate-400" /> : <ChevronDown className="w-5 h-5 text-slate-400" />}
              </button>

              {openSections.experience && (
                <div className="p-4 sm:p-6 border-t border-slate-100 bg-white">
                  <ExperienceEditor
                    entries={resume.experience}
                    onChange={(updated: ExperienceEntry[]) => scheduleAutosave('experience', updated)}
                  />
                </div>
              )}
            </div>

            {/* SECTION 4: Education */}
            <div className="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
              <button
                type="button"
                onClick={() => toggleSection('education')}
                className="w-full p-4 sm:p-5 flex items-center justify-between text-left hover:bg-slate-50/50 transition-colors cursor-pointer"
              >
                <div className="flex items-center gap-2.5">
                  <div className="w-8 h-8 rounded-xl bg-slate-100 flex items-center justify-center text-[#142B4A]">
                    <GraduationCap className="w-4 h-4 text-[#187A63]" />
                  </div>
                  <div>
                    <h2 className="text-sm sm:text-base font-bold text-[#142B4A]">
                      Education ({resume.education?.length || 0})
                    </h2>
                    <p className="text-xs text-slate-500">Degrees, academic background, and universities</p>
                  </div>
                </div>
                {openSections.education ? <ChevronUp className="w-5 h-5 text-slate-400" /> : <ChevronDown className="w-5 h-5 text-slate-400" />}
              </button>

              {openSections.education && (
                <div className="p-4 sm:p-6 border-t border-slate-100 bg-white">
                  <EducationEditor
                    entries={resume.education}
                    onChange={(updated: EducationEntry[]) => scheduleAutosave('education', updated)}
                  />
                </div>
              )}
            </div>

            {/* SECTION 5: Skills */}
            <div className="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
              <button
                type="button"
                onClick={() => toggleSection('skills')}
                className="w-full p-4 sm:p-5 flex items-center justify-between text-left hover:bg-slate-50/50 transition-colors cursor-pointer"
              >
                <div className="flex items-center gap-2.5">
                  <div className="w-8 h-8 rounded-xl bg-slate-100 flex items-center justify-center text-[#142B4A]">
                    <Sparkles className="w-4 h-4 text-[#187A63]" />
                  </div>
                  <div>
                    <h2 className="text-sm sm:text-base font-bold text-[#142B4A]">
                      Skills ({resume.skills?.length || 0})
                    </h2>
                    <p className="text-xs text-slate-500">Technical competencies grouped by discipline</p>
                  </div>
                </div>
                {openSections.skills ? <ChevronUp className="w-5 h-5 text-slate-400" /> : <ChevronDown className="w-5 h-5 text-slate-400" />}
              </button>

              {openSections.skills && (
                <div className="p-4 sm:p-6 border-t border-slate-100 bg-white">
                  <SkillsEditor
                    entries={resume.skills}
                    onChange={(updated: SkillEntry[]) => scheduleAutosave('skills', updated)}
                  />
                </div>
              )}
            </div>

            {/* SECTION 6: Projects */}
            <div className="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
              <button
                type="button"
                onClick={() => toggleSection('projects')}
                className="w-full p-4 sm:p-5 flex items-center justify-between text-left hover:bg-slate-50/50 transition-colors cursor-pointer"
              >
                <div className="flex items-center gap-2.5">
                  <div className="w-8 h-8 rounded-xl bg-slate-100 flex items-center justify-center text-[#142B4A]">
                    <FolderGit2 className="w-4 h-4 text-[#187A63]" />
                  </div>
                  <div>
                    <h2 className="text-sm sm:text-base font-bold text-[#142B4A]">
                      Projects ({resume.projects?.length || 0})
                    </h2>
                    <p className="text-xs text-slate-500">Key deliverables, applications, and repo links</p>
                  </div>
                </div>
                {openSections.projects ? <ChevronUp className="w-5 h-5 text-slate-400" /> : <ChevronDown className="w-5 h-5 text-slate-400" />}
              </button>

              {openSections.projects && (
                <div className="p-4 sm:p-6 border-t border-slate-100 bg-white">
                  <ProjectsEditor
                    entries={resume.projects}
                    onChange={(updated: ProjectEntry[]) => scheduleAutosave('projects', updated)}
                  />
                </div>
              )}
            </div>

            {/* SECTION 7: Certifications */}
            <div className="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
              <button
                type="button"
                onClick={() => toggleSection('certifications')}
                className="w-full p-4 sm:p-5 flex items-center justify-between text-left hover:bg-slate-50/50 transition-colors cursor-pointer"
              >
                <div className="flex items-center gap-2.5">
                  <div className="w-8 h-8 rounded-xl bg-slate-100 flex items-center justify-center text-[#142B4A]">
                    <Award className="w-4 h-4 text-[#187A63]" />
                  </div>
                  <div>
                    <h2 className="text-sm sm:text-base font-bold text-[#142B4A]">
                      Certifications ({resume.certifications?.length || 0})
                    </h2>
                    <p className="text-xs text-slate-500">InternProven certificates and verifiable credentials</p>
                  </div>
                </div>
                {openSections.certifications ? <ChevronUp className="w-5 h-5 text-slate-400" /> : <ChevronDown className="w-5 h-5 text-slate-400" />}
              </button>

              {openSections.certifications && (
                <div className="p-4 sm:p-6 border-t border-slate-100 bg-white">
                  <CertificationsEditor
                    entries={resume.certifications}
                    onChange={(updated: CertificationEntry[]) => scheduleAutosave('certifications', updated)}
                  />
                </div>
              )}
            </div>

            {/* Bottom Actions Card */}
            <div className="bg-slate-50 rounded-2xl border border-slate-200/80 p-5 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4">
              <AutoFillButton
                resumeId={resume.id}
                initialPreview={auto_fill_preview}
                onAutoFillSuccess={(refreshed) => setResume(refreshed)}
              />

              <button
                type="button"
                onClick={() => setShowDeleteModal(true)}
                className="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl text-rose-600 hover:text-rose-700 hover:bg-rose-50 border border-transparent hover:border-rose-200 text-xs sm:text-sm font-semibold transition-colors cursor-pointer min-h-[44px]"
              >
                <Trash2 className="w-4 h-4" />
                <span>Delete Resume</span>
              </button>
            </div>
          </div>

          {/* RIGHT COLUMN: LIVE PREVIEW (40% on desktop, sticky) */}
          <div id="live-preview-section" className="lg:col-span-5 lg:sticky lg:top-8">
            <LivePreview
              resume={resume}
              template={resume.template}
              onDownload={handleOpenDownloadModal}
            />
          </div>
        </div>
      </div>

      {/* Download PDF Modal */}
      {showDownloadModal && (
        <div
          className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs"
          role="dialog"
          aria-modal="true"
          aria-labelledby="download-modal-title"
        >
          <div className="bg-white rounded-3xl border border-slate-200 p-6 sm:p-7 max-w-3xl w-full shadow-2xl space-y-6 animate-in fade-in zoom-in-95 duration-150 max-h-[90vh] overflow-y-auto">
            <div className="flex items-start justify-between gap-3 border-b border-slate-100 pb-4">
              <div>
                <h3 id="download-modal-title" className="text-xl font-bold text-[#142B4A] flex items-center gap-2">
                  <Download className="w-5 h-5 text-[#187A63]" />
                  <span>{showInlinePdfPreview ? `PDF Preview — ${downloadTemplate}` : 'Download Resume PDF'}</span>
                </h3>
                <p className="text-xs sm:text-sm text-slate-500 mt-1">
                  {showInlinePdfPreview
                    ? 'Review the generated print layout below before saving to your device.'
                    : 'Choose a template design for your document. You can preview in a new tab, embed inline, or download immediately.'}
                </p>
              </div>

              <button
                type="button"
                onClick={() => setShowDownloadModal(false)}
                className="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors cursor-pointer"
                aria-label="Close modal"
              >
                <X className="w-5 h-5" />
              </button>
            </div>

            {/* Template Selector / Inline Preview Content */}
            {showInlinePdfPreview ? (
              <div className="space-y-3">
                <iframe
                  src={`/resume/${resume.id}/download?template=${downloadTemplate}&inline=1`}
                  className="w-full h-[520px] border border-slate-200 rounded-2xl bg-slate-50"
                  title="Resume PDF Preview"
                />
                <button
                  type="button"
                  onClick={() => setShowInlinePdfPreview(false)}
                  className="text-xs font-semibold text-[#187A63] hover:underline cursor-pointer"
                >
                  ← Change template
                </button>
              </div>
            ) : (
              <div>
                <span className="text-xs font-bold uppercase tracking-wider text-slate-700 block mb-3">
                  Selected Template
                </span>
                <TemplatePicker value={downloadTemplate} onChange={setDownloadTemplate} />
              </div>
            )}

            {/* Modal Actions */}
            <div className="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 pt-2 border-t border-slate-100">
              <div className="flex flex-wrap items-center gap-2">
                <button
                  type="button"
                  onClick={() => setShowInlinePdfPreview((prev) => !prev)}
                  className="inline-flex items-center justify-center gap-2 px-3.5 py-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs sm:text-sm font-semibold transition-colors cursor-pointer min-h-[44px]"
                >
                  <Eye className="w-4 h-4 text-[#187A63]" />
                  <span>{showInlinePdfPreview ? 'Change Template' : 'Preview PDF'}</span>
                </button>

                <button
                  type="button"
                  onClick={handlePreviewPdfInTab}
                  className="inline-flex items-center justify-center gap-2 px-3.5 py-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs sm:text-sm font-semibold transition-colors cursor-pointer min-h-[44px]"
                >
                  <ExternalLink className="w-4 h-4 text-slate-500" />
                  <span>Open in New Tab</span>
                </button>
              </div>

              <div className="flex items-center justify-end gap-2.5">
                <button
                  type="button"
                  onClick={() => setShowDownloadModal(false)}
                  className="px-4 py-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs sm:text-sm font-semibold transition-colors cursor-pointer min-h-[44px]"
                >
                  Close
                </button>

                <button
                  type="button"
                  onClick={handleDownloadPdf}
                  className="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-xl bg-[#187A63] hover:bg-[#13614F] text-white text-xs sm:text-sm font-bold shadow-xs hover:shadow-md transition-all cursor-pointer min-h-[44px]"
                >
                  <Download className="w-4 h-4" />
                  <span>Download PDF</span>
                </button>
              </div>
            </div>
          </div>
        </div>
      )}

      {/* Concurrent Edit Warning Modal */}
      {showConcurrentEditModal && (
        <div
          className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs"
          role="dialog"
          aria-modal="true"
        >
          <div className="bg-white rounded-3xl border border-slate-200 p-6 sm:p-7 max-w-md w-full shadow-2xl space-y-4 modal-responsive-card max-h-[90vh] overflow-y-auto">
            <div className="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center border border-amber-100">
              <AlertTriangle className="w-6 h-6" />
            </div>

            <div>
              <h3 className="text-lg font-bold text-[#142B4A]">
                Resume was modified elsewhere
              </h3>
              <p className="text-xs sm:text-sm text-slate-600 mt-1.5 leading-relaxed">
                This resume was edited in another tab or browser. Your recent changes here haven&rsquo;t been saved to prevent accidentally overwriting newer changes.
              </p>
              <p className="text-xs sm:text-sm text-slate-600 mt-1 leading-relaxed">
                What would you like to do?
              </p>
            </div>

            <div className="flex flex-col gap-2.5 pt-2">
              <button
                type="button"
                onClick={() => window.location.reload()}
                className="w-full py-2.5 px-4 rounded-xl border border-slate-200 text-xs sm:text-sm font-semibold text-slate-700 hover:bg-slate-50 cursor-pointer text-center min-h-[44px]"
              >
                Load latest version (discard my changes)
              </button>
              <button
                type="button"
                onClick={() => {
                  setShowConcurrentEditModal(false);
                  processSaveQueue(true);
                }}
                className="w-full py-2.5 px-4 rounded-xl bg-[#187A63] hover:bg-[#13614F] text-white text-xs sm:text-sm font-bold shadow-xs cursor-pointer text-center min-h-[44px]"
              >
                Save my changes anyway (overwrites other tab)
              </button>
            </div>
          </div>
        </div>
      )}

      {/* Delete Confirmation Modal */}
      {showDeleteModal && (
        <div
          className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs"
          role="dialog"
          aria-modal="true"
        >
          <div className="bg-white rounded-3xl border border-slate-200 p-6 max-w-md w-full shadow-2xl space-y-4 modal-responsive-card max-h-[90vh] overflow-y-auto">
            <div className="w-10 h-10 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center border border-rose-100">
              <AlertTriangle className="w-5 h-5" />
            </div>

            <div>
              <h3 className="text-lg font-bold text-[#142B4A]">
                Delete &lsquo;{resume.title}&rsquo;?
              </h3>
              <p className="text-xs sm:text-sm text-slate-600 mt-1 leading-relaxed">
                This will permanently delete this resume. This action cannot be undone.
              </p>
            </div>

            <div className="flex items-center justify-end gap-3 pt-2">
              <button
                type="button"
                onClick={() => setShowDeleteModal(false)}
                disabled={isDeleting}
                className="px-4 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm font-semibold text-slate-700 hover:bg-slate-50 cursor-pointer min-h-[44px]"
              >
                Cancel
              </button>
              <button
                type="button"
                onClick={confirmDelete}
                disabled={isDeleting}
                className="px-4 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs sm:text-sm font-bold shadow-xs transition-colors cursor-pointer min-h-[44px]"
              >
                {isDeleting ? 'Deleting...' : 'Delete Resume'}
              </button>
            </div>
          </div>
        </div>
      )}
    </>
  );
}
