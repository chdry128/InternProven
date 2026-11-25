import React from 'react';
import PublicContentLayout, { SeoProps } from '../../layouts/PublicContentLayout';

interface TermsOfServiceProps {
  seo?: SeoProps;
}

export const TermsOfService: React.FC<TermsOfServiceProps> = ({ seo }) => {
  return (
    <PublicContentLayout
      title="Terms of Service"
      subtitle="The conditions governing participation, academic integrity, and use of the InternProven platform."
      badge="Legal & Policy"
      breadcrumbs={[{ label: 'Terms of Service' }]}
      seo={seo}
      maxWidth="wide"
      lastUpdated="November 2026"
    >
      <div className="bg-white rounded-3xl p-8 sm:p-12 border border-slate-200/90 shadow-xs space-y-10 text-slate-700 leading-relaxed text-sm sm:text-base">
        {/* Section 1 */}
        <section className="space-y-4">
          <h2 className="text-xl sm:text-2xl font-bold text-[#142B4A]">
            1. Agreement and Educational Nature
          </h2>
          <p>
            Welcome to InternProven. By registering an account, enrolling in any virtual internship program, submitting deliverables, or accessing platform materials, you agree to comply with and be bound by these Terms of Service.
          </p>
          <p>
            InternProven is an independent practical-learning and skill-development platform. Our virtual internships are structured educational simulations designed to help students apply theoretical knowledge to practical, workplace-modeled projects under structured milestone guidelines and objective evaluation rubrics.
          </p>
        </section>

        {/* Section 2 */}
        <section className="space-y-4">
          <h2 className="text-xl sm:text-2xl font-bold text-[#142B4A]">
            2. Educational Disclaimer & Scope of Credentials
          </h2>
          <p>
            InternProven issues verifiable digital completion certificates upon the successful completion and rubric evaluation of all milestone deliverables in a program.
          </p>
          <div className="p-5 rounded-2xl bg-amber-50 border border-amber-200/80 text-xs sm:text-sm text-amber-900 space-y-2">
            <strong className="block font-bold text-amber-950">Important Notice Regarding Accreditations and Outcomes:</strong>
            <ul className="list-disc list-inside space-y-1 text-amber-900/90 pl-1">
              <li>
                <strong>No University Degree or License:</strong> InternProven certificates represent platform-defined milestone assessments. They do not constitute an accredited university degree, formal college credit, or government-recognized professional license.
              </li>
              <li>
                <strong>No Job or Placement Guarantee:</strong> InternProven is not an employment agency or recruitment firm. We do not promise, guarantee, or represent that participation will result in job placement, an internship offer, an interview, or any specific compensation or salary level.
              </li>
            </ul>
          </div>
        </section>

        {/* Section 3 */}
        <section className="space-y-4">
          <h2 className="text-xl sm:text-2xl font-bold text-[#142B4A]">
            3. Student Accounts & Information Accuracy
          </h2>
          <p>
            When registering an account or enrolling in a program, you agree to provide true, accurate, current, and complete personal and academic information. This includes your legal name, verified email address, educational institution, degree or academic track, phone number, and location details (country and city).
          </p>
          <p>
            You may not impersonate any person or entity, misrepresent your academic status, or create unauthorized duplicate accounts. You are solely responsible for maintaining the confidentiality of your login credentials and for all actions taken under your account.
          </p>
        </section>

        {/* Section 4 */}
        <section className="space-y-4">
          <h2 className="text-xl sm:text-2xl font-bold text-[#142B4A]">
            4. Academic Honesty & Code of Conduct
          </h2>
          <p>
            InternProven's reputation and the value of our certificates depend entirely on authentic student effort. All submitted deliverables—including code, reports, financial spreadsheets, research findings, and presentations—must represent your own individual work and understanding.
          </p>
          <p>
            You strictly agree that you will not:
          </p>
          <ul className="list-disc list-inside space-y-2 text-sm text-slate-600 pl-2">
            <li>Plagiarize, copy, or submit the work of another student, colleague, or third party as your own.</li>
            <li>Submit deliverables generated entirely by automated or artificial intelligence tools without substantive personal comprehension, analysis, and validation.</li>
            <li>Distribute, publish, share, or sell completed solutions, project files, or evaluator answer keys to other students or third-party platforms.</li>
            <li>Misrepresent, alter, or falsify milestone completion records or issued verification credentials.</li>
          </ul>
        </section>

        {/* Section 5 */}
        <section className="space-y-4">
          <h2 className="text-xl sm:text-2xl font-bold text-[#142B4A]">
            5. Milestone Evaluation & Resubmissions
          </h2>
          <p>
            Milestone assignments are evaluated against published 100-point rubrics. A minimum passing score of 60 points is required to unlock subsequent milestones and qualify for completion credentials.
          </p>
          <p>
            If a submission receives a score below 60 points, students are provided with constructive evaluator remarks and are entitled to revise and resubmit their deliverable. Sequential milestones remain locked until preceding deliverables satisfy the passing standard.
          </p>
        </section>

        {/* Section 6 */}
        <section className="space-y-4">
          <h2 className="text-xl sm:text-2xl font-bold text-[#142B4A]">
            6. Fair Procedures: Violations, Suspension, & Revocation
          </h2>
          <p>
            InternProven maintains fair, documented procedures for addressing violations of these Terms or academic integrity standards. Where a violation is suspected:
          </p>
          <ul className="list-disc list-inside space-y-2 text-sm text-slate-600 pl-2">
            <li>The affected submission may be rejected, requiring complete re-execution with documented evidence of original authorship.</li>
            <li>In cases of deliberate fraud, repeated plagiarism, abusive behavior, or credential falsification, InternProven reserves the right to suspend or permanently terminate student account access.</li>
            <li>Any issued certificate found to have been earned through falsified submissions, impersonation, or academic dishonesty may be formally revoked and invalidated on the public registry.</li>
          </ul>
          <p className="text-sm text-slate-600">
            Students subject to account suspension or certificate revocation will be notified via their registered email address and given an opportunity to present clarifying context to support.
          </p>
        </section>

        {/* Section 7 */}
        <section className="space-y-4">
          <h2 className="text-xl sm:text-2xl font-bold text-[#142B4A]">
            7. Limitation of Liability & Platform Availability
          </h2>
          <p>
            InternProven provides all platform services, assignments, and educational materials on an "as is" and "as available" basis without warranties of any kind, whether express or implied. While we strive for continuous service uptime and data reliability, InternProven is not liable for indirect, incidental, or consequential damages resulting from platform downtime, service interruptions, or reliance on educational content.
          </p>
        </section>

        {/* Section 8: Contact */}
        <section className="space-y-3 pt-6 border-t border-slate-100 text-xs sm:text-sm text-slate-500">
          <p>
            For legal notices, terms inquiries, or formal correspondence, please email{' '}
            <a href="mailto:contact@internproven.in" className="text-[#187A63] font-semibold underline">
              contact@internproven.in
            </a>.
          </p>
          <p>
            For student support, account assistance, or submission reviews, please email{' '}
            <a href="mailto:support@internproven.in" className="text-[#187A63] font-semibold underline">
              support@internproven.in
            </a>. We aim to respond to support enquiries within 24 hours.
          </p>
        </section>
      </div>
    </PublicContentLayout>
  );
};

export default TermsOfService;
