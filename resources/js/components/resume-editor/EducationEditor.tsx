import React, { useState } from 'react';
import type { EducationEntry } from '../../types/resume';
import { generateEntryId } from '../../types/resume';
import { Plus, Trash2, ArrowUp, ArrowDown, GraduationCap, Building2, Calendar, FileText } from 'lucide-react';

interface EducationEditorProps {
  entries: EducationEntry[] | null;
  onChange: (updated: EducationEntry[]) => void;
}

export const EducationEditor: React.FC<EducationEditorProps> = ({ entries, onChange }) => {
  const currentEntries: EducationEntry[] = (entries || []).map((e, idx) => ({
    ...e,
    order: e.order !== undefined ? e.order : idx,
  }));

  const [entryToDelete, setEntryToDelete] = useState<string | null>(null);

  const handleAdd = () => {
    const newEntry: EducationEntry = {
      id: generateEntryId(),
      institution: '',
      degree: '',
      field: '',
      start_date: '',
      end_date: '',
      description: '',
      order: currentEntries.length,
    };
    onChange([...currentEntries, newEntry]);
  };

  const handleUpdate = (id: string, updates: Partial<EducationEntry>) => {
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
          <GraduationCap className="w-8 h-8 text-slate-400 mx-auto mb-2" />
          <p className="text-sm font-semibold text-slate-700">No education entries added yet.</p>
          <p className="text-xs text-slate-500 mt-0.5 mb-4">
            Add your degrees, diplomas, or relevant secondary education.
          </p>
          <button
            type="button"
            onClick={handleAdd}
            className="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-white border border-slate-300 hover:border-slate-400 text-slate-800 text-xs font-bold shadow-2xs transition-all cursor-pointer"
          >
            <Plus className="w-4 h-4 text-[#187A63]" />
            <span>Add First Education Entry</span>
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
                  <GraduationCap className="w-4 h-4 text-[#187A63]" />
                  <span>Entry #{index + 1}</span>
                </span>

                <div className="flex items-center gap-1">
                  {/* Move Up */}
                  <button
                    type="button"
                    disabled={index === 0}
                    onClick={() => handleMove(index, 'up')}
                    className="p-1.5 rounded-lg border border-slate-200 hover:bg-slate-50 text-slate-500 disabled:opacity-30 disabled:cursor-not-allowed transition-colors cursor-pointer"
                    aria-label="Move education entry up"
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
                    aria-label="Move education entry down"
                    title="Move down"
                  >
                    <ArrowDown className="w-3.5 h-3.5" />
                  </button>

                  {/* Delete */}
                  <button
                    type="button"
                    onClick={() => setEntryToDelete(entry.id)}
                    className="p-1.5 rounded-lg text-rose-500 hover:text-rose-700 hover:bg-rose-50 transition-colors ml-1 cursor-pointer"
                    aria-label="Delete education entry"
                    title="Delete entry"
                  >
                    <Trash2 className="w-4 h-4" />
                  </button>
                </div>
              </div>

              {/* Form Inputs */}
              <div className="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
                {/* Degree */}
                <div>
                  <label className="block font-bold uppercase tracking-wider text-slate-700 mb-1">
                    Degree / Qualification <span className="text-rose-500">*</span>
                  </label>
                  <input
                    type="text"
                    value={entry.degree}
                    maxLength={200}
                    onChange={(e) => handleUpdate(entry.id, { degree: e.target.value })}
                    placeholder="e.g. Bachelor of Computer Science"
                    className="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-hidden focus:ring-2 focus:ring-[#187A63] focus:border-[#187A63]"
                  />
                </div>

                {/* Institution */}
                <div>
                  <label className="block font-bold uppercase tracking-wider text-slate-700 mb-1 flex items-center gap-1">
                    <Building2 className="w-3 h-3 text-slate-400" />
                    <span>School / University <span className="text-rose-500">*</span></span>
                  </label>
                  <input
                    type="text"
                    value={entry.institution}
                    maxLength={200}
                    onChange={(e) => handleUpdate(entry.id, { institution: e.target.value })}
                    placeholder="e.g. Tribhuvan University"
                    className="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-hidden focus:ring-2 focus:ring-[#187A63] focus:border-[#187A63]"
                  />
                </div>

                {/* Field of Study */}
                <div>
                  <label className="block font-bold uppercase tracking-wider text-slate-700 mb-1">
                    Field of Study / Major
                  </label>
                  <input
                    type="text"
                    value={entry.field || ''}
                    maxLength={100}
                    onChange={(e) => handleUpdate(entry.id, { field: e.target.value })}
                    placeholder="e.g. Information Technology"
                    className="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-hidden focus:ring-2 focus:ring-[#187A63] focus:border-[#187A63]"
                  />
                </div>

                {/* Dates */}
                <div className="grid grid-cols-2 gap-2">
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
                      placeholder="e.g. 2022"
                      className="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-hidden focus:ring-2 focus:ring-[#187A63] focus:border-[#187A63]"
                    />
                  </div>
                  <div>
                    <label className="block font-bold uppercase tracking-wider text-slate-700 mb-1 flex items-center gap-1">
                      <Calendar className="w-3 h-3 text-slate-400" />
                      <span>End Date</span>
                    </label>
                    <input
                      type="text"
                      value={entry.end_date || ''}
                      maxLength={20}
                      onChange={(e) => handleUpdate(entry.id, { end_date: e.target.value })}
                      placeholder="e.g. 2026 or Present"
                      className="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-hidden focus:ring-2 focus:ring-[#187A63] focus:border-[#187A63]"
                    />
                  </div>
                </div>

                {/* Description */}
                <div className="sm:col-span-2">
                  <div className="flex items-center justify-between mb-1">
                    <label className="block font-bold uppercase tracking-wider text-slate-700 flex items-center gap-1">
                      <FileText className="w-3 h-3 text-slate-400" />
                      <span>Honors / Activities / Notes</span>
                    </label>
                    <span className="text-[11px] font-mono text-slate-400">
                      {(entry.description || '').length}/500
                    </span>
                  </div>
                  <textarea
                    rows={2}
                    maxLength={500}
                    value={entry.description || ''}
                    onChange={(e) => handleUpdate(entry.id, { description: e.target.value })}
                    placeholder="e.g. Dean's List, GPA 3.8/4.0, Lead of University Programming Club..."
                    className="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-hidden focus:ring-2 focus:ring-[#187A63] focus:border-[#187A63]"
                  />
                </div>
              </div>
            </div>
          ))}

          {/* Add Education Button */}
          <button
            type="button"
            onClick={handleAdd}
            className="w-full py-3 rounded-xl border-2 border-dashed border-slate-200 hover:border-[#187A63] hover:bg-[#187A63]/5 text-[#187A63] text-xs font-bold flex items-center justify-center gap-2 transition-all cursor-pointer min-h-[44px]"
          >
            <Plus className="w-4 h-4" />
            <span>Add Another Education Entry</span>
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
              Remove this education entry?
            </h4>
            <p className="text-xs text-slate-500 mb-5">
              This will remove the degree and institution from this resume.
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

