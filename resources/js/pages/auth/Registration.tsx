import { navigateTo } from '../../lib/navigation';
import { trackEvent } from '../../lib/analytics';
import React, { useState } from 'react';
import { useForm, Head } from '@inertiajs/react';
import { BrandLogo } from '../../components/branding/BrandLogo';
import {
  User,
  School,
  Phone,
  MapPin,
  Bell,
  MessageSquare,
  Terminal,
  CheckCircle2,
  AlertCircle,
  Loader2,
} from 'lucide-react';

interface RegistrationProps {
  status?: string;
  onNavigate?: (path: string) => void;
}

const COUNTRIES = [
  { name: 'Nepal', code: 'NP', dial: '+977' },
  { name: 'India', code: 'IN', dial: '+91' },
  { name: 'Bangladesh', code: 'BD', dial: '+880' },
  { name: 'Bhutan', code: 'BT', dial: '+975' },
  { name: 'Pakistan', code: 'PK', dial: '+92' },
  { name: 'Sri Lanka', code: 'LK', dial: '+94' },
  { name: 'United States', code: 'US', dial: '+1' },
  { name: 'United Kingdom', code: 'GB', dial: '+44' },
  { name: 'Australia', code: 'AU', dial: '+61' },
  { name: 'Canada', code: 'CA', dial: '+1' },
  { name: 'Germany', code: 'DE', dial: '+49' },
  { name: 'United Arab Emirates', code: 'AE', dial: '+971' },
  { name: 'Other', code: 'OTHER', dial: '+' },
];

const ACADEMIC_YEARS = [
  'Grade 11',
  'Grade 12',
  'Diploma — Year 1',
  'Diploma — Year 2',
  'Diploma — Year 3',
  "Bachelor's — Year 1",
  "Bachelor's — Year 2",
  "Bachelor's — Year 3",
  "Bachelor's — Year 4",
  "Master's — Year 1",
  "Master's — Year 2",
  'Other',
];

export const RegistrationPage: React.FC<RegistrationProps> = ({ status, onNavigate }) => {
  const nav = onNavigate || navigateTo;
  const [clientError, setClientError] = useState<string | null>(null);

  const { data, setData, post, processing, errors, reset } = useForm({
    name: '',
    email: '',
    institution: '',
    degree: '',
    current_year: "Bachelor's — Year 1",
    contact_number: '',
    whatsapp_same_as_phone: true,
    whatsapp_number: '',
    country: 'Nepal',
    country_code: 'NP',
    state_province: '',
    city: '',
    github_username: '',
    linkedin_url: '',
    password: '',
    password_confirmation: '',
    whatsapp_marketing_consent: false,
  });

  const isSubmitting = processing;

  const handleCountryChange = (selectedName: string) => {
    const matched = COUNTRIES.find((c) => c.name === selectedName);
    setData((prev) => ({
      ...prev,
      country: selectedName,
      country_code: matched ? matched.code : 'OTHER',
    }));
  };

  const handlePhoneChange = (val: string) => {
    setData((prev) => ({
      ...prev,
      contact_number: val,
      ...(prev.whatsapp_same_as_phone ? { whatsapp_number: val } : {}),
    }));
  };

  const handleSameAsPhoneToggle = (checked: boolean) => {
    setData((prev) => ({
      ...prev,
      whatsapp_same_as_phone: checked,
      whatsapp_number: checked ? prev.contact_number : '',
    }));
  };

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    if (data.password && data.password_confirmation && data.password !== data.password_confirmation) {
      setClientError('Passwords do not match.');
      return;
    }
    setClientError(null);

    post('/register', {
      onSuccess: () => {
        trackEvent('signup');
      },
      onFinish: () => reset('password', 'password_confirmation'),
    });
  };

  return (
    <main className="min-h-screen w-full flex flex-col lg:flex-row bg-[#F8F9FB] text-slate-800 antialiased selection:bg-[#187A63] selection:text-white">
      <Head title="Create Account — InternProven" />

      {/* Left Hero Section */}
      <section className="relative flex-1 bg-[#142B4A] text-white flex flex-col justify-between p-6 sm:p-12 lg:p-16 py-8 sm:py-12 lg:py-16 min-h-auto lg:min-h-screen">
        {/* Top Left Branding / Logo */}
        <header className="flex items-center gap-3">
          <BrandLogo variant="white" size="lg" taglineText="Student Portal" />
        </header>

        {/* Center Hero Headline & Subtitle */}
        <div className="my-auto py-12 lg:py-0 max-w-xl">
          <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-emerald-300 text-xs font-semibold uppercase tracking-wider mb-4 border border-white/15">
            <CheckCircle2 className="w-4 h-4 text-emerald-300 shrink-0" />
            <span>Free Verified Student Registration</span>
          </div>
          <h1 className="text-3xl sm:text-4xl lg:text-[44px] font-bold tracking-tight text-white leading-tight">
            Turn your knowledge into verified experience.
          </h1>
          <p className="mt-4 text-base sm:text-lg text-slate-300 font-normal leading-relaxed">
            Free to join. Complete real-world assignments, receive mentor evaluations, and earn verifiable certificates.
          </p>

          <div className="mt-8 grid grid-cols-2 gap-4 text-xs text-slate-300">
            <div className="flex items-center gap-2">
              <CheckCircle2 className="w-4 h-4 text-emerald-400 shrink-0" />
              <span>100% Practical Curriculums</span>
            </div>
            <div className="flex items-center gap-2">
              <CheckCircle2 className="w-4 h-4 text-emerald-400 shrink-0" />
              <span>Mentor-Reviewed Portfolios</span>
            </div>
            <div className="flex items-center gap-2">
              <CheckCircle2 className="w-4 h-4 text-emerald-400 shrink-0" />
              <span>Public Verification Ledger</span>
            </div>
            <div className="flex items-center gap-2">
              <CheckCircle2 className="w-4 h-4 text-emerald-400 shrink-0" />
              <span>Verifiable Completion Letters</span>
            </div>
          </div>
        </div>

        {/* Bottom Copyright Information */}
        <footer className="text-xs text-slate-400 font-normal">
          © 2026 InternProven · Real Experience. Verified Skills.
        </footer>
      </section>

      {/* Right Form Section */}
      <section className="flex-1 bg-[#F8F9FB] flex items-center justify-center p-4 sm:p-8 lg:p-12 py-8 sm:py-12">
        {/* Registration Card */}
        <div className="w-full max-w-[560px] bg-white rounded-2xl shadow-sm border border-slate-100 p-5 sm:p-8 lg:p-10">
          {/* Header */}
          <header className="mb-6">
            <h2 className="text-2xl sm:text-[28px] font-bold text-slate-900 tracking-tight">
              Create account
            </h2>
            <p className="text-sm text-slate-500 mt-1">
              Join thousands of aspiring professionals. Start learning in under a minute.
            </p>
          </header>

          {status && (
            <div className="mb-4 p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium flex items-center gap-2">
              <CheckCircle2 className="w-4 h-4 text-emerald-600 shrink-0" />
              <span>{status}</span>
            </div>
          )}

          {clientError && (
            <div className="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-xs font-medium flex items-center gap-2">
              <AlertCircle className="w-4 h-4 text-red-600 shrink-0" />
              <span>{clientError}</span>
            </div>
          )}

          {/* Form Elements */}
          <form className="space-y-6" onSubmit={handleSubmit}>
            {/* SECTION 1: Personal & Account */}
            <div className="space-y-3.5">
              <div className="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-slate-500 pb-1 border-b border-slate-100">
                <User className="w-4 h-4 text-[#1D775B] shrink-0" />
                <span>Personal & Account Credentials</span>
              </div>

              {/* Full Name Field */}
              <div>
                <label className="block text-sm font-medium text-slate-900 mb-1.5" htmlFor="fullName">
                  Full name <span className="text-red-500">*</span>
                </label>
                <input
                  className={`w-full rounded-lg bg-[#F3F5F9] border text-slate-900 placeholder:text-slate-400 text-sm px-4 py-2.5 transition-colors outline-none ${
                    errors.name
                      ? 'border-red-400 focus:bg-white focus:ring-2 focus:ring-red-400'
                      : 'border-transparent focus:border-[#1D775B] focus:bg-white focus:ring-2 focus:ring-[#1D775B]'
                  }`}
                  id="fullName"
                  name="name"
                  placeholder="e.g. Bikram Shah"
                  required
                  type="text"
                  value={data.name}
                  onChange={(e) => setData('name', e.target.value)}
                />
                {errors.name && (
                  <p className="text-red-500 text-xs mt-1 font-medium">{errors.name}</p>
                )}
              </div>

              {/* Email Address Field */}
              <div>
                <label className="block text-sm font-medium text-slate-900 mb-1.5" htmlFor="email">
                  Email address <span className="text-red-500">*</span>
                </label>
                <input
                  className={`w-full rounded-lg bg-[#F3F5F9] border text-slate-900 placeholder:text-slate-400 text-sm px-4 py-2.5 transition-colors outline-none ${
                    errors.email
                      ? 'border-red-400 focus:bg-white focus:ring-2 focus:ring-red-400'
                      : 'border-transparent focus:border-[#1D775B] focus:bg-white focus:ring-2 focus:ring-[#1D775B]'
                  }`}
                  id="email"
                  name="email"
                  placeholder="you@example.com"
                  required
                  type="email"
                  value={data.email}
                  onChange={(e) => setData('email', e.target.value)}
                />
                {errors.email && (
                  <p className="text-red-500 text-xs mt-1 font-medium">{errors.email}</p>
                )}
              </div>

              {/* Password & Confirm Password Grid */}
              <div className="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                  <label className="block text-sm font-medium text-slate-900 mb-1.5" htmlFor="password">
                    Password <span className="text-red-500">*</span>
                  </label>
                  <input
                    className={`w-full rounded-lg bg-[#F3F5F9] border text-slate-900 placeholder:text-slate-400 text-sm px-4 py-2.5 transition-colors outline-none ${
                      errors.password
                        ? 'border-red-400 focus:bg-white focus:ring-2 focus:ring-red-400'
                        : 'border-transparent focus:border-[#1D775B] focus:bg-white focus:ring-2 focus:ring-[#1D775B]'
                    }`}
                    id="password"
                    name="password"
                    placeholder="••••••••"
                    required
                    type="password"
                    value={data.password}
                    onChange={(e) => setData('password', e.target.value)}
                  />
                  {errors.password && (
                    <p className="text-red-500 text-xs mt-1 font-medium">{errors.password}</p>
                  )}
                </div>
                <div>
                  <label
                    className="block text-sm font-medium text-slate-900 mb-1.5"
                    htmlFor="password_confirmation"
                  >
                    Confirm password <span className="text-red-500">*</span>
                  </label>
                  <input
                    className="w-full rounded-lg bg-[#F3F5F9] border border-transparent focus:border-[#1D775B] focus:bg-white focus:ring-2 focus:ring-[#1D775B] text-slate-900 placeholder:text-slate-400 text-sm px-4 py-2.5 transition-colors outline-none"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="••••••••"
                    required
                    type="password"
                    value={data.password_confirmation}
                    onChange={(e) => setData('password_confirmation', e.target.value)}
                  />
                </div>
              </div>
            </div>

            {/* SECTION 2: Academic Information */}
            <div className="space-y-3.5 pt-2">
              <div className="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-slate-500 pb-1 border-b border-slate-100">
                <School className="w-4 h-4 text-[#1D775B] shrink-0" />
                <span>Academic Information</span>
              </div>

              {/* College / University */}
              <div>
                <label className="block text-sm font-medium text-slate-900 mb-1.5" htmlFor="institution">
                  College / University <span className="text-red-500">*</span>
                </label>
                <input
                  className={`w-full rounded-lg bg-[#F3F5F9] border text-slate-900 placeholder:text-slate-400 text-sm px-4 py-2.5 transition-colors outline-none ${
                    errors.institution
                      ? 'border-red-400 focus:bg-white focus:ring-2 focus:ring-red-400'
                      : 'border-transparent focus:border-[#1D775B] focus:bg-white focus:ring-2 focus:ring-[#1D775B]'
                  }`}
                  id="institution"
                  name="institution"
                  placeholder="e.g. Tribhuvan University / Kathmandu University"
                  required
                  type="text"
                  value={data.institution}
                  onChange={(e) => setData('institution', e.target.value)}
                />
                {errors.institution && (
                  <p className="text-red-500 text-xs mt-1 font-medium">{errors.institution}</p>
                )}
              </div>

              {/* Degree / Major & Academic Year Grid */}
              <div className="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                  <label className="block text-sm font-medium text-slate-900 mb-1.5" htmlFor="degree">
                    Degree / Major <span className="text-red-500">*</span>
                  </label>
                  <input
                    className={`w-full rounded-lg bg-[#F3F5F9] border text-slate-900 placeholder:text-slate-400 text-sm px-4 py-2.5 transition-colors outline-none ${
                      errors.degree
                        ? 'border-red-400 focus:bg-white focus:ring-2 focus:ring-red-400'
                        : 'border-transparent focus:border-[#1D775B] focus:bg-white focus:ring-2 focus:ring-[#1D775B]'
                    }`}
                    id="degree"
                    name="degree"
                    placeholder="e.g. B.Sc. CSIT / BBA / BCA"
                    required
                    type="text"
                    value={data.degree}
                    onChange={(e) => setData('degree', e.target.value)}
                  />
                  {errors.degree && (
                    <p className="text-red-500 text-xs mt-1 font-medium">{errors.degree}</p>
                  )}
                </div>

                <div>
                  <label className="block text-sm font-medium text-slate-900 mb-1.5" htmlFor="current_year">
                    Current Year / Grade <span className="text-red-500">*</span>
                  </label>
                  <select
                    className={`w-full rounded-lg bg-[#F3F5F9] border text-slate-900 text-sm px-4 py-2.5 transition-colors outline-none ${
                      errors.current_year
                        ? 'border-red-400 focus:bg-white focus:ring-2 focus:ring-red-400'
                        : 'border-transparent focus:border-[#1D775B] focus:bg-white focus:ring-2 focus:ring-[#1D775B]'
                    }`}
                    id="current_year"
                    name="current_year"
                    required
                    value={data.current_year}
                    onChange={(e) => setData('current_year', e.target.value)}
                  >
                    {ACADEMIC_YEARS.map((yr) => (
                      <option key={yr} value={yr}>
                        {yr}
                      </option>
                    ))}
                  </select>
                  {errors.current_year && (
                    <p className="text-red-500 text-xs mt-1 font-medium">{errors.current_year}</p>
                  )}
                </div>
              </div>

              {/* GitHub Username (Optional) */}
              <div>
                <label className="block text-sm font-medium text-slate-900 mb-1.5" htmlFor="github_username">
                  GitHub username <span className="text-slate-400 font-normal text-xs">(optional)</span>
                </label>
                <div className="relative">
                  <Terminal className="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" />
                  <input
                    className={`w-full rounded-lg bg-[#F3F5F9] border text-slate-900 placeholder:text-slate-400 text-sm pl-10 pr-4 py-2.5 transition-colors outline-none ${
                      errors.github_username
                        ? 'border-red-400 focus:bg-white focus:ring-2 focus:ring-red-400'
                        : 'border-transparent focus:border-[#1D775B] focus:bg-white focus:ring-2 focus:ring-[#1D775B]'
                    }`}
                    id="github_username"
                    name="github_username"
                    placeholder="e.g. dev-username"
                    type="text"
                    value={data.github_username}
                    onChange={(e) => setData('github_username', e.target.value)}
                  />
                </div>
                {errors.github_username && (
                  <p className="text-red-500 text-xs mt-1 font-medium">{errors.github_username}</p>
                )}
              </div>
            </div>

            {/* SECTION 3: Contact Details */}
            <div className="space-y-3.5 pt-2">
              <div className="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-slate-500 pb-1 border-b border-slate-100">
                <Phone className="w-4 h-4 text-[#1D775B] shrink-0" />
                <span>Contact Details</span>
              </div>

              {/* Phone Number */}
              <div>
                <label className="block text-sm font-medium text-slate-900 mb-1.5" htmlFor="contact_number">
                  Phone number <span className="text-red-500">*</span>
                </label>
                <div className="relative">
                  <Phone className="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" />
                  <input
                    className={`w-full rounded-lg bg-[#F3F5F9] border text-slate-900 placeholder:text-slate-400 text-sm pl-10 pr-4 py-2.5 transition-colors outline-none ${
                      errors.contact_number
                        ? 'border-red-400 focus:bg-white focus:ring-2 focus:ring-red-400'
                        : 'border-transparent focus:border-[#1D775B] focus:bg-white focus:ring-2 focus:ring-[#1D775B]'
                    }`}
                    id="contact_number"
                    name="contact_number"
                    placeholder="+977 98XXXXXXXX or +91 98XXXXXXXX"
                    required
                    type="tel"
                    value={data.contact_number}
                    onChange={(e) => handlePhoneChange(e.target.value)}
                  />
                </div>
                {errors.contact_number && (
                  <p className="text-red-500 text-xs mt-1 font-medium">{errors.contact_number}</p>
                )}
              </div>

              {/* Same as Phone Checkbox */}
              <div className="bg-[#F8F9FB] rounded-lg p-3 border border-slate-200/60">
                <label className="flex items-center gap-2.5 cursor-pointer">
                  <input
                    type="checkbox"
                    checked={data.whatsapp_same_as_phone}
                    onChange={(e) => handleSameAsPhoneToggle(e.target.checked)}
                    className="w-4 h-4 rounded text-[#1D775B] focus:ring-[#1D775B] border-slate-300 cursor-pointer"
                  />
                  <span className="text-xs sm:text-sm font-medium text-slate-800">
                    My WhatsApp number is the same as my phone number
                  </span>
                </label>

                {/* Conditional WhatsApp input */}
                {!data.whatsapp_same_as_phone && (
                  <div className="mt-3 pt-3 border-t border-slate-200/60">
                    <label className="block text-xs font-semibold text-slate-700 mb-1.5" htmlFor="whatsapp_number">
                      Separate WhatsApp Number <span className="text-slate-400 font-normal">(with country code)</span>
                    </label>
                    <div className="relative">
                      <MessageSquare className="w-4 h-4 text-emerald-600 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" />
                      <input
                        className={`w-full rounded-lg bg-white border text-slate-900 placeholder:text-slate-400 text-sm pl-10 pr-4 py-2 transition-colors outline-none ${
                          errors.whatsapp_number
                            ? 'border-red-400 focus:ring-2 focus:ring-red-400'
                            : 'border-slate-300 focus:border-[#1D775B] focus:ring-2 focus:ring-[#1D775B]'
                        }`}
                        id="whatsapp_number"
                        name="whatsapp_number"
                        placeholder="e.g. +977 98XXXXXXXX or +91 XXXXXXXXXX"
                        type="tel"
                        value={data.whatsapp_number}
                        onChange={(e) => setData('whatsapp_number', e.target.value)}
                      />
                    </div>
                    {errors.whatsapp_number && (
                      <p className="text-red-500 text-xs mt-1 font-medium">{errors.whatsapp_number}</p>
                    )}
                  </div>
                )}
              </div>
            </div>

            {/* SECTION 4: Location */}
            <div className="space-y-3.5 pt-2">
              <div className="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-slate-500 pb-1 border-b border-slate-100">
                <MapPin className="w-4 h-4 text-[#1D775B] shrink-0" />
                <span>Location Information</span>
              </div>

              {/* Country — Only display country name */}
              <div>
                <label className="block text-sm font-medium text-slate-900 mb-1.5" htmlFor="country">
                  Country <span className="text-red-500">*</span>
                </label>
                <select
                  className={`w-full rounded-lg bg-[#F3F5F9] border text-slate-900 text-sm px-4 py-2.5 transition-colors outline-none ${
                    errors.country
                      ? 'border-red-400 focus:bg-white focus:ring-2 focus:ring-red-400'
                      : 'border-transparent focus:border-[#1D775B] focus:bg-white focus:ring-2 focus:ring-[#1D775B]'
                  }`}
                  id="country"
                  name="country"
                  required
                  value={data.country}
                  onChange={(e) => handleCountryChange(e.target.value)}
                >
                  {COUNTRIES.map((c) => (
                    <option key={c.code} value={c.name}>
                      {c.name}
                    </option>
                  ))}
                </select>
                {errors.country && (
                  <p className="text-red-500 text-xs mt-1 font-medium">{errors.country}</p>
                )}
              </div>

              {/* State & City Grid */}
              <div className="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                  <label className="block text-sm font-medium text-slate-900 mb-1.5" htmlFor="city">
                    City <span className="text-red-500">*</span>
                  </label>
                  <input
                    className={`w-full rounded-lg bg-[#F3F5F9] border text-slate-900 placeholder:text-slate-400 text-sm px-4 py-2.5 transition-colors outline-none ${
                      errors.city
                        ? 'border-red-400 focus:bg-white focus:ring-2 focus:ring-red-400'
                        : 'border-transparent focus:border-[#1D775B] focus:bg-white focus:ring-2 focus:ring-[#1D775B]'
                    }`}
                    id="city"
                    name="city"
                    placeholder="e.g. Kathmandu, Pokhara, Delhi"
                    required
                    type="text"
                    value={data.city}
                    onChange={(e) => setData('city', e.target.value)}
                  />
                  {errors.city && (
                    <p className="text-red-500 text-xs mt-1 font-medium">{errors.city}</p>
                  )}
                </div>

                <div>
                  <label className="block text-sm font-medium text-slate-900 mb-1.5" htmlFor="state_province">
                    State / Province <span className="text-slate-400 font-normal text-xs">(optional)</span>
                  </label>
                  <input
                    className={`w-full rounded-lg bg-[#F3F5F9] border text-slate-900 placeholder:text-slate-400 text-sm px-4 py-2.5 transition-colors outline-none ${
                      errors.state_province
                        ? 'border-red-400 focus:bg-white focus:ring-2 focus:ring-red-400'
                        : 'border-transparent focus:border-[#1D775B] focus:bg-white focus:ring-2 focus:ring-[#1D775B]'
                    }`}
                    id="state_province"
                    name="state_province"
                    placeholder="e.g. Bagmati, Gandaki"
                    type="text"
                    value={data.state_province}
                    onChange={(e) => setData('state_province', e.target.value)}
                  />
                  {errors.state_province && (
                    <p className="text-red-500 text-xs mt-1 font-medium">{errors.state_province}</p>
                  )}
                </div>
              </div>
            </div>

            {/* SECTION 5: WhatsApp Marketing Preferences */}
            <div className="space-y-3 pt-2">
              <div className="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-slate-500 pb-1 border-b border-slate-100">
                <Bell className="w-4 h-4 text-emerald-600 shrink-0" />
                <span>Communication Preferences</span>
              </div>

              <div className="p-3.5 rounded-xl bg-emerald-50/60 border border-emerald-200/80">
                <label className="flex items-start gap-3 cursor-pointer">
                  <input
                    type="checkbox"
                    checked={data.whatsapp_marketing_consent}
                    onChange={(e) => setData('whatsapp_marketing_consent', e.target.checked)}
                    className="mt-0.5 w-4 h-4 rounded text-[#1D775B] focus:ring-[#1D775B] border-slate-300 cursor-pointer shrink-0"
                  />
                  <div className="text-xs text-slate-700 leading-relaxed">
                    <span className="font-semibold text-slate-900 block mb-0.5">
                      Receive Opportunity Updates via WhatsApp
                    </span>
                    I agree to receive internship announcements, new program updates, educational opportunities and
                    promotional messages from InternProven through WhatsApp. I can opt out at any time.
                  </div>
                </label>
                <p className="mt-2 text-[11px] text-slate-500 pl-7">
                  Note: Essential platform notices (submission reviews, evaluation notes, and certificates) are always
                  delivered regardless of this preference.
                </p>
              </div>
            </div>

            {/* Terms and Privacy Note */}
            <p className="text-xs text-slate-500 pt-1 leading-normal">
              By continuing you agree to the Terms of Service and Privacy Policy.
            </p>

            {/* Submit Button */}
            <div className="pt-2">
              <button
                className="w-full bg-[#1D775B] hover:bg-[#166049] text-white font-semibold text-sm py-3 px-4 rounded-lg shadow-sm transition-colors duration-150 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#1D775B] flex items-center justify-center gap-2 disabled:opacity-75 disabled:cursor-not-allowed cursor-pointer"
                type="submit"
                disabled={isSubmitting}
              >
                {isSubmitting ? (
                  <>
                    <Loader2 className="w-4 h-4 animate-spin shrink-0" />
                    <span>Creating account...</span>
                  </>
                ) : (
                  'Create account'
                )}
              </button>
            </div>

            {/* Sign-in Link */}
            <div className="text-center pt-2">
              <span className="text-xs sm:text-sm text-slate-600">
                Already have an account?{' '}
                <button
                  type="button"
                  onClick={() => nav('sign_in')}
                  className="text-[#1D775B] hover:text-[#166049] font-medium transition-colors hover:underline"
                >
                  Sign in
                </button>
              </span>
            </div>
          </form>
        </div>
      </section>
    </main>
  );
};

export default RegistrationPage;
