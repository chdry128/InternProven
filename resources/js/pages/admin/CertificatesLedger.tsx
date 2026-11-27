import React, { useRef, useState } from 'react';
import { useForm, usePage, router } from '@inertiajs/react';
import { AdminLayout } from '../../layouts/admin-layout';
import CertificatePreviewCard from '../../components/certificates/CertificatePreviewCard';
import type { CertificateSettingsData } from '../../types/certificate';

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
  instructorTitle?: string;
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
  certificateSettings?: CertificateSettingsData;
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
  certificateSettings,
  stats = { totalIssued: 0, studentsCertified: 0, disciplinesCovered: 0 },
  filters = { search: '' },
}) => {
  const { flash } = usePage<{ flash?: { success?: string; error?: string } }>().props;
  const [searchQuery, setSearchQuery] = useState(filters.search || '');
  const [showIssueModal, setShowIssueModal] = useState(false);
  const [activeTab, setActiveTab] = useState<'design' | 'ledger'>('design');
  const [localSignaturePreview, setLocalSignaturePreview] = useState<string | null>(null);
  const signatureInputRef = useRef<HTMLInputElement | null>(null);

  // Sample test values for interactive template iteration
  const [sampleStudentName, setSampleStudentName] = useState('Aarav Sharma');
  const [sampleProgramTitle, setSampleProgramTitle] = useState('Web Development');
  const [sampleHours, setSampleHours] = useState('120');

  const { data, setData, post, processing, reset } = useForm({
    user_id: eligibleEnrollments[0]?.userId || '',
    internship_id: eligibleEnrollments[0]?.internshipId || '',
  });

  const settingsForm = useForm<{
    issuer_name: string;
    tagline_text: string;
    motto_text: string;
    footer_motto: string;
    signatory_name: string;
    signatory_designation: string;
    verify_display_url: string;
    signature_scale: number;
    signature_ink: 'navy' | 'original';
    use_global_signatory: boolean;
    signature_image: File | null;
  }>({
    issuer_name: certificateSettings?.issuerName || 'InternProven',
    tagline_text: certificateSettings?.taglineText || 'Real Experience. Verified Skills.',
    motto_text: certificateSettings?.mottoText || 'Your Skills. Our Commitment.',
    footer_motto: certificateSettings?.footerMotto || 'LEARN • BUILD • GROW',
    signatory_name: certificateSettings?.signatoryName || 'Authorized Signatory',
    signatory_designation: certificateSettings?.signatoryDesignation || 'Founder & CEO, InternProven',
    verify_display_url: certificateSettings?.verifyDisplayUrl || 'www.internproven.in/verify',
    signature_scale: certificateSettings?.signatureScale || 100,
    signature_ink: (certificateSettings?.signatureInk === 'original' ? 'original' : 'navy'),
    use_global_signatory: certificateSettings?.useGlobalSignatory ?? true,
    signature_image: null,
  });

  // Auto-trim transparent/white padding & tint client-side so pre-save preview matches PDF 1:1
  const prepareLocalSignaturePreview = (file: File, ink: 'navy' | 'original') => {
    const objectUrl = URL.createObjectURL(file);
    const img = new Image();
    img.onload = () => {
      const w = img.naturalWidth || img.width;
      const h = img.naturalHeight || img.height;
      if (!w || !h) {
        setLocalSignaturePreview(objectUrl);
        return;
      }
      const canvas = document.createElement('canvas');
      canvas.width = w;
      canvas.height = h;
      const ctx = canvas.getContext('2d');
      if (!ctx) {
        setLocalSignaturePreview(objectUrl);
        return;
      }
      ctx.drawImage(img, 0, 0);
      const imgData = ctx.getImageData(0, 0, w, h);
      const d = imgData.data;
      let minX = w, minY = h, maxX = -1, maxY = -1;
      for (let y = 0; y < h; y++) {
        for (let x = 0; x < w; x++) {
          const i = (y * w + x) * 4;
          const a = d[i + 3];
          const lum = 0.299 * d[i] + 0.587 * d[i + 1] + 0.114 * d[i + 2];
          if (a > 20 && lum < 242) {
            if (x < minX) minX = x;
            if (y < minY) minY = y;
            if (x > maxX) maxX = x;
            if (y > maxY) maxY = y;
            if (lum > 200) {
              d[i + 3] = Math.round(a * ((242 - lum) / 42));
            }
            if (ink === 'navy') {
              d[i] = 19;
              d[i + 1] = 58;
              d[i + 2] = 110;
            }
          } else {
            d[i + 3] = 0;
          }
        }
      }
      URL.revokeObjectURL(objectUrl);
      if (maxX < minX || maxY < minY) {
        return;
      }
      ctx.putImageData(imgData, 0, 0);
      const pad = Math.max(3, Math.round(Math.min(maxX - minX + 1, maxY - minY + 1) * 0.03));
      const cx = Math.max(0, minX - pad);
      const cy = Math.max(0, minY - pad);
      const cw = Math.min(w - cx, maxX - minX + 1 + pad * 2);
      const ch = Math.min(h - cy, maxY - minY + 1 + pad * 2);
      const out = document.createElement('canvas');
      out.width = cw;
      out.height = ch;
      out.getContext('2d')?.drawImage(canvas, cx, cy, cw, ch, 0, 0, cw, ch);
      setLocalSignaturePreview(out.toDataURL('image/png'));
    };
    img.src = objectUrl;
  };

  const handleSignatureChange = (e: React.ChangeEvent<HTMLInputElement>) => {
    const file = e.target.files?.[0] || null;
    settingsForm.setData('signature_image', file);
    if (file) {
      prepareLocalSignaturePreview(file, settingsForm.data.signature_ink);
    } else {
      setLocalSignaturePreview(null);
    }
  };

  const handleSaveSettings = (e: React.FormEvent) => {
    e.preventDefault();
    settingsForm.post('/admin/certificates/settings', {
      forceFormData: true,
      preserveScroll: true,
      onSuccess: () => {
        setLocalSignaturePreview(null);
        settingsForm.setData('signature_image', null);
        if (signatureInputRef.current) {
          signatureInputRef.current.value = '';
        }
      },
    });
  };

  const handleDeleteSignature = () => {
    if (confirm('Remove the uploaded global signature image?')) {
      router.delete('/admin/certificates/settings/signature', {
        preserveScroll: true,
        onSuccess: () => {
          setLocalSignaturePreview(null);
          if (signatureInputRef.current) {
            signatureInputRef.current.value = '';
          }
        },
      });
    }
  };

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

  const samplePdfHref = `/admin/certificates/sample-preview?student_name=${encodeURIComponent(sampleStudentName || 'Aarav Sharma')}&program_title=${encodeURIComponent(sampleProgramTitle || 'Web Development')}&duration_hours=${encodeURIComponent(sampleHours || '120')}&signature_scale=${encodeURIComponent(String(settingsForm.data.signature_scale))}&signature_ink=${encodeURIComponent(settingsForm.data.signature_ink)}`;

  const effectiveSignatureUrl = localSignaturePreview || certificateSettings?.signatureImageUrl || null;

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
    <div className="flex flex-col gap-6 pb-10">
      {/* Header */}
      <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
          <h1 className="font-headline-lg text-headline-lg font-bold text-on-surface tracking-tight">
            Certificates &amp; Global Template
          </h1>
          <p className="font-body-md text-body-md text-on-surface-variant">
            Configure the global completion certificate template, transparent signatory signature, and inspect issued credentials.
          </p>
        </div>

        <div className="flex flex-wrap items-center gap-2.5 self-start sm:self-auto">
          <a
            href={samplePdfHref}
            target="_blank"
            rel="noopener noreferrer"
            className="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-surface-container-lowest border border-outline-variant/40 text-on-surface font-label-md text-label-md font-semibold hover:bg-surface-container transition-all shadow-xs"
          >
            <span className="material-symbols-outlined text-[19px] text-primary">picture_as_pdf</span>
            <span>Preview Sample PDF</span>
          </a>

          {eligibleEnrollments.length > 0 && (
            <button
              type="button"
              onClick={() => setShowIssueModal(true)}
              className="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-primary text-on-primary font-label-md text-label-md font-semibold hover:bg-primary/90 transition-all shadow-sm cursor-pointer"
            >
              <span className="material-symbols-outlined text-[20px]">add_moderator</span>
              <span>Issue Credential</span>
            </button>
          )}
        </div>
      </div>

      {/* Flash Alerts */}
      {flash?.success && (
        <div className="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs sm:text-sm font-medium flex items-center gap-2">
          <span className="material-symbols-outlined text-emerald-600 text-[20px]">check_circle</span>
          <span>{flash.success}</span>
        </div>
      )}
      {Object.keys(settingsForm.errors).length > 0 && (
        <div className="p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-900 text-xs sm:text-sm font-medium flex items-center gap-2">
          <span className="material-symbols-outlined text-red-600 text-[20px]">error</span>
          <span>{Object.values(settingsForm.errors)[0]}</span>
        </div>
      )}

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
          <span className="text-body-sm text-on-surface-variant font-medium">Signature Status</span>
          <span className="text-sm font-bold text-on-surface mt-1 flex items-center gap-1.5">
            <span className={`w-2.5 h-2.5 rounded-full ${effectiveSignatureUrl ? 'bg-emerald-500' : 'bg-amber-500'}`} />
            {effectiveSignatureUrl ? 'Global Transparent Signature Active' : 'No Signature Image Uploaded'}
          </span>
        </div>
      </div>

      {/* Mode Tabs */}
      <div className="flex items-center gap-2 border-b border-outline-variant/25">
        <button
          type="button"
          onClick={() => setActiveTab('design')}
          className={`px-4 py-2.5 text-sm font-semibold border-b-2 transition-colors cursor-pointer ${
            activeTab === 'design'
              ? 'border-primary text-primary'
              : 'border-transparent text-on-surface-variant hover:text-on-surface'
          }`}
        >
          Global Certificate Design &amp; Signature
        </button>
        <button
          type="button"
          onClick={() => setActiveTab('ledger')}
          className={`px-4 py-2.5 text-sm font-semibold border-b-2 transition-colors cursor-pointer ${
            activeTab === 'ledger'
              ? 'border-primary text-primary'
              : 'border-transparent text-on-surface-variant hover:text-on-surface'
          }`}
        >
          Issued Credentials Ledger ({certificates.length})
        </button>
      </div>

      {activeTab === 'design' ? (
        <div className="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
          {/* Left: Global Settings & Signature Upload Form */}
          <form
            onSubmit={handleSaveSettings}
            className="xl:col-span-5 bg-surface-container-lowest rounded-2xl border border-outline-variant/30 p-5 sm:p-6 shadow-xs space-y-4"
          >
            <div className="border-b border-outline-variant/20 pb-3">
              <h2 className="text-base font-bold text-on-surface flex items-center gap-2">
                <span className="material-symbols-outlined text-primary text-[20px]">draw</span>
                Global Certificate &amp; Signature Settings
              </h2>
              <p className="text-xs text-on-surface-variant mt-0.5">
                Applied globally across all students, all internship programs, live previews, and generated PDFs.
              </p>
            </div>

            {/* Transparent Signature Image Upload */}
            <div className="p-4 rounded-xl bg-surface-container-low border border-outline-variant/30 space-y-3">
              <div className="flex items-center justify-between gap-2">
                <label className="text-xs font-bold uppercase tracking-wider text-on-surface">
                  Global Signature Image (Transparent PNG)
                </label>
                {certificateSettings?.signatureImageUrl && (
                  <button
                    type="button"
                    onClick={handleDeleteSignature}
                    className="text-xs font-semibold text-error hover:underline cursor-pointer"
                  >
                    Remove
                  </button>
                )}
              </div>

              <div className="h-20 rounded-lg border border-dashed border-outline-variant/50 bg-[#FCF9F2] flex items-center justify-center p-2">
                {effectiveSignatureUrl ? (
                  <img
                    src={effectiveSignatureUrl}
                    alt="Signature preview"
                    className="max-h-16 max-w-full object-contain"
                    style={{ mixBlendMode: 'multiply' }}
                  />
                ) : (
                  <span className="text-xs text-on-surface-variant italic">
                    No signature uploaded yet — upload a transparent PNG of your signature
                  </span>
                )}
              </div>

              <input
                ref={signatureInputRef}
                type="file"
                accept="image/png,image/jpeg,image/webp"
                onChange={handleSignatureChange}
                className="block w-full text-xs text-on-surface-variant file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20 cursor-pointer"
              />
              <p className="text-[11px] text-on-surface-variant">
                Empty whitespace/padding is trimmed automatically on upload so your signature stays sharp and prominent.
              </p>

              {/* Signature Size & Ink Controls */}
              <div className="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 border-t border-outline-variant/20">
                <div>
                  <div className="flex items-center justify-between mb-1">
                    <label className="text-[11px] font-bold text-on-surface">Signature Size</label>
                    <span className="text-[11px] font-mono font-bold text-primary">{settingsForm.data.signature_scale}%</span>
                  </div>
                  <input
                    type="range"
                    min={70}
                    max={150}
                    step={5}
                    value={settingsForm.data.signature_scale}
                    onChange={(e) => settingsForm.setData('signature_scale', Number(e.target.value))}
                    className="w-full accent-[#187A63] cursor-pointer"
                  />
                </div>

                <div>
                  <label className="block text-[11px] font-bold text-on-surface mb-1">Ink Style</label>
                  <select
                    value={settingsForm.data.signature_ink}
                    onChange={(e) => {
                      const ink = e.target.value === 'original' ? 'original' : 'navy';
                      settingsForm.setData('signature_ink', ink);
                      if (settingsForm.data.signature_image) {
                        prepareLocalSignaturePreview(settingsForm.data.signature_image, ink);
                      }
                    }}
                    className="w-full px-2.5 py-1.5 rounded-lg bg-surface-container-lowest border border-outline-variant/40 text-xs text-on-surface focus:border-primary focus:outline-none"
                  >
                    <option value="navy">Executive Navy Fountain Pen</option>
                    <option value="original">Original Uploaded Color</option>
                  </select>
                </div>
              </div>
            </div>

            <div className="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
              <div>
                <label className="block text-xs font-bold text-on-surface mb-1">Signatory Name *</label>
                <input
                  type="text"
                  required
                  value={settingsForm.data.signatory_name}
                  onChange={(e) => settingsForm.setData('signatory_name', e.target.value)}
                  className="w-full px-3 py-2 rounded-lg bg-surface-container-low border border-outline-variant/40 text-sm text-on-surface focus:border-primary focus:outline-none"
                  placeholder="e.g. Abhay Chaudhary"
                />
              </div>
              <div>
                <label className="block text-xs font-bold text-on-surface mb-1">Signatory Designation *</label>
                <input
                  type="text"
                  required
                  value={settingsForm.data.signatory_designation}
                  onChange={(e) => settingsForm.setData('signatory_designation', e.target.value)}
                  className="w-full px-3 py-2 rounded-lg bg-surface-container-low border border-outline-variant/40 text-sm text-on-surface focus:border-primary focus:outline-none"
                  placeholder="Founder & CEO, InternProven"
                />
              </div>
            </div>

            <div className="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
              <div>
                <label className="block text-xs font-bold text-on-surface mb-1">Organization Name</label>
                <input
                  type="text"
                  required
                  value={settingsForm.data.issuer_name}
                  onChange={(e) => settingsForm.setData('issuer_name', e.target.value)}
                  className="w-full px-3 py-2 rounded-lg bg-surface-container-low border border-outline-variant/40 text-sm text-on-surface focus:border-primary focus:outline-none"
                />
              </div>
              <div>
                <label className="block text-xs font-bold text-on-surface mb-1">Brand Tagline</label>
                <input
                  type="text"
                  required
                  value={settingsForm.data.tagline_text}
                  onChange={(e) => settingsForm.setData('tagline_text', e.target.value)}
                  className="w-full px-3 py-2 rounded-lg bg-surface-container-low border border-outline-variant/40 text-sm text-on-surface focus:border-primary focus:outline-none"
                />
              </div>
            </div>

            <div className="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
              <div>
                <label className="block text-xs font-bold text-on-surface mb-1">Top-Right Motto</label>
                <input
                  type="text"
                  required
                  value={settingsForm.data.motto_text}
                  onChange={(e) => settingsForm.setData('motto_text', e.target.value)}
                  className="w-full px-3 py-2 rounded-lg bg-surface-container-low border border-outline-variant/40 text-sm text-on-surface focus:border-primary focus:outline-none"
                />
              </div>
              <div>
                <label className="block text-xs font-bold text-on-surface mb-1">Bottom Border Motto</label>
                <input
                  type="text"
                  required
                  value={settingsForm.data.footer_motto}
                  onChange={(e) => settingsForm.setData('footer_motto', e.target.value)}
                  className="w-full px-3 py-2 rounded-lg bg-surface-container-low border border-outline-variant/40 text-sm text-on-surface focus:border-primary focus:outline-none"
                />
              </div>
            </div>

            <div>
              <label className="block text-xs font-bold text-on-surface mb-1">Verification Display URL</label>
              <input
                type="text"
                required
                value={settingsForm.data.verify_display_url}
                onChange={(e) => settingsForm.setData('verify_display_url', e.target.value)}
                className="w-full px-3 py-2 rounded-lg bg-surface-container-low border border-outline-variant/40 text-sm text-on-surface focus:border-primary focus:outline-none"
              />
            </div>

            <label className="flex items-center gap-2.5 text-xs font-medium text-on-surface cursor-pointer select-none pt-1">
              <input
                type="checkbox"
                checked={settingsForm.data.use_global_signatory}
                onChange={(e) => settingsForm.setData('use_global_signatory', e.target.checked)}
                className="rounded border-outline-variant text-primary focus:ring-primary"
              />
              <span>Enforce this global signatory &amp; signature across all student certificates</span>
            </label>

            <button
              type="submit"
              disabled={settingsForm.processing}
              className="w-full py-2.5 px-4 rounded-xl bg-primary text-on-primary font-semibold text-sm hover:bg-primary/90 transition-all shadow-sm disabled:opacity-50 cursor-pointer flex items-center justify-center gap-2"
            >
              <span className="material-symbols-outlined text-[18px]">save</span>
              <span>{settingsForm.processing ? 'Saving...' : 'Save Global Certificate Settings'}</span>
            </button>
          </form>

          {/* Right: Live Interactive Preview + Sample Tester */}
          <div className="xl:col-span-7 flex flex-col gap-4">
            <div className="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 p-4 sm:p-5 shadow-xs space-y-4">
              <div className="flex flex-wrap items-center justify-between gap-2">
                <div>
                  <h2 className="text-base font-bold text-on-surface">Live Global Certificate Preview</h2>
                  <p className="text-xs text-on-surface-variant">
                    Matches the generated A4 landscape PDF layout. Test different student names &amp; internship titles below.
                  </p>
                </div>
                <a
                  href={samplePdfHref}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-primary/10 text-primary text-xs font-bold hover:bg-primary/20 transition-colors"
                >
                  <span className="material-symbols-outlined text-[16px]">open_in_new</span>
                  <span>Open Sample PDF</span>
                </a>
              </div>

              {/* Interactive Sample Inputs */}
              <div className="grid grid-cols-1 sm:grid-cols-3 gap-2.5 bg-surface-container-low p-3 rounded-xl border border-outline-variant/20">
                <div>
                  <label className="block text-[10px] font-bold uppercase tracking-wider text-on-surface-variant mb-1">
                    Test Student Name
                  </label>
                  <input
                    type="text"
                    value={sampleStudentName}
                    onChange={(e) => setSampleStudentName(e.target.value)}
                    className="w-full px-2.5 py-1.5 rounded-lg bg-surface-container-lowest border border-outline-variant/40 text-xs text-on-surface focus:border-primary focus:outline-none"
                  />
                </div>
                <div>
                  <label className="block text-[10px] font-bold uppercase tracking-wider text-on-surface-variant mb-1">
                    Test Program Title
                  </label>
                  <input
                    type="text"
                    value={sampleProgramTitle}
                    onChange={(e) => setSampleProgramTitle(e.target.value)}
                    className="w-full px-2.5 py-1.5 rounded-lg bg-surface-container-lowest border border-outline-variant/40 text-xs text-on-surface focus:border-primary focus:outline-none"
                  />
                </div>
                <div>
                  <label className="block text-[10px] font-bold uppercase tracking-wider text-on-surface-variant mb-1">
                    Duration (Hours)
                  </label>
                  <input
                    type="number"
                    min={1}
                    max={999}
                    value={sampleHours}
                    onChange={(e) => setSampleHours(e.target.value)}
                    className="w-full px-2.5 py-1.5 rounded-lg bg-surface-container-lowest border border-outline-variant/40 text-xs text-on-surface focus:border-primary focus:outline-none"
                  />
                </div>
              </div>

              {/* Certificate Live Canvas */}
              <div className="rounded-xl overflow-hidden border border-outline-variant/40 shadow-md">
                <CertificatePreviewCard
                  studentName={sampleStudentName || 'Aarav Sharma'}
                  programTitle={sampleProgramTitle || 'Web Development'}
                  totalHours={Number(sampleHours) || 120}
                  issuedDate="Nov 27, 2026"
                  credentialId="IP-2026-7843"
                  verificationUrl="https://internproven.in/verify/IP-2026-7843"
                  signaturePreviewUrl={effectiveSignatureUrl}
                  settings={{
                    issuerName: settingsForm.data.issuer_name,
                    taglineText: settingsForm.data.tagline_text,
                    mottoText: settingsForm.data.motto_text,
                    footerMotto: settingsForm.data.footer_motto,
                    signatoryName: settingsForm.data.signatory_name,
                    signatoryDesignation: settingsForm.data.signatory_designation,
                    signatureScale: settingsForm.data.signature_scale,
                    signatureInk: settingsForm.data.signature_ink,
                    verifyDisplayUrl: settingsForm.data.verify_display_url,
                    useGlobalSignatory: settingsForm.data.use_global_signatory,
                  }}
                  isSamplePreview
                />
              </div>
            </div>
          </div>
        </div>
      ) : (
        <>
          {/* Search Bar */}
          <div className="flex items-center justify-between gap-4 bg-surface-container-lowest p-4 rounded-xl border border-outline-variant/30 shadow-xs">
            <div className="relative flex-1 max-w-md">
              <span className="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[18px]">
                search
              </span>
              <input
                type="text"
                placeholder="Search by credential ID (IP-2026-...), student name, or program..."
                value={searchQuery}
                onChange={(e) => setSearchQuery(e.target.value)}
                className="w-full pl-9 pr-3 py-2 bg-surface-container-low border border-outline-variant/30 rounded-lg text-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:border-primary transition-colors"
              />
            </div>
          </div>

          {/* Certificates Table */}
          <div className="bg-surface-container-lowest rounded-xl border border-outline-variant/30 shadow-xs overflow-hidden">
            <div className="responsive-table-container">
              <table className="min-w-[760px] w-full text-left border-collapse">
                <thead>
                  <tr className="border-b border-outline-variant/20 bg-surface-container-low text-on-surface-variant text-[11px] font-bold uppercase tracking-wider">
                    <th className="py-3 px-4">Credential ID</th>
                    <th className="py-3 px-4">Student</th>
                    <th className="py-3 px-4">Internship Program</th>
                    <th className="py-3 px-4 text-center">Hours</th>
                    <th className="py-3 px-4">Issued Date</th>
                    <th className="py-3 px-4 text-right">Verification &amp; Actions</th>
                  </tr>
                </thead>
                <tbody className="divide-y divide-outline-variant/15 text-body-sm">
                  {filtered.length === 0 ? (
                    <tr>
                      <td colSpan={6} className="text-center py-10 text-on-surface-variant">
                        No certificates found in the registry yet.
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
                              href={`/admin/certificates/${cert.id}/download`}
                              className="px-2.5 py-1 rounded-lg bg-primary/10 hover:bg-primary/20 text-primary text-[12px] font-semibold transition-colors"
                            >
                              PDF
                            </a>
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
        </>
      )}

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
                  This generates an official verifiable credential using your active global certificate design &amp; signature, and notifies the student.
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
