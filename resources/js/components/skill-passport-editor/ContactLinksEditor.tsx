import React from 'react';
import { Share2, Github, Linkedin, Globe, Mail, Info } from 'lucide-react';

export interface ContactLinksState {
  github?: string;
  linkedin?: string;
  portfolio?: string;
  email?: string;
}

interface ContactLinksEditorProps {
  visible: boolean;
  links: ContactLinksState;
  onChange: (key: keyof ContactLinksState, value: string) => void;
}

export const ContactLinksEditor: React.FC<ContactLinksEditorProps> = ({
  visible,
  links,
  onChange,
}) => {
  if (!visible) return null;

  return (
    <div className="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200/90 shadow-2xs flex flex-col gap-4 animate-in fade-in duration-200">
      <div className="border-b border-slate-100 pb-3 flex items-center justify-between">
        <div className="flex items-center gap-2">
          <Share2 className="w-4 h-4 text-[#187A63]" />
          <h2 className="text-sm font-bold text-[#142B4A] uppercase tracking-wider">
            Public Contact & Profile Links
          </h2>
        </div>
        <span className="text-[11px] font-semibold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200">
          Enabled in Passport
        </span>
      </div>

      <div className="p-3 bg-slate-50 border border-slate-200/70 rounded-xl flex items-start gap-2.5 text-xs text-slate-600">
        <Info className="w-4 h-4 text-slate-400 shrink-0 mt-0.5" />
        <span>
          Leave any field blank to omit it from your public passport. Contact links will open in a secure new tab for prospective employers.
        </span>
      </div>

      <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
        {/* GitHub */}
        <div className="flex flex-col gap-1.5">
          <label
            htmlFor="contact-github"
            className="text-xs font-bold text-slate-700 flex items-center gap-1.5"
          >
            <Github className="w-3.5 h-3.5 text-slate-500" />
            GitHub Profile URL
          </label>
          <input
            id="contact-github"
            type="url"
            value={links.github || ''}
            onChange={(e) => onChange('github', e.target.value)}
            placeholder="https://github.com/username"
            className="px-3.5 py-2.5 text-xs sm:text-sm bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:outline-hidden focus:ring-2 focus:ring-[#187A63] min-h-[44px]"
          />
        </div>

        {/* LinkedIn */}
        <div className="flex flex-col gap-1.5">
          <label
            htmlFor="contact-linkedin"
            className="text-xs font-bold text-slate-700 flex items-center gap-1.5"
          >
            <Linkedin className="w-3.5 h-3.5 text-blue-600" />
            LinkedIn Profile URL
          </label>
          <input
            id="contact-linkedin"
            type="url"
            value={links.linkedin || ''}
            onChange={(e) => onChange('linkedin', e.target.value)}
            placeholder="https://linkedin.com/in/username"
            className="px-3.5 py-2.5 text-xs sm:text-sm bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:outline-hidden focus:ring-2 focus:ring-[#187A63] min-h-[44px]"
          />
        </div>

        {/* Portfolio / Website */}
        <div className="flex flex-col gap-1.5">
          <label
            htmlFor="contact-portfolio"
            className="text-xs font-bold text-slate-700 flex items-center gap-1.5"
          >
            <Globe className="w-3.5 h-3.5 text-[#187A63]" />
            Personal Portfolio / Website
          </label>
          <input
            id="contact-portfolio"
            type="url"
            value={links.portfolio || ''}
            onChange={(e) => onChange('portfolio', e.target.value)}
            placeholder="https://yourportfolio.com"
            className="px-3.5 py-2.5 text-xs sm:text-sm bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:outline-hidden focus:ring-2 focus:ring-[#187A63] min-h-[44px]"
          />
        </div>

        {/* Public Email */}
        <div className="flex flex-col gap-1.5">
          <label
            htmlFor="contact-email"
            className="text-xs font-bold text-slate-700 flex items-center gap-1.5"
          >
            <Mail className="w-3.5 h-3.5 text-slate-500" />
            Public Work Email
          </label>
          <input
            id="contact-email"
            type="email"
            value={links.email || ''}
            onChange={(e) => onChange('email', e.target.value)}
            placeholder="hello@example.com"
            className="px-3.5 py-2.5 text-xs sm:text-sm bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:outline-hidden focus:ring-2 focus:ring-[#187A63] min-h-[44px]"
          />
        </div>
      </div>
    </div>
  );
};

