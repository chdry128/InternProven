import React from 'react';
import { useForm, usePage } from '@inertiajs/react';

export interface UserProfileData {
  id: string;
  name: string;
  email: string;
  role?: string;
  institution?: string;
  degree?: string;
  location?: string;
  bio?: string;
  skills?: string[];
  contactNumber?: string;
  githubUsername?: string;
  linkedinUrl?: string;
  avatarInitials?: string;
}

export interface MyProfilePageProps {
  user?: UserProfileData;
  onNavigate?: (path: string, slug?: string) => void;
}

export const MyProfilePage: React.FC<MyProfilePageProps> = ({ user: propUser }) => {
  const pageProps = usePage().props as any;
  const currentUser: UserProfileData = propUser || pageProps?.user || pageProps?.auth?.user || {
    id: '1',
    name: 'Student',
    email: 'student@internproven.in',
    institution: 'Tribhuvan University',
    degree: 'Student Intern',
    location: 'Kathmandu, Nepal',
    skills: ['Technology', 'Business'],
    avatarInitials: 'ST',
  };

  const { data, setData, patch, processing, recentlySuccessful, errors } = useForm({
    name: currentUser.name || '',
    institution: currentUser.institution || '',
    degree: currentUser.degree || '',
    location: currentUser.location || 'Kathmandu, Nepal',
    bio: currentUser.bio || '',
    github_username: currentUser.githubUsername || '',
    linkedin_url: currentUser.linkedinUrl || '',
    skills: currentUser.skills || ['Technology', 'Business', 'Finance'],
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
            My profile
          </h1>
          <p className="font-body-md text-body-md text-on-surface-variant">
            This information personalizes your internship workspace and official completion certificates.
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
                  <span className="material-symbols-outlined text-[14px]">check_circle</span>
                  Verified student
                </span>
              </div>
              <p className="font-body-md text-body-md text-on-surface-variant flex items-center gap-1.5 flex-wrap break-all">
                <span>{currentUser.email}</span>
                <span className="text-outline">·</span>
                <span>{data.location}</span>
              </p>
            </div>
          </div>
        </section>

        {/* Form Container */}
        <form onSubmit={handleSave} className="grid grid-cols-1 lg:grid-cols-2 gap-space-lg items-start min-w-0 w-full">
          {/* Left Column: Education */}
          <section className="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant/30 p-space-lg flex flex-col gap-space-lg">
            <div className="flex items-center justify-between">
              <div className="flex items-center gap-2">
                <span className="material-symbols-outlined text-primary text-[22px]">school</span>
                <h3 className="font-headline-sm text-headline-sm text-on-surface font-semibold">
                  Education
                </h3>
              </div>
              <span className="font-label-sm text-label-sm px-2 py-0.5 rounded bg-surface-container text-on-surface-variant uppercase tracking-wider font-semibold">
                Academic info
              </span>
            </div>

            <div className="flex flex-col gap-space-md">
              {/* Full Name */}
              <div className="flex flex-col gap-1.5">
                <label
                  htmlFor="fullName"
                  className="font-label-lg text-label-lg text-on-surface font-semibold"
                >
                  Full name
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
                <label
                  htmlFor="institution"
                  className="font-label-lg text-label-lg text-on-surface font-semibold"
                >
                  Institution
                </label>
                <input
                  id="institution"
                  type="text"
                  value={data.institution}
                  onChange={(e) => setData('institution', e.target.value)}
                  className="w-full h-11 px-3.5 rounded-lg bg-surface-container-low text-on-surface font-body-md transition-colors focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary shadow-sm border border-outline-variant/30"
                />
                {errors.institution && <p className="text-error text-xs">{errors.institution}</p>}
              </div>

              {/* Degree / Level */}
              <div className="flex flex-col gap-1.5">
                <label
                  htmlFor="degreeLevel"
                  className="font-label-lg text-label-lg text-on-surface font-semibold"
                >
                  Degree / Level
                </label>
                <input
                  id="degreeLevel"
                  type="text"
                  value={data.degree}
                  onChange={(e) => setData('degree', e.target.value)}
                  className="w-full h-11 px-3.5 rounded-lg bg-surface-container-low text-on-surface font-body-md transition-colors focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary shadow-sm border border-outline-variant/30"
                />
                {errors.degree && <p className="text-error text-xs">{errors.degree}</p>}
              </div>

              {/* University Verification Card Insight */}
              <div className="mt-2 p-3 rounded-lg bg-surface-container-low flex items-start gap-3 border border-outline-variant/20">
                <span className="material-symbols-outlined text-primary text-[20px] mt-0.5">
                  verified_user
                </span>
                <div className="flex flex-col gap-0.5">
                  <span className="font-label-md text-label-md text-on-surface font-semibold">
                    Institutional Profile Active
                  </span>
                  <p className="font-body-sm text-body-sm text-on-surface-variant">
                    Credentials and completion records will be linked to your verified student profile.
                  </p>
                </div>
              </div>
            </div>
          </section>

          {/* Right Column: Interests & Skills */}
          <section className="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant/30 p-space-lg flex flex-col gap-space-lg">
            <div className="flex items-center justify-between">
              <div className="flex items-center gap-2">
                <span className="material-symbols-outlined text-primary text-[22px]">interests</span>
                <h3 className="font-headline-sm text-headline-sm text-on-surface font-semibold">
                  Interests & skills
                </h3>
              </div>
              <span className="font-label-sm text-label-sm text-on-surface-variant font-medium">
                Matches recommended tracks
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
                          <span className="material-symbols-outlined text-[14px]">check</span>
                        ) : (
                          <span className="material-symbols-outlined text-[14px] text-secondary">
                            add
                          </span>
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
                    <span className="material-symbols-outlined text-[20px] text-on-surface-variant mr-2">
                      terminal
                    </span>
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
                    <span className="material-symbols-outlined text-[20px] text-on-surface-variant mr-2">
                      badge
                    </span>
                    <input
                      type="text"
                      value={data.linkedin_url}
                      onChange={(e) => setData('linkedin_url', e.target.value)}
                      placeholder="linkedin.com/in/username"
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
                      <span className="material-symbols-outlined text-[18px] animate-spin">
                        progress_activity
                      </span>
                      <span>Saving...</span>
                    </>
                  ) : (
                    <>
                      <span className="material-symbols-outlined text-[18px]">check</span>
                      <span>Save changes</span>
                    </>
                  )}
                </button>

                {recentlySuccessful && (
                  <div className="mt-2 p-2 rounded-lg bg-primary/10 text-primary text-center font-label-md text-label-md flex items-center justify-center gap-1.5 animate-fadeIn font-semibold">
                    <span className="material-symbols-outlined text-[16px]">task_alt</span>
                    <span>Profile changes saved successfully!</span>
                  </div>
                )}
              </div>
            </div>
          </section>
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
              <span className="material-symbols-outlined text-[18px]">task_alt</span>
              <span>Password updated successfully!</span>
            </div>
          )}
        </div>
      </form>
    </section>
  );
};

export default MyProfilePage;
