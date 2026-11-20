import React from 'react';
import { Head, Link, useForm } from '@inertiajs/react';
import { AdminLayout } from '../../layouts/admin-layout';
import {
  Settings,
  ArrowLeft,
  Building,
  UserCheck,
  Mail,
  Phone,
  MapPin,
  Globe,
  Save,
  CheckCircle2,
  FileText
} from 'lucide-react';

interface Props {
  settings: {
    id: number;
    issuerName: string;
    signatoryName: string;
    signatoryDesignation: string;
    officialEmail: string;
    contactPhone?: string | null;
    companyAddress: string;
    websiteUrl: string;
    updatedAt?: string | null;
  };
}

export default function OfferLetterSettingsPage({ settings }: Props) {
  const { data, setData, post, processing, errors, recentlySuccessful } = useForm({
    issuer_name: settings.issuerName || 'InternProven',
    signatory_name: settings.signatoryName || 'Admissions & Academic Board',
    signatory_designation: settings.signatoryDesignation || 'Program Coordinator',
    official_email: settings.officialEmail || 'admissions@internproven.in',
    contact_phone: settings.contactPhone || '+977-1-4790000',
    company_address: settings.companyAddress || 'Kathmandu, Nepal',
    website_url: settings.websiteUrl || 'https://internproven.in',
  });

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    post('/admin/settings/offer-letters');
  };

  return (
    <AdminLayout>
      <Head title="Offer Letter Signatory Settings | InternProven Admin" />

      <div className="max-w-4xl space-y-6">
        {/* Top Header */}
        <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-2 border-b border-outline-variant/30">
          <div className="flex items-center gap-3">
            <Link
              href="/admin/offer-letters"
              className="p-2 rounded-xl bg-surface-container-low hover:bg-surface-container text-secondary hover:text-on-surface transition-colors"
              title="Back to Offer Letters"
            >
              <ArrowLeft className="w-5 h-5" />
            </Link>
            <div>
              <div className="flex items-center gap-2">
                <Settings className="w-6 h-6 text-primary" />
                <h1 className="font-headline-sm text-headline-sm text-on-surface font-bold">
                  Offer Letter Settings
                </h1>
              </div>
              <p className="font-body-sm text-body-sm text-secondary mt-0.5">
                Configure the institutional credentials, authorized signatories, and contact details stamped on every issued PDF.
              </p>
            </div>
          </div>

          {recentlySuccessful && (
            <div className="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-emerald-100 text-emerald-800 text-xs font-semibold">
              <CheckCircle2 className="w-4 h-4 text-emerald-600" />
              <span>Settings Saved!</span>
            </div>
          )}
        </div>

        <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
          {/* Main Form */}
          <div className="lg:col-span-2">
            <form onSubmit={handleSubmit} className="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 p-6 shadow-2xs space-y-5">
              <h2 className="text-base font-bold text-on-surface flex items-center gap-2 border-b border-outline-variant/20 pb-3">
                <Building className="w-4 h-4 text-primary" />
                <span>Signatory &amp; Directorate Configuration</span>
              </h2>

              {/* Issuer Name */}
              <div>
                <label className="block text-xs font-bold text-on-surface uppercase tracking-wider mb-1.5">
                  Issuing Organization Name <span className="text-rose-500">*</span>
                </label>
                <div className="relative">
                  <Building className="w-4 h-4 text-secondary absolute left-3.5 top-1/2 -translate-y-1/2" />
                  <input
                    type="text"
                    required
                    value={data.issuer_name}
                    onChange={(e) => setData('issuer_name', e.target.value)}
                    className="w-full pl-10 pr-4 py-2.5 rounded-lg bg-surface-container-low border border-outline-variant/40 text-sm focus:outline-none focus:ring-2 focus:ring-primary text-on-surface font-medium"
                    placeholder="e.g. InternProven"
                  />
                </div>
                {errors.issuer_name && <p className="text-xs text-rose-600 mt-1">{errors.issuer_name}</p>}
              </div>

              {/* Signatory Name & Designation */}
              <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                  <label className="block text-xs font-bold text-on-surface uppercase tracking-wider mb-1.5">
                    Authorized Signatory <span className="text-rose-500">*</span>
                  </label>
                  <div className="relative">
                    <UserCheck className="w-4 h-4 text-secondary absolute left-3.5 top-1/2 -translate-y-1/2" />
                    <input
                      type="text"
                      required
                      value={data.signatory_name}
                      onChange={(e) => setData('signatory_name', e.target.value)}
                      className="w-full pl-10 pr-4 py-2.5 rounded-lg bg-surface-container-low border border-outline-variant/40 text-sm focus:outline-none focus:ring-2 focus:ring-primary text-on-surface font-medium"
                      placeholder="e.g. Admissions & Academic Board"
                    />
                  </div>
                  {errors.signatory_name && <p className="text-xs text-rose-600 mt-1">{errors.signatory_name}</p>}
                </div>

                <div>
                  <label className="block text-xs font-bold text-on-surface uppercase tracking-wider mb-1.5">
                    Signatory Designation <span className="text-rose-500">*</span>
                  </label>
                  <input
                    type="text"
                    required
                    value={data.signatory_designation}
                    onChange={(e) => setData('signatory_designation', e.target.value)}
                    className="w-full px-4 py-2.5 rounded-lg bg-surface-container-low border border-outline-variant/40 text-sm focus:outline-none focus:ring-2 focus:ring-primary text-on-surface font-medium"
                    placeholder="e.g. Program Coordinator"
                  />
                  {errors.signatory_designation && <p className="text-xs text-rose-600 mt-1">{errors.signatory_designation}</p>}
                </div>
              </div>

              {/* Email & Phone */}
              <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                  <label className="block text-xs font-bold text-on-surface uppercase tracking-wider mb-1.5">
                    Admissions Email <span className="text-rose-500">*</span>
                  </label>
                  <div className="relative">
                    <Mail className="w-4 h-4 text-secondary absolute left-3.5 top-1/2 -translate-y-1/2" />
                    <input
                      type="email"
                      required
                      value={data.official_email}
                      onChange={(e) => setData('official_email', e.target.value)}
                      className="w-full pl-10 pr-4 py-2.5 rounded-lg bg-surface-container-low border border-outline-variant/40 text-sm focus:outline-none focus:ring-2 focus:ring-primary text-on-surface font-medium"
                      placeholder="admissions@internproven.in"
                    />
                  </div>
                  {errors.official_email && <p className="text-xs text-rose-600 mt-1">{errors.official_email}</p>}
                </div>

                <div>
                  <label className="block text-xs font-bold text-on-surface uppercase tracking-wider mb-1.5">
                    Contact Phone
                  </label>
                  <div className="relative">
                    <Phone className="w-4 h-4 text-secondary absolute left-3.5 top-1/2 -translate-y-1/2" />
                    <input
                      type="text"
                      value={data.contact_phone}
                      onChange={(e) => setData('contact_phone', e.target.value)}
                      className="w-full pl-10 pr-4 py-2.5 rounded-lg bg-surface-container-low border border-outline-variant/40 text-sm focus:outline-none focus:ring-2 focus:ring-primary text-on-surface font-medium"
                      placeholder="+977-1-4790000"
                    />
                  </div>
                  {errors.contact_phone && <p className="text-xs text-rose-600 mt-1">{errors.contact_phone}</p>}
                </div>
              </div>

              {/* Address & Website */}
              <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                  <label className="block text-xs font-bold text-on-surface uppercase tracking-wider mb-1.5">
                    Directorate Address <span className="text-rose-500">*</span>
                  </label>
                  <div className="relative">
                    <MapPin className="w-4 h-4 text-secondary absolute left-3.5 top-1/2 -translate-y-1/2" />
                    <input
                      type="text"
                      required
                      value={data.company_address}
                      onChange={(e) => setData('company_address', e.target.value)}
                      className="w-full pl-10 pr-4 py-2.5 rounded-lg bg-surface-container-low border border-outline-variant/40 text-sm focus:outline-none focus:ring-2 focus:ring-primary text-on-surface font-medium"
                      placeholder="Kathmandu, Nepal"
                    />
                  </div>
                  {errors.company_address && <p className="text-xs text-rose-600 mt-1">{errors.company_address}</p>}
                </div>

                <div>
                  <label className="block text-xs font-bold text-on-surface uppercase tracking-wider mb-1.5">
                    Platform Website URL <span className="text-rose-500">*</span>
                  </label>
                  <div className="relative">
                    <Globe className="w-4 h-4 text-secondary absolute left-3.5 top-1/2 -translate-y-1/2" />
                    <input
                      type="url"
                      required
                      value={data.website_url}
                      onChange={(e) => setData('website_url', e.target.value)}
                      className="w-full pl-10 pr-4 py-2.5 rounded-lg bg-surface-container-low border border-outline-variant/40 text-sm focus:outline-none focus:ring-2 focus:ring-primary text-on-surface font-medium"
                      placeholder="https://internproven.in"
                    />
                  </div>
                  {errors.website_url && <p className="text-xs text-rose-600 mt-1">{errors.website_url}</p>}
                </div>
              </div>

              {/* Submit Button */}
              <div className="pt-4 border-t border-outline-variant/20 flex items-center justify-end">
                <button
                  type="submit"
                  disabled={processing}
                  className="inline-flex items-center gap-2 px-6 py-2.5 bg-primary text-on-primary rounded-xl text-sm font-semibold hover:bg-primary-container transition-colors shadow-2xs disabled:opacity-50"
                >
                  <Save className="w-4 h-4" />
                  <span>{processing ? 'Saving Changes...' : 'Save Settings'}</span>
                </button>
              </div>
            </form>
          </div>

          {/* Live Preview Card */}
          <div className="space-y-4">
            <div className="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 p-5 shadow-2xs space-y-4">
              <h3 className="text-xs font-bold uppercase tracking-wider text-secondary flex items-center gap-1.5">
                <FileText className="w-4 h-4 text-primary" />
                <span>PDF Signature Block Preview</span>
              </h3>

              <div className="p-4 bg-slate-50 rounded-xl border border-slate-200 text-xs text-slate-700 space-y-2">
                <div className="text-[11px] text-slate-500">Sincerely &amp; with warm regards,</div>
                <div className="font-bold text-sm text-[#142B4A]">{data.signatory_name || 'Admissions & Academic Board'}</div>
                <div className="font-semibold text-xs text-[#187A63]">{data.signatory_designation || 'Program Coordinator'}</div>
                <div className="text-[11px] text-slate-500">{data.issuer_name || 'InternProven'} Directorate</div>

                <div className="pt-2 border-t border-slate-200/80 text-[10px] text-slate-400">
                  {data.company_address} &bull; {data.official_email}
                </div>
              </div>

              <div className="text-[11px] text-secondary leading-relaxed">
                Changes to these settings apply immediately to all newly issued offer letters and regeneration cycles.
              </div>
            </div>
          </div>
        </div>
      </div>
    </AdminLayout>
  );
}
