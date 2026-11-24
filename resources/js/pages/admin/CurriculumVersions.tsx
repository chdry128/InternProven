import React, { useState } from 'react';
import { Link, useForm, router } from '@inertiajs/react';
import {
  ArrowLeft,
  ChevronRight,
  ArrowLeftRight,
  PlusCircle,
  Users,
  X,
} from 'lucide-react';
import { AdminLayout } from '../../layouts/admin-layout';

interface CurriculumVersionItem {
  id: string;
  batchNumber: number;
  batchName: string;
  versionNumber: string;
  versionTitle: string;
  versionDescription?: string;
  changeSummary?: string;
  status: 'draft' | 'published' | 'archived';
  enrollmentStatus: 'open' | 'closed';
  isCurrent: boolean;
  tasksCount: number;
  enrollmentsCount: number;
  creatorName: string;
  publishedAt?: string;
  createdAt: string;
}

interface CurriculumVersionsProps {
  program: {
    id: string;
    slug: string;
    title: string;
    discipline: string;
    academicTier: string;
    status: string;
    totalTasks: number;
    totalEnrollments: number;
  };
  versions: CurriculumVersionItem[];
}

export const CurriculumVersionsPage: React.FC<CurriculumVersionsProps> = ({
  program,
  versions,
}) => {
  const [showCreateDraftModal, setShowCreateDraftModal] = useState(false);
  const [showDiffModal, setShowDiffModal] = useState(false);
  const [diffData, setDiffData] = useState<any>(null);
  const [diffLoading, setDiffLoading] = useState(false);
  const [diffFromId, setDiffFromId] = useState(versions[0]?.id || '');
  const [diffToId, setDiffToId] = useState(versions[1]?.id || versions[0]?.id || '');

  // Draft Creation Form
  const { data, setData, post, processing, reset } = useForm({
    source_version_id: versions.find((v) => v.status === 'published')?.id || versions[0]?.id || '',
    version_number: '',
    version_title: '',
    change_summary: '',
  });

  const handleCreateDraftSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    post(`/admin/programs/${program.id}/versions/draft`, {
      onSuccess: () => {
        setShowCreateDraftModal(false);
        reset();
      },
    });
  };

  const handleToggleEnrollment = (ver: CurriculumVersionItem) => {
    const action = ver.enrollmentStatus === 'open' ? 'CLOSE' : 'OPEN';
    if (confirm(`Are you sure you want to ${action} enrollment for ${ver.batchName}?`)) {
      router.post(`/admin/programs/${program.id}/versions/${ver.id}/toggle-enrollment`, {}, {
        preserveScroll: true,
      });
    }
  };

  const handleLoadDiff = async () => {
    if (!diffFromId || !diffToId || diffFromId === diffToId) return;
    setDiffLoading(true);
    try {
      const res = await fetch(`/admin/programs/${program.id}/versions/diff`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': (document.querySelector('meta[name="csrf-token"]') as HTMLMetaElement)?.content || '',
        },
        body: JSON.stringify({
          from_version_id: diffFromId,
          to_version_id: diffToId,
        }),
      });
      const json = await res.json();
      setDiffData(json);
    } catch (err) {
      console.error(err);
    } finally {
      setDiffLoading(false);
    }
  };

  return (
    <div className="flex flex-col gap-6">
      {/* Breadcrumb Header */}
      <div className="flex items-center gap-2 text-on-surface-variant font-label-md text-label-md">
        <Link href="/admin/programs" className="hover:text-on-surface transition-colors flex items-center gap-1">
          <ArrowLeft className="w-4 h-4" />
          <span>Programs</span>
        </Link>
        <ChevronRight className="w-3.5 h-3.5 text-outline" />
        <Link href={`/admin/programs/${program.id}`} className="hover:text-on-surface transition-colors">
          {program.title}
        </Link>
        <ChevronRight className="w-3.5 h-3.5 text-outline" />
        <span className="text-on-surface font-semibold">Batches & Curriculum</span>
      </div>

      {/* Hero Banner & Actions */}
      <div className="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 p-6 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div className="flex flex-col gap-2">
          <div className="flex items-center gap-2 flex-wrap">
            <span className="px-2.5 py-0.5 rounded-full bg-primary-container text-on-primary-container text-[11px] font-bold">
              {program.discipline}
            </span>
            <span className="px-2.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-container text-[11px] font-semibold">
              Tier: {program.academicTier}
            </span>
            <span className="text-body-sm text-on-surface-variant">
              Total Enrolled Students: {program.totalEnrollments}
            </span>
          </div>
          <h1 className="font-headline-lg text-headline-lg font-bold text-on-surface tracking-tight">
            Program Batches & Curriculum Management
          </h1>
          <p className="font-body-md text-body-md text-on-surface-variant max-w-2xl">
            Each batch follows a fixed curriculum version. When publishing a revised syllabus, it becomes a new batch for future enrollments, while existing students remain permanently attached to their original batch.
          </p>
        </div>

        <div className="flex flex-wrap items-center gap-3">
          <button
            type="button"
            onClick={() => {
              setShowDiffModal(true);
              if (versions.length >= 2) {
                setDiffFromId(versions[1].id);
                setDiffToId(versions[0].id);
              }
            }}
            className="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-label-md font-semibold transition-colors border border-outline-variant/30 shadow-xs cursor-pointer"
          >
            <ArrowLeftRight className="w-4 h-4 text-primary shrink-0" />
            <span>Compare Batches</span>
          </button>
          <button
            type="button"
            onClick={() => setShowCreateDraftModal(true)}
            className="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-primary hover:bg-primary/90 text-on-primary font-label-md text-label-md font-semibold transition-colors shadow-xs cursor-pointer"
          >
            <PlusCircle className="w-4 h-4 shrink-0" />
            <span>Prepare New Batch (Draft)</span>
          </button>
        </div>
      </div>

      {/* Version History Table */}
      <div className="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 overflow-hidden shadow-xs">
        <div className="px-6 py-4 border-b border-outline-variant/20 flex items-center justify-between">
          <div className="flex items-center gap-2">
            <Users className="w-5 h-5 text-primary shrink-0" />
            <h2 className="font-title-md text-title-md font-bold text-on-surface">
              Batch Ledger ({versions.length})
            </h2>
          </div>
          <span className="text-label-sm text-on-surface-variant">
            Each batch follows one fixed curriculum version without automatic migration
          </span>
        </div>

        <div className="overflow-x-auto">
          <table className="w-full text-left border-collapse">
            <thead>
              <tr className="bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm uppercase tracking-wider border-b border-outline-variant/20">
                <th className="py-3 px-6">Batch Label</th>
                <th className="py-3 px-6">Syllabus Version</th>
                <th className="py-3 px-6">Enrollment Status</th>
                <th className="py-3 px-4 text-center">Milestones</th>
                <th className="py-3 px-4 text-center">Enrolled Students</th>
                <th className="py-3 px-6">Publication Date</th>
                <th className="py-3 px-6 text-right">Actions</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-outline-variant/10 font-body-sm text-body-sm text-on-surface">
              {versions.map((ver) => (
                <tr key={ver.id} className="hover:bg-surface-container-lowest/80 transition-colors">
                  <td className="py-4 px-6 font-semibold">
                    <div className="flex items-center gap-2">
                      <span className="font-headline-sm text-base font-bold text-on-surface">
                        {ver.batchName}
                      </span>
                      {ver.isCurrent && (
                        <span className="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold border border-emerald-300">
                          Default for New Students
                        </span>
                      )}
                    </div>
                    <div className="text-xs text-on-surface-variant mt-0.5">{ver.versionTitle}</div>
                  </td>
                  <td className="py-4 px-6">
                    <span className="font-mono text-sm font-semibold bg-surface-container px-2 py-0.5 rounded-md">
                      {ver.versionNumber}
                    </span>
                  </td>
                  <td className="py-4 px-6">
                    <div className="flex items-center gap-2">
                      <span
                        className={`inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider ${
                          ver.enrollmentStatus === 'open'
                            ? 'bg-emerald-50 text-emerald-700 border border-emerald-200'
                            : 'bg-surface-container text-on-surface-variant border border-outline-variant/30'
                        }`}
                      >
                        {ver.enrollmentStatus === 'open' ? 'Enrollment Open' : 'Enrollment Closed'}
                      </span>
                      {ver.status === 'published' && (
                        <button
                          type="button"
                          onClick={() => handleToggleEnrollment(ver)}
                          className="text-xs text-primary hover:underline cursor-pointer font-medium"
                          title="Toggle enrollment open/closed for this batch"
                        >
                          {ver.enrollmentStatus === 'open' ? 'Close' : 'Open'}
                        </button>
                      )}
                    </div>
                  </td>
                  <td className="py-4 px-4 text-center">
                    <span className="px-2.5 py-1 rounded-lg bg-surface-container-low font-mono font-semibold text-xs">
                      {ver.tasksCount} tasks
                    </span>
                  </td>
                  <td className="py-4 px-4 text-center">
                    <span className="px-2.5 py-1 rounded-lg bg-primary-container text-on-primary-container font-mono font-semibold text-xs">
                      {ver.enrollmentsCount} students
                    </span>
                  </td>
                  <td className="py-4 px-6 text-on-surface-variant text-xs">
                    {ver.publishedAt ? (
                      <div>Published: {ver.publishedAt}</div>
                    ) : (
                      <div className="text-amber-700 font-medium">Draft (Under Review)</div>
                    )}
                    <span className="text-[11px] text-outline">By {ver.creatorName}</span>
                  </td>
                  <td className="py-4 px-6 text-right">
                    <Link
                      href={`/admin/programs/${program.id}/versions/${ver.id}`}
                      className="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-surface-container hover:bg-surface-container-high text-primary font-label-sm font-semibold transition-colors"
                    >
                      <span>{ver.status === 'draft' ? 'Edit Draft Curriculum' : 'View Curriculum'}</span>
                      <ChevronRight className="w-4 h-4 shrink-0" />
                    </Link>
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      </div>

      {/* Modal: Create New Draft */}
      {showCreateDraftModal && (
        <div className="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-4">
          <div className="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 shadow-2xl max-w-lg w-full overflow-hidden flex flex-col">
            <div className="px-6 py-4 border-b border-outline-variant/20 flex items-center justify-between bg-surface-container-low">
              <div className="flex items-center gap-2">
                <PlusCircle className="w-5 h-5 text-primary shrink-0" />
                <h3 className="font-title-md font-bold text-on-surface">Create New Curriculum Draft</h3>
              </div>
              <button
                type="button"
                onClick={() => setShowCreateDraftModal(false)}
                className="text-on-surface-variant hover:text-on-surface p-1 rounded-lg cursor-pointer"
              >
                <X className="w-5 h-5 shrink-0" />
              </button>
            </div>

            <form onSubmit={handleCreateDraftSubmit} className="p-6 flex flex-col gap-4">
              <div>
                <label className="block text-label-sm font-bold text-on-surface mb-1">
                  Source Baseline Version *
                </label>
                <select
                  value={data.source_version_id}
                  onChange={(e) => setData('source_version_id', e.target.value)}
                  className="w-full px-3 py-2 rounded-xl bg-surface-container-lowest border border-outline-variant/40 text-on-surface text-body-sm focus:border-primary focus:outline-none"
                  required
                >
                  {versions.map((v) => (
                    <option key={v.id} value={v.id}>
                      {v.versionNumber} — {v.versionTitle} ({v.status})
                    </option>
                  ))}
                </select>
                <span className="text-[12px] text-on-surface-variant">
                  All assignments, rubrics, and submission configurations will be cloned into your new draft.
                </span>
              </div>

              <div>
                <label className="block text-label-sm font-bold text-on-surface mb-1">
                  Version Number (Optional)
                </label>
                <input
                  type="text"
                  placeholder="e.g. v2.0.0 or v1.1.0"
                  value={data.version_number}
                  onChange={(e) => setData('version_number', e.target.value)}
                  className="w-full px-3 py-2 rounded-xl bg-surface-container-lowest border border-outline-variant/40 text-on-surface text-body-sm focus:border-primary focus:outline-none"
                />
                <span className="text-[12px] text-on-surface-variant">
                  Leave blank to automatically calculate the next semantic release number.
                </span>
              </div>

              <div>
                <label className="block text-label-sm font-bold text-on-surface mb-1">
                  Version Title (Optional)
                </label>
                <input
                  type="text"
                  placeholder="e.g. Fall 2026 Academic Revision"
                  value={data.version_title}
                  onChange={(e) => setData('version_title', e.target.value)}
                  className="w-full px-3 py-2 rounded-xl bg-surface-container-lowest border border-outline-variant/40 text-on-surface text-body-sm focus:border-primary focus:outline-none"
                />
              </div>

              <div>
                <label className="block text-label-sm font-bold text-on-surface mb-1">
                  Change Summary / Rationale *
                </label>
                <textarea
                  rows={3}
                  placeholder="Outline the planned curriculum adjustments or updated task requirements..."
                  value={data.change_summary}
                  onChange={(e) => setData('change_summary', e.target.value)}
                  className="w-full px-3 py-2 rounded-xl bg-surface-container-lowest border border-outline-variant/40 text-on-surface text-body-sm focus:border-primary focus:outline-none"
                  required
                />
              </div>

              <div className="flex items-center justify-end gap-2 pt-4 border-t border-outline-variant/20">
                <button
                  type="button"
                  onClick={() => setShowCreateDraftModal(false)}
                  className="px-4 py-2 rounded-xl text-on-surface-variant hover:text-on-surface font-label-md text-label-md"
                >
                  Cancel
                </button>
                <button
                  type="submit"
                  disabled={processing}
                  className="px-5 py-2 rounded-xl bg-primary hover:bg-primary/90 text-on-primary font-label-md text-label-md font-semibold shadow-xs"
                >
                  {processing ? 'Cloning Version...' : 'Create Draft Version'}
                </button>
              </div>
            </form>
          </div>
        </div>
      )}

      {/* Modal: Compare Versions / Migration Preview */}
      {showDiffModal && (
        <div className="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-4">
          <div className="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 shadow-2xl max-w-4xl w-full max-h-[90vh] overflow-hidden flex flex-col">
            <div className="px-6 py-4 border-b border-outline-variant/20 flex items-center justify-between bg-surface-container-low">
              <div className="flex items-center gap-2">
                <ArrowLeftRight className="w-5 h-5 text-primary shrink-0" />
                <h3 className="font-title-md font-bold text-on-surface">Curriculum Version Diff & Migration Preview</h3>
              </div>
              <button
                type="button"
                onClick={() => setShowDiffModal(false)}
                className="text-on-surface-variant hover:text-on-surface p-1 rounded-lg cursor-pointer"
              >
                <X className="w-5 h-5 shrink-0" />
              </button>
            </div>

            <div className="p-6 flex flex-col gap-4 overflow-y-auto">
              {/* Selectors */}
              <div className="grid grid-cols-1 sm:grid-cols-2 gap-4 bg-surface-container-low p-4 rounded-xl border border-outline-variant/20">
                <div>
                  <label className="block text-xs font-bold text-on-surface-variant mb-1">
                    Baseline Version (From)
                  </label>
                  <select
                    value={diffFromId}
                    onChange={(e) => setDiffFromId(e.target.value)}
                    className="w-full px-3 py-2 rounded-lg bg-surface-container-lowest border border-outline-variant/40 text-on-surface text-sm"
                  >
                    {versions.map((v) => (
                      <option key={v.id} value={v.id}>
                        {v.versionNumber} ({v.status}) — {v.tasksCount} tasks
                      </option>
                    ))}
                  </select>
                </div>
                <div>
                  <label className="block text-xs font-bold text-on-surface-variant mb-1">
                    Target Version (To)
                  </label>
                  <select
                    value={diffToId}
                    onChange={(e) => setDiffToId(e.target.value)}
                    className="w-full px-3 py-2 rounded-lg bg-surface-container-lowest border border-outline-variant/40 text-on-surface text-sm"
                  >
                    {versions.map((v) => (
                      <option key={v.id} value={v.id}>
                        {v.versionNumber} ({v.status}) — {v.tasksCount} tasks
                      </option>
                    ))}
                  </select>
                </div>
              </div>

              <div className="flex justify-end">
                <button
                  type="button"
                  onClick={handleLoadDiff}
                  disabled={diffLoading || diffFromId === diffToId}
                  className="px-4 py-2 rounded-xl bg-primary text-on-primary font-semibold text-sm disabled:opacity-50"
                >
                  {diffLoading ? 'Analyzing Differences...' : 'Generate Alignment Matrix'}
                </button>
              </div>

              {/* Diff Result */}
              {diffData && (
                <div className="flex flex-col gap-4 pt-2">
                  <div className="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <div className="p-3 bg-surface-container-low rounded-xl border border-outline-variant/20 text-center">
                      <div className="text-xl font-bold text-on-surface">{diffData.summary.unchanged_count}</div>
                      <div className="text-xs text-on-surface-variant font-medium">Unchanged Tasks</div>
                    </div>
                    <div className="p-3 bg-amber-50 rounded-xl border border-amber-200 text-center">
                      <div className="text-xl font-bold text-amber-700">{diffData.summary.modified_count}</div>
                      <div className="text-xs text-amber-800 font-medium">Modified Tasks</div>
                    </div>
                    <div className="p-3 bg-emerald-50 rounded-xl border border-emerald-200 text-center">
                      <div className="text-xl font-bold text-emerald-700">{diffData.summary.added_count}</div>
                      <div className="text-xs text-emerald-800 font-medium">Added in Target</div>
                    </div>
                    <div className="p-3 bg-red-50 rounded-xl border border-red-200 text-center">
                      <div className="text-xl font-bold text-red-700">{diffData.summary.removed_count}</div>
                      <div className="text-xs text-red-800 font-medium">Removed in Target</div>
                    </div>
                  </div>

                  <div className="p-3 bg-blue-50 rounded-xl border border-blue-200 text-xs text-blue-900">
                    <strong>Enrollment Protection Notice:</strong> {diffData.from_version.active_enrollments} student(s) currently enrolled under {diffData.from_version.version_number} will remain safely on their baseline version. No automatic migrations are conducted.
                  </div>

                  {/* Task Matrix */}
                  <div className="border border-outline-variant/20 rounded-xl overflow-hidden">
                    <table className="w-full text-left text-xs">
                      <thead className="bg-surface-container-low border-b border-outline-variant/20 text-on-surface-variant uppercase font-semibold">
                        <tr>
                          <th className="py-2.5 px-4 w-12 text-center">#</th>
                          <th className="py-2.5 px-4">{diffData.from_version.version_number} (Baseline)</th>
                          <th className="py-2.5 px-4">{diffData.to_version.version_number} (Target)</th>
                          <th className="py-2.5 px-4 w-28 text-center">Status</th>
                        </tr>
                      </thead>
                      <tbody className="divide-y divide-outline-variant/10">
                        {diffData.task_matrix.map((row: any) => (
                          <tr key={row.task_index} className="hover:bg-surface-container-low/50">
                            <td className="py-2.5 px-4 text-center font-bold">{row.task_index}</td>
                            <td className="py-2.5 px-4">
                              {row.v1_task ? (
                                <div>
                                  <span className="font-semibold">{row.v1_task.title}</span>
                                  <span className="text-[10px] text-on-surface-variant block">Type: {row.v1_task.type}</span>
                                </div>
                              ) : (
                                <span className="text-on-surface-variant italic">—</span>
                              )}
                            </td>
                            <td className="py-2.5 px-4">
                              {row.v2_task ? (
                                <div>
                                  <span className="font-semibold">{row.v2_task.title}</span>
                                  <span className="text-[10px] text-on-surface-variant block">Type: {row.v2_task.type}</span>
                                </div>
                              ) : (
                                <span className="text-on-surface-variant italic">—</span>
                              )}
                            </td>
                            <td className="py-2.5 px-4 text-center">
                              <span
                                className={`px-2 py-0.5 rounded-full text-[10px] font-bold ${
                                  row.status === 'unchanged'
                                    ? 'bg-surface-container text-on-surface-variant'
                                    : row.status === 'modified'
                                    ? 'bg-amber-100 text-amber-800'
                                    : row.status === 'added_in_v2'
                                    ? 'bg-emerald-100 text-emerald-800'
                                    : 'bg-red-100 text-red-800'
                                }`}
                              >
                                {row.status.replace(/_/g, ' ')}
                              </span>
                            </td>
                          </tr>
                        ))}
                      </tbody>
                    </table>
                  </div>
                </div>
              )}
            </div>
          </div>
        </div>
      )}
    </div>
  );
};

(CurriculumVersionsPage as any).layout = (page: React.ReactNode) => (
  <AdminLayout>{page}</AdminLayout>
);

export default CurriculumVersionsPage;
