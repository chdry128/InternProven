import React, { useState } from 'react';

export interface SubmissionFormSpreadsheetProps {
  requiredSheets?: string[];
  templateDownloadUrl?: string;
  onSubmit: (data: { fileName: string; notes: string; modelBalancedChecked: boolean }) => void;
  onSaveDraft: () => void;
}

export const SubmissionFormSpreadsheet: React.FC<SubmissionFormSpreadsheetProps> = ({
  requiredSheets = ['Assumptions', 'Income Statement', 'Balance Sheet', 'Cash Flow', 'Ratios'],
  onSubmit,
  onSaveDraft,
}) => {
  const [fileName, setFileName] = useState('Kathmandu_Retailers_3Statement_Model_Bikram.xlsx');
  const [notes, setNotes] = useState('Dynamic sensitivity table linked on cell range F12:M30. Conservative revenue forecast assumed at 6.5% YoY.');
  const [modelBalancedChecked, setModelBalancedChecked] = useState(true);

  return (
    <div className="flex flex-col gap-4">
      <div className="flex flex-col gap-1.5">
        <label className="font-label-md text-label-md text-on-surface font-medium flex items-center justify-between">
          <span>Upload Completed Financial Workbook (.xlsx) <span className="text-error">*</span></span>
          <span className="text-secondary font-label-sm text-label-sm">Excel or Sheets</span>
        </label>
        <div className="rounded-lg p-4 bg-surface-container-low border border-dashed border-outline-variant/60 flex items-center justify-between">
          <div className="flex items-center gap-3">
            <span className="material-symbols-outlined text-[24px] text-primary">table_chart</span>
            <div className="flex flex-col">
              <span className="font-label-sm text-label-sm text-on-surface font-semibold">{fileName}</span>
              <span className="font-body-sm text-[11px] text-secondary">1.8 MB · 5 tabs included</span>
            </div>
          </div>
          <button
            type="button"
            onClick={() => setFileName('Kathmandu_Retailers_Updated.xlsx')}
            className="text-primary font-label-sm text-label-sm hover:underline cursor-pointer"
          >
            Replace file
          </button>
        </div>
      </div>

      <div className="flex flex-col gap-1.5">
        <label className="font-label-md text-label-md text-on-surface font-medium">
          Required Sheets Verified
        </label>
        <div className="flex flex-wrap gap-1.5">
          {requiredSheets.map((sheet, idx) => (
            <span key={idx} className="px-2.5 py-1 rounded-md bg-surface-container text-on-surface font-label-sm text-[11px] font-medium flex items-center gap-1">
              <span className="material-symbols-outlined text-primary text-[14px]">check</span>
              {sheet}
            </span>
          ))}
        </div>
      </div>

      <div className="flex flex-col gap-1.5">
        <label className="font-label-md text-label-md text-on-surface font-medium">
          Executive Assumptions & Commentary
        </label>
        <textarea
          rows={3}
          value={notes}
          onChange={(e) => setNotes(e.target.value)}
          placeholder="Summarize key working capital and margin assumptions..."
          className="w-full p-3 rounded-lg bg-surface-container-low text-on-surface font-body-md focus:outline-none focus:ring-2 focus:ring-primary-container resize-none"
        />
      </div>

      <div className="flex items-start gap-3 pt-1">
        <input
          id="balancedCheck"
          type="checkbox"
          checked={modelBalancedChecked}
          onChange={(e) => setModelBalancedChecked(e.target.checked)}
          className="mt-1 w-4 h-4 rounded text-primary-container focus:ring-primary cursor-pointer accent-primary-container"
        />
        <label htmlFor="balancedCheck" className="font-body-sm text-body-sm text-on-surface cursor-pointer select-none">
          I verify that ending cash dynamically ties across all 3 statements with zero plug error.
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
          onClick={() => onSubmit({ fileName, notes, modelBalancedChecked })}
          className="w-full sm:w-1/2 py-2.5 px-4 rounded-lg bg-primary-container hover:bg-primary text-on-primary font-label-md shadow-sm transition-all text-center flex items-center justify-center gap-1.5 font-semibold"
        >
          <span className="material-symbols-outlined text-[18px]">calculate</span>
          <span>Submit model</span>
        </button>
      </div>
    </div>
  );
};
