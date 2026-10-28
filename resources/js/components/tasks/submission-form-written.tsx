import React, { useState } from 'react';

export interface SubmissionFormWrittenProps {
  minWords?: number;
  maxWords?: number;
  guidingQuestions?: string[];
  onSubmit: (data: { writtenContent: string; notes: string }) => void;
  onSaveDraft: () => void;
}

export const SubmissionFormWritten: React.FC<SubmissionFormWrittenProps> = ({
  minWords = 500,
  maxWords = 1500,
  guidingQuestions = [
    'What are the primary technical crawl roadblocks discovered on the site?',
    'How does your chosen keyword cluster align with user search intent in Nepal?',
  ],
  onSubmit,
  onSaveDraft,
}) => {
  const [writtenContent, setWrittenContent] = useState(
    `# Technical SEO Audit & Keyword Strategy

## 1. Executive Summary & Site Architecture
The client domain (Himalayan Handicrafts) displays solid organic domain authority but suffers from three primary indexing bottlenecks:
- Duplicate canonical URLs across localized product facets
- Unoptimized 4.2 MB hero imagery on the category landing pages
- Incomplete structured schema for e-commerce Product and Breadcrumb markup

## 2. High-Intent Keyword Mapping
We prioritized 15 transactional and commercial query variants for the Kathmandu and Pokhara metro areas with estimated monthly search volume exceeding 12,000 queries. Target terms include:
- "authentic pashmina shawls nepal" (Intent: Transactional)
- "handmade singing bowls online thamel" (Intent: Commercial)
- "best nepali handicraft souvenirs" (Intent: Informational)

## 3. Recommended Remediation Milestones
Implement WebP responsive image formats, consolidate faceted URL parameters via robots.txt disallow rules, and inject JSON-LD Product schema across all product catalog templates.`
  );

  const wordCount = writtenContent
    .trim()
    .split(/\s+/)
    .filter((w) => w.length > 0).length;

  return (
    <div className="flex flex-col gap-4">
      {guidingQuestions.length > 0 && (
        <div className="p-3 bg-surface-container-low rounded-lg flex flex-col gap-1 text-body-sm">
          <span className="font-label-sm text-secondary font-semibold uppercase tracking-wider">
            Guiding Questions
          </span>
          <ul className="list-disc pl-4 text-on-surface-variant flex flex-col gap-1 text-[13px]">
            {guidingQuestions.map((q, idx) => (
              <li key={idx}>{q}</li>
            ))}
          </ul>
        </div>
      )}

      <div className="flex flex-col gap-1.5">
        <div className="flex items-center justify-between font-label-md text-label-md text-on-surface font-medium">
          <span>Written Submission & Strategy Report <span className="text-error">*</span></span>
          <span className={`font-label-sm text-label-sm ${wordCount < minWords ? 'text-tertiary font-semibold' : 'text-primary font-semibold'}`}>
            {wordCount} words (Target: {minWords}–{maxWords})
          </span>
        </div>
        <textarea
          rows={10}
          value={writtenContent}
          onChange={(e) => setWrittenContent(e.target.value)}
          placeholder="Write your structured response here..."
          className="w-full p-3.5 rounded-lg bg-surface-container-low text-on-surface font-mono text-[13px] leading-relaxed focus:outline-none focus:ring-2 focus:ring-primary-container resize-y"
        />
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
          onClick={() => onSubmit({ writtenContent, notes: `Word count: ${wordCount}` })}
          className="w-full sm:w-1/2 py-2.5 px-4 rounded-lg bg-primary-container hover:bg-primary text-on-primary font-label-md shadow-sm transition-all text-center flex items-center justify-center gap-1.5 font-semibold"
        >
          <span className="material-symbols-outlined text-[18px]">send</span>
          <span>Submit report</span>
        </button>
      </div>
    </div>
  );
};
