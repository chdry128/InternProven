import React, { useState } from 'react';
import { mockCurrentUser } from '../../data/mock-user';

export interface MyProfilePageProps {
  onNavigate?: (path: string, slug?: string) => void;
}

export const MyProfilePage: React.FC<MyProfilePageProps> = () => {
  const [fullName, setFullName] = useState(mockCurrentUser.name);
  const [institution, setInstitution] = useState(mockCurrentUser.institution);
  const [degreeLevel, setDegreeLevel] = useState(mockCurrentUser.degree);
  const [githubUrl, setGithubUrl] = useState('github.com/abhaysharma-tu');
  const [linkedinUrl, setLinkedinUrl] = useState('linkedin.com/in/abhaysharma-nepal');
  const [selectedCategories, setSelectedCategories] = useState<string[]>([
    'Technology',
    'Business',
    'Finance',
  ]);
  const [saveStatus, setSaveStatus] = useState<'idle' | 'saving' | 'saved'>('idle');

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
    if (selectedCategories.includes(cat)) {
      setSelectedCategories(selectedCategories.filter((c) => c !== cat));
    } else {
      setSelectedCategories([...selectedCategories, cat]);
    }
  };

  const handleSave = (e: React.FormEvent) => {
    e.preventDefault();
    setSaveStatus('saving');
    setTimeout(() => {
      setSaveStatus('saved');
      setTimeout(() => setSaveStatus('idle'), 3500);
    }, 600);
  };

  return (
    <div className="flex flex-col w-full pb-12">
      <div className="max-w-6xl mx-auto w-full px-space-lg py-space-xl flex flex-col gap-space-lg">
        {/* Title & Subtitle */}
        <div className="flex flex-col gap-1">
          <h1 className="font-headline-lg text-headline-lg text-on-surface tracking-tight font-bold">
            My profile
          </h1>
          <p className="font-body-md text-body-md text-on-surface-variant">
            This information helps us recommend the right programs. Private by default.
          </p>
        </div>

        {/* Top Card: Profile Summary Banner */}
        <section className="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant/30 p-space-lg flex flex-col sm:flex-row sm:items-center justify-between gap-space-md transition-all hover:shadow-md">
          <div className="flex items-center gap-space-md">
            {/* Avatar Badge */}
            <div className="w-16 h-16 rounded-full bg-inverse-surface text-inverse-on-surface flex items-center justify-center font-headline-md text-headline-md tracking-tight font-bold shrink-0 shadow-inner">
              {mockCurrentUser.avatarInitials}
            </div>

            {/* Info Content */}
            <div className="flex flex-col gap-1">
              <div className="flex items-center gap-space-sm flex-wrap">
                <h2 className="font-headline-sm text-headline-sm text-on-surface font-semibold">
                  {fullName}
                </h2>
                <span className="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed-variant font-label-sm text-label-sm font-semibold">
                  <span className="material-symbols-outlined text-[14px]">check_circle</span>
                  Verified email
                </span>
              </div>
              <p className="font-body-md text-body-md text-on-surface-variant flex items-center gap-1.5 flex-wrap">
                <span>{mockCurrentUser.email}</span>
                <span className="text-outline">·</span>
                <span>{mockCurrentUser.location}</span>
              </p>
            </div>
          </div>

          {/* Action Button */}
          <div className="flex sm:justify-end shrink-0">
            <button
              type="button"
              onClick={() => alert('Photo upload dialog placeholder (local demo).')}
              className="inline-flex items-center justify-center gap-1.5 px-space-md py-2.5 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface font-label-lg text-label-lg transition-colors shadow-sm active:scale-[0.98] cursor-pointer border border-outline-variant/30 font-medium"
            >
              <span className="material-symbols-outlined text-[18px] text-on-surface-variant">
                photo_camera
              </span>
              <span>Change photo</span>
            </button>
          </div>
        </section>

        {/* Two-Column Grid: Education & Interests/Skills */}
        <div className="grid grid-cols-1 lg:grid-cols-2 gap-space-lg items-start">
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

            <form onSubmit={handleSave} className="flex flex-col gap-space-md">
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
                  value={fullName}
                  onChange={(e) => setFullName(e.target.value)}
                  className="w-full h-11 px-3.5 rounded-lg bg-surface-container-low text-on-surface font-body-md transition-colors focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary shadow-sm border border-outline-variant/30"
                />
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
                  value={institution}
                  onChange={(e) => setInstitution(e.target.value)}
                  className="w-full h-11 px-3.5 rounded-lg bg-surface-container-low text-on-surface font-body-md transition-colors focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary shadow-sm border border-outline-variant/30"
                />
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
                  value={degreeLevel}
                  onChange={(e) => setDegreeLevel(e.target.value)}
                  className="w-full h-11 px-3.5 rounded-lg bg-surface-container-low text-on-surface font-body-md transition-colors focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary shadow-sm border border-outline-variant/30"
                />
              </div>

              {/* University Verification Card Insight */}
              <div className="mt-2 p-3 rounded-lg bg-surface-container-low flex items-start gap-3 border border-outline-variant/20">
                <span className="material-symbols-outlined text-primary text-[20px] mt-0.5">
                  verified_user
                </span>
                <div className="flex flex-col gap-0.5">
                  <span className="font-label-md text-label-md text-on-surface font-semibold">
                    Institutional Enrollment Active
                  </span>
                  <p className="font-body-sm text-body-sm text-on-surface-variant">
                    Verified via Nepal Higher Education Council registry for academic year 2024–2026.
                  </p>
                </div>
              </div>
            </form>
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
                    const isSelected = selectedCategories.includes(cat);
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
                      value={githubUrl}
                      onChange={(e) => setGithubUrl(e.target.value)}
                      placeholder="github.com/username"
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
                      value={linkedinUrl}
                      onChange={(e) => setLinkedinUrl(e.target.value)}
                      placeholder="linkedin.com/in/username"
                      className="w-full bg-transparent text-on-surface font-body-md focus:outline-none"
                    />
                  </div>
                </div>
              </div>

              {/* Save Changes Button */}
              <div className="pt-2">
                <button
                  type="button"
                  onClick={handleSave}
                  disabled={saveStatus === 'saving'}
                  className="w-full h-11 rounded-lg bg-primary hover:bg-primary-hover text-on-primary font-label-lg text-label-lg font-semibold shadow-sm transition-all active:scale-[0.99] flex items-center justify-center gap-2 cursor-pointer disabled:opacity-50"
                >
                  {saveStatus === 'saving' ? (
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

                {saveStatus === 'saved' && (
                  <div className="mt-2 p-2 rounded-lg bg-primary-fixed text-on-primary-fixed-variant text-center font-label-md text-label-md flex items-center justify-center gap-1.5 animate-fadeIn">
                    <span className="material-symbols-outlined text-[16px]">task_alt</span>
                    <span>Profile changes saved successfully!</span>
                  </div>
                )}
              </div>
            </div>
          </section>
        </div>
      </div>
    </div>
  );
};

export default MyProfilePage;


