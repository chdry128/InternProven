import React from 'react';
import { Github, Linkedin, Globe, Mail } from 'lucide-react';

interface PassportContactLinksProps {
  links?: {
    github?: string;
    linkedin?: string;
    portfolio?: string;
    email?: string;
  };
}

export const PassportContactLinks: React.FC<PassportContactLinksProps> = ({ links }) => {
  if (!links) return null;

  const hasGithub = Boolean(links.github && links.github.trim() !== '');
  const hasLinkedin = Boolean(links.linkedin && links.linkedin.trim() !== '');
  const hasPortfolio = Boolean(links.portfolio && links.portfolio.trim() !== '');
  const hasEmail = Boolean(links.email && links.email.trim() !== '');

  if (!hasGithub && !hasLinkedin && !hasPortfolio && !hasEmail) {
    return null;
  }

  const formatUrl = (url: string) => {
    if (url.startsWith('http://') || url.startsWith('https://')) {
      return url;
    }
    return `https://${url}`;
  };

  return (
    <div className="flex flex-wrap items-center justify-center gap-2.5 mt-2 mb-4" aria-label="Social and contact links">
      {hasGithub && (
        <a
          href={formatUrl(links.github!)}
          target="_blank"
          rel="noopener noreferrer"
          aria-label="View GitHub Profile"
          className="w-11 h-11 min-w-[44px] min-h-[44px] rounded-xl bg-white border border-slate-200/90 text-slate-700 hover:text-[#142B4A] hover:border-slate-400 hover:bg-slate-50 transition-colors flex items-center justify-center shadow-2xs"
        >
          <Github className="w-5 h-5" />
        </a>
      )}

      {hasLinkedin && (
        <a
          href={formatUrl(links.linkedin!)}
          target="_blank"
          rel="noopener noreferrer"
          aria-label="View LinkedIn Profile"
          className="w-11 h-11 min-w-[44px] min-h-[44px] rounded-xl bg-white border border-slate-200/90 text-slate-700 hover:text-[#0A66C2] hover:border-[#0A66C2]/40 hover:bg-blue-50/30 transition-colors flex items-center justify-center shadow-2xs"
        >
          <Linkedin className="w-5 h-5" />
        </a>
      )}

      {hasPortfolio && (
        <a
          href={formatUrl(links.portfolio!)}
          target="_blank"
          rel="noopener noreferrer"
          aria-label="View Portfolio Website"
          className="w-11 h-11 min-w-[44px] min-h-[44px] rounded-xl bg-white border border-slate-200/90 text-slate-700 hover:text-[#187A63] hover:border-[#187A63]/40 hover:bg-emerald-50/30 transition-colors flex items-center justify-center shadow-2xs"
        >
          <Globe className="w-5 h-5" />
        </a>
      )}

      {hasEmail && (
        <a
          href={`mailto:${links.email!}`}
          aria-label="Send Email"
          className="w-11 h-11 min-w-[44px] min-h-[44px] rounded-xl bg-white border border-slate-200/90 text-slate-700 hover:text-[#142B4A] hover:border-slate-400 hover:bg-slate-50 transition-colors flex items-center justify-center shadow-2xs"
        >
          <Mail className="w-5 h-5" />
        </a>
      )}
    </div>
  );
};

