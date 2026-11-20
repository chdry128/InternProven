import React from 'react';
import { Briefcase, Github, ExternalLink, Calendar, CheckCircle } from 'lucide-react';
import type { PortfolioProject } from '../../types/skill-passport';

interface PassportProjectsProps {
  projects?: PortfolioProject[];
}

export const PassportProjects: React.FC<PassportProjectsProps> = ({ projects }) => {
  if (!projects || projects.length === 0) {
    return null;
  }

  const formatTypeLabel = (type: string) => {
    switch (type) {
      case 'github_url':
        return 'GitHub Implementation';
      case 'code':
        return 'Code Task';
      case 'file_upload':
        return 'Practical Deliverable';
      case 'written_answer':
        return 'Research & Written Analysis';
      case 'spreadsheet':
        return 'Financial Model / Data Sheet';
      case 'cybersecurity_report':
        return 'Security Assessment';
      default:
        return 'Milestone Project';
    }
  };

  return (
    <div className="bg-white rounded-3xl p-6 sm:p-8 shadow-xs border border-slate-200/90 flex flex-col gap-6">
      <div className="border-b border-slate-100 pb-4">
        <div className="flex items-center justify-between">
          <h2 className="text-xl font-bold text-[#142B4A] flex items-center gap-2">
            <Briefcase className="w-5 h-5 text-[#187A63]" />
            Portfolio Projects
          </h2>
          <span className="text-xs font-semibold text-slate-400">
            {projects.length} completed
          </span>
        </div>
        <p className="text-xs sm:text-sm text-slate-500 mt-1">
          Evaluated and approved milestone projects completed during InternProven internships.
        </p>
      </div>

      <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
        {projects.map((project, idx) => (
          <div
            key={project.id || idx}
            className="p-5 rounded-2xl bg-slate-50/70 border border-slate-200/80 hover:border-slate-300 hover:bg-slate-50 transition-all flex flex-col justify-between gap-4 shadow-2xs"
          >
            <div className="flex flex-col gap-2">
              <div className="flex items-start justify-between gap-2">
                <span className="text-[11px] font-bold text-[#187A63] bg-[#187A63]/10 px-2.5 py-0.5 rounded-full uppercase tracking-wider">
                  {formatTypeLabel(project.type)}
                </span>
                {project.approved_at && (
                  <span className="text-[11px] text-slate-400 flex items-center gap-1 shrink-0">
                    <Calendar className="w-3 h-3" />
                    {project.approved_at}
                  </span>
                )}
              </div>

              <h3 className="text-base font-bold text-[#142B4A] leading-snug">
                {project.title}
              </h3>

              {project.description && (
                <p className="text-xs text-slate-600 line-clamp-2 leading-relaxed">
                  {project.description}
                </p>
              )}
            </div>

            <div className="pt-3 border-t border-slate-200/60 flex items-center justify-between gap-2">
              <span className="inline-flex items-center gap-1 text-[11px] font-semibold text-emerald-700">
                <CheckCircle className="w-3.5 h-3.5 text-emerald-600" />
                Approved by InternProven
              </span>

              <div className="flex items-center gap-2">
                {project.repo_url && (
                  <a
                    href={project.repo_url}
                    target="_blank"
                    rel="noopener noreferrer"
                    className="inline-flex items-center gap-1 text-xs font-bold text-slate-700 hover:text-[#142B4A] bg-white border border-slate-200 px-2.5 py-1.5 rounded-lg shadow-2xs transition-colors"
                  >
                    <Github className="w-3.5 h-3.5" />
                    Repository
                  </a>
                )}

                {project.demo_url && (
                  <a
                    href={project.demo_url}
                    target="_blank"
                    rel="noopener noreferrer"
                    className="inline-flex items-center gap-1 text-xs font-bold text-white bg-[#187A63] hover:bg-[#13614F] px-2.5 py-1.5 rounded-lg shadow-2xs transition-colors"
                  >
                    <ExternalLink className="w-3.5 h-3.5" />
                    Live Demo
                  </a>
                )}
              </div>
            </div>
          </div>
        ))}
      </div>
    </div>
  );
};

