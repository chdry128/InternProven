import { useState } from 'react';
import { Head, Link, router } from '@inertiajs/react';
import { AdminLayout } from '../../layouts/admin-layout';

interface Props {
  payment: {
    id: number;
    paymentReference: string;
    amount: number;
    currency: string;
    provider: string;
    transactionId?: string | null;
    paymentDate?: string | null;
    submittedAt?: string | null;
    status: 'pending' | 'under_review' | 'approved' | 'rejected';
    adminNote?: string | null;
    verifiedBy?: string | null;
    verifiedAt?: string | null;
    hasScreenshot: boolean;
    screenshotUrl?: string | null;
    resubmissionHistory?: Array<{
      resubmitted_at: string;
      previous_transaction_id?: string | null;
      previous_screenshot_path?: string | null;
      previous_admin_note?: string | null;
    }>;
  };
  student: {
    id?: number;
    name: string;
    email: string;
    institution?: string;
    degree?: string;
  };
  internship: {
    id: number;
    slug: string;
    title: string;
    discipline?: string;
    fee: number;
  };
  existingEnrollment?: {
    id: number;
    status: string;
    progressPercent: number;
  } | null;
}

export default function PaymentDetail({ payment, student, internship, existingEnrollment }: Props) {
  const [adminNote, setAdminNote] = useState(payment.adminNote || '');
  const [isProcessing, setIsProcessing] = useState(false);
  const [modalOpen, setModalOpen] = useState(false);

  const handleApprove = () => {
    if (!confirm('Are you sure you want to approve this payment and activate the student enrollment?')) {
      return;
    }
    setIsProcessing(true);
    router.post(
      `/admin/payments/${payment.id}/approve`,
      { note: adminNote },
      {
        onFinish: () => setIsProcessing(false),
      }
    );
  };

  const handleReject = () => {
    if (!adminNote.trim()) {
      alert('Please provide an evaluator note explaining why the payment is being rejected.');
      return;
    }
    if (!confirm('Are you sure you want to reject this payment submission?')) {
      return;
    }
    setIsProcessing(true);
    router.post(
      `/admin/payments/${payment.id}/reject`,
      { note: adminNote },
      {
        onFinish: () => setIsProcessing(false),
      }
    );
  };

  const getStatusBadge = () => {
    switch (payment.status) {
      case 'pending':
        return (
          <span className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200">
            <span className="material-symbols-outlined text-[15px]">hourglass_empty</span>
            Pending Student Proof
          </span>
        );
      case 'under_review':
        return (
          <span className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-800 border border-blue-200">
            <span className="material-symbols-outlined text-[15px]">pending_actions</span>
            Awaiting Verification
          </span>
        );
      case 'approved':
        return (
          <span className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
            <span className="material-symbols-outlined text-[15px]">check_circle</span>
            Verified & Active
          </span>
        );
      case 'rejected':
        return (
          <span className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-red-50 text-red-800 border border-red-200">
            <span className="material-symbols-outlined text-[15px]">cancel</span>
            Rejected
          </span>
        );
    }
  };

  return (
    <AdminLayout currentPath="payments">
      <Head title={`Verify Payment #${payment.paymentReference} | InternProven Admin`} />

      <div className="space-y-6 pb-12">
        {/* Navigation & Header */}
        <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
          <div className="space-y-1">
            <Link
              href="/admin/payments"
              className="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800 transition-colors"
            >
              <span className="material-symbols-outlined text-[16px]">arrow_back</span>
              Back to Payment Queue
            </Link>
            <h1 className="text-xl font-bold text-slate-900 flex items-center gap-2">
              <span>Payment Review:</span>
              <span className="font-mono text-primary">{payment.paymentReference}</span>
            </h1>
          </div>
          <div>{getStatusBadge()}</div>
        </div>

        {/* Verification Status Alert Banner */}
        {payment.status === 'approved' && (
          <div className="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 flex items-center gap-3">
            <span className="material-symbols-outlined text-emerald-600 text-[24px]">verified</span>
            <div className="text-xs">
              <p className="font-semibold">Payment Approved and Verified</p>
              <p className="text-emerald-800">
                Verified by <strong>{payment.verifiedBy || 'Administrator'}</strong> on{' '}
                {payment.verifiedAt || 'recently'}. Student enrollment has been activated.
              </p>
            </div>
          </div>
        )}

        {/* Main Grid */}
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-6">
          {/* Left Details Column */}
          <div className="lg:col-span-7 space-y-6">
            {/* Payment & Student Information Card */}
            <div className="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-6">
              <h2 className="text-sm font-bold text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                <span className="material-symbols-outlined text-primary text-[18px]">account_circle</span>
                Student & Program Details
              </h2>

              <div className="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <div>
                  <span className="text-[10px] uppercase font-bold text-slate-400 block">
                    Student Full Name
                  </span>
                  <p className="font-semibold text-slate-900 mt-0.5 text-sm">{student.name}</p>
                </div>
                <div>
                  <span className="text-[10px] uppercase font-bold text-slate-400 block">
                    Email Address
                  </span>
                  <p className="font-medium text-slate-700 mt-0.5">{student.email}</p>
                </div>
                <div>
                  <span className="text-[10px] uppercase font-bold text-slate-400 block">
                    Institution / University
                  </span>
                  <p className="text-slate-700 mt-0.5">{student.institution || '—'}</p>
                </div>
                <div>
                  <span className="text-[10px] uppercase font-bold text-slate-400 block">
                    Academic Degree
                  </span>
                  <p className="text-slate-700 mt-0.5">{student.degree || '—'}</p>
                </div>
              </div>

              <div className="border-t border-slate-100 pt-4">
                <span className="text-[10px] uppercase font-bold text-slate-400 block">
                  Target Internship Program
                </span>
                <p className="font-bold text-slate-900 text-sm mt-0.5">{internship.title}</p>
                <div className="flex items-center gap-3 mt-1 text-xs text-slate-500">
                  <span>Discipline: {internship.discipline}</span>
                  <span>•</span>
                  <span>Program Fee: NPR {internship.fee.toLocaleString()}</span>
                </div>
              </div>

              {/* Enrollment Linkage */}
              <div className="border-t border-slate-100 pt-4 bg-slate-50/70 p-4 rounded-xl">
                <span className="text-[10px] uppercase font-bold text-slate-500 block">
                  Enrollment Record Status
                </span>
                {existingEnrollment ? (
                  <div className="flex items-center justify-between mt-1 text-xs">
                    <span className="font-semibold text-emerald-700 flex items-center gap-1.5">
                      <span className="material-symbols-outlined text-[16px]">check_circle</span>
                      Active Enrollment (ID: #{existingEnrollment.id})
                    </span>
                    <span className="text-slate-600">
                      Progress: {existingEnrollment.progressPercent}%
                    </span>
                  </div>
                ) : (
                  <p className="text-xs text-slate-500 mt-1 italic">
                    No active enrollment found. Approving this payment will atomically create the enrollment.
                  </p>
                )}
              </div>
            </div>

            {/* Transaction Data Card */}
            <div className="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
              <h2 className="text-sm font-bold text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                <span className="material-symbols-outlined text-primary text-[18px]">receipt</span>
                Transaction Information
              </h2>

              <div className="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <div>
                  <span className="text-[10px] uppercase font-bold text-slate-400 block">
                    Transaction Reference ID
                  </span>
                  <p className="font-mono font-bold text-slate-900 mt-0.5 text-sm bg-slate-50 p-2 rounded-lg border border-slate-200">
                    {payment.transactionId || 'Awaiting submission'}
                  </p>
                </div>
                <div>
                  <span className="text-[10px] uppercase font-bold text-slate-400 block">
                    Amount & Currency
                  </span>
                  <p className="font-black text-slate-900 mt-0.5 text-base text-emerald-800">
                    {payment.currency} {payment.amount.toLocaleString()}
                  </p>
                </div>
                <div>
                  <span className="text-[10px] uppercase font-bold text-slate-400 block">
                    Payment Transfer Date
                  </span>
                  <p className="text-slate-700 mt-0.5">{payment.paymentDate || '—'}</p>
                </div>
                <div>
                  <span className="text-[10px] uppercase font-bold text-slate-400 block">
                    Proof Submitted At
                  </span>
                  <p className="text-slate-700 mt-0.5">{payment.submittedAt || '—'}</p>
                </div>
              </div>

              {/* Resubmission History if present */}
              {payment.resubmissionHistory && payment.resubmissionHistory.length > 0 && (
                <div className="border-t border-slate-100 pt-4 space-y-2">
                  <span className="text-[10px] uppercase font-bold text-slate-400 block">
                    Resubmission Log ({payment.resubmissionHistory.length})
                  </span>
                  <div className="space-y-2 text-xs">
                    {payment.resubmissionHistory.map((item, idx) => (
                      <div key={idx} className="bg-slate-50 p-3 rounded-lg border border-slate-200">
                        <span className="text-slate-400 text-[10px] block">
                          Resubmitted on {item.resubmitted_at}
                        </span>
                        <p className="text-slate-700">
                          Previous TXN: <span className="font-mono">{item.previous_transaction_id || 'N/A'}</span>
                        </p>
                        {item.previous_admin_note && (
                          <p className="text-red-700 text-[11px] mt-0.5">
                            Rejection Note: {item.previous_admin_note}
                          </p>
                        )}
                      </div>
                    ))}
                  </div>
                </div>
              )}
            </div>
          </div>

          {/* Right Receipt & Evaluation Column */}
          <div className="lg:col-span-5 space-y-6">
            {/* Screenshot Viewer Card */}
            <div className="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
              <h2 className="text-sm font-bold text-slate-900 border-b border-slate-100 pb-3 flex items-center justify-between">
                <span className="flex items-center gap-2">
                  <span className="material-symbols-outlined text-primary text-[18px]">image</span>
                  Payment Receipt Proof
                </span>
                {payment.hasScreenshot && payment.screenshotUrl && (
                  <a
                    href={payment.screenshotUrl}
                    target="_blank"
                    rel="noreferrer"
                    className="text-xs text-primary font-semibold inline-flex items-center gap-1 hover:underline"
                  >
                    Open Full Image
                    <span className="material-symbols-outlined text-[14px]">open_in_new</span>
                  </a>
                )}
              </h2>

              {payment.hasScreenshot && payment.screenshotUrl ? (
                <div className="space-y-3">
                  <div
                    onClick={() => setModalOpen(true)}
                    className="relative cursor-pointer group rounded-xl overflow-hidden border border-slate-200 bg-slate-50 max-h-96 flex items-center justify-center p-2"
                  >
                    <img
                      src={payment.screenshotUrl}
                      alt="Payment Receipt"
                      className="max-h-80 w-auto object-contain rounded-lg group-hover:scale-105 transition-transform"
                    />
                    <div className="absolute inset-0 bg-slate-900/40 opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity text-white text-xs font-semibold gap-1.5">
                      <span className="material-symbols-outlined text-[18px]">zoom_in</span>
                      Click to Enlarge
                    </div>
                  </div>
                  <p className="text-[11px] text-slate-400 text-center">
                    Inspect transaction timestamp, sender/receiver names, and amounts.
                  </p>
                </div>
              ) : (
                <div className="p-8 text-center bg-slate-50 rounded-xl border border-dashed border-slate-200 text-slate-400 space-y-2">
                  <span className="material-symbols-outlined text-[36px]">image_not_supported</span>
                  <p className="text-xs font-medium">No receipt screenshot submitted yet.</p>
                </div>
              )}
            </div>

            {/* Decision & Action Card */}
            <div className="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
              <h2 className="text-sm font-bold text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                <span className="material-symbols-outlined text-primary text-[18px]">gavel</span>
                Evaluator Decision
              </h2>

              <div>
                <label htmlFor="adminNote" className="block text-xs font-semibold text-slate-700 mb-1.5">
                  Evaluator Note / Instructions
                </label>
                <textarea
                  id="adminNote"
                  rows={3}
                  value={adminNote}
                  onChange={(e) => setAdminNote(e.target.value)}
                  placeholder="Required if rejecting. Optional if approving (e.g., 'Verified via eSewa merchant portal #8392')."
                  className="w-full text-xs p-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-slate-800"
                />
              </div>

              <div className="flex flex-col gap-2 pt-2">
                <button
                  type="button"
                  onClick={handleApprove}
                  disabled={isProcessing}
                  className="w-full inline-flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl text-xs font-bold text-white bg-emerald-700 hover:bg-emerald-800 disabled:opacity-50 transition-colors shadow-xs"
                >
                  <span className="material-symbols-outlined text-[18px]">check_circle</span>
                  Approve Payment & Activate Enrollment
                </button>

                <button
                  type="button"
                  onClick={handleReject}
                  disabled={isProcessing}
                  className="w-full inline-flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl text-xs font-bold text-red-700 bg-red-50 hover:bg-red-100 border border-red-200 disabled:opacity-50 transition-colors"
                >
                  <span className="material-symbols-outlined text-[18px]">cancel</span>
                  Reject Submission
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>

      {/* Enlarged Screenshot Modal */}
      {modalOpen && payment.screenshotUrl && (
        <div
          className="fixed inset-0 z-50 bg-slate-950/80 backdrop-blur-sm flex items-center justify-center p-4"
          onClick={() => setModalOpen(false)}
        >
          <div
            className="max-w-4xl max-h-[90vh] bg-white rounded-2xl p-4 shadow-2xl relative overflow-auto"
            onClick={(e) => e.stopPropagation()}
          >
            <div className="flex items-center justify-between pb-3 border-b border-slate-100">
              <span className="text-xs font-bold text-slate-800">
                Receipt Screenshot — {payment.paymentReference}
              </span>
              <button
                type="button"
                onClick={() => setModalOpen(false)}
                className="text-slate-400 hover:text-slate-700 p-1 rounded-lg"
              >
                <span className="material-symbols-outlined text-[20px]">close</span>
              </button>
            </div>
            <div className="p-4 flex items-center justify-center">
              <img
                src={payment.screenshotUrl}
                alt="Enlarged Receipt"
                className="max-h-[75vh] w-auto object-contain rounded-lg"
              />
            </div>
          </div>
        </div>
      )}
    </AdminLayout>
  );
}
