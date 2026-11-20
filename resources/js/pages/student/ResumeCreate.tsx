import { useState } from 'react';
import { Head, Link, router } from '@inertiajs/react';
import { ArrowLeft, Check, Sparkles, Eye, X, Loader2, BookOpen, Briefcase, Award, FolderGit2 } from 'lucide-react';
import { TemplatePicker } from '../../components/resume-editor/TemplatePicker';
import { trackEvent } from '../../lib/analytics';
import type { AutoFillPreview, ResumeTemplate } from '../../types/resume';

interface ResumeCreateProps {
  auto_fill_preview: AutoFillPreview;
  available_templates: Record<ResumeTemplate, string>;
  default_template: ResumeTemplate;
}

export default function ResumeCreatePage({
  auto_fill_preview,
  default_template,
}: ResumeCreateProps) {
  const [title, setTitle] = useState('Full-Stack Developer Resume');
  const [template, setTemplate] = useState<ResumeTemplate>(default_template || 'modern');
  const [autoFill, setAutoFill] = useState(true);
  const [titleError, setTitleError] = useState('');
  const [isSubmitting, setIsSubmitting] = useState(false);
  const [showPreviewModal, setShowPreviewModal] = useState(false);

  const handleTitleChange = (val: string) => {
    setTitle(val);
    if (!val.trim()) {
      setTitleError('Resume title is required.');
    } else if (val.length > 100) {
      setTitleError('Resume title cannot exceed 100 characters.');
    } else {
      setTitleError('');
    }
  };

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();

    if (!title.trim()) {
      setTitleError('Resume title is required.');
      return;
    }
    if (title.length > 100) {
      setTitleError('Resume title cannot exceed 100 characters.');
      return;
    }

    setIsSubmitting(true);
    router.post(
      '/resume',
      {
        title: title.trim(),
        template,
        auto_fill: autoFill,
      },
      {
        onSuccess: () => {
          trackEvent('resume_created', { template });
        },
        onError: (errs) => {
          setIsSubmitting(false);
          if (errs.title) setTitleError(errs.title);
        },
        onFinish: () => {
          setIsSubmitting(false);
        },
      }
    );
  };

  const preview = auto_fill_preview;

  return (
    <>
      <Head title="Create New Resume — InternProven Student Portal" />

      <div className="flex flex-col w-full max-w-3xl mx-auto pb-16">
        {/* Navigation & Header */}
        <div className="mb-6">
          <Link
            href="/resume"
            className="inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-slate-500 hover:text-[#142B4A] transition-colors mb-3 cursor-pointer"
          >
            <ArrowLeft className="w-4 h-4" />
            <span>Back to Resumes</span>
          </Link>

          <h1 className="text-2xl sm:text-3xl font-extrabold text-[#142B4A] tracking-tight">
            Create New Resume
          </h1>
          <p className="text-xs sm:text-sm text-slate-500 mt-1">
            Choose a starting template and auto-fill your verified coursework into an ATS-friendly layout.
          </p>
        </div>

        {/* Form */}
        <form onSubmit={handleSubmit} className="flex flex-col gap-6">
          {/* Section 1: Resume Title */}
          <div className="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
            <label
              htmlFor="resume-title"
              className="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5"
            >
              Resume Title <span className="text-rose-500">*</span>
            </label>
            <input
              id="resume-title"
              type="text"
              value={title}
              maxLength={100}
              onChange={(e) => handleTitleChange(e.target.value)}
              placeholder="e.g., Software Dev Resume or Business Analyst Resume"
              className={`w-full px-4 py-3 rounded-xl border text-sm transition-all focus:outline-hidden focus:ring-2 focus:ring-[#187A63] ${
                titleError
                  ? 'border-rose-400 bg-rose-50/30 text-rose-900 focus:ring-rose-500'
                  : 'border-slate-300 bg-white text-slate-900 focus:border-[#187A63]'
              }`}
            />
            <div className="flex items-center justify-between mt-1.5 text-xs">
              {titleError ? (
                <span className="text-rose-600 font-medium">{titleError}</span>
              ) : (
                <span className="text-slate-400">
                  Tip: Name this resume for the specific role or industry you&rsquo;re targeting.
                </span>
              )}
              <span className={`font-mono ${title.length > 90 ? 'text-amber-600' : 'text-slate-400'}`}>
                {title.length}/100
              </span>
            </div>
          </div>

          {/* Section 2: Choose Template */}
          <div className="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
            <div className="mb-4">
              <h2 className="text-xs font-bold uppercase tracking-wider text-slate-700">
                Choose a Template <span className="text-rose-500">*</span>
              </h2>
              <p className="text-xs text-slate-500 mt-0.5">
                All templates are ATS-optimized and can be switched anytime in the editor.
              </p>
            </div>

            <TemplatePicker value={template} onChange={setTemplate} />
          </div>

          {/* Section 3: Auto-Fill Options */}
          <div className="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
            <div className="flex items-start justify-between gap-4 mb-4">
              <div>
                <h2 className="text-xs font-bold uppercase tracking-wider text-slate-700 flex items-center gap-1.5">
                  <Sparkles className="w-4 h-4 text-[#187A63]" />
                  <span>Auto-fill from InternProven</span>
                </h2>
                <p className="text-xs text-slate-500 mt-0.5">
                  Save hours by automatically syncing verified credentials and projects.
                </p>
              </div>

              <button
                type="button"
                onClick={() => setShowPreviewModal(true)}
                className="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-semibold transition-colors cursor-pointer"
              >
                <Eye className="w-3.5 h-3.5 text-[#187A63]" />
                <span>Preview Data</span>
              </button>
            </div>

            {/* Checkbox */}
            <label className="flex items-start gap-3 p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 hover:bg-slate-100/60 transition-colors cursor-pointer select-none">
              <input
                type="checkbox"
                checked={autoFill}
                onChange={(e) => setAutoFill(e.target.checked)}
                className="mt-0.5 w-4 h-4 text-[#187A63] border-slate-300 rounded focus:ring-[#187A63] cursor-pointer"
              />
              <div className="flex-1 text-xs">
                <span className="font-bold text-[#142B4A] block">
                  Auto-fill my resume with InternProven data (Recommended)
                </span>
                <span className="text-slate-500 block mt-0.5">
                  Pre-populates your verified skills, internships, project submissions, and certificates.
                </span>
              </div>
            </label>

            {/* Checklist items */}
            {autoFill && (
              <div className="mt-4 pt-4 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs text-slate-600">
                <div className="flex items-center gap-2">
                  <Check className="w-3.5 h-3.5 text-[#187A63] stroke-[3] flex-shrink-0" />
                  <span>Personal info &amp; contact links</span>
                </div>
                <div className="flex items-center gap-2">
                  <Check className="w-3.5 h-3.5 text-[#187A63] stroke-[3] flex-shrink-0" />
                  <span>Education background</span>
                </div>
                <div className="flex items-center gap-2">
                  <Check className="w-3.5 h-3.5 text-[#187A63] stroke-[3] flex-shrink-0" />
                  <span>Completed internships as experience</span>
                </div>
                <div className="flex items-center gap-2">
                  <Check className="w-3.5 h-3.5 text-[#187A63] stroke-[3] flex-shrink-0" />
                  <span>Verified competencies &amp; skills</span>
                </div>
                <div className="flex items-center gap-2">
                  <Check className="w-3.5 h-3.5 text-[#187A63] stroke-[3] flex-shrink-0" />
                  <span>Approved task deliverables as projects</span>
                </div>
                <div className="flex items-center gap-2">
                  <Check className="w-3.5 h-3.5 text-[#187A63] stroke-[3] flex-shrink-0" />
                  <span>Earned certificates &amp; QR verification links</span>
                </div>
              </div>
            )}
          </div>

          {/* Bottom Actions */}
          <div className="flex items-center justify-end gap-3 pt-2">
            <Link
              href="/resume"
              className="px-5 py-3 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs sm:text-sm font-semibold transition-colors cursor-pointer min-h-[44px] flex items-center"
            >
              Cancel
            </Link>

            <button
              type="submit"
              disabled={isSubmitting || !!titleError}
              className="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-[#187A63] hover:bg-[#13614F] text-white text-xs sm:text-sm font-bold shadow-sm hover:shadow-md transition-all cursor-pointer min-h-[44px] disabled:opacity-60 disabled:cursor-not-allowed"
            >
              {isSubmitting ? (
                <>
                  <Loader2 className="w-4 h-4 animate-spin" />
                  <span>Creating Resume...</span>
                </>
              ) : (
                <>
                  <Sparkles className="w-4 h-4" />
                  <span>Create Resume</span>
                </>
              )}
            </button>
          </div>
        </form>
      </div>

      {/* Auto-Fill Preview Modal */}
      {showPreviewModal && (
        <div
          className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs"
          role="dialog"
          aria-modal="true"
          aria-labelledby="preview-modal-title"
        >
          <div className="bg-white rounded-3xl border border-slate-200 shadow-2xl max-w-2xl w-full max-h-[85vh] flex flex-col overflow-hidden animate-in fade-in zoom-in-95 duration-150">
            {/* Modal Header */}
            <div className="p-5 sm:p-6 border-b border-slate-100 flex items-center justify-between gap-3 bg-slate-50/50">
              <div className="flex items-center gap-2">
                <Sparkles className="w-5 h-5 text-[#187A63]" />
                <h3 id="preview-modal-title" className="text-lg font-bold text-[#142B4A]">
                  Auto-Fill Preview Data
                </h3>
              </div>
              <button
                type="button"
                onClick={() => setShowPreviewModal(false)}
                className="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors cursor-pointer"
                aria-label="Close preview modal"
              >
                <X className="w-5 h-5" />
              </button>
            </div>

            {/* Modal Body */}
            <div className="p-6 overflow-y-auto space-y-6 text-xs sm:text-sm">
              {/* Personal Info Preview */}
              <div>
                <span className="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-2">
                  Personal Information
                </span>
                <div className="p-3.5 rounded-xl bg-slate-50 border border-slate-200 space-y-1 text-slate-700">
                  <div className="font-semibold text-slate-900 text-sm">
                    {preview?.personal_info?.full_name || 'Your Full Name'}
                  </div>
                  <div className="text-slate-500">
                    {preview?.personal_info?.email || 'email@example.com'}
                    {preview?.personal_info?.phone ? ` · ${preview.personal_info.phone}` : ''}
                    {preview?.personal_info?.location ? ` · ${preview.personal_info.location}` : ''}
                  </div>
                  {preview?.personal_info?.summary_headline && (
                    <div className="text-xs text-[#187A63] italic pt-1">
                      {preview.personal_info.summary_headline}
                    </div>
                  )}
                </div>
              </div>

              {/* Summary Preview */}
              {preview?.summary && (
                <div>
                  <span className="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-2">
                    Professional Summary
                  </span>
                  <div className="p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-600 leading-relaxed italic">
                    &ldquo;{preview.summary}&rdquo;
                  </div>
                </div>
              )}

              {/* Education */}
              <div>
                <span className="text-xs font-bold uppercase tracking-wider text-slate-400 flex items-center gap-1.5 mb-2">
                  <BookOpen className="w-3.5 h-3.5 text-[#142B4A]" />
                  <span>Education ({preview?.education?.length || 0})</span>
                </span>
                {preview?.education && preview.education.length > 0 ? (
                  <div className="space-y-2">
                    {preview.education.map((edu, idx) => (
                      <div key={idx} className="p-3 rounded-lg border border-slate-200 bg-white">
                        <div className="font-bold text-slate-800">{edu.degree}</div>
                        <div className="text-xs text-slate-500">{edu.institution}</div>
                      </div>
                    ))}
                  </div>
                ) : (
                  <p className="text-xs text-slate-400 italic">No education records found in profile.</p>
                )}
              </div>

              {/* Experience */}
              <div>
                <span className="text-xs font-bold uppercase tracking-wider text-slate-400 flex items-center gap-1.5 mb-2">
                  <Briefcase className="w-3.5 h-3.5 text-[#142B4A]" />
                  <span>Experience ({preview?.experience?.length || 0})</span>
                </span>
                {preview?.experience && preview.experience.length > 0 ? (
                  <div className="space-y-2">
                    {preview.experience.map((exp, idx) => (
                      <div key={idx} className="p-3 rounded-lg border border-slate-200 bg-white">
                        <div className="font-bold text-slate-800">{exp.position} &mdash; {exp.company}</div>
                        {exp.description && (
                          <div className="text-xs text-slate-500 mt-1 whitespace-pre-line">{exp.description}</div>
                        )}
                      </div>
                    ))}
                  </div>
                ) : (
                  <p className="text-xs text-slate-400 italic">Complete internships to automatically generate work experience.</p>
                )}
              </div>

              {/* Skills */}
              <div>
                <span className="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-2">
                  Verified Skills ({preview?.skills?.length || 0})
                </span>
                {preview?.skills && preview.skills.length > 0 ? (
                  <div className="flex flex-wrap gap-1.5">
                    {preview.skills.map((skill, idx) => (
                      <span
                        key={idx}
                        className="px-2.5 py-1 rounded-full bg-slate-100 border border-slate-200 text-xs font-medium text-slate-700"
                      >
                        {skill.name} <span className="text-[10px] text-slate-400">({skill.category})</span>
                      </span>
                    ))}
                  </div>
                ) : (
                  <p className="text-xs text-slate-400 italic">No skills verified yet.</p>
                )}
              </div>

              {/* Projects */}
              <div>
                <span className="text-xs font-bold uppercase tracking-wider text-slate-400 flex items-center gap-1.5 mb-2">
                  <FolderGit2 className="w-3.5 h-3.5 text-[#142B4A]" />
                  <span>Projects ({preview?.projects?.length || 0})</span>
                </span>
                {preview?.projects && preview.projects.length > 0 ? (
                  <div className="space-y-2">
                    {preview.projects.map((proj, idx) => (
                      <div key={idx} className="p-3 rounded-lg border border-slate-200 bg-white">
                        <div className="font-bold text-slate-800">{proj.title}</div>
                        {proj.description && (
                          <p className="text-xs text-slate-500 mt-1">{proj.description}</p>
                        )}
                      </div>
                    ))}
                  </div>
                ) : (
                  <p className="text-xs text-slate-400 italic">Completed task deliverables will populate here.</p>
                )}
              </div>

              {/* Certifications */}
              <div>
                <span className="text-xs font-bold uppercase tracking-wider text-slate-400 flex items-center gap-1.5 mb-2">
                  <Award className="w-3.5 h-3.5 text-[#142B4A]" />
                  <span>Certifications ({preview?.certifications?.length || 0})</span>
                </span>
                {preview?.certifications && preview.certifications.length > 0 ? (
                  <div className="space-y-2">
                    {preview.certifications.map((cert, idx) => (
                      <div key={idx} className="p-3 rounded-lg border border-slate-200 bg-white flex items-center justify-between">
                        <div>
                          <div className="font-bold text-slate-800">{cert.name}</div>
                          <div className="text-xs text-slate-500">{cert.issuer} {cert.credential_id ? `· ${cert.credential_id}` : ''}</div>
                        </div>
                        {cert.url && (
                          <span className="text-[11px] text-[#187A63] font-semibold">Verified</span>
                        )}
                      </div>
                    ))}
                  </div>
                ) : (
                  <p className="text-xs text-slate-400 italic">Earned certificates will appear with verification QR codes.</p>
                )}
              </div>
            </div>

            {/* Modal Footer */}
            <div className="p-4 border-t border-slate-100 bg-slate-50 flex items-center justify-end">
              <button
                type="button"
                onClick={() => setShowPreviewModal(false)}
                className="px-5 py-2.5 rounded-xl bg-[#142B4A] hover:bg-[#0E1F36] text-white text-xs sm:text-sm font-bold transition-colors cursor-pointer"
              >
                Close Preview
              </button>
            </div>
          </div>
        </div>
      )}
    </>
  );
}
