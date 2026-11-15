import React from 'react';
import { Check } from 'lucide-react';
import type { ResumeTemplate } from '../../types/resume';

interface TemplatePickerProps {
  value: ResumeTemplate;
  onChange: (template: ResumeTemplate) => void;
}

interface TemplateOption {
  id: ResumeTemplate;
  name: string;
  tagline: string;
  description: string;
}

const TEMPLATE_OPTIONS: TemplateOption[] = [
  {
    id: 'modern',
    name: 'Modern',
    tagline: 'Clean, sans-serif, accent color',
    description: 'Features a distinct left accent bar and crisp modern layout popular in tech and startups.',
  },
  {
    id: 'classic',
    name: 'Classic',
    tagline: 'Traditional, serif, timeless',
    description: 'Formal serif typography with centered header and structured dividers for finance and corporate roles.',
  },
  {
    id: 'minimal',
    name: 'Minimal',
    tagline: 'Lots of whitespace, single column',
    description: 'Understated elegance emphasizing breathing room and clean scannable text hierarchy.',
  },
];

export const TemplatePicker: React.FC<TemplatePickerProps> = ({ value, onChange }) => {
  return (
    <div
      role="radiogroup"
      aria-label="Resume Template Selection"
      className="grid grid-cols-1 md:grid-cols-3 gap-4"
    >
      {TEMPLATE_OPTIONS.map((tmpl) => {
        const isSelected = value === tmpl.id;

        return (
          <div
            key={tmpl.id}
            role="radio"
            aria-checked={isSelected}
            tabIndex={0}
            onClick={() => onChange(tmpl.id)}
            onKeyDown={(e) => {
              if (e.key === ' ' || e.key === 'Enter') {
                e.preventDefault();
                onChange(tmpl.id);
              }
            }}
            className={`relative rounded-2xl p-4.5 border-2 transition-all cursor-pointer flex flex-col justify-between select-none min-h-[220px] focus:outline-hidden focus:ring-2 focus:ring-[#187A63] focus:ring-offset-2 ${
              isSelected
                ? 'border-[#187A63] bg-[#187A63]/5 shadow-sm ring-1 ring-[#187A63]'
                : 'border-slate-200 bg-white hover:border-slate-300 hover:shadow-xs'
            }`}
          >
            {/* Selection Checkmark Badge */}
            <div className="flex items-center justify-between mb-3">
              <span className="font-extrabold text-sm sm:text-base text-[#142B4A] tracking-tight">
                {tmpl.name}
              </span>
              <div
                className={`w-5 h-5 rounded-full flex items-center justify-center transition-colors ${
                  isSelected
                    ? 'bg-[#187A63] text-white'
                    : 'border-2 border-slate-300 bg-white'
                }`}
              >
                {isSelected && <Check className="w-3.5 h-3.5 stroke-[3]" />}
              </div>
            </div>

            {/* CSS Mini Mockup Thumbnail */}
            <div className="w-full h-24 rounded-lg border border-slate-200 bg-white p-2.5 overflow-hidden flex flex-col justify-between mb-3 shadow-2xs">
              {tmpl.id === 'modern' && (
                <div className="flex h-full gap-2">
                  {/* Left accent column */}
                  <div className="w-1/4 bg-[#142B4A] rounded-xs flex flex-col p-1 gap-1">
                    <div className="w-4 h-4 rounded-full bg-white/30 mx-auto" />
                    <div className="w-full h-1 bg-white/40 rounded-xs" />
                    <div className="w-3/4 h-1 bg-white/30 rounded-xs" />
                  </div>
                  {/* Right main column */}
                  <div className="flex-1 flex flex-col gap-1.5 py-0.5">
                    <div className="w-1/2 h-2 bg-[#187A63] rounded-xs" />
                    <div className="w-full h-1 bg-slate-200 rounded-xs" />
                    <div className="w-5/6 h-1 bg-slate-200 rounded-xs" />
                    <div className="w-1/3 h-1.5 bg-[#142B4A] rounded-xs mt-1" />
                    <div className="w-full h-1 bg-slate-200 rounded-xs" />
                  </div>
                </div>
              )}

              {tmpl.id === 'classic' && (
                <div className="flex flex-col h-full items-center text-center py-0.5 gap-1.5">
                  <div className="w-2/5 h-2 bg-slate-800 rounded-xs" />
                  <div className="w-4/5 h-1 bg-slate-300 rounded-xs" />
                  <div className="w-full h-px bg-slate-400 my-0.5" />
                  <div className="w-full flex flex-col gap-1 text-left px-1">
                    <div className="w-1/4 h-1.5 bg-slate-700 rounded-xs" />
                    <div className="w-full h-1 bg-slate-200 rounded-xs" />
                    <div className="w-3/4 h-1 bg-slate-200 rounded-xs" />
                  </div>
                </div>
              )}

              {tmpl.id === 'minimal' && (
                <div className="flex flex-col h-full justify-between py-1 px-1">
                  <div className="flex flex-col gap-1">
                    <div className="w-1/3 h-2 bg-slate-900 rounded-xs" />
                    <div className="w-2/3 h-1 bg-slate-300 rounded-xs" />
                  </div>
                  <div className="flex flex-col gap-1">
                    <div className="w-1/4 h-1 bg-slate-400 rounded-xs" />
                    <div className="w-full h-1 bg-slate-200 rounded-xs" />
                    <div className="w-4/5 h-1 bg-slate-200 rounded-xs" />
                  </div>
                </div>
              )}
            </div>

            {/* Template Tagline & Description */}
            <div>
              <p className="text-xs font-semibold text-[#187A63] mb-1">
                {tmpl.tagline}
              </p>
              <p className="text-[11px] text-slate-500 leading-normal">
                {tmpl.description}
              </p>
            </div>
          </div>
        );
      })}
    </div>
  );
};

