import React from 'react';
import { Link, useForm, Head } from '@inertiajs/react';
import {
  ArrowLeft,
  Send,
  AlertCircle,
  CheckCircle2,
  Lock,
  ShieldCheck,
  Plus,
} from 'lucide-react';

interface SupportMessageItem {
  id: number;
  message: string;
  senderId: number;
  senderName: string;
  senderRole: string;
  createdAt: string;
}

interface SupportShowProps {
  ticket: {
    id: number;
    subject: string;
    category: string;
    status: 'open' | 'in_progress' | 'resolved' | 'closed';
    canReply: boolean;
    createdAt: string;
    updatedAt: string;
    user: {
      id: number;
      name: string;
      email: string;
    };
    messages: SupportMessageItem[];
  };
}

export const SupportShow: React.FC<SupportShowProps> = ({ ticket }) => {
  const { data, setData, post, processing, reset, errors } = useForm({
    message: '',
  });

  const handleReplySubmit = (e: React.FormEvent) => {
    e.preventDefault();
    post(`/support/${ticket.id}/reply`, {
      onSuccess: () => reset('message'),
    });
  };

  const getStatusBadge = (status: string) => {
    switch (status) {
      case 'open':
        return (
          <span className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200/80">
            <span className="w-1.5 h-1.5 rounded-full bg-amber-500" />
            Open
          </span>
        );
      case 'in_progress':
        return (
          <span className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200/80">
            <span className="w-1.5 h-1.5 rounded-full bg-blue-500 animate-pulse" />
            In Progress
          </span>
        );
      case 'resolved':
        return (
          <span className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-[#187A63] border border-emerald-200/80">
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
            {status}
          </span>
        );
    }
  };

  return (
    <>
      <Head title={`Ticket #${ticket.id}: ${ticket.subject}`} />

      <div className="max-w-4xl mx-auto space-y-6 pb-12">
        {/* Navigation Back */}
        <div className="flex items-center justify-between">
          <Link
            href="/support"
            className="inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-slate-500 hover:text-[#187A63] transition-colors"
          >
            <ArrowLeft className="w-4 h-4" />
            <span>Back to All Tickets</span>
          </Link>

          <span className="text-xs font-mono text-slate-400">
            Ticket ID #{ticket.id}
          </span>
        </div>

        {/* Ticket Header Card */}
        <div className="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs space-y-4">
          <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div className="flex items-center gap-2.5 flex-wrap">
              <span className="px-3 py-1 rounded-lg bg-slate-100 text-slate-700 text-xs font-bold uppercase tracking-wider">
                {ticket.category}
              </span>
              {getStatusBadge(ticket.status)}
            </div>
            <div className="text-xs text-slate-400">
              Created {ticket.createdAt} &bull; Updated {ticket.updatedAt}
            </div>
          </div>

          <h1 className="text-xl sm:text-2xl font-extrabold text-[#142B4A] leading-snug">
            {ticket.subject}
          </h1>
        </div>

        {/* Conversation Thread */}
        <div className="space-y-4">
          <h2 className="text-xs font-bold uppercase tracking-wider text-slate-400 px-1">
            Conversation History ({ticket.messages.length})
          </h2>

          <div className="space-y-4">
            {ticket.messages.map((msg) => {
              const isAdmin = msg.senderRole === 'admin';

              return (
                <div
                  key={msg.id}
                  className={`rounded-2xl p-5 sm:p-6 border transition-all ${
                    isAdmin
                      ? 'bg-emerald-50/50 border-emerald-200/80 ml-0 sm:ml-6'
                      : 'bg-white border-slate-200/80 mr-0 sm:mr-6 shadow-xs'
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
                            {isAdmin ? 'InternProven Support Agent' : msg.senderName}
                          </span>
                          {isAdmin && (
                            <span className="px-2 py-0.5 rounded text-[10px] font-bold bg-[#187A63] text-white">
                              Official
                            </span>
                          )}
                        </div>
                        <span className="text-[11px] text-slate-400">
                          {isAdmin ? 'Support Team' : 'Student (You)'}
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

        {/* Reply Section */}
        {ticket.canReply ? (
          <div className="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs space-y-4">
            <h3 className="text-sm font-bold uppercase tracking-wider text-slate-800">
              Add a Reply
            </h3>

            <form onSubmit={handleReplySubmit} className="space-y-4">
              <div>
                <textarea
                  rows={4}
                  value={data.message}
                  onChange={(e) => setData('message', e.target.value)}
                  placeholder="Type your reply here..."
                  maxLength={5000}
                  className="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#187A63]/30 focus:border-[#187A63] resize-y"
                />
                <div className="flex items-center justify-between text-xs text-slate-400 mt-1">
                  <span>Keep responses clear and concise.</span>
                  <span>{data.message.length}/5000</span>
                </div>
                {errors.message && (
                  <p className="text-xs text-rose-500 flex items-center gap-1 mt-1">
                    <AlertCircle className="w-3.5 h-3.5 shrink-0" />
                    <span>{errors.message}</span>
                  </p>
                )}
              </div>

              <div className="flex items-center justify-between">
                <p className="text-xs text-slate-500">
                  Submitting a reply notifies our support queue immediately.
                </p>
                <button
                  type="submit"
                  disabled={processing || !data.message.trim()}
                  className="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#187A63] hover:bg-[#146350] text-white font-semibold text-sm shadow-xs transition-colors cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
                >
                  <Send className="w-4 h-4" />
                  <span>{processing ? 'Sending...' : 'Send Reply'}</span>
                </button>
              </div>
            </form>
          </div>
        ) : (
          /* Closed Notice */
          <div className="bg-slate-50 rounded-3xl p-6 sm:p-8 border border-slate-200 text-center space-y-3">
            <div className="w-12 h-12 rounded-full bg-slate-200 text-slate-600 flex items-center justify-center mx-auto">
              <Lock className="w-6 h-6" />
            </div>
            <div className="space-y-1 max-w-md mx-auto">
              <h3 className="text-base font-bold text-slate-800">
                This Ticket is Closed
              </h3>
              <p className="text-xs sm:text-sm text-slate-500">
                This inquiry has been finalized and closed. If you require further assistance or have another question, please open a new support ticket.
              </p>
            </div>
            <div className="pt-2">
              <Link
                href="/support/create"
                className="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#187A63] hover:bg-[#146350] text-white font-semibold text-xs transition-colors cursor-pointer"
              >
                <Plus className="w-3.5 h-3.5" />
                <span>Create New Ticket</span>
              </Link>
            </div>
          </div>
        )}
      </div>
    </>
  );
};

export default SupportShow;
