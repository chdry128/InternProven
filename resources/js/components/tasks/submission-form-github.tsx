import React, { useState } from 'react';

export interface SubmissionFormGithubProps {
  initialRepoUrl?: string;
  onSubmit: (data: { repoUrl: string; explanation: string; readmeChecked: boolean }) => void;
  onSaveDraft: () => void;
}

export const SubmissionFormGithub: React.FC<SubmissionFormGithubProps> = ({
  initialRepoUrl = 'https://github.com/abhaysharma-tu/internproven-landing-page',
  onSubmit,
  onSaveDraft,
}) => {
  const [repoUrl, setRepoUrl] = useState(initialRepoUrl);
  const [explanation, setExplanation] = useState(
    'Used CSS Grid for the feature sections and Flexbox for the hero. Breakpoint set cleanly at 768px using rem units with accessible aria-labels on interactive triggers.'
  );
  const [readmeChecked, setReadmeChecked] = useState(true);
  const [copied, setCopied] = useState(false);

  const handleCopy = () => {
    navigator.clipboard.writeText(repoUrl);
    setCopied(true);
    setTimeout(() => setCopied(false), 2000);
  };

  return (
    <div className="flex flex-col gap-4">
      {/* Repository URL */}
      <div className="flex flex-col gap-1.5">
        <label
          htmlFor="repoUrl"
          className="font-label-md text-label-md text-on-surface flex items-center justify-between font-medium"
        >
          <span>
            Repository URL <span className="text-error">*</span>
          </span>
          <span className="text-secondary font-label-sm text-label-sm">Public GitHub</span>
        </label>
        <div className="relative flex items-center">
          <span className="material-symbols-outlined absolute left-3 text-secondary text-[20px] pointer-events-none">
            link
          </span>
          <input
            id="repoUrl"
            type="url"
            value={repoUrl}
            onChange={(e) => setRepoUrl(e.target.value)}
            className="w-full h-11 pl-10 pr-10 rounded-lg bg-surface-container-low text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary-container transition-all"
            placeholder="https://github.com/your-username/repo"
          />
          <button
            type="button"
            onClick={handleCopy}
            title="Copy URL"
            className="absolute right-2.5 p-1 text-secondary hover:text-on-surface transition-colors cursor-pointer"
          >
            <span className="material-symbols-outlined text-[18px]">
              {copied ? 'check' : 'content_copy'}
            </span>
          </button>
        </div>
      </div>

      {/* Project Explanation */}
      <div className="flex flex-col gap-1.5">
        <label htmlFor="explanation" className="font-label-md text-label-md text-on-surface font-medium">
          Project explanation
        </label>
        <textarea
          id="explanation"
          rows={4}
          value={explanation}
          onChange={(e) => setExplanation(e.target.value)}
          placeholder="Describe breakpoints, layout choices, and anything the reviewer should know..."
          className="w-full p-3 rounded-lg bg-surface-container-low text-on-surface font-body-md text-body-md placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary-container resize-none transition-all"
        />
      </div>

      {/* Drag & Drop Screenshots */}
      <div className="flex flex-col gap-1.5">
        <label className="font-label-md text-label-md text-on-surface font-medium">
          Visual Proof / Screenshots
        </label>
        <div className="rounded-lg p-5 bg-surface-container-low hover:bg-surface-container/60 transition-colors flex flex-col items-center justify-center text-center cursor-pointer group border border-dashed border-outline-variant/60">
          <div className="w-10 h-10 rounded-full bg-surface-container flex items-center justify-center mb-2 text-primary group-hover:scale-105 transition-transform">
            <span className="material-symbols-outlined text-[22px]">add_photo_alternate</span>
          </div>
          <p className="font-label-md text-label-md text-on-surface">
            Drop screenshots here or{' '}
            <span className="text-primary-container underline underline-offset-2">browse</span>
          </p>
          <span className="font-label-sm text-label-sm text-secondary mt-1">
            PNG, JPG up to 10 MB · Optional
          </span>
        </div>
      </div>

      {/* README Checkbox */}
      <div className="flex items-start gap-3 pt-1">
        <input
          id="readmeCheck"
          type="checkbox"
          checked={readmeChecked}
          onChange={(e) => setReadmeChecked(e.target.checked)}
          className="mt-1 w-4 h-4 rounded text-primary-container focus:ring-primary cursor-pointer accent-primary-container"
        />
        <label
          htmlFor="readmeCheck"
          className="font-body-sm text-body-sm text-on-surface cursor-pointer select-none leading-relaxed"
        >
          README includes installation steps, component inventory, and a live preview deployment URL.
        </label>
      </div>

      {/* Action Buttons */}
      <div className="flex flex-col sm:flex-row items-center gap-3 pt-2">
        <button
          type="button"
          onClick={onSaveDraft}
          className="w-full sm:w-1/2 py-2.5 px-4 rounded-lg bg-surface-container-high hover:bg-surface-container text-on-surface font-label-md text-label-md transition-colors text-center active:scale-95 cursor-pointer font-medium"
        >
          Save draft
        </button>
        <button
          type="button"
          onClick={() => onSubmit({ repoUrl, explanation, readmeChecked })}
          className="w-full sm:w-1/2 py-2.5 px-4 rounded-lg bg-primary-container hover:bg-primary text-on-primary font-label-md text-label-md shadow-sm transition-all text-center flex items-center justify-center gap-1.5 active:scale-95 cursor-pointer font-semibold"
        >
          <span className="material-symbols-outlined text-[18px]">send</span>
          <span>Submit task</span>
        </button>
      </div>
    </div>
  );
};
