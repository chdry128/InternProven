import React, { useState } from 'react';
import { Copy, Check, ExternalLink, Link2, Lock } from 'lucide-react';

interface PublicUrlCardProps {
  enabled: boolean;
  publicUrl: string | null;
  slug: string;
}

export const PublicUrlCard: React.FC<PublicUrlCardProps> = ({
  enabled,
  publicUrl,
  slug,
}) => {
  const [copied, setCopied] = useState(false);

  const fallbackUrl = typeof window !== 'undefined'
    ? `${window.location.origin}/student/${slug}`
    : `https://internproven.in/student/${slug}`;

  const effectiveUrl = publicUrl || fallbackUrl;

  const handleCopy = async () => {
    try {
      if (navigator?.clipboard?.writeText) {
        await navigator.clipboard.writeText(effectiveUrl);
      } else {
        const textarea = document.createElement('textarea');
        textarea.value = effectiveUrl;
        document.body.appendChild(textarea);
        textarea.select();
        document.execCommand('copy');
        document.body.removeChild(textarea);
      }
      setCopied(true);
      setTimeout(() => setCopied(false), 2000);
    } catch {
      // ignore
    }
  };

  return (
    <div className="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200/90 shadow-2xs flex flex-col gap-3">
      <div className="flex items-center gap-2 text-xs font-bold text-[#142B4A] uppercase tracking-wider">
        <Link2 className="w-4 h-4 text-[#187A63]" />
        Your Public Passport URL
      </div>

      {enabled ? (
        <div className="flex flex-col sm:flex-row items-center gap-2 pt-1">
          <input
            type="text"
            readOnly
            value={effectiveUrl}
            className="w-full text-xs sm:text-sm font-mono bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-slate-800 select-all focus:outline-hidden min-h-[44px]"
          />

          <div className="flex items-center gap-2 w-full sm:w-auto shrink-0">
            <button
              type="button"
              onClick={handleCopy}
              className="flex-1 sm:flex-initial inline-flex items-center justify-center gap-1.5 px-4 py-2.5 bg-[#142B4A] hover:bg-[#0F2038] text-white text-xs font-bold rounded-xl transition-colors min-h-[44px] cursor-pointer"
            >
              {copied ? (
                <>
                  <Check className="w-3.5 h-3.5 text-emerald-300" />
                  Copied!
                </>
              ) : (
                <>
                  <Copy className="w-3.5 h-3.5" />
                  Copy Link
                </>
              )}
            </button>

            <a
              href={effectiveUrl}
              target="_blank"
              rel="noopener noreferrer"
              className="flex-1 sm:flex-initial inline-flex items-center justify-center gap-1.5 px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold rounded-xl transition-colors min-h-[44px]"
            >
              <ExternalLink className="w-3.5 h-3.5" />
              Open Live
            </a>
          </div>
        </div>
      ) : (
        <div className="flex items-center gap-3 p-3.5 bg-slate-50 rounded-xl border border-slate-200/70 text-xs text-slate-500">
          <Lock className="w-4 h-4 text-slate-400 shrink-0" />
          <span>Turn on the master switch above to publish and activate your public URL.</span>
        </div>
      )}
    </div>
  );
};

