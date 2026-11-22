import React, { useState } from 'react';
import { Head, Link, router } from '@inertiajs/react';
import { AdminLayout } from '../../layouts/admin-layout';

interface PaymentRow {
  id: number;
  paymentReference: string;
  student: {
    id?: number;
    name: string;
    email?: string;
  };
  internship: {
    id?: number;
    title: string;
    slug?: string;
    discipline?: string;
  };
  amount: number;
  currency: string;
  transactionId?: string | null;
  paymentDate?: string | null;
  submittedAt?: string | null;
  status: 'pending' | 'under_review' | 'approved' | 'rejected';
  adminNote?: string | null;
  verifiedBy?: string | null;
  verifiedAt?: string | null;
  hasScreenshot: boolean;
  screenshotUrl?: string | null;
}

interface Props {
  payments: PaymentRow[];
  stats: {
    totalPayments: number;
    pendingCount: number;
    underReviewCount: number;
    approvedCount: number;
    rejectedCount: number;
    totalCollectedNpr: number;
  };
  filters: {
    status: string;
    internship: string;
    search: string;
  };
  internships: Array<{ id: number; title: string }>;
}

export default function PaymentVerificationQueue({ payments, stats, filters, internships }: Props) {
  const [search, setSearch] = useState(filters.search || '');
  const [status, setStatus] = useState(filters.status || 'all');
  const [internshipId, setInternshipId] = useState(filters.internship || 'all');

  const applyFilters = () => {
    router.get(
      '/admin/payments',
      {
        status: status !== 'all' ? status : undefined,
        internship: internshipId !== 'all' ? internshipId : undefined,
        search: search.trim() ? search.trim() : undefined,
      },
      { preserveState: true }
    );
  };

  const handleFilterSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    applyFilters();
  };

  const handleResetFilters = () => {
    setSearch('');
    setStatus('all');
    setInternshipId('all');
    router.get('/admin/payments', {}, { preserveState: true });
  };

  const getStatusBadge = (s: PaymentRow['status']) => {
    switch (s) {
      case 'pending':
        return (
          <span className="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">
            <span className="w-1.5 h-1.5 rounded-full bg-amber-500" />
            Pending Proof
          </span>
        );
      case 'under_review':
        return (
          <span className="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-blue-50 text-blue-800 border border-blue-200 animate-pulse">
            <span className="w-1.5 h-1.5 rounded-full bg-blue-500" />
            Under Review
          </span>
        );
      case 'approved':
        return (
          <span className="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
            <span className="w-1.5 h-1.5 rounded-full bg-emerald-500" />
            Approved
          </span>
        );
      case 'rejected':
        return (
          <span className="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-red-50 text-red-800 border border-red-200">
            <span className="w-1.5 h-1.5 rounded-full bg-red-500" />
            Rejected
          </span>
        );
    }
  };

  return (
    <AdminLayout currentPath="payments">
      <Head title="Payment Verification Queue | InternProven Admin" />

      <div className="space-y-6">
        {/* Header & Page Title */}
        <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
          <div>
            <h1 className="text-2xl font-bold text-slate-900 tracking-tight flex items-center gap-2">
              <span className="material-symbols-outlined text-primary text-[28px]">payments</span>
              Payment Verification Queue
            </h1>
            <p className="text-sm text-slate-500 mt-1">
              Verify student banking & wallet transfer receipts to activate paid internship enrollments.
            </p>
          </div>
          <div className="flex items-center gap-3">
            <Link
              href="/admin/settings/payments"
              className="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition-colors shadow-xs"
            >
              <span className="material-symbols-outlined text-[16px]">settings</span>
              QR & Payment Settings
            </Link>
          </div>
        </div>

        {/* Stats Grid */}
        <div className="grid grid-cols-2 md:grid-cols-5 gap-4">
          <div className="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
            <span className="text-[11px] font-semibold uppercase text-slate-500 tracking-wider">
              Total Orders
            </span>
            <p className="text-2xl font-black text-slate-900 mt-1">{stats.totalPayments}</p>
          </div>

          <div className="bg-white p-4 rounded-2xl border border-blue-200 bg-blue-50/20 shadow-xs">
            <div className="flex items-center justify-between">
              <span className="text-[11px] font-semibold uppercase text-blue-700 tracking-wider">
                Needs Review
              </span>
              <span className="material-symbols-outlined text-blue-600 text-[18px]">pending_actions</span>
            </div>
            <p className="text-2xl font-black text-blue-800 mt-1">{stats.underReviewCount}</p>
          </div>

          <div className="bg-white p-4 rounded-2xl border border-amber-200 bg-amber-50/20 shadow-xs">
            <span className="text-[11px] font-semibold uppercase text-amber-700 tracking-wider">
              Pending Proof
            </span>
            <p className="text-2xl font-black text-amber-800 mt-1">{stats.pendingCount}</p>
          </div>

          <div className="bg-white p-4 rounded-2xl border border-emerald-200 bg-emerald-50/20 shadow-xs">
            <span className="text-[11px] font-semibold uppercase text-emerald-700 tracking-wider">
              Approved
            </span>
            <p className="text-2xl font-black text-emerald-800 mt-1">{stats.approvedCount}</p>
          </div>

          <div className="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs col-span-2 md:col-span-1">
            <span className="text-[11px] font-semibold uppercase text-slate-500 tracking-wider">
              Collected (NPR)
            </span>
            <p className="text-2xl font-black text-slate-900 mt-1">
              रू {stats.totalCollectedNpr.toLocaleString()}
            </p>
          </div>
        </div>

        {/* Filter Controls Bar */}
        <form onSubmit={handleFilterSubmit} className="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
          <div className="grid grid-cols-1 sm:grid-cols-12 gap-3">
            {/* Search Input */}
            <div className="sm:col-span-5 relative">
              <span className="material-symbols-outlined absolute left-3 top-2.5 text-slate-400 text-[18px]">
                search
              </span>
              <input
                type="text"
                placeholder="Search reference, student name, email, or TXN ID..."
                value={search}
                onChange={(e) => setSearch(e.target.value)}
                className="w-full pl-9 pr-3 py-2 text-xs rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary"
              />
            </div>

            {/* Status Filter */}
            <div className="sm:col-span-3">
              <select
                value={status}
                onChange={(e) => setStatus(e.target.value)}
                className="w-full py-2 px-3 text-xs rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-slate-700 bg-white"
              >
                <option value="all">All Verification Statuses</option>
                <option value="under_review">Under Review (Requires Action)</option>
                <option value="pending">Pending Payment Proof</option>
                <option value="approved">Approved & Active</option>
                <option value="rejected">Rejected</option>
              </select>
            </div>

            {/* Internship Filter */}
            <div className="sm:col-span-3">
              <select
                value={internshipId}
                onChange={(e) => setInternshipId(e.target.value)}
                className="w-full py-2 px-3 text-xs rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-slate-700 bg-white"
              >
                <option value="all">All Programs</option>
                {internships.map((int) => (
                  <option key={int.id} value={int.id}>
                    {int.title}
                  </option>
                ))}
              </select>
            </div>

            {/* Actions */}
            <div className="sm:col-span-1 flex items-center gap-1">
              <button
                type="submit"
                className="w-full py-2 px-3 bg-primary hover:bg-primary/90 text-white rounded-xl text-xs font-semibold transition-colors shadow-xs"
                title="Apply Filters"
              >
                Filter
              </button>
            </div>
          </div>
          {(filters.status !== 'all' || filters.internship !== 'all' || filters.search) && (
            <div className="mt-2 flex items-center justify-between text-xs text-slate-500 pt-2 border-t border-slate-100">
              <span>Filtering results active</span>
              <button
                type="button"
                onClick={handleResetFilters}
                className="text-primary hover:underline font-semibold"
              >
                Reset All Filters
              </button>
            </div>
          )}
        </form>

        {/* Payments Table */}
        <div className="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
          {payments.length === 0 ? (
            <div className="p-12 text-center space-y-3">
              <div className="w-14 h-14 rounded-2xl bg-slate-50 flex items-center justify-center mx-auto text-slate-400 border border-slate-200">
                <span className="material-symbols-outlined text-[28px]">receipt_long</span>
              </div>
              <h3 className="text-sm font-bold text-slate-800">No payment records found</h3>
              <p className="text-xs text-slate-500 max-w-sm mx-auto">
                No payment submissions match the selected criteria or search query.
              </p>
            </div>
          ) : (
            <div className="responsive-table-container">
              <table className="min-w-[750px] w-full text-left text-xs">
                <thead>
                  <tr className="bg-slate-50/80 border-b border-slate-200 text-slate-600 uppercase font-semibold text-[11px] tracking-wider">
                    <th className="py-3 px-4">Ref & Date</th>
                    <th className="py-3 px-4">Student</th>
                    <th className="py-3 px-4">Internship</th>
                    <th className="py-3 px-4">Amount</th>
                    <th className="py-3 px-4">Transaction ID</th>
                    <th className="py-3 px-4">Status</th>
                    <th className="py-3 px-4 text-right">Actions</th>
                  </tr>
                </thead>
                <tbody className="divide-y divide-slate-100 text-slate-700">
                  {payments.map((p) => (
                    <tr key={p.id} className="hover:bg-slate-50/60 transition-colors">
                      {/* Ref & Date */}
                      <td className="py-3.5 px-4">
                        <Link
                          href={`/admin/payments/${p.id}`}
                          className="font-mono font-bold text-primary hover:underline"
                        >
                          {p.paymentReference}
                        </Link>
                        <span className="block text-[11px] text-slate-400 mt-0.5">
                          {p.submittedAt || 'Not submitted'}
                        </span>
                      </td>

                      {/* Student */}
                      <td className="py-3.5 px-4">
                        <span className="font-semibold text-slate-900 block">{p.student.name}</span>
                        <span className="text-[11px] text-slate-400 block">{p.student.email}</span>
                      </td>

                      {/* Internship */}
                      <td className="py-3.5 px-4">
                        <span className="font-medium text-slate-800 block line-clamp-1">
                          {p.internship.title}
                        </span>
                        {p.internship.discipline && (
                          <span className="text-[10px] text-slate-400 uppercase tracking-wide">
                            {p.internship.discipline}
                          </span>
                        )}
                      </td>

                      {/* Amount */}
                      <td className="py-3.5 px-4 font-bold text-slate-900">
                        {p.currency} {p.amount.toLocaleString()}
                      </td>

                      {/* Transaction ID */}
                      <td className="py-3.5 px-4 font-mono text-slate-600">
                        {p.transactionId ? (
                          <span className="bg-slate-100 px-2 py-0.5 rounded text-[11px]">
                            {p.transactionId}
                          </span>
                        ) : (
                          <span className="text-slate-400 italic">None</span>
                        )}
                      </td>

                      {/* Status */}
                      <td className="py-3.5 px-4">{getStatusBadge(p.status)}</td>

                      {/* Actions */}
                      <td className="py-3.5 px-4 text-right space-x-2">
                        {p.screenshotUrl && (
                          <a
                            href={p.screenshotUrl}
                            target="_blank"
                            rel="noreferrer"
                            className="inline-flex items-center text-slate-500 hover:text-primary p-1 rounded hover:bg-slate-100"
                            title="Inspect Receipt Screenshot"
                          >
                            <span className="material-symbols-outlined text-[16px]">receipt</span>
                          </a>
                        )}

                        <Link
                          href={`/admin/payments/${p.id}`}
                          className="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-semibold text-primary bg-primary-container/20 hover:bg-primary-container/40 transition-colors"
                        >
                          <span>Review</span>
                          <span className="material-symbols-outlined text-[14px]">arrow_forward</span>
                        </Link>
                      </td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>
          )}
        </div>
      </div>
    </AdminLayout>
  );
}
