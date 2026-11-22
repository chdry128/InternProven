import React, { useState } from 'react';
import { Head, Link, useForm, router } from '@inertiajs/react';
import { AdminLayout } from '../../layouts/admin-layout';
import {
  FileText,
  Search,
  Download,
  ExternalLink,
  RotateCcw,
  Ban,
  ShieldCheck,
  AlertTriangle,
  CheckCircle2,
  Clock,
  Settings,
  X
} from 'lucide-react';

interface OfferLetterItem {
  id: string;
  letterNumber: string;
  verificationToken: string;
  studentName: string;
  studentEmail: string;
  internshipTitle: string;
  discipline?: string;
  academicCategory: string;
  positionTitle: string;
  issueDate: string | null;
  startDate: string | null;
  status: 'active' | 'revoked';
  revocationReason?: string | null;
  revokedAt?: string | null;
  revokedByName?: string | null;
  emailStatus: 'pending' | 'sent' | 'failed';
  emailSentAt?: string | null;
  emailError?: string | null;
  emailRetryCount: number;
  verificationUrl: string;
  downloadUrl: string;
}

interface InternshipOption {
  id: string;
  title: string;
}

interface OfferLettersPageProps {
  offerLetters?: OfferLetterItem[];
  stats?: {
    totalIssued: number;
    activeCount: number;
    revokedCount: number;
    emailSentCount: number;
    emailFailedCount: number;
  };
  filters?: {
    search: string;
    status: string;
    email_status: string;
    internship_id: string;
  };
  internships?: InternshipOption[];
}

export default function OfferLettersPage({
  offerLetters = [],
  stats = {
    totalIssued: 0,
    activeCount: 0,
    revokedCount: 0,
    emailSentCount: 0,
    emailFailedCount: 0,
  },
  filters = {
    search: '',
    status: 'all',
    email_status: 'all',
    internship_id: 'all',
  },
  internships = [],
}: OfferLettersPageProps) {
  const [search, setSearch] = useState(filters.search || '');
  const [statusFilter, setStatusFilter] = useState(filters.status || 'all');
  const [emailStatusFilter, setEmailStatusFilter] = useState(filters.email_status || 'all');
  const [internshipFilter, setInternshipFilter] = useState(filters.internship_id || 'all');

  // Revocation Modal State
  const [revokingLetter, setRevokingLetter] = useState<OfferLetterItem | null>(null);
  const { data: revokeData, setData: setRevokeData, post: postRevoke, processing: revoking, reset: resetRevoke, errors: revokeErrors } = useForm({
    reason: '',
  });

  const handleFilterSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    router.get(
      '/admin/offer-letters',
      {
        search: search.trim() || undefined,
        status: statusFilter !== 'all' ? statusFilter : undefined,
        email_status: emailStatusFilter !== 'all' ? emailStatusFilter : undefined,
        internship_id: internshipFilter !== 'all' ? internshipFilter : undefined,
      },
      { preserveState: true }
    );
  };

  const handleResetFilters = () => {
    setSearch('');
    setStatusFilter('all');
    setEmailStatusFilter('all');
    setInternshipFilter('all');
    router.get('/admin/offer-letters', {}, { preserveState: true });
  };

  const handleRevokeSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    if (!revokingLetter) return;

    postRevoke(`/admin/offer-letters/${revokingLetter.id}/revoke`, {
      onSuccess: () => {
        setRevokingLetter(null);
        resetRevoke();
      },
    });
  };

  const handleResend = (letter: OfferLetterItem) => {
    if (confirm(`Resend offer letter email to ${letter.studentEmail}?`)) {
      router.post(`/admin/offer-letters/${letter.id}/resend`);
    }
  };

  return (
    <AdminLayout>
      <Head title="Offer Letters Management | InternProven Admin" />

      <div className="space-y-6">
        {/* Top Header */}
        <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-2 border-b border-outline-variant/30">
          <div>
            <div className="flex items-center gap-2">
              <span className="material-symbols-outlined text-primary text-[28px]">description</span>
              <h1 className="font-headline-sm text-headline-sm text-on-surface font-bold">
                Internship Offer Letters
              </h1>
            </div>
            <p className="font-body-sm text-body-sm text-secondary mt-1">
              Audit, verify, resend transactional emails, and manage student offer letters across all tracks.
            </p>
          </div>

          <div className="flex items-center gap-2">
            <Link
              href="/admin/settings/offer-letters"
              className="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-surface-container-low hover:bg-surface-container text-on-surface text-sm font-semibold transition-colors border border-outline-variant/40"
            >
              <Settings className="w-4 h-4 text-primary" />
              <span>Signatory Settings</span>
            </Link>
          </div>
        </div>

        {/* Stat Cards */}
        <div className="grid grid-cols-2 lg:grid-cols-5 gap-4">
          <div className="bg-surface-container-lowest p-4 rounded-xl border border-outline-variant/30 shadow-2xs">
            <div className="flex items-center justify-between text-secondary mb-1">
              <span className="text-xs font-semibold uppercase tracking-wider">Total Issued</span>
              <FileText className="w-4 h-4 text-primary" />
            </div>
            <div className="text-2xl font-bold text-on-surface">{stats.totalIssued}</div>
          </div>

          <div className="bg-surface-container-lowest p-4 rounded-xl border border-outline-variant/30 shadow-2xs">
            <div className="flex items-center justify-between text-emerald-600 mb-1">
              <span className="text-xs font-semibold uppercase tracking-wider">Active</span>
              <ShieldCheck className="w-4 h-4" />
            </div>
            <div className="text-2xl font-bold text-emerald-700">{stats.activeCount}</div>
          </div>

          <div className="bg-surface-container-lowest p-4 rounded-xl border border-outline-variant/30 shadow-2xs">
            <div className="flex items-center justify-between text-rose-600 mb-1">
              <span className="text-xs font-semibold uppercase tracking-wider">Revoked</span>
              <Ban className="w-4 h-4" />
            </div>
            <div className="text-2xl font-bold text-rose-700">{stats.revokedCount}</div>
          </div>

          <div className="bg-surface-container-lowest p-4 rounded-xl border border-outline-variant/30 shadow-2xs">
            <div className="flex items-center justify-between text-sky-600 mb-1">
              <span className="text-xs font-semibold uppercase tracking-wider">Emails Sent</span>
              <CheckCircle2 className="w-4 h-4" />
            </div>
            <div className="text-2xl font-bold text-sky-700">{stats.emailSentCount}</div>
          </div>

          <div className="bg-surface-container-lowest p-4 rounded-xl border border-outline-variant/30 shadow-2xs col-span-2 lg:col-span-1">
            <div className="flex items-center justify-between text-amber-600 mb-1">
              <span className="text-xs font-semibold uppercase tracking-wider">Email Failed</span>
              <AlertTriangle className="w-4 h-4" />
            </div>
            <div className="text-2xl font-bold text-amber-700">{stats.emailFailedCount}</div>
          </div>
        </div>

        {/* Filters Toolbar */}
        <div className="bg-surface-container-lowest p-4 rounded-xl border border-outline-variant/30 shadow-2xs w-full min-w-0">
          <form onSubmit={handleFilterSubmit} className="flex flex-col lg:flex-row flex-wrap lg:flex-nowrap gap-3 w-full min-w-0">
            {/* Search Input */}
            <div className="flex-1 min-w-0 w-full relative">
              <Search className="w-4 h-4 text-secondary absolute left-3.5 top-1/2 -translate-y-1/2" />
              <input
                type="text"
                placeholder="Search by student, email, letter ID, token..."
                value={search}
                onChange={(e) => setSearch(e.target.value)}
                className="w-full min-w-0 pl-9 pr-4 py-2 rounded-lg bg-surface-container-low border border-outline-variant/40 text-sm focus:outline-none focus:ring-2 focus:ring-primary text-on-surface"
              />
            </div>

            {/* Status Filter */}
            <select
              value={statusFilter}
              onChange={(e) => setStatusFilter(e.target.value)}
              className="px-3 py-2 rounded-lg bg-surface-container-low border border-outline-variant/40 text-sm focus:outline-none focus:ring-2 focus:ring-primary text-on-surface w-full sm:w-auto min-w-0 max-w-full"
            >
              <option value="all">All Statuses</option>
              <option value="active">Active Only</option>
              <option value="revoked">Revoked Only</option>
            </select>

            {/* Email Status Filter */}
            <select
              value={emailStatusFilter}
              onChange={(e) => setEmailStatusFilter(e.target.value)}
              className="px-3 py-2 rounded-lg bg-surface-container-low border border-outline-variant/40 text-sm focus:outline-none focus:ring-2 focus:ring-primary text-on-surface w-full sm:w-auto min-w-0 max-w-full"
            >
              <option value="all">All Email States</option>
              <option value="sent">Email Sent</option>
              <option value="failed">Email Failed</option>
              <option value="pending">Email Pending</option>
            </select>

            {/* Program Filter */}
            <select
              value={internshipFilter}
              onChange={(e) => setInternshipFilter(e.target.value)}
              className="px-3 py-2 rounded-lg bg-surface-container-low border border-outline-variant/40 text-sm focus:outline-none focus:ring-2 focus:ring-primary text-on-surface w-full sm:w-auto min-w-0 max-w-full sm:max-w-xs truncate"
            >
              <option value="all">All Programs</option>
              {internships.map((p) => (
                <option key={p.id} value={p.id}>{p.title}</option>
              ))}
            </select>

            {/* Filter Buttons */}
            <div className="flex items-center gap-2 shrink-0">
              <button
                type="submit"
                className="px-4 py-2 bg-primary text-on-primary rounded-lg text-sm font-semibold hover:bg-primary-container transition-colors shadow-2xs cursor-pointer"
              >
                Filter
              </button>
              {(search || statusFilter !== 'all' || emailStatusFilter !== 'all' || internshipFilter !== 'all') && (
                <button
                  type="button"
                  onClick={handleResetFilters}
                  className="p-2 text-secondary hover:text-on-surface rounded-lg hover:bg-surface-container-low transition-colors"
                  title="Reset Filters"
                >
                  <X className="w-4 h-4" />
                </button>
              )}
            </div>
          </form>
        </div>

        {/* Data Table */}
        <div className="bg-surface-container-lowest rounded-xl border border-outline-variant/30 shadow-2xs overflow-hidden">
          <div className="responsive-table-container">
            <table className="min-w-[800px] w-full text-left text-sm border-collapse">
              <thead>
                <tr className="bg-surface-container-low/70 border-b border-outline-variant/30 text-xs font-bold text-secondary uppercase tracking-wider">
                  <th className="py-3 px-4">Letter Reference</th>
                  <th className="py-3 px-4">Student</th>
                  <th className="py-3 px-4">Program &amp; Track</th>
                  <th className="py-3 px-4">Issued Date</th>
                  <th className="py-3 px-4">Letter Status</th>
                  <th className="py-3 px-4">Email Status</th>
                  <th className="py-3 px-4 text-right">Actions</th>
                </tr>
              </thead>
              <tbody className="divide-y divide-outline-variant/20">
                {offerLetters.length === 0 ? (
                  <tr>
                    <td colSpan={7} className="py-12 text-center text-secondary">
                      <FileText className="w-8 h-8 text-outline mx-auto mb-2 opacity-50" />
                      <p className="font-semibold text-on-surface">No offer letters found</p>
                      <p className="text-xs text-secondary mt-1">Adjust filters or enroll students to generate records.</p>
                    </td>
                  </tr>
                ) : (
                  offerLetters.map((letter) => (
                    <tr key={letter.id} className="hover:bg-surface-container-low/40 transition-colors">
                      {/* Letter Ref */}
                      <td className="py-3.5 px-4">
                        <div className="font-mono font-bold text-on-surface">{letter.letterNumber}</div>
                        <div className="text-[11px] font-mono text-secondary truncate max-w-[130px]">
                          {letter.verificationToken.substring(0, 16)}...
                        </div>
                      </td>

                      {/* Student */}
                      <td className="py-3.5 px-4">
                        <div className="font-semibold text-on-surface">{letter.studentName}</div>
                        <div className="text-xs text-secondary">{letter.studentEmail}</div>
                      </td>

                      {/* Program */}
                      <td className="py-3.5 px-4">
                        <div className="font-medium text-on-surface max-w-[220px] truncate" title={letter.internshipTitle}>
                          {letter.internshipTitle}
                        </div>
                        <div className="text-[11px] text-primary font-medium">{letter.academicCategory}</div>
                      </td>

                      {/* Issued Date */}
                      <td className="py-3.5 px-4 text-xs text-secondary whitespace-nowrap">
                        {letter.issueDate}
                      </td>

                      {/* Status */}
                      <td className="py-3.5 px-4">
                        {letter.status === 'active' ? (
                          <span className="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                            <span className="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                            Active
                          </span>
                        ) : (
                          <span className="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-100 text-rose-800" title={letter.revocationReason || 'Revoked'}>
                            <span className="w-1.5 h-1.5 rounded-full bg-rose-600"></span>
                            Revoked
                          </span>
                        )}
                      </td>

                      {/* Email Status */}
                      <td className="py-3.5 px-4">
                        {letter.emailStatus === 'sent' && (
                          <span className="inline-flex items-center gap-1 text-xs font-medium text-emerald-700">
                            <CheckCircle2 className="w-3.5 h-3.5" />
                            <span>Sent</span>
                          </span>
                        )}
                        {letter.emailStatus === 'failed' && (
                          <span className="inline-flex items-center gap-1 text-xs font-medium text-amber-700" title={letter.emailError || 'Delivery failed'}>
                            <AlertTriangle className="w-3.5 h-3.5" />
                            <span>Failed ({letter.emailRetryCount})</span>
                          </span>
                        )}
                        {letter.emailStatus === 'pending' && (
                          <span className="inline-flex items-center gap-1 text-xs font-medium text-slate-500">
                            <Clock className="w-3.5 h-3.5" />
                            <span>Pending</span>
                          </span>
                        )}
                      </td>

                      {/* Actions */}
                      <td className="py-3.5 px-4 text-right">
                        <div className="flex items-center justify-end gap-1">
                          {/* Download PDF */}
                          <a
                            href={letter.downloadUrl}
                            target="_blank"
                            rel="noopener noreferrer"
                            className="p-1.5 text-secondary hover:text-primary hover:bg-surface-container rounded-lg transition-colors"
                            title="Download PDF"
                          >
                            <Download className="w-4 h-4" />
                          </a>

                          {/* Public Verify */}
                          <a
                            href={letter.verificationUrl}
                            target="_blank"
                            rel="noopener noreferrer"
                            className="p-1.5 text-secondary hover:text-primary hover:bg-surface-container rounded-lg transition-colors"
                            title="View Public Verification"
                          >
                            <ExternalLink className="w-4 h-4" />
                          </a>

                          {/* Resend Email */}
                          {letter.status === 'active' && (
                            <button
                              type="button"
                              onClick={() => handleResend(letter)}
                              className="p-1.5 text-secondary hover:text-sky-600 hover:bg-surface-container rounded-lg transition-colors"
                              title="Resend Transactional Email"
                            >
                              <RotateCcw className="w-4 h-4" />
                            </button>
                          )}

                          {/* Revoke */}
                          {letter.status === 'active' && (
                            <button
                              type="button"
                              onClick={() => {
                                setRevokingLetter(letter);
                                setRevokeData('reason', '');
                              }}
                              className="p-1.5 text-secondary hover:text-rose-600 hover:bg-surface-container rounded-lg transition-colors"
                              title="Revoke Offer Letter"
                            >
                              <Ban className="w-4 h-4" />
                            </button>
                          )}
                        </div>
                      </td>
                    </tr>
                  ))
                )}
              </tbody>
            </table>
          </div>
        </div>
      </div>

      {/* Revocation Modal */}
      {revokingLetter && (
        <div className="fixed inset-0 z-50 bg-black/50 backdrop-blur-xs flex items-center justify-center p-4">
          <div className="bg-surface-container-lowest rounded-2xl max-w-lg w-full p-6 shadow-xl border border-outline-variant/40 space-y-5 animate-in fade-in zoom-in-95 duration-150 modal-responsive-card max-h-[90vh] overflow-y-auto">
            <div className="flex items-start gap-4">
              <div className="w-12 h-12 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center shrink-0">
                <Ban className="w-6 h-6" />
              </div>
              <div className="flex-1">
                <h3 className="font-bold text-lg text-on-surface">
                  Revoke Offer Letter: {revokingLetter.letterNumber}
                </h3>
                <p className="text-xs text-secondary mt-1">
                  Revoking this document will immediately flag it as invalidated on the public verification portal. This action is permanently audited.
                </p>
              </div>
              <button
                type="button"
                onClick={() => setRevokingLetter(null)}
                className="text-secondary hover:text-on-surface p-1 rounded-lg"
              >
                <X className="w-5 h-5" />
              </button>
            </div>

            <div className="bg-surface-container-low rounded-xl p-3.5 text-xs text-secondary space-y-1">
              <div>Student: <strong className="text-on-surface">{revokingLetter.studentName}</strong> ({revokingLetter.studentEmail})</div>
              <div>Program: <strong className="text-on-surface">{revokingLetter.internshipTitle}</strong></div>
            </div>

            <form onSubmit={handleRevokeSubmit} className="space-y-4">
              <div>
                <label className="block text-xs font-bold text-on-surface uppercase tracking-wider mb-1.5">
                  Mandatory Revocation Reason <span className="text-rose-500">*</span>
                </label>
                <textarea
                  rows={3}
                  required
                  placeholder="State the administrative reason for revocation (e.g., student opted out, administrative correction, enrollment canceled)..."
                  value={revokeData.reason}
                  onChange={(e) => setRevokeData('reason', e.target.value)}
                  className="w-full p-3 rounded-lg bg-surface-container-low border border-outline-variant/50 text-sm focus:outline-none focus:ring-2 focus:ring-rose-500 text-on-surface"
                />
                {revokeErrors.reason && (
                  <p className="text-xs text-rose-600 mt-1">{revokeErrors.reason}</p>
                )}
              </div>

              <div className="flex items-center justify-end gap-3 pt-2">
                <button
                  type="button"
                  onClick={() => setRevokingLetter(null)}
                  className="px-4 py-2 text-sm font-medium text-secondary hover:text-on-surface transition-colors"
                >
                  Cancel
                </button>
                <button
                  type="submit"
                  disabled={revoking || !revokeData.reason.trim()}
                  className="px-4 py-2 bg-rose-600 hover:bg-rose-700 disabled:opacity-50 text-white rounded-lg text-sm font-semibold transition-colors shadow-2xs"
                >
                  {revoking ? 'Revoking...' : 'Confirm Revocation'}
                </button>
              </div>
            </form>
          </div>
        </div>
      )}
    </AdminLayout>
  );
}
