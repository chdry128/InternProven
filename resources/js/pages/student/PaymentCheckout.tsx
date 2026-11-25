import React, { useEffect, useState } from 'react';
import { Head, useForm, Link } from '@inertiajs/react';
import { StudentLayout } from '../../layouts/student-layout';

interface Props {
  payment: {
    id: number;
    paymentReference: string;
    reference?: string;
    payment_reference?: string;
    amount: number;
    currency: string;
    status: 'pending' | 'under_review' | 'approved' | 'rejected';
    transactionId?: string | null;
    paymentDate?: string | null;
    submittedAt?: string | null;
    adminNote?: string | null;
    hasScreenshot: boolean;
    resubmissionCount: number;
  };
  internship: {
    id: number;
    slug: string;
    title: string;
    discipline: string;
    estimatedDuration?: string;
    description?: string;
    shortDescription?: string;
  };
  settings: {
    merchantName?: string;
    providerName?: string;
    accountInformation?: string;
    paymentInstructions?: string;
    qrImageUrl?: string;
    paymentMethodEnabled: boolean;
  };
}

export default function PaymentCheckout({ payment, internship, settings }: Props) {
  const [previewUrl, setPreviewUrl] = useState<string | null>(null);
  const [qrLoadFailed, setQrLoadFailed] = useState<boolean>(false);
  const paymentRef = payment.paymentReference || payment.reference || payment.payment_reference || '';

  useEffect(() => {
    setQrLoadFailed(false);
  }, [settings.qrImageUrl]);

  const { data, setData, post, processing, errors } = useForm<{
    transaction_id: string;
    payment_date: string;
    screenshot: File | null;
  }>({
    transaction_id: payment.transactionId || '',
    payment_date: payment.paymentDate || new Date().toISOString().split('T')[0],
    screenshot: null,
  });

  const handleFileChange = (e: React.ChangeEvent<HTMLInputElement>) => {
    const file = e.target.files?.[0] || null;
    setData('screenshot', file);
    if (file) {
      const url = URL.createObjectURL(file);
      setPreviewUrl(url);
    } else {
      setPreviewUrl(null);
    }
  };

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    post(`/payments/checkout/${paymentRef}`, {
      forceFormData: true,
      preserveScroll: true,
    });
  };

  const getStatusBadge = () => {
    switch (payment.status) {
      case 'pending':
        return (
          <span className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 border border-amber-200">
            <span className="material-symbols-outlined text-[15px]">hourglass_empty</span>
            Awaiting Payment Proof
          </span>
        );
      case 'under_review':
        return (
          <span className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800 border border-blue-200">
            <span className="material-symbols-outlined text-[15px]">pending_actions</span>
            Verification Under Review
          </span>
        );
      case 'rejected':
        return (
          <span className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800 border border-red-200">
            <span className="material-symbols-outlined text-[15px]">cancel</span>
            Rejected — Resubmission Needed
          </span>
        );
      case 'approved':
        return (
          <span className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200">
            <span className="material-symbols-outlined text-[15px]">check_circle</span>
            Payment Verified & Active
          </span>
        );
    }
  };

  return (
    <StudentLayout currentPath="payment_checkout">
      <Head title={`Enrollment Payment - ${internship.title} | InternProven`} />

      <div className="max-w-6xl mx-auto space-y-6 pb-12">
        {/* Navigation Breadcrumb & Back Link */}
        <div className="flex items-center justify-between">
          <Link
            href={`/internships/${internship.slug}`}
            className="inline-flex items-center gap-2 text-sm font-medium text-slate-600 hover:text-slate-900 transition-colors"
          >
            <span className="material-symbols-outlined text-[18px]">arrow_back</span>
            Back to Internship Details
          </Link>
          <div className="flex items-center gap-2">
            <span className="text-xs font-mono bg-slate-100 text-slate-700 px-2.5 py-1 rounded-md border border-slate-200">
              Ref: {paymentRef}
            </span>
            {getStatusBadge()}
          </div>
        </div>

        {/* Rejection Notice Banner */}
        {payment.status === 'rejected' && (
          <div className="p-4 rounded-xl bg-red-50 border border-red-200 text-red-900 flex items-start gap-3 shadow-xs">
            <span className="material-symbols-outlined text-red-600 text-[24px] shrink-0 mt-0.5">
              error
            </span>
            <div className="space-y-1">
              <h3 className="font-semibold text-sm">Previous Payment Submission Rejected</h3>
              <p className="text-xs text-red-800">
                Reason from Evaluator: <strong>{payment.adminNote || 'Transaction details could not be verified.'}</strong>
              </p>
              <p className="text-xs text-red-700 mt-1">
                Please re-verify your transaction reference number and re-upload a clear transfer receipt screenshot below.
              </p>
            </div>
          </div>
        )}

        {/* Under Review Notice Banner */}
        {payment.status === 'under_review' && (
          <div className="p-4 rounded-xl bg-blue-50 border border-blue-200 text-blue-900 flex items-start gap-3 shadow-xs">
            <span className="material-symbols-outlined text-blue-600 text-[24px] shrink-0 mt-0.5">
              info
            </span>
            <div className="space-y-1">
              <h3 className="font-semibold text-sm">Payment Proof Submitted</h3>
              <p className="text-xs text-blue-800">
                Your payment of <strong>{payment.currency} {payment.amount.toLocaleString()}</strong> is queued for manual admin verification.
                Verification is typically completed within 12 to 24 hours.
              </p>
              <p className="text-xs text-blue-700 mt-1">
                Submitted Reference: <span className="font-mono font-medium">{payment.transactionId}</span> on {payment.paymentDate}. You can update details below if needed.
              </p>
            </div>
          </div>
        )}

        {/* 2-Column Grid */}
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-6">
          {/* Left Column: Internship & Price Summary */}
          <div className="lg:col-span-5 space-y-6">
            <div className="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-5">
              <div>
                <span className="inline-block text-[11px] font-semibold text-emerald-800 bg-emerald-50 px-2.5 py-1 rounded-md uppercase tracking-wider mb-2">
                  {internship.discipline}
                </span>
                <h1 className="text-xl font-bold text-slate-900 leading-snug">
                  {internship.title}
                </h1>
                <p className="text-xs text-slate-500 mt-1 line-clamp-3">
                  {internship.shortDescription || internship.description}
                </p>
              </div>

              <div className="border-t border-slate-100 pt-4 space-y-3">
                <div className="flex justify-between items-center text-sm text-slate-600">
                  <span>Program Access</span>
                  <span className="font-medium text-slate-900">Full Internship Access</span>
                </div>
                {internship.estimatedDuration && (
                  <div className="flex justify-between items-center text-sm text-slate-600">
                    <span>Estimated Duration</span>
                    <span className="font-medium text-slate-900">{internship.estimatedDuration}</span>
                  </div>
                )}
                <div className="flex justify-between items-center text-sm text-slate-600">
                  <span>Certificate of Completion</span>
                  <span className="font-medium text-emerald-700">Included (QR-Verifiable)</span>
                </div>
                <div className="flex justify-between items-center text-sm text-slate-600">
                  <span>Skill Passport Badge</span>
                  <span className="font-medium text-emerald-700">Included</span>
                </div>
              </div>

              {/* Total Price Card */}
              <div className="bg-slate-50 rounded-xl p-4 border border-slate-200/80">
                <div className="flex items-baseline justify-between">
                  <span className="text-xs font-medium text-slate-600 uppercase tracking-wide">
                    Enrollment Fee
                  </span>
                  <div className="text-right">
                    <span className="text-2xl font-black text-slate-900 tracking-tight">
                      {payment.currency} {payment.amount.toLocaleString()}
                    </span>
                    <p className="text-[11px] text-slate-500">One-time payment • No recurring fees</p>
                  </div>
                </div>
              </div>

              {/* Security & Verification Guarantee */}
              <div className="space-y-2 text-xs text-slate-500 pt-2 border-t border-slate-100">
                <div className="flex items-center gap-2">
                  <span className="material-symbols-outlined text-[16px] text-emerald-600">verified_user</span>
                  <span>Human-verified enrollment security</span>
                </div>
                <div className="flex items-center gap-2">
                  <span className="material-symbols-outlined text-[16px] text-emerald-600">lock</span>
                  <span>Direct QR payment with no middleman card fees</span>
                </div>
              </div>
            </div>

            {/* QR Payment Instructions Card */}
            <div className="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
              <h2 className="font-semibold text-slate-900 text-sm flex items-center gap-2">
                <span className="material-symbols-outlined text-[18px] text-emerald-700">help_outline</span>
                Payment Steps
              </h2>
              <ol className="space-y-3 text-xs text-slate-600 list-decimal list-inside leading-relaxed">
                <li>Open your banking app, <strong>eSewa</strong>, <strong>Khalti</strong>, or <strong>Fonepay</strong>.</li>
                <li>Scan the QR code on the right, or enter the merchant account details.</li>
                <li>Transfer exactly <strong>{payment.currency} {payment.amount.toLocaleString()}</strong>.</li>
                <li>In the remarks or notes field, include reference <strong>{payment.paymentReference}</strong>.</li>
                <li>Save or capture a clear screenshot of the transfer receipt showing the transaction ID and timestamp.</li>
                <li>Fill out the proof submission form on the right.</li>
              </ol>
            </div>
          </div>

          {/* Right Column: QR Code & Verification Form */}
          <div className="lg:col-span-7 space-y-6">
            {/* Merchant QR Card */}
            <div className="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
              <div className="flex flex-col sm:flex-row items-center gap-6">
                {/* QR Code Container */}
                <div className="shrink-0 bg-slate-50 p-4 rounded-xl border border-slate-200 text-center shadow-xs">
                  {settings.qrImageUrl && !qrLoadFailed ? (
                    <img
                      key={settings.qrImageUrl}
                      src={settings.qrImageUrl}
                      alt="Scan to Pay QR Code"
                      onError={() => setQrLoadFailed(true)}
                      className="w-48 h-48 object-contain rounded-lg mx-auto bg-white p-2 border border-slate-200"
                    />
                  ) : (
                    <div className="w-48 h-48 bg-slate-100 rounded-lg flex flex-col items-center justify-center text-slate-400 p-4 border border-dashed border-slate-300">
                      <span className="material-symbols-outlined text-[48px]">qr_code_2</span>
                      <span className="text-xs font-medium mt-1">
                        {qrLoadFailed ? 'Use Merchant Account Details →' : 'Official Payment QR'}
                      </span>
                    </div>
                  )}
                  <span className="inline-block mt-2 text-[11px] font-semibold text-slate-500">
                    Scan with any banking / wallet app
                  </span>
                </div>

                {/* Account Details */}
                <div className="flex-1 space-y-3 text-sm">
                  <div>
                    <span className="text-[11px] uppercase font-semibold text-slate-400 tracking-wider">
                      Merchant Name
                    </span>
                    <p className="font-bold text-slate-900 text-base">
                      {settings.merchantName || 'InternProven Virtual Internships'}
                    </p>
                  </div>
                  <div>
                    <span className="text-[11px] uppercase font-semibold text-slate-400 tracking-wider">
                      Provider / Network
                    </span>
                    <p className="font-medium text-slate-700">
                      {settings.providerName || 'Fonepay / eSewa / Mobile Banking'}
                    </p>
                  </div>
                  {settings.accountInformation && (
                    <div>
                      <span className="text-[11px] uppercase font-semibold text-slate-400 tracking-wider">
                        Account / Wallet ID
                      </span>
                      <p className="font-mono text-xs font-semibold bg-slate-100 text-slate-800 p-2 rounded-lg border border-slate-200 mt-0.5 select-all">
                        {settings.accountInformation}
                      </p>
                    </div>
                  )}
                  {settings.paymentInstructions && (
                    <p className="text-xs text-slate-500 whitespace-pre-line bg-amber-50/60 p-2.5 rounded-lg border border-amber-200/60">
                      {settings.paymentInstructions}
                    </p>
                  )}
                </div>
              </div>
            </div>

            {/* Proof Submission Form */}
            <div className="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-6">
              <div className="border-b border-slate-100 pb-4">
                <h2 className="text-base font-bold text-slate-900 flex items-center gap-2">
                  <span className="material-symbols-outlined text-emerald-700 text-[20px]">receipt_long</span>
                  {payment.status === 'pending'
                    ? 'Submit Payment Proof'
                    : payment.status === 'rejected'
                    ? 'Resubmit Payment Proof'
                    : 'Update Payment Submission'}
                </h2>
                <p className="text-xs text-slate-500 mt-0.5">
                  Enter the transaction ID provided by your wallet or bank and upload the transfer receipt screenshot.
                </p>
              </div>

              <form onSubmit={handleSubmit} className="space-y-5">
                {/* Transaction ID */}
                <div>
                  <label htmlFor="transaction_id" className="block text-xs font-semibold text-slate-700 mb-1.5">
                    Transaction Reference / ID <span className="text-red-500">*</span>
                  </label>
                  <input
                    id="transaction_id"
                    type="text"
                    required
                    value={data.transaction_id}
                    onChange={(e) => setData('transaction_id', e.target.value)}
                    placeholder="e.g. TXN9823412 or FNP-18293048"
                    className={`w-full text-sm px-3.5 py-2.5 rounded-xl border ${
                      errors.transaction_id ? 'border-red-500 bg-red-50/20' : 'border-slate-300'
                    } focus:outline-none focus:ring-2 focus:ring-emerald-600/30 focus:border-emerald-600 font-mono`}
                  />
                  {errors.transaction_id && (
                    <p className="text-xs text-red-600 mt-1">{errors.transaction_id}</p>
                  )}
                  <p className="text-[11px] text-slate-400 mt-1">
                    Found on your payment confirmation screen or SMS from your bank/wallet.
                  </p>
                </div>

                {/* Payment Date */}
                <div>
                  <label htmlFor="payment_date" className="block text-xs font-semibold text-slate-700 mb-1.5">
                    Payment Date <span className="text-red-500">*</span>
                  </label>
                  <input
                    id="payment_date"
                    type="date"
                    required
                    max={new Date().toISOString().split('T')[0]}
                    value={data.payment_date}
                    onChange={(e) => setData('payment_date', e.target.value)}
                    className={`w-full text-sm px-3.5 py-2.5 rounded-xl border ${
                      errors.payment_date ? 'border-red-500 bg-red-50/20' : 'border-slate-300'
                    } focus:outline-none focus:ring-2 focus:ring-emerald-600/30 focus:border-emerald-600`}
                  />
                  {errors.payment_date && (
                    <p className="text-xs text-red-600 mt-1">{errors.payment_date}</p>
                  )}
                </div>

                {/* Payment Receipt Screenshot */}
                <div>
                  <label htmlFor="screenshot" className="block text-xs font-semibold text-slate-700 mb-1.5">
                    Payment Receipt Screenshot <span className="text-red-500">*</span>
                  </label>
                  <div className="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-slate-300 border-dashed rounded-xl hover:border-emerald-600 transition-colors bg-slate-50/50">
                    <div className="space-y-2 text-center">
                      <span className="material-symbols-outlined text-[36px] text-slate-400">
                        add_photo_alternate
                      </span>
                      <div className="flex text-xs text-slate-600 justify-center">
                        <label
                          htmlFor="screenshot"
                          className="relative cursor-pointer font-semibold text-emerald-700 hover:text-emerald-800 focus-within:outline-none"
                        >
                          <span>Upload a file</span>
                          <input
                            id="screenshot"
                            name="screenshot"
                            type="file"
                            accept="image/png,image/jpeg,image/jpg,image/webp"
                            className="sr-only"
                            onChange={handleFileChange}
                          />
                        </label>
                        <p className="pl-1">or drag and drop</p>
                      </div>
                      <p className="text-[11px] text-slate-400">PNG, JPG, WEBP up to 10MB</p>
                    </div>
                  </div>
                  {errors.screenshot && (
                    <p className="text-xs text-red-600 mt-1">{errors.screenshot}</p>
                  )}

                  {/* Screenshot Preview */}
                  {previewUrl && (
                    <div className="mt-3 p-3 bg-slate-50 rounded-xl border border-slate-200 flex items-center justify-between">
                      <div className="flex items-center gap-3">
                        <img
                          src={previewUrl}
                          alt="Screenshot Preview"
                          className="w-12 h-12 object-cover rounded-lg border border-slate-200"
                        />
                        <div className="text-xs">
                          <p className="font-semibold text-slate-800">New Receipt Selected</p>
                          <p className="text-slate-400">{data.screenshot?.name}</p>
                        </div>
                      </div>
                      <button
                        type="button"
                        onClick={() => {
                          setData('screenshot', null);
                          setPreviewUrl(null);
                        }}
                        className="text-xs text-red-600 hover:text-red-800 font-medium"
                      >
                        Remove
                      </button>
                    </div>
                  )}

                  {/* Previously Uploaded Receipt */}
                  {!previewUrl && payment.hasScreenshot && (
                    <div className="mt-3 p-3 bg-slate-50 rounded-xl border border-slate-200 flex items-center justify-between text-xs">
                      <div className="flex items-center gap-2 text-slate-700">
                        <span className="material-symbols-outlined text-emerald-600 text-[18px]">
                          check_circle
                        </span>
                        <span>Current uploaded receipt on file</span>
                      </div>
                      <a
                        href={`/payments/${paymentRef}/screenshot`}
                        target="_blank"
                        rel="noreferrer"
                        className="text-emerald-700 hover:text-emerald-800 font-semibold inline-flex items-center gap-1"
                      >
                        View Receipt
                        <span className="material-symbols-outlined text-[14px]">open_in_new</span>
                      </a>
                    </div>
                  )}
                </div>

                {/* Submit Action */}
                <div className="pt-2">
                  <button
                    type="submit"
                    disabled={processing}
                    className="w-full inline-flex items-center justify-center gap-2 py-3 px-4 rounded-xl font-semibold text-sm text-white bg-emerald-700 hover:bg-emerald-800 active:scale-[0.99] transition-all disabled:opacity-60 disabled:cursor-not-allowed shadow-sm"
                  >
                    {processing ? (
                      <>
                        <span className="inline-block animate-spin rounded-full h-4 w-4 border-2 border-white border-t-transparent" />
                        <span>Submitting Verification...</span>
                      </>
                    ) : (
                      <>
                        <span className="material-symbols-outlined text-[18px]">send</span>
                        <span>
                          {payment.status === 'pending'
                            ? 'Submit Payment for Verification'
                            : 'Update Payment Proof'}
                        </span>
                      </>
                    )}
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </StudentLayout>
  );
}

