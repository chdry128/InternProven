import React from 'react';
import { Award, ExternalLink, Calendar } from 'lucide-react';
import type { PublicCertificate } from '../../types/skill-passport';

interface PassportCertificatesProps {
  certificates?: PublicCertificate[];
}

export const PassportCertificates: React.FC<PassportCertificatesProps> = ({ certificates }) => {
  if (!certificates || certificates.length === 0) {
    return null;
  }

  return (
    <div className="bg-white rounded-3xl p-6 sm:p-8 shadow-xs border border-slate-200/90 flex flex-col gap-4">
      <div className="flex items-center justify-between border-b border-slate-100 pb-4">
        <h2 className="text-lg font-bold text-[#142B4A] flex items-center gap-2">
          <Award className="w-4 h-4 text-[#187A63]" />
          Earned Certificates
        </h2>
        <span className="text-xs font-semibold text-slate-400">
          {certificates.length} issued
        </span>
      </div>

      <div className="flex flex-col gap-3.5 pt-1">
        {certificates.map((cert, idx) => (
          <div
            key={idx}
            className="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 hover:border-[#187A63]/50 transition-colors flex flex-col gap-2"
          >
            <div className="flex items-start justify-between gap-2">
              <h3 className="text-sm sm:text-base font-bold text-[#142B4A] leading-snug">
                {cert.program_title}
              </h3>
              <span className="text-[11px] font-semibold text-slate-600 bg-white border border-slate-200 px-2 py-0.5 rounded-md shrink-0">
                {cert.discipline}
              </span>
            </div>

            <div className="flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500 pt-1 border-t border-slate-200/60 mt-1">
              <div className="flex items-center gap-3">
                <code className="font-mono text-xs font-bold text-[#142B4A] bg-slate-200/70 px-2 py-0.5 rounded">
                  {cert.credential_id}
                </code>
                {cert.issued_date && (
                  <span className="flex items-center gap-1 text-slate-500">
                    <Calendar className="w-3 h-3 text-slate-400" />
                    {cert.issued_date}
                  </span>
                )}
              </div>

              <a
                href={cert.verification_url || `/verify/${cert.credential_id}`}
                className="inline-flex items-center gap-1 text-xs font-bold text-[#187A63] hover:text-[#13614F] hover:underline"
              >
                Verify Credential <ExternalLink className="w-3 h-3" />
              </a>
            </div>
          </div>
        ))}
      </div>
    </div>
  );
};

