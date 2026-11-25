import React, { useState, useMemo } from 'react';
import { Link } from '@inertiajs/react';
import PublicContentLayout, { SeoProps } from '../../layouts/PublicContentLayout';
import {
  Search,
  Clock,
  Layers,
  ArrowRight,
  ShieldAlert,
  GraduationCap,
  Briefcase,
  SlidersHorizontal,
} from 'lucide-react';

export interface ProgramItem {
  id: string;
  slug: string;
  title: string;
  discipline: string;
  level: string;
  academicTier: string;
  academicTierLabel: string;
  tagline: string;
  overview: string;
  simulatedScenario: string;
  practicalSkills: string[];
  duration: string;
  weeklyEffort: string;
  tasksCount: number;
  finalProjectTitle: string;
  assessmentMethod: string;
  credential: string;
}

interface ProgramsProps {
  programs: ProgramItem[];
  seo?: SeoProps;
}

export const Programs: React.FC<ProgramsProps> = ({ programs = [], seo }) => {
  const [searchQuery, setSearchQuery] = useState('');
  const [selectedTier, setSelectedTier] = useState<'all' | 'bachelor' | 'junior'>('all');
  const [selectedDiscipline, setSelectedDiscipline] = useState<string>('all');

  // Extract unique disciplines
  const disciplines = useMemo(() => {
    const set = new Set<string>();
    programs.forEach((p) => {
      if (p.discipline) set.add(p.discipline);
    });
    return Array.from(set).sort();
  }, [programs]);

  // Filtered programs
  const filteredPrograms = useMemo(() => {
    return programs.filter((p) => {
      // Tier match
      if (selectedTier !== 'all') {
        const tier = (p.academicTier || '').toLowerCase();
        if (selectedTier === 'junior' && tier !== 'junior') return false;
        if (selectedTier === 'bachelor' && tier === 'junior') return false;
      }

      // Discipline match
      if (selectedDiscipline !== 'all' && p.discipline !== selectedDiscipline) {
        return false;
      }

      // Search match
      if (searchQuery.trim()) {
        const query = searchQuery.toLowerCase().trim();
        const titleMatch = p.title.toLowerCase().includes(query);
        const taglineMatch = (p.tagline || '').toLowerCase().includes(query);
        const discMatch = (p.discipline || '').toLowerCase().includes(query);
        const skillsMatch = (p.practicalSkills || []).some((s) => s.toLowerCase().includes(query));
        const projectMatch = (p.finalProjectTitle || '').toLowerCase().includes(query);

        if (!titleMatch && !taglineMatch && !discMatch && !skillsMatch && !projectMatch) {
          return false;
        }
      }

      return true;
    });
  }, [programs, selectedTier, selectedDiscipline, searchQuery]);

  return (
    <PublicContentLayout
      title="Practical Internship Programs"
      subtitle="Explore 12 structured virtual internship programs spanning software engineering, financial modeling, biological research, business strategy, and data intelligence."
      badge="Curriculum & Programs"
      breadcrumbs={[{ label: 'Programs' }]}
      seo={seo}
      maxWidth="wide"
    >
      <div className="space-y-10">
        {/* Transparent Educational Disclosure Alert */}
        <div className="bg-amber-50/80 border border-amber-200/90 rounded-2xl p-5 text-amber-900 text-sm flex items-start gap-3.5 leading-relaxed">
          <ShieldAlert className="w-5 h-5 text-amber-700 shrink-0 mt-0.5" />
          <div>
            <span className="font-semibold text-amber-950">Independent Practical Learning Notice:</span>{' '}
            InternProven programs provide simulated industry projects and independent competency development. They do not confer accredited university degrees or guarantee job placement. All projects feature transparent 100-point rubrics and a 60-point passing score.
          </div>
        </div>

        {/* Filter & Search Bar */}
        <div className="bg-white p-6 sm:p-7 rounded-2xl border border-slate-200/90 shadow-xs space-y-5">
          <div className="grid grid-cols-1 md:grid-cols-12 gap-4 items-center">
            {/* Search Input */}
            <div className="md:col-span-5 relative">
              <label htmlFor="programs-catalog-search" className="sr-only">
                Search programs, skills, or projects
              </label>
              <Search className="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" />
              <input
                id="programs-catalog-search"
                type="text"
                placeholder="Search programs, skills, or projects..."
                value={searchQuery}
                onChange={(e) => setSearchQuery(e.target.value)}
                aria-label="Search programs, skills, or projects"
                className="w-full pl-10 pr-4 py-2.5 text-sm rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#187A63]/30 focus:border-[#187A63] bg-slate-50/50"
              />
            </div>

            {/* Academic Tier Filter */}
            <div className="md:col-span-4 flex items-center gap-1.5 p-1 bg-slate-100 rounded-xl">
              <button
                type="button"
                onClick={() => setSelectedTier('all')}
                className={`flex-1 py-1.5 text-xs font-semibold rounded-lg transition-all ${
                  selectedTier === 'all'
                    ? 'bg-white text-[#142B4A] shadow-xs'
                    : 'text-slate-600 hover:text-slate-900'
                }`}
              >
                All ({programs.length})
              </button>
              <button
                type="button"
                onClick={() => setSelectedTier('bachelor')}
                className={`flex-1 py-1.5 text-xs font-semibold rounded-lg transition-all ${
                  selectedTier === 'bachelor'
                    ? 'bg-white text-[#142B4A] shadow-xs'
                    : 'text-slate-600 hover:text-slate-900'
                }`}
              >
                Bachelor (9)
              </button>
              <button
                type="button"
                onClick={() => setSelectedTier('junior')}
                className={`flex-1 py-1.5 text-xs font-semibold rounded-lg transition-all ${
                  selectedTier === 'junior'
                    ? 'bg-white text-[#142B4A] shadow-xs'
                    : 'text-slate-600 hover:text-slate-900'
                }`}
              >
                Junior +2 (3)
              </button>
            </div>

            {/* Discipline Selector */}
            <div className="md:col-span-3">
              <select
                value={selectedDiscipline}
                onChange={(e) => setSelectedDiscipline(e.target.value)}
                className="w-full py-2.5 px-3 text-sm rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#187A63]/30 focus:border-[#187A63] bg-slate-50/50 text-slate-700"
              >
                <option value="all">All Disciplines</option>
                {disciplines.map((d) => (
                  <option key={d} value={d}>
                    {d}
                  </option>
                ))}
              </select>
            </div>
          </div>

          {/* Active summary counts */}
          <div className="flex items-center justify-between text-xs text-slate-500 pt-2 border-t border-slate-100">
            <span>
              Showing <strong className="text-slate-800">{filteredPrograms.length}</strong> of{' '}
              {programs.length} programs
            </span>
            {(searchQuery || selectedTier !== 'all' || selectedDiscipline !== 'all') && (
              <button
                onClick={() => {
                  setSearchQuery('');
                  setSelectedTier('all');
                  setSelectedDiscipline('all');
                }}
                className="text-[#187A63] hover:underline font-medium"
              >
                Reset filters
              </button>
            )}
          </div>
        </div>

        {/* Programs Grid */}
        {filteredPrograms.length > 0 ? (
          <div className="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8">
            {filteredPrograms.map((program) => {
              const isJunior = (program.academicTier || '').toLowerCase() === 'junior';

              return (
                <div
                  key={program.id}
                  className="bg-white rounded-3xl border border-slate-200/90 shadow-xs hover:shadow-md transition-all duration-200 flex flex-col justify-between overflow-hidden group"
                >
                  <div className="p-7 sm:p-8 space-y-5">
                    {/* Top Badges */}
                    <div className="flex items-center justify-between gap-2 flex-wrap">
                      <span
                        className={`inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold border ${
                          isJunior
                            ? 'bg-purple-50 text-purple-700 border-purple-200/80'
                            : 'bg-emerald-50 text-[#187A63] border-emerald-200/80'
                        }`}
                      >
                        {isJunior ? (
                          <GraduationCap className="w-3.5 h-3.5" />
                        ) : (
                          <Briefcase className="w-3.5 h-3.5" />
                        )}
                        <span>{program.academicTierLabel || (isJunior ? 'Junior Track (+2)' : 'Bachelor Track')}</span>
                      </span>

                      <span className="text-xs text-slate-500 font-medium bg-slate-100 px-2.5 py-0.5 rounded-md">
                        {program.discipline}
                      </span>
                    </div>

                    {/* Program Title */}
                    <div>
                      <h3 className="text-xl sm:text-2xl font-bold text-[#142B4A] group-hover:text-[#187A63] transition-colors leading-snug">
                        <Link href={`/internships/${program.slug}`}>
                          {program.title}
                        </Link>
                      </h3>
                      <p className="mt-2 text-sm text-slate-600 leading-relaxed line-clamp-2">
                        {program.tagline || program.overview}
                      </p>
                    </div>

                    {/* Quick Specs: Duration, Tasks, Effort */}
                    <div className="grid grid-cols-3 gap-2 py-3 px-4 bg-slate-50 rounded-2xl text-xs text-slate-600 border border-slate-100">
                      <div>
                        <div className="text-slate-400 font-medium">Duration</div>
                        <div className="font-semibold text-slate-800 mt-0.5 flex items-center gap-1">
                          <Clock className="w-3.5 h-3.5 text-slate-400" />
                          <span>{program.duration}</span>
                        </div>
                      </div>
                      <div>
                        <div className="text-slate-400 font-medium">Assignments</div>
                        <div className="font-semibold text-slate-800 mt-0.5 flex items-center gap-1">
                          <Layers className="w-3.5 h-3.5 text-slate-400" />
                          <span>{program.tasksCount} Tasks</span>
                        </div>
                      </div>
                      <div>
                        <div className="text-slate-400 font-medium">Effort</div>
                        <div className="font-semibold text-slate-800 mt-0.5 truncate">
                          {program.weeklyEffort}
                        </div>
                      </div>
                    </div>

                    {/* Simulated Scenario & Capstone */}
                    <div className="space-y-1.5 text-xs">
                      <div className="text-slate-500 font-medium">Capstone Project:</div>
                      <div className="text-slate-800 font-semibold bg-slate-100/70 p-2.5 rounded-xl border border-slate-200/50 line-clamp-1">
                        {program.finalProjectTitle}
                      </div>
                    </div>

                    {/* Practical Skills */}
                    {program.practicalSkills && program.practicalSkills.length > 0 && (
                      <div className="space-y-2">
                        <div className="text-xs font-semibold text-slate-500 uppercase tracking-wider">
                          Key Competencies Developed
                        </div>
                        <div className="flex flex-wrap gap-1.5">
                          {program.practicalSkills.slice(0, 4).map((skill, idx) => (
                            <span
                              key={idx}
                              className="text-xs bg-slate-50 text-slate-700 px-2.5 py-1 rounded-lg border border-slate-200/70"
                            >
                              {skill}
                            </span>
                          ))}
                          {program.practicalSkills.length > 4 && (
                            <span className="text-xs text-slate-400 px-1 py-1 font-medium">
                              +{program.practicalSkills.length - 4} more
                            </span>
                          )}
                        </div>
                      </div>
                    )}
                  </div>

                  {/* Card Action Footer */}
                  <div className="p-6 bg-slate-50/80 border-t border-slate-100 flex items-center justify-between gap-4">
                    <div className="text-xs text-slate-500">
                      <span className="font-medium text-slate-700">100-pt rubric</span> • 60 to pass
                    </div>
                    <Link
                      href={`/internships/${program.slug}`}
                      className="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#142B4A] hover:bg-[#187A63] text-white text-xs font-semibold transition-colors shadow-xs"
                    >
                      <span>Explore Syllabus</span>
                      <ArrowRight className="w-3.5 h-3.5" />
                    </Link>
                  </div>
                </div>
              );
            })}
          </div>
        ) : (
          <div className="bg-white rounded-3xl p-12 text-center border border-slate-200/80 space-y-4">
            <SlidersHorizontal className="w-10 h-10 text-slate-300 mx-auto" />
            <h3 className="text-lg font-bold text-slate-800">No programs match your search</h3>
            <p className="text-sm text-slate-500 max-w-md mx-auto">
              Try adjusting your search query, switching academic tiers, or resetting your filter criteria.
            </p>
            <button
              onClick={() => {
                setSearchQuery('');
                setSelectedTier('all');
                setSelectedDiscipline('all');
              }}
              className="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition-colors"
            >
              Reset all filters
            </button>
          </div>
        )}
      </div>
    </PublicContentLayout>
  );
};

export default Programs;
