import React from 'react';
import { Eye, ExternalLink, Lock } from 'lucide-react';
import { PassportHero } from '../skill-passport/PassportHero';
import { PassportSkills } from '../skill-passport/PassportSkills';
import { PassportCertificates } from '../skill-passport/PassportCertificates';
import { PassportProjects } from '../skill-passport/PassportProjects';
import { PassportEducation } from '../skill-passport/PassportEducation';
import { PassportFooter } from '../skill-passport/PassportFooter';
import type { PublicSkillPassport } from '../../types/skill-passport';

interface LivePreviewProps {
  enabled: boolean;
  previewData: PublicSkillPassport | null;
  publicUrl: string | null;
}

export const LivePreview: React.FC<LivePreviewProps> = ({
  enabled,
  previewData,
  publicUrl,
}) => {
  return (
    <div className="bg-white rounded-3xl p-5 sm:p-6 border border-slate-200/90 shadow-xs flex flex-col gap-4 sticky top-20">
      <div className="flex items-center justify-between border-b border-slate-100 pb-3">
        <div className="flex items-center gap-2">
          <Eye className="w-4 h-4 text-[#187A63]" />
          <h2 className="text-sm font-bold text-[#142B4A] uppercase tracking-wider">
            Live Public Preview
          </h2>
        </div>

        {enabled && publicUrl && (
          <a
            href={publicUrl}
            target="_blank"
            rel="noopener noreferrer"
            className="inline-flex items-center gap-1 text-xs font-semibold text-[#187A63] hover:text-[#13614F] hover:underline"
          >
            Open in new tab <ExternalLink className="w-3 h-3" />
          </a>
        )}
      </div>

      {enabled && previewData ? (
        <div className="rounded-2xl border border-slate-200 bg-[#F5F7FA] p-3 sm:p-4 max-h-[calc(100vh-12rem)] overflow-y-auto space-y-4 shadow-inner">
          {/* Hero */}
          <PassportHero
            displayName={previewData.display_name}
            bio={previewData.bio}
            avatarUrl={previewData.avatar_url}
            stats={previewData.stats}
            contactLinks={previewData.contact_links}
          />

          {/* Skills & Certificates */}
          {(previewData.skills?.length > 0 || previewData.certificates?.length > 0) && (
            <div className="flex flex-col gap-4">
              {previewData.skills?.length > 0 && (
                <PassportSkills skills={previewData.skills} />
              )}
              {previewData.certificates?.length > 0 && (
                <PassportCertificates certificates={previewData.certificates} />
              )}
            </div>
          )}

          {/* Projects */}
          {previewData.projects?.length > 0 && (
            <PassportProjects projects={previewData.projects} />
          )}

          {/* Education */}
          {previewData.education && (
            <PassportEducation education={previewData.education} />
          )}

          {/* Footer */}
          <PassportFooter />
        </div>
      ) : (
        <div className="rounded-2xl border-2 border-dashed border-slate-200 p-8 text-center flex flex-col items-center justify-center gap-3 bg-slate-50 min-h-[300px]">
          <div className="w-12 h-12 rounded-2xl bg-slate-200/60 flex items-center justify-center text-slate-400">
            <Lock className="w-6 h-6" />
          </div>
          <div className="max-w-xs">
            <h3 className="text-sm font-bold text-slate-700">
              Preview Offline (Private Mode)
            </h3>
            <p className="text-xs text-slate-500 mt-1 leading-relaxed">
              Enable your Skill Passport master switch to view how employers and colleagues will see your profile.
            </p>
          </div>
        </div>
      )}
    </div>
  );
};

