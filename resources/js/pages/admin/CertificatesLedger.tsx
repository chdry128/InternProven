import React, { useState } from 'react';
import { useForm, router } from '@inertiajs/react';
import { AdminLayout } from '../../layouts/admin-layout';

interface CertificateItem {
  id: string;
  credentialId: string;
  studentName: string;
  studentEmail?: string;
  programTitle: string;
  discipline: string;
  issuedDate: string;
  totalHours: number;
  skills: string[];
  instructorName: string;
  verificationUrl: string;
}

interface EligibleEnrollment {
  userId: number;
  internshipId: string;
  studentName: string;
  programTitle: string;
  progressPercent: number;
  status: string;
}

interface CertificatesLedgerProps {
  certificates?: CertificateItem[];
  eligibleEnrollments?: EligibleEnrollment[];
  stats?: {
    totalIssued: number;
    studentsCertified: number;
    disciplinesCovered: number;
  };
  filters?: {
    search: string;
  };
}

export const CertificatesLedgerPage: React.FC<CertificatesLedgerProps> = ({
  certificates = [],
  eligibleEnrollments = [],
  stats = { totalIssued: 1, studentsCertified: 1, disciplinesCovered: 1 },
  filters = { search: '' },
}) => {
  const [searchQuery, setSearchQuery] = useState(filters.search || '');
  const [showIssueModal, setShowIssueModal] = useState(false);

  const { data, setData, post, processing, reset } = useForm({
    user_id: eligibleEnrollments[0]?.userId || '',
    internship_id: eligibleEnrollments[0]?.internshipId || '',
  });

  const handleIssueCertificate = (e: React.FormEvent) => {
    e.preventDefault();
    post('/admin/certificates/issue', {
      onSuccess: () => {
        setShowIssueModal(false);
        reset();
      },
    });
  };

  const handleRevoke = (id: string, credentialId: string) => {
    if (confirm(`Are you sure you want to revoke certificate ${credentialId}?`)) {
      router.delete(`/admin/certificates/${id}`);
    }
  };

  const filtered = certificates.filter((c) => {
    if (!searchQuery) return true;
    const q = searchQuery.toLowerCase();
    return (
      c.credentialId.toLowerCase().includes(q) ||
      c.studentName.toLowerCase().includes(q) ||
      c.programTitle.toLowerCase().includes(q) ||
      c.discipline.toLowerCase().includes(q)
    );
  });

  return (
    <div className="flex flex-col gap-6">
      {/* Header */}
      <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
          <h1 className="font-headline-lg text-headline-lg font-bold text-on-surface tracking-tight">
            Certificates & Credential Ledger
          </h1>
          <p className="font-body-md text-body-md text-on-surface-variant">
            Verifiable digital credentials awarded to students who successfully pass all internship milestones.
          </p>
        </div>

        {eligibleEnrollments.length > 0 && (
          <button
            type="button"
            onClick={() => setShowIssueModal(true)}
            className="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-primary text-on-primary font-label-md text-label-md font-semibold hover:bg-primary/90 transition-all shadow-sm cursor-pointer self-start sm:self-auto"
          >
            <span className="material-symbols-outlined text-[20px]">add_moderator</span>
            <span>Issue Credential</span>
          </button>
        )}
      </div>

      {/* Stats Cards */}
      <div className="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div className="p-4 rounded-xl bg-surface-container-lowest border border-outline-variant/30 shadow-xs flex flex-col gap-1">
          <span className="text-body-sm text-on-surface-variant font-medium">Total Credentials Awarded</span>
          <span className="text-headline-md font-bold text-on-surface">{stats.totalIssued}</span>
        </div>
        <div className="p-4 rounded-xl bg-surface-container-lowest border border-outline-variant/30 shadow-xs flex flex-col gap-1">
          <span className="text-body-sm text-on-surface-variant font-medium">Unique Certified Students</span>
          <span className="text-headline-md font-bold text-primary">{stats.studentsCertified}</span>
        </div>
        <div className="p-4 rounded-xl bg-surface-container-lowest border border-outline-variant/30 shadow-xs flex flex-col gap-1">
          <span className="text-body-sm text-on-surface-variant font-medium">Disciplines Represented</span>
          <span className="text-headline-md font-bold text-secondary">{stats.disciplinesCovered}</span>
        </div>
      </div>

      {/* Search Bar */}
      <div className="flex items-center justify-between gap-4 bg-surface-container-lowest p-4 rounded-xl border border-outline-variant/30 shadow-xs">
        <div className="relative flex-1 max-w-md">
          <span className="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[18px]">
            search
          </span>
          <input
            type="text"
            placeholder="Search by credential ID (PW-2026-...), student name, or program..."
            value={searchQuery}
            onChange={(e) => setSearchQuery(e.target.value)}
            className="w-full pl-9 pr-3 py-2 bg-surface-container-low border border-outline-variant/30 rounded-lg text-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:border-primary transition-colors"
          />
        </div>
      </div>

      {/* Certificates Table */}
      <div className="bg-surface-container-lowest rounded-xl border border-outline-variant/30 shadow-xs overflow-hidden">
        <div className="responsive-table-container">
          <table className="min-w-[700px] w-full text-left border-collapse">
            <thead>
              <tr className="border-b border-outline-variant/20 bg-surface-container-low text-on-surface-variant text-[11px] font-bold uppercase tracking-wider">
                <th className="py-3 px-4">Credential ID</th>
                <th className="py-3 px-4">Student</th>
                <th className="py-3 px-4">Internship Program</th>
                <th className="py-3 px-4 text-center">Hours</th>
                <th className="py-3 px-4">Issued Date</th>
                <th className="py-3 px-4 text-right">Verification & Actions</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-outline-variant/15 text-body-sm">
              {filtered.length === 0 ? (
                <tr>
                  <td colSpan={6} className="text-center py-10 text-on-surface-variant">
                    No certificates found in the registry.
                  </td>
                </tr>
              ) : (
                filtered.map((cert) => (
                  <tr key={cert.id} className="hover:bg-surface-container-low/50 transition-colors">
                    <td className="py-3.5 px-4 font-mono font-bold text-primary">
                      <a
                        href={`/verify/${cert.credentialId}`}
                        target="_blank"
                        rel="noopener noreferrer"
                        className="hover:underline flex items-center gap-1"
                      >
                        <span>{cert.credentialId}</span>
                        <span className="material-symbols-outlined text-[14px]">open_in_new</span>
                      </a>
                    </td>

                    <td className="py-3.5 px-4 font-semibold text-on-surface">
                      {cert.studentName}
                    </td>

                    <td className="py-3.5 px-4">
                      <div className="flex flex-col">
                        <span className="font-medium text-on-surface">{cert.programTitle}</span>
                        <span className="text-[11px] text-on-surface-variant">{cert.discipline}</span>
                      </div>
                    </td>

                    <td className="py-3.5 px-4 text-center font-medium text-on-surface">
                      {cert.totalHours} hrs
                    </td>

                    <td className="py-3.5 px-4 text-on-surface-variant text-[12px]">
                      {cert.issuedDate}
                    </td>

                    <td className="py-3.5 px-4 text-right">
                      <div className="inline-flex items-center gap-2">
                        <a
                          href={`/verify/${cert.credentialId}`}
                          target="_blank"
                          rel="noopener noreferrer"
                          className="px-2.5 py-1 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface text-[12px] font-semibold transition-colors"
                        >
                          Verify
                        </a>
                        <button
                          type="button"
                          onClick={() => handleRevoke(cert.id, cert.credentialId)}
                          className="px-2.5 py-1 rounded-lg text-error hover:bg-error-container/30 text-[12px] font-semibold transition-colors cursor-pointer"
                        >
                          Revoke
                        </button>
                      </div>
                    </td>
                  </tr>
                ))
              )}
            </tbody>
          </table>
        </div>
      </div>

      {/* Manual Issue Modal */}
      {showIssueModal && (
        <div className="fixed inset-0 z-50 bg-black/50 backdrop-blur-xs flex items-center justify-center p-4">
          <div
            role="dialog"
            aria-modal="true"
            aria-label="Issue Verified Certificate"
            className="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 shadow-xl max-w-md w-full p-6 flex flex-col gap-4 modal-responsive-card max-h-[90vh] overflow-y-auto"
          >
            <div className="flex items-center justify-between pb-2 border-b border-outline-variant/20">
              <h2 className="font-headline-sm text-headline-sm font-bold text-on-surface">
                Issue Verified Certificate
              </h2>
              <button
                type="button"
                onClick={() => setShowIssueModal(false)}
                className="text-on-surface-variant hover:text-on-surface p-1"
              >
                <span className="material-symbols-outlined text-[20px]">close</span>
              </button>
            </div>

            <form onSubmit={handleIssueCertificate} className="flex flex-col gap-4">
              <div>
                <label className="block text-label-md font-semibold text-on-surface mb-1">
                  Select Eligible Student Enrollment *
                </label>
                <select
                  required
                  value={`${data.user_id}_${data.internship_id}`}
                  onChange={(e) => {
                    const [uid, iid] = e.target.value.split('_');
                    setData('user_id', uid);
                    setData('internship_id', iid);
                  }}
                  className="w-full px-3 py-2 rounded-lg bg-surface-container-low border border-outline-variant/40 text-on-surface focus:border-primary focus:outline-none"
                >
                  {eligibleEnrollments.map((item) => (
                    <option key={`${item.userId}_${item.internshipId}`} value={`${item.userId}_${item.internshipId}`}>
                      {item.studentName} — {item.programTitle} ({item.progressPercent}%)
                    </option>
                  ))}
                </select>
              </div>

              <div className="p-3 bg-primary-fixed/20 rounded-xl border border-primary/20 text-body-sm text-on-surface leading-relaxed flex items-start gap-2">
                <span className="material-symbols-outlined text-primary text-[20px] shrink-0 mt-0.5">info</span>
                <span>
                  This will generate an official verifiable credential with QR code, record completion in the blockchain-style ledger, and notify the student.
                </span>
              </div>

              <div className="flex items-center justify-end gap-3 pt-3 border-t border-outline-variant/20">
                <button
                  type="button"
                  onClick={() => setShowIssueModal(false)}
                  className="px-4 py-2 rounded-xl text-on-surface-variant hover:text-on-surface font-label-md text-label-md font-medium"
                >
                  Cancel
                </button>
                <button
                  type="submit"
                  disabled={processing}
                  className="px-5 py-2 rounded-xl bg-primary text-on-primary font-label-md text-label-md font-semibold hover:bg-primary/90 transition-all shadow-sm disabled:opacity-50"
                >
                  {processing ? 'Awarding...' : 'Award Certificate'}
                </button>
              </div>
            </form>
          </div>
        </div>
      )}
    </div>
  );
};

(CertificatesLedgerPage as any).layout = (page: React.ReactNode) => (
  <AdminLayout currentPath="certificates">{page}</AdminLayout>
);

export default CertificatesLedgerPage;
