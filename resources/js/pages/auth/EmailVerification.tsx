import { navigateTo } from '../../lib/navigation';
import React, { useState, useEffect } from 'react';
import { useForm } from '@inertiajs/react';

interface EmailVerificationProps {
  email?: string;
  status?: string;
  onNavigate?: (path: string) => void;
}

export const EmailVerificationPage: React.FC<EmailVerificationProps> = ({
  email = 'abhay@example.com',
  status,
  onNavigate,
}) => {
  const nav = onNavigate || navigateTo;
  const [secondsLeft, setSecondsLeft] = useState(42);
  const [resendStatus, setResendStatus] = useState<string | null>(null);

  const { post, processing } = useForm({});

  useEffect(() => {
    if (secondsLeft <= 0) return;
    const timer = setInterval(() => {
      setSecondsLeft((prev) => (prev > 0 ? prev - 1 : 0));
    }, 1000);
    return () => clearInterval(timer);
  }, [secondsLeft]);

  const handleResend = () => {
    if (secondsLeft > 0 || processing) return;

    const isInertia = typeof document !== 'undefined' && !!document.getElementById('app')?.hasAttribute('data-page');

    if (isInertia) {
      post('/email/verification-notification', {
        onSuccess: () => {
          setResendStatus('A new verification link has been sent to your email address.');
          setSecondsLeft(60);
        },
      });
    } else {
      setResendStatus('Verification email resent! Please check your spam folder if not received.');
      setSecondsLeft(60);
      setTimeout(() => {
        setResendStatus(null);
      }, 4000);
    }
  };

  return (
    <div className="min-h-screen bg-[#eef0f6] flex flex-col items-center justify-center p-4 antialiased selection:bg-[#1d745d] selection:text-white relative">
      {/* Top demo switcher bar */}
      <div className="fixed top-3 right-3 z-50 flex items-center gap-2 bg-slate-900/90 backdrop-blur-md text-white text-xs px-3.5 py-2 rounded-full shadow-lg border border-white/10">
        <span className="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
        <span className="font-medium text-slate-300">Auth Suite:</span>
        <button
          onClick={() => nav('sign_in')}
          className="text-slate-300 hover:text-white"
        >
          Sign In
        </button>
        <span className="text-slate-600">·</span>
        <button
          onClick={() => nav('registration')}
          className="text-slate-300 hover:text-white"
        >
          Register
        </button>
        <span className="text-slate-600">·</span>
        <button
          onClick={() => nav('dashboard')}
          className="text-emerald-400 hover:text-emerald-300 flex items-center gap-1 font-medium pl-1"
        >
          Enter Student Portal
          <span className="material-symbols-outlined text-[14px]">arrow_forward</span>
        </button>
      </div>

      <main className="w-full max-w-[490px]" data-purpose="verification-wrapper">
        {/* Center white card container */}
        <div
          className="bg-white rounded-2xl border border-gray-100 shadow-[0_4px_25px_-5px_rgba(0,0,0,0.05),0_8px_10px_-6px_rgba(0,0,0,0.02)] px-8 py-12 sm:px-12 sm:py-14 text-center"
          data-purpose="verification-card"
        >
          {/* Icon Header */}
          <div className="flex justify-center mb-6" data-purpose="icon-badge-container">
            <div
              aria-hidden="true"
              className="w-14 h-14 rounded-full bg-[#eaf6f0] flex items-center justify-center text-[#176a52]"
            >
              <svg
                className="w-6 h-6 stroke-[1.8]"
                fill="none"
                stroke="currentColor"
                strokeLinecap="round"
                strokeLinejoin="round"
                viewBox="0 0 24 24"
              >
                <rect height="16" rx="2" width="20" x="2" y="4" />
                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
              </svg>
            </div>
          </div>

          {/* Card Content */}
          <h1 className="text-[1.75rem] font-bold text-gray-900 tracking-tight mb-3">
            Check your email
          </h1>
          <p className="text-sm leading-relaxed text-slate-500 max-w-[340px] mx-auto mb-8 font-normal">
            We sent a verification link to{' '}
            <span className="text-slate-700 font-medium">{email}</span>.
            <br className="hidden sm:inline" /> Click the link to activate your account.
          </p>

          {/* Server flash status */}
          {status === 'verification-link-sent' && (
            <div className="mb-4 p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium flex items-center justify-center gap-2">
              <span className="material-symbols-outlined text-[16px]">check_circle</span>
              A fresh verification link has been sent to your email address.
            </div>
          )}

          {resendStatus && (
            <div className="mb-4 p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium flex items-center justify-center gap-2">
              <span className="material-symbols-outlined text-[16px]">check_circle</span>
              {resendStatus}
            </div>
          )}

          {/* Action Buttons */}
          <div className="space-y-3.5" data-purpose="action-buttons-group">
            <a
              className="w-full inline-flex items-center justify-center py-3.5 px-6 rounded-lg bg-[#1a745c] hover:bg-[#155e4b] text-white font-medium text-[0.95rem] transition-colors duration-150 focus:outline-none focus:ring-2 focus:ring-[#1a745c] focus:ring-offset-2 shadow-sm"
              data-purpose="open-email-button"
              href={`mailto:${email}`}
            >
              Open email app
            </a>

            <button
              className={`w-full inline-flex items-center justify-center py-3.5 px-6 rounded-lg border border-slate-200 text-slate-800 font-medium text-[0.95rem] transition-colors duration-150 focus:outline-none focus:ring-2 focus:ring-slate-300 focus:ring-offset-1 ${
                secondsLeft > 0 || processing ? 'bg-slate-50 cursor-not-allowed opacity-80' : 'bg-white hover:bg-slate-50 cursor-pointer'
              }`}
              data-purpose="resend-link-button"
              type="button"
              disabled={secondsLeft > 0 || processing}
              onClick={handleResend}
            >
              {processing
                ? 'Sending fresh link...'
                : secondsLeft > 0
                ? `Resend link (0:${secondsLeft < 10 ? '0' : ''}${secondsLeft})`
                : 'Resend link now'}
            </button>
          </div>

          {/* Return Navigation */}
          <div className="mt-7 flex flex-col items-center gap-2">
            <button
              onClick={() => nav('sign_in')}
              className="inline-block text-sm font-medium text-[#1c735b] hover:text-[#135442] hover:underline focus:outline-none transition-colors"
              data-purpose="back-to-signin-link"
            >
              Back to sign in
            </button>

            {/* Quick simulator helper */}
            <button
              onClick={() => nav('dashboard')}
              className="mt-3 text-xs text-slate-400 hover:text-slate-600 underline flex items-center gap-1"
            >
              <span className="material-symbols-outlined text-[14px]">verified</span>
              Simulate link clicked & enter portal
            </button>
          </div>
        </div>
      </main>
    </div>
  );
};

export default EmailVerificationPage;
