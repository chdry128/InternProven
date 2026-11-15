import React, { useState } from 'react';
import { Globe, Lock, AlertTriangle } from 'lucide-react';

interface MasterSwitchProps {
  enabled: boolean;
  slug: string;
  isProcessing: boolean;
  onToggle: (enable: boolean) => void;
}

export const MasterSwitch: React.FC<MasterSwitchProps> = ({
  enabled,
  slug,
  isProcessing,
  onToggle,
}) => {
  const [showConfirmModal, setShowConfirmModal] = useState(false);

  const handleSwitchClick = () => {
    if (isProcessing) return;
    if (enabled) {
      // Prompt confirmation before turning public profile OFF
      setShowConfirmModal(true);
    } else {
      onToggle(true);
    }
  };

  const confirmDisable = () => {
    setShowConfirmModal(false);
    onToggle(false);
  };

  return (
    <div className="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200/90 shadow-2xs flex flex-col gap-3">
      <div className="flex items-center justify-between gap-4">
        <div className="flex items-center gap-3.5">
          <div
            className={`w-11 h-11 rounded-xl flex items-center justify-center shrink-0 transition-colors ${
              enabled
                ? 'bg-emerald-50 text-emerald-700 border border-emerald-200'
                : 'bg-slate-100 text-slate-500 border border-slate-200'
            }`}
          >
            {enabled ? <Globe className="w-5 h-5" /> : <Lock className="w-5 h-5" />}
          </div>

          <div>
            <div className="flex items-center gap-2">
              <h2 className="text-base font-bold text-[#142B4A]">
                Public Skill Passport
              </h2>
              <span
                className={`text-[11px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wider ${
                  enabled
                    ? 'bg-emerald-100 text-emerald-800'
                    : 'bg-slate-100 text-slate-600'
                }`}
              >
                {enabled ? 'Published & Active' : 'Disabled (Private)'}
              </span>
            </div>
            <p className="text-xs sm:text-sm text-slate-500 mt-0.5 leading-relaxed">
              {enabled
                ? `Anyone with your public URL (/student/${slug || '...'}) can view your opted-in records.`
                : 'Your public passport is disabled. Visiting your link returns a generic 404.'}
            </p>
          </div>
        </div>

        {/* Master Toggle Button */}
        <button
          type="button"
          role="switch"
          aria-checked={enabled}
          aria-label="Toggle Public Skill Passport visibility"
          disabled={isProcessing}
          onClick={handleSwitchClick}
          className={`relative inline-flex h-7 w-12 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-hidden focus:ring-2 focus:ring-[#187A63] focus:ring-offset-2 min-h-[44px] min-w-[44px] items-center p-1 ${
            enabled ? 'bg-[#187A63]' : 'bg-slate-300'
          } ${isProcessing ? 'opacity-60 cursor-not-allowed' : ''}`}
        >
          <span
            aria-hidden="true"
            className={`pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow-md ring-0 transition duration-200 ease-in-out ${
              enabled ? 'translate-x-5' : 'translate-x-0'
            }`}
          />
        </button>
      </div>

      {/* Confirmation Dialog When Disabling */}
      {showConfirmModal && (
        <div className="mt-3 p-4 bg-amber-50 rounded-xl border border-amber-200 text-xs sm:text-sm flex flex-col gap-3 animate-in fade-in duration-150">
          <div className="flex items-start gap-2.5 text-amber-800">
            <AlertTriangle className="w-5 h-5 text-amber-600 shrink-0 mt-0.5" />
            <div>
              <span className="font-bold block">Disable public Skill Passport?</span>
              <p className="text-amber-700 mt-0.5">
                Your public URL will immediately stop working and return a 404 page. Your slug and settings will be safely saved so you can re-enable anytime.
              </p>
            </div>
          </div>

          <div className="flex items-center justify-end gap-2 pt-1">
            <button
              type="button"
              onClick={() => setShowConfirmModal(false)}
              className="px-3 py-1.5 bg-white border border-slate-200 text-slate-700 rounded-lg text-xs font-semibold hover:bg-slate-50 transition-colors cursor-pointer"
            >
              Keep Published
            </button>
            <button
              type="button"
              onClick={confirmDisable}
              className="px-3 py-1.5 bg-rose-600 hover:bg-rose-700 text-white rounded-lg text-xs font-bold transition-colors cursor-pointer"
            >
              Yes, Make Private
            </button>
          </div>
        </div>
      )}
    </div>
  );
};

