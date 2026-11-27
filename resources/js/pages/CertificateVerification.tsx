import React, { useState, useRef } from 'react';
import { Head, Link, router } from '@inertiajs/react';
import PublicLayout from '../layouts/PublicLayout';
import CertificatePreviewCard from '../components/certificates/CertificatePreviewCard';
import type { CertificateSettingsData } from '../types/certificate';
import { QRCodeSVG } from 'qrcode.react';
import {
  ShieldCheck,
  AlertTriangle,
  XCircle,
  Copy,
  Check,
  Search,
  ExternalLink,
  Calendar,
  Clock,
  Award,
  Building,
  User,
  HelpCircle,
  ArrowRight,
} from 'lucide-react';

export interface CertificateData {
  credential_id: string;
  student_name: string;
  program_name: string;
  program_category: string;
  issue_date: string;
  completion_status: string;
  skills_verified: string[];
  instructor_name?: string;
  instructor_title?: string;
  total_hours?: number;
  issuer: {
    name: string;
    description: string;
    website: string;
  };
  verification_url: string;
}

export interface CertificateVerificationProps {
  status: 'valid' | 'not_found' | 'invalid_format' | 'revoked' | 'prompt';
  credentialId: string;
  certificate?: CertificateData;
  certificateSettings?: CertificateSettingsData;
  verificationUrl?: string;
  verificationDate?: string;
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

export default function CertificateVerification({
  status = 'valid',
  credentialId,
  certificate,
  certificateSettings,
  verificationUrl,
  verificationDate,
  seo,
}: CertificateVerificationProps) {
  const [copiedKey, setCopiedKey] = useState<string | null>(null);
  const [toastMessage, setToastMessage] = useState<string | null>(null);
  const [lookupId, setLookupId] = useState('');
  const [lookupError, setLookupError] = useState('');
  const lookupInputRef = useRef<HTMLInputElement>(null);

  const effectiveVerificationUrl =
    verificationUrl ||
    certificate?.verification_url ||
    (typeof window !== 'undefined' ? window.location.href : `https://internproven.in/verify/${credentialId}`);

  const handleCopy = async (text: string, label: string, key: string) => {
    try {
      if (navigator?.clipboard?.writeText) {
        await navigator.clipboard.writeText(text);
      } else {
        const textarea = document.createElement('textarea');
        textarea.value = text;
        textarea.style.position = 'fixed';
        textarea.style.opacity = '0';
        document.body.appendChild(textarea);
        textarea.select();
        document.execCommand('copy');
        document.body.removeChild(textarea);
      }
      setCopiedKey(key);
      setToastMessage(`${label} copied to clipboard!`);
      setTimeout(() => {
        setCopiedKey(null);
        setToastMessage(null);
      }, 2000);
    } catch {
      setToastMessage('Failed to copy to clipboard.');
      setTimeout(() => setToastMessage(null), 2000);
    }
  };

  const scrollToVerifyForm = () => {
    const el = document.getElementById('verify-another-section');
    if (el) {
      el.scrollIntoView({ behavior: 'smooth' });
      setTimeout(() => {
        lookupInputRef.current?.focus();
      }, 400);
    }
  };

  const handleLookupSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    const clean = lookupId.trim();
    if (!clean) {
      setLookupError('Please enter a credential ID.');
      return;
    }
    setLookupError('');
    router.visit(`/verify/${encodeURIComponent(clean)}`);
  };

  const formattedVerificationTime = verificationDate
    ? new Date(verificationDate).toLocaleString('en-US', {
        dateStyle: 'long',
        timeStyle: 'short',
      })
    : new Date().toLocaleString('en-US', {
        dateStyle: 'long',
        timeStyle: 'short',
      });

  // JSON-LD structured data for EducationalOccupationalCredential
  const structuredData =
    status === 'valid' && certificate
      ? {
          '@context': 'https://schema.org',
          '@type': 'EducationalOccupationalCredential',
          identifier: certificate.credential_id,
          name: `${certificate.program_name} Certificate`,
          description: `This certificate verifies that ${certificate.student_name} completed the ${certificate.program_name} program at InternProven.`,
          credentialCategory: 'Internship Completion',
          dateCreated: certificate.issue_date,
          recognizedBy: {
            '@type': 'Organization',
            name: 'InternProven',
            url: certificate.issuer?.website || 'https://internproven.in',
          },
          hasCredential: {
            '@type': 'EducationalOccupationalCredential',
            identifier: certificate.credential_id,
            url: effectiveVerificationUrl,
          },
        }
      : null;

  return (
    <PublicLayout>
      <Head>
        <title>{seo?.title || 'Certificate Verification — InternProven'}</title>
        <meta
          head-key="description"
          name="description"
          content={
            seo?.description ||
            'Verify the authenticity of an official InternProven internship certificate.'
          }
        />
        <link head-key="canonical" rel="canonical" href={seo?.canonical || (typeof window !== 'undefined' ? window.location.href : `https://internproven.in/verify/${credentialId}`)} />
        <meta head-key="og:title" property="og:title" content={seo?.ogTitle || 'Certificate Verification — InternProven'} />
        <meta
          head-key="og:description"
          property="og:description"
          content={
            seo?.ogDescription ||
            'Verify the authenticity of an official InternProven internship certificate.'
          }
        />
        <meta head-key="og:type" property="og:type" content={seo?.ogType || 'website'} />
        <meta head-key="og:url" property="og:url" content={seo?.ogUrl || (typeof window !== 'undefined' ? window.location.href : `https://internproven.in/verify/${credentialId}`)} />
        <meta head-key="og:image" property="og:image" content={seo?.ogImage || '/og-image.png'} />
        <meta head-key="twitter:card" name="twitter:card" content={seo?.twitterCard || 'summary_large_image'} />
        <meta head-key="twitter:title" name="twitter:title" content={seo?.twitterTitle || seo?.ogTitle || seo?.title || 'Certificate Verification — InternProven'} />
        <meta head-key="twitter:description" name="twitter:description" content={seo?.twitterDescription || seo?.ogDescription || seo?.description || 'Verify the authenticity of an official InternProven internship certificate.'} />
        <meta head-key="twitter:image" name="twitter:image" content={seo?.twitterImage || seo?.ogImage || '/og-image.png'} />
        {structuredData && (
          <script
            head-key="ld-json"
            type="application/ld+json"
            dangerouslySetInnerHTML={{ __html: JSON.stringify(structuredData) }}
          />
        )}
      </Head>

      {/* Accessible Live Region Toast */}
      {toastMessage && (
        <div
          role="status"
          aria-live="polite"
          className="fixed bottom-6 right-6 z-50 flex items-center gap-2 bg-[#142B4A] text-white text-sm font-medium px-4 py-3 rounded-xl shadow-lg border border-slate-700 animate-in fade-in slide-in-from-bottom-2 duration-200"
        >
          <Check className="w-4 h-4 text-emerald-400 shrink-0" />
          <span>{toastMessage}</span>
        </div>
      )}

      <div className="bg-[#F5F7FA] min-h-[calc(100vh-4rem)] py-8 sm:py-12 px-4 sm:px-6 lg:px-8">
        <div className="max-w-4xl mx-auto flex flex-col gap-8">
          {/* Quick Header Nav Bar */}
          <div className="flex items-center justify-between">
            <Link
              href="/"
              className="inline-flex items-center gap-2 text-sm font-semibold text-slate-600 hover:text-[#142B4A] transition-colors"
            >
              <span className="text-base">←</span> Back to InternProven
            </Link>

            <button
              type="button"
              onClick={scrollToVerifyForm}
              className="inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-[#187A63] hover:text-[#13614F] hover:underline"
            >
              Verify another certificate <ArrowRight className="w-3.5 h-3.5" />
            </button>
          </div>

          {/* Outcome 0: PROMPT / LOOKUP MODE */}
          {status === 'prompt' && (
            <div className="bg-white rounded-3xl shadow-sm border border-slate-200/90 p-8 sm:p-12 text-center flex flex-col items-center">
              <div className="w-16 h-16 rounded-2xl bg-emerald-50 text-[#187A63] flex items-center justify-center mb-5 border border-emerald-200/60 shadow-xs">
                <ShieldCheck className="w-8 h-8" />
              </div>

              <span className="text-xs font-bold tracking-wider uppercase text-[#187A63] bg-emerald-100/60 px-3 py-1 rounded-full mb-3">
                Official Credential Registry
              </span>

              <h1 className="text-2xl sm:text-3xl font-extrabold text-[#142B4A] tracking-tight">
                Verify an InternProven Certificate
              </h1>

              <p className="text-sm sm:text-base text-slate-600 max-w-xl mt-3 leading-relaxed">
                Enter any InternProven Credential ID to immediately inspect its authentic registry entry, verified milestones, completion date, and evaluator sign-off.
              </p>

              <div className="mt-8 w-full max-w-md">
                <form onSubmit={handleLookupSubmit} className="space-y-3">
                  <div className="flex flex-col sm:flex-row gap-2">
                    <label htmlFor="verify-prompt-credential-id" className="sr-only">
                      Certificate Credential ID
                    </label>
                    <input
                      id="verify-prompt-credential-id"
                      ref={lookupInputRef}
                      type="text"
                      value={lookupId}
                      onChange={(e) => {
                        setLookupId(e.target.value);
                        if (lookupError) setLookupError('');
                      }}
                      placeholder="e.g. IP-2026-BIZ-89421"
                      aria-label="Enter certificate credential ID to verify"
                      className="flex-1 px-4 py-3 rounded-xl border border-slate-300 font-mono text-sm uppercase placeholder:normal-case placeholder:font-sans focus:border-[#187A63] focus:ring-2 focus:ring-[#187A63]/20 focus:outline-none"
                    />
                    <button
                      type="submit"
                      className="px-6 py-3 bg-[#187A63] hover:bg-[#13614F] text-white rounded-xl font-bold text-sm shadow-xs transition-colors shrink-0 cursor-pointer"
                    >
                      Verify Now
                    </button>
                  </div>
                  {lookupError && (
                    <p className="text-xs text-rose-600 font-semibold">{lookupError}</p>
                  )}
                </form>
              </div>

              <p className="text-xs text-slate-400 mt-6">
                Public service · No account or login required · Immutable records
              </p>
            </div>
          )}

          {/* Outcome 1: VALID CERTIFICATE */}
          {status === 'valid' && certificate && (
            <div className="bg-white rounded-3xl shadow-sm border border-slate-200/90 overflow-hidden">
              {/* Official Verified Banner */}
              <div className="bg-gradient-to-r from-emerald-600 to-[#187A63] text-white px-6 sm:px-8 py-4 sm:py-5 flex flex-wrap items-center justify-between gap-3">
                <div className="flex items-center gap-3">
                  <div className="w-9 h-9 rounded-full bg-white/20 flex items-center justify-center shrink-0">
                    <ShieldCheck className="w-5 h-5 text-white" />
                  </div>
                  <div>
                    <span className="text-xs font-bold tracking-wider uppercase opacity-90 block">
                      Official InternProven Registry
                    </span>
                    <span className="text-base sm:text-lg font-bold flex items-center gap-1.5">
                      ✓ VERIFIED AUTHENTIC CREDENTIAL
                    </span>
                  </div>
                </div>

                <div className="text-xs sm:text-right font-medium opacity-90">
                  Record Status: <span className="font-bold underline decoration-white/40">Active & Good Standing</span>
                </div>
              </div>

              {/* Main Content Area */}
              <div className="p-6 sm:p-10 flex flex-col gap-8">
                {/* Official Certificate Visual Preview */}
                <div className="rounded-2xl overflow-hidden border border-slate-200/90 shadow-md">
                  <CertificatePreviewCard
                    studentName={certificate.student_name}
                    programTitle={certificate.program_name}
                    totalHours={certificate.total_hours || 40}
                    issuedDate={certificate.issue_date}
                    credentialId={certificate.credential_id}
                    verificationUrl={effectiveVerificationUrl}
                    signatoryName={certificate.instructor_name}
                    signatoryDesignation={certificate.instructor_title}
                    settings={certificateSettings}
                  />
                </div>

                {/* Certificate Title & Summary */}
                <div className="border-b border-slate-100 pb-6">
                  <span className="text-xs font-bold uppercase tracking-wider text-[#187A63]">
                    Certificate of Completion
                  </span>
                  <h1 className="text-2xl sm:text-3xl font-extrabold text-[#142B4A] mt-1 tracking-tight">
                    {certificate.program_name}
                  </h1>
                  <p className="text-sm text-slate-500 mt-1.5 max-w-2xl leading-relaxed">
                    This document verifies that the student named below has successfully submitted, defended, and completed all required practical milestone tasks in accordance with InternProven curriculum standards.
                  </p>
                </div>

                {/* Two-Column Core Layout (Mobile: Single Column, Tablet/Desktop: 2 Columns) */}
                <div className="grid grid-cols-1 md:grid-cols-12 gap-8 items-start">
                  {/* Left Column: QR Code & Verification URL Card (md:col-span-4) */}
                  <div className="md:col-span-5 flex flex-col items-center bg-slate-50 border border-slate-200/80 rounded-2xl p-6 text-center">
                    <div className="bg-white p-3.5 rounded-2xl shadow-xs border border-slate-200/70 inline-block">
                      <QRCodeSVG
                        value={effectiveVerificationUrl}
                        size={180}
                        level="M"
                        includeMargin={false}
                        aria-label={`QR code for verification of credential ${certificate.credential_id}`}
                      />
                    </div>

                    <div className="mt-4 flex flex-col items-center">
                      <span className="text-xs font-bold text-[#142B4A] uppercase tracking-wider flex items-center justify-center gap-1">
                        <Award className="w-3.5 h-3.5 text-[#187A63]" /> Scan to Authenticate
                      </span>
                      <p className="text-xs text-slate-500 mt-1 max-w-[220px]">
                        Scan this QR code with any smartphone camera to inspect this live registry record.
                      </p>
                    </div>

                    <div className="w-full mt-5 pt-4 border-t border-slate-200/60 flex flex-col gap-2">
                      <label htmlFor="verify-direct-url" className="text-[11px] font-semibold text-slate-500 text-left">
                        Direct Verification Link:
                      </label>
                      <div className="flex items-center gap-2">
                        <input
                          id="verify-direct-url"
                          type="text"
                          readOnly
                          value={effectiveVerificationUrl}
                          aria-label="Direct certificate verification link"
                          className="text-xs bg-white border border-slate-200 rounded-lg px-2.5 py-2 text-slate-600 flex-1 truncate select-all focus:outline-hidden"
                        />
                        <button
                          type="button"
                          onClick={() => handleCopy(effectiveVerificationUrl, 'Verification URL', 'url')}
                          className="px-3 py-2 bg-[#142B4A] hover:bg-[#0F2038] text-white text-xs font-semibold rounded-lg shrink-0 flex items-center gap-1.5 transition-colors cursor-pointer"
                          title="Copy verification link"
                        >
                          {copiedKey === 'url' ? (
                            <>
                              <Check className="w-3.5 h-3.5 text-emerald-300" /> Copied
                            </>
                          ) : (
                            <>
                              <Copy className="w-3.5 h-3.5" /> Copy
                            </>
                          )}
                        </button>
                      </div>
                    </div>
                  </div>

                  {/* Right Column: Credential Details Ledger (md:col-span-7) */}
                  <div className="md:col-span-7 flex flex-col gap-5">
                    {/* Student Name */}
                    <div className="bg-slate-50/70 rounded-2xl p-4 border border-slate-200/60">
                      <div className="text-xs font-semibold text-slate-500 flex items-center gap-1.5 uppercase tracking-wide">
                        <User className="w-3.5 h-3.5 text-[#187A63]" /> Recipient Student
                      </div>
                      <div className="text-xl sm:text-2xl font-black text-[#142B4A] mt-1">
                        {certificate.student_name}
                      </div>
                    </div>

                    {/* Meta Fields Table */}
                    <div className="divide-y divide-slate-100 text-sm">
                      {/* Program Discipline */}
                      <div className="py-2.5 flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                        <span className="text-slate-500 font-medium">Program Track / Category:</span>
                        <span className="font-semibold text-slate-800">{certificate.program_category}</span>
                      </div>

                      {/* Credential ID with Copy */}
                      <div className="py-2.5 flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                        <span className="text-slate-500 font-medium">Credential Identifier:</span>
                        <div className="inline-flex items-center gap-2">
                          <code className="font-mono text-xs font-bold text-[#142B4A] bg-slate-100 px-2.5 py-1 rounded-md border border-slate-200/70">
                            {certificate.credential_id}
                          </code>
                          <button
                            type="button"
                            onClick={() => handleCopy(certificate.credential_id, 'Credential ID', 'cred_id')}
                            className="p-1.5 text-slate-500 hover:text-[#142B4A] rounded-md hover:bg-slate-100 transition-colors cursor-pointer"
                            title="Copy Credential ID"
                            aria-label="Copy Credential ID"
                          >
                            {copiedKey === 'cred_id' ? (
                              <Check className="w-3.5 h-3.5 text-emerald-600" />
                            ) : (
                              <Copy className="w-3.5 h-3.5" />
                            )}
                          </button>
                        </div>
                      </div>

                      {/* Issue Date */}
                      <div className="py-2.5 flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                        <span className="text-slate-500 font-medium flex items-center gap-1.5">
                          <Calendar className="w-3.5 h-3.5 text-slate-400" /> Issue Date:
                        </span>
                        <span className="font-semibold text-slate-800">{certificate.issue_date}</span>
                      </div>

                      {/* Completion Status */}
                      <div className="py-2.5 flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                        <span className="text-slate-500 font-medium">Completion Status:</span>
                        <span className="inline-flex items-center gap-1 text-xs font-bold text-emerald-800 bg-emerald-100/80 px-2.5 py-0.5 rounded-full w-fit">
                          <Check className="w-3 h-3 text-emerald-600" /> {certificate.completion_status}
                        </span>
                      </div>

                      {/* Practical Hours */}
                      {certificate.total_hours && (
                        <div className="py-2.5 flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                          <span className="text-slate-500 font-medium flex items-center gap-1.5">
                            <Clock className="w-3.5 h-3.5 text-slate-400" /> Verified Practical Hours:
                          </span>
                          <span className="font-semibold text-slate-800">
                            {certificate.total_hours} Hours Completed
                          </span>
                        </div>
                      )}

                      {/* Signatory / Instructor */}
                      {certificate.instructor_name && (
                        <div className="py-2.5 flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                          <span className="text-slate-500 font-medium">Verified By:</span>
                          <span className="font-medium text-slate-800 text-right">
                            <span className="font-semibold">{certificate.instructor_name}</span>
                            {certificate.instructor_title && (
                              <span className="text-slate-500 text-xs block">
                                {certificate.instructor_title}
                              </span>
                            )}
                          </span>
                        </div>
                      )}
                    </div>
                  </div>
                </div>

                {/* Skills Verified Block */}
                {certificate.skills_verified && certificate.skills_verified.length > 0 && (
                  <div className="bg-slate-50/60 rounded-2xl p-6 border border-slate-200/70 flex flex-col gap-3">
                    <div className="flex items-center justify-between">
                      <span className="text-xs font-bold uppercase tracking-wider text-[#142B4A] flex items-center gap-1.5">
                        <Award className="w-4 h-4 text-[#187A63]" /> Demonstrated & Evaluated Competencies
                      </span>
                      <span className="text-xs text-slate-500">
                        {certificate.skills_verified.length} skills verified
                      </span>
                    </div>

                    <div className="flex flex-wrap gap-2 pt-1">
                      {certificate.skills_verified.map((skill, idx) => (
                        <span
                          key={idx}
                          className="inline-flex items-center gap-1.5 text-xs font-medium text-slate-700 bg-white border border-slate-200 px-3 py-1.5 rounded-xl shadow-2xs hover:border-[#187A63]/50 transition-colors"
                        >
                          <span className="w-1.5 h-1.5 rounded-full bg-[#187A63]" />
                          {skill}
                        </span>
                      ))}
                    </div>
                  </div>
                )}

                {/* Issuer Information & Verification Authority */}
                <div className="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-slate-100">
                  <div className="flex items-start gap-3">
                    <div className="w-8 h-8 rounded-lg bg-[#142B4A]/10 text-[#142B4A] flex items-center justify-center shrink-0 mt-0.5">
                      <Building className="w-4 h-4" />
                    </div>
                    <div>
                      <div className="text-xs font-bold text-slate-900">
                        {certificate.issuer?.name || 'InternProven Registry'}
                      </div>
                      <p className="text-xs text-slate-500 leading-relaxed mt-0.5">
                        {certificate.issuer?.description ||
                          'Real Experience. Verified Skills.'}
                      </p>
                      <a
                        href={certificate.issuer?.website || '/'}
                        className="inline-flex items-center gap-1 text-[11px] font-semibold text-[#187A63] hover:underline mt-1"
                      >
                        Visit platform <ExternalLink className="w-2.5 h-2.5" />
                      </a>
                    </div>
                  </div>

                  <div className="flex items-start gap-3">
                    <div className="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0 mt-0.5">
                      <ShieldCheck className="w-4 h-4" />
                    </div>
                    <div>
                      <div className="text-xs font-bold text-slate-900">Cryptographic Integrity</div>
                      <p className="text-xs text-slate-500 leading-relaxed mt-0.5">
                        Verified against InternProven centralized ledger on {formattedVerificationTime}. Immutable public verification.
                      </p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          )}

          {/* Outcome 2: NOT FOUND */}
          {status === 'not_found' && (
            <div className="bg-white rounded-3xl shadow-sm border border-slate-200 p-8 sm:p-12 text-center flex flex-col items-center">
              <div className="w-16 h-16 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center mb-5 border border-amber-200/60">
                <AlertTriangle className="w-8 h-8" />
              </div>

              <span className="text-xs font-bold tracking-wider uppercase text-amber-700 bg-amber-100/60 px-3 py-1 rounded-full mb-3">
                Registry Notice
              </span>

              <h1 className="text-2xl sm:text-3xl font-extrabold text-[#142B4A] tracking-tight">
                We Couldn't Find This Certificate
              </h1>

              <p className="text-sm sm:text-base text-slate-600 max-w-lg mt-3 leading-relaxed">
                The identifier <code className="font-mono font-bold text-slate-900 bg-slate-100 px-2 py-0.5 rounded">{credentialId}</code> does not match any certificate in our official registry.
              </p>

              <div className="w-full max-w-md bg-slate-50 rounded-2xl p-5 my-6 text-left border border-slate-200/80">
                <span className="text-xs font-bold text-slate-700 uppercase tracking-wider block mb-2">
                  Possible reasons:
                </span>
                <ul className="text-xs sm:text-sm text-slate-600 space-y-2 list-disc list-inside">
                  <li>The credential ID was typed incorrectly (e.g. character typo).</li>
                  <li>The student has not yet completed all milestone evaluations.</li>
                  <li>The certificate was archived or superseded.</li>
                </ul>
              </div>

              <div className="flex flex-wrap items-center justify-center gap-3">
                <button
                  type="button"
                  onClick={scrollToVerifyForm}
                  className="px-5 py-2.5 bg-[#142B4A] hover:bg-[#0F2038] text-white rounded-xl text-sm font-semibold transition-colors cursor-pointer"
                >
                  Verify Another Certificate
                </button>
                <a
                  href="mailto:support@internproven.in?subject=Certificate%20Verification%20Inquiry"
                  className="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-800 rounded-xl text-sm font-semibold transition-colors"
                >
                  Contact Support
                </a>
                <Link
                  href="/internships"
                  className="px-5 py-2.5 text-[#187A63] hover:text-[#13614F] text-sm font-semibold hover:underline"
                >
                  Explore Valid Programs →
                </Link>
              </div>
            </div>
          )}

          {/* Outcome 3: INVALID FORMAT */}
          {status === 'invalid_format' && (
            <div className="bg-white rounded-3xl shadow-sm border border-slate-200 p-8 sm:p-12 text-center flex flex-col items-center">
              <div className="w-16 h-16 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center mb-5 border border-amber-200/60">
                <HelpCircle className="w-8 h-8" />
              </div>

              <span className="text-xs font-bold tracking-wider uppercase text-amber-700 bg-amber-100/60 px-3 py-1 rounded-full mb-3">
                Malformed Identifier
              </span>

              <h1 className="text-2xl sm:text-3xl font-extrabold text-[#142B4A] tracking-tight">
                Invalid Certificate ID Format
              </h1>

              <p className="text-sm sm:text-base text-slate-600 max-w-lg mt-3 leading-relaxed">
                The identifier <code className="font-mono font-bold text-slate-900 bg-slate-100 px-2 py-0.5 rounded">{credentialId}</code> does not match the InternProven certificate formatting standard.
              </p>

              <div className="w-full max-w-md bg-slate-50 rounded-2xl p-5 my-6 text-left border border-slate-200/80">
                <span className="text-xs font-bold text-slate-700 uppercase tracking-wider block mb-2">
                  Expected Format Standard:
                </span>
                <p className="text-xs text-slate-600 mb-2">
                  InternProven credential identifiers follow the standard format:
                </p>
                <div className="flex flex-col gap-1.5 font-mono text-xs">
                  <div className="bg-white border border-slate-200 px-3 py-1.5 rounded-lg text-[#142B4A] font-bold">
                    IP-2026-BIZ-89421
                  </div>
                  <div className="bg-white border border-slate-200 px-3 py-1.5 rounded-lg text-slate-600">
                    PW-2026-WEB-01234
                  </div>
                </div>
              </div>

              <div className="flex flex-wrap items-center justify-center gap-3">
                <button
                  type="button"
                  onClick={scrollToVerifyForm}
                  className="px-5 py-2.5 bg-[#142B4A] hover:bg-[#0F2038] text-white rounded-xl text-sm font-semibold transition-colors cursor-pointer"
                >
                  Try Again With Form Below
                </button>
                <Link
                  href="/"
                  className="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-800 rounded-xl text-sm font-semibold transition-colors"
                >
                  Return to Home
                </Link>
              </div>
            </div>
          )}

          {/* Outcome 4: REVOKED CERTIFICATE */}
          {status === 'revoked' && (
            <div className="bg-white rounded-3xl shadow-sm border border-rose-200 p-8 sm:p-12 text-center flex flex-col items-center">
              <div className="w-16 h-16 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center mb-5 border border-rose-200/60">
                <XCircle className="w-8 h-8" />
              </div>

              <span className="text-xs font-bold tracking-wider uppercase text-rose-700 bg-rose-100 px-3 py-1 rounded-full mb-3">
                Revocation Notice
              </span>

              <h1 className="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                This Certificate Has Been Revoked
              </h1>

              <div className="w-full max-w-md bg-rose-50/50 rounded-2xl p-6 my-6 text-left border border-rose-200/80">
                <div className="space-y-2.5 text-xs sm:text-sm">
                  <div className="flex justify-between">
                    <span className="text-slate-500">Certificate ID:</span>
                    <span className="font-mono font-bold text-slate-900">{credentialId}</span>
                  </div>
                  {certificate && (
                    <>
                      <div className="flex justify-between">
                        <span className="text-slate-500">Originally Issued To:</span>
                        <span className="font-semibold text-slate-900">{certificate.student_name}</span>
                      </div>
                      <div className="flex justify-between">
                        <span className="text-slate-500">Program:</span>
                        <span className="font-semibold text-slate-900">{certificate.program_name}</span>
                      </div>
                      <div className="flex justify-between">
                        <span className="text-slate-500">Original Issue Date:</span>
                        <span className="text-slate-700">{certificate.issue_date}</span>
                      </div>
                    </>
                  )}
                </div>

                <div className="mt-4 pt-3 border-t border-rose-200/70 text-xs text-rose-800 font-medium">
                  This certificate is no longer valid and has been withdrawn from good standing in our registry.
                </div>
              </div>

              <div className="flex flex-wrap items-center justify-center gap-3">
                <a
                  href="mailto:support@internproven.in?subject=Revoked%20Certificate%20Inquiry"
                  className="px-5 py-2.5 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-sm font-semibold transition-colors"
                >
                  Contact Support Regarding Revocation
                </a>
                <button
                  type="button"
                  onClick={scrollToVerifyForm}
                  className="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-800 rounded-xl text-sm font-semibold transition-colors cursor-pointer"
                >
                  Verify Another Certificate
                </button>
              </div>
            </div>
          )}

          {/* Section 1.6: "Verify Another Certificate" Form Card */}
          <div
            id="verify-another-section"
            className="bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-slate-200/90"
          >
            <div className="max-w-xl mx-auto text-center flex flex-col items-center">
              <div className="w-10 h-10 rounded-xl bg-[#142B4A]/10 text-[#142B4A] flex items-center justify-center mb-3">
                <Search className="w-5 h-5" />
              </div>

              <h2 className="text-lg sm:text-xl font-bold text-[#142B4A]">
                Verify Another Certificate
              </h2>
              <p className="text-xs sm:text-sm text-slate-500 mt-1">
                Enter any official InternProven Credential ID to check authenticity, issue date, and evaluated skills.
              </p>

              <form onSubmit={handleLookupSubmit} className="w-full mt-5">
                <div className="flex flex-col sm:flex-row items-center gap-2.5">
                  <div className="relative w-full">
                    <input
                      ref={lookupInputRef}
                      type="text"
                      value={lookupId}
                      onChange={(e) => {
                        setLookupId(e.target.value);
                        if (lookupError) setLookupError('');
                      }}
                      placeholder="e.g. PW-2026-BIZ-89421"
                      className="w-full px-4 py-3 text-sm bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:outline-hidden focus:ring-2 focus:ring-[#187A63] focus:border-transparent font-mono uppercase placeholder:normal-case placeholder:font-sans transition-all min-h-[44px]"
                      aria-label="Certificate Credential ID to verify"
                    />
                  </div>
                  <button
                    type="submit"
                    className="w-full sm:w-auto px-6 py-3 bg-[#187A63] hover:bg-[#13614F] text-white text-sm font-bold rounded-xl shadow-xs transition-colors shrink-0 min-h-[44px] cursor-pointer"
                  >
                    Verify
                  </button>
                </div>

                {lookupError && (
                  <p className="text-xs text-rose-600 mt-2 text-left font-medium">
                    {lookupError}
                  </p>
                )}

                <div className="text-[11px] text-slate-400 mt-3 flex items-center justify-center gap-1">
                  <span>Example format:</span>
                  <button
                    type="button"
                    onClick={() => setLookupId('PW-2026-BIZ-89421')}
                    className="font-mono text-slate-600 hover:text-[#187A63] underline cursor-pointer"
                  >
                    PW-2026-BIZ-89421
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </PublicLayout>
  );
}

