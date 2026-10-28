import React, { useState } from 'react';

export interface SubmissionFormCodeProps {
  language: string;
  onSubmit: (data: { language: string; notes: string; codeConfirmed: boolean }) => void;
  onSaveDraft: () => void;
}

export const SubmissionFormCode: React.FC<SubmissionFormCodeProps> = ({
  language,
  onSubmit,
  onSaveDraft,
}) => {
  const [selectedLanguage, setSelectedLanguage] = useState(language);
  const [notes, setNotes] = useState('Vectorized cleaning logic implemented using Pandas. Outliers treated via IQR clipping.');
  const [codeConfirmed, setCodeConfirmed] = useState(true);

  return (
    <div className="flex flex-col gap-4">
      <div className="flex flex-col gap-1.5">
        <label className="font-label-md text-label-md text-on-surface flex items-center justify-between font-medium">
          <span>Execution Runtime</span>
          <span className="text-secondary font-label-sm text-label-sm">Sandbox Environment</span>
        </label>
        <select
          value={selectedLanguage}
          onChange={(e) => setSelectedLanguage(e.target.value)}
          className="w-full h-11 px-3.5 rounded-lg bg-surface-container-low text-on-surface font-body-md focus:outline-none focus:ring-2 focus:ring-primary-container"
        >
          <option value="python">Python 3.11 (Pandas, NumPy, Scikit-Learn)</option>
          <option value="javascript">Node.js v20 (ES Modules)</option>
          <option value="sql">PostgreSQL 16 Dialect</option>
        </select>
      </div>

      <div className="flex flex-col gap-1.5">
        <label className="font-label-md text-label-md text-on-surface font-medium">
          Methodology & Approach Notes
        </label>
        <textarea
          rows={4}
          value={notes}
          onChange={(e) => setNotes(e.target.value)}
          placeholder="Summarize edge cases handled and algorithmic complexity..."
          className="w-full p-3 rounded-lg bg-surface-container-low text-on-surface font-body-md focus:outline-none focus:ring-2 focus:ring-primary-container resize-none"
        />
      </div>

      <div className="flex items-start gap-3 pt-1">
        <input
          id="testConfirmed"
          type="checkbox"
          checked={codeConfirmed}
          onChange={(e) => setCodeConfirmed(e.target.checked)}
          className="mt-1 w-4 h-4 rounded text-primary-container focus:ring-primary cursor-pointer accent-primary-container"
        />
        <label htmlFor="testConfirmed" className="font-body-sm text-body-sm text-on-surface cursor-pointer select-none">
          Code executes without unhandled exceptions and passes local assertions.
        </label>
      </div>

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
          onClick={() => onSubmit({ language: selectedLanguage, notes, codeConfirmed })}
          className="w-full sm:w-1/2 py-2.5 px-4 rounded-lg bg-primary-container hover:bg-primary text-on-primary font-label-md shadow-sm transition-all text-center flex items-center justify-center gap-1.5 font-semibold"
        >
          <span className="material-symbols-outlined text-[18px]">send</span>
          <span>Submit code</span>
        </button>
      </div>
    </div>
  );
};
