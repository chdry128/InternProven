import { navigateTo } from '../../lib/navigation';
import React, { useState } from 'react';

interface PasswordResetConfirmationProps {
  onNavigate?: (path: string) => void;
}

export const PasswordResetConfirmationPage: React.FC<PasswordResetConfirmationProps> = ({
  onNavigate,
}) => {
  const nav = onNavigate || navigateTo;
  const [newPassword, setNewPassword] = useState('');
  const [confirmPassword, setConfirmPassword] = useState('');
  const [isSubmitting, setIsSubmitting] = useState(false);
  const [isSuccess, setIsSuccess] = useState(false);
  const [error, setError] = useState<string | null>(null);

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    if (newPassword && confirmPassword && newPassword !== confirmPassword) {
      setError('Passwords do not match.');
      return;
    }
    setError(null);
    setIsSubmitting(true);

    setTimeout(() => {
      setIsSubmitting(false);
      setIsSuccess(true);
    }, 600);
  };

  return (
    <div className="min-h-screen bg-[#f1f3f7] flex flex-col items-center justify-center p-4 antialiased text-gray-900 relative">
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
          onClick={() => nav('password_reset_request')}
          className="text-slate-300 hover:text-white"
        >
          Reset Request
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
        {/* Password Reset Card */}
        <div
          className="w-full max-w-[440px] bg-white rounded-2xl shadow-[0_4px_25px_-4px_rgba(0,0,0,0.05),0_1px_3px_rgba(0,0,0,0.02)] p-8 sm:p-10 border border-gray-100"
          data-purpose="password-reset-modal"
        >
          {/* Icon Container */}
          <div
            className="w-11 h-11 rounded-full bg-[#E5F5EE] flex items-center justify-center mb-6"
            data-purpose="status-icon"
          >
            {/* Green Checkmark SVG Icon */}
            <svg
              className="w-5 h-5 text-[#1B735A]"
              fill="none"
              stroke="currentColor"
              strokeLinecap="round"
              strokeLinejoin="round"
              strokeWidth="2.2"
              viewBox="0 0 24 24"
            >
              <path d="M5 13l4 4L19 7" />
            </svg>
          </div>

          {/* Header Section */}
          <header className="mb-7">
            <h1 className="text-2xl font-bold tracking-tight text-gray-950 mb-1.5">
              Set a new password
            </h1>
            <p className="text-sm text-gray-500 leading-normal">
              Choose a strong password you have not used before.
            </p>
          </header>

          {isSuccess ? (
            <div className="space-y-5">
              <div className="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-sm">
                <div className="flex items-center gap-2 font-semibold mb-1">
                  <span className="material-symbols-outlined text-[20px] text-emerald-600">
                    check_circle
                  </span>
                  Password updated successfully
                </div>
                <p className="text-emerald-700 text-xs">
                  Your password has been changed. You can now sign in using your new credentials.
                </p>
              </div>

              <button
                type="button"
                onClick={() => nav('sign_in')}
                className="w-full bg-[#1B735A] hover:bg-[#16604B] text-white font-semibold py-3.5 px-4 rounded-lg text-sm transition-colors shadow-sm flex items-center justify-center gap-2"
              >
                <span>Sign in with new password</span>
                <span className="material-symbols-outlined text-[16px]">arrow_forward</span>
              </button>
            </div>
          ) : (
            /* Password Reset Form */
            <form className="space-y-5" data-purpose="password-form" onSubmit={handleSubmit}>
              {error && (
                <div className="p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-xs font-medium flex items-center gap-2">
                  <span className="material-symbols-outlined text-[16px]">error</span>
                  {error}
                </div>
              )}

              {/* New Password Field */}
              <div>
                <label className="block text-xs font-semibold text-gray-800 mb-2" htmlFor="new-password">
                  New password
                </label>
                <input
                  className="w-full px-4 py-3 bg-[#F4F5F9] border-0 rounded-lg text-sm text-gray-800 tracking-wider placeholder-gray-400 focus:bg-white focus:ring-2 focus:ring-[#1B735A] focus:outline-none transition-all duration-150"
                  id="new-password"
                  name="new-password"
                  placeholder="••••••••••"
                  required
                  type="password"
                  value={newPassword}
                  onChange={(e) => setNewPassword(e.target.value)}
                />
              </div>

              {/* Confirm New Password Field */}
              <div>
                <label
                  className="block text-xs font-semibold text-gray-800 mb-2"
                  htmlFor="confirm-password"
                >
                  Confirm new password
                </label>
                <input
                  className="w-full px-4 py-3 bg-[#F4F5F9] border-0 rounded-lg text-sm text-gray-800 tracking-wider placeholder-gray-400 focus:bg-white focus:ring-2 focus:ring-[#1B735A] focus:outline-none transition-all duration-150"
                  id="confirm-password"
                  name="confirm-password"
                  placeholder="••••••••••"
                  required
                  type="password"
                  value={confirmPassword}
                  onChange={(e) => setConfirmPassword(e.target.value)}
                />
              </div>

              {/* Submit Button */}
              <div className="pt-2">
                <button
                  className="w-full bg-[#1B735A] hover:bg-[#16604B] active:bg-[#124f3e] text-white font-semibold py-3.5 px-4 rounded-lg text-sm transition-colors duration-150 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#1B735A] flex items-center justify-center gap-2"
                  data-purpose="submit-button"
                  type="submit"
                  disabled={isSubmitting}
                >
                  {isSubmitting ? (
                    <>
                      <span className="material-symbols-outlined animate-spin text-[16px]">progress_activity</span>
                      Updating password...
                    </>
                  ) : (
                    'Update password'
                  )}
                </button>
              </div>

              <div className="text-center pt-1">
                <button
                  type="button"
                  onClick={() => nav('sign_in')}
                  className="text-xs text-slate-500 hover:text-slate-800 hover:underline"
                >
                  Cancel and back to sign in
                </button>
              </div>
            </form>
          )}
        </div>
      </main>
    </div>
  );
};

export default PasswordResetConfirmationPage;


