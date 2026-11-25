import React, { useRef, useState } from 'react';
import type { PersonalInfo } from '../../types/resume';
import { normalizeOptionalUrl } from '../../types/resume';
import { User, Mail, Phone, MapPin, Globe, Linkedin, Github, Type, Camera, Trash2, Upload } from 'lucide-react';

interface PersonalInfoEditorProps {
  personalInfo: PersonalInfo | null;
  onChange: (updated: PersonalInfo) => void;
  onUploadPhoto?: (file: File) => Promise<void>;
  onDeletePhoto?: () => Promise<void>;
}

export const PersonalInfoEditor: React.FC<PersonalInfoEditorProps> = ({
  personalInfo,
  onChange,
  onUploadPhoto,
  onDeletePhoto,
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
    photo_url: null,
  };

  const [errors, setErrors] = useState<Record<string, string>>({});
  const [photoUploading, setPhotoUploading] = useState(false);
  const [photoError, setPhotoError] = useState<string | null>(null);
  const photoInputRef = useRef<HTMLInputElement | null>(null);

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
      const normalized = normalizeOptionalUrl(value);
      try {
        const url = new URL(normalized);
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

  const handleUrlBlur = (field: 'website' | 'linkedin' | 'github') => {
    const raw = (current[field] || '') as string;
    const normalized = normalizeOptionalUrl(raw);
    if (normalized !== raw) {
      handleFieldChange(field, normalized);
    }
  };

  const handlePhotoSelect = async (e: React.ChangeEvent<HTMLInputElement>) => {
    const file = e.target.files?.[0];
    if (!file || !onUploadPhoto) return;

    setPhotoError(null);
    if (!['image/png', 'image/jpeg', 'image/jpg'].includes(file.type)) {
      setPhotoError('Please choose a PNG or JPG image.');
      return;
    }
    if (file.size > 3 * 1024 * 1024) {
      setPhotoError('Photo size must be under 3 MB.');
      return;
    }

    setPhotoUploading(true);
    try {
      await onUploadPhoto(file);
    } catch (err: any) {
      setPhotoError(err?.message || 'Failed to upload passport photo.');
    } finally {
      setPhotoUploading(false);
      if (photoInputRef.current) {
        photoInputRef.current.value = '';
      }
    }
  };

  const handleRemovePhoto = async () => {
    if (!onDeletePhoto) return;
    setPhotoError(null);
    setPhotoUploading(true);
    try {
      await onDeletePhoto();
    } catch (err: any) {
      setPhotoError(err?.message || 'Failed to remove passport photo.');
    } finally {
      setPhotoUploading(false);
    }
  };

  return (
    <div className="space-y-5">
      {/* Passport Size Photo Upload Card */}
      {onUploadPhoto && (
        <div className="p-4 rounded-2xl border border-slate-200 bg-slate-50/70 flex flex-col sm:flex-row items-center gap-4">
          <div className="w-[82px] h-[106px] shrink-0 rounded-xl border border-slate-300 bg-white overflow-hidden flex items-center justify-center shadow-2xs">
            {current.photo_url ? (
              <img
                src={current.photo_url}
                alt="Resume passport photo"
                className="w-full h-full object-cover"
              />
            ) : (
              <div className="text-center px-2 text-slate-400">
                <Camera className="w-6 h-6 mx-auto mb-1" />
                <span className="text-[10px] font-semibold block leading-tight">3.5 x 4.5 cm</span>
              </div>
            )}
          </div>

          <div className="flex-1 text-center sm:text-left space-y-2">
            <div>
              <h3 className="text-xs font-extrabold uppercase tracking-wider text-[#142B4A]">
                Passport-Size Photo (Optional)
              </h3>
              <p className="text-xs text-slate-500 mt-0.5">
                Add a clean portrait headshot (PNG/JPG, up to 3MB). Automatically cropped to passport proportions for PDF export.
              </p>
            </div>

            <div className="flex flex-wrap items-center justify-center sm:justify-start gap-2">
              <input
                ref={photoInputRef}
                id="pi-passport-photo"
                type="file"
                accept="image/png,image/jpeg,image/jpg"
                onChange={handlePhotoSelect}
                className="sr-only"
              />
              <button
                type="button"
                disabled={photoUploading}
                onClick={() => photoInputRef.current?.click()}
                className="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white border border-slate-300 hover:border-[#187A63] text-slate-800 text-xs font-semibold shadow-2xs transition-colors cursor-pointer disabled:opacity-50"
              >
                <Upload className="w-3.5 h-3.5 text-[#187A63]" />
                <span>{photoUploading ? 'Uploading...' : current.photo_url ? 'Change Photo' : 'Upload Photo'}</span>
              </button>

              {current.photo_url && onDeletePhoto && (
                <button
                  type="button"
                  disabled={photoUploading}
                  onClick={handleRemovePhoto}
                  className="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-rose-600 hover:bg-rose-50 border border-transparent hover:border-rose-200 text-xs font-semibold transition-colors cursor-pointer disabled:opacity-50"
                >
                  <Trash2 className="w-3.5 h-3.5" />
                  <span>Remove</span>
                </button>
              )}
            </div>

            {photoError && (
              <p className="text-xs text-rose-600 font-medium">{photoError}</p>
            )}
          </div>
        </div>
      )}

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
            type="text"
            inputMode="url"
            value={current.website || ''}
            maxLength={255}
            onChange={(e) => handleFieldChange('website', e.target.value)}
            onBlur={() => handleUrlBlur('website')}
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
            type="text"
            inputMode="url"
            value={current.linkedin || ''}
            maxLength={255}
            onChange={(e) => handleFieldChange('linkedin', e.target.value)}
            onBlur={() => handleUrlBlur('linkedin')}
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
            type="text"
            inputMode="url"
            value={current.github || ''}
            maxLength={255}
            onChange={(e) => handleFieldChange('github', e.target.value)}
            onBlur={() => handleUrlBlur('github')}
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

