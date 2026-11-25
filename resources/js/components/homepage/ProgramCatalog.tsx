import React, { useState, useMemo, useEffect } from 'react';
import { Search, X, SlidersHorizontal, Info } from 'lucide-react';
import { InternshipCardPublic } from './internship-card-public';
import type { PublicInternship } from '../../types/internship';

interface ProgramCatalogProps {
  internships: PublicInternship[];
  categories: string[];
}

export const ProgramCatalog: React.FC<ProgramCatalogProps> = ({
  internships = [],
  categories = [],
}) => {
  const [selectedCategory, setSelectedCategory] = useState<string>('All');
  const [searchQuery, setSearchQuery] = useState<string>('');
  const [debouncedQuery, setDebouncedQuery] = useState<string>('');

  // Debounce search query by 300ms
  useEffect(() => {
    const handler = setTimeout(() => {
      setDebouncedQuery(searchQuery);
    }, 300);

    return () => {
      clearTimeout(handler);
    };
  }, [searchQuery]);

  // Compute available categories that actually have at least 1 internship
  const availableCategories = useMemo(() => {
    const counts = new Map<string, number>();
    internships.forEach((item) => {
      const cat = item.discipline || 'Technology & Development';
      counts.set(cat, (counts.get(cat) || 0) + 1);
    });

    const activeList = categories.filter((cat) => (counts.get(cat) || 0) > 0);
    return ['All', ...activeList];
  }, [internships, categories]);

  // Filter internships based on category & debounced search query
  const filteredInternships = useMemo(() => {
    return internships.filter((item) => {
      const matchesCategory =
        selectedCategory === 'All' || item.discipline === selectedCategory;

      const q = debouncedQuery.trim().toLowerCase();
      const matchesSearch =
        !q ||
        item.title.toLowerCase().includes(q) ||
        (item.description && item.description.toLowerCase().includes(q)) ||
        (item.short_description && item.short_description.toLowerCase().includes(q));

      return matchesCategory && matchesSearch;
    });
  }, [internships, selectedCategory, debouncedQuery]);

  const isFilterActive = selectedCategory !== 'All' || searchQuery.trim().length > 0;

  const handleClearFilters = () => {
    setSelectedCategory('All');
    setSearchQuery('');
    setDebouncedQuery('');
  };

  return (
    <section id="catalog" className="py-16 sm:py-24 bg-white border-b border-slate-200/80 scroll-mt-16">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {/* Section Heading */}
        <div className="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
          <div>
            <div className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-semibold mb-3">
              <SlidersHorizontal className="w-3.5 h-3.5 text-slate-500" />
              <span>Full Curriculum</span>
            </div>
            <h2 className="text-3xl sm:text-4xl font-extrabold text-[#142B4A] tracking-tight">
              Explore All Internships
            </h2>
            <p className="mt-2 text-base text-slate-600">
              Browse structured practical internships across engineering, security, finance, and strategy.
            </p>
          </div>

          {/* Sign up notice banner */}
          <div className="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200/80 text-xs font-medium text-slate-600">
            <Info className="w-4 h-4 text-[#187A63] shrink-0" />
            <span>Sign up to view complete task instructions and rubrics</span>
          </div>
        </div>

        {/* Filter Controls Bar */}
        <div className="space-y-4 mb-8">
          {/* Category Chips and Search Box */}
          <div className="flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-4">
            {/* Horizontal scrolling chips */}
            <div className="flex items-center gap-2 overflow-x-auto pb-2 sm:pb-0 scrollbar-none">
              {availableCategories.map((cat) => {
                const isSelected = selectedCategory === cat;
                return (
                  <button
                    key={cat}
                    type="button"
                    onClick={() => setSelectedCategory(cat)}
                    className={`px-3.5 py-2 rounded-xl text-xs sm:text-sm font-semibold transition-all whitespace-nowrap cursor-pointer select-none ${
                      isSelected
                        ? 'bg-[#187A63] text-white shadow-xs'
                        : 'bg-slate-100 text-slate-700 hover:bg-slate-200 hover:text-slate-900'
                    }`}
                  >
                    {cat}
                  </button>
                );
              })}
            </div>

            {/* Debounced Search Input */}
            <div className="relative w-full lg:w-72 shrink-0">
              <label htmlFor="homepage-program-search" className="sr-only">
                Search internship programs
              </label>
              <Search className="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" />
              <input
                id="homepage-program-search"
                type="text"
                value={searchQuery}
                onChange={(e) => setSearchQuery(e.target.value)}
                placeholder="Search by title or topic..."
                aria-label="Search internship programs by title or topic"
                className="w-full pl-9 pr-8 py-2 text-sm rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder:text-slate-400 focus:bg-white focus:border-[#187A63] focus:ring-1 focus:ring-[#187A63] focus:outline-none transition-all"
              />
              {searchQuery && (
                <button
                  type="button"
                  onClick={() => setSearchQuery('')}
                  className="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 p-0.5 cursor-pointer"
                  title="Clear search"
                >
                  <X className="w-4 h-4" />
                </button>
              )}
            </div>
          </div>

          {/* Results count & Clear filters indicator */}
          <div className="flex items-center justify-between text-xs text-slate-500 pt-1">
            <span>
              Showing <strong className="text-slate-800 font-semibold">{filteredInternships.length}</strong> of{' '}
              {internships.length} internships
            </span>

            {isFilterActive && (
              <button
                type="button"
                onClick={handleClearFilters}
                className="text-xs font-semibold text-[#187A63] hover:underline cursor-pointer flex items-center gap-1"
              >
                <span>Clear filters</span>
                <X className="w-3 h-3" />
              </button>
            )}
          </div>
        </div>

        {/* Catalog Grid */}
        {filteredInternships.length === 0 ? (
          <div className="text-center py-16 px-4 bg-slate-50 rounded-2xl border border-slate-200/80">
            <div className="w-12 h-12 rounded-2xl bg-slate-100 flex items-center justify-center mx-auto text-slate-400 mb-3">
              <Search className="w-6 h-6" />
            </div>
            <h3 className="text-base font-bold text-slate-800">
              No internships match your filter
            </h3>
            <p className="text-sm text-slate-500 mt-1 max-w-sm mx-auto">
              Try choosing a different category or clearing your search keywords.
            </p>
            <button
              type="button"
              onClick={handleClearFilters}
              className="mt-4 px-4 py-2 text-xs font-bold text-white bg-[#187A63] hover:bg-[#13614F] rounded-xl transition-all shadow-xs cursor-pointer"
            >
              Reset all filters
            </button>
          </div>
        ) : (
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8 items-stretch">
            {filteredInternships.map((internship) => (
              <InternshipCardPublic key={internship.id} internship={internship} />
            ))}
          </div>
        )}
      </div>
    </section>
  );
};

