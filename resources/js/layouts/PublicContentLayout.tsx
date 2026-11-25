import React, { ReactNode } from 'react';
import { Head, Link } from '@inertiajs/react';
import PublicLayout from './PublicLayout';
import { ChevronRight, Home } from 'lucide-react';

export interface BreadcrumbItem {
  label: string;
  href?: string;
}

export interface SeoProps {
  title: string;
  description: string;
  canonical?: string;
  ogTitle?: string;
  ogDescription?: string;
  ogType?: string;
  ogUrl?: string;
  ogImage?: string;
  twitterCard?: string;
  twitterTitle?: string;
  twitterDescription?: string;
  twitterImage?: string;
}

export interface PublicContentLayoutProps {
  title: string;
  subtitle?: string;
  badge?: string;
  badgeVariant?: 'primary' | 'neutral' | 'accent';
  breadcrumbs?: BreadcrumbItem[];
  seo?: SeoProps;
  maxWidth?: 'narrow' | 'default' | 'wide';
  lastUpdated?: string;
  children: ReactNode;
}

export const PublicContentLayout: React.FC<PublicContentLayoutProps> = ({
  title,
  subtitle,
  badge,
  badgeVariant = 'primary',
  breadcrumbs,
  seo,
  maxWidth = 'default',
  lastUpdated,
  children,
}) => {
  const widthClasses = {
    narrow: 'max-w-4xl',
    default: 'max-w-5xl',
    wide: 'max-w-6xl',
  }[maxWidth];

  const badgeStyles = {
    primary: 'bg-emerald-50 text-[#187A63] border-emerald-200/80',
    neutral: 'bg-slate-100 text-slate-700 border-slate-200',
    accent: 'bg-amber-50 text-amber-800 border-amber-200/80',
  }[badgeVariant];

  const breadcrumbSchema = breadcrumbs && breadcrumbs.length > 0 ? {
    '@context': 'https://schema.org',
    '@type': 'BreadcrumbList',
    itemListElement: [
      {
        '@type': 'ListItem',
        position: 1,
        name: 'Home',
        item: 'https://internproven.in',
      },
      ...breadcrumbs.map((crumb, idx) => ({
        '@type': 'ListItem',
        position: idx + 2,
        name: crumb.label,
        item: crumb.href
          ? (crumb.href.startsWith('http') ? crumb.href : `https://internproven.in${crumb.href}`)
          : (seo?.canonical || 'https://internproven.in'),
      })),
    ],
  } : null;

  return (
    <PublicLayout>
      {(seo || breadcrumbSchema) && (
        <Head>
          {seo && <title>{seo.title}</title>}
          {seo && <meta head-key="description" name="description" content={seo.description} />}
          {seo?.canonical && <link head-key="canonical" rel="canonical" href={seo.canonical} />}
          {seo && <meta head-key="og:title" property="og:title" content={seo.ogTitle || seo.title} />}
          {seo && <meta head-key="og:description" property="og:description" content={seo.ogDescription || seo.description} />}
          {seo && <meta head-key="og:type" property="og:type" content={seo.ogType || 'website'} />}
          {seo?.ogUrl && <meta head-key="og:url" property="og:url" content={seo.ogUrl} />}
          {seo?.ogImage && <meta head-key="og:image" property="og:image" content={seo.ogImage} />}
          {seo && <meta head-key="twitter:card" name="twitter:card" content={seo.twitterCard || 'summary_large_image'} />}
          {seo && <meta head-key="twitter:title" name="twitter:title" content={seo.twitterTitle || seo.ogTitle || seo.title} />}
          {seo && <meta head-key="twitter:description" name="twitter:description" content={seo.twitterDescription || seo.ogDescription || seo.description} />}
          {seo?.twitterImage && <meta head-key="twitter:image" name="twitter:image" content={seo.twitterImage} />}
          {breadcrumbSchema && (
            <script head-key="ld-json-breadcrumb" type="application/ld+json">
              {JSON.stringify(breadcrumbSchema)}
            </script>
          )}
        </Head>
      )}

      {/* Page Header / Hero Band */}
      <section className="bg-white border-b border-slate-200/80 pt-8 pb-10 sm:pt-12 sm:pb-14">
        <div className={`${widthClasses} mx-auto px-4 sm:px-6 lg:px-8`}>
          {/* Breadcrumbs */}
          {breadcrumbs && breadcrumbs.length > 0 && (
            <nav aria-label="Breadcrumb" className="mb-4 flex items-center gap-1.5 text-xs text-slate-500 font-medium flex-wrap">
              <Link href="/" className="inline-flex items-center gap-1 hover:text-[#187A63] transition-colors">
                <Home className="w-3.5 h-3.5" />
                <span>Home</span>
              </Link>
              {breadcrumbs.map((crumb, idx) => (
                <React.Fragment key={idx}>
                  <ChevronRight className="w-3 h-3 text-slate-400 shrink-0" />
                  {crumb.href ? (
                    <Link href={crumb.href} className="hover:text-[#187A63] transition-colors">
                      {crumb.label}
                    </Link>
                  ) : (
                    <span className="text-slate-800 font-semibold" aria-current="page">
                      {crumb.label}
                    </span>
                  )}
                </React.Fragment>
              ))}
            </nav>
          )}

          {/* Badge */}
          {badge && (
            <div className="mb-3">
              <span className={`inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold border ${badgeStyles}`}>
                {badge}
              </span>
            </div>
          )}

          {/* Primary Heading */}
          <h1 className="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#142B4A] tracking-tight text-balance">
            {title}
          </h1>

          {/* Subtitle */}
          {subtitle && (
            <p className="mt-3.5 text-base sm:text-lg text-slate-600 leading-relaxed max-w-3xl">
              {subtitle}
            </p>
          )}

          {lastUpdated && (
            <p className="mt-3 text-xs text-slate-400 font-medium">
              Last updated: {lastUpdated}
            </p>
          )}
        </div>
      </section>

      {/* Main Content Area */}
      <div className="flex-1 py-10 sm:py-14 bg-[#F8F9FA]">
        <div className={`${widthClasses} mx-auto px-4 sm:px-6 lg:px-8`}>
          <article className="prose prose-slate max-w-none prose-headings:text-[#142B4A] prose-headings:font-bold prose-p:text-slate-700 prose-p:leading-relaxed prose-li:text-slate-700 prose-strong:text-slate-900 prose-strong:font-semibold">
            {children}
          </article>
        </div>
      </div>
    </PublicLayout>
  );
};

export default PublicContentLayout;
