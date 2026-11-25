import React, { useState } from 'react';
import type { CertificationEntry } from '../../types/resume';
import { generateEntryId, normalizeOptionalUrl } from '../../types/resume';
import { Plus, Trash2, ArrowUp, ArrowDown, Award, ShieldCheck, Link2, Calendar } from 'lucide-react';

interface CertificationsEditorProps {
  entries: CertificationEntry[] | null;
  onChange: (updated: CertificationEntry[]) => void;
}

export const CertificationsEditor: React.FC<CertificationsEditorProps> = ({
  entries,
  onChange,
}) => {
  const currentEntries: CertificationEntry[] = (entries || []).map((c, idx) => ({
    ...c,
    order: c.order !== undefined ? c.order : idx,
  }));

  const [entryToDelete, setEntryToDelete] = useState<string | null>(null);

  const handleAdd = () => {
    const newEntry: CertificationEntry = {
      id: generateEntryId(),
      name: '',
      issuer: 'InternProven',
      date: '',
      credential_id: '',
      url: '',
      order: currentEntries.length,
    };
    onChange([...currentEntries, newEntry]);
  };

  const handleUpdate = (id: string, updates: Partial<CertificationEntry>) => {
    const next = currentEntries.map((c) => (c.id === id ? { ...c, ...updates } : c));
    onChange(next);
  };

  const handleRemove = (id: string) => {
    const next = currentEntries
      .filter((c) => c.id !== id)
      .map((c, idx) => ({ ...c, order: idx }));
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

    const reordered = list.map((c, idx) => ({ ...c, order: idx }));
    onChange(reordered);
  };

  return (
    <div className="space-y-4">
      {currentEntries.length === 0 ? (
        <div className="p-6 rounded-xl border border-dashed border-slate-300 text-center bg-slate-50/60">
          <Award className="w-8 h-8 text-slate-400 mx-auto mb-2" />
          <p className="text-sm font-semibold text-slate-700">No certificates added yet.</p>
          <p className="text-xs text-slate-500 mt-0.5 mb-4">
            Earn InternProven certificates or add external industry credentials.
          </p>
          <button
            type="button"
            onClick={handleAdd}
            className="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-white border border-slate-300 hover:border-slate-400 text-slate-800 text-xs font-bold shadow-2xs transition-all cursor-pointer"
          >
            <Plus className="w-4 h-4 text-[#187A63]" />
            <span>Add First Certificate</span>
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
                  <Award className="w-4 h-4 text-[#187A63]" />
                  <span>Certificate #{index + 1}</span>
                  {entry.credential_id && (
                    <span className="ml-2 inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-800 text-[10px] font-bold border border-emerald-200">
                      <ShieldCheck className="w-3 h-3 text-[#187A63]" />
                      Verified
                    </span>
                  )}
                </span>

                <div className="flex items-center gap-1">
                  {/* Move Up */}
                  <button
                    type="button"
                    disabled={index === 0}
                    onClick={() => handleMove(index, 'up')}
                    className="p-1.5 rounded-lg border border-slate-200 hover:bg-slate-50 text-slate-500 disabled:opacity-30 disabled:cursor-not-allowed transition-colors cursor-pointer"
                    aria-label="Move certificate up"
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
                    aria-label="Move certificate down"
                    title="Move down"
                  >
                    <ArrowDown className="w-3.5 h-3.5" />
                  </button>

                  {/* Delete */}
                  <button
                    type="button"
                    onClick={() => setEntryToDelete(entry.id)}
                    className="p-1.5 rounded-lg text-rose-500 hover:text-rose-700 hover:bg-rose-50 transition-colors ml-1 cursor-pointer"
                    aria-label="Delete certificate"
                    title="Delete entry"
                  >
                    <Trash2 className="w-4 h-4" />
                  </button>
                </div>
              </div>

              {/* Form Inputs */}
              <div className="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
                {/* Certificate Name */}
                <div>
                  <label className="block font-bold uppercase tracking-wider text-slate-700 mb-1">
                    Certificate / License Name <span className="text-rose-500">*</span>
                  </label>
                  <input
                    type="text"
                    value={entry.name}
                    maxLength={200}
                    onChange={(e) => handleUpdate(entry.id, { name: e.target.value })}
                    placeholder="e.g. Web Development Virtual Internship"
                    className="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-hidden focus:ring-2 focus:ring-[#187A63] focus:border-[#187A63]"
                  />
                </div>

                {/* Issuer */}
                <div>
                  <label className="block font-bold uppercase tracking-wider text-slate-700 mb-1">
                    Issuing Organization <span className="text-rose-500">*</span>
                  </label>
                  <input
                    type="text"
                    value={entry.issuer}
                    maxLength={200}
                    onChange={(e) => handleUpdate(entry.id, { issuer: e.target.value })}
                    placeholder="e.g. InternProven / AWS / Coursera"
                    className="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-hidden focus:ring-2 focus:ring-[#187A63] focus:border-[#187A63]"
                  />
                </div>

                {/* Issue Date */}
                <div>
                  <label className="block font-bold uppercase tracking-wider text-slate-700 mb-1 flex items-center gap-1">
                    <Calendar className="w-3 h-3 text-slate-400" />
                    <span>Issue Date</span>
                  </label>
                  <input
                    type="text"
                    value={entry.date || ''}
                    maxLength={20}
                    onChange={(e) => handleUpdate(entry.id, { date: e.target.value })}
                    placeholder="e.g. Oct 2026"
                    className="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-hidden focus:ring-2 focus:ring-[#187A63] focus:border-[#187A63]"
                  />
                </div>

                {/* Credential ID */}
                <div>
                  <label className="block font-bold uppercase tracking-wider text-slate-700 mb-1">
                    Credential ID (Optional)
                  </label>
                  <input
                    type="text"
                    value={entry.credential_id || ''}
                    maxLength={100}
                    onChange={(e) => handleUpdate(entry.id, { credential_id: e.target.value })}
                    placeholder="e.g. PW-2026-WEB-12345"
                    className="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-hidden focus:ring-2 focus:ring-[#187A63] focus:border-[#187A63]"
                  />
                </div>

                {/* Verification URL */}
                <div className="sm:col-span-2">
                  <label className="block font-bold uppercase tracking-wider text-slate-700 mb-1 flex items-center gap-1">
                    <Link2 className="w-3 h-3 text-slate-400" />
                    <span>Verification Link</span>
                  </label>
                  <input
                    type="text"
                    inputMode="url"
                    value={entry.url || ''}
                    maxLength={255}
                    onChange={(e) => handleUpdate(entry.id, { url: e.target.value })}
                    onBlur={() => {
                      const normalized = normalizeOptionalUrl(entry.url);
                      if (normalized !== (entry.url || '')) {
                        handleUpdate(entry.id, { url: normalized });
                      }
                    }}
                    placeholder="https://internproven.in/verify/IP-2026-WEB-12345 (optional)"
                    className="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-hidden focus:ring-2 focus:ring-[#187A63] focus:border-[#187A63]"
                  />
                </div>
              </div>
            </div>
          ))}

          {/* Add Certification Button */}
          <button
            type="button"
            onClick={handleAdd}
            className="w-full py-3 rounded-xl border-2 border-dashed border-slate-200 hover:border-[#187A63] hover:bg-[#187A63]/5 text-[#187A63] text-xs font-bold flex items-center justify-center gap-2 transition-all cursor-pointer min-h-[44px]"
          >
            <Plus className="w-4 h-4" />
            <span>Add Another Certificate</span>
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
              Remove this certificate?
            </h4>
            <p className="text-xs text-slate-500 mb-5">
              This will remove the certificate entry from this resume.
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

