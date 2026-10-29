import { navigateTo } from '../../lib/navigation';
import React, { useState } from 'react';
import { useForm } from '@inertiajs/react';

interface SignInProps {
  status?: string;
  onNavigate?: (path: string) => void;
}

export const SignInPage: React.FC<SignInProps> = ({ status, onNavigate }) => {
  const nav = onNavigate || navigateTo;
  const [showPassword, setShowPassword] = useState(false);
  const [isSimulating, setIsSimulating] = useState(false);
  const [simulatedMessage, setSimulatedMessage] = useState<string | null>(null);

  const { data, setData, post, processing, errors, reset } = useForm({
    email: 'abhay@example.com',
    password: 'secretpassword',
    remember: false,
  });

  const isSubmitting = processing || isSimulating;

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    const isInertia = typeof document !== 'undefined' && !!document.getElementById('app')?.hasAttribute('data-page');

    if (isInertia) {
      post('/login', {
        onFinish: () => reset('password'),
      });
    } else {
      setIsSimulating(true);
      setSimulatedMessage(null);

      // Standalone preview simulation
      setTimeout(() => {
        setIsSimulating(false);
        setSimulatedMessage('Sign in successful! Redirecting to dashboard...');
        setTimeout(() => {
          nav('dashboard');
        }, 700);
      }, 600);
    }
  };

  return (
    <main className="min-h-screen w-full flex flex-col lg:flex-row bg-[#F8F9FA] text-slate-800 antialiased selection:bg-[#1B6B50] selection:text-white">
      {/* Top demo switcher bar */}
      <div className="fixed top-3 right-3 z-50 flex items-center gap-2 bg-slate-900/90 backdrop-blur-md text-white text-xs px-3.5 py-2 rounded-full shadow-lg border border-white/10">
        <span className="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
        <span className="font-medium text-slate-300">Auth Suite:</span>
        <button
          onClick={() => nav('sign_in')}
          className="text-white hover:text-emerald-300 font-semibold underline underline-offset-2"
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

      {/* Left Brand Panel */}
      <section
        className="w-full lg:w-[46%] bg-[#0F2942] text-white flex flex-col justify-between p-8 sm:p-12 lg:p-20 min-h-[480px] lg:min-h-screen"
        data-purpose="brand-hero-panel"
      >
        {/* Top Brand Header */}
        <header className="flex items-center space-x-3.5" data-purpose="brand-identity">
          {/* Logo Icon Container */}
          <div
            aria-hidden="true"
            className="w-11 h-11 bg-white/10 rounded-xl flex items-end justify-center gap-[3px] p-2.5 backdrop-blur-sm ring-1 ring-white/10"
          >
            <span className="w-1.5 h-3.5 bg-white/80 rounded-full"></span>
            <span className="w-1.5 h-6 bg-white rounded-full"></span>
            <span className="w-1.5 h-4 bg-white/80 rounded-full"></span>
          </div>
          {/* Logo Text */}
          <div className="flex flex-col">
            <span className="font-bold text-lg leading-tight tracking-tight text-white">Pathway</span>
            <span className="text-[11px] font-semibold tracking-wider text-slate-300 uppercase">
              STUDENT PORTAL
            </span>
          </div>
        </header>

        {/* Center Hero Message & Category Tags */}
        <div className="my-auto py-12 lg:py-0 max-w-xl" data-purpose="brand-statement">
          <h1 className="text-3xl sm:text-4xl lg:text-[42px] font-bold tracking-tight text-white leading-[1.2]">
            Practical internships for students across Nepal.
          </h1>
          <p className="mt-4 text-slate-300 text-base sm:text-lg font-normal leading-relaxed">
            Structured assignments, real feedback, verifiable certificates.
          </p>
          {/* Topic Badges/Pills */}
          <div className="mt-8 flex flex-wrap gap-2.5" data-purpose="domain-tags">
            <span className="px-4 py-2 rounded-full border border-white/20 bg-white/5 text-xs sm:text-sm text-slate-200 font-medium tracking-wide hover:bg-white/10 transition-colors cursor-default">
              Technology
            </span>
            <span className="px-4 py-2 rounded-full border border-white/20 bg-white/5 text-xs sm:text-sm text-slate-200 font-medium tracking-wide hover:bg-white/10 transition-colors cursor-default">
              Cybersecurity
            </span>
            <span className="px-4 py-2 rounded-full border border-white/20 bg-white/5 text-xs sm:text-sm text-slate-200 font-medium tracking-wide hover:bg-white/10 transition-colors cursor-default">
              Business
            </span>
            <span className="px-4 py-2 rounded-full border border-white/20 bg-white/5 text-xs sm:text-sm text-slate-200 font-medium tracking-wide hover:bg-white/10 transition-colors cursor-default">
              Finance
            </span>
          </div>
        </div>

        {/* Bottom Copyright Details */}
        <footer className="text-xs sm:text-sm text-slate-400 font-normal pt-6" data-purpose="footer-copyright">
          © 2026 Pathway · Kathmandu, Nepal
        </footer>
      </section>

      {/* Right Auth Panel */}
      <section
        className="w-full lg:w-[54%] bg-[#F8F9FA] flex items-center justify-center p-6 sm:p-12 lg:p-16"
        data-purpose="signin-card-container"
      >
        {/* White Floating Card */}
        <div
          className="w-full max-w-[480px] bg-white rounded-3xl p-8 sm:p-12 shadow-[0_4px_25px_rgba(0,0,0,0.03)] border border-slate-100"
          data-purpose="login-card"
        >
          {/* Card Header */}
          <div className="mb-8" data-purpose="card-header">
            <h2 className="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">
              Welcome back
            </h2>
            <p className="mt-2 text-sm sm:text-base text-slate-500">
              Sign in to continue your internship.
            </p>
          </div>

          {/* Session Flash Status from Laravel backend */}
          {status && (
            <div className="mb-5 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm font-medium flex items-center gap-2">
              <span className="material-symbols-outlined text-[18px] text-emerald-600">check_circle</span>
              {status}
            </div>
          )}

          {/* Standalone preview feedback message */}
          {simulatedMessage && (
            <div className="mb-5 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm font-medium flex items-center gap-2">
              <span className="material-symbols-outlined text-[18px] text-emerald-600">check_circle</span>
              {simulatedMessage}
            </div>
          )}

          {/* Login Form */}
          <form className="space-y-5" data-purpose="authentication-form" onSubmit={handleSubmit}>
            {/* Email Input Group */}
            <div className="space-y-1.5" data-purpose="form-group-email">
              <label className="block text-sm font-medium text-slate-700" htmlFor="email">
                Email
              </label>
              <input
                className={`w-full px-4 py-3.5 rounded-xl bg-[#F3F4F8] border text-slate-900 placeholder-slate-400 focus:bg-white text-sm transition-all duration-150 outline-none ${
                  errors.email
                    ? 'border-red-400 focus:ring-2 focus:ring-red-400'
                    : 'border-transparent focus:ring-2 focus:ring-[#1B6B50]'
                }`}
                id="email"
                name="email"
                placeholder="Enter your email"
                required
                type="email"
                value={data.email}
                onChange={(e) => setData('email', e.target.value)}
              />
              {errors.email && (
                <p className="text-red-500 text-xs mt-1 font-medium">{errors.email}</p>
              )}
            </div>

            {/* Password Input Group */}
            <div className="space-y-1.5" data-purpose="form-group-password">
              <label className="block text-sm font-medium text-slate-700" htmlFor="password">
                Password
              </label>
              <div className="relative">
                <input
                  className={`w-full px-4 py-3.5 pr-16 rounded-xl bg-[#F3F4F8] border text-slate-900 placeholder-slate-400 focus:bg-white text-sm tracking-wider transition-all duration-150 outline-none ${
                    errors.password
                      ? 'border-red-400 focus:ring-2 focus:ring-red-400'
                      : 'border-transparent focus:ring-2 focus:ring-[#1B6B50]'
                  }`}
                  id="password"
                  name="password"
                  placeholder="Enter your password"
                  required
                  type={showPassword ? 'text' : 'password'}
                  value={data.password}
                  onChange={(e) => setData('password', e.target.value)}
                />
                {/* Password Toggle Button */}
                <button
                  aria-label="Toggle password visibility"
                  className="absolute right-4 top-1/2 -translate-y-1/2 text-sm font-medium text-slate-700 hover:text-slate-900 transition-colors select-none focus:outline-none"
                  id="toggle-password"
                  type="button"
                  onClick={() => setShowPassword(!showPassword)}
                >
                  {showPassword ? 'Hide' : 'Show'}
                </button>
              </div>
              {errors.password && (
                <p className="text-red-500 text-xs mt-1 font-medium">{errors.password}</p>
              )}
            </div>

            {/* Remember Me Checkbox */}
            <div className="flex items-center justify-between text-xs sm:text-sm">
              <label className="flex items-center gap-2 cursor-pointer text-slate-600 select-none">
                <input
                  type="checkbox"
                  checked={data.remember}
                  onChange={(e) => setData('remember', e.target.checked)}
                  className="rounded border-slate-300 text-[#1B6B50] focus:ring-[#1B6B50] h-4 w-4"
                />
                Remember me on this device
              </label>
            </div>

            {/* Submit Button */}
            <div className="pt-2">
              <button
                className="w-full py-3.5 px-4 bg-[#1B6B50] hover:bg-[#155842] active:scale-[0.99] text-white font-medium text-base rounded-xl transition-all duration-150 shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#1B6B50] flex items-center justify-center gap-2 disabled:opacity-75 disabled:cursor-not-allowed"
                type="submit"
                disabled={isSubmitting}
              >
                {isSubmitting ? (
                  <>
                    <span className="material-symbols-outlined animate-spin text-[18px]">progress_activity</span>
                    Signing in...
                  </>
                ) : (
                  'Sign in'
                )}
              </button>
            </div>

            {/* Action Links */}
            <div className="flex items-center justify-between pt-2 text-sm" data-purpose="supplementary-links">
              <button
                type="button"
                onClick={() => nav('password_reset_request')}
                className="font-medium text-[#1B6B50] hover:text-[#155842] transition-colors focus:underline outline-none"
              >
                Forgot password?
              </button>
              <button
                type="button"
                onClick={() => nav('registration')}
                className="font-medium text-[#1B6B50] hover:text-[#155842] transition-colors focus:underline outline-none"
              >
                Create account
              </button>
            </div>
          </form>
        </div>
      </section>
    </main>
  );
};

export default SignInPage;
