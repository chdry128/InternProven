import React from 'react';
import type { Resume, ResumeTemplate } from '../../types/resume';
import { Download, Mail, Phone, MapPin, Globe, Linkedin, Github, CheckCircle2 } from 'lucide-react';

interface LivePreviewProps {
  resume: Resume;
  template: ResumeTemplate;
  onDownload?: () => void;
}

export const LivePreview: React.FC<LivePreviewProps> = ({ resume, template, onDownload }) => {
  const pInfo = resume.personal_info;
  const education = resume.education || [];
  const experience = resume.experience || [];
  const skills = resume.skills || [];
  const projects = resume.projects || [];
  const certs = resume.certifications || [];
  const summary = (resume.summary || '').trim();

  // Group skills by category for preview
  const skillCategories = Array.from(new Set(skills.map((s) => s.category || 'Skills')));

  return (
    <div className="flex flex-col h-full bg-slate-100 rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
      {/* Preview Header Bar */}
      <div className="bg-white px-4 py-3 border-b border-slate-200 flex items-center justify-between gap-2">
        <div className="flex items-center gap-2">
          <span className="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse" />
          <span className="text-xs font-bold uppercase tracking-wider text-slate-700">
            Live Resume Preview
          </span>
          <span className="text-[11px] font-semibold text-slate-400 capitalize">
            ({template})
          </span>
        </div>

        <button
          type="button"
          onClick={onDownload}
          className="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 hover:border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold shadow-2xs hover:shadow-xs transition-all cursor-pointer"
          title="Download Resume as PDF"
        >
          <Download className="w-3.5 h-3.5 text-[#187A63]" />
          <span>Download PDF</span>
        </button>
      </div>

      {/* Scaled Preview Document Sheet */}
      <div className="flex-1 p-4 sm:p-6 overflow-y-auto flex justify-center bg-slate-200/60">
        <div
          id="resume-live-preview-sheet"
          className="w-full max-w-[720px] bg-white rounded-lg shadow-md border border-slate-300/80 p-6 sm:p-8 text-slate-800 transition-all text-xs leading-normal select-text min-h-[880px]"
        >
          {/* MODERN TEMPLATE LAYOUT */}
          {template === 'modern' && (
            <div className="space-y-6">
              {/* Header with Navy Top/Left Accent */}
              <div className="border-l-4 border-[#142B4A] pl-4 sm:pl-5 py-1">
                <h1 className="text-2xl sm:text-3xl font-extrabold text-[#142B4A] tracking-tight">
                  {pInfo?.full_name || 'Your Full Name'}
                </h1>

                {pInfo?.summary_headline && (
                  <p className="text-sm font-semibold text-[#187A63] mt-0.5">
                    {pInfo.summary_headline}
                  </p>
                )}

                {/* Contact Links */}
                <div className="flex flex-wrap items-center gap-x-4 gap-y-1 text-[11px] text-slate-600 mt-2 font-medium">
                  {pInfo?.email && (
                    <span className="flex items-center gap-1">
                      <Mail className="w-3 h-3 text-slate-400" />
                      <span>{pInfo.email}</span>
                    </span>
                  )}
                  {pInfo?.phone && (
                    <span className="flex items-center gap-1">
                      <Phone className="w-3 h-3 text-slate-400" />
                      <span>{pInfo.phone}</span>
                    </span>
                  )}
                  {pInfo?.location && (
                    <span className="flex items-center gap-1">
                      <MapPin className="w-3 h-3 text-slate-400" />
                      <span>{pInfo.location}</span>
                    </span>
                  )}
                  {pInfo?.website && (
                    <span className="flex items-center gap-1 text-[#187A63]">
                      <Globe className="w-3 h-3" />
                      <span>{pInfo.website.replace(/^https?:\/\//, '')}</span>
                    </span>
                  )}
                  {pInfo?.linkedin && (
                    <span className="flex items-center gap-1 text-[#142B4A]">
                      <Linkedin className="w-3 h-3" />
                      <span>LinkedIn</span>
                    </span>
                  )}
                  {pInfo?.github && (
                    <span className="flex items-center gap-1 text-slate-800">
                      <Github className="w-3 h-3" />
                      <span>GitHub</span>
                    </span>
                  )}
                </div>
              </div>

              {/* Summary */}
              {summary && (
                <div className="space-y-1.5">
                  <h2 className="text-xs font-bold uppercase tracking-wider text-[#142B4A] border-b border-slate-200 pb-1">
                    Professional Summary
                  </h2>
                  <p className="text-slate-600 leading-relaxed text-xs">
                    {summary}
                  </p>
                </div>
              )}

              {/* Experience */}
              {experience.length > 0 && (
                <div className="space-y-3">
                  <h2 className="text-xs font-bold uppercase tracking-wider text-[#142B4A] border-b border-slate-200 pb-1">
                    Work Experience
                  </h2>
                  <div className="space-y-3">
                    {experience.map((exp) => (
                      <div key={exp.id} className="space-y-1">
                        <div className="flex flex-wrap items-baseline justify-between gap-1">
                          <span className="font-bold text-slate-900 text-xs sm:text-sm">
                            {exp.position}
                          </span>
                          <span className="text-[11px] text-slate-500 font-mono">
                            {exp.start_date || ''}
                            {exp.start_date && (exp.end_date || exp.current) ? ' – ' : ''}
                            {exp.current ? 'Present' : exp.end_date}
                          </span>
                        </div>
                        <div className="text-xs font-semibold text-[#187A63]">
                          {exp.company}
                        </div>
                        {exp.description && (
                          <div className="text-slate-600 text-xs leading-relaxed whitespace-pre-line pl-1">
                            {exp.description}
                          </div>
                        )}
                      </div>
                    ))}
                  </div>
                </div>
              )}

              {/* Education */}
              {education.length > 0 && (
                <div className="space-y-3">
                  <h2 className="text-xs font-bold uppercase tracking-wider text-[#142B4A] border-b border-slate-200 pb-1">
                    Education
                  </h2>
                  <div className="space-y-3">
                    {education.map((edu) => (
                      <div key={edu.id} className="space-y-1">
                        <div className="flex flex-wrap items-baseline justify-between gap-1">
                          <span className="font-bold text-slate-900 text-xs sm:text-sm">
                            {edu.degree} {edu.field ? `in ${edu.field}` : ''}
                          </span>
                          <span className="text-[11px] text-slate-500 font-mono">
                            {edu.start_date || ''}
                            {edu.start_date && edu.end_date ? ' – ' : ''}
                            {edu.end_date}
                          </span>
                        </div>
                        <div className="text-xs text-slate-600 font-medium">
                          {edu.institution}
                        </div>
                        {edu.description && (
                          <p className="text-slate-500 text-xs leading-relaxed">
                            {edu.description}
                          </p>
                        )}
                      </div>
                    ))}
                  </div>
                </div>
              )}

              {/* Projects */}
              {projects.length > 0 && (
                <div className="space-y-3">
                  <h2 className="text-xs font-bold uppercase tracking-wider text-[#142B4A] border-b border-slate-200 pb-1">
                    Key Projects
                  </h2>
                  <div className="space-y-3">
                    {projects.map((proj) => (
                      <div key={proj.id} className="space-y-1">
                        <div className="flex flex-wrap items-baseline justify-between gap-1">
                          <div className="flex items-center gap-2">
                            <span className="font-bold text-slate-900 text-xs sm:text-sm">
                              {proj.title}
                            </span>
                            {proj.url && (
                              <span className="text-[10px] text-[#187A63] font-medium underline">
                                Link
                              </span>
                            )}
                          </div>
                          {proj.date && (
                            <span className="text-[11px] text-slate-500 font-mono">{proj.date}</span>
                          )}
                        </div>
                        {proj.technologies && proj.technologies.length > 0 && (
                          <div className="flex flex-wrap gap-1 text-[10px] text-[#187A63] font-semibold">
                            {proj.technologies.map((t) => (
                              <span key={t} className="bg-[#187A63]/10 px-1.5 py-0.5 rounded">
                                {t}
                              </span>
                            ))}
                          </div>
                        )}
                        {proj.description && (
                          <p className="text-slate-600 text-xs leading-relaxed whitespace-pre-line">
                            {proj.description}
                          </p>
                        )}
                      </div>
                    ))}
                  </div>
                </div>
              )}

              {/* Skills */}
              {skills.length > 0 && (
                <div className="space-y-2">
                  <h2 className="text-xs font-bold uppercase tracking-wider text-[#142B4A] border-b border-slate-200 pb-1">
                    Skills &amp; Competencies
                  </h2>
                  <div className="space-y-1.5">
                    {skillCategories.map((cat) => {
                      const inCat = skills.filter((s) => (s.category || 'Skills') === cat);
                      return (
                        <div key={cat} className="text-xs leading-relaxed">
                          <strong className="text-slate-800 font-semibold">{cat}: </strong>
                          <span className="text-slate-600">
                            {inCat.map((s) => s.name).join(', ')}
                          </span>
                        </div>
                      );
                    })}
                  </div>
                </div>
              )}

              {/* Certifications */}
              {certs.length > 0 && (
                <div className="space-y-2.5">
                  <h2 className="text-xs font-bold uppercase tracking-wider text-[#142B4A] border-b border-slate-200 pb-1">
                    Certifications &amp; Credentials
                  </h2>
                  <div className="space-y-2">
                    {certs.map((c) => (
                      <div key={c.id} className="flex items-start justify-between gap-2 text-xs">
                        <div>
                          <span className="font-bold text-slate-900 block">
                            {c.name}
                          </span>
                          <span className="text-slate-500 text-[11px]">
                            {c.issuer} {c.credential_id ? `· ID: ${c.credential_id}` : ''}
                          </span>
                        </div>
                        {c.url && (
                          <span className="inline-flex items-center gap-1 text-[11px] text-[#187A63] font-semibold flex-shrink-0">
                            <CheckCircle2 className="w-3 h-3" />
                            <span>Verified</span>
                          </span>
                        )}
                      </div>
                    ))}
                  </div>
                </div>
              )}
            </div>
          )}

          {/* CLASSIC / MINIMAL TEMPLATE PREVIEWS (Styling placeholder note for 3D) */}
          {(template === 'classic' || template === 'minimal') && (
            <div className={`space-y-6 ${template === 'classic' ? 'font-serif' : 'font-sans'}`}>
              <div className="text-center border-b border-slate-300 pb-4">
                <h1 className="text-2xl font-bold tracking-tight text-slate-900">
                  {pInfo?.full_name || 'Your Full Name'}
                </h1>
                <div className="flex flex-wrap justify-center gap-3 text-xs text-slate-600 mt-1">
                  {pInfo?.email && <span>{pInfo.email}</span>}
                  {pInfo?.phone && <span>{pInfo.phone}</span>}
                  {pInfo?.location && <span>{pInfo.location}</span>}
                </div>
              </div>

              {summary && (
                <div>
                  <h2 className="text-xs font-bold uppercase tracking-wider text-slate-800 border-b border-slate-200 pb-1 mb-2">
                    Summary
                  </h2>
                  <p className="text-slate-700 text-xs leading-relaxed">{summary}</p>
                </div>
              )}

              {experience.length > 0 && (
                <div>
                  <h2 className="text-xs font-bold uppercase tracking-wider text-slate-800 border-b border-slate-200 pb-1 mb-2">
                    Experience
                  </h2>
                  <div className="space-y-2.5">
                    {experience.map((e) => (
                      <div key={e.id}>
                        <div className="flex justify-between font-bold text-xs">
                          <span>{e.position} — {e.company}</span>
                          <span className="text-slate-500 font-normal">{e.end_date || 'Present'}</span>
                        </div>
                        <p className="text-xs text-slate-600 mt-0.5 whitespace-pre-line">{e.description}</p>
                      </div>
                    ))}
                  </div>
                </div>
              )}

              {education.length > 0 && (
                <div>
                  <h2 className="text-xs font-bold uppercase tracking-wider text-slate-800 border-b border-slate-200 pb-1 mb-2">
                    Education
                  </h2>
                  <div className="space-y-2">
                    {education.map((edu) => (
                      <div key={edu.id} className="flex justify-between text-xs">
                        <span><strong>{edu.degree}</strong>, {edu.institution}</span>
                        <span className="text-slate-500">{edu.end_date}</span>
                      </div>
                    ))}
                  </div>
                </div>
              )}

              {skills.length > 0 && (
                <div>
                  <h2 className="text-xs font-bold uppercase tracking-wider text-slate-800 border-b border-slate-200 pb-1 mb-2">
                    Skills
                  </h2>
                  <p className="text-xs text-slate-700">{skills.map((s) => s.name).join(', ')}</p>
                </div>
              )}

              <div className="pt-4 border-t border-dashed border-slate-300 text-center">
                <p className="text-[11px] text-slate-400 italic">
                  Note: Final custom typography and page margins for {template} template are rendered in Section 3D PDF engine.
                </p>
              </div>
            </div>
          )}
        </div>
      </div>
    </div>
  );
};
