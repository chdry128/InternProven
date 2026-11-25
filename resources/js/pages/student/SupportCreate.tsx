import React from 'react';
import { Link, useForm, Head } from '@inertiajs/react';
import {
  ArrowLeft,
  LifeBuoy,
  Send,
  AlertCircle,
  ShieldCheck,
} from 'lucide-react';

interface SupportCreateProps {
  categories?: string[];
}

export const SupportCreate: React.FC<SupportCreateProps> = ({
  categories = [
    'Account & Login',
    'Enrollment',
    'Internship Program & Tasks',
    'Submission & Review',
    'Certificate',
    'Payment & Refund',
    'Other',
  ],
}) => {
  const { data, setData, post, processing, errors } = useForm({
    category: categories[0] || 'Account & Login',
    subject: '',
    message: '',
  });

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    post('/support');
  };

  return (
    <>
      <Head title="Create Support Ticket" />

      <div className="max-w-3xl mx-auto space-y-6 pb-12">
        {/* Back Link */}
        <div>
          <Link
            href="/support"
            className="inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-slate-500 hover:text-[#187A63] transition-colors"
          >
            <ArrowLeft className="w-4 h-4" />
            <span>Back to All Tickets</span>
          </Link>
        </div>

        {/* Card */}
        <div className="bg-white rounded-3xl p-6 sm:p-10 border border-slate-200/80 shadow-xs space-y-8">
          <div className="space-y-1">
            <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 text-[#187A63] border border-emerald-200/60 text-xs font-semibold">
              <LifeBuoy className="w-3.5 h-3.5" />
              <span>New Support Ticket</span>
            </div>
            <h1 className="text-2xl sm:text-3xl font-extrabold text-[#142B4A] tracking-tight">
              Submit a Support Request
            </h1>
            <p className="text-sm text-slate-600">
              Provide specific details about the issue or question you are experiencing so our team can help you efficiently.
            </p>
          </div>

          {/* Form */}
          <form onSubmit={handleSubmit} className="space-y-6">
            {/* Category */}
            <div className="space-y-2">
              <label
                htmlFor="category"
                className="block text-xs font-bold uppercase tracking-wider text-slate-700"
              >
                Category <span className="text-rose-500">*</span>
              </label>
              <select
                id="category"
                value={data.category}
                onChange={(e) => setData('category', e.target.value)}
                className="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm text-slate-800 bg-white focus:outline-none focus:ring-2 focus:ring-[#187A63]/30 focus:border-[#187A63]"
              >
                {categories.map((cat) => (
                  <option key={cat} value={cat}>
                    {cat}
                  </option>
                ))}
              </select>
              {errors.category && (
                <p className="text-xs text-rose-500 flex items-center gap-1 mt-1">
                  <AlertCircle className="w-3.5 h-3.5 shrink-0" />
                  <span>{errors.category}</span>
                </p>
              )}
            </div>

            {/* Subject */}
            <div className="space-y-2">
              <label
                htmlFor="subject"
                className="block text-xs font-bold uppercase tracking-wider text-slate-700"
              >
                Subject <span className="text-rose-500">*</span>
              </label>
              <input
                id="subject"
                type="text"
                value={data.subject}
                onChange={(e) => setData('subject', e.target.value)}
                placeholder="e.g., Question regarding Milestone 2 deliverable format"
                maxLength={200}
                className="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#187A63]/30 focus:border-[#187A63]"
              />
              <div className="flex items-center justify-between text-xs text-slate-400">
                <span>Provide a brief, descriptive summary of the request.</span>
                <span>{data.subject.length}/200</span>
              </div>
              {errors.subject && (
                <p className="text-xs text-rose-500 flex items-center gap-1 mt-1">
                  <AlertCircle className="w-3.5 h-3.5 shrink-0" />
                  <span>{errors.subject}</span>
                </p>
              )}
            </div>

            {/* Message */}
            <div className="space-y-2">
              <label
                htmlFor="message"
                className="block text-xs font-bold uppercase tracking-wider text-slate-700"
              >
                Detailed Message <span className="text-rose-500">*</span>
              </label>
              <textarea
                id="message"
                rows={6}
                value={data.message}
                onChange={(e) => setData('message', e.target.value)}
                placeholder="Describe what you are trying to accomplish, the steps you took, any error messages, or questions you have..."
                maxLength={5000}
                className="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#187A63]/30 focus:border-[#187A63] resize-y"
              />
              <div className="flex items-center justify-between text-xs text-slate-400">
                <span>Be as specific as possible.</span>
                <span>{data.message.length}/5000</span>
              </div>
              {errors.message && (
                <p className="text-xs text-rose-500 flex items-center gap-1 mt-1">
                  <AlertCircle className="w-3.5 h-3.5 shrink-0" />
                  <span>{errors.message}</span>
                </p>
              )}
            </div>

            {/* Security Notice */}
            <div className="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 text-xs text-slate-600 space-y-1">
              <strong className="text-slate-800 flex items-center gap-1.5 font-semibold">
                <ShieldCheck className="w-4 h-4 text-[#187A63]" />
                <span>Security &amp; Privacy Notice</span>
              </strong>
              <p>
                Please do not include passwords or personal payment card numbers in support tickets. For submission questions, you can mention your program name and milestone number.
              </p>
            </div>

            {/* Submit Action */}
            <div className="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
              <Link
                href="/support"
                className="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 font-semibold text-sm transition-colors"
              >
                Cancel
              </Link>
              <button
                type="submit"
                disabled={processing}
                className="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-[#187A63] hover:bg-[#146350] text-white font-semibold text-sm shadow-xs transition-colors cursor-pointer disabled:opacity-60 disabled:cursor-not-allowed"
              >
                <Send className="w-4 h-4" />
                <span>{processing ? 'Submitting...' : 'Submit Ticket'}</span>
              </button>
            </div>
          </form>
        </div>
      </div>
    </>
  );
};

export default SupportCreate;
