import React, { useState } from 'react';
import type { ProjectEntry } from '../../types/resume';
import { generateEntryId, normalizeOptionalUrl } from '../../types/resume';
import { Plus, Trash2, ArrowUp, ArrowDown, FolderGit2, Link2, Calendar, FileText, Tag, X } from 'lucide-react';

interface ProjectsEditorProps {
  entries: ProjectEntry[] | null;
  onChange: (updated: ProjectEntry[]) => void;
}

export const ProjectsEditor: React.FC<ProjectsEditorProps> = ({ entries, onChange }) => {
  const currentEntries: ProjectEntry[] = (entries || []).map((p, idx) => ({
    ...p,
    technologies: Array.isArray(p.technologies) ? p.technologies : [],
    order: p.order !== undefined ? p.order : idx,
  }));

  const [entryToDelete, setEntryToDelete] = useState<string | null>(null);
  const [techInputs, setTechInputs] = useState<Record<string, string>>({});

  const handleAdd = () => {
    const newEntry: ProjectEntry = {
      id: generateEntryId(),
      title: '',
      description: '',
      url: '',
      technologies: [],
      date: '',
      order: currentEntries.length,
    };
    onChange([...currentEntries, newEntry]);
  };

  const handleUpdate = (id: string, updates: Partial<ProjectEntry>) => {
    const next = currentEntries.map((p) => (p.id === id ? { ...p, ...updates } : p));
    onChange(next);
  };

  const handleRemove = (id: string) => {
    const next = currentEntries
      .filter((p) => p.id !== id)
      .map((p, idx) => ({ ...p, order: idx }));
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

    const reordered = list.map((p, idx) => ({ ...p, order: idx }));
    onChange(reordered);
  };

  const handleAddTech = (projectId: string) => {
    const raw = techInputs[projectId] || '';
    const trimmed = raw.trim();
    if (!trimmed) return;

    const project = currentEntries.find((p) => p.id === projectId);
    if (!project) return;

    if (!project.technologies.includes(trimmed)) {
      handleUpdate(projectId, {
        technologies: [...project.technologies, trimmed],
      });
    }

    setTechInputs((prev) => ({ ...prev, [projectId]: '' }));
  };

  const handleRemoveTech = (projectId: string, techName: string) => {
    const project = currentEntries.find((p) => p.id === projectId);
    if (!project) return;

    handleUpdate(projectId, {
      technologies: project.technologies.filter((t) => t !== techName),
    });
  };

  return (
    <div className="space-y-4">
      {currentEntries.length === 0 ? (
        <div className="p-6 rounded-xl border border-dashed border-slate-300 text-center bg-slate-50/60">
          <FolderGit2 className="w-8 h-8 text-slate-400 mx-auto mb-2" />
          <p className="text-sm font-semibold text-slate-700">No projects added yet.</p>
          <p className="text-xs text-slate-500 mt-0.5 mb-4">
            Showcase real-world implementations, open-source work, or InternProven task projects.
          </p>
          <button
            type="button"
            onClick={handleAdd}
            className="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-white border border-slate-300 hover:border-slate-400 text-slate-800 text-xs font-bold shadow-2xs transition-all cursor-pointer"
          >
            <Plus className="w-4 h-4 text-[#187A63]" />
            <span>Add First Project</span>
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
                  <FolderGit2 className="w-4 h-4 text-[#187A63]" />
                  <span>Project #{index + 1}</span>
                </span>

                <div className="flex items-center gap-1">
                  {/* Move Up */}
                  <button
                    type="button"
                    disabled={index === 0}
                    onClick={() => handleMove(index, 'up')}
                    className="p-1.5 rounded-lg border border-slate-200 hover:bg-slate-50 text-slate-500 disabled:opacity-30 disabled:cursor-not-allowed transition-colors cursor-pointer"
                    aria-label="Move project up"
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
                    aria-label="Move project down"
                    title="Move down"
                  >
                    <ArrowDown className="w-3.5 h-3.5" />
                  </button>

                  {/* Delete */}
                  <button
                    type="button"
                    onClick={() => setEntryToDelete(entry.id)}
                    className="p-1.5 rounded-lg text-rose-500 hover:text-rose-700 hover:bg-rose-50 transition-colors ml-1 cursor-pointer"
                    aria-label="Delete project"
                    title="Delete entry"
                  >
                    <Trash2 className="w-4 h-4" />
                  </button>
                </div>
              </div>

              {/* Form Inputs */}
              <div className="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
                {/* Project Title */}
                <div>
                  <label className="block font-bold uppercase tracking-wider text-slate-700 mb-1">
                    Project Title <span className="text-rose-500">*</span>
                  </label>
                  <input
                    type="text"
                    value={entry.title}
                    maxLength={200}
                    onChange={(e) => handleUpdate(entry.id, { title: e.target.value })}
                    placeholder="e.g. E-Commerce Microservices Platform"
                    className="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-hidden focus:ring-2 focus:ring-[#187A63] focus:border-[#187A63]"
                  />
                </div>

                {/* Project URL */}
                <div>
                  <label className="block font-bold uppercase tracking-wider text-slate-700 mb-1 flex items-center gap-1">
                    <Link2 className="w-3 h-3 text-slate-400" />
                    <span>Project / Repo URL</span>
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
                    placeholder="https://github.com/user/project (optional)"
                    className="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-hidden focus:ring-2 focus:ring-[#187A63] focus:border-[#187A63]"
                  />
                </div>

                {/* Technologies Tag Input */}
                <div className="sm:col-span-2">
                  <label className="block font-bold uppercase tracking-wider text-slate-700 mb-1 flex items-center gap-1">
                    <Tag className="w-3 h-3 text-slate-400" />
                    <span>Technologies &amp; Tools Used</span>
                  </label>

                  {/* Pills */}
                  <div className="flex flex-wrap items-center gap-1.5 p-2 rounded-xl border border-slate-300 bg-white min-h-[42px] focus-within:ring-2 focus-within:ring-[#187A63] focus-within:border-[#187A63]">
                    {entry.technologies.map((tech) => (
                      <span
                        key={tech}
                        className="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-slate-100 text-slate-800 text-xs font-semibold"
                      >
                        <span>{tech}</span>
                        <button
                          type="button"
                          onClick={() => handleRemoveTech(entry.id, tech)}
                          className="text-slate-400 hover:text-rose-600 transition-colors cursor-pointer"
                        >
                          <X className="w-3 h-3" />
                        </button>
                      </span>
                    ))}

                    <input
                      type="text"
                      value={techInputs[entry.id] || ''}
                      onChange={(e) =>
                        setTechInputs((prev) => ({ ...prev, [entry.id]: e.target.value }))
                      }
                      onKeyDown={(e) => {
                        if (e.key === 'Enter' || e.key === ',') {
                          e.preventDefault();
                          handleAddTech(entry.id);
                        }
                      }}
                      onBlur={() => handleAddTech(entry.id)}
                      placeholder={
                        entry.technologies.length === 0
                          ? 'Add technology and press Enter (e.g. React, PostgreSQL)...'
                          : 'Add another...'
                      }
                      className="flex-1 min-w-[140px] border-none outline-hidden p-1 text-xs text-slate-900 bg-transparent focus:ring-0"
                    />
                  </div>
                </div>

                {/* Date */}
                <div>
                  <label className="block font-bold uppercase tracking-wider text-slate-700 mb-1 flex items-center gap-1">
                    <Calendar className="w-3 h-3 text-slate-400" />
                    <span>Date Completed / Ongoing</span>
                  </label>
                  <input
                    type="text"
                    value={entry.date || ''}
                    maxLength={20}
                    onChange={(e) => handleUpdate(entry.id, { date: e.target.value })}
                    placeholder="e.g. Nov 2026"
                    className="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-hidden focus:ring-2 focus:ring-[#187A63] focus:border-[#187A63]"
                  />
                </div>

                {/* Description */}
                <div className="sm:col-span-2">
                  <div className="flex items-center justify-between mb-1">
                    <label className="block font-bold uppercase tracking-wider text-slate-700 flex items-center gap-1">
                      <FileText className="w-3 h-3 text-slate-400" />
                      <span>Project Highlights &amp; Scope</span>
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
                    placeholder="• Built a full-stack e-commerce engine with inventory tracking&#10;• Implemented automated CI/CD pipeline and JWT authentication"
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

          {/* Add Project Button */}
          <button
            type="button"
            onClick={handleAdd}
            className="w-full py-3 rounded-xl border-2 border-dashed border-slate-200 hover:border-[#187A63] hover:bg-[#187A63]/5 text-[#187A63] text-xs font-bold flex items-center justify-center gap-2 transition-all cursor-pointer min-h-[44px]"
          >
            <Plus className="w-4 h-4" />
            <span>Add Another Project</span>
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
              Remove this project?
            </h4>
            <p className="text-xs text-slate-500 mb-5">
              This will remove the project from this resume.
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

