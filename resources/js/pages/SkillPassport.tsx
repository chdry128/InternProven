import { Head, Link } from '@inertiajs/react';
import PublicLayout from '../layouts/PublicLayout';
import { PassportHero } from '../components/skill-passport/PassportHero';
import { PassportSkills } from '../components/skill-passport/PassportSkills';
import { PassportCertificates } from '../components/skill-passport/PassportCertificates';
import { PassportProjects } from '../components/skill-passport/PassportProjects';
import { PassportEducation } from '../components/skill-passport/PassportEducation';
import { PassportFooter } from '../components/skill-passport/PassportFooter';
import type { PublicSkillPassport } from '../types/skill-passport';
import { ArrowRight } from 'lucide-react';

export interface SkillPassportPageProps {
  passport: PublicSkillPassport;
  seo: {
    title: string;
    description: string;
    ogTitle: string;
    ogDescription: string;
    ogType: string;
    ogUrl: string;
    ogImage?: string;
    canonical: string;
    twitterCard?: string;
    twitterTitle?: string;
    twitterDescription?: string;
    twitterImage?: string;
  };
}

export default function SkillPassportPage({ passport, seo }: SkillPassportPageProps) {
  // Build JSON-LD structured data respecting privacy toggles
  const jsonLdPerson: Record<string, any> = {
    '@context': 'https://schema.org',
    '@type': 'Person',
    name: passport.display_name,
    url: passport.verification_url,
  };

  if (passport.bio) {
    jsonLdPerson.description = passport.bio;
  }

  if (passport.skills && passport.skills.length > 0) {
    jsonLdPerson.knowsAbout = passport.skills.map((s) => s.name);
  }

  if (passport.certificates && passport.certificates.length > 0) {
    jsonLdPerson.hasCredential = passport.certificates.map((c) => ({
      '@type': 'EducationalOccupationalCredential',
      identifier: c.credential_id,
      name: c.program_title,
      url: c.verification_url,
    }));
  }

  if (passport.education?.institution) {
    jsonLdPerson.affiliation = {
      '@type': 'EducationalOrganization',
      name: passport.education.institution,
    };
  }

  const hasSkills = Boolean(passport.skills && passport.skills.length > 0);
  const hasCertificates = Boolean(passport.certificates && passport.certificates.length > 0);

  return (
    <PublicLayout>
      <Head>
        <title>{seo?.title || `${passport.display_name} — InternProven Skill Passport`}</title>
        <meta
          head-key="description"
          name="description"
          content={
            seo?.description ||
            `View verified skills, portfolio projects, and earned certificates for ${passport.display_name} on InternProven.`
          }
        />
        <link head-key="canonical" rel="canonical" href={seo?.canonical || (typeof window !== 'undefined' ? window.location.href : `https://internproven.in/student/${passport.slug}`)} />
        <meta head-key="og:title" property="og:title" content={seo?.ogTitle || `${passport.display_name} — Skill Passport`} />
        <meta head-key="og:description" property="og:description" content={seo?.ogDescription || seo?.description || `View verified skills, portfolio projects, and earned certificates for ${passport.display_name} on InternProven.`} />
        <meta head-key="og:type" property="og:type" content={seo?.ogType || 'profile'} />
        <meta head-key="og:url" property="og:url" content={seo?.ogUrl || (typeof window !== 'undefined' ? window.location.href : `https://internproven.in/student/${passport.slug}`)} />
        <meta head-key="og:image" property="og:image" content={seo?.ogImage || '/og-image.png'} />
        <meta head-key="twitter:card" name="twitter:card" content={seo?.twitterCard || 'summary_large_image'} />
        <meta head-key="twitter:title" name="twitter:title" content={seo?.twitterTitle || seo?.ogTitle || `${passport.display_name} — Skill Passport`} />
        <meta head-key="twitter:description" name="twitter:description" content={seo?.twitterDescription || seo?.ogDescription || seo?.description || `View verified skills, portfolio projects, and earned certificates for ${passport.display_name} on InternProven.`} />
        <meta head-key="twitter:image" name="twitter:image" content={seo?.twitterImage || seo?.ogImage || '/og-image.png'} />
        <script
          head-key="ld-json"
          type="application/ld+json"
          dangerouslySetInnerHTML={{ __html: JSON.stringify(jsonLdPerson) }}
        />
      </Head>

      <div className="bg-[#F5F7FA] min-h-[calc(100vh-4rem)] py-8 sm:py-12 px-4 sm:px-6 lg:px-8">
        <div className="max-w-4xl mx-auto flex flex-col gap-8">
          {/* Top Navigation Strip */}
          <div className="flex items-center justify-between text-xs sm:text-sm">
            <Link
              href="/"
              className="inline-flex items-center gap-1.5 font-semibold text-slate-600 hover:text-[#142B4A] transition-colors"
            >
              <span>←</span> Back to InternProven
            </Link>

            <Link
              href="/verify/PW-2026-BIZ-89421"
              className="inline-flex items-center gap-1 font-semibold text-[#187A63] hover:text-[#13614F] hover:underline"
            >
              Verify a Certificate <ArrowRight className="w-3.5 h-3.5" />
            </Link>
          </div>

          {/* 1. Hero Card (always rendered) */}
          <PassportHero
            displayName={passport.display_name}
            bio={passport.bio}
            avatarUrl={passport.avatar_url}
            stats={passport.stats}
            contactLinks={passport.contact_links}
          />

          {/* 2. Skills and Certificates Section (only if at least one exists) */}
          {(hasSkills || hasCertificates) && (
            <div
              className={`grid grid-cols-1 ${
                hasSkills && hasCertificates ? 'md:grid-cols-2' : ''
              } gap-6 items-start`}
            >
              {hasSkills && <PassportSkills skills={passport.skills} />}
              {hasCertificates && (
                <PassportCertificates certificates={passport.certificates} />
              )}
            </div>
          )}

          {/* 3. Portfolio Projects (only if opted in and exists) */}
          <PassportProjects projects={passport.projects} />

          {/* 4. Education Background (only if opted in and exists) */}
          <PassportEducation education={passport.education} />

          {/* 5. Footer */}
          <PassportFooter />
        </div>
      </div>
    </PublicLayout>
  );
}
