import React, { useState } from 'react';

export interface SubmissionFormFileProps {
  allowedFormats?: string[];
  maxSizeMB?: number;
  onSubmit: (data: { fileName: string; fileSize: string; notes: string; file?: File }) => void;
  onSaveDraft?: () => void;
}

export const SubmissionFormFile: React.FC<SubmissionFormFileProps> = ({
  allowedFormats = ['.pdf', '.docx', '.xlsx', '.zip', '.txt', '.png', '.jpg', '.jpeg'],
  maxSizeMB = 15,
  onSubmit,
}) => {
  const [selectedFile, setSelectedFile] = useState<{ file: File; name: string; size: string } | null>(null);
  const [notes, setNotes] = useState('');
  const [dragOver, setDragOver] = useState(false);
  const [fileError, setFileError] = useState<string | null>(null);

  const handleSelectedFile = (file: File) => {
    setFileError(null);
    const ext = '.' + file.name.split('.').pop()?.toLowerCase();
    if (allowedFormats.length > 0 && !allowedFormats.some((f) => f.toLowerCase() === ext)) {
      setFileError(`Unsupported format "${ext}". Please upload: ${allowedFormats.join(', ')}`);
      return;
    }
    const sizeInMB = file.size / (1024 * 1024);
    if (sizeInMB > maxSizeMB) {
      setFileError(`File size (${sizeInMB.toFixed(1)} MB) exceeds ${maxSizeMB} MB limit.`);
      return;
    }

    const sizeStr = sizeInMB < 1 ? `${Math.round(file.size / 1024)} KB` : `${sizeInMB.toFixed(1)} MB`;
    setSelectedFile({
      file,
      name: file.name,
      size: sizeStr,
    });
  };

  const handleFileChange = (e: React.ChangeEvent<HTMLInputElement>) => {
    const file = e.target.files?.[0];
    if (file) {
      handleSelectedFile(file);
    }
  };

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    if (!selectedFile) return;

    onSubmit({
      file: selectedFile.file,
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
            Max {maxSizeMB} MB ({allowedFormats.slice(0, 4).join(', ')})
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
              handleSelectedFile(file);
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
            <div className="flex items-center justify-between w-full max-w-sm px-2">
              <div className="flex items-center gap-3">
                <div className="w-10 h-10 rounded-lg bg-primary-container text-on-primary-container flex items-center justify-center shrink-0">
                  <span className="material-symbols-outlined text-[24px]">description</span>
                </div>
                <div className="flex flex-col text-left truncate">
                  <span className="font-semibold text-on-surface text-label-md truncate">{selectedFile.name}</span>
                  <span className="text-[11px] text-secondary">{selectedFile.size} · Ready to submit</span>
                </div>
              </div>
              <button
                type="button"
                onClick={(e) => {
                  e.stopPropagation();
                  setSelectedFile(null);
                }}
                className="text-secondary hover:text-error p-1 rounded-full transition-colors cursor-pointer"
                title="Remove file"
              >
                <span className="material-symbols-outlined text-[20px]">close</span>
              </button>
            </div>
          ) : (
            <div className="flex flex-col items-center gap-2">
              <span className="material-symbols-outlined text-primary text-[32px]">cloud_upload</span>
              <div className="flex flex-col">
                <span className="font-semibold text-on-surface text-label-md">
                  Click to browse or drag and drop your deliverable
                </span>
                <span className="text-[11px] text-on-surface-variant">
                  Supports PDF, Word, Excel, ZIP, or text files up to {maxSizeMB}MB
                </span>
              </div>
            </div>
          )}
        </div>

        {fileError && (
          <p className="text-error text-xs font-medium mt-1 flex items-center gap-1">
            <span className="material-symbols-outlined text-[14px]">error</span>
            {fileError}
          </p>
        )}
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
