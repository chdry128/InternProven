import React, { useState } from 'react';

export interface SubmissionFormFileProps {
  allowedFormats?: string[];
  maxSizeMB?: number;
  onSubmit: (data: { fileName: string; fileSize: string; notes: string }) => void;
  onSaveDraft?: () => void;
}

export const SubmissionFormFile: React.FC<SubmissionFormFileProps> = ({
  allowedFormats = ['.pdf', '.docx', '.xlsx', '.zip'],
  maxSizeMB = 15,
  onSubmit,
}) => {
  const [selectedFile, setSelectedFile] = useState<{ name: string; size: string } | null>(null);
  const [notes, setNotes] = useState('');
  const [dragOver, setDragOver] = useState(false);

  const handleFileChange = (e: React.ChangeEvent<HTMLInputElement>) => {
    const file = e.target.files?.[0];
    if (file) {
      const sizeMB = (file.size / (1024 * 1024)).toFixed(1);
      setSelectedFile({
        name: file.name,
        size: `${sizeMB} MB`,
      });
    }
  };

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    if (!selectedFile) return;

    onSubmit({
      fileName: selectedFile.name,
      fileSize: selectedFile.size,
      notes: notes,
    });
  };

  return (
    <form onSubmit={handleSubmit} className="flex flex-col gap-4">
      {/* File Dropzone */}
      <div className="flex flex-col gap-1.5">
        <label className="font-label-md text-label-md text-on-surface font-semibold flex items-center justify-between">
          <span>Upload Deliverable Document <span className="text-error">*</span></span>
          <span className="text-secondary font-label-sm text-label-sm">
            Max {maxSizeMB} MB ({allowedFormats.join(', ')})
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
            const file = e.dataTransfer.files?.[0];
            if (file) {
              const sizeMB = (file.size / (1024 * 1024)).toFixed(1);
              setSelectedFile({
                name: file.name,
                size: `${sizeMB} MB`,
              });
            }
          }}
          className={`relative rounded-xl p-6 border-2 border-dashed transition-all flex flex-col items-center justify-center text-center cursor-pointer ${
            dragOver
              ? 'border-primary bg-primary-container/10'
              : selectedFile
              ? 'border-primary/50 bg-surface-container-low'
              : 'border-outline-variant/60 bg-surface-container-low hover:bg-surface-container hover:border-outline'
          }`}
        >
          <input
            type="file"
            accept={allowedFormats.join(',')}
            onChange={handleFileChange}
            className="absolute inset-0 opacity-0 cursor-pointer w-full h-full"
          />

          {selectedFile ? (
            <div className="flex items-center gap-3">
              <div className="w-10 h-10 rounded-lg bg-primary-container text-on-primary-container flex items-center justify-center">
                <span className="material-symbols-outlined text-[24px]">description</span>
              </div>
              <div className="flex flex-col text-left">
                <span className="font-semibold text-on-surface text-label-md">{selectedFile.name}</span>
                <span className="text-[11px] text-secondary">{selectedFile.size} · Click or drop to replace</span>
              </div>
            </div>
          ) : (
            <div className="flex flex-col items-center gap-2">
              <span className="material-symbols-outlined text-primary text-[32px]">cloud_upload</span>
              <div className="flex flex-col">
                <span className="font-semibold text-on-surface text-label-md">
                  Click to browse or drag and drop your deliverable
                </span>
                <span className="text-[11px] text-on-surface-variant">
                  Supports PDF, Word, Excel, or ZIP files up to {maxSizeMB}MB
                </span>
              </div>
            </div>
          )}
        </div>
      </div>

      {/* Deliverable Notes */}
      <div className="flex flex-col gap-1.5">
        <label className="font-label-md text-label-md text-on-surface font-semibold">
          Submission Notes & Context (Optional)
        </label>
        <textarea
          rows={3}
          value={notes}
          onChange={(e) => setNotes(e.target.value)}
          placeholder="Include any relevant context, assumptions, or executive comments for your reviewer..."
          className="w-full px-3 py-2 rounded-lg bg-surface-container-low border border-outline-variant/40 text-on-surface text-body-sm focus:border-primary focus:outline-none"
        />
      </div>

      {/* Submit Button */}
      <button
        type="submit"
        disabled={!selectedFile}
        className="w-full py-3 rounded-xl bg-primary text-on-primary font-label-lg text-label-lg font-bold hover:bg-primary/90 transition-all shadow-sm cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2"
      >
        <span className="material-symbols-outlined text-[20px]">send</span>
        <span>Submit Document for Review</span>
      </button>
    </form>
  );
};
