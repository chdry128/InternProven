import React, { useState } from 'react';
import type { PersonalInfo } from '../../types/resume';
import { User, Mail, Phone, MapPin, Globe, Linkedin, Github, Type } from 'lucide-react';

interface PersonalInfoEditorProps {
  personalInfo: PersonalInfo | null;
  onChange: (updated: PersonalInfo) => void;
}

export const PersonalInfoEditor: React.FC<PersonalInfoEditorProps> = ({
  personalInfo,
  onChange,
}) => {
  const current: PersonalInfo = personalInfo || {
    full_name: '',
    email: '',
    phone: '',
    location: '',
    website: '',
    linkedin: '',
    github: '',
    summary_headline: '',
  };

  const [errors, setErrors] = useState<Record<string, string>>({});

  const validateField = (field: keyof PersonalInfo, value: string): string => {
    if (field === 'full_name' && !value.trim()) {
      return 'Full name is required.';
    }
    if (field === 'email') {
      if (!value.trim()) return 'Email address is required.';
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (!emailRegex.test(value.trim())) return 'Please enter a valid email address.';
    }
    if ((field === 'website' || field === 'linkedin' || field === 'github') && value.trim()) {
      try {
        const url = new URL(value.trim());
        if (!['http:', 'https:'].includes(url.protocol)) {
          return 'URL must start with http:// or https://';
        }
      } catch {
        return 'Please enter a valid URL (e.g. https://...)';
      }
    }
    if (field === 'summary_headline' && value.length > 200) {
      return 'Headline cannot exceed 200 characters.';
    }
    return '';
  };

  const handleFieldChange = (field: keyof PersonalInfo, val: string) => {
    const next = { ...current, [field]: val };
    const err = validateField(field, val);
    setErrors((prev) => ({ ...prev, [field]: err }));
    onChange(next);
  };

  return (
    <div className="space-y-4">
      <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
        {/* Full Name */}
        <div>
          <label
            htmlFor="pi-fullname"
            className="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1 flex items-center gap-1.5"
          >
            <User className="w-3.5 h-3.5 text-slate-400" />
            <span>Full Name <span className="text-rose-500">*</span></span>
          </label>
          <input
            id="pi-fullname"
            type="text"
            value={current.full_name || ''}
            maxLength={100}
            onChange={(e) => handleFieldChange('full_name', e.target.value)}
            placeholder="e.g. Bikram Shah"
            className={`w-full px-3.5 py-2.5 rounded-xl border text-sm transition-all focus:outline-hidden focus:ring-2 focus:ring-[#187A63] ${
              errors.full_name
                ? 'border-rose-300 bg-rose-50/30 text-rose-900 focus:ring-rose-500'
                : 'border-slate-300 bg-white text-slate-900 focus:border-[#187A63]'
            }`}
          />
          {errors.full_name && (
            <p className="text-xs text-rose-600 mt-1">{errors.full_name}</p>
          )}
        </div>

        {/* Email */}
        <div>
          <label
            htmlFor="pi-email"
            className="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1 flex items-center gap-1.5"
          >
            <Mail className="w-3.5 h-3.5 text-slate-400" />
            <span>Email <span className="text-rose-500">*</span></span>
          </label>
          <input
            id="pi-email"
            type="email"
            value={current.email || ''}
            maxLength={100}
            onChange={(e) => handleFieldChange('email', e.target.value)}
            placeholder="e.g. bikram@example.com"
            className={`w-full px-3.5 py-2.5 rounded-xl border text-sm transition-all focus:outline-hidden focus:ring-2 focus:ring-[#187A63] ${
              errors.email
                ? 'border-rose-300 bg-rose-50/30 text-rose-900 focus:ring-rose-500'
                : 'border-slate-300 bg-white text-slate-900 focus:border-[#187A63]'
            }`}
          />
          {errors.email && (
            <p className="text-xs text-rose-600 mt-1">{errors.email}</p>
          )}
        </div>

        {/* Phone */}
        <div>
          <label
            htmlFor="pi-phone"
            className="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1 flex items-center gap-1.5"
          >
            <Phone className="w-3.5 h-3.5 text-slate-400" />
            <span>Phone Number</span>
          </label>
          <input
            id="pi-phone"
            type="tel"
            value={current.phone || ''}
            maxLength={30}
            onChange={(e) => handleFieldChange('phone', e.target.value)}
            placeholder="e.g. +977 9841234567"
            className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-slate-900 text-sm transition-all focus:outline-hidden focus:ring-2 focus:ring-[#187A63] focus:border-[#187A63]"
          />
        </div>

        {/* Location */}
        <div>
          <label
            htmlFor="pi-location"
            className="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1 flex items-center gap-1.5"
          >
            <MapPin className="w-3.5 h-3.5 text-slate-400" />
            <span>Location / City</span>
          </label>
          <input
            id="pi-location"
            type="text"
            value={current.location || ''}
            maxLength={100}
            onChange={(e) => handleFieldChange('location', e.target.value)}
            placeholder="e.g. Kathmandu, Nepal"
            className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-slate-900 text-sm transition-all focus:outline-hidden focus:ring-2 focus:ring-[#187A63] focus:border-[#187A63]"
          />
        </div>

        {/* Website / Portfolio */}
        <div>
          <label
            htmlFor="pi-website"
            className="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1 flex items-center gap-1.5"
          >
            <Globe className="w-3.5 h-3.5 text-slate-400" />
            <span>Personal Website</span>
          </label>
          <input
            id="pi-website"
            type="url"
            value={current.website || ''}
            maxLength={255}
            onChange={(e) => handleFieldChange('website', e.target.value)}
            placeholder="https://bikram.dev"
            className={`w-full px-3.5 py-2.5 rounded-xl border text-sm transition-all focus:outline-hidden focus:ring-2 focus:ring-[#187A63] ${
              errors.website
                ? 'border-rose-300 bg-rose-50/30 text-rose-900 focus:ring-rose-500'
                : 'border-slate-300 bg-white text-slate-900 focus:border-[#187A63]'
            }`}
          />
          {errors.website && (
            <p className="text-xs text-rose-600 mt-1">{errors.website}</p>
          )}
        </div>

        {/* LinkedIn */}
        <div>
          <label
            htmlFor="pi-linkedin"
            className="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1 flex items-center gap-1.5"
          >
            <Linkedin className="w-3.5 h-3.5 text-slate-400" />
            <span>LinkedIn URL</span>
          </label>
          <input
            id="pi-linkedin"
            type="url"
            value={current.linkedin || ''}
            maxLength={255}
            onChange={(e) => handleFieldChange('linkedin', e.target.value)}
            placeholder="https://linkedin.com/in/username"
            className={`w-full px-3.5 py-2.5 rounded-xl border text-sm transition-all focus:outline-hidden focus:ring-2 focus:ring-[#187A63] ${
              errors.linkedin
                ? 'border-rose-300 bg-rose-50/30 text-rose-900 focus:ring-rose-500'
                : 'border-slate-300 bg-white text-slate-900 focus:border-[#187A63]'
            }`}
          />
          {errors.linkedin && (
            <p className="text-xs text-rose-600 mt-1">{errors.linkedin}</p>
          )}
        </div>

        {/* GitHub */}
        <div className="md:col-span-2">
          <label
            htmlFor="pi-github"
            className="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1 flex items-center gap-1.5"
          >
            <Github className="w-3.5 h-3.5 text-slate-400" />
            <span>GitHub Profile URL</span>
          </label>
          <input
            id="pi-github"
            type="url"
            value={current.github || ''}
            maxLength={255}
            onChange={(e) => handleFieldChange('github', e.target.value)}
            placeholder="https://github.com/username"
            className={`w-full px-3.5 py-2.5 rounded-xl border text-sm transition-all focus:outline-hidden focus:ring-2 focus:ring-[#187A63] ${
              errors.github
                ? 'border-rose-300 bg-rose-50/30 text-rose-900 focus:ring-rose-500'
                : 'border-slate-300 bg-white text-slate-900 focus:border-[#187A63]'
            }`}
          />
          {errors.github && (
            <p className="text-xs text-rose-600 mt-1">{errors.github}</p>
          )}
        </div>

        {/* Summary Headline */}
        <div className="md:col-span-2">
          <label
            htmlFor="pi-headline"
            className="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1 flex items-center justify-between"
          >
            <span className="flex items-center gap-1.5">
              <Type className="w-3.5 h-3.5 text-slate-400" />
              <span>Headline / Subtitle (Optional)</span>
            </span>
            <span className="text-[11px] font-mono text-slate-400">
              {(current.summary_headline || '').length}/200
            </span>
          </label>
          <input
            id="pi-headline"
            type="text"
            value={current.summary_headline || ''}
            maxLength={200}
            onChange={(e) => handleFieldChange('summary_headline', e.target.value)}
            placeholder="e.g. Software Engineer passionate about accessible web interfaces"
            className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-slate-900 text-sm transition-all focus:outline-hidden focus:ring-2 focus:ring-[#187A63] focus:border-[#187A63]"
          />
        </div>
      </div>
    </div>
  );
};

