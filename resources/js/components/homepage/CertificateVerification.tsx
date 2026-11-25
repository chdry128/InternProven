import React, { useState } from 'react';
import { router } from '@inertiajs/react';
import { ShieldCheck, Search, AlertCircle, CheckCircle2 } from 'lucide-react';

export const CertificateVerification: React.FC = () => {
  const [credentialId, setCredentialId] = useState('');
  const [error, setError] = useState<string | null>(null);

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    const cleanId = credentialId.trim();

    if (!cleanId) {
      setError('Please enter a certificate ID to verify.');
      return;
    }

    setError(null);
    router.visit(`/verify/${encodeURIComponent(cleanId)}`);
  };

  return (
    <section id="verify" className="py-16 sm:py-24 bg-white border-b border-slate-200/80 scroll-mt-16">
      <div className="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div className="bg-slate-50/90 rounded-3xl border border-slate-200/90 p-8 sm:p-12 text-center shadow-xs">
          {/* Badge & Icon */}
          <div className="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-white border border-slate-200 text-[#187A63] shadow-xs mb-5">
            <ShieldCheck className="w-8 h-8" />
          </div>

          <h2 className="text-3xl sm:text-4xl font-extrabold text-[#142B4A] tracking-tight">
            Verify a Certificate
          </h2>

          <p className="mt-3 text-base sm:text-lg text-slate-600 max-w-xl mx-auto">
            Enter a certificate ID to verify its authenticity. Anyone can verify — no account or login needed.
          </p>

          {/* Form */}
          <form onSubmit={handleSubmit} className="mt-8 max-w-xl mx-auto space-y-3">
            <div className="flex flex-col sm:flex-row items-stretch gap-2.5">
              <div className="relative flex-1">
                <label htmlFor="homepage-certificate-id" className="sr-only">
                  Certificate ID
                </label>
                <Search className="w-5 h-5 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" />
                <input
                  id="homepage-certificate-id"
                  type="text"
                  value={credentialId}
                  onChange={(e) => {
                    setCredentialId(e.target.value);
                    if (error) setError(null);
                  }}
                  placeholder="e.g. PW-2026-BIZ-89421 or PW-2026-WEB-0123"
                  aria-label="Enter certificate ID to verify"
                  className="w-full pl-11 pr-4 py-3.5 text-sm sm:text-base rounded-xl bg-white border border-slate-300 text-slate-900 placeholder:text-slate-400 focus:border-[#187A63] focus:ring-2 focus:ring-[#187A63]/20 focus:outline-none transition-all shadow-2xs"
                />
              </div>

              <button
                type="submit"
                className="px-7 py-3.5 text-sm sm:text-base font-bold text-white bg-[#187A63] hover:bg-[#13614F] rounded-xl shadow-xs hover:shadow-sm transition-all duration-150 shrink-0 cursor-pointer"
              >
                Verify
              </button>
            </div>

            {/* Inline Validation Error */}
            {error && (
              <div className="flex items-center justify-center gap-1.5 text-xs sm:text-sm text-rose-600 font-semibold pt-1">
                <AlertCircle className="w-4 h-4" />
                <span>{error}</span>
              </div>
            )}

            <div className="pt-2 flex items-center justify-center gap-2 text-xs text-slate-500 font-medium">
              <CheckCircle2 className="w-3.5 h-3.5 text-[#187A63]" />
              <span>Public verification. No login required.</span>
            </div>
          </form>
        </div>
      </div>
    </section>
  );
};

