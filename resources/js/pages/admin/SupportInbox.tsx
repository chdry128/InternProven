import React, { useState } from 'react';
import { Link, router, Head } from '@inertiajs/react';
import {
  LifeBuoy,
  Search,
  CheckCircle2,
  Clock,
  ChevronRight,
  Lock,
} from 'lucide-react';
import { AdminLayout } from '../../layouts/admin-layout';

interface TicketItem {
  id: number;
  subject: string;
  category: string;
  status: 'open' | 'in_progress' | 'resolved' | 'closed';
  createdAt: string;
  updatedAt: string;
  student: {
    id?: number;
    name: string;
    email: string;
    institution?: string;
  };
  latestMessage?: {
    message: string;
    senderName: string;
    senderRole: string;
    createdAt: string;
  } | null;
}

interface SupportInboxProps {
  tickets?: {
    data: TicketItem[];
    links: { url: string | null; label: string; active: boolean }[];
    total: number;
  };
  filters?: {
    status?: string;
    category?: string;
    search?: string;
  };
  categories?: string[];
  statuses?: string[];
  counts?: {
    all: number;
    open: number;
    in_progress: number;
    resolved: number;
    closed: number;
  };
}

export const SupportInbox: React.FC<SupportInboxProps> = ({
  tickets = { data: [], links: [], total: 0 },
  filters = { status: '', category: '', search: '' },
  categories = [],
  statuses: _statuses = [],
  counts = { all: 0, open: 0, in_progress: 0, resolved: 0, closed: 0 },
}) => {
  const [search, setSearch] = useState(filters.search || '');
  const [status, setStatus] = useState(filters.status || '');
  const [category, setCategory] = useState(filters.category || '');

  const applyFilters = (newStatus?: string, newCategory?: string, newSearch?: string) => {
    router.get(
      '/admin/support',
      {
        status: newStatus !== undefined ? newStatus : status,
        category: newCategory !== undefined ? newCategory : category,
        search: newSearch !== undefined ? newSearch : search,
      },
      {
        preserveState: true,
        replace: true,
      }
    );
  };

  const handleSearchSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    applyFilters(undefined, undefined, search);
  };

  const handleResetFilters = () => {
    setSearch('');
    setStatus('');
    setCategory('');
    router.get('/admin/support');
  };

  const getStatusBadge = (ticketStatus: string) => {
    switch (ticketStatus) {
      case 'open':
        return (
          <span className="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
            <span className="w-1.5 h-1.5 rounded-full bg-amber-500" />
            Open
          </span>
        );
      case 'in_progress':
        return (
          <span className="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200">
            <span className="w-1.5 h-1.5 rounded-full bg-blue-500 animate-pulse" />
            In Progress
          </span>
        );
      case 'resolved':
        return (
          <span className="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-[#187A63] border border-emerald-200">
            <CheckCircle2 className="w-3 h-3 text-[#187A63]" />
            Resolved
          </span>
        );
      case 'closed':
        return (
          <span className="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 border border-slate-200">
            <Lock className="w-3 h-3 text-slate-500" />
            Closed
          </span>
        );
      default:
        return (
          <span className="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
            {ticketStatus}
          </span>
        );
    }
  };

  return (
    <AdminLayout currentPath="support">
      <Head title="Support Inbox — Admin" />

      <div className="space-y-6">
        {/* Header */}
        <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
          <div>
            <div className="flex items-center gap-2">
              <span className="p-1.5 rounded-lg bg-emerald-50 text-[#187A63]">
                <LifeBuoy className="w-5 h-5" />
              </span>
              <h1 className="text-2xl font-extrabold text-[#142B4A]">Support Inbox</h1>
            </div>
            <p className="text-xs sm:text-sm text-slate-500 mt-1">
              Review and manage student support requests, program inquiries, and technical tickets.
            </p>
          </div>

          <div className="text-xs text-slate-500 bg-white px-3.5 py-2 rounded-xl border border-slate-200 shadow-xs flex items-center gap-2">
            <Clock className="w-3.5 h-3.5 text-[#187A63]" />
            <span>Target Response Window: <strong>24 Hours</strong></span>
          </div>
        </div>

        {/* Counter Summary Pills */}
        <div className="grid grid-cols-2 sm:grid-cols-5 gap-3">
          <button
            type="button"
            onClick={() => {
              setStatus('');
              applyFilters('', undefined, undefined);
            }}
            className={`p-4 rounded-2xl border text-left transition-all cursor-pointer ${
              status === ''
                ? 'bg-slate-900 text-white border-slate-900 shadow-xs'
                : 'bg-white border-slate-200 hover:border-slate-300 text-slate-700'
            }`}
          >
            <span className="text-xs uppercase font-bold tracking-wider block opacity-70">
              Total Tickets
            </span>
            <span className="text-2xl font-extrabold mt-1 block">
              {counts.all}
            </span>
          </button>

          <button
            type="button"
            onClick={() => {
              setStatus('open');
              applyFilters('open', undefined, undefined);
            }}
            className={`p-4 rounded-2xl border text-left transition-all cursor-pointer ${
              status === 'open'
                ? 'bg-amber-500 text-white border-amber-500 shadow-xs'
                : 'bg-white border-slate-200 hover:border-amber-300 text-slate-700'
            }`}
          >
            <span className="text-xs uppercase font-bold tracking-wider block opacity-70">
              Open
            </span>
            <span className="text-2xl font-extrabold mt-1 block text-amber-600 group-hover:text-amber-700">
              {counts.open}
            </span>
          </button>

          <button
            type="button"
            onClick={() => {
              setStatus('in_progress');
              applyFilters('in_progress', undefined, undefined);
            }}
            className={`p-4 rounded-2xl border text-left transition-all cursor-pointer ${
              status === 'in_progress'
                ? 'bg-blue-600 text-white border-blue-600 shadow-xs'
                : 'bg-white border-slate-200 hover:border-blue-300 text-slate-700'
            }`}
          >
            <span className="text-xs uppercase font-bold tracking-wider block opacity-70">
              In Progress
            </span>
            <span className="text-2xl font-extrabold mt-1 block text-blue-600">
              {counts.in_progress}
            </span>
          </button>

          <button
            type="button"
            onClick={() => {
              setStatus('resolved');
              applyFilters('resolved', undefined, undefined);
            }}
            className={`p-4 rounded-2xl border text-left transition-all cursor-pointer ${
              status === 'resolved'
                ? 'bg-[#187A63] text-white border-[#187A63] shadow-xs'
                : 'bg-white border-slate-200 hover:border-emerald-300 text-slate-700'
            }`}
          >
            <span className="text-xs uppercase font-bold tracking-wider block opacity-70">
              Resolved
            </span>
            <span className="text-2xl font-extrabold mt-1 block text-[#187A63]">
              {counts.resolved}
            </span>
          </button>

          <button
            type="button"
            onClick={() => {
              setStatus('closed');
              applyFilters('closed', undefined, undefined);
            }}
            className={`p-4 rounded-2xl border text-left transition-all cursor-pointer ${
              status === 'closed'
                ? 'bg-slate-600 text-white border-slate-600 shadow-xs'
                : 'bg-white border-slate-200 hover:border-slate-300 text-slate-700'
            }`}
          >
            <span className="text-xs uppercase font-bold tracking-wider block opacity-70">
              Closed
            </span>
            <span className="text-2xl font-extrabold mt-1 block text-slate-600">
              {counts.closed}
            </span>
          </button>
        </div>

        {/* Filter and Search Form */}
        <div className="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200 shadow-xs flex flex-col md:flex-row items-center justify-between gap-4">
          <form onSubmit={handleSearchSubmit} className="relative flex-1 w-full">
            <Search className="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" />
            <input
              type="text"
              value={search}
              onChange={(e) => setSearch(e.target.value)}
              placeholder="Search by subject, student name, or email..."
              className="w-full pl-9 pr-3 py-2 rounded-xl border border-slate-200 text-xs sm:text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#187A63]/30 focus:border-[#187A63]"
            />
          </form>

          <div className="flex flex-wrap items-center gap-2.5 w-full md:w-auto">
            {/* Category Select */}
            <select
              value={category}
              onChange={(e) => {
                setCategory(e.target.value);
                applyFilters(undefined, e.target.value, undefined);
              }}
              className="px-3 py-2 rounded-xl border border-slate-200 text-xs text-slate-700 bg-white focus:outline-none focus:ring-2 focus:ring-[#187A63]/30"
            >
              <option value="">All Categories</option>
              {categories.map((cat) => (
                <option key={cat} value={cat}>
                  {cat}
                </option>
              ))}
            </select>

            {(search || status || category) && (
              <button
                type="button"
                onClick={handleResetFilters}
                className="px-3 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 transition-colors cursor-pointer"
              >
                Reset
              </button>
            )}
          </div>
        </div>

        {/* Tickets Table */}
        <div className="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
          {tickets.data.length > 0 ? (
            <div className="overflow-x-auto">
              <table className="w-full text-left border-collapse">
                <thead>
                  <tr className="border-b border-slate-200 bg-slate-50/75 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                    <th className="py-3.5 px-4 sm:px-6">ID &amp; Subject</th>
                    <th className="py-3.5 px-4">Student</th>
                    <th className="py-3.5 px-4">Category</th>
                    <th className="py-3.5 px-4">Status</th>
                    <th className="py-3.5 px-4">Last Activity</th>
                    <th className="py-3.5 px-4 sm:px-6 text-right">Action</th>
                  </tr>
                </thead>
                <tbody className="divide-y divide-slate-100 text-sm text-slate-700">
                  {tickets.data.map((ticket) => (
                    <tr
                      key={ticket.id}
                      className="hover:bg-slate-50/80 transition-colors group cursor-pointer"
                      onClick={() => router.visit(`/admin/support/${ticket.id}`)}
                    >
                      <td className="py-4 px-4 sm:px-6 max-w-xs">
                        <div className="flex items-center gap-2">
                          <span className="text-xs font-mono font-bold text-slate-400">
                            #{ticket.id}
                          </span>
                          <span className="font-bold text-slate-900 group-hover:text-[#187A63] transition-colors truncate">
                            {ticket.subject}
                          </span>
                        </div>
                        {ticket.latestMessage && (
                          <p className="text-xs text-slate-500 truncate mt-0.5">
                            {ticket.latestMessage.senderRole === 'admin' ? 'Support' : 'Student'}:{' '}
                            {ticket.latestMessage.message}
                          </p>
                        )}
                      </td>

                      <td className="py-4 px-4 whitespace-nowrap">
                        <div className="font-semibold text-slate-800 text-xs sm:text-sm">
                          {ticket.student.name}
                        </div>
                        <div className="text-xs text-slate-400">
                          {ticket.student.email}
                        </div>
                      </td>

                      <td className="py-4 px-4 whitespace-nowrap">
                        <span className="px-2.5 py-1 rounded-md bg-slate-100 text-slate-700 text-xs font-medium">
                          {ticket.category}
                        </span>
                      </td>

                      <td className="py-4 px-4 whitespace-nowrap">
                        {getStatusBadge(ticket.status)}
                      </td>

                      <td className="py-4 px-4 whitespace-nowrap text-xs text-slate-400">
                        {ticket.updatedAt}
                      </td>

                      <td className="py-4 px-4 sm:px-6 text-right whitespace-nowrap">
                        <Link
                          href={`/admin/support/${ticket.id}`}
                          onClick={(e) => e.stopPropagation()}
                          className="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-[#187A63] font-semibold text-xs transition-colors"
                        >
                          <span>Review</span>
                          <ChevronRight className="w-3.5 h-3.5" />
                        </Link>
                      </td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>
          ) : (
            <div className="p-12 text-center space-y-3">
              <div className="w-12 h-12 rounded-xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto">
                <LifeBuoy className="w-6 h-6" />
              </div>
              <h3 className="text-base font-bold text-slate-800">No Support Tickets Found</h3>
              <p className="text-xs text-slate-500 max-w-sm mx-auto">
                No tickets match the selected filters or search terms. Try adjusting your query.
              </p>
            </div>
          )}

          {/* Pagination */}
          {tickets.links && tickets.links.length > 3 && (
            <div className="p-4 border-t border-slate-200 flex items-center justify-between text-xs text-slate-500">
              <span>Showing {tickets.data.length} of {tickets.total} tickets</span>
              <div className="flex items-center gap-1">
                {tickets.links.map((link, idx) => (
                  <button
                    key={idx}
                    disabled={!link.url}
                    onClick={() => link.url && router.visit(link.url)}
                    dangerouslySetInnerHTML={{ __html: link.label }}
                    className={`px-3 py-1.5 rounded-lg font-semibold transition-colors ${
                      link.active
                        ? 'bg-[#187A63] text-white'
                        : 'bg-slate-100 text-slate-700 hover:bg-slate-200 disabled:opacity-40 disabled:cursor-not-allowed'
                    }`}
                  />
                ))}
              </div>
            </div>
          )}
        </div>
      </div>
    </AdminLayout>
  );
};

export default SupportInbox;
