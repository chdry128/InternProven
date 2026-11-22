import React from 'react';

export interface ExploreFiltersProps {
  searchQuery: string;
  onSearchChange: (query: string) => void;
  selectedTier?: string;
  onTierChange?: (tier: string) => void;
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
  selectedTier = 'all',
  onTierChange,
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
    selectedTier !== 'all' ||
    selectedDiscipline !== 'All disciplines' ||
    selectedLevel !== 'All levels';

  return (
    <div className="flex flex-col gap-space-md mb-space-lg">
      {/* Academic Tier Filter Pills (+2 / Junior vs. Bachelor) */}
      <div className="flex items-center gap-2 flex-wrap">
        <span className="text-xs font-bold text-slate-500 uppercase tracking-wider mr-1">
          Educational Tier:
        </span>
        <button
          type="button"
          onClick={() => onTierChange && onTierChange('all')}
          className={`px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition-all cursor-pointer ${
            selectedTier === 'all'
              ? 'bg-[#142B4A] text-white shadow-xs'
              : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200'
          }`}
        >
          All Programs
        </button>
        <button
          type="button"
          onClick={() => onTierChange && onTierChange('junior')}
          className={`px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition-all cursor-pointer flex items-center gap-1.5 ${
            selectedTier === 'junior'
              ? 'bg-[#187A63] text-white shadow-xs'
              : 'bg-emerald-50 text-emerald-800 hover:bg-emerald-100 border border-emerald-200'
          }`}
        >
          <span className="material-symbols-outlined text-[16px]">school</span>
          <span>+2 / InternProven Junior</span>
        </button>
        <button
          type="button"
          onClick={() => onTierChange && onTierChange('bachelor')}
          className={`px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition-all cursor-pointer ${
            selectedTier === 'bachelor'
              ? 'bg-[#142B4A] text-white shadow-xs'
              : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200'
          }`}
        >
          Bachelor &amp; Professional
        </button>
      </div>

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
          <div className="flex flex-col sm:flex-row items-stretch sm:items-center gap-space-sm w-full lg:w-auto">
            {/* Discipline Select */}
            <div className="relative w-full sm:w-auto sm:min-w-[180px]">
              <select
                value={selectedDiscipline}
                onChange={(e) => onDisciplineChange(e.target.value)}
                className="w-full h-11 appearance-none bg-surface-container-low px-4 pr-10 rounded-lg text-on-surface font-label-md text-label-md cursor-pointer hover:bg-surface-container transition-colors focus:outline-none font-medium"
              >
                <option value="All disciplines">All disciplines</option>
                <option value="Science">Science (+2 &amp; Research)</option>
                <option value="Technology & Development">Technology &amp; Development</option>
                <option value="AI & Data Science">AI &amp; Data Science</option>
                <option value="Cybersecurity">Cybersecurity</option>
                <option value="Business & Strategy">Business &amp; Strategy</option>
                <option value="Commerce & Finance">Commerce &amp; Finance</option>
                <option value="Marketing & Content">Marketing &amp; Content</option>
              </select>
              <span className="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none text-secondary text-[20px]">
                expand_more
              </span>
            </div>

            {/* Level Select */}
            <div className="relative w-full sm:w-auto sm:min-w-[130px]">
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
            <div className="relative w-full sm:w-auto sm:min-w-[150px]">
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
          {selectedTier !== 'all' && (
            <div className="inline-flex items-center gap-1.5 px-3 py-1 bg-[#187A63] text-white rounded-full text-label-sm font-label-sm transition-all">
              <span>{selectedTier === 'junior' ? '+2 / Junior' : 'Bachelor'}</span>
              <button
                type="button"
                onClick={() => onTierChange && onTierChange('all')}
                aria-label="Remove tier filter"
                className="flex items-center justify-center hover:opacity-75 focus:outline-none cursor-pointer"
              >
                <span className="material-symbols-outlined text-[14px]">close</span>
              </button>
            </div>
          )}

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
