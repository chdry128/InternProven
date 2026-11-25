import React, { useState } from 'react';
import { Link, Head } from '@inertiajs/react';
import {
  LifeBuoy,
  Plus,
  Clock,
  CheckCircle2,
  HelpCircle,
  ChevronRight,
  Search,
} from 'lucide-react';

export interface TicketSummary {
  id: number;
  subject: string;
  category: string;
  status: 'open' | 'in_progress' | 'resolved' | 'closed';
  canReply: boolean;
  createdAt: string;
  updatedAt: string;
  latestMessage?: {
    message: string;
    senderName: string;
    senderRole: string;
    createdAt: string;
  } | null;
}

interface SupportIndexProps {
  tickets?: TicketSummary[];
  categories?: string[];
}

export const SupportIndex: React.FC<SupportIndexProps> = ({
  tickets = [],
  categories: _categories = [],
}) => {
  const [selectedStatus, setSelectedStatus] = useState<string>('all');
  const [searchQuery, setSearchQuery] = useState<string>('');

  const filteredTickets = tickets.filter((ticket) => {
    const matchesStatus =
      selectedStatus === 'all' || ticket.status === selectedStatus;
    const matchesSearch =
      searchQuery === '' ||
      ticket.subject.toLowerCase().includes(searchQuery.toLowerCase()) ||
      ticket.category.toLowerCase().includes(searchQuery.toLowerCase()) ||
      String(ticket.id).includes(searchQuery);
    return matchesStatus && matchesSearch;
  });

  const getStatusBadge = (status: string) => {
    switch (status) {
      case 'open':
        return (
          <span className="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200/80">
            <span className="w-1.5 h-1.5 rounded-full bg-amber-500" />
            Open
          </span>
        );
      case 'in_progress':
        return (
          <span className="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200/80">
            <span className="w-1.5 h-1.5 rounded-full bg-blue-500 animate-pulse" />
            In Progress
          </span>
        );
      case 'resolved':
        return (
          <span className="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-[#187A63] border border-emerald-200/80">
            <CheckCircle2 className="w-3 h-3 text-[#187A63]" />
            Resolved
          </span>
        );
      case 'closed':
        return (
          <span className="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 border border-slate-200">
            Closed
          </span>
        );
      default:
        return (
          <span className="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
            {status}
          </span>
        );
    }
  };

  return (
    <>
      <Head title="Support & Helpdesk" />

      <div className="max-w-6xl mx-auto space-y-6 pb-12">
        {/* Header Section */}
        <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs">
          <div className="space-y-1">
            <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 text-[#187A63] border border-emerald-200/60 text-xs font-semibold">
              <LifeBuoy className="w-3.5 h-3.5" />
              <span>Student Support Center</span>
            </div>
            <h1 className="text-2xl sm:text-3xl font-extrabold text-[#142B4A] tracking-tight">
              Support & Helpdesk
            </h1>
            <p className="text-sm text-slate-600 max-w-xl">
              Submit support tickets, get assistance with assignments or certificates, and communicate directly with the InternProven support team.
            </p>
          </div>

          <div className="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 shrink-0">
            <Link
              href="/support/create"
              className="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-[#187A63] hover:bg-[#146350] text-white font-semibold text-sm shadow-xs transition-colors cursor-pointer"
            >
              <Plus className="w-4 h-4" />
              <span>Create Support Ticket</span>
            </Link>
          </div>
        </div>

        {/* Support Target & Help Resources Banner */}
        <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
          <div className="md:col-span-2 bg-gradient-to-r from-emerald-50/90 to-teal-50/60 rounded-2xl p-5 border border-emerald-200/80 flex items-start gap-4">
            <div className="w-10 h-10 rounded-xl bg-[#187A63] text-white flex items-center justify-center shrink-0 mt-0.5">
              <Clock className="w-5 h-5" />
            </div>
            <div className="space-y-1">
              <h2 className="text-sm font-bold text-[#142B4A]">
                Support Response Target
              </h2>
              <p className="text-xs sm:text-sm text-slate-700 leading-relaxed">
                We aim to respond to support enquiries within 24 hours. When tickets receive an evaluator or agent response, you will be notified via email and in your portal.
              </p>
            </div>
          </div>

          <div className="bg-white rounded-2xl p-5 border border-slate-200/80 flex items-start gap-3.5 shadow-xs">
            <div className="w-10 h-10 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center shrink-0 mt-0.5">
              <HelpCircle className="w-5 h-5" />
            </div>
            <div className="space-y-1">
              <h2 className="text-sm font-bold text-[#142B4A]">
                Common Questions?
              </h2>
              <p className="text-xs text-slate-600">
                Check our public knowledge base for quick answers about tasks, rubrics, and certificates.
              </p>
              <a
                href="/help"
                target="_blank"
                rel="noreferrer"
                className="inline-flex items-center gap-1 text-xs font-semibold text-[#187A63] hover:underline pt-0.5"
              >
                <span>Visit Help & FAQs</span>
                <ChevronRight className="w-3 h-3" />
              </a>
            </div>
          </div>
        </div>

        {/* Filter and Search Bar */}
        <div className="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/80 shadow-xs flex flex-col sm:flex-row items-center justify-between gap-4">
          {/* Status Tabs */}
          <div className="flex items-center gap-1.5 overflow-x-auto w-full sm:w-auto pb-1 sm:pb-0">
            {['all', 'open', 'in_progress', 'resolved', 'closed'].map((status) => (
              <button
                key={status}
                type="button"
                onClick={() => setSelectedStatus(status)}
                className={`px-3.5 py-1.5 rounded-xl text-xs font-semibold capitalize transition-all cursor-pointer whitespace-nowrap ${
                  selectedStatus === status
                    ? 'bg-[#187A63] text-white shadow-xs'
                    : 'bg-slate-100 text-slate-600 hover:bg-slate-200'
                }`}
              >
                {status.replace('_', ' ')}
                <span className="ml-1.5 opacity-70">
                  (
                  {status === 'all'
                    ? tickets.length
                    : tickets.filter((t) => t.status === status).length}
                  )
                </span>
              </button>
            ))}
          </div>

          {/* Search Input */}
          <div className="relative w-full sm:w-64">
            <Search className="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" />
            <input
              type="text"
              value={searchQuery}
              onChange={(e) => setSearchQuery(e.target.value)}
              placeholder="Search tickets by subject..."
              className="w-full pl-9 pr-3 py-1.5 rounded-xl border border-slate-200 text-xs sm:text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#187A63]/30 focus:border-[#187A63]"
            />
          </div>
        </div>

        {/* Tickets List */}
        {filteredTickets.length > 0 ? (
          <div className="space-y-3">
            {filteredTickets.map((ticket) => (
              <Link
                key={ticket.id}
                href={`/support/${ticket.id}`}
                className="block bg-white rounded-2xl p-5 sm:p-6 border border-slate-200/80 shadow-xs hover:border-[#187A63]/40 hover:shadow-sm transition-all group"
              >
                <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                  <div className="space-y-1.5 min-w-0">
                    <div className="flex items-center gap-2.5 flex-wrap">
                      <span className="text-xs font-mono font-bold text-slate-400">
                        #{ticket.id}
                      </span>
                      <span className="px-2.5 py-0.5 rounded-md bg-slate-100 text-slate-600 text-xs font-medium">
                        {ticket.category}
                      </span>
                      {getStatusBadge(ticket.status)}
                    </div>

                    <h3 className="text-base font-bold text-[#142B4A] group-hover:text-[#187A63] transition-colors truncate">
                      {ticket.subject}
                    </h3>

                    {ticket.latestMessage && (
                      <p className="text-xs sm:text-sm text-slate-600 line-clamp-1">
                        <strong className="text-slate-800">
                          {ticket.latestMessage.senderRole === 'admin'
                            ? 'Support Desk'
                            : 'You'}
                          :
                        </strong>{' '}
                        {ticket.latestMessage.message}
                      </p>
                    )}
                  </div>

                  <div className="flex items-center gap-4 sm:flex-col sm:items-end sm:gap-1 text-xs text-slate-400 shrink-0">
                    <span>Updated {ticket.updatedAt}</span>
                    <span className="inline-flex items-center gap-1 text-[#187A63] font-semibold opacity-0 group-hover:opacity-100 transition-opacity">
                      <span>View Ticket</span>
                      <ChevronRight className="w-3.5 h-3.5" />
                    </span>
                  </div>
                </div>
              </Link>
            ))}
          </div>
        ) : (
          /* Empty State */
          <div className="bg-white rounded-3xl p-10 sm:p-14 text-center border border-slate-200/80 shadow-xs space-y-4">
            <div className="w-16 h-16 rounded-2xl bg-emerald-50 text-[#187A63] flex items-center justify-center mx-auto">
              <LifeBuoy className="w-8 h-8" />
            </div>
            <div className="space-y-1 max-w-md mx-auto">
              <h3 className="text-lg font-bold text-[#142B4A]">
                {searchQuery || selectedStatus !== 'all'
                  ? 'No matching tickets found'
                  : 'No Support Tickets Yet'}
              </h3>
              <p className="text-xs sm:text-sm text-slate-500">
                {searchQuery || selectedStatus !== 'all'
                  ? 'Try clearing your search query or switching your status filter.'
                  : 'Have a question about your internship program, tasks, or certification? Submit a ticket and our support team will assist you.'}
              </p>
            </div>
            <div>
              {searchQuery || selectedStatus !== 'all' ? (
                <button
                  type="button"
                  onClick={() => {
                    setSelectedStatus('all');
                    setSearchQuery('');
                  }}
                  className="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs transition-colors cursor-pointer"
                >
                  Clear Filters
                </button>
              ) : (
                <Link
                  href="/support/create"
                  className="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#187A63] hover:bg-[#146350] text-white font-semibold text-sm shadow-xs transition-colors cursor-pointer"
                >
                  <Plus className="w-4 h-4" />
                  <span>Create Your First Ticket</span>
                </Link>
              )}
            </div>
          </div>
        )}
      </div>
    </>
  );
};

export default SupportIndex;
