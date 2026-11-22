import React, { useState } from 'react';

export interface CertificateItem {
  id: string;
  credentialId: string;
  studentName: string;
  programTitle: string;
  discipline: string;
  issuedDate: string;
  totalHours: number;
  skills: string[];
  instructorName?: string;
  instructorTitle?: string;
  verificationUrl?: string;
}

export interface EnrollmentRecord {
  id: number;
  internshipTitle: string;
  discipline: string;
  progressPercentage: number;
  completedTasks: number;
  totalTasks: number;
  status: string;
}

export interface CertificatesPageProps {
  certificates?: CertificateItem[];
  enrollments?: EnrollmentRecord[];
  studentName?: string;
  verificationMode?: boolean;
  verifiedCertificate?: {
    isValid: boolean;
    credentialId?: string;
    studentName?: string;
    programTitle?: string;
    discipline?: string;
    issuedDate?: string;
    totalHours?: number;
    skills?: string[];
    instructorName?: string;
    instructorTitle?: string;
    message?: string;
  };
  onNavigate?: (path: string, slug?: string) => void;
}

export const CertificatesPage: React.FC<CertificatesPageProps> = ({
  certificates = [],
  enrollments = [],
  studentName = 'Student',
  verificationMode = false,
  verifiedCertificate,
}) => {
  const [downloadStatus, setDownloadStatus] = useState<'idle' | 'preparing' | 'downloaded'>('idle');
  const [verificationModalOpen, setVerificationModalOpen] = useState(false);
  const [selectedCertIndex, setSelectedCertIndex] = useState(0);

  const activeCert = certificates.length > 0 ? certificates[selectedCertIndex] : null;

  const handleDownload = () => {
    if (!activeCert) return;
    setDownloadStatus('preparing');
    window.location.href = `/certificates/${activeCert.id}/download`;
    setTimeout(() => {
      setDownloadStatus('downloaded');
      setTimeout(() => setDownloadStatus('idle'), 3000);
    }, 1500);
  };

  // If in public verification mode (/verify/{credentialId})
  if (verificationMode) {
    return (
      <div className="flex flex-col items-center justify-center min-h-[70vh] py-12 px-4 max-w-2xl mx-auto w-full">
        <div className="bg-surface-container-lowest rounded-3xl p-8 sm:p-10 shadow-lg border border-outline-variant/30 w-full text-center flex flex-col items-center gap-6">
          {verifiedCertificate?.isValid ? (
            <>
              <div className="w-16 h-16 rounded-full bg-primary/10 text-primary flex items-center justify-center">
                <span className="material-symbols-outlined text-[36px]">verified</span>
              </div>
              <div className="flex flex-col gap-1">
                <span className="font-label-sm text-label-sm tracking-widest uppercase text-primary font-bold">
                  Official Credential Verified
                </span>
                <h1 className="font-headline-lg text-headline-lg text-on-surface font-extrabold tracking-tight">
                  Certificate of Completion
                </h1>
                <p className="font-body-md text-on-surface-variant">
                  This authenticates that the credential record exists and is in good standing.
                </p>
              </div>

              <div className="w-full bg-surface-container-low rounded-2xl p-6 flex flex-col gap-3.5 text-left text-body-sm border border-outline-variant/20">
                <div className="flex justify-between items-center border-b border-outline-variant/20 pb-2.5">
                  <span className="text-secondary font-medium">Recipient:</span>
                  <span className="font-bold text-on-surface text-base">{verifiedCertificate.studentName}</span>
                </div>
                <div className="flex justify-between items-center border-b border-outline-variant/20 pb-2.5">
                  <span className="text-secondary font-medium">Internship Program:</span>
                  <span className="font-semibold text-on-surface">{verifiedCertificate.programTitle}</span>
                </div>
                <div className="flex justify-between items-center border-b border-outline-variant/20 pb-2.5">
                  <span className="text-secondary font-medium">Discipline:</span>
                  <span className="text-on-surface">{verifiedCertificate.discipline}</span>
                </div>
                <div className="flex justify-between items-center border-b border-outline-variant/20 pb-2.5">
                  <span className="text-secondary font-medium">Credential ID:</span>
                  <span className="font-mono font-bold text-primary">{verifiedCertificate.credentialId}</span>
                </div>
                <div className="flex justify-between items-center border-b border-outline-variant/20 pb-2.5">
                  <span className="text-secondary font-medium">Issued Date:</span>
                  <span className="text-on-surface">{verifiedCertificate.issuedDate}</span>
                </div>
                <div className="flex justify-between items-center">
                  <span className="text-secondary font-medium">Practical Hours:</span>
                  <span className="font-semibold text-on-surface">{verifiedCertificate.totalHours} Hours Completed</span>
                </div>
              </div>

              <div className="flex items-center gap-2 text-evergreen font-label-md text-label-md bg-evergreen/10 px-4 py-2 rounded-full font-semibold">
                <span className="material-symbols-outlined text-[18px]">verified_user</span>
                <span>Verified by InternProven Academic Registry</span>
              </div>
            </>
          ) : (
            <>
              <div className="w-16 h-16 rounded-full bg-error/10 text-error flex items-center justify-center">
                <span className="material-symbols-outlined text-[36px]">gpp_bad</span>
              </div>
              <div className="flex flex-col gap-1">
                <h1 className="font-headline-md text-headline-md text-on-surface font-bold">
                  Invalid or Unverified Credential
                </h1>
                <p className="font-body-md text-on-surface-variant max-w-md">
                  {verifiedCertificate?.message || 'The specified credential ID was not found in our registry.'}
                </p>
              </div>
              <a
                href="/explore"
                className="mt-2 px-6 py-2.5 bg-primary text-on-primary rounded-xl font-label-md text-label-md font-semibold hover:bg-primary-hover transition-colors"
              >
                Explore Valid Programs
              </a>
            </>
          )}
        </div>
      </div>
    );
  }

  return (
    <div className="flex flex-col w-full pb-12">
      {/* Page Header */}
      <div className="mb-space-xl">
        <div className="flex flex-col gap-1">
          <h1 className="font-headline-lg text-headline-lg text-on-surface tracking-tight font-bold">
            Certificates
          </h1>
          <p className="font-body-md text-body-md text-on-surface-variant max-w-2xl">
            Official verifiable credentials issued upon 100% successful completion of all milestone tasks in an internship program.
          </p>
        </div>
      </div>

      {/* Main Grid Layout: 7-col view + 5-col status ledger */}
      <div className="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
        {/* Left Column: Certificate Document Display (7 cols) */}
        <div className="lg:col-span-7 flex flex-col gap-space-md">
          {activeCert ? (
            <>
              {/* Certificate Canvas Container */}
              <div className="relative bg-surface-container-lowest rounded-xl shadow-md border border-outline-variant/30 p-space-xl overflow-hidden text-center flex flex-col items-center justify-between min-h-[510px]">
                {/* Academic Motif Background Overlay */}
                <div className="absolute inset-0 pointer-events-none opacity-40 bg-[radial-gradient(#1b6b50_1px,transparent_1px)] [background-size:20px_20px]" />

                {/* Inner Certificate Accent Frame */}
                <div className="absolute inset-4 rounded-lg pointer-events-none border border-outline-variant/40 bg-surface-container-low/20" />

                {/* Crest Emblem */}
                <div className="relative z-10 pt-2 flex flex-col items-center">
                  <div className="w-12 h-12 rounded-full bg-primary-container/10 flex items-center justify-center text-primary mb-3">
                    <span className="material-symbols-outlined text-[28px]">verified_user</span>
                  </div>
                  <span className="font-label-sm text-label-sm tracking-widest uppercase text-on-surface-variant font-semibold">
                    InternProven · Student Portal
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
                    {activeCert.studentName}
                  </p>
                  <div className="h-0.5 w-32 bg-surface-container-highest my-3" />
                  <p className="font-body-md text-body-md text-on-surface-variant">
                    for successfully completing all practical coursework & milestones in
                  </p>
                  <p className="font-headline-sm text-headline-sm text-primary font-bold mt-1">
                    {activeCert.programTitle}
                  </p>
                </div>

                {/* Certificate Signatures & Trust Identifiers */}
                <div className="relative z-10 w-full pt-4">
                  <div className="flex flex-col sm:flex-row items-center justify-between gap-4 px-space-md py-space-sm bg-surface-container-low rounded-lg border border-outline-variant/20">
                    <div className="text-left">
                      <p className="font-label-sm text-label-sm text-on-surface font-semibold">
                        Issued: {activeCert.issuedDate}
                      </p>
                      <p className="font-body-sm text-body-sm text-on-surface-variant font-mono">
                        Credential ID: {activeCert.credentialId}
                      </p>
                    </div>
                    <div className="flex items-center gap-2 text-primary font-label-sm text-label-sm bg-surface-container-lowest px-2.5 py-1 rounded-full shadow-sm border border-outline-variant/20">
                      <span className="material-symbols-outlined text-[16px]">task_alt</span>
                      <span className="font-semibold">100% Practical Milestones Verified</span>
                    </div>
                  </div>
                  <p className="font-label-sm text-label-sm text-outline mt-3">
                    Official credential verified by InternProven Academic Partner Network.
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
                    className="px-space-md py-2 rounded-lg bg-primary text-on-primary font-label-md text-label-md hover:opacity-95 shadow-sm transition-all flex items-center gap-1.5 cursor-pointer font-semibold"
                  >
                    {downloadStatus === 'preparing' ? (
                      <>
                        <span className="material-symbols-outlined text-[18px] animate-spin">refresh</span>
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
            </>
          ) : (
            /* Empty State: No earned certificates yet */
            <div className="bg-surface-container-lowest rounded-2xl p-8 sm:p-12 text-center border border-outline-variant/30 flex flex-col items-center justify-center min-h-[460px] gap-4">
              <div className="w-16 h-16 rounded-2xl bg-surface-container-low flex items-center justify-center text-outline">
                <span className="material-symbols-outlined text-[36px]">military_tech</span>
              </div>
              <div className="max-w-md">
                <h3 className="font-headline-sm text-headline-sm text-on-surface font-bold">
                  No Certificates Issued Yet
                </h3>
                <p className="font-body-md text-body-md text-on-surface-variant mt-2 leading-relaxed">
                  Welcome, <strong className="text-on-surface">{studentName}</strong>! Complete all milestone tasks in an enrolled internship program to earn your verifiable credential.
                </p>
              </div>
              <a
                href="/my-internships"
                className="mt-2 inline-flex items-center gap-2 px-5 py-2.5 bg-primary text-on-primary rounded-xl font-label-md text-label-md font-semibold hover:bg-primary-hover transition-colors shadow-sm"
              >
                <span>Continue Enrolled Tasks</span>
                <span className="material-symbols-outlined text-[16px]">arrow_forward</span>
              </a>
            </div>
          )}
        </div>

        {/* Right Column: Program Credentials Ledger (5 cols) */}
        <div className="lg:col-span-5 flex flex-col gap-space-md">
          {/* Section Tag */}
          <div className="flex items-center justify-between">
            <h3 className="font-headline-sm text-headline-sm text-on-surface font-semibold">
              Program Records
            </h3>
            <span className="font-label-sm text-label-sm text-outline uppercase tracking-wider font-semibold">
              {certificates.length} Issued · {enrollments.filter(e => e.status !== 'completed').length} In Progress
            </span>
          </div>

          {/* Issued Certificates */}
          {certificates.map((cert, idx) => (
            <div
              key={cert.id}
              onClick={() => setSelectedCertIndex(idx)}
              className={`bg-surface-container-lowest rounded-xl p-space-lg shadow-sm border transition-all cursor-pointer flex flex-col gap-space-md relative overflow-hidden ${selectedCertIndex === idx ? 'border-primary ring-1 ring-primary' : 'border-outline-variant/30 hover:shadow-md'
                }`}
            >
              <div className="flex items-start justify-between gap-space-sm">
                <div className="flex items-start gap-space-sm">
                  <div className="w-10 h-10 rounded-lg bg-primary/10 text-primary flex items-center justify-center shrink-0 mt-0.5">
                    <span className="material-symbols-outlined text-[24px]">school</span>
                  </div>
                  <div>
                    <h4 className="font-label-lg text-label-lg text-on-surface font-bold">
                      {cert.programTitle}
                    </h4>
                    <p className="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
                      {cert.discipline}
                    </p>
                  </div>
                </div>
                <span className="inline-flex items-center px-2.5 py-0.5 rounded-full text-label-sm font-label-sm bg-primary/10 text-primary font-semibold">
                  Issued
                </span>
              </div>

              <div className="bg-surface-container-low rounded-lg p-space-sm flex flex-col gap-1.5 border border-outline-variant/20">
                <div className="flex items-center justify-between text-body-sm font-body-sm">
                  <span className="text-on-surface-variant">Identifier:</span>
                  <span className="font-mono text-on-surface font-semibold">{cert.credentialId}</span>
                </div>
                <div className="flex items-center justify-between text-body-sm font-body-sm">
                  <span className="text-on-surface-variant">Issued Date:</span>
                  <span className="text-on-surface font-medium">{cert.issuedDate}</span>
                </div>
              </div>

              <div className="flex items-center justify-between pt-1">
                <span className="font-label-sm text-label-sm text-outline">
                  {cert.totalHours} Practical Hours Verified
                </span>
                <span className="font-label-sm text-label-sm text-primary font-bold flex items-center gap-1">
                  <span className="material-symbols-outlined text-[16px]">check_circle</span> 100% Completed
                </span>
              </div>
            </div>
          ))}

          {/* In-Progress Enrolled Programs */}
          {enrollments
            .filter((enr) => enr.status !== 'completed')
            .map((enr) => (
              <div
                key={enr.id}
                className="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm border border-outline-variant/30 flex flex-col gap-space-md transition-all hover:shadow-md"
              >
                <div className="flex items-start justify-between gap-space-sm">
                  <div className="flex items-start gap-space-sm">
                    <div className="w-10 h-10 rounded-lg bg-secondary-container/60 text-secondary flex items-center justify-center shrink-0 mt-0.5">
                      <span className="material-symbols-outlined text-[24px]">terminal</span>
                    </div>
                    <div>
                      <h4 className="font-label-lg text-label-lg text-on-surface font-bold">
                        {enr.internshipTitle}
                      </h4>
                      <p className="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
                        {enr.discipline}
                      </p>
                    </div>
                  </div>
                  <span className="inline-flex items-center px-2.5 py-0.5 rounded-full text-label-sm font-label-sm bg-surface-container-high text-on-surface-variant font-medium">
                    {enr.completedTasks}/{enr.totalTasks} Tasks
                  </span>
                </div>

                <div className="flex flex-col gap-1.5">
                  <div className="flex justify-between font-label-sm text-label-sm text-on-surface-variant font-semibold">
                    <span>Course Progress</span>
                    <span className="font-bold text-on-surface">{enr.progressPercentage}%</span>
                  </div>
                  <div className="w-full bg-surface-container rounded-full h-2 overflow-hidden">
                    <div
                      className="bg-primary h-full rounded-full transition-all duration-500"
                      style={{ width: `${enr.progressPercentage}%` }}
                    />
                  </div>
                </div>

                <div className="flex items-start gap-2 text-outline bg-surface-container-low p-space-sm rounded-lg border border-outline-variant/20">
                  <span className="material-symbols-outlined text-[18px] shrink-0 text-on-surface-variant mt-0.5">
                    lock
                  </span>
                  <p className="font-body-sm text-body-sm text-on-surface-variant">
                    Complete all remaining tasks to earn your verified certificate.
                  </p>
                </div>
              </div>
            ))}

          {/* Institutional Statement Footnote */}
          <div className="p-space-md rounded-xl bg-surface-container-low flex items-center gap-space-sm border border-outline-variant/20">
            <span className="material-symbols-outlined text-outline text-[22px] shrink-0">
              policy
            </span>
            <p className="font-body-sm text-body-sm text-on-surface-variant">
              Credentials reflect verified completion of practical requirements within the InternProven Student Portal platform.
            </p>
          </div>
        </div>
      </div>

      {/* Verification Modal */}
      {verificationModalOpen && activeCert && (
        <div className="fixed inset-0 z-50 bg-inverse-surface/40 backdrop-blur-xs flex items-center justify-center p-4">
          <div
            role="dialog"
            aria-modal="true"
            aria-label="Verified Credential Details"
            className="bg-surface-container-lowest rounded-2xl shadow-xl w-full max-w-md p-6 flex flex-col gap-4 border border-outline-variant/30 modal-responsive-card max-h-[90vh] overflow-y-auto"
          >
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
                <span className="font-semibold text-on-surface">{activeCert.studentName}</span>
              </div>
              <div className="flex justify-between">
                <span className="text-secondary">Course:</span>
                <span className="font-semibold text-on-surface">{activeCert.programTitle}</span>
              </div>
              <div className="flex justify-between">
                <span className="text-secondary">Credential ID:</span>
                <span className="font-mono font-bold text-primary">{activeCert.credentialId}</span>
              </div>
              <div className="flex justify-between">
                <span className="text-secondary">Issued:</span>
                <span className="text-on-surface">{activeCert.issuedDate}</span>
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
