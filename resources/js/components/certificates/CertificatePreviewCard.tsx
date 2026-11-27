import React from 'react';
import { QRCodeSVG } from 'qrcode.react';
import type { CertificateSettingsData } from '../../types/certificate';

export interface CertificatePreviewCardProps {
  studentName: string;
  programTitle: string;
  totalHours: number;
  issuedDate: string;
  credentialId: string;
  verificationUrl?: string;
  signatoryName?: string;
  signatoryDesignation?: string;
  signaturePreviewUrl?: string | null;
  settings?: Partial<CertificateSettingsData>;
  isSamplePreview?: boolean;
  className?: string;
}

export const CertificatePreviewCard: React.FC<CertificatePreviewCardProps> = ({
  studentName,
  programTitle,
  totalHours,
  issuedDate,
  credentialId,
  verificationUrl,
  signatoryName,
  signatoryDesignation,
  signaturePreviewUrl,
  settings,
  isSamplePreview = false,
  className = '',
}) => {
  const issuerName = settings?.issuerName || 'InternProven';
  const taglineText = settings?.taglineText || 'Real Experience. Verified Skills.';
  const mottoText = settings?.mottoText || 'Your Skills. Our Commitment.';
  const footerMotto = settings?.footerMotto || 'LEARN • BUILD • GROW';
  const verifyDisplayUrl = settings?.verifyDisplayUrl || 'www.internproven.in/verify';
  const useGlobal = settings?.useGlobalSignatory ?? true;

  const resolvedSignatoryName = useGlobal
    ? (settings?.signatoryName || signatoryName || 'Authorized Signatory')
    : (signatoryName || settings?.signatoryName || 'Authorized Signatory');

  const resolvedSignatoryDesignation = useGlobal
    ? (settings?.signatoryDesignation || signatoryDesignation || 'Founder & CEO, InternProven')
    : (signatoryDesignation || settings?.signatoryDesignation || 'Founder & CEO, InternProven');

  const resolvedSignatureUrl = signaturePreviewUrl !== undefined
    ? signaturePreviewUrl
    : (settings?.signatureImageUrl || null);

  const rawSigScale = Number(settings?.signatureScale || 100);
  const sigScale = Math.max(70, Math.min(150, Number.isFinite(rawSigScale) ? rawSigScale : 100)) / 100;
  const sigMaxHeight = `${(6.35 * sigScale).toFixed(2)}cqw`;
  const sigMaxWidth = `${(20.5 * sigScale).toFixed(2)}cqw`;

  const cleanProgram = (programTitle || 'Web Development').trim();
  const shortProgram = cleanProgram.replace(/\s+Internship$/i, '') || cleanProgram;
  const displayName = (studentName || 'Student Recipient').trim();

  const nameLen = displayName.length;
  const nameFontSize = nameLen > 30 ? '3.2cqw' : nameLen > 22 ? '3.8cqw' : '4.39cqw';

  const progLen = cleanProgram.length;
  const programFontSize = progLen > 42 ? '1.85cqw' : progLen > 28 ? '2.15cqw' : '2.49cqw';

  const shortProgLen = shortProgram.length;
  const metaValueFontSize = shortProgLen > 28 ? '1.0cqw' : shortProgLen > 20 ? '1.12cqw' : '1.24cqw';

  const qrValue = verificationUrl || `https://internproven.in/verify/${credentialId || 'IP-2026-SAMPLE'}`;

  return (
    <div
      className={`relative w-full overflow-hidden bg-[#FCF9F2] select-none shadow-md ${className}`}
      style={{
        aspectRatio: '297 / 210',
        containerType: 'inline-size',
        fontFamily: "'Plus Jakarta Sans', Inter, system-ui, sans-serif",
      }}
    >
      {/* Background Artwork Layer */}
      <img
        src="/images/certificates/certificate-bg.jpg"
        alt="Certificate Decorative Background"
        className="absolute inset-0 w-full h-full object-fill pointer-events-none"
        draggable={false}
      />

      {/* Optional subtle Sample Preview Ribbon */}
      {isSamplePreview && (
        <div
          className="absolute z-30 right-[3.5%] top-[16.5%] px-[1.1cqw] py-[0.35cqw] rounded-full bg-amber-100/95 border border-amber-300 text-amber-900 font-bold uppercase tracking-wider shadow-xs"
          style={{ fontSize: '0.9cqw' }}
        >
          Sample Preview
        </div>
      )}

      {/* Top Left Brand Lockup */}
      <div
        className="absolute z-10 flex items-center"
        style={{ top: '5.8%', left: '13.8%', width: '31.5%', gap: '0.75cqw' }}
      >
        <img
          src="/images/branding/brand-mark.png"
          alt={issuerName}
          className="shrink-0 object-contain"
          style={{ width: '3.9cqw', height: '3.9cqw' }}
        />
        <div className="min-w-0 leading-none">
          <div className="font-bold tracking-tight truncate" style={{ fontSize: '1.9cqw', lineHeight: 1.05 }}>
            {issuerName === 'InternProven' ? (
              <>
                <span className="text-[#0F253E]">Intern</span>
                <span className="text-[#007651]">Proven</span>
              </>
            ) : (
              <span className="text-[#0F253E]">{issuerName}</span>
            )}
          </div>
          <div className="text-slate-800 truncate" style={{ fontSize: '0.9cqw', letterSpacing: '0.02em', marginTop: '0.22cqw' }}>
            {taglineText}
          </div>
        </div>
      </div>

      {/* Top Right Motto */}
      <div
        className="absolute z-10 text-right italic text-slate-800"
        style={{
          top: '7.8%',
          right: '7.4%',
          width: '26%',
          fontSize: '1.25cqw',
          fontFamily: "'Playfair Display', Georgia, serif",
        }}
      >
        {mottoText}
      </div>

      {/* Central Typography + Metadata Block */}
      <div
        className="absolute z-10 text-center flex flex-col items-center"
        style={{ top: '16.2%', left: '8%', width: '84%' }}
      >
        <h2
          className="font-bold uppercase text-[#0F253E] leading-none"
          style={{
            fontFamily: "'Playfair Display', Georgia, serif",
            fontSize: '4.52cqw',
            letterSpacing: '0.33cqw',
          }}
        >
          CERTIFICATE
        </h2>
        <div
          className="font-bold uppercase text-[#0D6A4E]"
          style={{
            fontFamily: "'Playfair Display', Georgia, serif",
            fontSize: '1.60cqw',
            letterSpacing: '0.38cqw',
            marginTop: '0.5cqw',
          }}
        >
          OF INTERNSHIP COMPLETION
        </div>

        <p
          className="text-slate-800"
          style={{
            fontFamily: "'Playfair Display', Georgia, serif",
            fontSize: '1.42cqw',
            marginTop: '1.0cqw',
          }}
        >
          This certificate is proudly presented to
        </p>

        <div
          className="font-bold italic text-[#0F253E] leading-tight max-w-full px-4 truncate"
          style={{
            fontFamily: "'Playfair Display', Georgia, serif",
            fontSize: nameFontSize,
            marginTop: '0.4cqw',
          }}
        >
          {displayName}
        </div>

        {/* Gold Divider + Center Diamond */}
        <div className="flex items-center justify-center" style={{ width: '53%', marginTop: '0.7cqw', gap: '0.7cqw' }}>
          <div className="flex-1 h-[0.13cqw] bg-[#C59B43]" />
          <svg viewBox="0 0 16 16" style={{ width: '1.05cqw', height: '1.05cqw' }} className="shrink-0">
            <polygon points="8,1 15,8 8,15 1,8" fill="#C59B43" stroke="#A67E2E" strokeWidth="1" />
          </svg>
          <div className="flex-1 h-[0.13cqw] bg-[#C59B43]" />
        </div>

        <p
          className="text-slate-800"
          style={{
            fontFamily: "'Playfair Display', Georgia, serif",
            fontSize: '1.35cqw',
            marginTop: '0.7cqw',
          }}
        >
          for successfully completing the practical internship program in
        </p>

        <div
          className="font-bold text-[#0F253E] leading-tight max-w-[88%]"
          style={{
            fontFamily: "'Playfair Display', Georgia, serif",
            fontSize: programFontSize,
            marginTop: '0.35cqw',
          }}
        >
          {cleanProgram}
        </div>

        <p
          className="text-slate-800 leading-snug"
          style={{
            fontFamily: "'Playfair Display', Georgia, serif",
            fontSize: '1.25cqw',
            marginTop: '0.55cqw',
            maxWidth: '64%',
          }}
        >
          at {issuerName}, demonstrating commitment to learning through hands-on projects, real-world skills and assessed performance.
        </p>

        {/* 3-Column Metadata Strip: PROGRAM | DURATION | ISSUE DATE (in flow so zero overlap) */}
        <div
          className="grid grid-cols-3 items-center"
          style={{ marginTop: '1.3cqw', width: '83%' }}
        >
          {/* Program */}
          <div className="flex items-center justify-center border-r border-[#C9A961] px-[1.0cqw]" style={{ gap: '0.75cqw' }}>
            <svg viewBox="0 0 36 28" fill="none" className="shrink-0" style={{ width: '2.9cqw', height: '2.3cqw' }}>
              <rect x="5" y="3" width="26" height="16" rx="2" stroke="#0F253E" strokeWidth="2" />
              <path d="M2,21 L34,21 L32,24.5 L4,24.5 Z" fill="#0F253E" />
              <path d="M14,9 L11.5,11.5 L14,14 M22,9 L24.5,11.5 L22,14 M19.2,8.5 L16.8,14.5" stroke="#0F253E" strokeWidth="1.6" strokeLinecap="round" strokeLinejoin="round" />
            </svg>
            <div className="text-left min-w-0">
              <div className="font-semibold uppercase text-slate-600" style={{ fontSize: '0.86cqw', letterSpacing: '0.1cqw', lineHeight: 1.15 }}>
                PROGRAM
              </div>
              <div className="font-bold text-[#0F253E] truncate" style={{ fontSize: metaValueFontSize, marginTop: '0.18cqw', lineHeight: 1.2 }}>
                {shortProgram}
              </div>
            </div>
          </div>

          {/* Duration */}
          <div className="flex items-center justify-center border-r border-[#C9A961] px-[1.0cqw]" style={{ gap: '0.75cqw' }}>
            <svg viewBox="0 0 32 32" fill="none" className="shrink-0" style={{ width: '2.6cqw', height: '2.6cqw' }}>
              <circle cx="16" cy="16" r="12" stroke="#0F253E" strokeWidth="2.1" />
              <path d="M16,9.5 L16,16.5 L20.8,19.2" stroke="#0F253E" strokeWidth="2.2" strokeLinecap="round" strokeLinejoin="round" />
            </svg>
            <div className="text-left">
              <div className="font-semibold uppercase text-slate-600" style={{ fontSize: '0.86cqw', letterSpacing: '0.1cqw', lineHeight: 1.15 }}>
                DURATION
              </div>
              <div className="font-bold text-[#0F253E]" style={{ fontSize: '1.22cqw', marginTop: '0.18cqw', lineHeight: 1.2 }}>
                {totalHours || 40} Hours
              </div>
            </div>
          </div>

          {/* Issue Date */}
          <div className="flex items-center justify-center px-[1.0cqw]" style={{ gap: '0.75cqw' }}>
            <svg viewBox="0 0 32 32" fill="none" className="shrink-0" style={{ width: '2.6cqw', height: '2.6cqw' }}>
              <rect x="4" y="6" width="24" height="21" rx="2.5" stroke="#0F253E" strokeWidth="2" />
              <line x1="4" y1="12" x2="28" y2="12" stroke="#0F253E" strokeWidth="2" />
              <line x1="10.5" y1="3.5" x2="10.5" y2="8.5" stroke="#0F253E" strokeWidth="2.1" strokeLinecap="round" />
              <line x1="21.5" y1="3.5" x2="21.5" y2="8.5" stroke="#0F253E" strokeWidth="2.1" strokeLinecap="round" />
              <rect x="8.5" y="15.5" width="3" height="2.6" rx="0.5" fill="#0F253E" />
              <rect x="14.5" y="15.5" width="3" height="2.6" rx="0.5" fill="#0F253E" />
              <rect x="20.5" y="15.5" width="3" height="2.6" rx="0.5" fill="#0F253E" />
              <rect x="8.5" y="20.5" width="3" height="2.6" rx="0.5" fill="#0F253E" />
              <rect x="14.5" y="20.5" width="3" height="2.6" rx="0.5" fill="#0F253E" />
              <rect x="20.5" y="20.5" width="3" height="2.6" rx="0.5" fill="#0F253E" />
            </svg>
            <div className="text-left">
              <div className="font-semibold uppercase text-slate-600" style={{ fontSize: '0.86cqw', letterSpacing: '0.1cqw', lineHeight: 1.15 }}>
                ISSUE DATE
              </div>
              <div className="font-bold text-[#0F253E]" style={{ fontSize: '1.22cqw', marginTop: '0.18cqw', lineHeight: 1.2 }}>
                {issuedDate}
              </div>
            </div>
          </div>
        </div>
      </div>

      {/* Bottom Left: Signature + Signatory (bottom-anchored so larger signature scales upward cleanly) */}
      <div
        className="absolute z-10 text-center flex flex-col items-center justify-end"
        style={{ bottom: '9.3%', left: '8.4%', width: '26.2%' }}
      >
        <div className="flex items-end justify-center w-full" style={{ minHeight: '5.2cqw' }}>
          {resolvedSignatureUrl ? (
            <img
              src={resolvedSignatureUrl}
              alt="Authorized Signature"
              className="object-contain pointer-events-none"
              style={{ maxHeight: sigMaxHeight, maxWidth: sigMaxWidth }}
              draggable={false}
            />
          ) : null}
        </div>
        <div className="w-[84%] border-t-[0.14cqw] border-[#1E3A5F]" style={{ marginTop: '0.25cqw', marginBottom: '0.7cqw' }} />
        <div className="font-bold text-[#0F253E] leading-tight" style={{ fontSize: '1.37cqw' }}>
          {resolvedSignatoryName}
        </div>
        <div className="text-slate-700 leading-tight" style={{ fontSize: '1.05cqw', marginTop: '0.25cqw' }}>
          {resolvedSignatoryDesignation}
        </div>
      </div>

      {/* Bottom Center Motto Breaking Bottom Border */}
      <div
        className="absolute z-10 text-center"
        style={{ top: '94.6%', left: '34.8%', width: '30.4%' }}
      >
        <span
          className="inline-block bg-[#FCF9F2] font-semibold uppercase text-[#0F253E]"
          style={{
            fontFamily: "'Playfair Display', Georgia, serif",
            fontSize: '1.06cqw',
            letterSpacing: '0.21cqw',
            padding: '0.15cqw 1.4cqw',
          }}
        >
          {footerMotto}
        </span>
      </div>

      {/* Bottom Right: Scannable QR Code + Certificate ID */}
      <div
        className="absolute z-10 flex items-center"
        style={{ top: '78.8%', left: '66.0%', width: '27.6%' }}
      >
        <div
          className="bg-white border-[0.15cqw] border-[#C59B43] shrink-0"
          style={{ padding: '0.4cqw', width: '7.8cqw', height: '7.8cqw' }}
        >
          <QRCodeSVG
            value={qrValue}
            fgColor="#0F253E"
            bgColor="#FFFFFF"
            level="M"
            includeMargin={false}
            className="w-full h-full"
          />
        </div>

        <div
          className="border-l-[0.12cqw] border-[#C9A961] text-left min-w-0"
          style={{ marginLeft: '1.2cqw', paddingLeft: '1.2cqw' }}
        >
          <div className="font-semibold text-slate-600" style={{ fontSize: '0.97cqw', lineHeight: 1.15 }}>
            Certificate ID
          </div>
          <div className="font-bold text-[#0F253E] truncate" style={{ fontSize: '1.31cqw', marginTop: '0.2cqw', marginBottom: '0.7cqw' }}>
            {credentialId || 'IP-2026-SAMPLE'}
          </div>
          <div className="text-slate-600" style={{ fontSize: '0.92cqw', lineHeight: 1.2 }}>
            Verify at:
          </div>
          <div className="font-semibold text-[#0F253E] truncate" style={{ fontSize: '0.97cqw', marginTop: '0.1cqw' }}>
            {verifyDisplayUrl}
          </div>
        </div>
      </div>
    </div>
  );
};

export default CertificatePreviewCard;
