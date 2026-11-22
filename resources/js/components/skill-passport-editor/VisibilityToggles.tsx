import React from 'react';
import { Eye, Shield, Sparkles } from 'lucide-react';

export interface VisibilitySettingsState {
  show_profile_picture: boolean;
  show_full_name: boolean;
  show_education: boolean;
  show_projects: boolean;
  show_skills: boolean;
  show_certificates: boolean;
  show_contact_links: boolean;
  featured_on_homepage?: boolean;
}

interface VisibilityTogglesProps {
  settings: VisibilitySettingsState;
  isPublicProfileEnabled?: boolean;
  onToggle: (key: keyof VisibilitySettingsState, value: boolean) => void;
}

export const VisibilityToggles: React.FC<VisibilityTogglesProps> = ({
  settings,
  isPublicProfileEnabled = false,
  onToggle,
}) => {
  const toggleItems: {
    key: keyof VisibilitySettingsState;
    label: string;
    description: string;
  }[] = [
    {
      key: 'show_full_name',
      label: 'Full Legal Name',
      description: 'Show your complete name. When disabled, displays first name + last initial (e.g. Bikram S.).',
    },
    {
      key: 'show_profile_picture',
      label: 'Profile Picture',
      description: 'Display your uploaded avatar. When disabled, shows your initials monogram.',
    },
    {
      key: 'show_skills',
      label: 'Demonstrated Skills',
      description: 'Display competencies independently verified through completed curriculum tasks.',
    },
    {
      key: 'show_certificates',
      label: 'Earned Certificates',
      description: 'Display official InternProven certificates with cryptographic verification links.',
    },
    {
      key: 'show_projects',
      label: 'Portfolio Projects',
      description: 'Show approved internship submissions as portfolio deliverables with GitHub/demo links.',
    },
    {
      key: 'show_education',
      label: 'Academic Background',
      description: 'Show your university/college institution and current degree program.',
    },
    {
      key: 'show_contact_links',
      label: 'Social & Contact Links',
      description: 'Show icons for GitHub, LinkedIn, portfolio website, and professional email.',
    },
  ];

  return (
    <div className="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200/90 shadow-2xs flex flex-col gap-4">
      <div className="flex items-center justify-between border-b border-slate-100 pb-3">
        <div className="flex items-center gap-2">
          <Eye className="w-4 h-4 text-[#187A63]" />
          <h2 className="text-sm font-bold text-[#142B4A] uppercase tracking-wider">
            Privacy & Visibility Controls
          </h2>
        </div>
        <span className="text-xs text-slate-400 flex items-center gap-1 font-medium">
          <Shield className="w-3.5 h-3.5 text-[#187A63]" />
          Privacy-first defaults
        </span>
      </div>

      <div className="divide-y divide-slate-100">
        {toggleItems.map((item) => {
          const isChecked = Boolean(settings[item.key]);

          return (
            <div
              key={item.key}
              className="py-3.5 flex items-center justify-between gap-4 first:pt-1 last:pb-1"
            >
              <div className="flex-1 pr-2">
                <span className="text-sm font-bold text-slate-800 block">
                  {item.label}
                </span>
                <p className="text-xs text-slate-500 mt-0.5 leading-relaxed">
                  {item.description}
                </p>
              </div>

              <button
                type="button"
                role="switch"
                aria-checked={isChecked}
                aria-label={`Toggle ${item.label}`}
                onClick={() => onToggle(item.key, !isChecked)}
                className={`relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-hidden focus:ring-2 focus:ring-[#187A63] focus:ring-offset-2 min-h-[44px] min-w-[44px] items-center p-0.5 ${
                  isChecked ? 'bg-[#187A63]' : 'bg-slate-300'
                }`}
              >
                <span
                  aria-hidden="true"
                  className={`pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow-md ring-0 transition duration-200 ease-in-out ${
                    isChecked ? 'translate-x-5' : 'translate-x-0'
                  }`}
                />
              </button>
            </div>
          );
        })}
      </div>

      {/* Platform Level Visibility: Feature on Homepage */}
      <div className="pt-4 border-t border-slate-200/90">
        <div className="p-4 rounded-xl bg-emerald-50/60 border border-emerald-200/70 flex items-center justify-between gap-4">
          <div className="flex-1 pr-2">
            <div className="flex items-center gap-2">
              <Sparkles className="w-4 h-4 text-[#187A63]" />
              <span className="text-sm font-bold text-[#142B4A]">
                Feature my passport on InternProven's homepage
              </span>
            </div>
            <p className="text-xs text-slate-600 mt-1 leading-relaxed">
              Allow InternProven to display a preview of your passport on the homepage. Only your public information is shown. You can disable this anytime.
            </p>
            {!isPublicProfileEnabled && (
              <span className="text-[11px] font-semibold text-amber-700 block mt-1">
                * Enable your public passport above to unlock homepage featuring.
              </span>
            )}
          </div>

          <button
            type="button"
            role="switch"
            aria-checked={Boolean(settings.featured_on_homepage && isPublicProfileEnabled)}
            aria-label="Toggle Feature my passport on InternProven's homepage"
            disabled={!isPublicProfileEnabled}
            onClick={() => onToggle('featured_on_homepage', !settings.featured_on_homepage)}
            className={`relative inline-flex h-6 w-11 shrink-0 rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-hidden min-h-[44px] min-w-[44px] items-center p-0.5 ${
              !isPublicProfileEnabled
                ? 'bg-slate-200 cursor-not-allowed opacity-50'
                : settings.featured_on_homepage
                ? 'bg-[#187A63] cursor-pointer'
                : 'bg-slate-300 cursor-pointer'
            }`}
          >
            <span
              aria-hidden="true"
              className={`pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow-md ring-0 transition duration-200 ease-in-out ${
                settings.featured_on_homepage && isPublicProfileEnabled ? 'translate-x-5' : 'translate-x-0'
              }`}
            />
          </button>
        </div>
      </div>
    </div>
  );
};

