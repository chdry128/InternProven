import React, { useState } from 'react';
import type { SkillEntry } from '../../types/resume';
import { generateEntryId } from '../../types/resume';
import { Plus, X, Layers, Sparkles, ArrowUp, ArrowDown } from 'lucide-react';

interface SkillsEditorProps {
  entries: SkillEntry[] | null;
  onChange: (updated: SkillEntry[]) => void;
}

const SKILL_CATEGORIES = [
  'Programming Languages',
  'Web Development',
  'Databases',
  'Tools & DevOps',
  'Data & Analytics',
  'Design',
  'Marketing',
  'Business',
  'Finance',
  'Security',
  'Other',
];

export const clientCategorizeSkill = (name: string): string => {
  const lower = name.toLowerCase().trim();

  if (['php', 'javascript', 'typescript', 'python', 'java', 'c++', 'c#', 'ruby', 'go', 'rust', 'html', 'css'].some(k => lower.includes(k))) {
    if (['html', 'css', 'react', 'vue', 'angular', 'laravel', 'tailwind', 'bootstrap'].some(k => lower.includes(k))) {
      return 'Web Development';
    }
    return 'Programming Languages';
  }

  if (['react', 'vue', 'angular', 'next', 'node', 'express', 'laravel', 'frontend', 'backend', 'fullstack', 'tailwind', 'api'].some(k => lower.includes(k))) {
    return 'Web Development';
  }

  if (['sql', 'mysql', 'postgresql', 'mongodb', 'database', 'sqlite', 'redis'].some(k => lower.includes(k))) {
    return 'Databases';
  }

  if (['git', 'docker', 'aws', 'linux', 'ci/cd', 'devops', 'kubernetes', 'postman'].some(k => lower.includes(k))) {
    return 'Tools & DevOps';
  }

  if (['data', 'analytics', 'excel', 'power bi', 'tableau', 'statistics', 'machine learning', 'pandas'].some(k => lower.includes(k))) {
    return 'Data & Analytics';
  }

  if (['figma', 'ui/ux', 'design', 'photoshop', 'illustrator', 'wireframing', 'prototyping'].some(k => lower.includes(k))) {
    return 'Design';
  }

  if (['seo', 'marketing', 'content', 'social media', 'advertising', 'copywriting', 'campaign'].some(k => lower.includes(k))) {
    return 'Marketing';
  }

  if (['finance', 'accounting', 'audit', 'tax', 'bookkeeping', 'financial', 'ledger'].some(k => lower.includes(k))) {
    return 'Finance';
  }

  if (['business', 'market research', 'strategy', 'management', 'project management', 'operations'].some(k => lower.includes(k))) {
    return 'Business';
  }

  if (['security', 'cybersecurity', 'penetration', 'firewall', 'encryption', 'vulnerability', 'owasp'].some(k => lower.includes(k))) {
    return 'Security';
  }

  return 'Other';
};

export const SkillsEditor: React.FC<SkillsEditorProps> = ({ entries, onChange }) => {
  const currentSkills: SkillEntry[] = (entries || []).map((s, idx) => ({
    ...s,
    category: s.category || 'Other',
    order: s.order !== undefined ? s.order : idx,
  }));

  const [newSkillName, setNewSkillName] = useState('');
  const [newSkillCategory, setNewSkillCategory] = useState('Web Development');
  const [showBulkModal, setShowBulkModal] = useState(false);
  const [bulkInput, setBulkInput] = useState('');

  const handleAddSingle = (e?: React.FormEvent) => {
    if (e) e.preventDefault();
    if (!newSkillName.trim()) return;

    const newSkill: SkillEntry = {
      id: generateEntryId(),
      name: newSkillName.trim(),
      category: newSkillCategory,
      order: currentSkills.length,
    };

    onChange([...currentSkills, newSkill]);
    setNewSkillName('');
  };

  const handleRemove = (id: string) => {
    const next = currentSkills
      .filter((s) => s.id !== id)
      .map((s, idx) => ({ ...s, order: idx }));
    onChange(next);
  };

  const handleChangeCategory = (id: string, category: string) => {
    const next = currentSkills.map((s) => (s.id === id ? { ...s, category } : s));
    onChange(next);
  };

  const handleMoveWithinCategory = (skillId: string, direction: 'up' | 'down') => {
    const skill = currentSkills.find((s) => s.id === skillId);
    if (!skill) return;

    const sameCategorySkills = currentSkills.filter((s) => s.category === skill.category);
    const catIndex = sameCategorySkills.findIndex((s) => s.id === skillId);
    const targetCatIndex = direction === 'up' ? catIndex - 1 : catIndex + 1;

    if (targetCatIndex < 0 || targetCatIndex >= sameCategorySkills.length) return;

    const targetSkill = sameCategorySkills[targetCatIndex];
    // Swap their orders in global list
    const next = currentSkills.map((s) => {
      if (s.id === skill.id) return { ...s, order: targetSkill.order };
      if (s.id === targetSkill.id) return { ...s, order: skill.order };
      return s;
    });

    onChange(next);
  };

  const handleBulkAdd = () => {
    if (!bulkInput.trim()) return;

    const tokens = bulkInput
      .split(/[\n,]+/)
      .map((t) => t.trim())
      .filter((t) => t.length > 0);

    const newEntries: SkillEntry[] = tokens.map((token, idx) => ({
      id: generateEntryId(),
      name: token,
      category: clientCategorizeSkill(token),
      order: currentSkills.length + idx,
    }));

    onChange([...currentSkills, ...newEntries]);
    setBulkInput('');
    setShowBulkModal(false);
  };

  // Group current skills by category in consistent order
  const groupedCategories = SKILL_CATEGORIES.map((cat) => ({
    name: cat,
    skills: currentSkills.filter((s) => s.category === cat),
  })).filter((group) => group.skills.length > 0);

  return (
    <div className="space-y-5">
      {/* Top Add Bar */}
      <div className="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-3">
        <div className="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
          {/* Skill Name */}
          <input
            type="text"
            value={newSkillName}
            maxLength={100}
            onChange={(e) => {
              setNewSkillName(e.target.value);
              // Auto-suggest category if user has typed something
              if (e.target.value.length > 1) {
                const guessed = clientCategorizeSkill(e.target.value);
                if (guessed !== 'Other') setNewSkillCategory(guessed);
              }
            }}
            onKeyDown={(e) => {
              if (e.key === 'Enter') {
                e.preventDefault();
                handleAddSingle();
              }
            }}
            placeholder="Add a skill (e.g. React, SQL, Financial Modeling)..."
            className="flex-1 px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-hidden focus:ring-2 focus:ring-[#187A63] focus:border-[#187A63]"
          />

          {/* Category Dropdown */}
          <select
            value={newSkillCategory}
            onChange={(e) => setNewSkillCategory(e.target.value)}
            className="px-3 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm bg-white font-medium text-slate-700 focus:outline-hidden focus:ring-2 focus:ring-[#187A63]"
          >
            {SKILL_CATEGORIES.map((cat) => (
              <option key={cat} value={cat}>
                {cat}
              </option>
            ))}
          </select>

          {/* Add Button */}
          <button
            type="button"
            onClick={() => handleAddSingle()}
            disabled={!newSkillName.trim()}
            className="px-4 py-2.5 rounded-xl bg-[#187A63] hover:bg-[#13614F] text-white text-xs sm:text-sm font-bold shadow-2xs transition-colors disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer flex items-center justify-center gap-1.5 min-h-[42px]"
          >
            <Plus className="w-4 h-4" />
            <span>Add</span>
          </button>
        </div>

        {/* Bulk Add Prompt */}
        <div className="flex items-center justify-between text-xs text-slate-500 pt-1">
          <span>Tip: Skills are grouped by domain for optimal ATS keyword matching.</span>
          <button
            type="button"
            onClick={() => setShowBulkModal(true)}
            className="text-[#187A63] hover:text-[#13614F] font-bold hover:underline cursor-pointer flex items-center gap-1"
          >
            <Sparkles className="w-3.5 h-3.5" />
            <span>+ Add Multiple Skills</span>
          </button>
        </div>
      </div>

      {/* Rendered Skills Grouped by Category */}
      {currentSkills.length === 0 ? (
        <div className="p-8 rounded-xl border border-dashed border-slate-300 text-center bg-white">
          <Layers className="w-8 h-8 text-slate-400 mx-auto mb-2" />
          <p className="text-sm font-semibold text-slate-700">No skills added yet.</p>
          <p className="text-xs text-slate-500 mt-0.5">
            Add individual skills above or paste multiple skills in bulk.
          </p>
        </div>
      ) : (
        <div className="space-y-4">
          {groupedCategories.map((group) => (
            <div
              key={group.name}
              className="p-4 rounded-xl border border-slate-200 bg-white shadow-2xs space-y-2.5"
            >
              <div className="flex items-center justify-between">
                <span className="text-xs font-extrabold uppercase tracking-wider text-[#142B4A] flex items-center gap-1.5">
                  <span className="w-2 h-2 rounded-full bg-[#187A63]" />
                  <span>{group.name} ({group.skills.length})</span>
                </span>
              </div>

              {/* Skills Pills */}
              <div className="flex flex-wrap gap-2">
                {group.skills.map((skill, sIdx) => (
                  <div
                    key={skill.id}
                    className="inline-flex items-center gap-1.5 pl-3 pr-1.5 py-1.5 rounded-full bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-800 hover:border-slate-300 transition-colors group"
                  >
                    <span>{skill.name}</span>

                    {/* Reorder in group */}
                    {group.skills.length > 1 && (
                      <div className="flex items-center opacity-0 group-hover:opacity-100 transition-opacity">
                        <button
                          type="button"
                          disabled={sIdx === 0}
                          onClick={() => handleMoveWithinCategory(skill.id, 'up')}
                          className="p-0.5 text-slate-400 hover:text-slate-600 disabled:opacity-20 cursor-pointer"
                          title="Move earlier"
                        >
                          <ArrowUp className="w-3 h-3" />
                        </button>
                        <button
                          type="button"
                          disabled={sIdx === group.skills.length - 1}
                          onClick={() => handleMoveWithinCategory(skill.id, 'down')}
                          className="p-0.5 text-slate-400 hover:text-slate-600 disabled:opacity-20 cursor-pointer"
                          title="Move later"
                        >
                          <ArrowDown className="w-3 h-3" />
                        </button>
                      </div>
                    )}

                    {/* Change Category Menu */}
                    <select
                      value={skill.category}
                      onChange={(e) => handleChangeCategory(skill.id, e.target.value)}
                      className="text-[10px] bg-transparent text-slate-400 hover:text-slate-700 border-none focus:ring-0 p-0 cursor-pointer"
                      title="Move to another category"
                    >
                      {SKILL_CATEGORIES.map((c) => (
                        <option key={c} value={c}>
                          {c}
                        </option>
                      ))}
                    </select>

                    {/* Remove Skill */}
                    <button
                      type="button"
                      onClick={() => handleRemove(skill.id)}
                      className="p-1 rounded-full text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-colors cursor-pointer"
                      aria-label={`Remove skill ${skill.name}`}
                    >
                      <X className="w-3.5 h-3.5" />
                    </button>
                  </div>
                ))}
              </div>
            </div>
          ))}
        </div>
      )}

      {/* Bulk Add Modal */}
      {showBulkModal && (
        <div
          className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-xs"
          role="dialog"
          aria-modal="true"
        >
          <div className="bg-white rounded-2xl border border-slate-200 p-6 max-w-lg w-full shadow-xl">
            <div className="flex items-center justify-between pb-3 mb-3 border-b border-slate-100">
              <h3 className="text-base font-bold text-[#142B4A] flex items-center gap-2">
                <Sparkles className="w-4 h-4 text-[#187A63]" />
                <span>Add Multiple Skills at Once</span>
              </h3>
              <button
                type="button"
                onClick={() => setShowBulkModal(false)}
                className="text-slate-400 hover:text-slate-600 p-1 rounded-lg"
              >
                <X className="w-4 h-4" />
              </button>
            </div>

            <p className="text-xs text-slate-600 mb-3 leading-relaxed">
              Paste or type skills separated by commas or line breaks. InternProven will automatically categorize them into appropriate disciplines.
            </p>

            <textarea
              rows={5}
              value={bulkInput}
              onChange={(e) => setBulkInput(e.target.value)}
              placeholder="React, TypeScript, Tailwind CSS, PostgreSQL, Docker, Git, REST APIs..."
              className="w-full p-3 rounded-xl border border-slate-300 text-sm focus:outline-hidden focus:ring-2 focus:ring-[#187A63] focus:border-[#187A63] mb-4 font-mono text-xs"
            />

            <div className="flex items-center justify-end gap-2.5">
              <button
                type="button"
                onClick={() => setShowBulkModal(false)}
                className="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50 cursor-pointer"
              >
                Cancel
              </button>
              <button
                type="button"
                disabled={!bulkInput.trim()}
                onClick={handleBulkAdd}
                className="px-4 py-2 rounded-xl bg-[#187A63] hover:bg-[#13614F] text-white text-xs font-bold shadow-xs transition-colors disabled:opacity-50 cursor-pointer"
              >
                Add &amp; Auto-Categorize Skills
              </button>
            </div>
          </div>
        </div>
      )}
    </div>
  );
};

