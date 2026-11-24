<?php

namespace Database\Seeders;

use App\Models\Enrollment;
use App\Models\Internship;
use App\Models\Submission;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EnvironmentalResearchCurriculumSeeder extends Seeder
{
    /**
     * Run the database seeds to install the complete 8-assignment Environmental Science & Sustainability Research curriculum.
     */
    public function run(): void
    {
        DB::transaction(function () {
            // 1. Locate and update the Environmental Science & Sustainability Research Internship
            $internship = Internship::where('id', 'int_jr_env_01')
                ->orWhere('slug', 'environmental-science-sustainability-research')
                ->first();

            if (!$internship) {
                $internship = new Internship();
                $internship->id = 'int_jr_env_01';
            }

            $internship->fill([
                'title' => 'Environmental Science & Sustainability Research',
                'slug' => 'environmental-science-sustainability-research',
                'discipline' => 'Environmental Science & Sustainability',
                'level' => 'Beginner',
                'estimated_duration' => '4 weeks',
                'weekly_effort' => '5–7 hours per week',
                'total_tasks' => 8,
                'status' => 'published',
                'featured' => true,
                'recommended' => true,
                'instructor_name' => 'Er. Sneha Bhattarai',
                'instructor_title' => 'Senior Environmental Scientist & Sustainability Practice Lead',
                'instructor_organization' => 'Himalayan Sustainability Research Initiative (HSRI)',
                'description' => 'A structured 4-week guided environmental research internship designed specifically for Nepal’s +2 Science (Grade 11–12) students and young environmental advocates. As a Junior Environmental Research Assistant with the fictional Himalayan Sustainability Research Initiative (HSRI), you will investigate household waste management, circular economy principles, and practical sustainability in an urban Nepali community. Through desk-based inquiry, you will formulate a clear research question, evaluate global and national environmental literature, design a non-invasive waste audit protocol, clean and organize audit data in spreadsheets, calculate waste generation metrics, create publication-grade environmental charts, formulate actionable community sustainability interventions, and author an academic environmental research report and poster presentation.',
                'learning_outcomes' => [
                    'Identify municipal solid waste challenges and formulate manageable, evidence-based research questions',
                    'Conduct systematic environmental literature reviews and evaluate institutional sources (UNEP, World Bank, CBS Nepal)',
                    'Design non-invasive household waste audit protocols with strict student safety rules and bias mitigations',
                    'Document environmental data schemas using standard units (kg/week) and international data dictionaries',
                    'Audit, clean, and organize raw environmental datasets while maintaining a transparent assumption log',
                    'Perform quantitative spreadsheet analysis to calculate total generation, per-capita output, and waste category percentages',
                    'Generate clear environmental charts and figures illustrating waste composition and segregation behavior',
                    'Formulate evidence-based community sustainability recommendations with resource budgets and impact indicator frameworks',
                    'Synthesize findings into an academic environmental mini research report and poster presentation',
                ],
                'prerequisites' => [
                    'Secondary school / +2 science foundation (Grade 11 or 12 environmental science, biology, or general science enthusiasm)',
                    'Interest in urban ecology, solid waste management, circular economy, and community sustainability',
                    'Access to a computer with basic spreadsheet software (Microsoft Excel, Google Sheets, or LibreOffice Calc)',
                ],
            ]);
            $internship->save();

            // 2. Define the exact 8 curriculum milestones
            $curriculum = $this->getCurriculumData($internship->id);
            $newCurriculumIds = array_column($curriculum, 'id');

            foreach ($curriculum as $taskData) {
                Task::updateOrCreate(
                    ['id' => $taskData['id']],
                    $taskData
                );
            }

            // Clean up obsolete tasks (e.g. task_jr_env_01 .. task_jr_env_10) with no submissions
            $obsoleteTasks = Task::where('internship_id', $internship->id)
                ->whereNotIn('id', $newCurriculumIds)
                ->get();

            foreach ($obsoleteTasks as $oldTask) {
                Submission::where('task_id', $oldTask->id)->delete();
                $oldTask->delete();
            }

            // 3. Re-synchronize total_tasks count on internship
            $actualCount = Task::where('internship_id', $internship->id)->count();
            $internship->update(['total_tasks' => $actualCount]);

            // 4. Ensure test student (User 1 - Abhay Sharma) is enrolled
            $testStudent = User::where('email', 'abhay@example.com')->first();
            if ($testStudent) {
                Enrollment::firstOrCreate(
                    [
                        'user_id' => $testStudent->id,
                        'internship_id' => $internship->id,
                    ],
                    [
                        'status' => 'in_progress',
                        'enrolled_at' => now(),
                        'completed_tasks' => 0,
                        'progress_percent' => 0.0,
                    ]
                );
            }

            // 5. Update progress calculations for enrolled students
            $enrollments = Enrollment::where('internship_id', $internship->id)->get();
            foreach ($enrollments as $enrollment) {
                $approvedCount = Submission::where('user_id', $enrollment->user_id)
                    ->where('internship_id', $internship->id)
                    ->where('status', 'approved')
                    ->distinct('task_id')
                    ->count('task_id');

                $enrollment->completed_tasks = $approvedCount;
                $enrollment->progress_percent = min(100.0, round(($approvedCount / max(1, $actualCount)) * 100, 2));
                $enrollment->save();
            }
        });
    }

    /**
     * Complete 8-assignment curriculum data for Himalayan Sustainability Research Initiative.
     */
    private function getCurriculumData(string $internshipId): array
    {
        return [
            // =========================================================================
            // ASSIGNMENT 01 — Understanding Environmental Problems and Research Questions
            // =========================================================================
            [
                'id' => 'task_env_01',
                'internship_id' => $internshipId,
                'task_number' => 1,
                'title' => 'Understanding Environmental Problems and Research Questions',
                'short_description' => 'Explore the urban waste challenge in Nepal, distinguish observation from evidence and opinion, identify a manageable sustainability problem, and formulate a clear research question and objectives.',
                'background_context' => "Welcome to the Himalayan Sustainability Research Initiative (HSRI)! You are joining our environmental research practice in Kathmandu as a Junior Environmental Research Assistant Intern.\n\nSupervisor Guidance from Er. Sneha Bhattarai (Sustainability Practice Lead):\n'Welcome to the sustainability group! In environmental science, solving crises begins with clear problem definition. Across municipalities in Nepal, thousands of tons of unsegregated waste are trucked directly to overflowing landfills like Sisdole and Bancharedanda, polluting waterways and emitting greenhouse gases. Your first assignment is to review our research context, distinguish between subjective opinions and measurable environmental evidence, identify a specific problem in household waste management, and formulate a sharp research question.'",
                'instructions' => "### Objective
Understand the fundamentals of environmental science and urban waste management, distinguish empirical evidence from opinion, identify an investigable sustainability problem in the simulated Nepali community, and formulate one clear research question with realistic objectives.

### Supervisor Guidance
*\"A strong environmental research question is never a broad complaint like 'Why is garbage everywhere?'. Instead, frame an inquiry grounded in measurable parameters: 'What proportion of household waste in an urban Nepali community consists of compostable organics versus recyclables, and how significantly does source segregation divert waste from municipal landfills?' Focus on evidence.\"* — **Er. Sneha Bhattarai, Sustainability Practice Lead**

### Why This Work Matters
Environmental policy often fails because of vague assumptions rather than empirical data. By defining precise, measurable research questions, environmental scientists can pinpoint exactly where interventions—such as decentralized composting or recycling incentives—can achieve the greatest ecological impact.

### Step-by-Step Instructions
1. **Download Project Resources**:
   - Download *HSRI_Waste_Management_Dataset_README_and_Attribution.pdf* and *HSRI_Environmental_Problem_and_Research_Question_Worksheet.docx*.
2. **Review the Urban Waste Management Context**:
   - Examine the challenge: organic waste dominance (50%–65%), mixed collection, open burning, and overburdened landfill infrastructure.
3. **Differentiate Core Scientific Concepts**:
   - Explicitly define and distinguish Observation, Assumption, Empirical Evidence, and Personal Opinion.
4. **Identify a Specific Sustainability Problem**:
   - Select a targeted issue in the simulated community (e.g., lack of source segregation leading to high organic landfill burden, or plastic packaging accumulation in mixed waste).
5. **Formulate Your Research Question**:
   - Ensure your question is Feasible, Focused, Evidence-Based, and Actionable.
6. **Define Research Objectives**:
   - Formulate at least two specific, measurable research objectives aligned with your question.
7. **Author the Environmental Problem Brief**:
   - Write a 2-3 page document detailing the environmental challenge, research question, objectives, and ecological rationale.

### Deliverables
- Completed Environmental Problem & Research Question Worksheet (`DOCX`).
- Environmental Problem Brief & Research Objectives Proposal (`PDF` or `DOCX`).

### Acceptance Criteria
- Clear, unambiguous environmental research question grounded in measurable variables.
- At least two well-aligned, realistic research objectives.
- Rigorous distinction between empirical evidence and subjective opinion.
- Clear contextualization in urban Nepali municipal waste challenges.",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'document',
                'deliverables' => [
                    'Environmental Problem & Research Question Worksheet in DOCX',
                    'Environmental Problem Brief & Research Objectives Proposal in PDF or DOCX',
                ],
                'rubric' => [
                    ['criterion' => 'Environmental Problem Definition & Context', 'title' => 'Environmental Problem Definition & Context', 'points' => 25, 'maxScore' => 25, 'description' => 'Precision and relevance in defining municipal solid waste challenges in urban Nepal.'],
                    ['criterion' => 'Research Question Clarity & Focus', 'title' => 'Research Question Clarity & Focus', 'points' => 30, 'maxScore' => 30, 'description' => 'Unambiguous, investigable question focused on measurable waste management variables.'],
                    ['criterion' => 'Research Objectives & Scope Alignment', 'title' => 'Research Objectives & Scope Alignment', 'points' => 25, 'maxScore' => 25, 'description' => 'Realistic, logically structured objectives capable of being addressed with audit data.'],
                    ['criterion' => 'Scientific Rigor & Professional Layout', 'title' => 'Scientific Rigor & Professional Layout', 'points' => 20, 'maxScore' => 20, 'description' => 'Clear distinction between evidence and opinion, proper structure, and academic terminology.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 1 — Problem Definition',
                    'team' => 'Environmental Science & Sustainability',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => false,
                    'accepted_file_types' => ['.docx', '.pdf'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'HSRI_Waste_Management_Dataset_README_and_Attribution.pdf', 'title' => 'Dataset README & Project Dossier (PDF)', 'size' => '8 KB'],
                        ['filename' => 'HSRI_Environmental_Problem_and_Research_Question_Worksheet.docx', 'title' => 'Problem & Question Worksheet (DOCX)', 'size' => '3 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'United Nations Environment Programme (UNEP): Solid Waste Management Overview', 'url' => 'https://www.unep.org/explore-topics/resource-efficiency/what-we-do/cities/solid-waste-management', 'type' => 'Global Environmental Standard'],
                        ['title' => 'World Bank: Solid Waste Management Brief and Solutions', 'url' => 'https://www.worldbank.org/en/topic/urbandevelopment/brief/solid-waste-management', 'type' => 'Institutional Resource'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 02 — Environmental Literature Review and Source Evaluation
            // =========================================================================
            [
                'id' => 'task_env_02',
                'internship_id' => $internshipId,
                'task_number' => 2,
                'title' => 'Environmental Literature Review and Source Evaluation',
                'short_description' => 'Review and evaluate authoritative environmental reports (UNEP, World Bank, ADB, CBS Nepal), compile a source evaluation matrix, identify information gaps, and distinguish global frameworks from local realities.',
                'background_context' => "Environmental scientists must build upon established research. Understanding waste generation benchmarks and policy precedents prevents researchers from reinventing the wheel.\n\nSupervisor Guidance from Er. Sneha Bhattarai:\n'When studying waste in Nepal, you will encounter both international circular economy frameworks and domestic government baseline surveys. Your task is to evaluate five authoritative sources—including UNEP Global Waste Outlook, World Bank What a Waste 2.0, and Nepal CBS baseline studies. Evaluate their methodologies, credibility, and findings, and identify what critical information is missing at the household neighborhood level.'",
                'instructions' => "### Objective
Identify, evaluate, and synthesize credible environmental research sources regarding solid waste management, waste segregation, and circular economy principles, compile a Source Evaluation Table, and author a literature review synthesis.

### Supervisor Guidance
*\"Always evaluate who published the data and what methodology was used. A municipal survey based on unverified verbal interviews is helpful, but direct physical characterization studies provide much stronger empirical evidence. Learn to evaluate source authority critically.\"* — **Er. Sneha Bhattarai, Sustainability Practice Lead**

### Step-by-Step Instructions
1. **Download the Literature Review Template**:
   - Download *HSRI_Literature_Review_and_Source_Evaluation_Table.xlsx*.
2. **Review Open-Access Environmental Publications**:
   - Examine the 5 provided institutional and peer-reviewed works (UNEP Global Waste Outlook, ADB Solid Waste in Nepal, CBS Nepal Baseline Survey, Dangi et al. Kathmandu characterization, World Bank What a Waste 2.0).
3. **Populate the Source Evaluation Table**:
   - For each source, record: Full Citation (APA 7th), Source Type, Key Environmental Findings, Methodology, Credibility Score (1–5), Identified Information Gap, and Relevance to your Research Question.
4. **Distinguish Global vs. Nepal Context**:
   - Clearly delineate global circular economy benchmarks (e.g. European recycling rates) from local urban constraints in Nepal (e.g. lack of municipal composting infrastructure, high moisture organic content).
5. **Author the Literature Review Synthesis**:
   - Write a 2-3 page document synthesizing previous research, explaining how prior findings inform your research question, and providing full APA references.

### Deliverables
- Completed Literature Review & Source Evaluation Table (`XLSX`).
- Literature Review Synthesis Document with APA Reference List (`PDF` or `DOCX`).

### Acceptance Criteria
- At least 5 authoritative, credible environmental sources evaluated (no unverified blogs or fabricated references).
- Thorough evaluation of methodologies and source credibility scores.
- Insightful identification of information gaps in urban Nepali waste research.
- Full bibliographic citations formatted consistently in APA 7th edition style.",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'document',
                'deliverables' => [
                    'Literature Review & Source Evaluation Table in XLSX',
                    'Literature Review Synthesis Document with APA References in PDF or DOCX',
                ],
                'rubric' => [
                    ['criterion' => 'Source Credibility & Authority', 'title' => 'Source Credibility & Authority', 'points' => 25, 'maxScore' => 25, 'description' => 'Rigorous selection of authoritative multilateral, government, and peer-reviewed sources.'],
                    ['criterion' => 'Synthesis of Waste Management Literature', 'title' => 'Synthesis of Waste Management Literature', 'points' => 30, 'maxScore' => 30, 'description' => 'Coherent thematic synthesis connecting waste composition, segregation, and circular economy.'],
                    ['criterion' => 'Information Gap Identification', 'title' => 'Information Gap Identification', 'points' => 25, 'maxScore' => 25, 'description' => 'Insightful identification of what previous research leaves unaddressed at community scale.'],
                    ['criterion' => 'Citation Integrity & Academic Style', 'title' => 'Citation Integrity & Academic Style', 'points' => 20, 'maxScore' => 20, 'description' => 'Zero fabricated references; precise APA 7th edition bibliographic formatting.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 1 — Literature Review',
                    'team' => 'Environmental Science & Sustainability',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => false,
                    'accepted_file_types' => ['.xlsx', '.docx', '.pdf'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'HSRI_Literature_Review_and_Source_Evaluation_Table.xlsx', 'title' => 'Literature Review Table (XLSX)', 'size' => '2 KB'],
                        ['filename' => 'HSRI_Waste_Management_Dataset_README_and_Attribution.pdf', 'title' => 'Dataset README & Project Dossier (PDF)', 'size' => '8 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'UN-Habitat: Waste Wise Cities Tool for Municipal Waste Data', 'url' => 'https://unhabitat.org/waste-wise-cities', 'type' => 'Methodology Framework'],
                        ['title' => 'Central Bureau of Statistics (CBS) Nepal: Environment & Waste Statistics', 'url' => 'https://cbs.gov.np', 'type' => 'National Data Portal'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 03 — Environmental Research Ethics and Study Design
            // =========================================================================
            [
                'id' => 'task_env_03',
                'internship_id' => $internshipId,
                'task_number' => 3,
                'title' => 'Environmental Research Ethics and Study Design',
                'short_description' => 'Design an ethical, desk-based household waste audit study and protocol across four simulated urban clusters, incorporating non-invasive standards, student safety rules, and sampling bias mitigations.',
                'background_context' => "Environmental research involving communities requires strict ethical protocols. Researchers must respect household privacy, avoid personal data exposure, and guarantee absolute physical safety for student investigators.\n\nSupervisor Guidance from Er. Sneha Bhattarai:\n'Because this is an educational research internship for secondary students, you are NOT going out to sort garbage or visiting municipal dumpsites. Your task is to design a professional, non-invasive study plan: stratifying 65 households across four neighborhood clusters, establishing standardized weighing protocols using color-coded bags, protecting resident anonymity, and recognizing observational biases like the Hawthorne effect.'",
                'instructions' => "### Objective
Design a standardized, desk-based household waste audit methodology and study design across four neighborhood clusters, ensuring strict adherence to environmental research ethics, student safety mandates, and sampling bias mitigation.

### Supervisor Guidance
*\"A sound sampling design controls for confounding factors. In waste research, household size and neighborhood density dramatically affect generation. A 2-person apartment generates very different quantities than an 8-person multi-generational home. Design your study plan to account for these variables.\"* — **Er. Sneha Bhattarai, Sustainability Practice Lead**

### Step-by-Step Instructions
1. **Download Protocol Templates**:
   - Download *HSRI_Study_Design_and_Waste_Audit_Protocol_Template.docx* and *HSRI_Household_Waste_Audit_Data_Recording_Sheet.xlsx*.
2. **Define Study Scope & Spatial Stratification**:
   - Detail the four neighborhood clusters: Cluster A (dense urban core apartments), Cluster B (middle-income suburban homes), Cluster C (traditional cluster with temple garden), and Cluster D (mixed rental fringe).
3. **Formulate the Waste Audit Protocol**:
   - Define non-invasive audit parameters: color-coded bag distribution (Green = Organic, Blue = Recyclable, Red = Sanitary), digital spring balance weighing, 7-day monitoring interval, zero direct contact with hazardous waste.
4. **Integrate Privacy & Ethical Safeguards**:
   - Mandate complete household anonymization (H-001 to H-065), informed consent simulation, and zero collection of personal identifiable information.
5. **Identify Sampling Biases & Mitigations**:
   - Address the Hawthorne effect (temporary behavioral changes during monitoring), self-reporting bias, and seasonal variation.
6. **Author the Study Plan & Safety Statement**:
   - Compile a 3-4 page document combining the study methodology, audit protocol, safety statement, and data-recording sheet.

### Deliverables
- Research Study Design & Methodology Plan (`PDF` or `DOCX`).
- Non-Invasive Household Waste Audit Protocol (`PDF` or `DOCX`).
- Sample Household Waste Audit Data Recording Sheet (`XLSX`).
- Ethics, Safety & Limitations Statement (`PDF` or `DOCX`).

### Accepted Formats
PDF, DOCX, XLSX.

### Acceptance Criteria
- Complete stratification across the four residential neighborhood clusters.
- Rigorous non-invasive waste audit protocol with clear measurement standardization.
- Strict compliance with student safety mandates (zero physical dumpsite visits, zero garbage handling).
- Comprehensive identification of sampling biases and realistic mitigation approaches.",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'document',
                'deliverables' => [
                    'Research Study Design & Methodology Plan in PDF or DOCX',
                    'Household Waste Audit Protocol in PDF or DOCX',
                    'Household Waste Audit Data Recording Sheet in XLSX',
                    'Ethics, Safety & Limitations Statement in PDF or DOCX',
                ],
                'rubric' => [
                    ['criterion' => 'Study Design & Household Stratification', 'title' => 'Study Design & Household Stratification', 'points' => 30, 'maxScore' => 30, 'description' => 'Logical spatial stratification across neighborhood clusters and household size profiles.'],
                    ['criterion' => 'Waste Audit Protocol Rigor & Standardization', 'title' => 'Waste Audit Protocol Rigor & Standardization', 'points' => 25, 'maxScore' => 25, 'description' => 'Clear non-invasive measurement protocols, color-coded bag procedures, and weighing standards.'],
                    ['criterion' => 'Ethical Safeguards & Student Safety Compliance', 'title' => 'Ethical Safeguards & Student Safety Compliance', 'points' => 25, 'maxScore' => 25, 'description' => 'Complete anonymization, zero hazardous waste handling, and age-appropriate safety compliance.'],
                    ['criterion' => 'Sampling Bias Awareness & Mitigations', 'title' => 'Sampling Bias Awareness & Mitigations', 'points' => 20, 'maxScore' => 20, 'description' => 'Mature awareness of Hawthorne effect, self-reporting bias, and temporal sampling constraints.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 2 — Study Design & Ethics',
                    'team' => 'Environmental Science & Sustainability',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => false,
                    'accepted_file_types' => ['.docx', '.pdf', '.xlsx'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'HSRI_Study_Design_and_Waste_Audit_Protocol_Template.docx', 'title' => 'Study Design & Protocol Template (DOCX)', 'size' => '3 KB'],
                        ['filename' => 'HSRI_Household_Waste_Audit_Data_Recording_Sheet.xlsx', 'title' => 'Waste Audit Recording Sheet (XLSX)', 'size' => '2 KB'],
                        ['filename' => 'HSRI_Waste_Management_Dataset_README_and_Attribution.pdf', 'title' => 'Dataset README & Project Dossier (PDF)', 'size' => '8 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'Zero Waste Europe: Waste Characterization Methodology Guidelines', 'url' => 'https://zerowasteeurope.eu', 'type' => 'Methodology Framework'],
                        ['title' => 'Nepal Solid Waste Management Act (2068/2011): Legislative Summary', 'url' => 'https://lawcommission.gov.np', 'type' => 'National Regulation'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 04 — Environmental Dataset Acquisition and Documentation
            // =========================================================================
            [
                'id' => 'task_env_04',
                'internship_id' => $internshipId,
                'task_number' => 4,
                'title' => 'Environmental Dataset Acquisition and Documentation',
                'short_description' => 'Acquire and explore the supplied 65-household urban waste dataset, investigate environmental data schemas, and compile a comprehensive Environmental Data Dictionary.',
                'background_context' => "Environmental science depends on transparent, well-documented datasets. Without precise definitions of measurement units, waste categories, and collection routes, datasets cannot be compared or audited.\n\nSupervisor Guidance from Er. Sneha Bhattarai:\n'We have provided a ready-to-use 65-household waste generation dataset capturing organic, plastic, paper, glass, metal, and hazardous waste streams in our simulated ward. You do not need to download massive files or write code. Your job is to inspect the data columns, understand how weights in kilograms are recorded, explore how international frameworks document waste streams, and create an authoritative Data Dictionary.'",
                'instructions' => "### Objective
Examine the supplied urban household waste dataset, understand environmental measurement units (kg/week), differentiate measured vs. simulated data, document licensing and attribution, and author a comprehensive Environmental Data Dictionary.

### Supervisor Guidance
*\"A dataset is only as credible as its documentation. If a column says 'plastic_waste_kg', what types of plastic does it include? Are milk pouches and PET bottles counted together? Your Data Dictionary explains the boundaries and units of every single field.\"* — **Er. Sneha Bhattarai, Sustainability Practice Lead**

### Step-by-Step Instructions
1. **Download the Dataset & Data Dictionary Template**:
   - Download *HSRI_Urban_Household_Waste_Original_Dataset.csv* (or `.xlsx`) and *HSRI_Environmental_Data_Dictionary_Template.xlsx*.
2. **Inspect the Dataset Structure**:
   - Review all 65 household records across Clusters A, B, C, and D, examining household sizes, waste category weights, segregation flags, and disposal methods.
3. **Examine Measurement Units & Categorization**:
   - Verify units: all waste streams are recorded in kilograms per week (kg/week); total waste is the sum of the six individual streams.
4. **Author the Environmental Data Dictionary**:
   - Complete the 15-field Data Dictionary defining: Column Name, Data Type, Measurement Unit, Allowed Range, Description, Environmental Significance, and Null-Handling Rules.
5. **Document Data Provenance & Limitations**:
   - Write a short memo detailing the dataset provenance, Creative Commons licensing (CC BY-NC 4.0), simulated educational status, and relevance to your research question.

### Deliverables
- Original Dataset Reference (`CSV` or `XLSX`).
- Completed Environmental Data Dictionary (`XLSX`).
- Dataset Source Attribution & Scope Memo (`PDF` or `DOCX`).

### Accepted Formats
CSV, XLSX, PDF, DOCX.

### Acceptance Criteria
- Complete definition of all 15 dataset fields with valid data types, units, and environmental descriptions.
- Clear attribution statement acknowledging HSRI and educational simulation status.
- Accurate explanation of waste stream boundaries (e.g. organic vs. recyclable vs. hazardous).
- Logical connection between dataset variables and the student's research question.",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'spreadsheet',
                'deliverables' => [
                    'Original Dataset in CSV or XLSX',
                    'Environmental Data Dictionary in XLSX',
                    'Dataset Source Attribution & Scope Memo in PDF or DOCX',
                ],
                'rubric' => [
                    ['criterion' => 'Data Dictionary Completeness & Precision', 'title' => 'Data Dictionary Completeness & Precision', 'points' => 30, 'maxScore' => 30, 'description' => 'Exhaustive definition of all 15 fields, data types, measurement units, and null rules.'],
                    ['criterion' => 'Waste Stream & Metric Understanding', 'title' => 'Waste Stream & Metric Understanding', 'points' => 25, 'maxScore' => 25, 'description' => 'Accurate comprehension of physical waste categories, segregation indicators, and per-capita units.'],
                    ['criterion' => 'Attribution & Simulation Transparency', 'title' => 'Attribution & Simulation Transparency', 'points' => 25, 'maxScore' => 25, 'description' => 'Clear attribution to HSRI, simulated status acknowledgment, and educational licensing.'],
                    ['criterion' => 'Relevance to Research Question', 'title' => 'Relevance to Research Question', 'points' => 20, 'maxScore' => 20, 'description' => 'Logical mapping of dataset attributes to the student’s independent and dependent variables.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 2 — Data Acquisition & Schema',
                    'team' => 'Environmental Science & Sustainability',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => false,
                    'accepted_file_types' => ['.csv', '.xlsx', '.pdf', '.docx'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'HSRI_Urban_Household_Waste_Original_Dataset.csv', 'title' => 'Household Waste Original Dataset (CSV)', 'size' => '8 KB'],
                        ['filename' => 'HSRI_Urban_Household_Waste_Original_Dataset.xlsx', 'title' => 'Household Waste Original Dataset (XLSX)', 'size' => '8 KB'],
                        ['filename' => 'HSRI_Environmental_Data_Dictionary_Template.xlsx', 'title' => 'Environmental Data Dictionary Template (XLSX)', 'size' => '2 KB'],
                        ['filename' => 'HSRI_Waste_Management_Dataset_README_and_Attribution.pdf', 'title' => 'Dataset README & Project Dossier (PDF)', 'size' => '8 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'World Bank Open Data: What a Waste Global Database', 'url' => 'https://datacatalog.worldbank.org/search/dataset/0038030', 'type' => 'Open Data Repository'],
                        ['title' => 'UNEP: Measuring Municipal Solid Waste — Practical Guidance', 'url' => 'https://www.unep.org', 'type' => 'Measurement Guide'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 05 — Environmental Data Organization and Quality Assessment
            // =========================================================================
            [
                'id' => 'task_env_05',
                'internship_id' => $internshipId,
                'task_number' => 5,
                'title' => 'Environmental Data Organization and Quality Assessment',
                'short_description' => 'Audit the raw waste dataset for 6 data defects (missing weight, missing disposal method, duplicate record, date formatting, lowercase flag, string typo), prepare a cleaned dataset, and document all changes in an audit log.',
                'background_context' => "Real-world environmental data is prone to recording flaws: scales lose calibration, data entry operators make typos, and entries get duplicated during consolidation.\n\nSupervisor Guidance from Er. Sneha Bhattarai:\n'Never alter your raw data file directly! Maintain your original dataset untouched, create a duplicate working copy, inspect every record, and log every correction in our Data Quality Audit Log. When you notice that household H-012 has a blank plastic weight, or that H-034 is an identical duplicate of H-033, determine your scientific remediation rationale and document it transparently.'",
                'instructions' => "### Objective
Inspect and audit the raw urban household waste dataset for data quality defects, preserve the original raw dataset, produce a clean version, and compile a transparent Data Quality Audit Log.

### Supervisor Guidance
*\"Scientific integrity means accounting for every number you alter. If you impute a missing plastic weight based on neighborhood averages and total waste, or delete a duplicate row, you must record your evidence and assumptions. That transparency is what makes research defensible.\"* — **Er. Sneha Bhattarai, Sustainability Practice Lead**

### Step-by-Step Instructions
1. **Preserve Raw Dataset**:
   - Keep your original untouched file: `HSRI_Urban_Household_Waste_Original_Dataset.csv` / `.xlsx`.
   - Save a working copy: `HSRI_Household_Waste_Cleaned_[YourName].xlsx`.
2. **Download the Cleaning Log Template**:
   - Download *HSRI_Data_Quality_Assessment_and_Cleaning_Log.xlsx*.
3. **Execute Systematic Data Audit**:
   - Missing numeric value: Identify blank in `plastic_waste_kg` for H-012.
   - Missing categorical value: Identify blank in `primary_disposal_method` for H-027.
   - Duplicate entry: Identify identical duplicate row H-034 (copy of H-033).
   - Date format anomaly: Identify slash format `2026/W14` in H-045.
   - Capitalization inconsistency: Identify lowercase `yes` in `segregation_practiced` for H-052.
   - String typographic error: Identify typo `Municpal Truck` in H-061.
4. **Implement Justified Corrections**:
   - Impute missing values logically (e.g. impute 2.0 kg for H-012 matching cluster mean and total; impute 'Municipal Truck Collection' for H-027; delete duplicate H-034; standardize ISO date; normalize capitalization to 'Yes'; correct typo).
5. **Populate the Data Cleaning Log**:
   - Record Defect ID, Household ID, Field Affected, Original Value, Action Taken, Cleaned Value, and Scientific Justification for all 6 defects.
6. **Author Data Quality Assessment Report**:
   - Write a 2-page report detailing the audit methodology, defect summary, assumptions made, and data integrity verification.

### Deliverables
- Original Untouched Dataset (`CSV` or `XLSX`).
- Cleaned Environmental Dataset (`CSV` or `XLSX`).
- Completed Data Quality Audit & Cleaning Log (`XLSX`).
- Data Quality Assessment & Assumptions Report (`PDF` or `DOCX`).

### Accepted Formats
CSV, XLSX, PDF, DOCX.

### Acceptance Criteria
- Original raw dataset preserved completely unaltered.
- Identification and reasoned remediation of all 6 data quality defects.
- Transparent audit log explaining scientific assumptions and imputations.
- Cleaned dataset free of formatting discrepancies, ready for quantitative analysis.",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'spreadsheet',
                'deliverables' => [
                    'Original Dataset in CSV or XLSX',
                    'Cleaned Dataset in CSV or XLSX',
                    'Data Quality Audit & Cleaning Log in XLSX',
                    'Data Quality Assessment & Assumptions Report in PDF or DOCX',
                ],
                'rubric' => [
                    ['criterion' => 'Data Quality Audit Thoroughness', 'title' => 'Data Quality Audit Thoroughness', 'points' => 30, 'maxScore' => 30, 'description' => 'Systematic detection of all missing values, duplicate records, typos, and formatting anomalies.'],
                    ['criterion' => 'Cleaning Execution & Data Integrity', 'title' => 'Cleaning Execution & Data Integrity', 'points' => 30, 'maxScore' => 30, 'description' => 'Accurate, justified corrections and imputations without data distortion or fabrication.'],
                    ['criterion' => 'Original Data Preservation & Reproducibility', 'title' => 'Original Data Preservation & Reproducibility', 'points' => 20, 'maxScore' => 20, 'description' => 'Strict preservation of original raw file; reproducible transformation workflow.'],
                    ['criterion' => 'Documentation of Assumptions & Justifications', 'title' => 'Documentation of Assumptions & Justifications', 'points' => 20, 'maxScore' => 20, 'description' => 'Clear, professional audit log detailing the scientific reasoning for each change.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 3 — Data Quality & Cleaning',
                    'team' => 'Environmental Science & Sustainability',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => false,
                    'accepted_file_types' => ['.csv', '.xlsx', '.pdf', '.docx'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'HSRI_Data_Quality_Assessment_and_Cleaning_Log.xlsx', 'title' => 'Data Quality Audit Log (XLSX)', 'size' => '2 KB'],
                        ['filename' => 'HSRI_Urban_Household_Waste_Original_Dataset.xlsx', 'title' => 'Household Waste Original Dataset (XLSX)', 'size' => '8 KB'],
                        ['filename' => 'HSRI_Waste_Management_Dataset_README_and_Attribution.pdf', 'title' => 'Dataset README & Project Dossier (PDF)', 'size' => '8 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'Data Carpentry: Good Spreadsheet Practices for Environmental Data', 'url' => 'https://datacarpentry.org', 'type' => 'Tutorial'],
                        ['title' => 'EPA Quality Assurance Guidance for Environmental Data Collection', 'url' => 'https://www.epa.gov/quality', 'type' => 'Quality Standard'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 06 — Environmental Data Analysis and Visualization
            // =========================================================================
            [
                'id' => 'task_env_06',
                'internship_id' => $internshipId,
                'task_number' => 6,
                'title' => 'Environmental Data Analysis and Visualization',
                'short_description' => 'Analyze the cleaned waste dataset using spreadsheet formulas, calculate total and per-capita waste generation, determine category percentages and segregation rates, and build at least two informative charts.',
                'background_context' => "Environmental science converts numbers into actionable sustainability insights through summary statistics and visual analytics.\n\nSupervisor Guidance from Er. Sneha Bhattarai:\n'Now we analyze what our community data actually tells us! Using standard spreadsheet formulas (`SUM`, `AVERAGE`, `COUNTIF`, Pivot Tables), calculate the total weekly generation across all 64 households, determine what percentage is organic kitchen waste, compare segregation rates across the four clusters, and construct at least two publication-grade charts.'",
                'instructions' => "### Objective
Perform quantitative descriptive environmental analysis on the cleaned waste dataset using spreadsheet tools, calculate key solid waste metrics, generate at least two meaningful visualizations, and write a summary of findings.

### Supervisor Guidance
*\"Visualizing waste composition clearly is crucial for municipal leadership. When you plot a pie chart showing that organic waste makes up over 60% of total trash, decision-makers instantly realize that building compost plants solves more than half the landfill crisis. Ensure your charts are clearly labeled and accurately scaled.\"* — **Er. Sneha Bhattarai, Sustainability Practice Lead**

### Step-by-Step Instructions
1. **Download Analysis Template**:
   - Download *HSRI_Environmental_Data_Analysis_and_Chart_Workbook.xlsx*.
2. **Calculate Core Solid Waste Metrics**:
   - Calculate Total Weekly Waste Generation across the 64 households (sum of all categories in kg).
   - Calculate Average Generation per Household (kg/household/week).
   - Calculate Per-Capita Waste Generation (kg/person/day) using household sizes.
   - Calculate Percentage Breakdown by Waste Category (% Organic, % Plastics, % Paper, % Glass, % Metal, % Sanitary).
   - Calculate Community Segregation Rate (% of households practicing segregation) overall and per cluster.
3. **Construct Meaningful Environmental Visualizations (Minimum 2 Charts)**:
   - **Chart 1:** Pie or Donut chart displaying the physical Waste Composition Breakdown (% by weight).
   - **Chart 2:** Column or Bar chart comparing Household Segregation Rates (%) across the four neighborhood clusters.
   - *(Optional Chart 3):* Scatter plot or grouped bar chart showing Waste Generation vs. Household Size.
4. **Format Visualizations Professionally**:
   - Include clear titles, percentage data callouts, category legends, and source citations.
5. **Write Preliminary Findings Summary**:
   - Compile a 2-page document interpreting the quantitative patterns and identifying what cannot be concluded from single-week data.

### Deliverables
- Environmental Data Analysis Spreadsheet Workbook (`XLSX`).
- Environmental Charts and Figures (embedded in workbook or exported as `PNG`/`PDF`).
- Preliminary Findings Summary Document (`PDF` or `DOCX`).

### Accepted Formats
XLSX, CSV, PDF, DOCX, PNG.

### Acceptance Criteria
- Accurate mathematical calculations of total, per-capita, and category percentages.
- At least two well-designed, properly labeled environmental charts.
- Objective interpretation of waste patterns without unsupported speculation.
- Clear identification of organic dominance and low segregation compliance.",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'spreadsheet',
                'deliverables' => [
                    'Environmental Data Analysis Workbook in XLSX',
                    'At least two Environmental Charts in PNG, PDF, or embedded in XLSX',
                    'Preliminary Findings Summary Document in PDF or DOCX',
                ],
                'rubric' => [
                    ['criterion' => 'Calculation Accuracy & Metric Rigor', 'title' => 'Calculation Accuracy & Metric Rigor', 'points' => 30, 'maxScore' => 30, 'description' => 'Precision in calculating total generation, category proportions, and per-capita rates.'],
                    ['criterion' => 'Chart Quality & Visualization Design', 'title' => 'Chart Quality & Visualization Design', 'points' => 25, 'maxScore' => 25, 'description' => 'Professional chart formatting, clear percentage callouts, legends, and honest scaling.'],
                    ['criterion' => 'Interpretation of Waste Management Patterns', 'title' => 'Interpretation of Waste Management Patterns', 'points' => 25, 'maxScore' => 25, 'description' => 'Insightful explanation of organic dominance, cluster differences, and segregation bottlenecks.'],
                    ['criterion' => 'Objective Non-Speculative Reporting', 'title' => 'Objective Non-Speculative Reporting', 'points' => 20, 'maxScore' => 20, 'description' => 'Objective reporting anchored strictly in empirical data without unsupported claims.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 3 — Analysis & Visualization',
                    'team' => 'Environmental Science & Sustainability',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => false,
                    'accepted_file_types' => ['.xlsx', '.csv', '.pdf', '.docx', '.png'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'HSRI_Environmental_Data_Analysis_and_Chart_Workbook.xlsx', 'title' => 'Environmental Analysis & Chart Workbook (XLSX)', 'size' => '2 KB'],
                        ['filename' => 'HSRI_Waste_Management_Dataset_README_and_Attribution.pdf', 'title' => 'Dataset README & Project Dossier (PDF)', 'size' => '8 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'Excel for Environmental Science: Summarizing Waste Data', 'url' => 'https://support.microsoft.com', 'type' => 'Software Reference'],
                        ['title' => 'Khan Academy: Constructing and Interpreting Data Displays', 'url' => 'https://www.khanacademy.org/math/statistics-probability', 'type' => 'Educational Course'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 07 — Sustainability Recommendations and Impact Assessment
            // =========================================================================
            [
                'id' => 'task_env_07',
                'internship_id' => $internshipId,
                'task_number' => 7,
                'title' => 'Sustainability Recommendations and Impact Assessment',
                'short_description' => 'Translate empirical waste findings into practical community sustainability solutions (composting, two-bin segregation, informal scrap alliances), analyze resources, and create an impact indicator framework.',
                'background_context' => "Environmental research reaches its true purpose when findings guide actionable sustainability policy and community practice.\n\nSupervisor Guidance from Er. Sneha Bhattarai:\n'You have discovered that over 62% of household waste is organic and 34% is recyclable dry waste, yet only 45% of households segregate. If we simply dump this in Bancharedanda, we lose resources and pollute our valley. Your task is to propose practical, evidence-supported community interventions: decentralized ward composting, a two-bin segregation incentive model, and partnership with local scrap dealers (kawasadi). Define required resources, anticipate community barriers, and establish measurable impact indicators.'",
                'instructions' => "### Objective
Formulate practical, evidence-supported community sustainability recommendations based on your empirical waste findings, evaluate resource requirements and implementation barriers, and establish a quantitative impact indicator framework.

### Supervisor Guidance
*\"A recommendation like 'Ban all plastics' is unrealistic for an urban ward. A grounded proposal like 'Establish a decentralized aerobic composting drum in Cluster C to divert 350 kg of organic waste weekly and partner with informal scrap collectors for Saturday dry recyclable collection' is practical, cost-effective, and transformative.\"* — **Er. Sneha Bhattarai, Sustainability Practice Lead**

### Step-by-Step Instructions
1. **Download Recommendation Templates**:
   - Download *HSRI_Sustainability_Improvement_Plan_Template.docx*.
2. **Review Empirical Findings**:
   - Baseline: 828.3 kg weekly total waste; 62.4% organic (486.2 kg); 34.7% recyclable (319.3 kg); 45.3% current segregation compliance.
3. **Formulate Three Actionable Community Interventions**:
   - **Intervention 1: Decentralized Ward Organic Composting** (compost drums/pits, diversion of 350+ kg organic waste/week, fertilizer generation).
   - **Intervention 2: Two-Bin Source Segregation Incentive Campaign** (color-coded green/blue bins, door-to-door education).
   - **Intervention 3: Informal Recycler (*Kawasadi*) Integration** (scheduled dry recyclable collection, circular economy livelihoods).
4. **Evaluate Resources, Feasibility, and Budget**:
   - Detail required budget in Nepali Rupees (NPR), materials, labor, and municipal coordination.
5. **Construct an Impact Indicator Monitoring Framework**:
   - Define baseline values, 6-month targets, and verification methods for: Segregation Rate (%), Organic Landfill Diversion (kg), and Recyclable Recovery (kg).
6. **Identify Implementation Barriers and Critical Assumptions**:
   - Document urban spatial constraints, odor concerns, tenant turnover, and municipal collection reliability.

### Deliverables
- Community Sustainability Improvement Plan (`PDF` or `DOCX`).
- Recommendations, Feasibility & Resource Matrix (`XLSX` or `DOCX`).
- Impact Indicator & Monitoring Framework (`PDF` or `DOCX`).
- Implementation Assumptions & Constraints Statement (`PDF` or `DOCX`).

### Accepted Formats
PDF, DOCX, XLSX, PPTX.

### Acceptance Criteria
- Direct logical connection between empirical data findings and proposed recommendations.
- Realistic resource, budget, and operational feasibility assessment.
- Clear, measurable impact indicators with defined baseline and target metrics.
- Critical awareness of community barriers and realistic mitigation strategies.",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'document',
                'deliverables' => [
                    'Community Sustainability Improvement Plan in PDF or DOCX',
                    'Recommendations, Feasibility & Resource Matrix in XLSX or DOCX',
                    'Impact Indicator & Monitoring Framework in PDF or DOCX',
                    'Implementation Assumptions & Constraints Statement in PDF or DOCX',
                ],
                'rubric' => [
                    ['criterion' => 'Practicality & Evidence-Basis of Recommendations', 'title' => 'Practicality & Evidence-Basis of Recommendations', 'points' => 30, 'maxScore' => 30, 'description' => 'Feasible, evidence-supported interventions directly addressing organic and recyclable waste streams.'],
                    ['criterion' => 'Resource & Feasibility Analysis', 'title' => 'Resource & Feasibility Analysis', 'points' => 25, 'maxScore' => 25, 'description' => 'Realistic budgeting, material specifications, and operational logistics.'],
                    ['criterion' => 'Impact Indicator & Monitoring Framework', 'title' => 'Impact Indicator & Monitoring Framework', 'points' => 25, 'maxScore' => 25, 'description' => 'Measurable sustainability metrics, realistic baseline-to-target pathways, and verification methods.'],
                    ['criterion' => 'Critical Awareness of Barriers & Constraints', 'title' => 'Critical Awareness of Barriers & Constraints', 'points' => 20, 'maxScore' => 20, 'description' => 'Mature anticipation of urban spatial constraints, odor issues, tenant turnover, and collection logistics.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 4 — Recommendations & Policy',
                    'team' => 'Environmental Science & Sustainability',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => false,
                    'accepted_file_types' => ['.docx', '.pdf', '.xlsx', '.pptx'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'HSRI_Sustainability_Improvement_Plan_Template.docx', 'title' => 'Sustainability Plan Template (DOCX)', 'size' => '3 KB'],
                        ['filename' => 'HSRI_Waste_Management_Dataset_README_and_Attribution.pdf', 'title' => 'Dataset README & Project Dossier (PDF)', 'size' => '8 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'UNEP: Guidelines for Decentralized Composting in Developing Cities', 'url' => 'https://www.unep.org', 'type' => 'Technical Manual'],
                        ['title' => 'ILO / WIEGO: Integrating Informal Waste Workers into Municipal Systems', 'url' => 'https://www.wiego.org', 'type' => 'Policy Guidance'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 08 — Final Environmental Research Report and Presentation
            // =========================================================================
            [
                'id' => 'task_env_08',
                'internship_id' => $internshipId,
                'task_number' => 8,
                'title' => 'Final Environmental Research Report and Presentation',
                'short_description' => 'Consolidate the full research inquiry into an academic Environmental Research Report in PDF format and an Academic Research Poster or presentation slide deck.',
                'background_context' => "The final milestone of an environmental science internship is synthesizing your investigative inquiry into professional deliverables that can inform municipal leaders, community organizers, and researchers.\n\nSupervisor Guidance from Er. Sneha Bhattarai:\n'Congratulations on completing your environmental investigation! You have formulated a research question, evaluated scientific literature, designed an audit protocol, cleaned raw data, calculated waste generation metrics, and designed community sustainability solutions. Now, synthesize all your outputs into an authoritative Final Environmental Research Report and a 4-panel conference-style research poster.'",
                'instructions' => "### Objective
Assemble and refine all outputs from Assignments 1 through 7 into a comprehensive, professional Environmental Research Report (IMRAD format) and create an academic research poster presentation summarizing your urban household waste study.

### Supervisor Guidance
*\"A great environmental report connects empirical data directly to community action. Ensure your Abstract is concise and compelling, your methodology is clear and reproducible, your charts are sharp, and your recommendations are grounded in reality. This capstone portfolio document will showcase your environmental research competencies proudly in your verified Skill Passport.\"* — **Er. Sneha Bhattarai, Sustainability Practice Lead**

### Step-by-Step Instructions
1. **Download Capstone Templates**:
   - Download *HSRI_Final_Environmental_Research_Report_Template.docx* and *HSRI_Environmental_Research_Poster_Template.pptx*.
2. **Structure the Final Environmental Research Report**:
   - Consolidate your work into the standard academic structure:
     1. Title & Author Affiliation
     2. Abstract (150–200 words: problem, methodology, findings, and sustainability solutions)
     3. Introduction & Background (from Tasks 1 & 2)
     4. Research Question & Objectives (from Task 1)
     5. Methodology & Study Design (from Tasks 3 & 4)
     6. Data Quality & Cleaning Summary (from Task 5)
     7. Results & Visualizations (from Task 6)
     8. Discussion & Comparative Literature Synthesis (from Tasks 2 & 6)
     9. Actionable Community Sustainability Recommendations (from Task 7)
     10. Study Limitations & Ethical Safeguards (from Tasks 3 & 7)
     11. Conclusion & Policy Relevance
     12. Acknowledgments & APA References List
3. **Design the Academic Research Poster or Slide Presentation**:
   - Populate the 4-panel poster structure (The Crisis & Question, Methodology & Dataset, Key Findings & Charts, Practical Sustainability Roadmap).
4. **Compile Supporting Materials**:
   - Attach your cleaned dataset and analysis spreadsheet.
5. **Write a Project Reflection**:
   - Write a 1-page personal reflection on what you learned about urban solid waste, environmental ethics, and your personal growth as a junior sustainability researcher.

### Deliverables
- Final Environmental Research Report (`PDF` required; `DOCX` optional companion).
- Academic Research Poster or Slide Presentation (`PPTX`, `PDF`, or `PNG`).
- Supporting Cleaned Dataset & Analysis Workbook (`XLSX`).
- Personal Sustainability Research Reflection Memo (`PDF` or `DOCX`).

### Accepted Formats
PDF, DOCX, PPTX, PNG, JPG, CSV, XLSX, ZIP.

### Acceptance Criteria
- Complete, publication-structured environmental report adhering to standard IMRAD format.
- Professional academic research poster communicating findings with high visual clarity.
- Full bibliographic citations in APA 7th edition without fabricated references.
- Thoughtful personal reflection detailing scientific growth and sustainability insights.",
                'estimated_hours' => '6-8 hours',
                'submission_type' => 'document',
                'deliverables' => [
                    'Final Environmental Research Report in PDF',
                    'Academic Research Poster or Slide Presentation in PPTX or PDF',
                    'Supporting Cleaned Dataset & Analysis Workbook in XLSX',
                    'Personal Sustainability Research Reflection Memo in PDF or DOCX',
                ],
                'rubric' => [
                    ['criterion' => 'Report Completeness & Academic Structure (IMRAD)', 'title' => 'Report Completeness & Academic Structure (IMRAD)', 'points' => 30, 'maxScore' => 30, 'description' => 'Exemplary academic structure, clear abstract, rigorous methodology, and complete sections.'],
                    ['criterion' => 'Research Poster Design & Visual Communication', 'title' => 'Research Poster Design & Visual Communication', 'points' => 25, 'maxScore' => 25, 'description' => 'Aesthetic poster layout, legible typography, compelling charts, and concise narrative.'],
                    ['criterion' => 'Evidence Synthesis & Recommendation Coherence', 'title' => 'Evidence Synthesis & Recommendation Coherence', 'points' => 25, 'maxScore' => 25, 'description' => 'Seamless alignment between empirical data, discussion, and practical sustainability proposals.'],
                    ['criterion' => 'Self-Reflection & Sustainability Growth', 'title' => 'Self-Reflection & Sustainability Growth', 'points' => 20, 'maxScore' => 20, 'description' => 'Mature personal reflection on environmental ethics, data literacy, and community impact.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 4 — Capstone Report & Presentation',
                    'team' => 'Environmental Science & Sustainability',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => false,
                    'accepted_file_types' => ['.pdf', '.docx', '.pptx', '.png', '.jpg', '.csv', '.xlsx', '.zip'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'HSRI_Final_Environmental_Research_Report_Template.docx', 'title' => 'Final Environmental Report Template (DOCX)', 'size' => '3 KB'],
                        ['filename' => 'HSRI_Environmental_Research_Poster_Template.pptx', 'title' => 'Environmental Research Poster Template (PPTX)', 'size' => '2 KB'],
                        ['filename' => 'HSRI_Waste_Management_Dataset_README_and_Attribution.pdf', 'title' => 'Dataset README & Project Dossier (PDF)', 'size' => '8 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'Council of Science Editors: Scientific Style and Environmental Paper Publishing', 'url' => 'https://www.councilscienceeditors.org', 'type' => 'Publishing Standard'],
                        ['title' => 'Nature Education: Preparing Effective Academic Posters and Presentations', 'url' => 'https://www.nature.com/scitable', 'type' => 'Academic Presentation Guide'],
                    ],
                ],
            ],
        ];
    }
}
