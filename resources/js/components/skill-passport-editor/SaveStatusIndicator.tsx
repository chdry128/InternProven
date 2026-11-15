import React from 'react';
import { Check, AlertCircle, Loader2 } from 'lucide-react';

export type SaveStatus = 'idle' | 'saving' | 'saved' | 'error';

interface SaveStatusIndicatorProps {
  status: SaveStatus;
  errorMessage?: string;
  onRetry?: () => void;
}

export const SaveStatusIndicator: React.FC<SaveStatusIndicatorProps> = ({
  status,
  errorMessage,
  onRetry,
}) => {
  return (
    <div
      role="status"
      aria-live="polite"
      className="flex items-center gap-1.5 text-xs font-semibold"
    >
      {status === 'saving' && (
        <span className="inline-flex items-center gap-1.5 text-slate-500 bg-slate-100 px-3 py-1.5 rounded-lg border border-slate-200">
          <Loader2 className="w-3.5 h-3.5 animate-spin text-[#187A63]" />
          Saving...
        </span>
      )}

      {status === 'saved' && (
        <span className="inline-flex items-center gap-1.5 text-emerald-700 bg-emerald-50 px-3 py-1.5 rounded-lg border border-emerald-200">
          <Check className="w-3.5 h-3.5 text-emerald-600" />
          Saved ✓
        </span>
      )}

      {status === 'error' && (
        <button
          type="button"
          onClick={onRetry}
          className="inline-flex items-center gap-1.5 text-rose-700 bg-rose-50 px-3 py-1.5 rounded-lg border border-rose-200 hover:bg-rose-100 transition-colors cursor-pointer"
          title="Click to retry saving"
        >
          <AlertCircle className="w-3.5 h-3.5 text-rose-600" />
          {errorMessage || 'Save failed — Retry'}
        </button>
      )}
    </div>
  );
};

