import { useState, useEffect, useRef, useCallback, useMemo } from 'react';
import { Head, usePage } from '@inertiajs/react';
import { MasterSwitch } from '../../components/skill-passport-editor/MasterSwitch';
import { PublicUrlCard } from '../../components/skill-passport-editor/PublicUrlCard';
import { SlugEditor } from '../../components/skill-passport-editor/SlugEditor';
import { BioEditor } from '../../components/skill-passport-editor/BioEditor';
import { VisibilityToggles, VisibilitySettingsState } from '../../components/skill-passport-editor/VisibilityToggles';
import { ContactLinksEditor, ContactLinksState } from '../../components/skill-passport-editor/ContactLinksEditor';
import { VisibilitySummary } from '../../components/skill-passport-editor/VisibilitySummary';
import { SaveStatusIndicator, SaveStatus } from '../../components/skill-passport-editor/SaveStatusIndicator';
import { LivePreview } from '../../components/skill-passport-editor/LivePreview';
import { SkillCardPreview } from '../../components/skill-passport-card/SkillCardPreview';
import { SkillCardGenerator } from '../../components/skill-passport-card/SkillCardGenerator';
import { trackEvent } from '../../lib/analytics';
import type { SkillPassportSetting, PublicSkillPassport, VerifiedSkill } from '../../types/skill-passport';
import { ArrowDown, Sparkles } from 'lucide-react';

export interface SkillPassportEditorProps {
  setting: SkillPassportSetting;
  suggested_slug: string;
  public_passport_url: string | null;
  preview_data: PublicSkillPassport | null;
  available_skills: VerifiedSkill[];
  stats: {
    certificates_count: number;
    projects_count: number;
    skills_count: number;
  };
}

export default function SkillPassportEditorPage({
  setting,
  suggested_slug,
  public_passport_url,
  preview_data,
  stats,
}: SkillPassportEditorProps) {
  const pageProps = usePage<any>()?.props || {};
  const authUser = pageProps.auth?.user;
  const studentName = authUser?.name || 'Student';

  // State
  const [enabled, setEnabled] = useState(Boolean(setting.public_profile_enabled));
  const [slug, setSlug] = useState(setting.public_slug || suggested_slug);
  const [bio, setBio] = useState(setting.public_bio || '');
  const [publicUrl, setPublicUrl] = useState(public_passport_url);
  const [previewData, setPreviewData] = useState<PublicSkillPassport | null>(preview_data);
  const [isProcessingToggle, setIsProcessingToggle] = useState(false);
  const [saveStatus, setSaveStatus] = useState<SaveStatus>('idle');
  const [saveErrorMessage, setSaveErrorMessage] = useState('');
  const [cardFormat, setCardFormat] = useState<'square' | 'landscape'>('square');

  const [visibilitySettings, setVisibilitySettings] = useState<VisibilitySettingsState>({
    show_profile_picture: Boolean(setting.show_profile_picture),
    show_full_name: Boolean(setting.show_full_name),
    show_education: Boolean(setting.show_education),
    show_projects: setting.show_projects !== undefined ? Boolean(setting.show_projects) : true,
    show_skills: setting.show_skills !== undefined ? Boolean(setting.show_skills) : true,
    show_certificates: setting.show_certificates !== undefined ? Boolean(setting.show_certificates) : true,
    show_contact_links: Boolean(setting.show_contact_links),
    featured_on_homepage: Boolean(setting.featured_on_homepage),
  });

  const [contactLinks, setContactLinks] = useState<ContactLinksState>({
    github: setting.contact_links?.github || '',
    linkedin: setting.contact_links?.linkedin || '',
    portfolio: setting.contact_links?.portfolio || '',
    email: setting.contact_links?.email || '',
  });

  // Dynamically update card preview data from live editor settings
  const livePassportData = useMemo<PublicSkillPassport | null>(() => {
    if (!previewData) return null;

    let displayName = studentName;
    if (!visibilitySettings.show_full_name) {
      const parts = studentName.trim().split(/\s+/);
      const firstName = parts[0] || '';
      const lastWord = parts.length > 1 ? parts[parts.length - 1] : '';
      const lastInitial = lastWord ? `${lastWord[0].toUpperCase()}.` : '';
      displayName = `${firstName} ${lastInitial}`.trim();
    }

    return {
      ...previewData,
      display_name: displayName,
      bio: bio || null,
      avatar_url: visibilitySettings.show_profile_picture ? previewData.avatar_url : null,
      skills: visibilitySettings.show_skills ? (previewData.skills || []) : [],
      certificates: visibilitySettings.show_certificates ? (previewData.certificates || []) : [],
      projects: visibilitySettings.show_projects ? (previewData.projects || []) : [],
      stats: {
        certificates_count: visibilitySettings.show_certificates ? (previewData.stats?.certificates_count || 0) : 0,
        projects_count: visibilitySettings.show_projects ? (previewData.stats?.projects_count || 0) : 0,
        skills_count: visibilitySettings.show_skills ? (previewData.stats?.skills_count || 0) : 0,
      },
    };
  }, [previewData, studentName, visibilitySettings, bio]);

  const debounceTimerRef = useRef<NodeJS.Timeout | null>(null);
  const isFirstRender = useRef(true);

  const getXsrfToken = () => {
    if (typeof document === 'undefined') return '';
    const match = document.cookie.match(new RegExp('(^|;\\s*)XSRF-TOKEN=([^;]*)'));
    return match ? decodeURIComponent(match[2]) : '';
  };

  // Autosave payload function
  const triggerAutoSave = useCallback(
    async (
      updatedBio: string,
      updatedVisibility: VisibilitySettingsState,
      updatedContact: ContactLinksState
    ) => {
      setSaveStatus('saving');
      setSaveErrorMessage('');

      try {
        const payload = {
          public_bio: updatedBio,
          ...updatedVisibility,
          contact_links: updatedContact,
        };

        const res = await fetch('/skill-passport/editor', {
          method: 'PATCH',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-XSRF-TOKEN': getXsrfToken(),
          },
          body: JSON.stringify(payload),
        });

        if (!res.ok) {
          const errData = await res.json().catch(() => ({}));
          throw new Error(errData.message || 'Validation failed');
        }

        const data = await res.json();
        if (data.preview_data) {
          setPreviewData(data.preview_data);
        }

        setSaveStatus('saved');
        setTimeout(() => {
          setSaveStatus((prev) => (prev === 'saved' ? 'idle' : prev));
        }, 3000);
      } catch (err: any) {
        setSaveStatus('error');
        setSaveErrorMessage(err.message || 'Auto-save failed');
      }
    },
    []
  );

  // Debounced auto-save effect
  useEffect(() => {
    if (isFirstRender.current) {
      isFirstRender.current = false;
      return;
    }

    if (debounceTimerRef.current) {
      clearTimeout(debounceTimerRef.current);
    }

    setSaveStatus('saving');
    debounceTimerRef.current = setTimeout(() => {
      triggerAutoSave(bio, visibilitySettings, contactLinks);
    }, 800);

    return () => {
      if (debounceTimerRef.current) {
        clearTimeout(debounceTimerRef.current);
      }
    };
  }, [bio, visibilitySettings, contactLinks, triggerAutoSave]);

  // Master toggle handler
  const handleToggle = async (newEnabled: boolean) => {
    setIsProcessingToggle(true);
    setSaveStatus('saving');

    try {
      const res = await fetch('/skill-passport/editor/toggle', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-XSRF-TOKEN': getXsrfToken(),
        },
        body: JSON.stringify({
          enabled: newEnabled,
          slug: slug,
        }),
      });

      const data = await res.json();
      if (!res.ok) {
        throw new Error(data.errors?.slug?.[0] || 'Failed to toggle passport visibility.');
      }

      setEnabled(newEnabled);
      if (newEnabled) {
        trackEvent('passport_enabled', { slug });
      } else {
        setVisibilitySettings((prev) => ({ ...prev, featured_on_homepage: false }));
      }
      setPublicUrl(data.public_passport_url);
      setPreviewData(data.preview_data);
      setSaveStatus('saved');
      setTimeout(() => setSaveStatus('idle'), 3000);
    } catch (err: any) {
      setSaveStatus('error');
      setSaveErrorMessage(err.message || 'Could not update visibility switch');
    } finally {
      setIsProcessingToggle(false);
    }
  };

  // Validate slug endpoint handler
  const handleValidateSlug = async (candidateSlug: string) => {
    const res = await fetch('/skill-passport/editor/slug/validate', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-XSRF-TOKEN': getXsrfToken(),
      },
      body: JSON.stringify({ slug: candidateSlug }),
    });

    return await res.json();
  };

  // Slug change handler
  const handleSlugChange = (newSlug: string) => {
    setSlug(newSlug);
    // If passport is currently enabled, re-toggle to update active slug
    if (enabled) {
      handleToggle(true);
    }
  };

  const handleVisibilityToggle = (key: keyof VisibilitySettingsState, value: boolean) => {
    setVisibilitySettings((prev) => ({ ...prev, [key]: value }));
  };

  const handleContactLinkChange = (key: keyof ContactLinksState, value: string) => {
    setContactLinks((prev) => ({ ...prev, [key]: value }));
  };

  const scrollToPreview = () => {
    const el = document.getElementById('passport-live-preview-section');
    if (el) {
      el.scrollIntoView({ behavior: 'smooth' });
    }
  };

  return (
    <>
      <Head title="Skill Passport Editor — Student Portal" />

      <div className="flex flex-col w-full pb-16">
        {/* Page Header with Autosave Status */}
        <div className="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-outline-variant/20 pb-4">
          <div>
            <h1 className="text-2xl sm:text-3xl font-extrabold text-[#142B4A] tracking-tight">
              Skill Passport
            </h1>
            <p className="text-xs sm:text-sm text-slate-500 mt-1">
              Customize your verifiable public identity. Toggle what employers and colleagues can view.
            </p>
          </div>

          <div className="flex items-center gap-3">
            {/* Quick jump to preview on mobile */}
            <button
              type="button"
              onClick={scrollToPreview}
              className="lg:hidden inline-flex items-center gap-1.5 px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-lg transition-colors cursor-pointer"
            >
              Preview <ArrowDown className="w-3.5 h-3.5" />
            </button>

            <SaveStatusIndicator
              status={saveStatus}
              errorMessage={saveErrorMessage}
              onRetry={() => triggerAutoSave(bio, visibilitySettings, contactLinks)}
            />
          </div>
        </div>

        {/* Main Editor 2-Column Grid (60% Editor / 40% Live Preview) */}
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
          {/* Left Column: Form & Toggles (lg:col-span-7) */}
          <div className="lg:col-span-7 flex flex-col gap-6">
            {/* 1. Master Switch */}
            <MasterSwitch
              enabled={enabled}
              slug={slug}
              isProcessing={isProcessingToggle}
              onToggle={handleToggle}
            />

            {/* 2. Public URL Card */}
            <PublicUrlCard
              enabled={enabled}
              publicUrl={publicUrl}
              slug={slug}
            />

            {/* 3. Slug Editor */}
            <SlugEditor
              currentSlug={slug}
              suggestedSlug={suggested_slug}
              isPublished={enabled}
              onSlugChange={handleSlugChange}
              onValidate={handleValidateSlug}
            />

            {/* 4. Bio / Tagline */}
            <BioEditor bio={bio} onChange={setBio} />

            {/* 5. Visibility Controls */}
            <VisibilityToggles
              settings={visibilitySettings}
              isPublicProfileEnabled={enabled}
              onToggle={handleVisibilityToggle}
            />

            {/* 6. Contact Links */}
            <ContactLinksEditor
              visible={visibilitySettings.show_contact_links}
              links={contactLinks}
              onChange={handleContactLinkChange}
            />

            {/* 7. Live Visibility Audit */}
            <VisibilitySummary
              settings={visibilitySettings}
              stats={stats}
              studentName={studentName}
            />

            {/* 8. Shareable Skill Card (Opt-in Downloadable High-Res PNG) */}
            {enabled && livePassportData && (
              <section className="bg-white rounded-2xl p-6 border border-outline-variant/30 shadow-xs flex flex-col gap-5">
                <div className="flex flex-col gap-1">
                  <div className="flex items-center gap-2">
                    <Sparkles className="w-5 h-5 text-[#187A63]" />
                    <h2 className="text-lg font-bold text-[#142B4A]">
                      Shareable Skill Card
                    </h2>
                  </div>
                  <p className="text-xs sm:text-sm text-slate-600">
                    Download a branded image to share on Instagram, LinkedIn, and other social media.
                    Recipients can scan the QR code to verify your skills.
                  </p>
                </div>

                {/* Format Toggle Buttons */}
                <div className="flex items-center p-1 bg-slate-100 rounded-xl gap-1 w-full sm:w-fit">
                  <button
                    type="button"
                    onClick={() => setCardFormat('square')}
                    className={`flex-1 sm:flex-initial px-4 py-2 rounded-lg text-xs font-bold transition-all cursor-pointer ${
                      cardFormat === 'square'
                        ? 'bg-white text-[#142B4A] shadow-xs'
                        : 'text-slate-600 hover:text-slate-900'
                    }`}
                  >
                    Square (1080×1080) — Instagram
                  </button>
                  <button
                    type="button"
                    onClick={() => setCardFormat('landscape')}
                    className={`flex-1 sm:flex-initial px-4 py-2 rounded-lg text-xs font-bold transition-all cursor-pointer ${
                      cardFormat === 'landscape'
                        ? 'bg-white text-[#142B4A] shadow-xs'
                        : 'text-slate-600 hover:text-slate-900'
                    }`}
                  >
                    Landscape (1200×630) — LinkedIn, X
                  </button>
                </div>

                {/* Scaled Live Preview of Card */}
                <div className="w-full">
                  <SkillCardPreview passport={livePassportData} format={cardFormat} />
                </div>

                {/* Download Generator Component */}
                <div className="flex flex-col gap-2 pt-1 border-t border-slate-100">
                  <SkillCardGenerator
                    passport={livePassportData}
                    format={cardFormat}
                    disabled={!enabled}
                  />
                  <p className="text-[11px] text-slate-500">
                    The card is generated on your device. Your data is not sent to any external service.
                  </p>
                </div>
              </section>
            )}
          </div>

          {/* Right Column: Live Preview (lg:col-span-5) */}
          <div id="passport-live-preview-section" className="lg:col-span-5">
            <LivePreview
              enabled={enabled}
              previewData={previewData}
              publicUrl={publicUrl}
            />
          </div>
        </div>
      </div>
    </>
  );
}
