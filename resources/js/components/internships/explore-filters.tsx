import React from 'react';

export interface ExploreFiltersProps {
  searchQuery: string;
  onSearchChange: (query: string) => void;
  selectedDiscipline: string;
  onDisciplineChange: (discipline: string) => void;
  selectedLevel: string;
  onLevelChange: (level: string) => void;
  selectedSort: string;
  onSortChange: (sort: string) => void;
  onClearFilters: () => void;
  totalFilteredCount: number;
  totalCount: number;
}

export const ExploreFilters: React.FC<ExploreFiltersProps> = ({
  searchQuery,
  onSearchChange,
  selectedDiscipline,
  onDisciplineChange,
  selectedLevel,
  onLevelChange,
  selectedSort,
  onSortChange,
  onClearFilters,
  totalFilteredCount,
  totalCount,
}) => {
  const hasActiveFilters =
    searchQuery.trim() !== '' ||
    selectedDiscipline !== 'All disciplines' ||
    selectedLevel !== 'All levels';

  return (
    <div className="flex flex-col gap-space-md mb-space-lg">
      {/* Search & Select Menus Container */}
      <div className="bg-surface-container-lowest rounded-xl p-space-sm shadow-sm border border-outline-variant/30">
        <div className="flex flex-col lg:flex-row items-stretch lg:items-center gap-space-sm">
          {/* Search Input */}
          <div className="relative flex-1">
            <span className="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-[20px] text-secondary">
              search
            </span>
            <input
              type="text"
              id="search-input"
              value={searchQuery}
              onChange={(e) => onSearchChange(e.target.value)}
              placeholder="Search by title, skill, or keyword..."
              className="w-full h-11 pl-10 pr-4 bg-surface-container-low rounded-lg text-on-surface font-body-md text-body-md placeholder:text-secondary focus:outline-none focus:bg-surface-container transition-colors"
            />
          </div>

          {/* Select Menus */}
          <div className="flex items-center gap-space-sm flex-wrap sm:flex-nowrap">
            {/* Discipline Select */}
            <div className="relative min-w-[180px] w-full sm:w-auto">
              <select
                value={selectedDiscipline}
                onChange={(e) => onDisciplineChange(e.target.value)}
                className="w-full h-11 appearance-none bg-surface-container-low px-4 pr-10 rounded-lg text-on-surface font-label-md text-label-md cursor-pointer hover:bg-surface-container transition-colors focus:outline-none font-medium"
              >
                <option value="All disciplines">All disciplines</option>
                <option value="Technology & Development">Technology & Development</option>
                <option value="Cybersecurity">Cybersecurity</option>
                <option value="Business & Strategy">Business & Strategy</option>
                <option value="Commerce & Finance">Commerce & Finance</option>
                <option value="Marketing & Content">Marketing & Content</option>
                <option value="AI & Data Science">AI & Data Science</option>
              </select>
              <span className="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none text-secondary text-[20px]">
                expand_more
              </span>
            </div>

            {/* Level Select */}
            <div className="relative min-w-[140px] w-full sm:w-auto">
              <select
                value={selectedLevel}
                onChange={(e) => onLevelChange(e.target.value)}
                className="w-full h-11 appearance-none bg-surface-container-low px-4 pr-10 rounded-lg text-on-surface font-label-md text-label-md cursor-pointer hover:bg-surface-container transition-colors focus:outline-none font-medium"
              >
                <option value="All levels">All levels</option>
                <option value="Beginner">Beginner</option>
                <option value="Intermediate">Intermediate</option>
                <option value="Advanced">Advanced</option>
              </select>
              <span className="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none text-secondary text-[20px]">
                expand_more
              </span>
            </div>

            {/* Sort Select */}
            <div className="relative min-w-[160px] w-full sm:w-auto">
              <select
                value={selectedSort}
                onChange={(e) => onSortChange(e.target.value)}
                className="w-full h-11 appearance-none bg-surface-container-low px-4 pr-10 rounded-lg text-on-surface font-label-md text-label-md cursor-pointer hover:bg-surface-container transition-colors focus:outline-none font-medium"
              >
                <option value="Popular">Sort: Popular</option>
                <option value="Newest">Sort: Newest</option>
                <option value="Duration">Sort: Duration (Shortest)</option>
              </select>
              <span className="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none text-secondary text-[20px]">
                expand_more
              </span>
            </div>
          </div>
        </div>
      </div>

      {/* Active Filters & Result Counter Bar */}
      <div className="flex items-center justify-between flex-wrap gap-space-sm px-0.5">
        <div className="flex items-center gap-2 flex-wrap">
          {selectedLevel !== 'All levels' && (
            <div className="inline-flex items-center gap-1.5 px-3 py-1 bg-inverse-surface text-inverse-on-surface rounded-full text-label-sm font-label-sm transition-all">
              <span>{selectedLevel}</span>
              <button
                type="button"
                onClick={() => onLevelChange('All levels')}
                aria-label={`Remove ${selectedLevel} filter`}
                className="flex items-center justify-center hover:opacity-75 focus:outline-none cursor-pointer"
              >
                <span className="material-symbols-outlined text-[14px]">close</span>
              </button>
            </div>
          )}

          {selectedDiscipline !== 'All disciplines' && (
            <div className="inline-flex items-center gap-1.5 px-3 py-1 bg-surface-container-highest text-on-surface rounded-full text-label-sm font-label-sm transition-all">
              <span>{selectedDiscipline}</span>
              <button
                type="button"
                onClick={() => onDisciplineChange('All disciplines')}
                aria-label={`Remove ${selectedDiscipline} filter`}
                className="flex items-center justify-center hover:opacity-75 focus:outline-none cursor-pointer"
              >
                <span className="material-symbols-outlined text-[14px]">close</span>
              </button>
            </div>
          )}

          {searchQuery.trim() !== '' && (
            <div className="inline-flex items-center gap-1.5 px-3 py-1 bg-surface-container text-on-surface rounded-full text-label-sm font-label-sm transition-all">
              <span>"{searchQuery}"</span>
              <button
                type="button"
                onClick={() => onSearchChange('')}
                aria-label="Remove Search filter"
                className="flex items-center justify-center hover:opacity-75 focus:outline-none cursor-pointer"
              >
                <span className="material-symbols-outlined text-[14px]">close</span>
              </button>
            </div>
          )}

          {hasActiveFilters && (
            <button
              type="button"
              onClick={onClearFilters}
              className="text-primary hover:text-primary-container text-label-md font-label-md underline underline-offset-2 ml-1 transition-colors cursor-pointer font-semibold"
            >
              Clear all filters
            </button>
          )}
        </div>

        <div className="text-on-surface-variant font-label-md text-label-md">
          <span className="font-label-lg text-on-surface font-semibold">{totalFilteredCount}</span> of{' '}
          <span className="font-label-lg text-on-surface font-semibold">{totalCount}</span> programs
          found
        </div>
      </div>
    </div>
  );
};
