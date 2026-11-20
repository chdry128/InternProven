import React, { useState } from 'react';
import { Head, Link, router } from '@inertiajs/react';
import PublicLayout from '../layouts/PublicLayout';
import { QRCodeSVG } from 'qrcode.react';
import {
  ShieldCheck,
  AlertTriangle,
  XCircle,
  Copy,
  Check,
  Search,
  Calendar,
  Clock,
  Award,
  Building,
  User,
  ArrowRight,
  Briefcase,
  Layers,
  GraduationCap
} from 'lucide-react';

export interface OfferLetterData {
  id: string;
  letterNumber: string;
  studentName: string;
  internshipTitle: string;
  discipline?: string;
  academicCategory: string;
  positionTitle: string;
  estimatedDuration: string;
  weeklyEffort: string;
  issueDate: string | null;
  startDate: string | null;
  expectedCompletionDate: string | null;
  issuerName: string;
  signatoryName: string;
  signatoryDesignation: string;
  status: 'active' | 'revoked';
  revocationReason?: string | null;
  revokedAt?: string | null;
  verificationUrl: string;
}

export interface OfferLetterVerificationProps {
  status: 'valid' | 'not_found' | 'revoked';
  token: string;
  offerLetter?: OfferLetterData;
  seo?: {
    title: string;
    description: string;
  };
}

export default function OfferLetterVerification({
  status = 'valid',
  token,
  offerLetter,
  seo,
}: OfferLetterVerificationProps) {
  const [copiedKey, setCopiedKey] = useState<string | null>(null);
  const [toastMessage, setToastMessage] = useState<string | null>(null);
  const [lookupInput, setLookupInput] = useState('');

  const effectiveUrl = offerLetter?.verificationUrl || (typeof window !== 'undefined' ? window.location.href : `https://internproven.in/verify-offer/${token}`);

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

  const handleLookup = (e: React.FormEvent) => {
    e.preventDefault();
    if (lookupInput.trim()) {
      router.visit(`/verify-offer/${encodeURIComponent(lookupInput.trim())}`);
    }
  };

  return (
    <PublicLayout>
      <Head>
        <title>{seo?.title || 'Offer Letter Verification | InternProven'}</title>
        <meta name="description" content={seo?.description || 'Verify the authenticity and active status of InternProven internship offer letters.'} />
      </Head>

      {/* Floating Toast Notification */}
      {toastMessage && (
        <div className="fixed bottom-6 right-6 z-50 bg-[#142B4A] text-white text-sm font-medium px-4 py-3 rounded-lg shadow-xl flex items-center gap-2 animate-in fade-in slide-in-from-bottom-3 duration-200">
          <Check className="w-4 h-4 text-emerald-400 shrink-0" />
          <span>{toastMessage}</span>
        </div>
      )}

      <div className="min-h-screen bg-[#F5F7FA] py-12 px-4 sm:px-6 lg:px-8">
        <div className="max-w-4xl mx-auto">
          {/* Header Badge */}
          <div className="text-center mb-8">
            <div className="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#187A63]/10 text-[#187A63] text-xs font-semibold tracking-wider uppercase mb-3">
              <ShieldCheck className="w-4 h-4" />
              Official Credential Registry
            </div>
            <h1 className="text-2xl sm:text-3xl font-extrabold text-[#142B4A] tracking-tight">
              Internship Offer Letter Verification
            </h1>
            <p className="mt-2 text-sm text-slate-600 max-w-xl mx-auto">
              Confirm the authenticity, issuance details, and active status of formal acceptance letters issued by InternProven.
            </p>
          </div>

          {/* STATE 1: VALID & ACTIVE OFFER LETTER */}
          {status === 'valid' && offerLetter && (
            <div className="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
              {/* Verification Status Banner */}
              <div className="bg-emerald-50 border-b border-emerald-100 p-6 sm:p-8 flex flex-col sm:flex-row items-center gap-5 justify-between">
                <div className="flex items-center gap-4 text-center sm:text-left">
                  <div className="w-14 h-14 rounded-2xl bg-emerald-500 text-white flex items-center justify-center shrink-0 shadow-sm shadow-emerald-200">
                    <ShieldCheck className="w-8 h-8" />
                  </div>
                  <div>
                    <div className="flex items-center gap-2 justify-center sm:justify-start">
                      <span className="text-xs font-bold uppercase tracking-wider text-emerald-700 bg-emerald-100/80 px-2.5 py-0.5 rounded-full">
                        Official &amp; Active Credential
                      </span>
                    </div>
                    <h2 className="text-xl sm:text-2xl font-bold text-[#142B4A] mt-1">
                      Offer Letter Authenticated
                    </h2>
                    <p className="text-xs sm:text-sm text-emerald-800/90 mt-0.5">
                      This document is an authentic digital offer letter registered in the InternProven repository.
                    </p>
                  </div>
                </div>

                <div className="flex items-center gap-2 shrink-0">
                  <button
                    type="button"
                    onClick={() => handleCopy(effectiveUrl, 'Verification Link', 'verifyUrl')}
                    className="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold text-slate-700 bg-white hover:bg-slate-50 border border-slate-200 rounded-lg transition-colors shadow-2xs"
                  >
                    {copiedKey === 'verifyUrl' ? <Check className="w-3.5 h-3.5 text-emerald-600" /> : <Copy className="w-3.5 h-3.5 text-slate-500" />}
                    <span>{copiedKey === 'verifyUrl' ? 'Copied' : 'Share Link'}</span>
                  </button>
                </div>
              </div>

              {/* Main Content Details Grid */}
              <div className="p-6 sm:p-8 space-y-8">
                {/* Student & Program Overview */}
                <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                  {/* Student Card */}
                  <div className="bg-slate-50/70 rounded-xl p-5 border border-slate-200/60">
                    <span className="text-xs font-bold text-slate-500 uppercase tracking-wider block mb-2">
                      Admitted Student
                    </span>
                    <div className="flex items-center gap-3">
                      <div className="w-10 h-10 rounded-full bg-[#142B4A]/10 text-[#142B4A] flex items-center justify-center font-bold text-base shrink-0">
                        <User className="w-5 h-5 text-[#142B4A]" />
                      </div>
                      <div>
                        <h3 className="text-lg font-bold text-[#142B4A]">{offerLetter.studentName}</h3>
                        <p className="text-xs text-slate-500">Designated Role: <strong className="text-slate-700">{offerLetter.positionTitle}</strong></p>
                      </div>
                    </div>
                  </div>

                  {/* Program Card */}
                  <div className="bg-slate-50/70 rounded-xl p-5 border border-slate-200/60">
                    <span className="text-xs font-bold text-slate-500 uppercase tracking-wider block mb-2">
                      Internship Program
                    </span>
                    <div className="flex items-center gap-3">
                      <div className="w-10 h-10 rounded-full bg-[#187A63]/10 text-[#187A63] flex items-center justify-center font-bold text-base shrink-0">
                        <Briefcase className="w-5 h-5 text-[#187A63]" />
                      </div>
                      <div>
                        <h3 className="text-lg font-bold text-[#142B4A]">{offerLetter.internshipTitle}</h3>
                        <p className="text-xs text-slate-500">Academic Category: <strong className="text-slate-700">{offerLetter.academicCategory}</strong></p>
                      </div>
                    </div>
                  </div>
                </div>

                {/* Structured Parameters Table */}
                <div className="border border-slate-200/80 rounded-xl overflow-hidden">
                  <div className="bg-slate-100/60 px-5 py-3 border-b border-slate-200/80 flex items-center justify-between">
                    <span className="text-xs font-bold uppercase tracking-wider text-slate-700">
                      Program &amp; Credential Parameters
                    </span>
                    <span className="text-xs font-mono font-semibold text-[#142B4A]">
                      ID: {offerLetter.letterNumber}
                    </span>
                  </div>

                  <div className="grid grid-cols-1 sm:grid-cols-2 divide-y sm:divide-y-0 sm:divide-x divide-slate-200/70">
                    <div className="p-5 space-y-4">
                      <div className="flex items-start gap-3">
                        <Calendar className="w-4 h-4 text-slate-400 mt-0.5 shrink-0" />
                        <div>
                          <div className="text-xs text-slate-500 font-medium">Date of Issuance</div>
                          <div className="text-sm font-semibold text-[#142B4A]">{offerLetter.issueDate || 'N/A'}</div>
                        </div>
                      </div>

                      <div className="flex items-start gap-3">
                        <Clock className="w-4 h-4 text-slate-400 mt-0.5 shrink-0" />
                        <div>
                          <div className="text-xs text-slate-500 font-medium">Commencement Date</div>
                          <div className="text-sm font-semibold text-[#142B4A]">{offerLetter.startDate || offerLetter.issueDate}</div>
                        </div>
                      </div>

                      <div className="flex items-start gap-3">
                        <GraduationCap className="w-4 h-4 text-slate-400 mt-0.5 shrink-0" />
                        <div>
                          <div className="text-xs text-slate-500 font-medium">Expected Duration &amp; Effort</div>
                          <div className="text-sm font-semibold text-[#142B4A]">
                            {offerLetter.estimatedDuration} &bull; {offerLetter.weeklyEffort}
                          </div>
                        </div>
                      </div>
                    </div>

                    <div className="p-5 space-y-4">
                      <div className="flex items-start gap-3">
                        <Building className="w-4 h-4 text-slate-400 mt-0.5 shrink-0" />
                        <div>
                          <div className="text-xs text-slate-500 font-medium">Issuing Directorate</div>
                          <div className="text-sm font-semibold text-[#142B4A]">{offerLetter.issuerName}</div>
                        </div>
                      </div>

                      <div className="flex items-start gap-3">
                        <Award className="w-4 h-4 text-slate-400 mt-0.5 shrink-0" />
                        <div>
                          <div className="text-xs text-slate-500 font-medium">Authorized Signatory</div>
                          <div className="text-sm font-semibold text-[#142B4A]">
                            {offerLetter.signatoryName} ({offerLetter.signatoryDesignation})
                          </div>
                        </div>
                      </div>

                      <div className="flex items-start gap-3">
                        <Layers className="w-4 h-4 text-slate-400 mt-0.5 shrink-0" />
                        <div>
                          <div className="text-xs text-slate-500 font-medium">Delivery Mode</div>
                          <div className="text-sm font-semibold text-[#187A63]">
                            100% Online &bull; Asynchronous Mentored Practical Tasks
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                {/* QR Code & Digital Signature Stamp */}
                <div className="bg-slate-50/70 rounded-xl p-5 border border-slate-200/80 flex flex-col sm:flex-row items-center gap-6 justify-between">
                  <div className="space-y-1.5 text-center sm:text-left">
                    <span className="text-xs font-bold uppercase tracking-wider text-slate-500">
                      Cryptographic Verification Code
                    </span>
                    <p className="text-xs font-mono text-slate-600 break-all max-w-md">
                      Token: {token}
                    </p>
                    <p className="text-xs text-slate-500">
                      Scan the QR code to independently re-verify this document on the InternProven registry.
                    </p>
                  </div>

                  <div className="p-3 bg-white rounded-xl border border-slate-200/80 shadow-2xs shrink-0">
                    <QRCodeSVG
                      value={effectiveUrl}
                      size={96}
                      level="M"
                      includeMargin={false}
                    />
                  </div>
                </div>
              </div>
            </div>
          )}

          {/* STATE 2: REVOKED OFFER LETTER */}
          {status === 'revoked' && offerLetter && (
            <div className="bg-white rounded-2xl shadow-sm border border-rose-200 overflow-hidden">
              <div className="bg-rose-50 border-b border-rose-100 p-6 sm:p-8 flex items-center gap-4">
                <div className="w-14 h-14 rounded-2xl bg-rose-500 text-white flex items-center justify-center shrink-0 shadow-sm shadow-rose-200">
                  <XCircle className="w-8 h-8" />
                </div>
                <div>
                  <div className="flex items-center gap-2">
                    <span className="text-xs font-bold uppercase tracking-wider text-rose-700 bg-rose-100 px-2.5 py-0.5 rounded-full">
                      Offer Letter Revoked
                    </span>
                  </div>
                  <h2 className="text-xl sm:text-2xl font-bold text-rose-950 mt-1">
                    This Credential Has Been Revoked
                  </h2>
                  <p className="text-xs sm:text-sm text-rose-800 mt-0.5">
                    This offer letter ({offerLetter.letterNumber}) is no longer active or valid in the InternProven registry.
                  </p>
                </div>
              </div>

              <div className="p-6 sm:p-8 space-y-4">
                <div className="bg-rose-50/50 rounded-xl p-5 border border-rose-100">
                  <h4 className="text-xs font-bold text-rose-800 uppercase tracking-wider mb-1">
                    Administrative Revocation Notice:
                  </h4>
                  <p className="text-sm text-rose-900 font-medium">
                    {offerLetter.revocationReason || 'This offer letter was revoked by the platform administration.'}
                  </p>
                  {offerLetter.revokedAt && (
                    <p className="text-xs text-rose-700 mt-2">
                      Date of Revocation: {offerLetter.revokedAt}
                    </p>
                  )}
                </div>

                <div className="text-xs text-slate-500">
                  Previously issued to: <strong>{offerLetter.studentName}</strong> for program <strong>{offerLetter.internshipTitle}</strong>.
                </div>
              </div>
            </div>
          )}

          {/* STATE 3: NOT FOUND */}
          {status === 'not_found' && (
            <div className="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-8 text-center space-y-6">
              <div className="w-16 h-16 rounded-2xl bg-amber-50 text-amber-500 border border-amber-200 flex items-center justify-center mx-auto">
                <AlertTriangle className="w-8 h-8" />
              </div>
              <div className="max-w-md mx-auto">
                <h2 className="text-xl font-bold text-[#142B4A]">Offer Letter Not Found</h2>
                <p className="text-sm text-slate-600 mt-1.5">
                  No registered offer letter matches token or ID <code className="text-[#142B4A] font-bold bg-slate-100 px-1.5 py-0.5 rounded text-xs">{token}</code>. Please double-check the URL or letter reference number.
                </p>
              </div>

              <form onSubmit={handleLookup} className="max-w-md mx-auto flex gap-2">
                <input
                  type="text"
                  placeholder="Enter Letter ID (e.g. IP-OFR-2026-XXXXXX)"
                  value={lookupInput}
                  onChange={(e) => setLookupInput(e.target.value)}
                  className="flex-1 px-4 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#187A63] text-slate-800"
                />
                <button
                  type="submit"
                  className="px-5 py-2.5 bg-[#142B4A] text-white rounded-lg text-sm font-semibold hover:bg-[#1e3a5f] transition-colors flex items-center gap-1.5"
                >
                  <Search className="w-4 h-4" />
                  <span>Search</span>
                </button>
              </form>
            </div>
          )}

          {/* Footer Navigation Strip */}
          <div className="mt-8 text-center">
            <Link
              href="/"
              className="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-[#187A63] transition-colors"
            >
              <span>Return to InternProven Home</span>
              <ArrowRight className="w-3.5 h-3.5" />
            </Link>
          </div>
        </div>
      </div>
    </PublicLayout>
  );
}
