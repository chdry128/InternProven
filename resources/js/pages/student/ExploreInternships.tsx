import React, { useState, useMemo } from 'react';
import { mockInternships } from '../../data/mock-internships';
import { InternshipCard } from '../../components/internships/internship-card';
import { ExploreFilters } from '../../components/internships/explore-filters';
import { navigateTo } from '../../lib/navigation';

export interface ExploreInternshipsPageProps {
  onNavigate?: (path: string, slug?: string) => void;
}

export const ExploreInternshipsPage: React.FC<ExploreInternshipsPageProps> = ({ onNavigate }) => {
  const nav = onNavigate || navigateTo;

  const [searchQuery, setSearchQuery] = useState('');
  const [selectedDiscipline, setSelectedDiscipline] = useState('All disciplines');
  const [selectedLevel, setSelectedLevel] = useState('All levels');
  const [selectedSort, setSelectedSort] = useState('Popular');

  const filteredPrograms = useMemo(() => {
    return mockInternships.filter((program) => {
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

      return matchesSearch && matchesDiscipline && matchesLevel;
    });
  }, [searchQuery, selectedDiscipline, selectedLevel]);

  const handleClearFilters = () => {
    setSearchQuery('');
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
        selectedDiscipline={selectedDiscipline}
        selectedLevel={selectedLevel}
        selectedSort={selectedSort}
        totalFilteredCount={filteredPrograms.length}
        totalCount={mockInternships.length}
        onSearchChange={setSearchQuery}
        onDisciplineChange={setSelectedDiscipline}
        onLevelChange={setSelectedLevel}
        onSortChange={setSelectedSort}
        onClearFilters={handleClearFilters}
      />

      {/* Internship Cards Grid */}
      {filteredPrograms.length > 0 ? (
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-space-md items-stretch">
          {filteredPrograms.map((program) => (
            <InternshipCard
              key={program.id}
              program={program}
              onSelect={() => nav('internship_detail', program.slug)}
              onContinue={() => nav('task_workspace', program.slug)}
            />
          ))}
        </div>
      ) : (
        /* Empty State */
        <div className="flex flex-col items-center justify-center p-12 bg-surface-container-lowest rounded-xl border border-outline-variant/30 text-center my-4">
          <div className="w-14 h-14 rounded-full bg-surface-container-low flex items-center justify-center text-secondary mb-4">
            <span className="material-symbols-outlined text-[28px]">search_off</span>
          </div>
          <h3 className="font-headline-sm text-headline-sm text-on-surface font-semibold mb-1">
            No internships found
          </h3>
          <p className="font-body-md text-body-md text-secondary max-w-md mb-6">
            We couldn't find any programs matching your current filter criteria. Try adjusting your
            search keywords or clearing the filters.
          </p>
          <button
            type="button"
            onClick={handleClearFilters}
            className="px-5 py-2.5 rounded-lg bg-primary text-on-primary hover:bg-primary-container font-label-md text-label-md transition-colors shadow-sm cursor-pointer font-semibold"
          >
            Clear all filters
          </button>
        </div>
      )}
    </div>
  );
};

export default ExploreInternshipsPage;

