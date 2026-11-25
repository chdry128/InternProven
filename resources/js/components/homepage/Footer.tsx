import React from 'react';
import { Link } from '@inertiajs/react';
import { Mail, ShieldCheck, CheckCircle2 } from 'lucide-react';
import { BrandLogo } from '../branding/BrandLogo';

interface FooterProps {
  onScrollTo?: (sectionId: string) => void;
}

export const Footer: React.FC<FooterProps> = () => {
  return (
    <footer className="bg-white border-t border-slate-200/90 text-slate-600">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-8 lg:gap-10">
          {/* Col 1 & 2: Platform & Brand Transparency (wider column) */}
          <div className="lg:col-span-2 space-y-4">
            <Link href="/" className="inline-flex items-center group hover:opacity-95 transition-opacity">
              <BrandLogo variant="horizontal" size="md" />
            </Link>

            <p className="text-sm text-slate-600 leading-relaxed max-w-md">
              InternProven is an independent practical-learning and skill-development platform. We provide structured, project-based simulation programs, objective rubric evaluations, and verifiable certificates for motivated students in Nepal, India, and South Asia.
            </p>

            <div className="flex flex-col gap-2 pt-1 text-xs text-slate-500">
              <div className="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-emerald-50 text-[#187A63] border border-emerald-200/60 font-semibold w-fit">
                <CheckCircle2 className="w-3.5 h-3.5 shrink-0" />
                <span>Real Experience. Verified Skills.</span>
              </div>
              <p className="text-[11px] text-slate-500 leading-normal max-w-md">
                Transparency Notice: InternProven credentials verify coursework completion and rubric evaluation. They do not constitute accredited academic university degrees or government licenses. InternProven does not guarantee job placement or employment outcomes.
              </p>
            </div>
          </div>

          {/* Col 3: Main Navigation */}
          <div className="space-y-3">
            <h3 className="text-xs font-bold uppercase tracking-wider text-slate-900">
              Platform & Learning
            </h3>
            <ul className="space-y-2 text-sm">
              <li>
                <Link href="/about" className="hover:text-[#187A63] transition-colors">
                  About InternProven
                </Link>
              </li>
              <li>
                <Link href="/mission" className="hover:text-[#187A63] transition-colors">
                  Our Mission
                </Link>
              </li>
              <li>
                <Link href="/how-it-works" className="hover:text-[#187A63] transition-colors">
                  How It Works
                </Link>
              </li>
              <li>
                <Link href="/learning-approach" className="hover:text-[#187A63] transition-colors">
                  Learning Approach
                </Link>
              </li>
              <li>
                <Link
                  href="/programs"
                  className="hover:text-[#187A63] transition-colors"
                >
                  Explore Programs
                </Link>
              </li>
            </ul>
          </div>

          {/* Col 4: Legal & Policies */}
          <div className="space-y-3">
            <h3 className="text-xs font-bold uppercase tracking-wider text-slate-900">
              Legal & Guidelines
            </h3>
            <ul className="space-y-2 text-sm">
              <li>
                <Link href="/terms" className="hover:text-[#187A63] transition-colors">
                  Terms of Service
                </Link>
              </li>
              <li>
                <Link href="/privacy" className="hover:text-[#187A63] transition-colors">
                  Privacy Policy
                </Link>
              </li>
              <li>
                <Link href="/refund-policy" className="hover:text-[#187A63] transition-colors">
                  Refund Policy
                </Link>
              </li>
              <li>
                <Link href="/student-guidelines" className="hover:text-[#187A63] transition-colors">
                  Student Guidelines
                </Link>
              </li>
              <li>
                <Link href="/account-deletion" className="hover:text-[#187A63] transition-colors">
                  Account & Data Deletion
                </Link>
              </li>
            </ul>
          </div>

          {/* Col 5: Support & Verification */}
          <div className="space-y-3">
            <h3 className="text-xs font-bold uppercase tracking-wider text-slate-900">
              Support & Verification
            </h3>
            <ul className="space-y-2 text-sm">
              <li>
                <Link href="/help" className="hover:text-[#187A63] transition-colors">
                  Help & Support
                </Link>
              </li>
              <li>
                <Link href="/help#contact" className="hover:text-[#187A63] transition-colors">
                  Contact
                </Link>
              </li>
              <li>
                <Link
                  href="/verify"
                  className="inline-flex items-center gap-1.5 hover:text-[#187A63] transition-colors"
                >
                  <ShieldCheck className="w-4 h-4 text-[#187A63]" />
                  <span>Certificate Verification</span>
                </Link>
              </li>
              <li className="pt-2 border-t border-slate-100 space-y-1.5">
                <div>
                  <span className="block text-[11px] uppercase tracking-wider text-slate-400 font-bold">
                    Student Support
                  </span>
                  <a
                    href="mailto:support@internproven.in"
                    className="inline-flex items-center gap-1.5 text-xs font-semibold text-[#187A63] hover:underline break-all"
                  >
                    <Mail className="w-3.5 h-3.5 shrink-0" />
                    <span>support@internproven.in</span>
                  </a>
                </div>
                <div>
                  <span className="block text-[11px] uppercase tracking-wider text-slate-400 font-bold">
                    General Enquiries
                  </span>
                  <a
                    href="mailto:contact@internproven.in"
                    className="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-700 hover:text-[#187A63] hover:underline break-all"
                  >
                    <Mail className="w-3.5 h-3.5 shrink-0" />
                    <span>contact@internproven.in</span>
                  </a>
                </div>
              </li>
            </ul>
          </div>
        </div>

        {/* Bottom Bar */}
        <div className="mt-12 pt-8 border-t border-slate-200/80 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500">
          <span>© 2026 InternProven. All rights reserved.</span>
          <div className="flex items-center gap-4 text-slate-500">
            <span>Independent Practical Learning</span>
            <span>·</span>
            <span>Nepal & India Focus</span>
          </div>
        </div>
      </div>
    </footer>
  );
};

export default Footer;
