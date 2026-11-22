import { useState } from 'react';
import { Head, Link, router, usePage } from '@inertiajs/react';
import { Plus, FileText, Lightbulb, Trash2, X, AlertTriangle, CheckCircle2 } from 'lucide-react';
import { ResumeCard } from '../../components/resume-editor/ResumeCard';
import type { ResumeListItem, ResumeTemplate } from '../../types/resume';

interface ResumeListProps {
  resumes: ResumeListItem[];
  can_create: boolean;
  available_templates: Record<ResumeTemplate, string>;
}

export default function ResumeListPage({ resumes, can_create }: ResumeListProps) {
  const page = usePage<any>();
  const flashSuccess = page.props?.flash?.success;

  const [resumeToDelete, setResumeToDelete] = useState<ResumeListItem | null>(null);
  const [isDeleting, setIsDeleting] = useState(false);

  const confirmDelete = () => {
    if (!resumeToDelete) return;
    setIsDeleting(true);
    router.delete(`/resume/${resumeToDelete.id}`, {
      preserveScroll: true,
      onSuccess: () => {
        setResumeToDelete(null);
        setIsDeleting(false);
      },
      onError: () => {
        setIsDeleting(false);
      },
      onFinish: () => {
        setIsDeleting(false);
      },
    });
  };

  return (
    <>
      <Head title="My Resumes — InternProven Student Portal" />

      <div className="flex flex-col w-full max-w-5xl mx-auto pb-16">
        {/* Flash Notification */}
        {flashSuccess && (
          <div className="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium flex items-center gap-2 shadow-xs">
            <CheckCircle2 className="w-5 h-5 text-emerald-600 flex-shrink-0" />
            <span>{flashSuccess}</span>
          </div>
        )}

        {/* Page Header */}
        <div className="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-200/80 pb-5">
          <div>
            <h1 className="text-2xl sm:text-3xl font-extrabold text-[#142B4A] tracking-tight">
              My Resumes
            </h1>
            <p className="text-xs sm:text-sm text-slate-500 mt-1 max-w-xl">
              Create professional resumes auto-filled from your InternProven experience.
            </p>
          </div>

          {can_create && (
            <Link
              href="/resume/create"
              className="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-[#187A63] hover:bg-[#13614F] text-white text-xs sm:text-sm font-bold shadow-xs hover:shadow-md transition-all min-h-[44px] cursor-pointer"
            >
              <Plus className="w-4 h-4" />
              <span>+ New Resume</span>
            </Link>
          )}
        </div>

        {/* Resumes List or Empty State */}
        {resumes.length === 0 ? (
          <div className="bg-white rounded-3xl border border-slate-200 p-8 sm:p-12 text-center shadow-xs mb-8">
            <div className="w-16 h-16 rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-center text-[#142B4A] mx-auto mb-4">
              <FileText className="w-8 h-8 text-[#142B4A]/60" />
            </div>

            <h2 className="text-xl font-bold text-[#142B4A] mb-2">
              No resumes yet
            </h2>

            <p className="text-sm text-slate-500 max-w-md mx-auto mb-6 leading-relaxed">
              Create your first resume. We&rsquo;ll auto-fill it with your InternProven experience &mdash; you can edit any field.
            </p>

            <Link
              href="/resume/create"
              className="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-[#187A63] hover:bg-[#13614F] text-white font-bold text-sm shadow-xs hover:shadow-md transition-all cursor-pointer min-h-[44px]"
            >
              <Plus className="w-4 h-4" />
              <span>+ Create Your First Resume</span>
            </Link>
          </div>
        ) : (
          <div className="grid grid-cols-1 md:grid-cols-2 gap-5 mb-8">
            {resumes.map((resume) => (
              <ResumeCard
                key={resume.id}
                resume={resume}
                onDelete={(target) => setResumeToDelete(target)}
              />
            ))}
          </div>
        )}

        {/* Tips Section */}
        <div className="bg-slate-50 rounded-2xl border border-slate-200/80 p-5 sm:p-6 text-slate-700">
          <div className="flex items-center gap-2 mb-3 text-[#142B4A]">
            <Lightbulb className="w-4 h-4 text-amber-500 flex-shrink-0" />
            <h2 className="text-xs font-bold uppercase tracking-wider text-[#142B4A]">
              Pro Tips for Career Success
            </h2>
          </div>

          <ul className="space-y-2 text-xs sm:text-sm text-slate-600 pl-1">
            <li className="flex items-start gap-2">
              <span className="text-[#187A63] font-bold">•</span>
              <span>
                <strong>Create separate resumes</strong> for different job types (e.g., one tailored for dev roles, one for business analyst roles).
              </span>
            </li>
            <li className="flex items-start gap-2">
              <span className="text-[#187A63] font-bold">•</span>
              <span>
                Use <strong>&ldquo;Re-auto-fill from InternProven&rdquo;</strong> in the editor to refresh your skills and projects after completing new internship tasks.
              </span>
            </li>
            <li className="flex items-start gap-2">
              <span className="text-[#187A63] font-bold">•</span>
              <span>
                <strong>Download as PDF</strong> when ready to apply to jobs and internships.
              </span>
            </li>
          </ul>
        </div>
      </div>

      {/* Delete Confirmation Modal */}
      {resumeToDelete && (
        <div
          className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-xs"
          role="dialog"
          aria-modal="true"
          aria-labelledby="delete-dialog-title"
        >
          <div className="bg-white rounded-2xl border border-slate-200 shadow-xl max-w-md w-full p-6 animate-in fade-in zoom-in-95 duration-150 modal-responsive-card max-h-[90vh] overflow-y-auto">
            <div className="flex items-start justify-between gap-3 mb-4">
              <div className="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center flex-shrink-0 border border-rose-100">
                <AlertTriangle className="w-5 h-5" />
              </div>
              <button
                type="button"
                onClick={() => setResumeToDelete(null)}
                className="text-slate-400 hover:text-slate-600 p-1 rounded-lg hover:bg-slate-100 transition-colors cursor-pointer"
                aria-label="Close modal"
              >
                <X className="w-5 h-5" />
              </button>
            </div>

            <h3 id="delete-dialog-title" className="text-lg font-bold text-[#142B4A] mb-2">
              Delete &lsquo;{resumeToDelete.title}&rsquo;?
            </h3>

            <p className="text-sm text-slate-600 leading-relaxed mb-6">
              This action cannot be undone. All custom revisions made to this resume will be permanently removed.
            </p>

            <div className="flex items-center justify-end gap-3">
              <button
                type="button"
                onClick={() => setResumeToDelete(null)}
                disabled={isDeleting}
                className="px-4 py-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs sm:text-sm font-semibold transition-colors cursor-pointer min-h-[44px]"
              >
                Cancel
              </button>
              <button
                type="button"
                onClick={confirmDelete}
                disabled={isDeleting}
                className="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs sm:text-sm font-bold shadow-xs transition-colors cursor-pointer min-h-[44px]"
              >
                <Trash2 className="w-4 h-4" />
                <span>{isDeleting ? 'Deleting...' : 'Delete Resume'}</span>
              </button>
            </div>
          </div>
        </div>
      )}
    </>
  );
}
