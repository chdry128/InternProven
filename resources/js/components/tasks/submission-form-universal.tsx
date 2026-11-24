import React, { useState } from 'react';

export interface SubmissionConfig {
  stage?: string;
  team?: string;
  requires_file?: boolean;
  requires_link?: boolean;
  optional_file?: boolean;
  optional_link?: boolean;
  accepted_file_types?: string[];
  accepted_link_types?: string[];
  passing_score?: number;
  portfolio_eligible?: boolean;
  learning_resources?: Array<{ title: string; url: string; type: string }>;
  downloadable_templates?: Array<{ filename: string; title: string; size: string }>;
}

export interface SubmissionFormUniversalProps {
  submissionType: string;
  submissionConfig?: SubmissionConfig;
  initialPayload?: any;
  isRevision?: boolean;
  revisionInstructions?: string;
  onSubmit: (data: {
    file?: File | null;
    screenshot?: File | null;
    repoUrl?: string;
    liveUrl?: string;
    notes?: string;
    originalityDeclared: boolean;
    fileName?: string;
    fileSize?: string;
  }) => void;
  onSaveDraft?: () => void;
}

export const SubmissionFormUniversal: React.FC<SubmissionFormUniversalProps> = ({
  submissionType,
  submissionConfig = {},
  initialPayload,
  isRevision = false,
  revisionInstructions,
  onSubmit,
  onSaveDraft,
}) => {
  // Config rules
  const requiresFile = submissionConfig.requires_file ?? (submissionType === 'file_upload' || submissionType === 'spreadsheet' || submissionType === 'cybersecurity_report' || submissionType === 'document');
  const requiresLink = submissionConfig.requires_link ?? (submissionType === 'github_url' || submissionType === 'code');
  const optionalFile = submissionConfig.optional_file ?? (!requiresFile && requiresLink);
  const optionalLink = submissionConfig.optional_link ?? (!requiresLink && requiresFile);

  const acceptedTypes = submissionConfig.accepted_file_types?.length
    ? submissionConfig.accepted_file_types
    : (submissionType === 'file_upload' || submissionType === 'document' || submissionType === 'spreadsheet' || submissionType === 'code')
    ? ['.pdf', '.docx', '.doc', '.xlsx', '.xls', '.csv', '.pptx', '.ppt', '.png', '.jpg', '.jpeg', '.zip', '.ino', '.c', '.cpp', '.txt']
    : ['.zip', '.png', '.jpg', '.pdf', '.ino', '.c', '.cpp', '.txt'];

  const linkTypes = submissionConfig.accepted_link_types?.length
    ? submissionConfig.accepted_link_types
    : ['github', 'figma', 'drive', 'live'];

  // State
  const [selectedFile, setSelectedFile] = useState<File | null>(null);
  const [fileDetails, setFileDetails] = useState<{ name: string; size: string } | null>(
    initialPayload?.fileName ? { name: initialPayload.fileName, size: initialPayload.fileSize || '' } : null
  );
  const [selectedScreenshot, setSelectedScreenshot] = useState<File | null>(null);
  const [screenshotDetails, setScreenshotDetails] = useState<{ name: string; size: string } | null>(
    initialPayload?.screenshotName ? { name: initialPayload.screenshotName, size: '' } : null
  );

  const [repoUrl, setRepoUrl] = useState(
    initialPayload?.repoUrl || initialPayload?.githubUrl || initialPayload?.externalUrl || ''
  );
  const [liveUrl, setLiveUrl] = useState(initialPayload?.liveUrl || initialPayload?.demoUrl || '');
  const [notes, setNotes] = useState(
    initialPayload?.notes || initialPayload?.studentNotes || initialPayload?.commitNotes || initialPayload?.explanation || ''
  );
  const [originalityDeclared, setOriginalityDeclared] = useState(false);

  // Errors & UI states
  const [fileError, setFileError] = useState<string | null>(null);
  const [urlError, setUrlError] = useState<string | null>(null);
  const [showConfirmModal, setShowConfirmModal] = useState(false);
  const [dragOver, setDragOver] = useState(false);

  // File selection handler
  const handleFileSelect = (file: File) => {
    setFileError(null);
    const ext = '.' + file.name.split('.').pop()?.toLowerCase();
    if (acceptedTypes.length > 0 && !acceptedTypes.some((f) => f.toLowerCase() === ext)) {
      setFileError(`Unsupported format "${ext}". Accepted formats: ${acceptedTypes.join(', ')}`);
      return;
    }

    if (file.size > 10 * 1024 * 1024) {
      setFileError(`File size (${(file.size / (1024 * 1024)).toFixed(1)} MB) exceeds maximum 10 MB limit.`);
      return;
    }

    const sizeStr = file.size < 1024 * 1024 ? `${Math.round(file.size / 1024)} KB` : `${(file.size / (1024 * 1024)).toFixed(1)} MB`;
    setSelectedFile(file);
    setFileDetails({ name: file.name, size: sizeStr });
  };

  const handleScreenshotSelect = (file: File) => {
    const ext = '.' + file.name.split('.').pop()?.toLowerCase();
    if (!['.png', '.jpg', '.jpeg', '.pdf'].includes(ext)) {
      alert('Screenshot must be PNG, JPG, or PDF.');
      return;
    }
    if (file.size > 10 * 1024 * 1024) {
      alert('Screenshot exceeds 10 MB limit.');
      return;
    }
    const sizeStr = file.size < 1024 * 1024 ? `${Math.round(file.size / 1024)} KB` : `${(file.size / (1024 * 1024)).toFixed(1)} MB`;
    setSelectedScreenshot(file);
    setScreenshotDetails({ name: file.name, size: sizeStr });
  };

  // Validation before opening confirmation
  const handleInitiateSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    setUrlError(null);
    setFileError(null);

    // Validate required file
    if (requiresFile && !selectedFile && !fileDetails) {
      setFileError('Please select a deliverable file to upload.');
      return;
    }

    // Validate required link
    if (requiresLink && !repoUrl.trim()) {
      setUrlError('Please provide your project repository or external link URL.');
      return;
    }

    // Validate URL syntax if provided
    if (repoUrl.trim()) {
      try {
        const parsed = new URL(repoUrl.trim());
        if (!['http:', 'https:'].includes(parsed.protocol)) {
          setUrlError('URL must begin with http:// or https://');
          return;
        }
      } catch {
        setUrlError('Please enter a valid URL (e.g. https://github.com/username/project)');
        return;
      }
    }

    if (liveUrl.trim()) {
      try {
        const parsed = new URL(liveUrl.trim());
        if (!['http:', 'https:'].includes(parsed.protocol)) {
          setUrlError('Live Website URL must begin with http:// or https://');
          return;
        }
      } catch {
        setUrlError('Please enter a valid live website URL (e.g. https://myproject.netlify.app)');
        return;
      }
    }

    // Validate declaration
    if (!originalityDeclared) {
      alert('Please certify the declaration of originality before submitting.');
      return;
    }

    // Open confirmation modal
    setShowConfirmModal(true);
  };

  const handleFinalConfirm = () => {
    setShowConfirmModal(false);
    onSubmit({
      file: selectedFile,
      screenshot: selectedScreenshot,
      repoUrl: repoUrl.trim() || undefined,
      liveUrl: liveUrl.trim() || undefined,
      notes: notes.trim(),
      originalityDeclared,
      fileName: fileDetails?.name,
      fileSize: fileDetails?.size,
    });
  };

  const getLinkPlaceholder = () => {
    if (linkTypes.includes('forms') || linkTypes.includes('survey')) {
      return 'https://docs.google.com/forms/d/... or https://forms.gle/...';
    }
    if (linkTypes.includes('looker') || linkTypes.includes('powerbi') || linkTypes.includes('dashboard')) {
      return 'https://lookerstudio.google.com/reporting/... or Power BI / Drive link';
    }
    if (linkTypes.includes('sheets')) {
      return 'https://docs.google.com/spreadsheets/d/... or Google Drive link';
    }
    if (linkTypes.includes('figma') || linkTypes.includes('canva')) {
      return 'https://www.figma.com/design/... or Canva / Drive link';
    }
    if (linkTypes.includes('slides')) {
      return 'https://docs.google.com/presentation/d/... or presentation link';
    }
    return 'https://github.com/username/project or shared link';
  };

  const getLinkHelperText = () => {
    if (linkTypes.includes('forms') || linkTypes.includes('survey')) {
      return 'Google Forms, Microsoft Forms, or Survey Link';
    }
    if (linkTypes.includes('looker') || linkTypes.includes('powerbi') || linkTypes.includes('dashboard')) {
      return 'Looker Studio, Power BI, or Dashboard Link';
    }
    if (linkTypes.includes('sheets')) {
      return 'Google Sheets or Drive Link';
    }
    if (linkTypes.includes('figma') || linkTypes.includes('canva')) {
      return 'Figma, Canva, or Design Link';
    }
    if (linkTypes.includes('slides')) {
      return 'Google Slides or Presentation Link';
    }
    return 'GitHub, Figma, or Drive';
  };

  const getLinkLabel = () => {
    if (linkTypes.includes('forms') || linkTypes.includes('survey')) {
      return requiresLink ? 'Survey Form Link' : 'Survey Form Link (Optional)';
    }
    if (linkTypes.includes('looker') || linkTypes.includes('powerbi') || linkTypes.includes('dashboard')) {
      return requiresLink ? 'Interactive Dashboard Link' : 'Interactive Dashboard Link (Optional)';
    }
    if (linkTypes.includes('sheets')) {
      return requiresLink ? 'Spreadsheet / Drive Link' : 'Spreadsheet / Drive Link (Optional)';
    }
    return requiresLink ? 'Project Repository / Shared Link' : 'External Project Link (Optional)';
  };

  return (
    <div className="flex flex-col gap-5">
      {/* Revision Requested Notice */}
      {isRevision && (
        <div className="p-4 bg-tertiary-fixed/30 border border-tertiary/50 rounded-xl flex flex-col gap-2 text-on-tertiary-fixed">
          <div className="flex items-center gap-2 font-bold text-label-md">
            <span className="material-symbols-outlined text-[20px] text-tertiary">published_with_changes</span>
            <span>Revision Requested by Supervisor</span>
          </div>
          {revisionInstructions && (
            <p className="text-body-sm text-on-surface bg-surface-container-lowest p-3 rounded-lg border border-tertiary/20 font-medium">
              {revisionInstructions}
            </p>
          )}
          <span className="text-[12px] text-on-surface-variant">
            Review the instructions above, update your deliverables or code, and resubmit for evaluation.
          </span>
        </div>
      )}

      <form onSubmit={handleInitiateSubmit} className="flex flex-col gap-4">
        {/* 1. File Upload Section (Rendered if required or optional) */}
        {(requiresFile || optionalFile) && (
          <div className="flex flex-col gap-1.5">
            <label className="font-label-md text-label-md text-on-surface flex items-center justify-between font-medium">
              <span className="flex items-center gap-1.5">
                <span>{requiresFile ? 'Deliverable Document' : 'Project Archive (Optional)'}</span>
                {requiresFile && <span className="text-error">*</span>}
              </span>
              <span className="text-secondary font-label-sm text-label-sm">
                Max 10 MB ({acceptedTypes.join(', ')})
              </span>
            </label>

            <div
              onDragOver={(e) => {
                e.preventDefault();
                setDragOver(true);
              }}
              onDragLeave={() => setDragOver(false)}
              onDrop={(e) => {
                e.preventDefault();
                setDragOver(false);
                if (e.dataTransfer.files?.[0]) {
                  handleFileSelect(e.dataTransfer.files[0]);
                }
              }}
              className={`p-6 border-2 border-dashed rounded-xl flex flex-col items-center justify-center gap-2.5 transition-colors cursor-pointer bg-surface-container-low/50 ${
                dragOver
                  ? 'border-primary bg-primary/5'
                  : fileError
                  ? 'border-error bg-error/5'
                  : fileDetails
                  ? 'border-evergreen/60 bg-evergreen/5'
                  : 'border-outline-variant/40 hover:border-outline-variant'
              }`}
              onClick={() => document.getElementById('universal-file-input')?.click()}
            >
              <input
                id="universal-file-input"
                type="file"
                className="hidden"
                accept={acceptedTypes.join(',')}
                onChange={(e) => {
                  if (e.target.files?.[0]) {
                    handleFileSelect(e.target.files[0]);
                  }
                }}
              />

              <div className="w-10 h-10 rounded-full bg-surface-container flex items-center justify-center text-primary">
                <span className="material-symbols-outlined text-[24px]">
                  {fileDetails ? 'check_circle' : 'cloud_upload'}
                </span>
              </div>

              {fileDetails ? (
                <div className="flex flex-col items-center text-center">
                  <span className="font-label-md font-bold text-on-surface break-all">{fileDetails.name}</span>
                  <span className="font-label-sm text-secondary text-xs">{fileDetails.size} • Click to replace file</span>
                </div>
              ) : (
                <div className="flex flex-col items-center text-center">
                  <span className="font-label-md font-semibold text-on-surface">
                    Drag and drop your deliverable, or <span className="text-primary underline">browse</span>
                  </span>
                  <span className="font-body-sm text-xs text-on-surface-variant mt-0.5">
                    Accepted: {acceptedTypes.join(', ')}
                  </span>
                </div>
              )}
            </div>

            {fileError && (
              <span className="text-error text-xs font-medium flex items-center gap-1 mt-0.5">
                <span className="material-symbols-outlined text-[14px]">error</span>
                <span>{fileError}</span>
              </span>
            )}
          </div>
        )}

        {/* 2. External URL Section (Rendered if required or optional) */}
        {(requiresLink || optionalLink) && (
          <div className="flex flex-col gap-1.5">
            <label htmlFor="repoUrlInput" className="font-label-md text-label-md text-on-surface flex items-center justify-between font-medium">
              <span className="flex items-center gap-1.5">
                <span>{getLinkLabel()}</span>
                {requiresLink && <span className="text-error">*</span>}
              </span>
              <span className="text-secondary font-label-sm text-label-sm">
                {getLinkHelperText()}
              </span>
            </label>

            <div className="relative flex items-center">
              <span className="material-symbols-outlined absolute left-3 text-secondary text-[20px] pointer-events-none">
                link
              </span>
              <input
                id="repoUrlInput"
                type="url"
                value={repoUrl}
                onChange={(e) => {
                  setRepoUrl(e.target.value);
                  setUrlError(null);
                }}
                placeholder={getLinkPlaceholder()}
                className={`w-full pl-10 pr-3 py-2.5 bg-surface-container-low border rounded-xl font-mono text-xs text-on-surface focus:outline-none focus:ring-1 focus:ring-primary ${
                  urlError ? 'border-error' : 'border-outline-variant/40'
                }`}
              />
            </div>
            {urlError && (
              <span className="text-error text-xs font-medium flex items-center gap-1 mt-0.5">
                <span className="material-symbols-outlined text-[14px]">error</span>
                <span>{urlError}</span>
              </span>
            )}
          </div>
        )}

        {/* 3. Optional Live Website URL (if Capstone / Assignment 10 or allowed) */}
        {(submissionConfig.stage?.includes('Week 8') || submissionType === 'github_url') && (
          <div className="flex flex-col gap-1.5">
            <label htmlFor="liveUrlInput" className="font-label-md text-label-md text-on-surface flex items-center justify-between font-medium">
              <span>Live Website Demo (Optional)</span>
              <span className="text-secondary font-label-sm text-label-sm">Netlify / Vercel / GitHub Pages</span>
            </label>
            <div className="relative flex items-center">
              <span className="material-symbols-outlined absolute left-3 text-secondary text-[20px] pointer-events-none">
                language
              </span>
              <input
                id="liveUrlInput"
                type="url"
                value={liveUrl}
                onChange={(e) => setLiveUrl(e.target.value)}
                placeholder="https://himalayan-organic-teas.netlify.app"
                className="w-full pl-10 pr-3 py-2.5 bg-surface-container-low border border-outline-variant/40 rounded-xl font-mono text-xs text-on-surface focus:outline-none focus:ring-1 focus:ring-primary"
              />
            </div>
          </div>
        )}

        {/* 4. Supporting Screenshots / Evidence File Upload (Optional) */}
        {optionalFile && !requiresFile && (
          <div className="flex flex-col gap-1.5">
            <label className="font-label-md text-label-md text-on-surface flex items-center justify-between font-medium">
              <span>Supporting Screenshots (Optional)</span>
              <span className="text-secondary font-label-sm text-label-sm">PNG, JPG, or PDF</span>
            </label>
            <div className="flex items-center gap-3">
              <button
                type="button"
                onClick={() => document.getElementById('screenshot-file-input')?.click()}
                className="px-4 py-2 bg-surface-container-low border border-outline-variant/40 hover:bg-surface-container rounded-lg text-xs font-semibold text-on-surface flex items-center gap-1.5 cursor-pointer"
              >
                <span className="material-symbols-outlined text-[18px]">add_photo_alternate</span>
                <span>{screenshotDetails ? 'Replace Screenshot' : 'Attach Screenshot'}</span>
              </button>
              <input
                id="screenshot-file-input"
                type="file"
                className="hidden"
                accept=".png,.jpg,.jpeg,.pdf"
                onChange={(e) => {
                  if (e.target.files?.[0]) {
                    handleScreenshotSelect(e.target.files[0]);
                  }
                }}
              />
              {screenshotDetails && (
                <span className="text-xs text-on-surface font-mono truncate max-w-[200px]">
                  {screenshotDetails.name}
                </span>
              )}
            </div>
          </div>
        )}

        {/* 5. Implementation Notes / Summary Explanation */}
        <div className="flex flex-col gap-1.5">
          <label htmlFor="notesInput" className="font-label-md text-label-md text-on-surface font-medium flex items-center justify-between">
            <span>Implementation Summary / Notes</span>
            <span className="text-secondary font-label-sm text-label-sm">For Evaluator</span>
          </label>
          <textarea
            id="notesInput"
            rows={3}
            value={notes}
            onChange={(e) => setNotes(e.target.value)}
            placeholder="Briefly describe what you completed, technical design choices made, or highlights for your supervisor..."
            className="w-full p-3 bg-surface-container-low border border-outline-variant/40 rounded-xl text-body-sm text-on-surface focus:outline-none focus:ring-1 focus:ring-primary"
          />
        </div>

        {/* 6. Declaration of Originality and Academic Integrity Checkbox */}
        <div className="p-3.5 bg-surface-container-low/70 rounded-xl border border-outline-variant/30 flex items-start gap-3 mt-1">
          <input
            id="originalityCheckbox"
            type="checkbox"
            checked={originalityDeclared}
            onChange={(e) => setOriginalityDeclared(e.target.checked)}
            className="w-4 h-4 mt-0.5 rounded text-primary focus:ring-primary cursor-pointer shrink-0"
          />
          <label htmlFor="originalityCheckbox" className="font-body-sm text-xs text-on-surface-variant leading-relaxed cursor-pointer select-none">
            <strong className="text-on-surface font-semibold">Declaration of Originality:</strong> I certify that this submission represents my own independent work, developed in accordance with assignment guidelines. Any external libraries, templates, or AI assistance have been transparently cited in the documentation.
          </label>
        </div>

        {/* 7. Action Buttons */}
        <div className="flex items-center gap-3 pt-2">
          {onSaveDraft && (
            <button
              type="button"
              onClick={onSaveDraft}
              className="flex-1 py-3 rounded-xl border border-outline-variant/40 bg-surface-container-low hover:bg-surface-container text-on-surface font-label-md font-semibold transition-colors text-center"
            >
              Save Draft
            </button>
          )}

          <button
            type="submit"
            className="flex-1 py-3 rounded-xl bg-primary hover:opacity-95 text-on-primary font-label-md font-bold transition-all shadow-sm flex items-center justify-center gap-2 cursor-pointer"
          >
            <span className="material-symbols-outlined text-[20px]">send</span>
            <span>{isRevision ? 'Resubmit Deliverable' : 'Submit for Evaluation'}</span>
          </button>
        </div>
      </form>

      {/* Confirmation Modal */}
      {showConfirmModal && (
        <div className="fixed inset-0 z-50 bg-black/50 backdrop-blur-xs flex items-center justify-center p-4">
          <div className="bg-surface-container-lowest rounded-2xl max-w-md w-full p-6 shadow-xl border border-outline-variant/30 flex flex-col gap-4 animate-in fade-in zoom-in-95 duration-150">
            <div className="flex items-center gap-3">
              <div className="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center text-primary shrink-0">
                <span className="material-symbols-outlined text-[24px]">verified</span>
              </div>
              <div className="flex flex-col">
                <h3 className="font-headline-sm text-headline-sm font-bold text-on-surface">Confirm Submission</h3>
                <span className="text-xs text-secondary">Final Review before Mentor Evaluation</span>
              </div>
            </div>

            <div className="bg-surface-container-low p-4 rounded-xl flex flex-col gap-2 text-xs">
              {fileDetails && (
                <div className="flex justify-between items-center">
                  <span className="text-secondary font-medium">Deliverable File:</span>
                  <span className="font-semibold text-on-surface truncate max-w-[200px]">{fileDetails.name}</span>
                </div>
              )}
              {repoUrl && (
                <div className="flex justify-between items-center">
                  <span className="text-secondary font-medium">Repository URL:</span>
                  <span className="font-mono text-primary font-semibold truncate max-w-[200px]">{repoUrl}</span>
                </div>
              )}
              {liveUrl && (
                <div className="flex justify-between items-center">
                  <span className="text-secondary font-medium">Live Website:</span>
                  <span className="font-mono text-primary font-semibold truncate max-w-[200px]">{liveUrl}</span>
                </div>
              )}
              <div className="flex justify-between items-center pt-1 border-t border-outline-variant/20">
                <span className="text-secondary font-medium">Originality Declaration:</span>
                <span className="font-bold text-evergreen flex items-center gap-1">
                  <span className="material-symbols-outlined text-[14px]">check</span> Certified
                </span>
              </div>
            </div>

            <p className="text-body-sm text-on-surface-variant text-xs leading-relaxed">
              Once submitted, your deliverable will enter the evaluation queue. The submission form will be locked while your supervisor reviews your work.
            </p>

            <div className="flex items-center gap-3 pt-2">
              <button
                type="button"
                onClick={() => setShowConfirmModal(false)}
                className="flex-1 py-2.5 rounded-xl border border-outline-variant/40 hover:bg-surface-container font-label-md font-semibold text-on-surface transition-colors"
              >
                Back to Edit
              </button>
              <button
                id="confirm-submit-modal-btn"
                type="button"
                onClick={handleFinalConfirm}
                className="flex-1 py-2.5 rounded-xl bg-primary hover:opacity-95 text-on-primary font-label-md font-bold transition-all shadow-sm flex items-center justify-center gap-1.5"
              >
                <span className="material-symbols-outlined text-[18px]">check_circle</span>
                <span>Confirm & Submit</span>
              </button>
            </div>
          </div>
        </div>
      )}
    </div>
  );
};
