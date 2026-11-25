import React from 'react';
import PublicContentLayout, { SeoProps } from '../../layouts/PublicContentLayout';

interface PrivacyPolicyProps {
  seo?: SeoProps;
}

export const PrivacyPolicy: React.FC<PrivacyPolicyProps> = ({ seo }) => {
  return (
    <PublicContentLayout
      title="Privacy Policy"
      subtitle="How InternProven collects, stores, protects, and handles your personal, academic, and submission data."
      badge="Data Protection & Privacy"
      breadcrumbs={[{ label: 'Privacy Policy' }]}
      seo={seo}
      maxWidth="wide"
      lastUpdated="November 2026"
    >
      <div className="bg-white rounded-3xl p-8 sm:p-12 border border-slate-200/90 shadow-xs space-y-10 text-slate-700 leading-relaxed text-sm sm:text-base">
        {/* Section 1 */}
        <section className="space-y-4">
          <h2 className="text-xl sm:text-2xl font-bold text-[#142B4A]">
            1. Introduction & Scope
          </h2>
          <p>
            InternProven operates an independent practical-learning and skill-development platform available at{' '}
            <a href="https://internproven.in" className="text-[#187A63] font-semibold underline">
              https://internproven.in
            </a>. This Privacy Policy describes how we collect, use, protect, and handle personal and academic data when you visit our website, register an account, enroll in virtual internship programs, or submit milestone deliverables.
          </p>
        </section>

        {/* Section 2 */}
        <section className="space-y-4">
          <h2 className="text-xl sm:text-2xl font-bold text-[#142B4A]">
            2. Information We Collect
          </h2>
          <p>
            We collect only the information necessary to provide educational simulation programs, evaluate student submissions, manage accounts, and verify credentials. Specifically, this includes:
          </p>
          <ul className="list-disc list-inside space-y-2 text-sm text-slate-600 pl-2">
            <li>
              <strong>Identity & Account Credentials:</strong> Full name, verified email address, and a securely hashed password.
            </li>
            <li>
              <strong>Academic Information:</strong> College or university, degree or major, and academic level (such as Junior Research for Grade 11–12 or Career Track for Bachelor students).
            </li>
            <li>
              <strong>Location Data:</strong> Country (such as Nepal, India, and international entries), city, and optional state or province.
            </li>
            <li>
              <strong>Contact Details:</strong> Primary phone number and an optional WhatsApp number (with the option to mirror your phone number).
            </li>
            <li>
              <strong>Portfolio & Profile Links:</strong> Optional GitHub profile handle and public portfolio references.
            </li>
            <li>
              <strong>Educational & Milestone Submissions:</strong> Program enrollments, batch assignments, uploaded deliverables (reports, documents, spreadsheets, links), evaluator rubric scores, evaluator feedback comments, and completion timestamps.
            </li>
            <li>
              <strong>Communication & Consent Preferences:</strong> Records of your explicit consent regarding optional marketing and opportunity updates, as well as inquiries sent to our support desk.
            </li>
          </ul>
        </section>

        {/* Section 3 */}
        <section className="space-y-4">
          <h2 className="text-xl sm:text-2xl font-bold text-[#142B4A]">
            3. How We Use Your Information & Legal Basis
          </h2>
          <p>
            InternProven processes student data for the following lawful and operational purposes:
          </p>
          <ul className="list-disc list-inside space-y-2 text-sm text-slate-600 pl-2">
            <li>Authenticating account access and securing student sessions.</li>
            <li>Managing program enrollments and pinning curriculum batch versions.</li>
            <li>Enabling evaluators to review milestone submissions against 100-point rubrics and provide qualitative feedback.</li>
            <li>Generating official completion certificates and publishing immutable credential verification records.</li>
            <li>Responding to student inquiries, refund requests, and technical support matters.</li>
          </ul>
        </section>

        {/* Section 4 */}
        <section className="space-y-4">
          <h2 className="text-xl sm:text-2xl font-bold text-[#142B4A]">
            4. Essential Communications vs. Optional Marketing
          </h2>
          <p>
            We maintain a strict boundary between essential service-related communications and optional promotional updates:
          </p>
          <div className="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2">
            <div className="p-5 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2">
              <span className="text-xs font-bold uppercase tracking-wider text-slate-900 block">
                Essential Operational Messages
              </span>
              <p className="text-xs sm:text-sm text-slate-600">
                These notices are required to operate your account and deliver services. They include account verification emails, password resets, milestone evaluation notifications, and critical policy updates. You cannot opt out of operational service communications while maintaining an active account.
              </p>
            </div>

            <div className="p-5 rounded-2xl bg-emerald-50/60 border border-emerald-200/80 space-y-2">
              <span className="text-xs font-bold uppercase tracking-wider text-[#187A63] block">
                Optional Opportunity & Marketing Updates
              </span>
              <p className="text-xs sm:text-sm text-slate-600">
                Occasional updates regarding new internship cohorts, scholarship announcements, or educational opportunities are sent via WhatsApp or email <strong>only when you explicitly opt in</strong> by checking the consent checkbox during registration or in your profile.
              </p>
            </div>
          </div>
          <div className="p-4 rounded-xl bg-blue-50 border border-blue-200/80 text-xs sm:text-sm text-blue-900">
            <strong>Important Clarification on Phone Numbers:</strong> Providing your phone number during registration is required for account security and administrative contact. It does not imply consent to receive WhatsApp marketing or promotional messages. Promotional messages are only sent if you separately check the explicit opt-in box.
          </div>
          <p className="text-sm text-slate-600">
            <strong>How to Withdraw Marketing Consent:</strong> You may withdraw your consent for promotional updates at any time by updating your communication preferences in your Student Profile or by emailing{' '}
            <a href="mailto:support@internproven.in" className="text-[#187A63] font-semibold underline">
              support@internproven.in
            </a>. Withdrawal of marketing consent does not affect your access to enrollments or essential service emails.
          </p>
        </section>

        {/* Section 5 */}
        <section className="space-y-4">
          <h2 className="text-xl sm:text-2xl font-bold text-[#142B4A]">
            5. Cookies and Local Storage
          </h2>
          <p>
            InternProven values your digital privacy. We use only strictly necessary first-party cookies and storage items required for core platform functionality:
          </p>
          <ul className="list-disc list-inside space-y-2 text-sm text-slate-600 pl-2">
            <li>
              <code className="bg-slate-100 px-1.5 py-0.5 rounded text-slate-800">pathway_session</code>: An encrypted first-party session cookie used to keep you securely logged into your student or administrator account.
            </li>
            <li>
              <code className="bg-slate-100 px-1.5 py-0.5 rounded text-slate-800">XSRF-TOKEN</code>: A standard security cookie used to protect forms and submissions against Cross-Site Request Forgery attacks.
            </li>
          </ul>
          <p className="text-sm text-slate-600">
            InternProven <strong>does not use third-party advertising cookies, cross-site behavioral tracking scripts, or marketing pixels</strong>. We do not track your browsing activity across other websites.
          </p>
        </section>

        {/* Section 6 */}
        <section className="space-y-4">
          <h2 className="text-xl sm:text-2xl font-bold text-[#142B4A]">
            6. Third-Party Service Providers
          </h2>
          <p>
            To deliver reliable and secure platform services, InternProven works with selected enterprise infrastructure providers:
          </p>
          <ul className="list-disc list-inside space-y-2 text-sm text-slate-600 pl-2">
            <li><strong>Cloud Hosting & Security:</strong> Secure cloud application hosting and content delivery network protection (such as Microsoft Azure and Cloudflare).</li>
            <li><strong>Transactional Communications:</strong> Reliable email delivery services (such as Resend) used exclusively to send account verification and evaluation status emails.</li>
          </ul>
          <p className="text-sm text-slate-600">
            All service providers process data under strict confidentiality obligations and data protection standards. InternProven <strong>does not sell, rent, or trade student personal information</strong> to third-party advertisers or data brokers under any circumstances.
          </p>
        </section>

        {/* Section 7 */}
        <section className="space-y-4">
          <h2 className="text-xl sm:text-2xl font-bold text-[#142B4A]">
            7. Public Credential Verification & Registry Records
          </h2>
          <p>
            When a student successfully completes a program and is awarded an InternProven certificate, a verifiable digital record is published on our public registry at{' '}
            <code className="bg-slate-100 px-1.5 py-0.5 rounded text-slate-800">/verify/[credential-id]</code>. This record displays the student's name, credential ID, program title, completion date, and verified competencies so that educational institutions and potential employers can verify authenticity without requiring account registration.
          </p>
        </section>

        {/* Section 8 */}
        <section className="space-y-4">
          <h2 className="text-xl sm:text-2xl font-bold text-[#142B4A]">
            8. Data Retention, Rights, and Deletion
          </h2>
          <p>
            You have the right to access, review, or correct your personal information at any time through your student profile. If you wish to permanently delete your account and associated personal data, you may submit a request in accordance with our{' '}
            <a href="/account-deletion" className="text-[#187A63] underline font-semibold">
              Account & Data Deletion Policy
            </a>. Certain operational and credential integrity records may be retained where required by law, accounting standards, or registry verification rules.
          </p>
        </section>

        {/* Section 9 */}
        <section className="space-y-3 pt-6 border-t border-slate-100 text-xs sm:text-sm text-slate-500">
          <p>
            For privacy inquiries, data subject requests, or to update communication preferences, please email{' '}
            <a href="mailto:support@internproven.in" className="text-[#187A63] font-semibold underline">
              support@internproven.in
            </a>. We aim to respond to support enquiries within 24 hours.
          </p>
        </section>
      </div>
    </PublicContentLayout>
  );
};

export default PrivacyPolicy;
