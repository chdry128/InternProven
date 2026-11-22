import React, { useState } from 'react';
import { Sparkles, AlertTriangle, X, Loader2, Check } from 'lucide-react';
import type { AutoFillPreview, Resume } from '../../types/resume';

interface AutoFillButtonProps {
  resumeId: number;
  initialPreview?: AutoFillPreview;
  onAutoFillSuccess: (refreshedResume: Resume) => void;
}

export const AutoFillButton: React.FC<AutoFillButtonProps> = ({
  resumeId,
  initialPreview,
  onAutoFillSuccess,
}) => {
  const [showModal, setShowModal] = useState(false);
  const [previewData, setPreviewData] = useState<AutoFillPreview | null>(initialPreview || null);
  const [isLoadingPreview, setIsLoadingPreview] = useState(false);
  const [isSubmitting, setIsSubmitting] = useState(false);
  const [errorMessage, setErrorMessage] = useState('');

  const getXsrfToken = () => {
    if (typeof document === 'undefined') return '';
    const match = document.cookie.match(new RegExp('(^|;\\s*)XSRF-TOKEN=([^;]*)'));
    return match ? decodeURIComponent(match[2]) : '';
  };

  const handleOpenModal = async () => {
    setShowModal(true);
    setErrorMessage('');

    if (!previewData) {
      setIsLoadingPreview(true);
      try {
        const res = await fetch('/resume/auto-fill-preview', {
          headers: {
            Accept: 'application/json',
          },
        });
        if (res.ok) {
          const json = await res.json();
          if (json.preview) setPreviewData(json.preview);
        }
      } catch (err: any) {
        // Fallback silently if preview fetch fails; user can still proceed
      } finally {
        setIsLoadingPreview(false);
      }
    }
  };

  const handleConfirmAutoFill = async () => {
    setIsSubmitting(true);
    setErrorMessage('');

    try {
      const res = await fetch(`/resume/${resumeId}/auto-fill`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          Accept: 'application/json',
          'X-XSRF-TOKEN': getXsrfToken(),
        },
      });

      if (!res.ok) {
        const errorJson = await res.json().catch(() => ({}));
        throw new Error(errorJson.message || 'Auto-fill failed on server.');
      }

      const json = await res.json();
      if (json.resume) {
        onAutoFillSuccess(json.resume);
        setShowModal(false);
      } else {
        throw new Error('Malformed response from server.');
      }
    } catch (err: any) {
      setErrorMessage(err.message || 'Failed to auto-fill resume.');
    } finally {
      setIsSubmitting(false);
    }
  };

  return (
    <>
      <button
        type="button"
        onClick={handleOpenModal}
        className="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-emerald-300 bg-emerald-50/70 hover:bg-emerald-100/80 text-emerald-900 text-xs sm:text-sm font-bold shadow-2xs transition-colors cursor-pointer min-h-[44px]"
      >
        <Sparkles className="w-4 h-4 text-[#187A63]" />
        <span>Re-auto-fill from InternProven</span>
      </button>

      {/* Confirmation Modal */}
      {showModal && (
        <div
          className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs"
          role="dialog"
          aria-modal="true"
          aria-labelledby="autofill-modal-title"
        >
          <div className="bg-white rounded-3xl border border-slate-200 shadow-2xl max-w-lg w-full p-6 animate-in fade-in zoom-in-95 duration-150 space-y-4 modal-responsive-card max-h-[90vh] overflow-y-auto">
            {/* Header */}
            <div className="flex items-start justify-between gap-3">
              <div className="w-10 h-10 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center border border-amber-200 flex-shrink-0">
                <AlertTriangle className="w-5 h-5" />
              </div>
              <button
                type="button"
                onClick={() => setShowModal(false)}
                className="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors cursor-pointer"
              >
                <X className="w-5 h-5" />
              </button>
            </div>

            <div>
              <h3 id="autofill-modal-title" className="text-lg font-bold text-[#142B4A]">
                Overwrite and Re-fill from InternProven?
              </h3>
              <p className="text-xs sm:text-sm text-slate-600 mt-1.5 leading-relaxed">
                <strong className="text-rose-600 font-semibold">Warning:</strong> This will replace all your current custom edits in personal info, education, experience, skills, projects, and certifications with fresh, verified data from your InternProven account.
              </p>
            </div>

            {/* Error Message if any */}
            {errorMessage && (
              <div className="p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-medium">
                {errorMessage}
              </div>
            )}

            {/* Preview Box */}
            <div className="p-4 rounded-xl bg-slate-50 border border-slate-200 text-xs space-y-2">
              <span className="font-bold uppercase tracking-wider text-slate-500 block">
                Fresh InternProven Data to Sync:
              </span>

              {isLoadingPreview ? (
                <div className="flex items-center gap-2 text-slate-500 py-2">
                  <Loader2 className="w-4 h-4 animate-spin text-[#187A63]" />
                  <span>Loading account preview...</span>
                </div>
              ) : (
                <ul className="space-y-1 text-slate-700">
                  <li className="flex items-center gap-2">
                    <Check className="w-3.5 h-3.5 text-[#187A63]" />
                    <span>Personal Info ({previewData?.personal_info?.full_name || 'Profile Name'})</span>
                  </li>
                  <li className="flex items-center gap-2">
                    <Check className="w-3.5 h-3.5 text-[#187A63]" />
                    <span>Education: {previewData?.education?.length || 0} institution(s)</span>
                  </li>
                  <li className="flex items-center gap-2">
                    <Check className="w-3.5 h-3.5 text-[#187A63]" />
                    <span>Experience: {previewData?.experience?.length || 0} internship role(s)</span>
                  </li>
                  <li className="flex items-center gap-2">
                    <Check className="w-3.5 h-3.5 text-[#187A63]" />
                    <span>Skills: {previewData?.skills?.length || 0} verified competencies</span>
                  </li>
                  <li className="flex items-center gap-2">
                    <Check className="w-3.5 h-3.5 text-[#187A63]" />
                    <span>Projects: {previewData?.projects?.length || 0} approved deliverable(s)</span>
                  </li>
                  <li className="flex items-center gap-2">
                    <Check className="w-3.5 h-3.5 text-[#187A63]" />
                    <span>Certificates: {previewData?.certifications?.length || 0} earned credential(s)</span>
                  </li>
                </ul>
              )}
            </div>

            {/* Actions */}
            <div className="flex items-center justify-end gap-3 pt-2">
              <button
                type="button"
                onClick={() => setShowModal(false)}
                disabled={isSubmitting}
                className="px-4 py-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs sm:text-sm font-semibold transition-colors cursor-pointer min-h-[44px]"
              >
                Cancel
              </button>

              <button
                type="button"
                onClick={handleConfirmAutoFill}
                disabled={isSubmitting}
                className="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs sm:text-sm font-bold shadow-xs transition-colors cursor-pointer min-h-[44px] disabled:opacity-50"
              >
                {isSubmitting ? (
                  <>
                    <Loader2 className="w-4 h-4 animate-spin" />
                    <span>Re-filling...</span>
                  </>
                ) : (
                  <>
                    <Sparkles className="w-4 h-4" />
                    <span>Overwrite &amp; Re-fill</span>
                  </>
                )}
              </button>
            </div>
          </div>
        </div>
      )}
    </>
  );
};

