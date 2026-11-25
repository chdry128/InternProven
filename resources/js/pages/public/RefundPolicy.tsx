import React from 'react';
import PublicContentLayout, { SeoProps } from '../../layouts/PublicContentLayout';

interface RefundPolicyProps {
  seo?: SeoProps;
}

export const RefundPolicy: React.FC<RefundPolicyProps> = ({ seo }) => {
  return (
    <PublicContentLayout
      title="Refund Policy"
      subtitle="Clear and fair terms regarding program enrollment fees, evaluation services, and refund requests."
      badge="Financial Transparency"
      breadcrumbs={[{ label: 'Refund Policy' }]}
      seo={seo}
      maxWidth="wide"
      lastUpdated="November 2026"
    >
      <div className="bg-white rounded-3xl p-8 sm:p-12 border border-slate-200/90 shadow-xs space-y-10 text-slate-700 leading-relaxed text-sm sm:text-base">
        {/* Section 1 */}
        <section className="space-y-4">
          <h2 className="text-xl sm:text-2xl font-bold text-[#142B4A]">
            1. Overview of Programs and Fees
          </h2>
          <p>
            At InternProven, we believe structured practical learning should remain accessible. Many of our virtual internship programs offer open access to curriculum outlines, syllabi, and assignment starter materials.
          </p>
          <p>
            Where program enrollment, mentor evaluation, or credential issuance fees apply, these charges directly support personalized rubric assessments by evaluators, secure cloud storage for student deliverables, and the maintenance of verifiable digital certificate records.
          </p>
        </section>

        {/* Section 2 */}
        <section className="space-y-4">
          <h2 className="text-xl sm:text-2xl font-bold text-[#142B4A]">
            2. Case-by-Case Refund Review
          </h2>
          <p>
            Refund requests are reviewed individually on a case-by-case basis. Because our programs involve digital curriculum access, evaluation infrastructure, and personalized evaluator reviews, determinations depend on the specific circumstances of each request.
          </p>
          <p>
            When evaluating a refund request, InternProven considers:
          </p>
          <ul className="list-disc list-inside space-y-2 text-sm text-slate-600 pl-2">
            <li>The status and confirmation of the initial payment.</li>
            <li>The extent of platform services, learning materials, or evaluator assessments already provided.</li>
            <li>Whether assignments have been submitted or evaluated against platform rubrics.</li>
            <li>Any technical, administrative, or extenuating issues encountered by the student.</li>
            <li>Applicable consumer rights and statutory legal requirements.</li>
          </ul>
        </section>

        {/* Section 3 */}
        <section className="space-y-4">
          <h2 className="text-xl sm:text-2xl font-bold text-[#142B4A]">
            3. How to Submit a Refund Request
          </h2>
          <p>
            Students wishing to request a refund must email our support team directly. To ensure prompt review and verification, please provide:
          </p>
          <div className="bg-slate-50 rounded-2xl p-6 border border-slate-200/80 space-y-3">
            <ul className="list-disc list-inside space-y-2 text-sm text-slate-700">
              <li><strong>Registered Email:</strong> The email address associated with your InternProven account.</li>
              <li><strong>Program Title:</strong> The exact internship program and batch you enrolled in.</li>
              <li><strong>Transaction Reference:</strong> The payment confirmation ID or transaction reference.</li>
              <li><strong>Reason for Request:</strong> A clear explanation of why you are requesting a refund.</li>
            </ul>
          </div>
          <p className="text-sm text-slate-600">
            Submit your request to{' '}
            <a href="mailto:support@internproven.in" className="text-[#187A63] font-semibold underline">
              support@internproven.in
            </a>{' '}
            with the subject line <code className="bg-slate-100 px-2 py-0.5 rounded text-slate-800">Refund Request — [Your Name]</code>. We aim to respond to support enquiries within 24 hours. Formal refund determinations are communicated directly to the student via their registered email address.
          </p>
        </section>

        {/* Section 4 */}
        <section className="space-y-4">
          <h2 className="text-xl sm:text-2xl font-bold text-[#142B4A]">
            4. Unsatisfactory Evaluation Scores & Resubmissions
          </h2>
          <p>
            Receiving a score below the 60-point passing threshold on an assignment deliverable does not constitute grounds for a refund. InternProven's learning model is designed around iterative growth: when an assignment does not meet passing criteria, evaluators provide constructive feedback, and students are entitled to revise and resubmit their work without additional evaluation charges.
          </p>
        </section>

        {/* Section 5 */}
        <section className="space-y-4">
          <h2 className="text-xl sm:text-2xl font-bold text-[#142B4A]">
            5. Duplicate or Accidental Transactions
          </h2>
          <p>
            In the event of an accidental duplicate transaction caused by a network interruption or technical anomaly, please notify{' '}
            <a href="mailto:support@internproven.in" className="text-[#187A63] font-semibold underline">
              support@internproven.in
            </a>{' '}
            with the relevant payment references. Confirmed duplicate charges will be resolved and refunded promptly upon verification.
          </p>
        </section>
      </div>
    </PublicContentLayout>
  );
};

export default RefundPolicy;
