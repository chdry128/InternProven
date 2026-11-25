import React, { useEffect, useRef, useState } from 'react';
import { Head, useForm, usePage, Link } from '@inertiajs/react';
import { AdminLayout } from '../../layouts/admin-layout';

interface Props {
  settings: {
    id: number;
    paymentMethodEnabled: boolean;
    merchantName?: string | null;
    providerName?: string | null;
    accountInformation?: string | null;
    qrImagePath?: string | null;
    qrImageUrl?: string | null;
    paymentInstructions?: string | null;
    updatedAt?: string | null;
  };
}

export default function PaymentSettings({ settings }: Props) {
  const { flash } = usePage<{ flash?: { success?: string; error?: string } }>().props;
  const [previewUrl, setPreviewUrl] = useState<string | null>(null);
  const [imageLoadFailed, setImageLoadFailed] = useState<boolean>(false);
  const fileInputRef = useRef<HTMLInputElement | null>(null);

  useEffect(() => {
    setImageLoadFailed(false);
  }, [settings.qrImageUrl]);

  const { data, setData, post, processing, errors } = useForm<{
    merchant_name: string;
    provider_name: string;
    account_information: string;
    payment_instructions: string;
    payment_method_enabled: boolean;
    qr_image: File | null;
  }>({
    merchant_name: settings.merchantName || '',
    provider_name: settings.providerName || '',
    account_information: settings.accountInformation || '',
    payment_instructions: settings.paymentInstructions || '',
    payment_method_enabled: settings.paymentMethodEnabled ?? true,
    qr_image: null,
  });

  const handleFileChange = (e: React.ChangeEvent<HTMLInputElement>) => {
    const file = e.target.files?.[0] || null;
    setData('qr_image', file);
    if (file) {
      setPreviewUrl(URL.createObjectURL(file));
    } else {
      setPreviewUrl(null);
    }
  };

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    post('/admin/settings/payments', {
      forceFormData: true,
      preserveScroll: true,
      onSuccess: () => {
        setPreviewUrl(null);
        setData('qr_image', null);
        if (fileInputRef.current) {
          fileInputRef.current.value = '';
        }
      },
    });
  };

  return (
    <AdminLayout currentPath="settings">
      <Head title="Payment Settings & QR Code | InternProven Admin" />

      <div className="max-w-5xl mx-auto space-y-6 pb-12">
        {/* Header */}
        <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
          <div>
            <h1 className="text-2xl font-bold text-slate-900 tracking-tight flex items-center gap-2">
              <span className="material-symbols-outlined text-primary text-[28px]">qr_code_2</span>
              Manual Payment Settings & QR
            </h1>
            <p className="text-sm text-slate-500 mt-1">
              Configure the platform's central QR payment method, receiving account details, and student instructions.
            </p>
          </div>
          <Link
            href="/admin/payments"
            className="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition-colors shadow-xs"
          >
            <span className="material-symbols-outlined text-[16px]">arrow_back</span>
            View Payments Queue
          </Link>
        </div>

        {/* Flash & Validation Notices */}
        {flash?.success && (
          <div className="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs sm:text-sm font-medium flex items-center gap-2.5 shadow-2xs">
            <span className="material-symbols-outlined text-emerald-600 text-[20px]">check_circle</span>
            <span>{flash.success}</span>
          </div>
        )}
        {(flash?.error || Object.keys(errors).length > 0) && (
          <div className="p-4 rounded-xl bg-red-50 border border-red-200 text-red-900 text-xs sm:text-sm font-medium flex items-center gap-2.5 shadow-2xs">
            <span className="material-symbols-outlined text-red-600 text-[20px]">error</span>
            <span>{flash?.error || Object.values(errors)[0]}</span>
          </div>
        )}

        <form onSubmit={handleSubmit} className="grid grid-cols-1 lg:grid-cols-12 gap-6">
          {/* Left Column: QR Code Image & Preview */}
          <div className="lg:col-span-5 space-y-6">
            <div className="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-5">
              <h2 className="text-sm font-bold text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                <span className="material-symbols-outlined text-primary text-[18px]">photo_camera</span>
                Central Payment QR Code
              </h2>

              {/* QR Preview Box */}
              <div className="bg-slate-50 p-6 rounded-2xl border border-slate-200 text-center">
                {previewUrl ? (
                  <div className="space-y-2">
                    <img
                      src={previewUrl}
                      alt="New QR Preview"
                      className="w-52 h-52 object-contain rounded-xl mx-auto bg-white p-3 border border-emerald-500 shadow-sm"
                    />
                    <span className="inline-block text-xs font-semibold text-emerald-700">
                      New image selected — click Save Payment Settings to publish
                    </span>
                  </div>
                ) : settings.qrImageUrl && !imageLoadFailed ? (
                  <div className="space-y-2">
                    <img
                      key={settings.qrImageUrl}
                      src={settings.qrImageUrl}
                      alt="Current QR Code"
                      onError={() => setImageLoadFailed(true)}
                      className="w-52 h-52 object-contain rounded-xl mx-auto bg-white p-3 border border-slate-200 shadow-sm"
                    />
                    <span className="inline-block text-xs text-slate-500">
                      Active QR Code displayed to students
                    </span>
                  </div>
                ) : (
                  <div className="w-52 h-52 bg-slate-100 rounded-xl flex flex-col items-center justify-center text-slate-400 mx-auto border-2 border-dashed border-slate-300 px-3">
                    <span className="material-symbols-outlined text-[54px]">qr_code</span>
                    <span className="text-xs font-medium mt-1">
                      {imageLoadFailed ? 'QR Image File Missing — Upload Again' : 'No QR Code Uploaded'}
                    </span>
                  </div>
                )}
              </div>

              {/* Upload QR Control */}
              <div>
                <label className="block text-xs font-semibold text-slate-700 mb-1.5">
                  Upload / Replace QR Image
                </label>
                <input
                  ref={fileInputRef}
                  type="file"
                  accept="image/png,image/jpeg,image/jpg,image/webp"
                  onChange={handleFileChange}
                  className="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-primary-container/20 file:text-primary hover:file:bg-primary-container/40 cursor-pointer"
                />
                {errors.qr_image && (
                  <p className="text-xs text-red-600 mt-1">{errors.qr_image}</p>
                )}
                <p className="text-[11px] text-slate-400 mt-1">
                  Supported formats: PNG, JPG, WEBP. Max size: 5MB.
                </p>
              </div>

              {settings.updatedAt && (
                <div className="text-[11px] text-slate-400 pt-3 border-t border-slate-100">
                  Last updated: {settings.updatedAt}
                </div>
              )}
            </div>
          </div>

          {/* Right Column: Account Details & Instructions */}
          <div className="lg:col-span-7 space-y-6">
            <div className="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-5">
              <h2 className="text-sm font-bold text-slate-900 border-b border-slate-100 pb-3 flex items-center justify-between">
                <span className="flex items-center gap-2">
                  <span className="material-symbols-outlined text-primary text-[18px]">account_balance</span>
                  Merchant Account Information
                </span>

                {/* Method Active Toggle */}
                <label className="inline-flex items-center gap-2 cursor-pointer text-xs font-semibold text-slate-700">
                  <input
                    type="checkbox"
                    checked={data.payment_method_enabled}
                    onChange={(e) => setData('payment_method_enabled', e.target.checked)}
                    className="w-4 h-4 text-primary rounded border-slate-300 focus:ring-primary"
                  />
                  <span>Payment Gateway Enabled</span>
                </label>
              </h2>

              {/* Merchant Name */}
              <div>
                <label htmlFor="merchant_name" className="block text-xs font-semibold text-slate-700 mb-1.5">
                  Merchant / Organization Name <span className="text-red-500">*</span>
                </label>
                <input
                  id="merchant_name"
                  type="text"
                  required
                  value={data.merchant_name}
                  onChange={(e) => setData('merchant_name', e.target.value)}
                  placeholder="e.g. InternProven Global Tech"
                  className={`w-full text-xs px-3.5 py-2.5 rounded-xl border ${
                    errors.merchant_name ? 'border-red-500 bg-red-50/20' : 'border-slate-300'
                  } focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary`}
                />
                {errors.merchant_name && (
                  <p className="text-xs text-red-600 mt-1">{errors.merchant_name}</p>
                )}
              </div>

              {/* Provider Name */}
              <div>
                <label htmlFor="provider_name" className="block text-xs font-semibold text-slate-700 mb-1.5">
                  Payment Provider / Network <span className="text-red-500">*</span>
                </label>
                <input
                  id="provider_name"
                  type="text"
                  required
                  value={data.provider_name}
                  onChange={(e) => setData('provider_name', e.target.value)}
                  placeholder="e.g. Fonepay QR / eSewa / Khalti / NIC ASIA Bank"
                  className={`w-full text-xs px-3.5 py-2.5 rounded-xl border ${
                    errors.provider_name ? 'border-red-500 bg-red-50/20' : 'border-slate-300'
                  } focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary`}
                />
                {errors.provider_name && (
                  <p className="text-xs text-red-600 mt-1">{errors.provider_name}</p>
                )}
              </div>

              {/* Account Information */}
              <div>
                <label htmlFor="account_information" className="block text-xs font-semibold text-slate-700 mb-1.5">
                  Account Number / Wallet ID (Optional Fallback)
                </label>
                <input
                  id="account_information"
                  type="text"
                  value={data.account_information}
                  onChange={(e) => setData('account_information', e.target.value)}
                  placeholder="e.g. A/C 01928301928301 or 98XXXXXXXX"
                  className="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary font-mono"
                />
                <p className="text-[11px] text-slate-400 mt-1">
                  Displayed alongside QR for students who prefer manual bank transfer.
                </p>
              </div>

              {/* Payment Instructions */}
              <div>
                <label htmlFor="payment_instructions" className="block text-xs font-semibold text-slate-700 mb-1.5">
                  Payment Instructions for Students <span className="text-red-500">*</span>
                </label>
                <textarea
                  id="payment_instructions"
                  rows={4}
                  required
                  value={data.payment_instructions}
                  onChange={(e) => setData('payment_instructions', e.target.value)}
                  placeholder="Write clear instructions for students on how to pay, what remarks to include, and what screenshot is required."
                  className={`w-full text-xs p-3 rounded-xl border ${
                    errors.payment_instructions ? 'border-red-500 bg-red-50/20' : 'border-slate-300'
                  } focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary`}
                />
                {errors.payment_instructions && (
                  <p className="text-xs text-red-600 mt-1">{errors.payment_instructions}</p>
                )}
              </div>

              {/* Submit Button */}
              <div className="pt-2">
                <button
                  type="submit"
                  disabled={processing}
                  className="w-full inline-flex items-center justify-center gap-2 py-3 px-4 rounded-xl text-xs font-bold text-white bg-primary hover:bg-primary/90 disabled:opacity-50 transition-colors shadow-sm"
                >
                  {processing ? (
                    <>
                      <span className="inline-block animate-spin rounded-full h-4 w-4 border-2 border-white border-t-transparent" />
                      <span>Saving Settings...</span>
                    </>
                  ) : (
                    <>
                      <span className="material-symbols-outlined text-[18px]">save</span>
                      <span>Save Payment Settings</span>
                    </>
                  )}
                </button>
              </div>
            </div>
          </div>
        </form>
      </div>
    </AdminLayout>
  );
}

