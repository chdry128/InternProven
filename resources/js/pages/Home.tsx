import { useState, useEffect, useRef } from 'react';
import { Head } from '@inertiajs/react';
import PublicLayout from '../layouts/PublicLayout';
import { HeroSection } from '../components/homepage/HeroSection';
import { TrustStrip } from '../components/homepage/TrustStrip';
import { FeaturedPrograms } from '../components/homepage/FeaturedPrograms';
import { HowItWorks } from '../components/homepage/HowItWorks';
import { ProgramCatalog } from '../components/homepage/ProgramCatalog';
import { SampleSkillPassport } from '../components/homepage/SampleSkillPassport';
import { CertificateVerification } from '../components/homepage/CertificateVerification';
import { Footer } from '../components/homepage/Footer';
import type { PublicInternship } from '../types/internship';
import type { PublicSkillPassport } from '../types/skill-passport';

interface DeferredSectionProps {
  children: React.ReactNode;
  fallbackMinHeight?: string;
  rootMargin?: string;
  id?: string;
}

/**
 * Defer rendering heavy below-the-fold homepage sections using IntersectionObserver
 */
export const DeferredSection: React.FC<DeferredSectionProps> = ({
  children,
  fallbackMinHeight = '400px',
  rootMargin = '300px',
  id,
}) => {
  const [isVisible, setIsVisible] = useState(false);
  const ref = useRef<HTMLDivElement>(null);

  useEffect(() => {
    if (typeof window === 'undefined' || !('IntersectionObserver' in window)) {
      setIsVisible(true);
      return;
    }

    const observer = new IntersectionObserver(
      (entries) => {
        const [entry] = entries;
        if (entry.isIntersecting) {
          setIsVisible(true);
          observer.disconnect();
        }
      },
      { rootMargin }
    );

    if (ref.current) {
      observer.observe(ref.current);
    }

    return () => observer.disconnect();
  }, [rootMargin]);

  return (
    <div ref={ref} id={id} style={{ minHeight: isVisible ? undefined : fallbackMinHeight }}>
      {isVisible ? children : null}
    </div>
  );
};

interface HomeProps {
  featuredInternships?: PublicInternship[];
  allInternships?: PublicInternship[];
  categories?: string[];
  featuredPassports?: PublicSkillPassport[];
  hasRealFeaturedPassports?: boolean;
  seo?: {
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

export default function HomePage({
  featuredInternships = [],
  allInternships = [],
  categories = [],
  featuredPassports = [],
  hasRealFeaturedPassports = false,
  seo,
}: HomeProps) {
  const scrollToSection = (sectionId: string) => {
    if (typeof document === 'undefined') return;
    const element = document.getElementById(sectionId);
    if (element) {
      element.scrollIntoView({ behavior: 'smooth' });
    }
  };

  const pageTitle = seo?.title || 'InternProven — Real Experience. Verified Skills.';
  const pageDescription =
    seo?.description ||
    'InternProven helps students gain practical internship experience, complete real-world projects, earn verified certificates and build professional portfolios.';

  return (
    <PublicLayout>
      <Head>
        <title>{pageTitle}</title>
        <meta name="description" content={pageDescription} />
        <link rel="canonical" href={seo?.canonical || (typeof window !== 'undefined' ? window.location.origin : 'https://internproven.in')} />
        <meta property="og:title" content={seo?.ogTitle || pageTitle} />
        <meta property="og:description" content={seo?.ogDescription || pageDescription} />
        <meta property="og:type" content={seo?.ogType || 'website'} />
        <meta property="og:url" content={seo?.ogUrl || (typeof window !== 'undefined' ? window.location.href : 'https://internproven.in')} />
        <meta property="og:image" content={seo?.ogImage || '/og-image.png'} />
        <meta name="twitter:card" content={seo?.twitterCard || 'summary_large_image'} />
        <meta name="twitter:title" content={seo?.twitterTitle || seo?.ogTitle || pageTitle} />
        <meta name="twitter:description" content={seo?.twitterDescription || seo?.ogDescription || pageDescription} />
        <meta name="twitter:image" content={seo?.twitterImage || seo?.ogImage || '/og-image.png'} />
        <script
          type="application/ld+json"
          dangerouslySetInnerHTML={{
            __html: JSON.stringify({
              '@context': 'https://schema.org',
              '@type': 'EducationalOrganization',
              name: 'InternProven',
              url: seo?.canonical || (typeof window !== 'undefined' ? window.location.origin : 'https://internproven.in'),
              logo: seo?.ogImage || 'https://internproven.in/og-image.png',
              description: pageDescription,
              sameAs: ['https://github.com', 'https://linkedin.com'],
            }),
          }}
        />
      </Head>

      <div className="w-full flex flex-col bg-white">
        {/* Section 1: Hero */}
        <HeroSection onBrowseClick={() => scrollToSection('catalog')} />

        {/* Section 2: Trust Strip (Honest & Credible) */}
        <TrustStrip />

        {/* Section 3: Featured Programs (deferred below the fold) */}
        <DeferredSection fallbackMinHeight="400px">
          <FeaturedPrograms internships={featuredInternships} />
        </DeferredSection>

        {/* Section 4: How It Works */}
        <HowItWorks />

        {/* Section 5: Full Curriculum Catalog (deferred below the fold) */}
        <DeferredSection id="catalog" fallbackMinHeight="600px">
          <ProgramCatalog internships={allInternships} categories={categories} />
        </DeferredSection>

        {/* Section 6: Sample Skill Passport Preview (deferred below the fold) */}
        <DeferredSection fallbackMinHeight="500px">
          <SampleSkillPassport
            featuredPassports={featuredPassports}
            hasRealFeaturedPassports={hasRealFeaturedPassports}
          />
        </DeferredSection>

        {/* Section 7: Certificate Verification */}
        <CertificateVerification />

        {/* Section 8: Comprehensive Footer */}
        <Footer onScrollTo={scrollToSection} />
      </div>
    </PublicLayout>
  );
}
