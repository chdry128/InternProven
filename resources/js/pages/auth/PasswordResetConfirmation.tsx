import { navigateTo } from '../../lib/navigation';
import React, { useState } from 'react';
import { useForm, Head } from '@inertiajs/react';
import { BrandLogo } from '../../components/branding/BrandLogo';

interface PasswordResetConfirmationProps {
  email?: string;
  token?: string;
  status?: string;
  onNavigate?: (path: string) => void;
}

export const PasswordResetConfirmationPage: React.FC<PasswordResetConfirmationProps> = ({
  email = '',
  token = '',
  status,
  onNavigate,
}) => {
  const nav = onNavigate || navigateTo;
  const [clientError, setClientError] = useState<string | null>(null);
  const [isSimulating, setIsSimulating] = useState(false);
  const [isSuccess, setIsSuccess] = useState(false);

  const { data, setData, post, processing, errors, reset } = useForm({
    token,
    email,
    password: '',
    password_confirmation: '',
  });

  const isSubmitting = processing || isSimulating;

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    if (data.password && data.password_confirmation && data.password !== data.password_confirmation) {
      setClientError('Passwords do not match.');
      return;
    }
    setClientError(null);

    const isInertia = typeof document !== 'undefined' && !!document.getElementById('app')?.hasAttribute('data-page');

    if (isInertia) {
      post('/reset-password', {
        onSuccess: () => setIsSuccess(true),
        onFinish: () => reset('password', 'password_confirmation'),
      });
    } else {
      setIsSimulating(true);
      setTimeout(() => {
        setIsSimulating(false);
        setIsSuccess(true);
      }, 600);
    }
  };

  return (
    <div className="min-h-screen bg-[#f1f3f7] flex flex-col items-center justify-center p-4 antialiased text-gray-900 relative">
      <Head title="Set New Password — InternProven" />
      <div className="mb-6">
        <BrandLogo variant="horizontal" size="md" href="/" />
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
              {email ? (
                <>Choose a strong password you have not used before for <span className="text-slate-700 font-medium">{email}</span>.</>
              ) : (
                'Choose a strong password you have not used before.'
              )}
            </p>
          </header>

          {status && (
            <div className="mb-4 p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium">
              {status}
            </div>
          )}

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
              <input type="hidden" name="token" value={data.token} />

              {!email ? (
                <div>
                  <label className="block text-xs font-semibold text-gray-800 mb-2" htmlFor="email">
                    Email address
                  </label>
                  <input
                    type="email"
                    id="email"
                    name="email"
                    value={data.email}
                    onChange={(e) => setData('email', e.target.value)}
                    required
                    placeholder="you@example.com"
                    className="w-full px-4 py-3 bg-[#F4F5F9] border rounded-lg text-sm text-gray-800 placeholder-gray-400 focus:bg-white focus:outline-none transition-all duration-150"
                  />
                  {errors.email && (
                    <p className="text-red-500 text-xs mt-1 font-medium">{errors.email}</p>
                  )}
                </div>
              ) : (
                <input type="hidden" name="email" value={data.email} />
              )}
              {clientError && (
                <div className="p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-xs font-medium flex items-center gap-2">
                  <span className="material-symbols-outlined text-[16px]">error</span>
                  {clientError}
                </div>
              )}

              {/* New Password Field */}
              <div>
                <label className="block text-xs font-semibold text-gray-800 mb-2" htmlFor="new-password">
                  New password
                </label>
                <input
                  className={`w-full px-4 py-3 bg-[#F4F5F9] border rounded-lg text-sm text-gray-800 tracking-wider placeholder-gray-400 focus:bg-white focus:outline-none transition-all duration-150 ${
                    errors.password
                      ? 'border-red-400 focus:ring-2 focus:ring-red-400'
                      : 'border-transparent focus:ring-2 focus:ring-[#1B735A]'
                  }`}
                  id="new-password"
                  name="password"
                  placeholder="••••••••••"
                  required
                  type="password"
                  value={data.password}
                  onChange={(e) => setData('password', e.target.value)}
                />
                {errors.password && (
                  <p className="text-red-500 text-xs mt-1 font-medium">{errors.password}</p>
                )}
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
                  className="w-full px-4 py-3 bg-[#F4F5F9] border border-transparent rounded-lg text-sm text-gray-800 tracking-wider placeholder-gray-400 focus:bg-white focus:ring-2 focus:ring-[#1B735A] focus:outline-none transition-all duration-150"
                  id="confirm-password"
                  name="password_confirmation"
                  placeholder="••••••••••"
                  required
                  type="password"
                  value={data.password_confirmation}
                  onChange={(e) => setData('password_confirmation', e.target.value)}
                />
              </div>

              {/* Submit Button */}
              <div className="pt-2">
                <button
                  className="w-full bg-[#1B735A] hover:bg-[#16604B] active:bg-[#124f3e] text-white font-semibold py-3.5 px-4 rounded-lg text-sm transition-colors duration-150 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#1B735A] flex items-center justify-center gap-2 disabled:opacity-75 disabled:cursor-not-allowed"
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
