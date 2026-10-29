import { navigateTo } from '../../lib/navigation';
import React, { useState } from 'react';
import { useForm } from '@inertiajs/react';

interface PasswordResetRequestProps {
  status?: string;
  onNavigate?: (path: string) => void;
}

export const PasswordResetRequestPage: React.FC<PasswordResetRequestProps> = ({
  status,
  onNavigate,
}) => {
  const nav = onNavigate || navigateTo;
  const [isSimulating, setIsSimulating] = useState(false);
  const [isSent, setIsSent] = useState(false);

  const { data, setData, post, processing, errors } = useForm({
    email: '',
  });

  const isSubmitting = processing || isSimulating;

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    const isInertia = typeof document !== 'undefined' && !!document.getElementById('app')?.hasAttribute('data-page');

    if (isInertia) {
      post('/forgot-password', {
        onSuccess: () => setIsSent(true),
      });
    } else {
      setIsSimulating(true);
      setTimeout(() => {
        setIsSimulating(false);
        setIsSent(true);
      }, 600);
    }
  };

  const showSuccess = isSent || Boolean(status);

  return (
    <div className="min-h-screen bg-[#F8F9FB] flex flex-col items-center justify-center p-4 antialiased text-gray-900 relative">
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
          onClick={() => nav('password_reset_confirmation')}
          className="text-slate-300 hover:text-white"
        >
          Reset Confirm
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

      <main className="w-full flex items-center justify-center">
        {/* Reset Password Card */}
        <div
          className="w-full max-w-[460px] bg-white rounded-2xl shadow-[0_4px_25px_-5px_rgba(0,0,0,0.05),0_8px_10px_-6px_rgba(0,0,0,0.01)] border border-gray-100 p-8 sm:p-10"
          data-purpose="password-reset-card"
        >
          {/* Icon Container */}
          <div
            className="w-11 h-11 rounded-xl bg-[#EBF3FE] flex items-center justify-center mb-6"
            data-purpose="icon-container"
          >
            {/* Key Icon */}
            <svg
              className="w-5 h-5 text-gray-900"
              fill="none"
              stroke="currentColor"
              strokeLinecap="round"
              strokeLinejoin="round"
              strokeWidth="2.2"
              viewBox="0 0 24 24"
            >
              <path d="m15.5 8.5 2 2" />
              <path d="m17.5 6.5 2 2" />
              <path d="M7 14.5a4.5 4.5 0 1 0 0-9 4.5 4.5 0 0 0 0 9Z" />
              <path d="m10.2 11.3 7.8 7.7a1.5 1.5 0 0 0 2.1 0l1.4-1.4a1.5 1.5 0 0 0 0-2.1l-7.8-7.8" />
            </svg>
          </div>

          {/* Header Content */}
          <div className="mb-7">
            <h1 className="text-2xl font-bold tracking-tight text-gray-950 mb-2">
              Reset your password
            </h1>
            <p className="text-[14px] text-gray-500 leading-normal">
              Enter your account email and we will send a reset link.
            </p>
          </div>

          {showSuccess ? (
            <div className="space-y-5">
              <div className="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-sm">
                <div className="flex items-center gap-2 font-semibold mb-1">
                  <span className="material-symbols-outlined text-[20px] text-emerald-600">
                    mark_email_read
                  </span>
                  Reset link sent
                </div>
                <p className="text-emerald-700 text-xs">
                  {status || `We have sent instructions to ${data.email || 'your email'}. Please check your inbox and follow the link to create a new password.`}
                </p>
              </div>

              {/* Demo shortcut to next step */}
              <button
                type="button"
                onClick={() => nav('password_reset_confirmation')}
                className="w-full py-3 px-4 rounded-lg bg-[#1A7A61] hover:bg-[#14634E] text-white font-medium text-[14px] transition-colors shadow-sm flex items-center justify-center gap-2"
              >
                <span>Continue to Set New Password</span>
                <span className="material-symbols-outlined text-[16px]">arrow_forward</span>
              </button>

              <div className="text-center pt-2">
                <button
                  type="button"
                  onClick={() => setIsSent(false)}
                  className="text-xs text-slate-500 hover:text-slate-800 underline"
                >
                  Enter a different email
                </button>
              </div>
            </div>
          ) : (
            /* Password Reset Form */
            <form className="space-y-6" onSubmit={handleSubmit}>
              {/* Email Input Field */}
              <div>
                <label className="block text-[13px] font-semibold text-gray-900 mb-2" htmlFor="email">
                  Email
                </label>
                <div className="relative">
                  <input
                    className={`w-full px-4 py-3 rounded-lg bg-[#F4F6F9] border text-[14px] text-gray-900 placeholder-gray-400 focus:bg-white transition-all outline-none ${
                      errors.email
                        ? 'border-red-400 focus:ring-2 focus:ring-red-400'
                        : 'border-transparent focus:ring-2 focus:ring-[#1A7A61]'
                    }`}
                    id="email"
                    name="email"
                    placeholder="you@example.com"
                    required
                    type="email"
                    value={data.email}
                    onChange={(e) => setData('email', e.target.value)}
                  />
                </div>
                {errors.email && (
                  <p className="text-red-500 text-xs mt-1 font-medium">{errors.email}</p>
                )}
              </div>

              {/* Submit Button */}
              <div>
                <button
                  className="w-full py-3 px-4 rounded-lg bg-[#1A7A61] hover:bg-[#14634E] text-white font-medium text-[14px] transition-colors duration-150 focus:outline-none focus:ring-2 focus:ring-[#1A7A61] focus:ring-offset-2 cursor-pointer shadow-sm flex items-center justify-center gap-2 disabled:opacity-75 disabled:cursor-not-allowed"
                  type="submit"
                  disabled={isSubmitting}
                >
                  {isSubmitting ? (
                    <>
                      <span className="material-symbols-outlined animate-spin text-[16px]">progress_activity</span>
                      Sending reset link...
                    </>
                  ) : (
                    'Send reset link'
                  )}
                </button>
              </div>

              {/* Back to Sign In Link */}
              <div className="text-center pt-1">
                <button
                  type="button"
                  onClick={() => nav('sign_in')}
                  className="text-[13px] font-medium text-[#1A7A61] hover:text-[#14634E] hover:underline transition-colors"
                >
                  Back to sign in
                </button>
              </div>
            </form>
          )}
        </div>
      </main>
    </div>
  );
};

export default PasswordResetRequestPage;
