import React from 'react';
import { useForm, usePage } from '@inertiajs/react';
import {
  GraduationCap,
  MapPin,
  Phone,
  MessageSquare,
  Bell,
  Sparkles,
  Terminal,
  Linkedin,
  CheckCircle2,
  Check,
  Plus,
  Loader2,
  ShieldCheck,
} from 'lucide-react';

export interface UserProfileData {
  id: string;
  name: string;
  email: string;
  role?: string;
  institution?: string;
  degree?: string;
  currentYear?: string;
  location?: string;
  country?: string;
  countryCode?: string;
  stateProvince?: string;
  city?: string;
  bio?: string;
  skills?: string[];
  contactNumber?: string;
  whatsappNumber?: string;
  whatsappSameAsPhone?: boolean;
  whatsappMarketingConsent?: boolean;
  whatsappMarketingConsentAt?: string;
  whatsappMarketingConsentVersion?: string;
  githubUsername?: string;
  linkedinUrl?: string;
  avatarInitials?: string;
}

export interface MyProfilePageProps {
  user?: UserProfileData;
  onNavigate?: (path: string, slug?: string) => void;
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

export const MyProfilePage: React.FC<MyProfilePageProps> = ({ user: propUser }) => {
  const pageProps = usePage().props as any;
  const currentUser: UserProfileData = propUser || pageProps?.user || pageProps?.auth?.user || {
    id: '1',
    name: 'Student',
    email: 'student@internproven.in',
    institution: 'Tribhuvan University',
    degree: 'Student Intern',
    currentYear: "Bachelor's — Year 3",
    location: 'Kathmandu, Nepal',
    country: 'Nepal',
    countryCode: 'NP',
    stateProvince: 'Bagmati',
    city: 'Kathmandu',
    skills: ['Technology', 'Business'],
    avatarInitials: 'ST',
  };

  const initialSameAsPhone =
    currentUser.whatsappSameAsPhone ??
    (!currentUser.whatsappNumber || currentUser.whatsappNumber === currentUser.contactNumber);

  const { data, setData, patch, processing, recentlySuccessful, errors } = useForm({
    name: currentUser.name || '',
    institution: currentUser.institution || '',
    degree: currentUser.degree || '',
    current_year: currentUser.currentYear || "Bachelor's — Year 3",
    contact_number: currentUser.contactNumber || '',
    whatsapp_same_as_phone: initialSameAsPhone,
    whatsapp_number: currentUser.whatsappNumber || '',
    country: currentUser.country || 'Nepal',
    country_code: currentUser.countryCode || 'NP',
    state_province: currentUser.stateProvince || '',
    city: currentUser.city || 'Kathmandu',
    location: currentUser.location || 'Kathmandu, Nepal',
    bio: currentUser.bio || '',
    github_username: currentUser.githubUsername || '',
    linkedin_url: currentUser.linkedinUrl || '',
    skills: currentUser.skills || ['Technology', 'Business', 'Finance'],
    whatsapp_marketing_consent: Boolean(currentUser.whatsappMarketingConsent),
  });

  const categories = [
    'Technology',
    'Business',
    'Finance',
    'Marketing',
    'Design',
    'Research',
    'Cybersecurity',
  ];

  const toggleCategory = (cat: string) => {
    if (data.skills.includes(cat)) {
      setData('skills', data.skills.filter((c) => c !== cat));
    } else {
      setData('skills', [...data.skills, cat]);
    }
  };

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
      whatsapp_number: checked ? prev.contact_number : prev.whatsapp_number,
    }));
  };

  const handleSave = (e: React.FormEvent) => {
    e.preventDefault();
    patch('/profile', {
      preserveScroll: true,
    });
  };

  const avatarInitials = currentUser.avatarInitials ||
    data.name
      .split(' ')
      .map((n) => n[0])
      .slice(0, 2)
      .join('')
      .toUpperCase() ||
    'ST';

  return (
    <div className="flex flex-col w-full min-w-0 pb-12">
      <div className="max-w-6xl mx-auto w-full px-0 sm:px-space-md lg:px-space-lg py-4 sm:py-space-xl flex flex-col gap-space-lg min-w-0">
        {/* Title & Subtitle */}
        <div className="flex flex-col gap-1 min-w-0">
          <h1 className="font-headline-lg text-headline-lg text-on-surface tracking-tight font-bold">
            My profile & settings
          </h1>
          <p className="font-body-md text-body-md text-on-surface-variant">
            Manage your personal profile, academic information, contact details, and communication preferences.
          </p>
        </div>

        {/* Top Card: Profile Summary Banner */}
        <section className="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant/30 p-4 sm:p-space-lg flex flex-col sm:flex-row sm:items-center justify-between gap-space-md transition-all hover:shadow-md min-w-0 w-full overflow-hidden">
          <div className="flex items-center gap-space-md min-w-0">
            {/* Avatar Badge */}
            <div className="w-14 h-14 sm:w-16 sm:h-16 rounded-full bg-inverse-surface text-inverse-on-surface flex items-center justify-center font-headline-md text-headline-md tracking-tight font-bold shrink-0 shadow-inner">
              {avatarInitials}
            </div>

            {/* Info Content */}
            <div className="flex flex-col gap-1 min-w-0">
              <div className="flex items-center gap-space-sm flex-wrap min-w-0">
                <h2 className="font-headline-sm text-headline-sm text-on-surface font-semibold truncate">
                  {data.name}
                </h2>
                <span className="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-primary/10 text-primary font-label-sm text-label-sm font-semibold shrink-0">
                  <CheckCircle2 className="w-3.5 h-3.5 shrink-0" />
                  Verified student
                </span>
                {currentUser.whatsappMarketingConsent && (
                  <span className="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-500/10 text-emerald-700 font-label-sm text-[11px] font-semibold border border-emerald-500/20 shrink-0">
                    <MessageSquare className="w-3 h-3 shrink-0" />
                    WhatsApp Opt-in
                  </span>
                )}
              </div>
              <p className="font-body-md text-body-md text-on-surface-variant flex items-center gap-1.5 flex-wrap break-all">
                <span>{currentUser.email}</span>
                <span className="text-outline">·</span>
                <span>{data.city ? `${data.city}, ${data.country}` : data.location}</span>
                {data.contact_number && (
                  <>
                    <span className="text-outline">·</span>
                    <span>{data.contact_number}</span>
                  </>
                )}
              </p>
            </div>
          </div>
        </section>

        {/* Form Container */}
        <form onSubmit={handleSave} className="grid grid-cols-1 lg:grid-cols-2 gap-space-lg items-start min-w-0 w-full">
          {/* Left Column: Education & Academic Information */}
          <div className="flex flex-col gap-space-lg">
            <section className="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant/30 p-space-lg flex flex-col gap-space-lg">
              <div className="flex items-center justify-between">
                <div className="flex items-center gap-2">
                  <GraduationCap className="w-5 h-5 text-primary shrink-0" />
                  <h3 className="font-headline-sm text-headline-sm text-on-surface font-semibold">
                    Academic information
                  </h3>
                </div>
                <span className="font-label-sm text-label-sm px-2 py-0.5 rounded bg-surface-container text-on-surface-variant uppercase tracking-wider font-semibold">
                  Credentials
                </span>
              </div>

              <div className="flex flex-col gap-space-md">
                {/* Full Name */}
                <div className="flex flex-col gap-1.5">
                  <label htmlFor="fullName" className="font-label-lg text-label-lg text-on-surface font-semibold">
                    Full name <span className="text-red-500">*</span>
                  </label>
                  <input
                    id="fullName"
                    type="text"
                    value={data.name}
                    onChange={(e) => setData('name', e.target.value)}
                    className="w-full h-11 px-3.5 rounded-lg bg-surface-container-low text-on-surface font-body-md transition-colors focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary shadow-sm border border-outline-variant/30"
                    required
                  />
                  {errors.name && <p className="text-error text-xs">{errors.name}</p>}
                </div>

                {/* Institution */}
                <div className="flex flex-col gap-1.5">
                  <label htmlFor="institution" className="font-label-lg text-label-lg text-on-surface font-semibold">
                    College / University
                  </label>
                  <input
                    id="institution"
                    type="text"
                    value={data.institution}
                    onChange={(e) => setData('institution', e.target.value)}
                    placeholder="e.g. Tribhuvan University / Kathmandu University"
                    className="w-full h-11 px-3.5 rounded-lg bg-surface-container-low text-on-surface font-body-md transition-colors focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary shadow-sm border border-outline-variant/30"
                  />
                  {errors.institution && <p className="text-error text-xs">{errors.institution}</p>}
                </div>

                {/* Degree / Level */}
                <div className="flex flex-col gap-1.5">
                  <label htmlFor="degreeLevel" className="font-label-lg text-label-lg text-on-surface font-semibold">
                    Degree / Major
                  </label>
                  <input
                    id="degreeLevel"
                    type="text"
                    value={data.degree}
                    onChange={(e) => setData('degree', e.target.value)}
                    placeholder="e.g. B.Sc. CSIT / BBA / Software Engineering"
                    className="w-full h-11 px-3.5 rounded-lg bg-surface-container-low text-on-surface font-body-md transition-colors focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary shadow-sm border border-outline-variant/30"
                  />
                  {errors.degree && <p className="text-error text-xs">{errors.degree}</p>}
                </div>

                {/* Current Year / Grade */}
                <div className="flex flex-col gap-1.5">
                  <label htmlFor="current_year" className="font-label-lg text-label-lg text-on-surface font-semibold">
                    Current Year / Grade
                  </label>
                  <select
                    id="current_year"
                    value={data.current_year}
                    onChange={(e) => setData('current_year', e.target.value)}
                    className="w-full h-11 px-3.5 rounded-lg bg-surface-container-low text-on-surface font-body-md transition-colors focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary shadow-sm border border-outline-variant/30"
                  >
                    {ACADEMIC_YEARS.map((yr) => (
                      <option key={yr} value={yr}>
                        {yr}
                      </option>
                    ))}
                  </select>
                  {errors.current_year && <p className="text-error text-xs">{errors.current_year}</p>}
                </div>

                {/* University Verification Card Insight */}
                <div className="mt-2 p-3 rounded-lg bg-surface-container-low flex items-start gap-3 border border-outline-variant/20">
                  <ShieldCheck className="w-5 h-5 text-primary shrink-0 mt-0.5" />
                  <div className="flex flex-col gap-0.5">
                    <span className="font-label-md text-label-md text-on-surface font-semibold">
                      Credential Recognition
                    </span>
                    <p className="font-body-sm text-body-sm text-on-surface-variant">
                      Official certificates and offer letters will be generated using your verified academic name and institution.
                    </p>
                  </div>
                </div>
              </div>
            </section>

            {/* Location Information Card */}
            <section className="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant/30 p-space-lg flex flex-col gap-space-lg">
              <div className="flex items-center justify-between">
                <div className="flex items-center gap-2">
                  <MapPin className="w-5 h-5 text-primary shrink-0" />
                  <h3 className="font-headline-sm text-headline-sm text-on-surface font-semibold">
                    Location details
                  </h3>
                </div>
                <span className="font-label-sm text-label-sm px-2 py-0.5 rounded bg-surface-container text-on-surface-variant uppercase tracking-wider font-semibold">
                  Geographic
                </span>
              </div>

              <div className="flex flex-col gap-space-md">
                {/* Country */}
                <div className="flex flex-col gap-1.5">
                  <label htmlFor="country" className="font-label-lg text-label-lg text-on-surface font-semibold">
                    Country <span className="text-red-500">*</span>
                  </label>
                  <select
                    id="country"
                    value={data.country}
                    onChange={(e) => handleCountryChange(e.target.value)}
                    className="w-full h-11 px-3.5 rounded-lg bg-surface-container-low text-on-surface font-body-md transition-colors focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary shadow-sm border border-outline-variant/30"
                  >
                    {COUNTRIES.map((c) => (
                      <option key={c.code} value={c.name}>
                        {c.name}
                      </option>
                    ))}
                  </select>
                  {errors.country && <p className="text-error text-xs">{errors.country}</p>}
                </div>

                {/* State / Province & City */}
                <div className="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
                  <div className="flex flex-col gap-1.5">
                    <label htmlFor="city" className="font-label-lg text-label-lg text-on-surface font-semibold">
                      City <span className="text-red-500">*</span>
                    </label>
                    <input
                      id="city"
                      type="text"
                      value={data.city}
                      onChange={(e) => setData('city', e.target.value)}
                      placeholder="e.g. Kathmandu, Pokhara, New Delhi"
                      className="w-full h-11 px-3.5 rounded-lg bg-surface-container-low text-on-surface font-body-md transition-colors focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary shadow-sm border border-outline-variant/30"
                      required
                    />
                    {errors.city && <p className="text-error text-xs">{errors.city}</p>}
                  </div>

                  <div className="flex flex-col gap-1.5">
                    <label htmlFor="state_province" className="font-label-lg text-label-lg text-on-surface font-semibold">
                      State / Province
                    </label>
                    <input
                      id="state_province"
                      type="text"
                      value={data.state_province}
                      onChange={(e) => setData('state_province', e.target.value)}
                      placeholder="e.g. Bagmati, Gandaki"
                      className="w-full h-11 px-3.5 rounded-lg bg-surface-container-low text-on-surface font-body-md transition-colors focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary shadow-sm border border-outline-variant/30"
                    />
                    {errors.state_province && <p className="text-error text-xs">{errors.state_province}</p>}
                  </div>
                </div>
              </div>
            </section>
          </div>

          {/* Right Column: Contact, Communication, Links & Skills */}
          <div className="flex flex-col gap-space-lg">
            {/* Contact Details Card */}
            <section className="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant/30 p-space-lg flex flex-col gap-space-lg">
              <div className="flex items-center justify-between">
                <div className="flex items-center gap-2">
                  <Phone className="w-5 h-5 text-primary shrink-0" />
                  <h3 className="font-headline-sm text-headline-sm text-on-surface font-semibold">
                    Contact information
                  </h3>
                </div>
                <span className="font-label-sm text-label-sm px-2 py-0.5 rounded bg-surface-container text-on-surface-variant uppercase tracking-wider font-semibold">
                  Direct reach
                </span>
              </div>

              <div className="flex flex-col gap-space-md">
                {/* Phone Number */}
                <div className="flex flex-col gap-1.5">
                  <label htmlFor="contact_number" className="font-label-lg text-label-lg text-on-surface font-semibold">
                    Phone number
                  </label>
                  <div className="relative">
                    <Phone className="w-4 h-4 text-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" />
                    <input
                      id="contact_number"
                      type="tel"
                      value={data.contact_number}
                      onChange={(e) => handlePhoneChange(e.target.value)}
                      placeholder="+977 98XXXXXXXX or +91 98XXXXXXXX"
                      className="w-full h-11 pl-10 pr-3.5 rounded-lg bg-surface-container-low text-on-surface font-body-md transition-colors focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary shadow-sm border border-outline-variant/30"
                    />
                  </div>
                  {errors.contact_number && <p className="text-error text-xs">{errors.contact_number}</p>}
                </div>

                {/* WhatsApp Same as Phone Toggle */}
                <div className="p-3 rounded-lg bg-surface-container-low border border-outline-variant/20">
                  <label className="flex items-center gap-2.5 cursor-pointer">
                    <input
                      type="checkbox"
                      checked={data.whatsapp_same_as_phone}
                      onChange={(e) => handleSameAsPhoneToggle(e.target.checked)}
                      className="w-4 h-4 rounded text-primary focus:ring-primary border-outline-variant cursor-pointer"
                    />
                    <span className="font-label-md text-label-md text-on-surface font-medium">
                      My WhatsApp number is the same as my phone number
                    </span>
                  </label>

                  {!data.whatsapp_same_as_phone && (
                    <div className="mt-3 pt-3 border-t border-outline-variant/20">
                      <label htmlFor="whatsapp_number" className="font-label-sm text-label-sm text-on-surface font-medium block mb-1">
                        Separate WhatsApp Number (with country code)
                      </label>
                      <div className="relative">
                        <MessageSquare className="w-4 h-4 text-emerald-600 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" />
                        <input
                          id="whatsapp_number"
                          type="tel"
                          value={data.whatsapp_number}
                          onChange={(e) => setData('whatsapp_number', e.target.value)}
                          placeholder="+977 98XXXXXXXX or +91 98XXXXXXXX"
                          className="w-full h-10 pl-10 pr-3 rounded-lg bg-surface-container-lowest text-on-surface font-body-md border border-outline-variant/40 focus:ring-2 focus:ring-primary focus:outline-none"
                        />
                      </div>
                      {errors.whatsapp_number && <p className="text-error text-xs mt-1">{errors.whatsapp_number}</p>}
                    </div>
                  )}
                </div>
              </div>
            </section>

            {/* WhatsApp Marketing Preferences Card */}
            <section className="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant/30 p-space-lg flex flex-col gap-space-md">
              <div className="flex items-center justify-between">
                <div className="flex items-center gap-2">
                  <Bell className="w-5 h-5 text-emerald-600 shrink-0" />
                  <h3 className="font-headline-sm text-headline-sm text-on-surface font-semibold">
                    WhatsApp preferences
                  </h3>
                </div>
                <span
                  className={`font-label-sm text-label-sm px-2.5 py-0.5 rounded-full font-semibold ${
                    data.whatsapp_marketing_consent
                      ? 'bg-emerald-500/10 text-emerald-700 border border-emerald-500/20'
                      : 'bg-surface-container text-on-surface-variant'
                  }`}
                >
                  {data.whatsapp_marketing_consent ? 'Active Subscribed' : 'Not Subscribed'}
                </span>
              </div>

              <div className="p-3.5 rounded-xl bg-surface-container-low border border-outline-variant/20 flex flex-col gap-2">
                <label className="flex items-start gap-3 cursor-pointer">
                  <input
                    type="checkbox"
                    checked={data.whatsapp_marketing_consent}
                    onChange={(e) => setData('whatsapp_marketing_consent', e.target.checked)}
                    className="mt-0.5 w-4 h-4 rounded text-primary focus:ring-primary border-outline-variant cursor-pointer shrink-0"
                  />
                  <div className="text-xs text-on-surface leading-relaxed">
                    <span className="font-semibold block mb-0.5">
                      Receive Opportunity & Program Updates via WhatsApp
                    </span>
                    I agree to receive internship announcements, new program updates, educational opportunities and
                    promotional messages from InternProven through WhatsApp. I can opt out at any time.
                  </div>
                </label>

                {currentUser.whatsappMarketingConsentAt && (
                  <p className="text-[11px] text-on-surface-variant pl-7">
                    Consent active since: {currentUser.whatsappMarketingConsentAt}
                  </p>
                )}

                <p className="text-[11px] text-on-surface-variant pl-7 border-t border-outline-variant/20 pt-2 mt-1">
                  💡 You can uncheck this box at any time to withdraw marketing consent. Crucial academic notifications
                  (submission reviews, feedback, and certificates) will always be delivered regardless of this setting.
                </p>
              </div>
            </section>

            {/* Professional Links & Skills */}
            <section className="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant/30 p-space-lg flex flex-col gap-space-lg">
              <div className="flex items-center justify-between">
                <div className="flex items-center gap-2">
                  <Sparkles className="w-5 h-5 text-primary shrink-0" />
                  <h3 className="font-headline-sm text-headline-sm text-on-surface font-semibold">
                    Interests & skills
                  </h3>
                </div>
                <span className="font-label-sm text-label-sm text-on-surface-variant font-medium">
                  Recommendation tags
                </span>
              </div>

              <div className="flex flex-col gap-space-lg">
                {/* Preferred Categories */}
                <div className="flex flex-col gap-2.5">
                  <label className="font-label-lg text-label-lg text-on-surface font-semibold">
                    Preferred categories (select multiple)
                  </label>
                  <div className="flex flex-wrap gap-2">
                    {categories.map((cat) => {
                      const isSelected = data.skills.includes(cat);
                      return (
                        <button
                          key={cat}
                          type="button"
                          onClick={() => toggleCategory(cat)}
                          className={`inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full font-label-md text-label-md transition-all active:scale-95 cursor-pointer font-medium ${
                            isSelected
                              ? 'bg-inverse-surface text-inverse-on-surface shadow-sm'
                              : 'bg-surface-container-low text-on-surface hover:bg-surface-container'
                          }`}
                        >
                          <span>{cat}</span>
                          {isSelected ? (
                            <Check className="w-3.5 h-3.5 shrink-0" />
                          ) : (
                            <Plus className="w-3.5 h-3.5 text-secondary shrink-0" />
                          )}
                        </button>
                      );
                    })}
                  </div>
                </div>

                {/* Professional Links */}
                <div className="flex flex-col gap-2.5">
                  <label className="font-label-lg text-label-lg text-on-surface font-semibold">
                    Professional links (optional)
                  </label>
                  <div className="flex flex-col gap-2.5">
                    {/* GitHub Link */}
                    <div className="flex items-center h-11 px-3 rounded-lg bg-surface-container-low focus-within:bg-surface-container-lowest focus-within:ring-2 focus-within:ring-primary shadow-sm transition-all border border-outline-variant/30">
                      <Terminal className="w-4 h-4 text-on-surface-variant mr-2 shrink-0 pointer-events-none" />
                      <input
                        type="text"
                        value={data.github_username}
                        onChange={(e) => setData('github_username', e.target.value)}
                        placeholder="github.com/username or handle"
                        className="w-full bg-transparent text-on-surface font-body-md focus:outline-none"
                      />
                    </div>

                    {/* LinkedIn Link */}
                    <div className="flex items-center h-11 px-3 rounded-lg bg-surface-container-low focus-within:bg-surface-container-lowest focus-within:ring-2 focus-within:ring-primary shadow-sm transition-all border border-outline-variant/30">
                      <Linkedin className="w-4 h-4 text-on-surface-variant mr-2 shrink-0 pointer-events-none" />
                      <input
                        type="text"
                        value={data.linkedin_url}
                        onChange={(e) => setData('linkedin_url', e.target.value)}
                        placeholder="https://linkedin.com/in/username"
                        className="w-full bg-transparent text-on-surface font-body-md focus:outline-none"
                      />
                    </div>
                  </div>
                </div>

                {/* Save Changes Button */}
                <div className="pt-2">
                  <button
                    type="submit"
                    disabled={processing}
                    className="w-full h-11 rounded-lg bg-primary hover:bg-primary-hover text-on-primary font-label-lg text-label-lg font-semibold shadow-sm transition-all active:scale-[0.99] flex items-center justify-center gap-2 cursor-pointer disabled:opacity-50"
                  >
                    {processing ? (
                      <>
                        <Loader2 className="w-4 h-4 animate-spin shrink-0" />
                        <span>Saving...</span>
                      </>
                    ) : (
                      <>
                        <Check className="w-4 h-4 shrink-0" />
                        <span>Save profile changes</span>
                      </>
                    )}
                  </button>

                  {recentlySuccessful && (
                    <div className="mt-2 p-2 rounded-lg bg-primary/10 text-primary text-center font-label-md text-label-md flex items-center justify-center gap-1.5 animate-fadeIn font-semibold">
                      <CheckCircle2 className="w-4 h-4 shrink-0" />
                      <span>Profile changes saved successfully!</span>
                    </div>
                  )}
                </div>
              </div>
            </section>
          </div>
        </form>

        {/* Change Password Card */}
        <ChangePasswordSection />
      </div>
    </div>
  );
};

const ChangePasswordSection: React.FC = () => {
  const { data, setData, patch, processing, recentlySuccessful, errors, reset } = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
  });

  const submitPasswordChange = (e: React.FormEvent) => {
    e.preventDefault();
    patch('/password', {
      preserveScroll: true,
      onSuccess: () => reset(),
    });
  };

  return (
    <section className="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant/30 p-space-lg transition-all hover:shadow-md">
      <div className="flex flex-col gap-1 mb-5">
        <h2 className="font-headline-sm text-headline-sm text-on-surface font-bold tracking-tight">
          Change password
        </h2>
        <p className="font-body-sm text-body-sm text-on-surface-variant">
          Update your password to keep your account secure.
        </p>
      </div>

      <form onSubmit={submitPasswordChange} className="space-y-4 max-w-xl">
        <div>
          <label className="block text-label-md text-label-md font-semibold text-on-surface mb-1.5">
            Current password
          </label>
          <input
            type="password"
            value={data.current_password}
            onChange={(e) => setData('current_password', e.target.value)}
            className="w-full h-11 px-3.5 rounded-lg bg-surface-container-low border border-outline-variant/30 text-on-surface text-sm focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary focus:outline-none transition-all"
            required
            placeholder="••••••••"
          />
          {errors.current_password && (
            <p className="text-error text-xs mt-1.5 font-medium">{errors.current_password}</p>
          )}
        </div>

        <div>
          <label className="block text-label-md text-label-md font-semibold text-on-surface mb-1.5">
            New password
          </label>
          <input
            type="password"
            value={data.password}
            onChange={(e) => setData('password', e.target.value)}
            className="w-full h-11 px-3.5 rounded-lg bg-surface-container-low border border-outline-variant/30 text-on-surface text-sm focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary focus:outline-none transition-all"
            required
            placeholder="••••••••"
          />
          <p className="text-xs text-on-surface-variant mt-1">
            Minimum 8 characters, with uppercase, lowercase, and numbers.
          </p>
          {errors.password && (
            <p className="text-error text-xs mt-1.5 font-medium">{errors.password}</p>
          )}
        </div>

        <div>
          <label className="block text-label-md text-label-md font-semibold text-on-surface mb-1.5">
            Confirm new password
          </label>
          <input
            type="password"
            value={data.password_confirmation}
            onChange={(e) => setData('password_confirmation', e.target.value)}
            className="w-full h-11 px-3.5 rounded-lg bg-surface-container-low border border-outline-variant/30 text-on-surface text-sm focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary focus:outline-none transition-all"
            required
            placeholder="••••••••"
          />
          {errors.password_confirmation && (
            <p className="text-error text-xs mt-1.5 font-medium">{errors.password_confirmation}</p>
          )}
        </div>

        <div className="pt-2">
          <button
            type="submit"
            disabled={processing}
            className="h-11 px-6 rounded-lg bg-primary hover:bg-primary-hover text-on-primary font-label-lg text-label-lg font-semibold shadow-sm transition-all active:scale-[0.99] flex items-center justify-center gap-2 cursor-pointer disabled:opacity-50"
          >
            {processing ? 'Updating...' : 'Update Password'}
          </button>

          {recentlySuccessful && (
            <div className="mt-3 p-2.5 rounded-lg bg-primary/10 text-primary font-label-md text-label-md flex items-center gap-2 font-semibold">
              <CheckCircle2 className="w-4 h-4 shrink-0" />
              <span>Password updated successfully!</span>
            </div>
          )}
        </div>
      </form>
    </section>
  );
};

export default MyProfilePage;
