import React from 'react';
import PublicContentLayout, { SeoProps } from '../../layouts/PublicContentLayout';

interface AccountDeletionProps {
  seo?: SeoProps;
}

export const AccountDeletion: React.FC<AccountDeletionProps> = ({ seo }) => {
  return (
    <PublicContentLayout
      title="Account & Data Deletion Policy"
      subtitle="How students can request the closure of their account and the deletion of personal data."
      badge="User Privacy & Rights"
      breadcrumbs={[{ label: 'Privacy Policy', href: '/privacy' }, { label: 'Account & Data Deletion' }]}
      seo={seo}
      maxWidth="wide"
      lastUpdated="November 2026"
    >
      <div className="bg-white rounded-3xl p-8 sm:p-12 border border-slate-200/90 shadow-xs space-y-10 text-slate-700 leading-relaxed text-sm sm:text-base">
        {/* Section 1 */}
        <section className="space-y-4">
          <h2 className="text-xl sm:text-2xl font-bold text-[#142B4A]">
            1. Right to Request Erasure
          </h2>
          <p>
            InternProven is committed to transparent data stewardship. Registered students have the right to request the closure of their account and the deletion of their personal information from our active databases.
          </p>
        </section>

        {/* Section 2 */}
        <section className="space-y-4">
          <h2 className="text-xl sm:text-2xl font-bold text-[#142B4A]">
            2. How to Submit a Deletion Request
          </h2>
          <p>
            To initiate an account closure and personal data deletion request:
          </p>
          <div className="bg-slate-50 rounded-2xl p-6 border border-slate-200/80 space-y-4">
            <div className="flex items-start gap-3">
              <span className="w-6 h-6 rounded-full bg-[#187A63] text-white flex items-center justify-center font-bold text-xs shrink-0 mt-0.5">
                1
              </span>
              <div>
                <strong className="text-slate-900 block text-sm">Send an Email from Your Registered Address</strong>
                <p className="text-xs sm:text-sm text-slate-600 mt-0.5">
                  Email <a href="mailto:support@internproven.in" className="text-[#187A63] font-semibold underline">support@internproven.in</a> with the subject line <code className="bg-slate-100 px-2 py-0.5 rounded text-slate-800">Account Deletion Request — [Your Name]</code>. For security and identity verification, the request must be sent directly from the email address registered to your InternProven account.
                </p>
              </div>
            </div>

            <div className="flex items-start gap-3">
              <span className="w-6 h-6 rounded-full bg-[#187A63] text-white flex items-center justify-center font-bold text-xs shrink-0 mt-0.5">
                2
              </span>
              <div>
                <strong className="text-slate-900 block text-sm">Verification Confirmation</strong>
                <p className="text-xs sm:text-sm text-slate-600 mt-0.5">
                  Our support team will verify your identity to prevent fraudulent, unauthorized, or accidental deletion of student records. We aim to respond to support enquiries within 24 hours.
                </p>
              </div>
            </div>

            <div className="flex items-start gap-3">
              <span className="w-6 h-6 rounded-full bg-[#187A63] text-white flex items-center justify-center font-bold text-xs shrink-0 mt-0.5">
                3
              </span>
              <div>
                <strong className="text-slate-900 block text-sm">Processing & Closure</strong>
                <p className="text-xs sm:text-sm text-slate-600 mt-0.5">
                  Upon verification, your active student account will be closed, and personal profile information will be purged from active systems.
                </p>
              </div>
            </div>
          </div>
        </section>

        {/* Section 3 */}
        <section className="space-y-4">
          <h2 className="text-xl sm:text-2xl font-bold text-[#142B4A]">
            3. What Data Is Deleted and Operational Retentions
          </h2>
          <p>
            When an account is deleted:
          </p>
          <ul className="list-disc list-inside space-y-2 text-sm text-slate-600 pl-2">
            <li><strong>Active Profile & Login Credentials:</strong> Your account password hash, phone number, WhatsApp number, college affiliation, and active session tokens are permanently removed from our active database.</li>
            <li><strong>Private Draft Deliverables:</strong> In-progress submission drafts and temporary project uploads are purged.</li>
          </ul>
          <div className="p-4 rounded-xl bg-slate-50 border border-slate-200/80 text-xs sm:text-sm text-slate-600 space-y-2">
            <strong className="block text-slate-900 font-bold">Operational, Integrity, & Legal Retention Limitations:</strong>
            <p>
              InternProven does not make false promises of instantaneous deletion across all archived systems. In accordance with applicable consumer law, accounting regulations, and platform verification integrity:
            </p>
            <ul className="list-disc list-inside space-y-1 text-slate-600 pl-1">
              <li><strong>Public Credential Verification Records:</strong> If you have completed a program and earned an official certificate, the immutable credential verification record (credential ID, program title, date, and verified competencies) is retained on our registry to prevent fraud and enable third parties to verify legitimate historical achievements.</li>
              <li><strong>Transaction & Accounting Records:</strong> Records of financial payments, invoice references, and refund determinations are retained for the statutory period required by tax and accounting laws.</li>
              <li><strong>Server Backups:</strong> Residual data in routine encrypted disaster-recovery backups is securely overwritten in the regular backup lifecycle.</li>
            </ul>
          </div>
        </section>

        {/* Section 4 */}
        <section className="space-y-4">
          <h2 className="text-xl sm:text-2xl font-bold text-[#142B4A]">
            4. Irreversibility Notice
          </h2>
          <div className="p-4 rounded-xl bg-rose-50 border border-rose-200/80 text-xs sm:text-sm text-rose-900 space-y-1.5">
            <strong>Warning:</strong> Account deletion is permanent and cannot be undone. Any active program enrollments, milestone progress percentages, and private draft deliverables will be irrevocably deleted.
          </div>
        </section>

        {/* Section 5 */}
        <section className="space-y-3 pt-6 border-t border-slate-100 text-xs sm:text-sm text-slate-500">
          <p>
            For assistance with account deletion or data subject requests, please contact{' '}
            <a href="mailto:support@internproven.in" className="text-[#187A63] font-semibold underline">
              support@internproven.in
            </a>. We aim to respond to support enquiries within 24 hours.
          </p>
        </section>
      </div>
    </PublicContentLayout>
  );
};

export default AccountDeletion;
