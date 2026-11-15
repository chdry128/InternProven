import React from 'react';
import { Link } from '@inertiajs/react';
import { Mail } from 'lucide-react';

interface FooterProps {
  onScrollTo: (sectionId: string) => void;
}

export const Footer: React.FC<FooterProps> = ({ onScrollTo }) => {
  return (
    <footer className="bg-white border-t border-slate-200/90 text-slate-600">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-12">
          {/* Col 1: Platform & Branding */}
          <div className="space-y-4">
            <Link href="/" className="inline-flex items-center space-x-2.5 group">
              <div className="w-10 h-10 rounded-xl bg-[#142B4A] flex items-center justify-center text-white shadow-xs group-hover:bg-[#0F2038] transition-colors">
                <span className="material-symbols-outlined text-[22px]">school</span>
              </div>
              <div className="flex flex-col">
                <span className="font-extrabold text-xl leading-tight text-[#142B4A] tracking-tight">
                  Pathway
                </span>
                <span className="text-[10px] font-bold text-[#187A63] uppercase tracking-widest -mt-0.5">
                  Virtual Internship
                </span>
              </div>
            </Link>

            <p className="text-sm text-slate-600 leading-relaxed">
              Practical internships for Nepali students. Real-world project simulations, rubric grading, and verifiable credentials.
            </p>

            <div className="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-slate-100 text-slate-700 text-xs font-semibold">
              <span>Built in Nepal</span>
              <span>🇳🇵</span>
            </div>
          </div>

          {/* Col 2: Explore */}
          <div className="space-y-3">
            <h3 className="text-xs font-bold uppercase tracking-wider text-slate-900">
              Explore
            </h3>
            <ul className="space-y-2 text-sm">
              <li>
                <button
                  type="button"
                  onClick={() => onScrollTo('catalog')}
                  className="hover:text-[#187A63] transition-colors cursor-pointer text-left"
                >
                  All internships
                </button>
              </li>
              <li>
                <button
                  type="button"
                  onClick={() => onScrollTo('how-it-works')}
                  className="hover:text-[#187A63] transition-colors cursor-pointer text-left"
                >
                  How it works
                </button>
              </li>
              <li>
                <button
                  type="button"
                  onClick={() => onScrollTo('verify')}
                  className="hover:text-[#187A63] transition-colors cursor-pointer text-left"
                >
                  Verify certificate
                </button>
              </li>
            </ul>
          </div>

          {/* Col 3: Account */}
          <div className="space-y-3">
            <h3 className="text-xs font-bold uppercase tracking-wider text-slate-900">
              Account
            </h3>
            <ul className="space-y-2 text-sm">
              <li>
                <Link href="/login" className="hover:text-[#187A63] transition-colors">
                  Sign in
                </Link>
              </li>
              <li>
                <Link href="/register" className="hover:text-[#187A63] transition-colors">
                  Sign up free
                </Link>
              </li>
              <li>
                <Link href="/forgot-password" className="hover:text-[#187A63] transition-colors">
                  Forgot password
                </Link>
              </li>
            </ul>
          </div>

          {/* Col 4: Legal & Support */}
          <div className="space-y-3">
            <h3 className="text-xs font-bold uppercase tracking-wider text-slate-900">
              Legal & Support
            </h3>
            <ul className="space-y-2 text-sm">
              <li>
                <Link href="/privacy" className="hover:text-[#187A63] transition-colors">
                  Privacy Policy
                </Link>
              </li>
              <li>
                <Link href="/terms" className="hover:text-[#187A63] transition-colors">
                  Terms of Service
                </Link>
              </li>
              <li className="pt-1">
                <a
                  href="mailto:hello@pathway.edu.np"
                  className="inline-flex items-center gap-1.5 text-xs font-semibold text-[#187A63] hover:underline"
                >
                  <Mail className="w-3.5 h-3.5" />
                  <span>hello@pathway.edu.np</span>
                </a>
              </li>
            </ul>
          </div>
        </div>

        {/* Bottom Bar */}
        <div className="mt-12 pt-8 border-t border-slate-200/80 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500">
          <span>© 2026 Pathway. All rights reserved.</span>
          <span className="text-slate-400">Practical Virtual Internships · Kathmandu, Nepal</span>
        </div>
      </div>
    </footer>
  );
};
