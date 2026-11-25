import React, { useState } from 'react';
import { Link, useForm, router, Head } from '@inertiajs/react';
import {
  ArrowLeft,
  Send,
  ShieldCheck,
  CheckCircle2,
  Lock,
  Mail,
  Building,
  GraduationCap,
  AlertCircle,
} from 'lucide-react';
import { AdminLayout } from '../../layouts/admin-layout';

interface SupportMessageItem {
  id: number;
  message: string;
  senderId: number;
  senderName: string;
  senderRole: string;
  createdAt: string;
}

interface SupportTicketDetailProps {
  ticket: {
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
      degree?: string;
    };
    messages: SupportMessageItem[];
  };
  statuses?: string[];
  categories?: string[];
}

export const SupportTicketDetail: React.FC<SupportTicketDetailProps> = ({
  ticket,
  statuses = ['open', 'in_progress', 'resolved', 'closed'],
}) => {
  const { data, setData, post, processing, reset, errors } = useForm({
    message: '',
    status: ticket.status,
  });

  const [statusUpdating, setStatusUpdating] = useState(false);

  const handleReplySubmit = (e: React.FormEvent) => {
    e.preventDefault();
    post(`/admin/support/${ticket.id}/reply`, {
      onSuccess: () => reset('message'),
    });
  };

  const handleStatusChange = (newStatus: string) => {
    setStatusUpdating(true);
    router.patch(
      `/admin/support/${ticket.id}/status`,
      { status: newStatus },
      {
        onFinish: () => setStatusUpdating(false),
      }
    );
  };

  const getStatusBadge = (ticketStatus: string) => {
    switch (ticketStatus) {
      case 'open':
        return (
          <span className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
            <span className="w-1.5 h-1.5 rounded-full bg-amber-500" />
            Open
          </span>
        );
      case 'in_progress':
        return (
          <span className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200">
            <span className="w-1.5 h-1.5 rounded-full bg-blue-500 animate-pulse" />
            In Progress
          </span>
        );
      case 'resolved':
        return (
          <span className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-[#187A63] border border-emerald-200">
            <CheckCircle2 className="w-3.5 h-3.5 text-[#187A63]" />
            Resolved
          </span>
        );
      case 'closed':
        return (
          <span className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 border border-slate-200">
            <Lock className="w-3 h-3 text-slate-500" />
            Closed
          </span>
        );
      default:
        return (
          <span className="px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
            {ticketStatus}
          </span>
        );
    }
  };

  return (
    <AdminLayout currentPath="support">
      <Head title={`Ticket #${ticket.id} Review — Admin`} />

      <div className="space-y-6 pb-12 max-w-6xl mx-auto">
        {/* Navigation & Status Header */}
        <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
          <Link
            href="/admin/support"
            className="inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-slate-500 hover:text-[#187A63] transition-colors"
          >
            <ArrowLeft className="w-4 h-4" />
            <span>Back to Support Inbox</span>
          </Link>

          {/* Quick Status Action Controls */}
          <div className="flex items-center gap-2 flex-wrap">
            <span className="text-xs font-bold uppercase tracking-wider text-slate-400 mr-1">
              Status:
            </span>
            {statuses.map((st) => (
              <button
                key={st}
                type="button"
                disabled={statusUpdating}
                onClick={() => handleStatusChange(st)}
                className={`px-3 py-1.5 rounded-xl text-xs font-semibold capitalize transition-all cursor-pointer disabled:opacity-60 ${
                  ticket.status === st
                    ? 'bg-slate-900 text-white shadow-xs'
                    : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50'
                }`}
              >
                {st.replace('_', ' ')}
              </button>
            ))}
          </div>
        </div>

        {/* Grid: Student Info Sidebar & Ticket Conversation */}
        <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
          {/* Col 1: Student Information Card */}
          <div className="lg:col-span-1 space-y-4">
            <div className="bg-white rounded-2xl p-6 border border-slate-200 shadow-xs space-y-4 sticky top-6">
              <div className="space-y-1">
                <span className="text-[11px] font-bold uppercase tracking-wider text-slate-400 block">
                  Student Profile
                </span>
                <h3 className="text-lg font-bold text-[#142B4A]">
                  {ticket.student.name}
                </h3>
              </div>

              <div className="space-y-3 pt-3 border-t border-slate-100 text-xs sm:text-sm text-slate-600">
                <div className="flex items-start gap-2.5">
                  <Mail className="w-4 h-4 text-slate-400 shrink-0 mt-0.5" />
                  <span className="break-all">{ticket.student.email}</span>
                </div>

                {ticket.student.institution && (
                  <div className="flex items-start gap-2.5">
                    <Building className="w-4 h-4 text-slate-400 shrink-0 mt-0.5" />
                    <span>{ticket.student.institution}</span>
                  </div>
                )}

                {ticket.student.degree && (
                  <div className="flex items-start gap-2.5">
                    <GraduationCap className="w-4 h-4 text-slate-400 shrink-0 mt-0.5" />
                    <span>{ticket.student.degree}</span>
                  </div>
                )}
              </div>

              <div className="pt-3 border-t border-slate-100 space-y-1 text-xs text-slate-400">
                <div>Ticket ID: #{ticket.id}</div>
                <div>Submitted: {ticket.createdAt}</div>
                <div>Last Updated: {ticket.updatedAt}</div>
              </div>
            </div>
          </div>

          {/* Col 2 & 3: Ticket Thread & Reply Composer */}
          <div className="lg:col-span-2 space-y-6">
            {/* Ticket Subject Card */}
            <div className="bg-white rounded-2xl p-6 sm:p-7 border border-slate-200 shadow-xs space-y-3">
              <div className="flex items-center justify-between gap-3 flex-wrap">
                <span className="px-3 py-1 rounded-lg bg-slate-100 text-slate-700 text-xs font-bold uppercase tracking-wider">
                  {ticket.category}
                </span>
                {getStatusBadge(ticket.status)}
              </div>

              <h2 className="text-xl sm:text-2xl font-extrabold text-[#142B4A]">
                {ticket.subject}
              </h2>
            </div>

            {/* Conversation Messages */}
            <div className="space-y-4">
              <h3 className="text-xs font-bold uppercase tracking-wider text-slate-400 px-1">
                Conversation Thread ({ticket.messages.length})
              </h3>

              <div className="space-y-4">
                {ticket.messages.map((msg) => {
                  const isAdmin = msg.senderRole === 'admin';

                  return (
                    <div
                      key={msg.id}
                      className={`rounded-2xl p-5 sm:p-6 border transition-all ${
                        isAdmin
                          ? 'bg-emerald-50/60 border-emerald-200/80'
                          : 'bg-white border-slate-200 shadow-xs'
                      }`}
                    >
                      <div className="flex items-center justify-between gap-3 pb-3 border-b border-slate-100 mb-3">
                        <div className="flex items-center gap-2.5">
                          <div
                            className={`w-8 h-8 rounded-full flex items-center justify-center font-bold text-xs shrink-0 ${
                              isAdmin
                                ? 'bg-[#187A63] text-white shadow-xs'
                                : 'bg-slate-200 text-slate-700'
                            }`}
                          >
                            {isAdmin ? (
                              <ShieldCheck className="w-4 h-4" />
                            ) : (
                              msg.senderName.slice(0, 2).toUpperCase()
                            )}
                          </div>
                          <div>
                            <div className="flex items-center gap-2">
                              <span className="font-bold text-sm text-[#142B4A]">
                                {msg.senderName}
                              </span>
                              {isAdmin && (
                                <span className="px-2 py-0.5 rounded text-[10px] font-bold bg-[#187A63] text-white">
                                  Support Agent
                                </span>
                              )}
                            </div>
                            <span className="text-[11px] text-slate-400">
                              {isAdmin ? 'InternProven Staff' : 'Student Participant'}
                            </span>
                          </div>
                        </div>

                        <span className="text-xs text-slate-400">
                          {msg.createdAt}
                        </span>
                      </div>

                      <div className="text-sm text-slate-700 leading-relaxed whitespace-pre-wrap">
                        {msg.message}
                      </div>
                    </div>
                  );
                })}
              </div>
            </div>

            {/* Admin Reply Composer */}
            <div className="bg-white rounded-2xl p-6 sm:p-7 border border-slate-200 shadow-xs space-y-4">
              <div className="flex items-center justify-between">
                <h3 className="text-sm font-bold uppercase tracking-wider text-slate-900">
                  Compose Support Response
                </h3>
                <span className="text-xs text-slate-400">
                  Posting a reply sends an automated notification email to {ticket.student.email}
                </span>
              </div>

              <form onSubmit={handleReplySubmit} className="space-y-4">
                <div>
                  <textarea
                    rows={5}
                    value={data.message}
                    onChange={(e) => setData('message', e.target.value)}
                    placeholder="Provide a clear, professional answer or guidance for the student..."
                    maxLength={5000}
                    className="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#187A63]/30 focus:border-[#187A63] resize-y"
                  />
                  <div className="flex items-center justify-between text-xs text-slate-400 mt-1">
                    <span>Markdown formatting supported.</span>
                    <span>{data.message.length}/5000</span>
                  </div>
                  {errors.message && (
                    <p className="text-xs text-rose-500 flex items-center gap-1 mt-1">
                      <AlertCircle className="w-3.5 h-3.5 shrink-0" />
                      <span>{errors.message}</span>
                    </p>
                  )}
                </div>

                <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-2">
                  <div className="flex items-center gap-2">
                    <label htmlFor="update_status" className="text-xs font-semibold text-slate-600">
                      Set ticket status to:
                    </label>
                    <select
                      id="update_status"
                      value={data.status}
                      onChange={(e) => setData('status', e.target.value as any)}
                      className="px-3 py-1.5 rounded-xl border border-slate-200 text-xs font-medium text-slate-800 bg-white"
                    >
                      <option value="in_progress">In Progress</option>
                      <option value="resolved">Resolved</option>
                      <option value="closed">Closed</option>
                      <option value="open">Open</option>
                    </select>
                  </div>

                  <button
                    type="submit"
                    disabled={processing || !data.message.trim()}
                    className="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-[#187A63] hover:bg-[#146350] text-white font-semibold text-sm shadow-xs transition-colors cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
                  >
                    <Send className="w-4 h-4" />
                    <span>{processing ? 'Sending...' : 'Send Response & Update'}</span>
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </AdminLayout>
  );
};

export default SupportTicketDetail;
