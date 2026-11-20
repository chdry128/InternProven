import { Head, Link } from '@inertiajs/react';
import { StudentLayout } from '../../layouts/student-layout';

interface PaymentItem {
  id: number;
  paymentReference: string;
  reference?: string;
  payment_reference?: string;
  internshipTitle: string;
  internshipSlug?: string;
  amount: number;
  currency: string;
  transactionId?: string | null;
  paymentDate?: string | null;
  submittedAt?: string | null;
  status: 'pending' | 'under_review' | 'approved' | 'rejected';
  adminNote?: string | null;
  hasScreenshot: boolean;
}

interface Props {
  payments: PaymentItem[];
}

export default function PaymentHistory({ payments }: Props) {
  const getStatusBadge = (status: PaymentItem['status']) => {
    switch (status) {
      case 'pending':
        return (
          <span className="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
            <span className="material-symbols-outlined text-[14px]">hourglass_empty</span>
            Pending Proof
          </span>
        );
      case 'under_review':
        return (
          <span className="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200">
            <span className="material-symbols-outlined text-[14px]">pending_actions</span>
            Under Review
          </span>
        );
      case 'rejected':
        return (
          <span className="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-50 text-red-700 border border-red-200">
            <span className="material-symbols-outlined text-[14px]">cancel</span>
            Rejected
          </span>
        );
      case 'approved':
        return (
          <span className="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
            <span className="material-symbols-outlined text-[14px]">check_circle</span>
            Approved & Active
          </span>
        );
    }
  };

  const totalPayments = payments.length;
  const underReviewCount = payments.filter((p) => p.status === 'under_review').length;
  const approvedCount = payments.filter((p) => p.status === 'approved').length;

  return (
    <StudentLayout currentPath="payments">
      <Head title="Payment History | InternProven" />

      <div className="max-w-6xl mx-auto space-y-6 pb-12">
        {/* Header */}
        <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
          <div>
            <h1 className="text-2xl font-bold text-slate-900 tracking-tight">Payment Transactions</h1>
            <p className="text-sm text-slate-500 mt-1">
              Track the status of your internship enrollment fees and verification proofs.
            </p>
          </div>
          <Link
            href="/explore"
            className="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold text-emerald-800 bg-emerald-50 hover:bg-emerald-100 transition-colors w-fit"
          >
            <span className="material-symbols-outlined text-[18px]">travel_explore</span>
            Explore Internships
          </Link>
        </div>

        {/* Metrics Row */}
        <div className="grid grid-cols-1 sm:grid-cols-3 gap-4">
          <div className="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
            <div className="flex items-center justify-between">
              <span className="text-xs font-semibold uppercase text-slate-500 tracking-wider">
                Total Orders
              </span>
              <span className="material-symbols-outlined text-slate-400 text-[20px]">receipt_long</span>
            </div>
            <p className="text-2xl font-black text-slate-900 mt-2">{totalPayments}</p>
          </div>
          <div className="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
            <div className="flex items-center justify-between">
              <span className="text-xs font-semibold uppercase text-blue-600 tracking-wider">
                Under Review
              </span>
              <span className="material-symbols-outlined text-blue-500 text-[20px]">pending_actions</span>
            </div>
            <p className="text-2xl font-black text-blue-700 mt-2">{underReviewCount}</p>
          </div>
          <div className="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
            <div className="flex items-center justify-between">
              <span className="text-xs font-semibold uppercase text-emerald-600 tracking-wider">
                Active & Verified
              </span>
              <span className="material-symbols-outlined text-emerald-500 text-[20px]">check_circle</span>
            </div>
            <p className="text-2xl font-black text-emerald-700 mt-2">{approvedCount}</p>
          </div>
        </div>

        {/* Payments List / Table */}
        {payments.length === 0 ? (
          <div className="bg-white rounded-2xl border border-slate-200 p-12 text-center shadow-xs space-y-4">
            <div className="w-16 h-16 rounded-2xl bg-slate-50 flex items-center justify-center mx-auto text-slate-400 border border-slate-200">
              <span className="material-symbols-outlined text-[32px]">payments</span>
            </div>
            <div>
              <h2 className="text-base font-bold text-slate-800">No payment records found</h2>
              <p className="text-xs text-slate-500 max-w-md mx-auto mt-1">
                You have not initiated any paid internship enrollments yet. Free internships do not require payments.
              </p>
            </div>
            <Link
              href="/explore"
              className="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-emerald-700 hover:bg-emerald-800 transition-colors shadow-xs"
            >
              Browse Internship Catalog
            </Link>
          </div>
        ) : (
          <div className="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div className="divide-y divide-slate-100">
              {payments.map((p) => (
                <div key={p.id} className="p-6 hover:bg-slate-50/50 transition-colors space-y-4">
                  <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                      <div className="flex items-center gap-2 flex-wrap">
                        <span className="font-mono text-xs font-bold text-slate-700 bg-slate-100 px-2 py-0.5 rounded">
                          {p.paymentReference}
                        </span>
                        {getStatusBadge(p.status)}
                      </div>
                      <h3 className="text-base font-bold text-slate-900 mt-1.5">
                        {p.internshipTitle}
                      </h3>
                    </div>
                    <div className="text-left sm:text-right">
                      <span className="text-lg font-black text-slate-900">
                        {p.currency} {p.amount.toLocaleString()}
                      </span>
                      <p className="text-[11px] text-slate-400">One-time fee</p>
                    </div>
                  </div>

                  {/* Transaction metadata */}
                  <div className="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs text-slate-600 bg-slate-50 p-3 rounded-xl border border-slate-100">
                    <div>
                      <span className="text-[10px] uppercase font-bold text-slate-400 block">
                        Transaction ID
                      </span>
                      <span className="font-mono font-medium text-slate-800">
                        {p.transactionId || 'Not submitted yet'}
                      </span>
                    </div>
                    <div>
                      <span className="text-[10px] uppercase font-bold text-slate-400 block">
                        Payment Date
                      </span>
                      <span>{p.paymentDate || '—'}</span>
                    </div>
                    <div>
                      <span className="text-[10px] uppercase font-bold text-slate-400 block">
                        Submitted At
                      </span>
                      <span>{p.submittedAt || '—'}</span>
                    </div>
                  </div>

                  {/* Rejection Note if applicable */}
                  {p.status === 'rejected' && p.adminNote && (
                    <div className="text-xs bg-red-50 text-red-800 p-3 rounded-xl border border-red-200 flex items-start gap-2">
                      <span className="material-symbols-outlined text-[16px] text-red-600 shrink-0 mt-0.5">
                        info
                      </span>
                      <div>
                        <strong>Evaluator note:</strong> {p.adminNote}
                      </div>
                    </div>
                  )}

                  {/* Actions */}
                  <div className="flex items-center justify-between pt-1">
                    <div>
                      {p.hasScreenshot && (
                        <a
                          href={`/payments/${p.paymentReference || p.reference || p.payment_reference}/screenshot`}
                          target="_blank"
                          rel="noreferrer"
                          className="inline-flex items-center gap-1 text-xs font-semibold text-emerald-700 hover:text-emerald-800"
                        >
                          <span className="material-symbols-outlined text-[15px]">image</span>
                          View Uploaded Receipt
                        </a>
                      )}
                    </div>
                    <div className="flex items-center gap-2">
                      {p.status === 'approved' && p.internshipSlug ? (
                        <Link
                          href={`/internships/${p.internshipSlug}`}
                          className="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold text-emerald-800 bg-emerald-50 hover:bg-emerald-100 transition-colors"
                        >
                          <span className="material-symbols-outlined text-[16px]">visibility</span>
                          Go to Internship
                        </Link>
                      ) : (
                        <Link
                          href={`/payments/checkout/${p.paymentReference || p.reference || p.payment_reference}`}
                          className="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg text-xs font-semibold text-white bg-emerald-700 hover:bg-emerald-800 transition-colors shadow-xs"
                        >
                          <span className="material-symbols-outlined text-[16px]">
                            {p.status === 'rejected' ? 'refresh' : 'qr_code_scanner'}
                          </span>
                          {p.status === 'rejected' ? 'Resubmit Proof' : 'Checkout & Proof'}
                        </Link>
                      )}
                    </div>
                  </div>
                </div>
              ))}
            </div>
          </div>
        )}
      </div>
    </StudentLayout>
  );
}
