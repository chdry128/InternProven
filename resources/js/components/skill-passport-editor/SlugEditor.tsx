import React, { useState, useEffect, useRef } from 'react';
import { Check, X, Loader2, Sparkles, AtSign } from 'lucide-react';

interface SlugEditorProps {
  currentSlug: string;
  suggestedSlug: string;
  isPublished: boolean;
  onSlugChange: (slug: string) => void;
  onValidate: (slug: string) => Promise<{ valid: boolean; errors: string[] }>;
}

export const SlugEditor: React.FC<SlugEditorProps> = ({
  currentSlug,
  suggestedSlug,
  isPublished,
  onSlugChange,
  onValidate,
}) => {
  const [value, setValue] = useState(currentSlug);
  const [validating, setValidating] = useState(false);
  const [errors, setErrors] = useState<string[]>([]);
  const [isValid, setIsValid] = useState<boolean | null>(true);
  const timerRef = useRef<NodeJS.Timeout | null>(null);

  useEffect(() => {
    setValue(currentSlug);
  }, [currentSlug]);

  const runValidation = async (candidate: string) => {
    if (!candidate.trim()) {
      setIsValid(false);
      setErrors(['Slug is required.']);
      setValidating(false);
      return;
    }

    setValidating(true);
    try {
      const res = await onValidate(candidate.trim());
      setIsValid(res.valid);
      setErrors(res.errors || []);
      if (res.valid) {
        onSlugChange(candidate.trim());
      }
    } catch {
      setIsValid(false);
      setErrors(['Failed to validate slug.']);
    } finally {
      setValidating(false);
    }
  };

  const handleChange = (e: React.ChangeEvent<HTMLInputElement>) => {
    const raw = e.target.value.toLowerCase().replace(/[^a-z0-9-]/g, '');
    setValue(raw);

    if (timerRef.current) {
      clearTimeout(timerRef.current);
    }

    setValidating(true);
    timerRef.current = setTimeout(() => {
      runValidation(raw);
    }, 500);
  };

  const handleUseSuggested = () => {
    setValue(suggestedSlug);
    runValidation(suggestedSlug);
  };

  return (
    <div className="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200/90 shadow-2xs flex flex-col gap-3">
      <div className="flex items-center justify-between">
        <label
          htmlFor="passport-slug-input"
          className="text-xs font-bold text-[#142B4A] uppercase tracking-wider flex items-center gap-1.5"
        >
          <AtSign className="w-4 h-4 text-[#187A63]" />
          Custom URL Slug
        </label>

        {suggestedSlug && suggestedSlug !== value && (
          <button
            type="button"
            onClick={handleUseSuggested}
            className="text-xs font-semibold text-[#187A63] hover:text-[#13614F] hover:underline flex items-center gap-1 cursor-pointer"
          >
            <Sparkles className="w-3 h-3" />
            Use suggested ({suggestedSlug})
          </button>
        )}
      </div>

      <div className="flex flex-col gap-1.5">
        <div className="flex items-stretch rounded-xl border border-slate-300 overflow-hidden focus-within:ring-2 focus-within:ring-[#187A63] focus-within:border-transparent bg-slate-50 transition-all">
          <span className="inline-flex items-center px-3 text-xs sm:text-sm text-slate-500 font-mono bg-slate-100/90 border-r border-slate-300 select-none">
            internproven.in/student/
          </span>

          <input
            id="passport-slug-input"
            type="text"
            value={value}
            onChange={handleChange}
            placeholder="your-name"
            maxLength={30}
            className="flex-1 px-3 py-2.5 text-xs sm:text-sm font-mono text-[#142B4A] bg-white focus:outline-hidden min-h-[44px]"
            aria-describedby="slug-help-text"
          />

          <div className="flex items-center px-3 bg-white border-l border-slate-100">
            {validating ? (
              <Loader2 className="w-4 h-4 animate-spin text-slate-400" />
            ) : isValid ? (
              <span className="inline-flex items-center gap-1 text-xs font-bold text-emerald-600">
                <Check className="w-4 h-4" /> Available
              </span>
            ) : (
              <span className="inline-flex items-center gap-1 text-xs font-bold text-rose-600">
                <X className="w-4 h-4" /> Taken / Invalid
              </span>
            )}
          </div>
        </div>

        {/* Validation Errors */}
        {errors.length > 0 && (
          <div className="text-xs text-rose-600 space-y-0.5 mt-0.5 font-medium">
            {errors.map((err, i) => (
              <p key={i}>• {err}</p>
            ))}
          </div>
        )}

        <p id="slug-help-text" className="text-xs text-slate-500 mt-0.5">
          Lowercase letters, numbers, and hyphens only (3–30 characters).
          {isPublished && ' Updating your slug will immediately update your public URL.'}
        </p>
      </div>
    </div>
  );
};

