import React from 'react';
import PublicContentLayout, { SeoProps } from '../../layouts/PublicContentLayout';

interface StudentGuidelinesProps {
  seo?: SeoProps;
}

export const StudentGuidelines: React.FC<StudentGuidelinesProps> = ({ seo }) => {
  return (
    <PublicContentLayout
      title="Student Guidelines & Code of Conduct"
      subtitle="Expectations for academic integrity, deliverable quality, constructive revisions, and community respect."
      badge="Academic Integrity"
      breadcrumbs={[{ label: 'Student Guidelines' }]}
      seo={seo}
      maxWidth="wide"
      lastUpdated="November 2026"
    >
      <div className="bg-white rounded-3xl p-8 sm:p-12 border border-slate-200/90 shadow-xs space-y-10 text-slate-700 leading-relaxed text-sm sm:text-base">
        {/* Section 1 */}
        <section className="space-y-4">
          <h2 className="text-xl sm:text-2xl font-bold text-[#142B4A]">
            1. Purpose and Educational Philosophy
          </h2>
          <p>
            The value of an InternProven certificate lies entirely in the authenticity of the skills you demonstrate. Our virtual internships simulate realistic workplace assignments where you tackle genuine business, engineering, and data problems.
          </p>
          <p>
            By adhering to these guidelines, students uphold the credibility of their own credentials, ensuring that every certificate, Skill Passport, and demonstration project accurately reflects real capability.
          </p>
        </section>

        {/* Section 2 */}
        <section className="space-y-4">
          <h2 className="text-xl sm:text-2xl font-bold text-[#142B4A]">
            2. Academic Honesty & Original Work
          </h2>
          <p>
            Every milestone deliverable submitted to the platform must represent your own individual effort and genuine comprehension:
          </p>
          <ul className="list-disc list-inside space-y-2 text-sm text-slate-600 pl-2">
            <li>
              <strong>Original Authorship:</strong> All submitted reports, code repositories, spreadsheets, and strategy memos must be produced by you. While referencing documentation, open-source libraries, and industry research is expected, external sources must be properly attributed.
            </li>
            <li>
              <strong>No Plagiarism:</strong> Copying deliverables from other students, reusing someone else's work, or submitting pre-made templates without substantial original work is strictly prohibited.
            </li>
            <li>
              <strong>No Solution Sharing:</strong> Distributing, sharing, publishing, or selling completed milestone answers, project files, or evaluator comments to other learners compromises academic integrity and violates our community standards.
            </li>
          </ul>
        </section>

        {/* Section 3 */}
        <section className="space-y-4">
          <h2 className="text-xl sm:text-2xl font-bold text-[#142B4A]">
            3. Responsible Use of Generative AI
          </h2>
          <p>
            Generative AI tools (such as large language models and code assistants) can be valuable learning aids when used responsibly. InternProven outlines clear boundaries for their use:
          </p>
          <div className="grid grid-cols-1 md:grid-cols-2 gap-4 pt-1">
            <div className="p-5 rounded-2xl bg-emerald-50/70 border border-emerald-200/80 space-y-2">
              <span className="text-xs font-bold uppercase tracking-wider text-[#187A63] block">
                Permitted Assistive Use
              </span>
              <ul className="list-disc list-inside space-y-1 text-xs sm:text-sm text-slate-600">
                <li>Brainstorming project outlines and research angles.</li>
                <li>Explaining complex algorithmic concepts or financial formulas.</li>
                <li>Debugging syntax errors or troubleshooting command-line issues.</li>
              </ul>
            </div>

            <div className="p-5 rounded-2xl bg-rose-50/70 border border-rose-200/80 space-y-2">
              <span className="text-xs font-bold uppercase tracking-wider text-rose-800 block">
                Prohibited Misuse
              </span>
              <ul className="list-disc list-inside space-y-1 text-xs sm:text-sm text-slate-600">
                <li>Directly pasting raw, machine-generated text as your assignment report.</li>
                <li>Submitting code or calculations you cannot explain or justify.</li>
                <li>Bypassing required hands-on problem solving through unverified automated outputs.</li>
              </ul>
            </div>
          </div>
        </section>

        {/* Section 4 */}
        <section className="space-y-4">
          <h2 className="text-xl sm:text-2xl font-bold text-[#142B4A]">
            4. Milestone Workflow, Rubrics, and Passing Standards
          </h2>
          <p>
            InternProven follows a structured, transparent assessment framework:
          </p>
          <ul className="list-disc list-inside space-y-2 text-sm text-slate-600 pl-2">
            <li>
              <strong>100-Point Rubrics:</strong> Every milestone assignment is graded against four transparent criteria (such as Technical Accuracy, Completeness, Documentation Quality, and Professional Presentation) scored up to 100 points.
            </li>
            <li>
              <strong>60-Point Passing Threshold:</strong> A cumulative score of 60 out of 100 is required to pass each milestone.
            </li>
            <li>
              <strong>Sequential Progression:</strong> Milestones are sequenced sequentially. Passing Milestone 1 unlocks Milestone 2, ensuring that foundational concepts are mastered before advanced deliverables are tackled.
            </li>
            <li>
              <strong>Unlimited Constructive Revisions:</strong> If your deliverable receives a score below 60, evaluators provide specific written feedback explaining what needs improvement. You are entitled to make revisions and resubmit your deliverable without any penalty or additional fee.
            </li>
          </ul>
        </section>

        {/* Section 5 */}
        <section className="space-y-4">
          <h2 className="text-xl sm:text-2xl font-bold text-[#142B4A]">
            5. Professional Presentation Habits
          </h2>
          <p>
            Part of professional readiness is learning to communicate results effectively. When submitting deliverables:
          </p>
          <ul className="list-disc list-inside space-y-2 text-sm text-slate-600 pl-2">
            <li>Format written reports cleanly with clear headings, organized paragraphs, and legible fonts.</li>
            <li>Structure spreadsheets with clearly labeled column headers, documented formula logic, and clean number formatting.</li>
            <li>Organize code repositories with clean commit messages, descriptive variable names, and a helpful repository README explaining how to run the project.</li>
          </ul>
        </section>

        {/* Section 6 */}
        <section className="space-y-4">
          <h2 className="text-xl sm:text-2xl font-bold text-[#142B4A]">
            6. Disciplinary Procedures
          </h2>
          <p>
            Violations of academic honesty, submission of copied work, or harassment of peers or evaluators will be handled through fair, documented procedures. Depending on severity, actions may include:
          </p>
          <ul className="list-disc list-inside space-y-1.5 text-sm text-slate-600 pl-2">
            <li>A mandatory resubmission requirement with original execution evidence.</li>
            <li>Disqualification or revocation of approved milestone progress.</li>
            <li>Suspension or permanent termination of the student account.</li>
            <li>Revocation and public invalidation of issued completion certificates.</li>
          </ul>
        </section>

        {/* Section 7 */}
        <section className="space-y-3 pt-6 border-t border-slate-100 text-xs sm:text-sm text-slate-500">
          <p>
            Have questions about submission requirements or evaluator feedback? Contact student support at{' '}
            <a href="mailto:support@internproven.in" className="text-[#187A63] font-semibold underline">
              support@internproven.in
            </a>. We aim to respond to support enquiries within 24 hours.
          </p>
        </section>
      </div>
    </PublicContentLayout>
  );
};

export default StudentGuidelines;
