import type { ReactNode } from 'react';
import { Link } from '@inertiajs/react';
import { BrandLogo } from '../components/branding/BrandLogo';

interface PublicLayoutProps {
  children: ReactNode;
}

export default function PublicLayout({ children }: PublicLayoutProps) {
  return (
    <div className="min-h-screen flex flex-col bg-[#F8F9FA] text-slate-800 antialiased font-sans selection:bg-[#187A63] selection:text-white">
      {/* WCAG 2.2 Skip to Content link */}
      <a
        href="#main"
        className="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[100] focus:px-4 focus:py-2 focus:bg-[#187A63] focus:text-white focus:font-semibold focus:rounded-xl focus:shadow-lg focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#187A63]"
      >
        Skip to content
      </a>

      {/* Public Top Navigation Bar */}
      <header className="sticky top-0 z-50 w-full bg-white/95 backdrop-blur-md border-b border-slate-200/80 shadow-xs">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
          {/* Brand Logo & Name */}
          <Link href="/" className="flex items-center group hover:opacity-95 transition-opacity">
            <BrandLogo variant="horizontal" size="md" />
          </Link>

          {/* Right Action Buttons */}
          <nav className="flex items-center space-x-3 sm:space-x-4">
            <Link
              href="/login"
              className="px-4 py-2 text-sm font-semibold text-slate-700 hover:text-[#142B4A] transition-colors"
            >
              Sign in
            </Link>
            <Link
              href="/register"
              className="px-4 sm:px-5 py-2 text-sm font-semibold text-white bg-[#187A63] hover:bg-[#13614F] rounded-xl shadow-xs transition-all hover:shadow-sm"
            >
              Sign up free
            </Link>
          </nav>
        </div>
      </header>

      {/* Main Content Area */}
      <main id="main" className="flex-1 flex flex-col">
        {children}
      </main>

      {/* Public Footer */}
      <footer className="w-full bg-white border-t border-slate-200/80 py-6 text-center text-xs text-slate-500">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-2">
          <span>© 2026 InternProven · Real Experience. Verified Skills.</span>
          <span className="text-slate-400">Practical Career Development Platform</span>
        </div>
      </footer>
    </div>
  );
}
