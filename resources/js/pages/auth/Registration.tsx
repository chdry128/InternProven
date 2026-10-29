import { navigateTo } from '../../lib/navigation';
import React, { useState } from 'react';
import { useForm } from '@inertiajs/react';

interface RegistrationProps {
  status?: string;
  onNavigate?: (path: string) => void;
}

export const RegistrationPage: React.FC<RegistrationProps> = ({ status, onNavigate }) => {
  const nav = onNavigate || navigateTo;
  const [clientError, setClientError] = useState<string | null>(null);
  const [isSimulating, setIsSimulating] = useState(false);

  const { data, setData, post, processing, errors, reset } = useForm({
    name: '',
    email: '',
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
      post('/register', {
        onFinish: () => reset('password', 'password_confirmation'),
      });
    } else {
      setIsSimulating(true);
      // Frontend UI simulation: navigate to verification screen
      setTimeout(() => {
        setIsSimulating(false);
        nav('email_verification');
      }, 500);
    }
  };

  return (
    <main className="min-h-screen w-full flex flex-col lg:flex-row bg-[#F8F9FB] text-slate-800 antialiased selection:bg-[#1D775B] selection:text-white">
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
          className="text-white hover:text-emerald-300 font-semibold underline underline-offset-2"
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

      {/* Left Hero Section */}
      <section className="relative flex-1 bg-[#172B46] text-white flex flex-col justify-between p-8 sm:p-12 lg:p-16 min-h-[420px] lg:min-h-screen">
        {/* Top Left Branding / Logo */}
        <div className="flex items-center gap-3">
          {/* Logo Icon */}
          <div className="w-10 h-10 rounded-xl bg-slate-700/50 flex items-center justify-center p-2.5">
            <div className="flex items-end justify-center gap-[3px] h-full w-full">
              <span className="w-[3.5px] h-3.5 bg-slate-300 rounded-full"></span>
              <span className="w-[3.5px] h-5 bg-slate-300 rounded-full"></span>
              <span className="w-[3.5px] h-2.5 bg-slate-300 rounded-full"></span>
            </div>
          </div>
          {/* Logo Text */}
          <div>
            <span className="block font-bold text-base tracking-wide text-white leading-tight">
              Pathway
            </span>
            <span className="block text-[10px] font-medium tracking-wider text-slate-400 uppercase">
              STUDENT PORTAL
            </span>
          </div>
        </div>

        {/* Center Hero Headline & Subtitle */}
        <div className="my-auto py-12 lg:py-0 max-w-xl">
          <h1 className="text-3xl sm:text-4xl lg:text-[44px] font-bold tracking-tight text-white leading-tight">
            Create your student account.
          </h1>
          <p className="mt-4 text-base sm:text-lg text-slate-300 font-normal leading-relaxed">
            Free to join. Enroll in programs and earn certificates.
          </p>
        </div>

        {/* Bottom Copyright Information */}
        <footer className="text-xs text-slate-400 font-normal">
          © 2026 Pathway · Kathmandu, Nepal
        </footer>
      </section>

      {/* Right Form Section */}
      <section className="flex-1 bg-[#F8F9FB] flex items-center justify-center p-6 sm:p-10 lg:p-16">
        {/* Registration Card */}
        <div className="w-full max-w-[490px] bg-white rounded-2xl shadow-sm border border-slate-100 p-8 sm:p-10">
          {/* Header */}
          <header className="mb-7">
            <h2 className="text-2xl sm:text-[28px] font-bold text-slate-900 tracking-tight">
              Create account
            </h2>
            <p className="text-sm text-slate-500 mt-1">Start learning in under a minute.</p>
          </header>

          {status && (
            <div className="mb-4 p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium flex items-center gap-2">
              <span className="material-symbols-outlined text-[16px]">check_circle</span>
              {status}
            </div>
          )}

          {clientError && (
            <div className="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-xs font-medium flex items-center gap-2">
              <span className="material-symbols-outlined text-[16px]">error</span>
              {clientError}
            </div>
          )}

          {/* Form Elements */}
          <form className="space-y-4" onSubmit={handleSubmit}>
            {/* Full Name Field */}
            <div>
              <label className="block text-sm font-medium text-slate-900 mb-1.5" htmlFor="fullName">
                Full name
              </label>
              <input
                className={`w-full rounded-lg bg-[#F3F5F9] border text-slate-900 placeholder:text-slate-400 text-sm px-4 py-3 transition-colors outline-none ${
                  errors.name
                    ? 'border-red-400 focus:bg-white focus:ring-2 focus:ring-red-400'
                    : 'border-transparent focus:border-[#1D775B] focus:bg-white focus:ring-2 focus:ring-[#1D775B]'
                }`}
                id="fullName"
                name="name"
                placeholder="e.g. Abhay Sharma"
                required
                type="text"
                value={data.name}
                onChange={(e) => setData('name', e.target.value)}
              />
              {errors.name && (
                <p className="text-red-500 text-xs mt-1 font-medium">{errors.name}</p>
              )}
            </div>

            {/* Email Address Field */}
            <div>
              <label className="block text-sm font-medium text-slate-900 mb-1.5" htmlFor="email">
                Email
              </label>
              <input
                className={`w-full rounded-lg bg-[#F3F5F9] border text-slate-900 placeholder:text-slate-400 text-sm px-4 py-3 transition-colors outline-none ${
                  errors.email
                    ? 'border-red-400 focus:bg-white focus:ring-2 focus:ring-red-400'
                    : 'border-transparent focus:border-[#1D775B] focus:bg-white focus:ring-2 focus:ring-[#1D775B]'
                }`}
                id="email"
                name="email"
                placeholder="you@example.com"
                required
                type="email"
                value={data.email}
                onChange={(e) => setData('email', e.target.value)}
              />
              {errors.email && (
                <p className="text-red-500 text-xs mt-1 font-medium">{errors.email}</p>
              )}
            </div>

            {/* Password & Confirm Password Grid */}
            <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label className="block text-sm font-medium text-slate-900 mb-1.5" htmlFor="password">
                  Password
                </label>
                <input
                  className={`w-full rounded-lg bg-[#F3F5F9] border text-slate-900 placeholder:text-slate-400 text-sm px-4 py-3 transition-colors outline-none ${
                    errors.password
                      ? 'border-red-400 focus:bg-white focus:ring-2 focus:ring-red-400'
                      : 'border-transparent focus:border-[#1D775B] focus:bg-white focus:ring-2 focus:ring-[#1D775B]'
                  }`}
                  id="password"
                  name="password"
                  placeholder="••••••••"
                  required
                  type="password"
                  value={data.password}
                  onChange={(e) => setData('password', e.target.value)}
                />
                {errors.password && (
                  <p className="text-red-500 text-xs mt-1 font-medium">{errors.password}</p>
                )}
              </div>
              <div>
                <label
                  className="block text-sm font-medium text-slate-900 mb-1.5"
                  htmlFor="password_confirmation"
                >
                  Confirm
                </label>
                <input
                  className="w-full rounded-lg bg-[#F3F5F9] border border-transparent focus:border-[#1D775B] focus:bg-white focus:ring-2 focus:ring-[#1D775B] text-slate-900 placeholder:text-slate-400 text-sm px-4 py-3 transition-colors outline-none"
                  id="password_confirmation"
                  name="password_confirmation"
                  placeholder="••••••••"
                  required
                  type="password"
                  value={data.password_confirmation}
                  onChange={(e) => setData('password_confirmation', e.target.value)}
                />
              </div>
            </div>

            {/* Terms and Privacy Note */}
            <p className="text-xs text-slate-500 pt-1 leading-normal">
              By continuing you agree to the Terms and Privacy Policy.
            </p>

            {/* Submit Button */}
            <div className="pt-2">
              <button
                className="w-full bg-[#1D775B] hover:bg-[#166049] text-white font-medium text-sm py-3 px-4 rounded-lg shadow-sm transition-colors duration-150 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#1D775B] flex items-center justify-center gap-2 disabled:opacity-75 disabled:cursor-not-allowed"
                type="submit"
                disabled={isSubmitting}
              >
                {isSubmitting ? (
                  <>
                    <span className="material-symbols-outlined animate-spin text-[18px]">progress_activity</span>
                    Creating account...
                  </>
                ) : (
                  'Create account'
                )}
              </button>
            </div>

            {/* Sign-in Link */}
            <div className="text-center pt-2">
              <span className="text-xs sm:text-sm text-slate-600">
                Already have an account?{' '}
                <button
                  type="button"
                  onClick={() => nav('sign_in')}
                  className="text-[#1D775B] hover:text-[#166049] font-medium transition-colors hover:underline"
                >
                  Sign in
                </button>
              </span>
            </div>
          </form>
        </div>
      </section>
    </main>
  );
};

export default RegistrationPage;
