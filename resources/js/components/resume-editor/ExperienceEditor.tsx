import React, { useState } from 'react';
import type { ExperienceEntry } from '../../types/resume';
import { generateEntryId } from '../../types/resume';
import { Plus, Trash2, ArrowUp, ArrowDown, Briefcase, Building, Calendar, FileText } from 'lucide-react';

interface ExperienceEditorProps {
  entries: ExperienceEntry[] | null;
  onChange: (updated: ExperienceEntry[]) => void;
}

export const ExperienceEditor: React.FC<ExperienceEditorProps> = ({ entries, onChange }) => {
  const currentEntries: ExperienceEntry[] = (entries || []).map((e, idx) => ({
    ...e,
    order: e.order !== undefined ? e.order : idx,
  }));

  const [entryToDelete, setEntryToDelete] = useState<string | null>(null);

  const handleAdd = () => {
    const newEntry: ExperienceEntry = {
      id: generateEntryId(),
      company: '',
      position: '',
      start_date: '',
      end_date: '',
      current: false,
      description: '',
      order: currentEntries.length,
    };
    onChange([...currentEntries, newEntry]);
  };

  const handleUpdate = (id: string, updates: Partial<ExperienceEntry>) => {
    const next = currentEntries.map((e) => (e.id === id ? { ...e, ...updates } : e));
    onChange(next);
  };

  const handleRemove = (id: string) => {
    const next = currentEntries
      .filter((e) => e.id !== id)
      .map((e, idx) => ({ ...e, order: idx }));
    onChange(next);
    setEntryToDelete(null);
  };

  const handleMove = (index: number, direction: 'up' | 'down') => {
    const targetIndex = direction === 'up' ? index - 1 : index + 1;
    if (targetIndex < 0 || targetIndex >= currentEntries.length) return;

    const list = [...currentEntries];
    const item = list[index];
    list[index] = list[targetIndex];
    list[targetIndex] = item;

    const reordered = list.map((e, idx) => ({ ...e, order: idx }));
    onChange(reordered);
  };

  return (
    <div className="space-y-4">
      {currentEntries.length === 0 ? (
        <div className="p-6 rounded-xl border border-dashed border-slate-300 text-center bg-slate-50/60">
          <Briefcase className="w-8 h-8 text-slate-400 mx-auto mb-2" />
          <p className="text-sm font-semibold text-slate-700">No work experience added yet.</p>
          <p className="text-xs text-slate-500 mt-0.5 mb-4">
            Add virtual internships, freelance contracts, or full-time experience.
          </p>
          <button
            type="button"
            onClick={handleAdd}
            className="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-white border border-slate-300 hover:border-slate-400 text-slate-800 text-xs font-bold shadow-2xs transition-all cursor-pointer"
          >
            <Plus className="w-4 h-4 text-[#187A63]" />
            <span>Add First Experience Entry</span>
          </button>
        </div>
      ) : (
        <div className="space-y-4">
          {currentEntries.map((entry, index) => (
            <div
              key={entry.id}
              className="p-4 sm:p-5 rounded-2xl border border-slate-200 bg-white shadow-xs space-y-4 relative group"
            >
              {/* Header with Title and Reorder/Delete */}
              <div className="flex items-center justify-between pb-3 border-b border-slate-100">
                <span className="text-xs font-extrabold uppercase tracking-wider text-[#142B4A] flex items-center gap-1.5">
                  <Briefcase className="w-4 h-4 text-[#187A63]" />
                  <span>Role #{index + 1}</span>
                </span>

                <div className="flex items-center gap-1">
                  {/* Move Up */}
                  <button
                    type="button"
                    disabled={index === 0}
                    onClick={() => handleMove(index, 'up')}
                    className="p-1.5 rounded-lg border border-slate-200 hover:bg-slate-50 text-slate-500 disabled:opacity-30 disabled:cursor-not-allowed transition-colors cursor-pointer"
                    aria-label="Move experience entry up"
                    title="Move up"
                  >
                    <ArrowUp className="w-3.5 h-3.5" />
                  </button>

                  {/* Move Down */}
                  <button
                    type="button"
                    disabled={index === currentEntries.length - 1}
                    onClick={() => handleMove(index, 'down')}
                    className="p-1.5 rounded-lg border border-slate-200 hover:bg-slate-50 text-slate-500 disabled:opacity-30 disabled:cursor-not-allowed transition-colors cursor-pointer"
                    aria-label="Move experience entry down"
                    title="Move down"
                  >
                    <ArrowDown className="w-3.5 h-3.5" />
                  </button>

                  {/* Delete */}
                  <button
                    type="button"
                    onClick={() => setEntryToDelete(entry.id)}
                    className="p-1.5 rounded-lg text-rose-500 hover:text-rose-700 hover:bg-rose-50 transition-colors ml-1 cursor-pointer"
                    aria-label="Delete experience entry"
                    title="Delete entry"
                  >
                    <Trash2 className="w-4 h-4" />
                  </button>
                </div>
              </div>

              {/* Form Inputs */}
              <div className="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
                {/* Position */}
                <div>
                  <label className="block font-bold uppercase tracking-wider text-slate-700 mb-1">
                    Position / Job Title <span className="text-rose-500">*</span>
                  </label>
                  <input
                    type="text"
                    value={entry.position}
                    maxLength={200}
                    onChange={(e) => handleUpdate(entry.id, { position: e.target.value })}
                    placeholder="e.g. Web Development Intern"
                    className="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-hidden focus:ring-2 focus:ring-[#187A63] focus:border-[#187A63]"
                  />
                </div>

                {/* Company */}
                <div>
                  <label className="block font-bold uppercase tracking-wider text-slate-700 mb-1 flex items-center gap-1">
                    <Building className="w-3 h-3 text-slate-400" />
                    <span>Company / Organization <span className="text-rose-500">*</span></span>
                  </label>
                  <input
                    type="text"
                    value={entry.company}
                    maxLength={200}
                    onChange={(e) => handleUpdate(entry.id, { company: e.target.value })}
                    placeholder="e.g. InternProven / TechCorp"
                    className="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-hidden focus:ring-2 focus:ring-[#187A63] focus:border-[#187A63]"
                  />
                </div>

                {/* Start Date */}
                <div>
                  <label className="block font-bold uppercase tracking-wider text-slate-700 mb-1 flex items-center gap-1">
                    <Calendar className="w-3 h-3 text-slate-400" />
                    <span>Start Date</span>
                  </label>
                  <input
                    type="text"
                    value={entry.start_date || ''}
                    maxLength={20}
                    onChange={(e) => handleUpdate(entry.id, { start_date: e.target.value })}
                    placeholder="e.g. Jan 2024"
                    className="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-hidden focus:ring-2 focus:ring-[#187A63] focus:border-[#187A63]"
                  />
                </div>

                {/* End Date & Current Checkbox */}
                <div>
                  <div className="flex items-center justify-between mb-1">
                    <label className="block font-bold uppercase tracking-wider text-slate-700 flex items-center gap-1">
                      <Calendar className="w-3 h-3 text-slate-400" />
                      <span>End Date</span>
                    </label>
                    <label className="flex items-center gap-1.5 cursor-pointer text-slate-600 font-semibold select-none">
                      <input
                        type="checkbox"
                        checked={entry.current}
                        onChange={(e) => handleUpdate(entry.id, { current: e.target.checked })}
                        className="w-3.5 h-3.5 text-[#187A63] rounded border-slate-300 focus:ring-[#187A63]"
                      />
                      <span>Present</span>
                    </label>
                  </div>
                  <input
                    type="text"
                    disabled={entry.current}
                    value={entry.current ? 'Present' : (entry.end_date || '')}
                    maxLength={20}
                    onChange={(e) => handleUpdate(entry.id, { end_date: e.target.value })}
                    placeholder="e.g. May 2024"
                    className="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-hidden focus:ring-2 focus:ring-[#187A63] focus:border-[#187A63] disabled:bg-slate-100 disabled:text-slate-500"
                  />
                </div>

                {/* Description */}
                <div className="sm:col-span-2">
                  <div className="flex items-center justify-between mb-1">
                    <label className="block font-bold uppercase tracking-wider text-slate-700 flex items-center gap-1">
                      <FileText className="w-3 h-3 text-slate-400" />
                      <span>Key Responsibilities &amp; Achievements</span>
                    </label>
                    <span className="text-[11px] font-mono text-slate-400">
                      {(entry.description || '').length}/1000
                    </span>
                  </div>
                  <textarea
                    rows={3}
                    maxLength={1000}
                    value={entry.description || ''}
                    onChange={(e) => handleUpdate(entry.id, { description: e.target.value })}
                    placeholder="• Built responsive frontend interfaces using React and Tailwind CSS&#10;• Collaborated with team on REST API integration&#10;• Optimized page load performance by 25%"
                    className="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-hidden focus:ring-2 focus:ring-[#187A63] focus:border-[#187A63]"
                  />
                  {(entry.description || '').length > 500 && (
                    <p className="text-amber-600 text-xs mt-1">
                      Consider shortening this description. Very long entries may affect PDF layout.
                    </p>
                  )}
                </div>
              </div>
            </div>
          ))}

          {/* Add Experience Button */}
          <button
            type="button"
            onClick={handleAdd}
            className="w-full py-3 rounded-xl border-2 border-dashed border-slate-200 hover:border-[#187A63] hover:bg-[#187A63]/5 text-[#187A63] text-xs font-bold flex items-center justify-center gap-2 transition-all cursor-pointer min-h-[44px]"
          >
            <Plus className="w-4 h-4" />
            <span>Add Another Experience Entry</span>
          </button>
        </div>
      )}

      {/* Delete Confirmation Dialog */}
      {entryToDelete && (
        <div
          className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-xs"
          role="dialog"
          aria-modal="true"
        >
          <div className="bg-white rounded-2xl border border-slate-200 p-5 max-w-sm w-full shadow-xl">
            <h4 className="text-base font-bold text-[#142B4A] mb-1.5">
              Remove this experience entry?
            </h4>
            <p className="text-xs text-slate-500 mb-5">
              This will remove the job title and company from this resume.
            </p>
            <div className="flex items-center justify-end gap-2">
              <button
                type="button"
                onClick={() => setEntryToDelete(null)}
                className="px-3.5 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50 cursor-pointer"
              >
                Cancel
              </button>
              <button
                type="button"
                onClick={() => handleRemove(entryToDelete)}
                className="px-3.5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold cursor-pointer"
              >
                Remove
              </button>
            </div>
          </div>
        </div>
      )}
    </div>
  );
};

