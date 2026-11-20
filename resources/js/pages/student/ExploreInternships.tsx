import React, { useState, useMemo } from 'react';
import { mockInternships } from '../../data/mock-internships';
import { InternshipProgram } from '../../types/internship';
import { InternshipCard } from '../../components/internships/internship-card';
import { ExploreFilters } from '../../components/internships/explore-filters';
import { navigateTo } from '../../lib/navigation';

export interface ExploreInternshipsPageProps {
  programs?: InternshipProgram[];
  onNavigate?: (path: string, slug?: string) => void;
}

export const ExploreInternshipsPage: React.FC<ExploreInternshipsPageProps> = ({
  programs: propPrograms,
  onNavigate,
}) => {
  const nav = onNavigate || navigateTo;
  const isInertia = typeof document !== 'undefined' && !!document.getElementById('app')?.hasAttribute('data-page');
  const allPrograms = propPrograms !== undefined ? propPrograms : (isInertia ? [] : mockInternships);

  const [searchQuery, setSearchQuery] = useState('');
  const [selectedTier, setSelectedTier] = useState('all');
  const [selectedDiscipline, setSelectedDiscipline] = useState('All disciplines');
  const [selectedLevel, setSelectedLevel] = useState('All levels');
  const [selectedSort, setSelectedSort] = useState('Popular');

  const filteredPrograms = useMemo(() => {
    return allPrograms.filter((program) => {
      // Academic tier filter
      const programTier = (program.academicTier || program.academic_tier || 'bachelor').toLowerCase();
      const matchesTier =
        selectedTier === 'all' ||
        (selectedTier === 'junior' && programTier === 'junior') ||
        (selectedTier === 'bachelor' && (programTier === 'bachelor' || !program.academicTier));

      // Search filter
      const matchesSearch =
        searchQuery.trim() === '' ||
        program.title.toLowerCase().includes(searchQuery.toLowerCase()) ||
        program.description.toLowerCase().includes(searchQuery.toLowerCase()) ||
        program.discipline.toLowerCase().includes(searchQuery.toLowerCase());

      // Discipline filter
      const matchesDiscipline =
        selectedDiscipline === 'All disciplines' || program.discipline === selectedDiscipline;

      // Level filter
      const matchesLevel =
        selectedLevel === 'All levels' || program.level === selectedLevel;

      return matchesTier && matchesSearch && matchesDiscipline && matchesLevel;
    });
  }, [allPrograms, searchQuery, selectedTier, selectedDiscipline, selectedLevel]);

  const handleClearFilters = () => {
    setSearchQuery('');
    setSelectedTier('all');
    setSelectedDiscipline('All disciplines');
    setSelectedLevel('All levels');
    setSelectedSort('Popular');
  };

  return (
    <div className="flex flex-col w-full pb-10">
      {/* Page Header */}
      <div className="mb-space-lg">
        <h1 className="font-headline-lg text-headline-lg text-on-surface tracking-tight">
          Explore internships
        </h1>
        <p className="font-body-md text-body-md text-on-surface-variant mt-1">
          Structured virtual internships designed for Nepali students across Technology, Business,
          Finance, and Cybersecurity.
        </p>
      </div>

      {/* Filter and Search Bar Section */}
      <ExploreFilters
        searchQuery={searchQuery}
        selectedTier={selectedTier}
        selectedDiscipline={selectedDiscipline}
        selectedLevel={selectedLevel}
        selectedSort={selectedSort}
        totalFilteredCount={filteredPrograms.length}
        totalCount={allPrograms.length}
        onSearchChange={setSearchQuery}
        onTierChange={setSelectedTier}
        onDisciplineChange={setSelectedDiscipline}
        onLevelChange={setSelectedLevel}
        onSortChange={setSelectedSort}
        onClearFilters={handleClearFilters}
      />

      {/* Internship Cards Grid */}
      {filteredPrograms.length > 0 ? (
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-space-lg mt-space-lg">
          {filteredPrograms.map((program) => (
            <InternshipCard
              key={program.id}
              program={program}
              onSelect={() => nav('internship_detail', program.slug)}
            />
          ))}
        </div>
      ) : (
        /* Empty State */
        <div className="flex flex-col items-center justify-center p-space-2xl bg-surface-container-lowest rounded-xl border border-outline-variant/30 text-center mt-space-lg">
          <div className="w-12 h-12 rounded-full bg-surface-container flex items-center justify-center text-on-surface-variant mb-space-sm">
            <span className="material-symbols-outlined text-[24px]">search_off</span>
          </div>
          <h3 className="font-title-md text-title-md text-on-surface mb-1">
            No internships found
          </h3>
          <p className="font-body-sm text-body-sm text-on-surface-variant max-w-sm mb-space-md">
            We couldn't find any programs matching your current filters. Try adjusting your search term
            or discipline.
          </p>
          <button
            type="button"
            onClick={handleClearFilters}
            className="px-space-md py-2 text-primary font-label-md text-label-md hover:underline cursor-pointer"
          >
            Reset all filters
          </button>
        </div>
      )}
    </div>
  );
};

export default ExploreInternshipsPage;
