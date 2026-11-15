import React from 'react';
import { Check, AlertCircle, Loader2, RefreshCw } from 'lucide-react';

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
        <span className="inline-flex items-center gap-1.5 text-slate-600 bg-slate-100 px-3 py-1.5 rounded-lg border border-slate-200">
          <Loader2 className="w-3.5 h-3.5 animate-spin text-[#187A63]" />
          <span>Saving...</span>
        </span>
      )}

      {status === 'saved' && (
        <span className="inline-flex items-center gap-1.5 text-emerald-700 bg-emerald-50 px-3 py-1.5 rounded-lg border border-emerald-200 animate-in fade-in duration-150">
          <Check className="w-3.5 h-3.5 text-emerald-600 stroke-[3]" />
          <span>Saved ✓</span>
        </span>
      )}

      {status === 'error' && (
        <button
          type="button"
          onClick={onRetry}
          className="inline-flex items-center gap-1.5 text-rose-700 bg-rose-50 px-3 py-1.5 rounded-lg border border-rose-200 hover:bg-rose-100 transition-colors cursor-pointer"
          title="Save failed. Click to retry."
        >
          <AlertCircle className="w-3.5 h-3.5 text-rose-600" />
          <span>{errorMessage || 'Error — Click to retry'}</span>
          <RefreshCw className="w-3 h-3 text-rose-500 ml-0.5" />
        </button>
      )}
    </div>
  );
};

