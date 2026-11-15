import { useRef, useState } from 'react';
import { toPng } from 'html-to-image';
import { SkillCard } from './SkillCard';
import type { PublicSkillPassport } from '../../types/skill-passport';
import { Download, Loader2, Check, AlertCircle, RefreshCw } from 'lucide-react';
import { trackEvent } from '../../lib/analytics';

export interface SkillCardGeneratorProps {
  passport: PublicSkillPassport;
  format: 'square' | 'landscape';
  disabled?: boolean;
  className?: string;
}

export function SkillCardGenerator({
  passport,
  format,
  disabled = false,
  className = '',
}: SkillCardGeneratorProps) {
  const cardRef = useRef<HTMLDivElement>(null);
  const [isGenerating, setIsGenerating] = useState(false);
  const [isSuccess, setIsSuccess] = useState(false);
  const [errorMessage, setErrorMessage] = useState<string | null>(null);

  const handleDownload = async () => {
    if (!cardRef.current || isGenerating || disabled) return;

    setIsGenerating(true);
    setErrorMessage(null);
    setIsSuccess(false);

    const isSquare = format === 'square';
    const width = isSquare ? 1080 : 1200;
    const height = isSquare ? 1080 : 630;

    try {
      // Generate crisp PNG image using html-to-image
      const dataUrl = await toPng(cardRef.current, {
        quality: 1,
        pixelRatio: 2, // 2x crisp output (2160x2160 or 2400x1260)
        cacheBust: true,
        width,
        height,
        style: {
          transform: 'scale(1)',
          transformOrigin: 'top left',
        },
      });

      // Trigger automatic browser file download
      const filename = `${passport.slug || 'student'}-skill-card-${format}.png`;
      const link = document.createElement('a');
      link.download = filename;
      link.href = dataUrl;
      document.body.appendChild(link);
      link.click();
      document.body.removeChild(link);

      trackEvent('skill_card_downloaded', { format, slug: passport.slug });

      setIsSuccess(true);
      setTimeout(() => {
        setIsSuccess(false);
      }, 4000);
    } catch (err: any) {
      console.error('Skill card generation failed:', err);
      setErrorMessage(
        err?.message || 'Could not generate PNG image on this browser. Please try again or switch to Chrome / Edge.'
      );
    } finally {
      setIsGenerating(false);
    }
  };

  const buttonLabel = isSquareFormat(format)
    ? 'Download Square Card (Instagram)'
    : 'Download Landscape Card (LinkedIn / X)';

  return (
    <div className={`flex flex-col gap-3 ${className}`}>
      {/* 
        Off-screen hidden render of the full-scale card (1080x1080 or 1200x630)
        Used specifically as the DOM source node for html-to-image capture.
      */}
      <div
        aria-hidden="true"
        style={{
          position: 'fixed',
          left: '-10000px',
          top: 0,
          width: format === 'square' ? '1080px' : '1200px',
          height: format === 'square' ? '1080px' : '630px',
          pointerEvents: 'none',
          overflow: 'hidden',
          zIndex: -9999,
        }}
      >
        <div ref={cardRef}>
          <SkillCard passport={passport} format={format} />
        </div>
      </div>

      {/* Main Download Button */}
      <div className="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
        <button
          type="button"
          onClick={handleDownload}
          disabled={disabled || isGenerating}
          className={`inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl font-bold text-sm tracking-wide transition-all shadow-sm cursor-pointer select-none ${
            isSuccess
              ? 'bg-emerald-700 text-white shadow-emerald-700/20'
              : 'bg-[#187A63] hover:bg-[#13614F] active:bg-[#0E4739] text-white shadow-[#187A63]/25 hover:shadow-md'
          } disabled:opacity-50 disabled:cursor-not-allowed`}
        >
          {isGenerating ? (
            <>
              <Loader2 className="w-4 h-4 animate-spin" />
              <span>Generating High-Res PNG...</span>
            </>
          ) : isSuccess ? (
            <>
              <Check className="w-4 h-4" />
              <span>Skill Card Downloaded!</span>
            </>
          ) : (
            <>
              <Download className="w-4 h-4" />
              <span>{buttonLabel}</span>
            </>
          )}
        </button>

        {isSuccess && (
          <span className="text-xs font-semibold text-emerald-700 flex items-center gap-1.5 animate-fade-in">
            <Check className="w-3.5 h-3.5" /> Saved to your downloads folder
          </span>
        )}
      </div>

      {/* Error state notification */}
      {errorMessage && (
        <div className="flex items-start gap-2.5 p-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs">
          <AlertCircle className="w-4 h-4 shrink-0 mt-0.5" />
          <div className="flex-1">
            <p className="font-semibold">Generation failed</p>
            <p className="mt-0.5">{errorMessage}</p>
          </div>
          <button
            type="button"
            onClick={handleDownload}
            className="inline-flex items-center gap-1 px-2.5 py-1 rounded bg-red-100 hover:bg-red-200 text-red-800 font-semibold text-xs transition-colors cursor-pointer"
          >
            <RefreshCw className="w-3 h-3" /> Retry
          </button>
        </div>
      )}
    </div>
  );
}

function isSquareFormat(format: 'square' | 'landscape'): boolean {
  return format === 'square';
}

