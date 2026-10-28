import React, { useState } from 'react';

export interface SubmissionFormCyberProps {
  scopeNotice: string;
  evidenceChecklist: string[];
  onSubmit: (data: { reportFileName: string; authorizedScopeAgreed: boolean; notes: string }) => void;
  onSaveDraft: () => void;
}

export const SubmissionFormCyber: React.FC<SubmissionFormCyberProps> = ({
  scopeNotice,
  evidenceChecklist,
  onSubmit,
  onSaveDraft,
}) => {
  const [authorizedScopeAgreed, setAuthorizedScopeAgreed] = useState(true);
  const [reportFileName, setReportFileName] = useState('Recon_Triage_Report_10.10.14.22.pdf');
  const [notes, setNotes] = useState('Discovered outdated OpenSSH 7.2p2 and vulnerable Apache Tomcat 8.5. Remediation advice detailed in section 4.');

  return (
    <div className="flex flex-col gap-4">
      {/* Scope compliance notice */}
      <div className="p-3.5 rounded-lg bg-tertiary-fixed/40 border border-tertiary/20 flex items-start gap-2.5">
        <span className="material-symbols-outlined text-tertiary text-[20px] shrink-0 mt-0.5">
          verified_user
        </span>
        <div className="flex flex-col">
          <span className="font-label-sm text-label-sm text-on-surface font-semibold">Rules of Engagement</span>
          <span className="font-body-sm text-body-sm text-tertiary font-medium">{scopeNotice}</span>
        </div>
      </div>

      {/* Upload Executive Vulnerability Report */}
      <div className="flex flex-col gap-1.5">
        <label className="font-label-md text-label-md text-on-surface font-medium flex items-center justify-between">
          <span>Executive Summary Report (PDF) <span className="text-error">*</span></span>
          <span className="text-secondary font-label-sm text-label-sm">PDF up to 15 MB</span>
        </label>
        <div className="rounded-lg p-4 bg-surface-container-low border border-dashed border-outline-variant/60 flex items-center justify-between">
          <div className="flex items-center gap-3">
            <span className="material-symbols-outlined text-[24px] text-primary">picture_as_pdf</span>
            <div className="flex flex-col">
              <span className="font-label-sm text-label-sm text-on-surface font-semibold">{reportFileName}</span>
              <span className="font-body-sm text-[11px] text-secondary">2.4 MB · Ready for review</span>
            </div>
          </div>
          <button
            type="button"
            onClick={() => setReportFileName('Recon_Triage_Report_Updated.pdf')}
            className="text-primary font-label-sm text-label-sm hover:underline cursor-pointer"
          >
            Replace file
          </button>
        </div>
      </div>

      {/* Evidence Checklist */}
      <div className="flex flex-col gap-1.5">
        <label className="font-label-md text-label-md text-on-surface font-medium">
          Required Evidence Checklist
        </label>
        <div className="flex flex-col gap-1.5 bg-surface-container-low p-3 rounded-lg text-body-sm text-on-surface-variant">
          {evidenceChecklist.map((item, idx) => (
            <div key={idx} className="flex items-center gap-2">
              <span className="material-symbols-outlined text-primary text-[18px]">check_box</span>
              <span>{item}</span>
            </div>
          ))}
        </div>
      </div>

      {/* Triage & Vulnerability Commentary */}
      <div className="flex flex-col gap-1.5">
        <label className="font-label-md text-label-md text-on-surface font-medium">
          Remediation & Triage Notes
        </label>
        <textarea
          rows={3}
          value={notes}
          onChange={(e) => setNotes(e.target.value)}
          placeholder="Summarize CVE findings and port recommendations..."
          className="w-full p-3 rounded-lg bg-surface-container-low text-on-surface font-body-md focus:outline-none focus:ring-2 focus:ring-primary-container resize-none"
        />
      </div>

      {/* Scope Attestation */}
      <div className="flex items-start gap-3 pt-1">
        <input
          id="scopeAttest"
          type="checkbox"
          checked={authorizedScopeAgreed}
          onChange={(e) => setAuthorizedScopeAgreed(e.target.checked)}
          className="mt-1 w-4 h-4 rounded text-primary-container focus:ring-primary cursor-pointer accent-primary-container"
        />
        <label htmlFor="scopeAttest" className="font-body-sm text-body-sm text-on-surface cursor-pointer select-none">
          I confirm that all activities were performed strictly inside the authorized sandbox environment.
        </label>
      </div>

      {/* Actions */}
      <div className="flex flex-col sm:flex-row items-center gap-3 pt-2">
        <button
          type="button"
          onClick={onSaveDraft}
          className="w-full sm:w-1/2 py-2.5 px-4 rounded-lg bg-surface-container-high hover:bg-surface-container text-on-surface font-label-md transition-colors text-center font-medium"
        >
          Save draft
        </button>
        <button
          type="button"
          onClick={() => onSubmit({ reportFileName, authorizedScopeAgreed, notes })}
          className="w-full sm:w-1/2 py-2.5 px-4 rounded-lg bg-primary-container hover:bg-primary text-on-primary font-label-md shadow-sm transition-all text-center flex items-center justify-center gap-1.5 font-semibold"
        >
          <span className="material-symbols-outlined text-[18px]">shield</span>
          <span>Submit report</span>
        </button>
      </div>
    </div>
  );
};
