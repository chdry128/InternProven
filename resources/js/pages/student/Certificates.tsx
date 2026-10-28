import React, { useState } from 'react';

export interface CertificatesPageProps {
  onNavigate?: (path: string, slug?: string) => void;
}

export const CertificatesPage: React.FC<CertificatesPageProps> = () => {
  const [downloadStatus, setDownloadStatus] = useState<'idle' | 'preparing' | 'downloaded'>('idle');
  const [verificationModalOpen, setVerificationModalOpen] = useState(false);

  const handleDownload = () => {
    setDownloadStatus('preparing');
    setTimeout(() => {
      setDownloadStatus('downloaded');
      setTimeout(() => setDownloadStatus('idle'), 3000);
    }, 1200);
  };

  return (
    <div className="flex flex-col w-full pb-12">
      {/* Page Header */}
      <div className="mb-space-xl">
        <div className="flex flex-col gap-1">
          <h1 className="font-headline-lg text-headline-lg text-on-surface tracking-tight font-bold">
            Certificates
          </h1>
          <p className="font-body-md text-body-md text-on-surface-variant max-w-2xl">
            Issued when you complete all required tasks in a program. Previews are not valid
            certificates.
          </p>
        </div>
      </div>

      {/* Main Grid Layout: 7-col view + 5-col status ledger */}
      <div className="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
        {/* Left Column: Certificate Document Display (7 cols) */}
        <div className="lg:col-span-7 flex flex-col gap-space-md">
          {/* Certificate Canvas Container */}
          <div className="relative bg-surface-container-lowest rounded-xl shadow-md border border-outline-variant/30 p-space-xl overflow-hidden text-center flex flex-col items-center justify-between min-h-[510px]">
            {/* Academic Motif Background Overlay */}
            <div className="absolute inset-0 pointer-events-none opacity-40 bg-[radial-gradient(#1b6b50_1px,transparent_1px)] [background-size:20px_20px]" />

            {/* Inner Certificate Accent Frame */}
            <div className="absolute inset-4 rounded-lg pointer-events-none border border-outline-variant/40 bg-surface-container-low/20" />

            {/* Watermark / Crest Emblem */}
            <div className="relative z-10 pt-2 flex flex-col items-center">
              <div className="w-12 h-12 rounded-full bg-primary-container/10 flex items-center justify-center text-primary mb-3">
                <span className="material-symbols-outlined text-[28px]">verified_user</span>
              </div>
              <span className="font-label-sm text-label-sm tracking-widest uppercase text-on-surface-variant font-semibold">
                Pathway · Student Portal
              </span>
              <h2 className="font-headline-lg text-headline-lg text-on-surface mt-1 tracking-tight font-extrabold">
                Certificate of Completion
              </h2>
              <div className="w-16 h-1 bg-primary rounded-full mt-3" />
            </div>

            {/* Recipient Information */}
            <div className="relative z-10 my-8 flex flex-col items-center max-w-lg">
              <p className="font-label-md text-label-md text-outline uppercase tracking-wider mb-2 font-medium">
                Proudly presented to
              </p>
              <p className="font-headline-lg text-headline-lg text-on-surface font-extrabold tracking-tight">
                Abhay Sharma
              </p>
              <div className="h-0.5 w-32 bg-surface-container-highest my-3" />
              <p className="font-body-md text-body-md text-on-surface-variant">
                for successfully completing all practical coursework & milestones in
              </p>
              <p className="font-headline-sm text-headline-sm text-primary font-bold mt-1">
                Excel for Business Basics
              </p>
            </div>

            {/* Certificate Signatures & Trust Identifiers */}
            <div className="relative z-10 w-full pt-4">
              <div className="flex flex-col sm:flex-row items-center justify-between gap-4 px-space-md py-space-sm bg-surface-container-low rounded-lg border border-outline-variant/20">
                <div className="text-left">
                  <p className="font-label-sm text-label-sm text-on-surface font-semibold">
                    Issued: Nov 12, 2026
                  </p>
                  <p className="font-body-sm text-body-sm text-on-surface-variant font-mono">
                    Credential ID: PW-2026-8F3K2
                  </p>
                </div>
                <div className="flex items-center gap-2 text-primary font-label-sm text-label-sm bg-surface-container-lowest px-2.5 py-1 rounded-full shadow-sm border border-outline-variant/20">
                  <span className="material-symbols-outlined text-[16px]">task_alt</span>
                  <span className="font-semibold">100% Practical Milestones Verified</span>
                </div>
              </div>
              <p className="font-label-sm text-label-sm text-outline mt-3">
                Demo credential — verification QR and links are illustrative placeholders.
              </p>
            </div>
          </div>

          {/* Action Panel Under Certificate */}
          <div className="bg-surface-container-lowest rounded-xl p-space-md shadow-sm border border-outline-variant/30 flex flex-wrap items-center justify-between gap-space-sm">
            <div className="flex items-center gap-2">
              <span className="material-symbols-outlined text-outline text-[20px]">info</span>
              <span className="font-body-sm text-body-sm text-on-surface-variant">
                Standard high-resolution PDF download available.
              </span>
            </div>
            <div className="flex items-center gap-space-sm">
              <button
                type="button"
                onClick={() => setVerificationModalOpen(true)}
                className="px-space-md py-2 rounded-lg bg-surface-container text-on-surface font-label-md text-label-md hover:bg-surface-container-high transition-colors flex items-center gap-1.5 cursor-pointer font-medium"
              >
                <span className="material-symbols-outlined text-[18px]">verified</span>
                <span>Verify Credential</span>
              </button>
              <button
                type="button"
                onClick={handleDownload}
                className="px-space-md py-2 rounded-lg bg-primary-container text-on-primary font-label-md text-label-md hover:opacity-95 shadow-sm transition-all flex items-center gap-1.5 cursor-pointer font-semibold"
              >
                {downloadStatus === 'preparing' ? (
                  <>
                    <span className="material-symbols-outlined text-[18px] animate-spin">
                      refresh
                    </span>
                    <span>Preparing PDF...</span>
                  </>
                ) : downloadStatus === 'downloaded' ? (
                  <>
                    <span className="material-symbols-outlined text-[18px]">check</span>
                    <span>Downloaded!</span>
                  </>
                ) : (
                  <>
                    <span className="material-symbols-outlined text-[18px]">download</span>
                    <span>Download PDF</span>
                  </>
                )}
              </button>
            </div>
          </div>
        </div>

        {/* Right Column: Program Credentials Ledger (5 cols) */}
        <div className="lg:col-span-5 flex flex-col gap-space-md">
          {/* Section Tag */}
          <div className="flex items-center justify-between">
            <h3 className="font-headline-sm text-headline-sm text-on-surface font-semibold">
              Program Records
            </h3>
            <span className="font-label-sm text-label-sm text-outline uppercase tracking-wider font-semibold">
              1 Issued · 2 Enrolled
            </span>
          </div>

          {/* Issued Certificate Card */}
          <div className="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm border border-outline-variant/30 flex flex-col gap-space-md relative overflow-hidden transition-all hover:shadow-md">
            <div className="flex items-start justify-between gap-space-sm">
              <div className="flex items-start gap-space-sm">
                <div className="w-10 h-10 rounded-lg bg-primary/10 text-primary flex items-center justify-center shrink-0 mt-0.5">
                  <span className="material-symbols-outlined text-[24px]">school</span>
                </div>
                <div>
                  <h4 className="font-label-lg text-label-lg text-on-surface font-bold">
                    Excel for Business Basics
                  </h4>
                  <p className="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
                    Pathway Skill Development
                  </p>
                </div>
              </div>
              <span className="inline-flex items-center px-2.5 py-0.5 rounded-full text-label-sm font-label-sm bg-primary-fixed text-on-primary-fixed font-semibold">
                Issued
              </span>
            </div>

            <div className="bg-surface-container-low rounded-lg p-space-sm flex flex-col gap-2 border border-outline-variant/20">
              <div className="flex items-center justify-between text-body-sm font-body-sm">
                <span className="text-on-surface-variant">Identifier:</span>
                <span className="font-mono text-on-surface font-semibold">PW-2026-8F3K2</span>
              </div>
              <div className="flex items-center justify-between text-body-sm font-body-sm">
                <span className="text-on-surface-variant">Validation Link:</span>
                <span className="text-primary hover:underline font-label-sm text-label-sm font-semibold cursor-pointer">
                  pathway.edu.np/verify
                </span>
              </div>
            </div>

            <div className="flex items-center justify-between pt-1">
              <div className="flex items-center gap-2">
                <div className="w-8 h-8 rounded bg-surface-container flex items-center justify-center text-on-surface-variant">
                  <span className="material-symbols-outlined text-[18px]">qr_code_2</span>
                </div>
                <span className="font-body-sm text-body-sm text-outline">
                  QR placeholder for verification
                </span>
              </div>
              <span className="font-label-sm text-label-sm text-primary font-bold flex items-center gap-1">
                <span className="material-symbols-outlined text-[16px]">check_circle</span> 4/4 Tasks
              </span>
            </div>
          </div>

          {/* In-Progress Program Card 1: Frontend */}
          <div className="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm border border-outline-variant/30 flex flex-col gap-space-md transition-all hover:shadow-md">
            <div className="flex items-start justify-between gap-space-sm">
              <div className="flex items-start gap-space-sm">
                <div className="w-10 h-10 rounded-lg bg-secondary-container/60 text-secondary flex items-center justify-center shrink-0 mt-0.5">
                  <span className="material-symbols-outlined text-[24px]">terminal</span>
                </div>
                <div>
                  <h4 className="font-label-lg text-label-lg text-on-surface font-bold">
                    Frontend Development
                  </h4>
                  <p className="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
                    Software Engineering Track
                  </p>
                </div>
              </div>
              <span className="inline-flex items-center px-2.5 py-0.5 rounded-full text-label-sm font-label-sm bg-surface-container-high text-on-surface-variant font-medium">
                In progress — 5/8
              </span>
            </div>

            <div className="flex flex-col gap-1.5">
              <div className="flex justify-between font-label-sm text-label-sm text-on-surface-variant font-semibold">
                <span>Course Progress</span>
                <span className="font-bold text-on-surface">62.5%</span>
              </div>
              <div className="w-full bg-surface-container rounded-full h-2 overflow-hidden">
                <div
                  className="bg-primary h-full rounded-full transition-all duration-500"
                  style={{ width: '62.5%' }}
                />
              </div>
            </div>

            <div className="flex items-start gap-2 text-outline bg-surface-container-low p-space-sm rounded-lg border border-outline-variant/20">
              <span className="material-symbols-outlined text-[18px] shrink-0 text-on-surface-variant mt-0.5">
                lock
              </span>
              <p className="font-body-sm text-body-sm text-on-surface-variant">
                Complete 3 more tasks to become eligible. Official credential rendered upon completion.
              </p>
            </div>
          </div>

          {/* In-Progress Program Card 2: Market Research */}
          <div className="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm border border-outline-variant/30 flex flex-col gap-space-md transition-all hover:shadow-md">
            <div className="flex items-start justify-between gap-space-sm">
              <div className="flex items-start gap-space-sm">
                <div className="w-10 h-10 rounded-lg bg-tertiary-fixed/60 text-tertiary flex items-center justify-center shrink-0 mt-0.5">
                  <span className="material-symbols-outlined text-[24px]">analytics</span>
                </div>
                <div>
                  <h4 className="font-label-lg text-label-lg text-on-surface font-bold">
                    Business & Market Research
                  </h4>
                  <p className="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
                    Management Specialization
                  </p>
                </div>
              </div>
              <span className="inline-flex items-center px-2.5 py-0.5 rounded-full text-label-sm font-label-sm bg-surface-container-high text-on-surface-variant font-medium">
                In progress — 2/5
              </span>
            </div>

            <div className="flex flex-col gap-1.5">
              <div className="flex justify-between font-label-sm text-label-sm text-on-surface-variant font-semibold">
                <span>Course Progress</span>
                <span className="font-bold text-on-surface">40%</span>
              </div>
              <div className="w-full bg-surface-container rounded-full h-2 overflow-hidden">
                <div
                  className="bg-primary h-full rounded-full transition-all duration-500"
                  style={{ width: '40%' }}
                />
              </div>
            </div>

            <div className="flex items-start gap-2 text-outline bg-surface-container-low p-space-sm rounded-lg border border-outline-variant/20">
              <span className="material-symbols-outlined text-[18px] shrink-0 text-on-surface-variant mt-0.5">
                lock
              </span>
              <p className="font-body-sm text-body-sm text-on-surface-variant">
                Requires completion of Task 3, 4 and 5.
              </p>
            </div>
          </div>

          {/* Institutional Statement Footnote */}
          <div className="p-space-md rounded-xl bg-surface-container-low flex items-center gap-space-sm border border-outline-variant/20">
            <span className="material-symbols-outlined text-outline text-[22px] shrink-0">
              policy
            </span>
            <p className="font-body-sm text-body-sm text-on-surface-variant">
              Credentials reflect completion of practical requirements within the Pathway Student Portal platform.
            </p>
          </div>
        </div>
      </div>

      {/* Verification Modal */}
      {verificationModalOpen && (
        <div className="fixed inset-0 z-50 bg-inverse-surface/40 backdrop-blur-xs flex items-center justify-center p-4">
          <div className="bg-surface-container-lowest rounded-2xl shadow-xl w-full max-w-md p-6 flex flex-col gap-4 border border-outline-variant/30">
            <div className="flex items-start justify-between">
              <div className="flex items-center gap-2 text-primary font-bold text-headline-sm">
                <span className="material-symbols-outlined text-[24px]">verified</span>
                <span>Verified Credential</span>
              </div>
              <button
                type="button"
                onClick={() => setVerificationModalOpen(false)}
                className="text-secondary hover:text-on-surface"
              >
                <span className="material-symbols-outlined">close</span>
              </button>
            </div>
            <div className="p-4 bg-surface-container-low rounded-xl flex flex-col gap-2 text-body-sm">
              <div className="flex justify-between">
                <span className="text-secondary">Holder:</span>
                <span className="font-semibold text-on-surface">Abhay Sharma</span>
              </div>
              <div className="flex justify-between">
                <span className="text-secondary">Course:</span>
                <span className="font-semibold text-on-surface">Excel for Business Basics</span>
              </div>
              <div className="flex justify-between">
                <span className="text-secondary">Credential ID:</span>
                <span className="font-mono font-bold text-primary">PW-2026-8F3K2</span>
              </div>
              <div className="flex justify-between">
                <span className="text-secondary">Institution:</span>
                <span className="text-on-surface">Pathway Academic Network</span>
              </div>
              <div className="flex justify-between">
                <span className="text-secondary">Status:</span>
                <span className="text-evergreen font-bold">Official Record Authenticated</span>
              </div>
            </div>
            <button
              type="button"
              onClick={() => setVerificationModalOpen(false)}
              className="w-full py-2.5 bg-primary text-on-primary rounded-lg font-semibold text-label-md"
            >
              Done
            </button>
          </div>
        </div>
      )}
    </div>
  );
};

export default CertificatesPage;


