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
  const education = (resume.education || []).filter((e) => e.institution?.trim() || e.degree?.trim());
  const experience = (resume.experience || []).filter((e) => e.company?.trim() || e.position?.trim());
  const skills = (resume.skills || []).filter((s) => s.name?.trim());
  const projects = (resume.projects || []).filter((p) => p.title?.trim() || p.description?.trim());
  const certs = (resume.certifications || []).filter(
    (c) => c.name?.trim() || c.issuer?.trim() || c.credential_id?.trim()
  );
  const summary = (resume.summary || '').trim();
  const photoUrl = pInfo?.photo_url || null;

  // Group skills by category for preview
  const skillCategories = Array.from(new Set(skills.map((s) => s.category || 'Other')));

  const cleanDomain = (url: string) => url.replace(/^https?:\/\/(www\.)?/i, '').replace(/\/$/, '');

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
          className="w-full max-w-[720px] bg-white rounded-lg shadow-md border border-slate-300/80 p-7 sm:p-10 text-slate-800 transition-all text-xs leading-normal select-text min-h-[880px]"
        >
          {/* MODERN TEMPLATE LAYOUT */}
          {template === 'modern' && (
            <div className="space-y-5">
              {/* Header with Navy Accent Bar + Optional Passport Photo */}
              <div className="border-b-2 border-[#142B4A] pb-4 flex items-center justify-between gap-4">
                <div className="border-l-4 border-[#142B4A] pl-4 py-0.5 flex-1 min-w-0">
                  <h1 className="text-2xl sm:text-3xl font-extrabold text-[#142B4A] tracking-tight">
                    {pInfo?.full_name || 'Your Full Name'}
                  </h1>

                  {pInfo?.summary_headline && (
                    <p className="text-sm font-semibold text-[#187A63] mt-0.5">
                      {pInfo.summary_headline}
                    </p>
                  )}

                  {/* Contact Links */}
                  <div className="flex flex-wrap items-center gap-x-3.5 gap-y-1 text-[11px] text-slate-600 mt-2 font-medium">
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
                        <span>{cleanDomain(pInfo.website)}</span>
                      </span>
                    )}
                    {pInfo?.linkedin && (
                      <span className="flex items-center gap-1 text-[#142B4A]">
                        <Linkedin className="w-3 h-3" />
                        <span>{cleanDomain(pInfo.linkedin)}</span>
                      </span>
                    )}
                    {pInfo?.github && (
                      <span className="flex items-center gap-1 text-slate-800">
                        <Github className="w-3 h-3" />
                        <span>{cleanDomain(pInfo.github)}</span>
                      </span>
                    )}
                  </div>
                </div>

                {photoUrl && (
                  <div className="w-[74px] h-[95px] shrink-0 rounded-md border border-slate-300 bg-slate-50 p-0.5 shadow-2xs overflow-hidden">
                    <img
                      src={photoUrl}
                      alt={pInfo?.full_name || 'Passport Photo'}
                      className="w-full h-full object-cover rounded-[3px]"
                    />
                  </div>
                )}
              </div>

              {/* Summary */}
              {summary && (
                <div className="space-y-1.5">
                  <h2 className="text-xs font-bold uppercase tracking-wider text-[#142B4A] border-b-2 border-[#187A63] pb-1">
                    Professional Summary
                  </h2>
                  <p className="text-slate-600 leading-relaxed text-xs">{summary}</p>
                </div>
              )}

              {/* Experience */}
              {experience.length > 0 && (
                <div className="space-y-3">
                  <h2 className="text-xs font-bold uppercase tracking-wider text-[#142B4A] border-b-2 border-[#187A63] pb-1">
                    Work &amp; Internship Experience
                  </h2>
                  <div className="space-y-3">
                    {experience.map((exp) => (
                      <div key={exp.id} className="space-y-0.5">
                        <div className="flex flex-wrap items-baseline justify-between gap-1">
                          <span className="font-bold text-slate-900 text-xs sm:text-sm">
                            {exp.position || 'Role'}
                          </span>
                          {(exp.start_date || exp.end_date || exp.current) && (
                            <span className="text-[11px] text-slate-500 font-semibold">
                              {exp.start_date || ''}
                              {exp.start_date && (exp.end_date || exp.current) ? ' — ' : ''}
                              {exp.current ? 'Present' : exp.end_date}
                            </span>
                          )}
                        </div>
                        {exp.company && (
                          <div className="text-xs font-semibold text-[#187A63]">{exp.company}</div>
                        )}
                        {exp.description && (
                          <div className="text-slate-600 text-xs leading-relaxed whitespace-pre-line">
                            {exp.description}
                          </div>
                        )}
                      </div>
                    ))}
                  </div>
                </div>
              )}

              {/* Projects */}
              {projects.length > 0 && (
                <div className="space-y-3">
                  <h2 className="text-xs font-bold uppercase tracking-wider text-[#142B4A] border-b-2 border-[#187A63] pb-1">
                    Key Projects
                  </h2>
                  <div className="space-y-3">
                    {projects.map((proj) => (
                      <div key={proj.id} className="space-y-1">
                        <div className="flex flex-wrap items-baseline justify-between gap-1">
                          <span className="font-bold text-slate-900 text-xs sm:text-sm">
                            {proj.title}
                          </span>
                          {proj.date && (
                            <span className="text-[11px] text-slate-500 font-semibold">{proj.date}</span>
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
                        {proj.url && (
                          <p className="text-[11px] text-[#187A63] underline">{cleanDomain(proj.url)}</p>
                        )}
                      </div>
                    ))}
                  </div>
                </div>
              )}

              {/* Skills */}
              {skills.length > 0 && (
                <div className="space-y-2">
                  <h2 className="text-xs font-bold uppercase tracking-wider text-[#142B4A] border-b-2 border-[#187A63] pb-1">
                    Skills &amp; Competencies
                  </h2>
                  <div className="space-y-1">
                    {skillCategories.map((cat) => {
                      const inCat = skills.filter((s) => (s.category || 'Other') === cat);
                      return (
                        <div key={cat} className="text-xs leading-relaxed flex flex-col sm:flex-row sm:gap-3">
                          <strong className="text-[#142B4A] font-semibold sm:w-40 shrink-0">{cat}:</strong>
                          <span className="text-slate-600">
                            {inCat.map((s) => s.name).join(', ')}
                          </span>
                        </div>
                      );
                    })}
                  </div>
                </div>
              )}

              {/* Education */}
              {education.length > 0 && (
                <div className="space-y-3">
                  <h2 className="text-xs font-bold uppercase tracking-wider text-[#142B4A] border-b-2 border-[#187A63] pb-1">
                    Education
                  </h2>
                  <div className="space-y-2.5">
                    {education.map((edu) => (
                      <div key={edu.id} className="space-y-0.5">
                        <div className="flex flex-wrap items-baseline justify-between gap-1">
                          <span className="font-bold text-slate-900 text-xs sm:text-sm">
                            {edu.institution}
                          </span>
                          {(edu.start_date || edu.end_date) && (
                            <span className="text-[11px] text-slate-500 font-semibold">
                              {edu.start_date || ''}
                              {edu.start_date && edu.end_date ? ' — ' : ''}
                              {edu.end_date}
                            </span>
                          )}
                        </div>
                        <div className="text-xs text-[#187A63] font-semibold">
                          {edu.degree}
                          {edu.field ? `, ${edu.field}` : ''}
                        </div>
                        {edu.description && (
                          <p className="text-slate-600 text-xs leading-relaxed">{edu.description}</p>
                        )}
                      </div>
                    ))}
                  </div>
                </div>
              )}

              {/* Certifications */}
              {certs.length > 0 && (
                <div className="space-y-2.5">
                  <h2 className="text-xs font-bold uppercase tracking-wider text-[#142B4A] border-b-2 border-[#187A63] pb-1">
                    Certifications &amp; Credentials
                  </h2>
                  <div className="space-y-2">
                    {certs.map((c) => (
                      <div key={c.id} className="space-y-0.5 text-xs">
                        <div className="flex items-baseline justify-between gap-2">
                          <div className="flex items-center gap-1.5 flex-wrap">
                            <span className="font-bold text-slate-900">
                              {c.name || 'Certificate'}
                            </span>
                            {(c.credential_id || c.url) && (
                              <span className="inline-flex items-center gap-0.5 text-[10px] px-1.5 py-0.5 rounded bg-emerald-50 border border-emerald-200 text-[#187A63] font-bold uppercase">
                                <CheckCircle2 className="w-2.5 h-2.5" />
                                Verified
                              </span>
                            )}
                          </div>
                          {c.date && <span className="text-[11px] text-slate-500 font-semibold">{c.date}</span>}
                        </div>
                        <div className="text-slate-500 text-[11px]">
                          Issued by {c.issuer || 'InternProven'}
                          {c.credential_id ? ` · Credential ID: ${c.credential_id}` : ''}
                        </div>
                        {c.url && (
                          <p className="text-[11px] text-[#187A63] underline">{cleanDomain(c.url)}</p>
                        )}
                      </div>
                    ))}
                  </div>
                </div>
              )}
            </div>
          )}

          {/* CLASSIC / MINIMAL TEMPLATE PREVIEWS */}
          {(template === 'classic' || template === 'minimal') && (
            <div className={`space-y-5 ${template === 'classic' ? 'font-serif' : 'font-sans'}`}>
              {/* Header */}
              <div
                className={`pb-4 ${
                  template === 'classic'
                    ? 'border-b-2 border-slate-800'
                    : 'border-b border-slate-300'
                }`}
              >
                {photoUrl ? (
                  <div className="flex items-center justify-between gap-4">
                    <div className="flex-1 min-w-0">
                      <h1
                        className={`tracking-tight text-slate-900 ${
                          template === 'classic'
                            ? 'text-2xl font-bold uppercase tracking-wider'
                            : 'text-2xl font-light'
                        }`}
                      >
                        {pInfo?.full_name || 'Your Full Name'}
                      </h1>
                      {pInfo?.summary_headline && (
                        <p className="text-xs italic text-slate-600 mt-0.5">{pInfo.summary_headline}</p>
                      )}
                      <div className="flex flex-wrap items-center gap-x-2.5 gap-y-1 text-[11px] text-slate-600 mt-1.5">
                        {pInfo?.email && <span>{pInfo.email}</span>}
                        {pInfo?.phone && <span>• {pInfo.phone}</span>}
                        {pInfo?.location && <span>• {pInfo.location}</span>}
                        {pInfo?.linkedin && <span>• {cleanDomain(pInfo.linkedin)}</span>}
                        {pInfo?.github && <span>• {cleanDomain(pInfo.github)}</span>}
                        {pInfo?.website && <span>• {cleanDomain(pInfo.website)}</span>}
                      </div>
                    </div>
                    <div className="w-[74px] h-[95px] shrink-0 border border-slate-300 p-0.5 bg-white">
                      <img
                        src={photoUrl}
                        alt={pInfo?.full_name || 'Passport Photo'}
                        className="w-full h-full object-cover"
                      />
                    </div>
                  </div>
                ) : (
                  <div className={template === 'classic' ? 'text-center' : 'text-left'}>
                    <h1
                      className={`tracking-tight text-slate-900 ${
                        template === 'classic'
                          ? 'text-2xl font-bold uppercase tracking-wider'
                          : 'text-2xl font-light'
                      }`}
                    >
                      {pInfo?.full_name || 'Your Full Name'}
                    </h1>
                    {pInfo?.summary_headline && (
                      <p className="text-xs italic text-slate-600 mt-0.5">{pInfo.summary_headline}</p>
                    )}
                    <div
                      className={`flex flex-wrap gap-x-2.5 gap-y-1 text-[11px] text-slate-600 mt-1.5 ${
                        template === 'classic' ? 'justify-center' : 'justify-start'
                      }`}
                    >
                      {pInfo?.email && <span>{pInfo.email}</span>}
                      {pInfo?.phone && <span>• {pInfo.phone}</span>}
                      {pInfo?.location && <span>• {pInfo.location}</span>}
                      {pInfo?.linkedin && <span>• {cleanDomain(pInfo.linkedin)}</span>}
                      {pInfo?.github && <span>• {cleanDomain(pInfo.github)}</span>}
                      {pInfo?.website && <span>• {cleanDomain(pInfo.website)}</span>}
                    </div>
                  </div>
                )}
              </div>

              {summary && (
                <div>
                  <h2
                    className={`text-xs uppercase pb-1 mb-2 ${
                      template === 'classic'
                        ? 'font-bold tracking-wider text-slate-900 border-b border-slate-700'
                        : 'font-semibold tracking-widest text-slate-600 border-b border-slate-200'
                    }`}
                  >
                    {template === 'classic' ? 'Professional Summary' : 'Summary'}
                  </h2>
                  <p className="text-slate-700 text-xs leading-relaxed">{summary}</p>
                </div>
              )}

              {experience.length > 0 && (
                <div>
                  <h2
                    className={`text-xs uppercase pb-1 mb-2.5 ${
                      template === 'classic'
                        ? 'font-bold tracking-wider text-slate-900 border-b border-slate-700'
                        : 'font-semibold tracking-widest text-slate-600 border-b border-slate-200'
                    }`}
                  >
                    {template === 'classic' ? 'Professional Experience' : 'Experience'}
                  </h2>
                  <div className="space-y-2.5">
                    {experience.map((e) => (
                      <div key={e.id}>
                        <div className="flex justify-between font-bold text-xs text-slate-900">
                          <span>{e.position}</span>
                          {(e.start_date || e.end_date || e.current) && (
                            <span className="text-slate-500 font-normal italic">
                              {e.start_date || ''}
                              {e.start_date && (e.end_date || e.current) ? ' — ' : ''}
                              {e.current ? 'Present' : e.end_date}
                            </span>
                          )}
                        </div>
                        {e.company && <div className="text-xs italic text-slate-700">{e.company}</div>}
                        {e.description && (
                          <p className="text-xs text-slate-600 mt-0.5 whitespace-pre-line">{e.description}</p>
                        )}
                      </div>
                    ))}
                  </div>
                </div>
              )}

              {education.length > 0 && (
                <div>
                  <h2
                    className={`text-xs uppercase pb-1 mb-2.5 ${
                      template === 'classic'
                        ? 'font-bold tracking-wider text-slate-900 border-b border-slate-700'
                        : 'font-semibold tracking-widest text-slate-600 border-b border-slate-200'
                    }`}
                  >
                    Education
                  </h2>
                  <div className="space-y-2">
                    {education.map((edu) => (
                      <div key={edu.id}>
                        <div className="flex justify-between text-xs">
                          <span className="font-bold text-slate-900">{edu.institution}</span>
                          {(edu.start_date || edu.end_date) && (
                            <span className="text-slate-500 italic">
                              {edu.start_date || ''}
                              {edu.start_date && edu.end_date ? ' — ' : ''}
                              {edu.end_date}
                            </span>
                          )}
                        </div>
                        <div className="text-xs italic text-slate-700">
                          {edu.degree}
                          {edu.field ? `, ${edu.field}` : ''}
                        </div>
                        {edu.description && <p className="text-xs text-slate-600 mt-0.5">{edu.description}</p>}
                      </div>
                    ))}
                  </div>
                </div>
              )}

              {skills.length > 0 && (
                <div>
                  <h2
                    className={`text-xs uppercase pb-1 mb-2 ${
                      template === 'classic'
                        ? 'font-bold tracking-wider text-slate-900 border-b border-slate-700'
                        : 'font-semibold tracking-widest text-slate-600 border-b border-slate-200'
                    }`}
                  >
                    {template === 'classic' ? 'Areas of Expertise' : 'Skills'}
                  </h2>
                  <div className="space-y-1">
                    {skillCategories.map((cat) => {
                      const inCat = skills.filter((s) => (s.category || 'Other') === cat);
                      return (
                        <div key={cat} className="text-xs flex flex-col sm:flex-row sm:gap-3">
                          <strong className="text-slate-900 sm:w-40 shrink-0">{cat}:</strong>
                          <span className="text-slate-700">{inCat.map((s) => s.name).join(', ')}</span>
                        </div>
                      );
                    })}
                  </div>
                </div>
              )}

              {projects.length > 0 && (
                <div>
                  <h2
                    className={`text-xs uppercase pb-1 mb-2.5 ${
                      template === 'classic'
                        ? 'font-bold tracking-wider text-slate-900 border-b border-slate-700'
                        : 'font-semibold tracking-widest text-slate-600 border-b border-slate-200'
                    }`}
                  >
                    {template === 'classic' ? 'Key Projects & Implementations' : 'Projects'}
                  </h2>
                  <div className="space-y-2.5">
                    {projects.map((proj) => (
                      <div key={proj.id}>
                        <div className="flex justify-between font-bold text-xs text-slate-900">
                          <span>{proj.title}</span>
                          {proj.date && <span className="text-slate-500 font-normal italic">{proj.date}</span>}
                        </div>
                        {proj.technologies && proj.technologies.length > 0 && (
                          <div className="text-[11px] italic text-slate-600">
                            {template === 'classic' ? `Technologies: ${proj.technologies.join(', ')}` : proj.technologies.join(' • ')}
                          </div>
                        )}
                        {proj.description && (
                          <p className="text-xs text-slate-700 mt-0.5 whitespace-pre-line">{proj.description}</p>
                        )}
                        {proj.url && <p className="text-[11px] text-slate-700 underline">{cleanDomain(proj.url)}</p>}
                      </div>
                    ))}
                  </div>
                </div>
              )}

              {certs.length > 0 && (
                <div>
                  <h2
                    className={`text-xs uppercase pb-1 mb-2.5 ${
                      template === 'classic'
                        ? 'font-bold tracking-wider text-slate-900 border-b border-slate-700'
                        : 'font-semibold tracking-widest text-slate-600 border-b border-slate-200'
                    }`}
                  >
                    {template === 'classic' ? 'Certifications & Accreditations' : 'Certifications'}
                  </h2>
                  <div className="space-y-2">
                    {certs.map((c) => (
                      <div key={c.id}>
                        <div className="flex justify-between text-xs">
                          <span className="font-bold text-slate-900">{c.name || 'Certificate'}</span>
                          {c.date && <span className="text-slate-500 italic">{c.date}</span>}
                        </div>
                        <div className="text-[11px] text-slate-600">
                          Issued by {c.issuer || 'InternProven'}
                          {c.credential_id ? ` • Credential ID: ${c.credential_id}` : ''}
                        </div>
                        {c.url && <p className="text-[11px] text-slate-700 underline">{cleanDomain(c.url)}</p>}
                      </div>
                    ))}
                  </div>
                </div>
              )}
            </div>
          )}
        </div>
      </div>
    </div>
  );
};
