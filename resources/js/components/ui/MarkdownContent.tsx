import React, { useMemo } from 'react';
import { marked } from 'marked';
import DOMPurify from 'dompurify';

export interface MarkdownContentProps {
  content?: string | null;
  className?: string;
}

// Configure marked for clean, break-respecting GFM
marked.setOptions({
  gfm: true,
  breaks: true,
});

export const MarkdownContent: React.FC<MarkdownContentProps> = ({
  content,
  className = '',
}) => {
  const sanitizedHtml = useMemo(() => {
    if (!content) return '';
    try {
      const parsed = marked.parse(content);
      // marked can return a Promise in some configurations, ensure string
      const rawHtml = typeof parsed === 'string' ? parsed : '';
      return DOMPurify.sanitize(rawHtml, {
        ADD_ATTR: ['target', 'rel'],
      });
    } catch {
      return DOMPurify.sanitize(content);
    }
  }, [content]);

  if (!content) return null;

  return (
    <div
      className={`markdown-content leading-relaxed break-words text-on-surface-variant ${className}`}
      dangerouslySetInnerHTML={{ __html: sanitizedHtml }}
    />
  );
};
