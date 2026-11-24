<?php

namespace Database\Seeders;

use App\Models\Enrollment;
use App\Models\Internship;
use App\Models\Submission;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BiologyResearchCurriculumSeeder extends Seeder
{
    /**
     * Run the database seeds to install the complete 8-assignment Biology & Life Science Research curriculum.
     */
    public function run(): void
    {
        DB::transaction(function () {
            // 1. Locate and update the Biology & Life Science Research Internship
            $internship = Internship::where('id', 'int_jr_bio_03')
                ->orWhere('slug', 'biology-life-science-research')
                ->first();

            if (!$internship) {
                $internship = new Internship();
                $internship->id = 'int_jr_bio_03';
            }

            $internship->fill([
                'title' => 'Biology & Life Science Research',
                'slug' => 'biology-life-science-research',
                'discipline' => 'Biology & Life Sciences',
                'level' => 'Beginner',
                'estimated_duration' => '4 weeks',
                'weekly_effort' => '5–7 hours per week',
                'total_tasks' => 8,
                'status' => 'published',
                'featured' => true,
                'recommended' => true,
                'instructor_name' => 'Dr. Aarav Karki',
                'instructor_title' => 'Ecological Research Fellow & Education Lead',
                'instructor_organization' => 'Himalayan Biodiversity Research Initiative (HBRI)',
                'description' => 'A structured 4-week guided biological research internship designed specifically for Nepal’s +2 Science (Grade 11–12) students and beginner naturalists. As a Junior Research Assistant with the fictional Himalayan Biodiversity Research Initiative (HBRI), you will explore urban biodiversity across the Kathmandu Valley. Through desk-based inquiry, you will formulate a testable scientific question, evaluate peer-reviewed and open-access literature, design a non-invasive observation protocol, audit and clean raw occurrence records in spreadsheets, calculate species richness metrics, create clear biological charts, and author a professional mini research report and poster presentation.',
                'learning_outcomes' => [
                    'Formulate focused biological research questions and testable hypotheses using FINER criteria',
                    'Conduct systematic literature reviews and evaluate source credibility using open-access academic resources',
                    'Design non-invasive observational protocols and study plans with strict ethical safeguards and bias mitigations',
                    'Navigate biodiversity occurrence datasets and author Darwin Core-compliant data dictionaries',
                    'Audit, clean, and organize biological observation data while preserving raw originals and logging assumptions',
                    'Perform quantitative spreadsheet analysis to calculate species richness and relative abundance metrics',
                    'Generate clear biological charts and figures that illustrate community composition across habitat zones',
                    'Synthesize findings into an academic mini research report and conference-style research poster presentation',
                ],
                'prerequisites' => [
                    'Secondary school / +2 science foundation (Grade 11 or 12 biology or general science enthusiasm)',
                    'Interest in natural history, biodiversity conservation, and the scientific research method',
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

            // Clean up obsolete tasks (e.g. task_jr_bio_01 .. task_jr_bio_10) with no submissions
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
     * Complete 8-assignment curriculum data for Himalayan Biodiversity Research Initiative.
     */
    private function getCurriculumData(string $internshipId): array
    {
        return [
            // =========================================================================
            // ASSIGNMENT 01 — Introduction to Biological Research and Research Questions
            // =========================================================================
            [
                'id' => 'task_bio_01',
                'internship_id' => $internshipId,
                'task_number' => 1,
                'title' => 'Introduction to Biological Research and Research Questions',
                'short_description' => 'Explore the Kathmandu Valley urban biodiversity study, differentiate observation from hypothesis, and formulate a focused, testable research question with a clear scientific rationale.',
                'background_context' => "Welcome to the Himalayan Biodiversity Research Initiative (HBRI)! You are joining our ecological education research team in Kathmandu as a Junior Research Assistant Intern.\n\nSupervisor Guidance from Dr. Aarav Karki (Ecological Education Lead):\n'Welcome to the research group! In biological science, every breakthrough begins with a sharp, manageable question. Urbanization in the Kathmandu Valley is altering micro-habitats rapidly—from the manicured lawns of Ratna Park to the riparian edges of the Bagmati and the temperate forest fringes of Shivapuri and Godavari. Your first assignment is to examine our project scope, review our study zones, distinguish between an observation and a testable hypothesis, and formulate a clear research question that can be investigated using our dataset.'",
                'instructions' => "### Objective
Understand the fundamentals of the scientific method, explore the urban ecosystem context of the Kathmandu Valley, identify an investigable biological problem, and formulate one testable research question and hypothesis.

### Supervisor Guidance
*\"A strong scientific question is never vague. Instead of asking 'Is nature good in Kathmandu?', ask 'How does avian species richness compare between urban parks and peri-urban forest fringe reserves in the Kathmandu Valley?' Ground your curiosity in measurable ecological variables.\"* — **Dr. Aarav Karki, Ecological Education Lead**

### Why This Work Matters
Formulating clear research questions is the foundational pillar of the scientific method. In biology, well-scoped questions ensure data collection remains focused, ethical, and capable of generating reproducible evidence.

### Step-by-Step Instructions
1. **Download Project Resources**:
   - Download *HBRI_Biodiversity_Dataset_README_and_Attribution.pdf* and *HBRI_Research_Question_and_Hypothesis_Worksheet.docx*.
2. **Review the Kathmandu Valley Ecosystem Context**:
   - Read the study site profiles: Urban Core Parks (Ratna Park, Sankha Park), Campus Green (TU Kirtipur), Riparian Corridor (Bagmati), and Forest Fringe (Godavari, Shivapuri).
3. **Differentiate Core Scientific Concepts**:
   - Clearly define Observation, Research Question, Hypothesis, and Conclusion.
4. **Formulate Your Research Question**:
   - Apply the FINER criteria (Feasible, Interesting, Novel, Ethical, Relevant) to select a biological focus (e.g., Bird diversity across urbanization gradients, Butterfly presence across flowering habitats, or Generalist vs. Specialist species distribution).
5. **Develop a Testable Hypothesis**:
   - State an Alternative Hypothesis (H1) and a Null Hypothesis (H0).
   - Identify your Independent Variable (e.g., Habitat Zone / Urbanization Level), Dependent Variable (e.g., Species Richness / Count), and Controlled Variables.
6. **Author the Research Proposal Document**:
   - Write a 2-3 page proposal covering project context, the formulated research question, hypotheses, and biological rationale.

### Deliverables
- Completed Research Question & Hypothesis Worksheet (`DOCX`).
- Research Proposal Document (`PDF` or `DOCX`).

### Acceptance Criteria
- Clear, unambiguous research question meeting FINER criteria.
- Valid null and alternative hypotheses with biological justification.
- Correct identification of independent, dependent, and controlled variables.
- Grounded in Kathmandu Valley urban ecological context.",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'document',
                'deliverables' => [
                    'Research Question & Hypothesis Worksheet in DOCX',
                    'Research Proposal Document in PDF or DOCX',
                ],
                'rubric' => [
                    ['criterion' => 'Research Question Clarity & Focus', 'title' => 'Research Question Clarity & Focus', 'points' => 25, 'maxScore' => 25, 'description' => 'Feasibility, precision, and alignment with FINER scientific criteria.'],
                    ['criterion' => 'Hypothesis Formulation & Biological Rationale', 'title' => 'Hypothesis Formulation & Biological Rationale', 'points' => 30, 'maxScore' => 30, 'description' => 'Clear null and alternative hypotheses backed by sound ecological reasoning.'],
                    ['criterion' => 'Urban Ecosystem Context Understanding', 'title' => 'Urban Ecosystem Context Understanding', 'points' => 25, 'maxScore' => 25, 'description' => 'Demonstrated comprehension of Kathmandu Valley habitat zones and urbanization gradients.'],
                    ['criterion' => 'Scientific Writing & Document Structure', 'title' => 'Scientific Writing & Document Structure', 'points' => 20, 'maxScore' => 20, 'description' => 'Professional layout, proper academic terminology, and logical organization.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 1 — Research Foundations',
                    'team' => 'Biology & Life Sciences',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => false,
                    'accepted_file_types' => ['.docx', '.pdf'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'HBRI_Biodiversity_Dataset_README_and_Attribution.pdf', 'title' => 'Dataset README & Project Dossier (PDF)', 'size' => '8 KB'],
                        ['filename' => 'HBRI_Research_Question_and_Hypothesis_Worksheet.docx', 'title' => 'Research Question & Hypothesis Worksheet (DOCX)', 'size' => '3 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'Global Biodiversity Information Facility (GBIF): What is Biodiversity Data?', 'url' => 'https://www.gbif.org/what-is-gbif', 'type' => 'Authoritative Overview'],
                        ['title' => 'Nature Education: How to Formulate a Scientific Question and Hypothesis', 'url' => 'https://www.nature.com/scitable/topicpage/scientific-papers-13815490/', 'type' => 'Educational Guide'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 02 — Scientific Literature Review and Source Evaluation
            // =========================================================================
            [
                'id' => 'task_bio_02',
                'internship_id' => $internshipId,
                'task_number' => 2,
                'title' => 'Scientific Literature Review and Source Evaluation',
                'short_description' => 'Evaluate scientific and educational sources on Himalayan and urban biodiversity, populate an evidence matrix, distinguish credible peer-reviewed work from unsubstantiated claims, and identify knowledge gaps.',
                'background_context' => "Researchers never work in an intellectual vacuum. Before analyzing data, we must understand what previous ecologists have discovered about urban ecology in Nepal.\n\nSupervisor Guidance from Dr. Aarav Karki:\n'Scientific literature can be daunting, but as +2 science researchers, you do not need paid journal subscriptions. Nepal has rich open-access biological publications, DNPWC conservation reports, and GBIF occurrences. Your task is to evaluate five credible sources, populate our literature review table, identify what previous studies tell us about Kathmandu birds and butterflies, and spot what questions remain unanswered.'",
                'instructions' => "### Objective
Identify, read, evaluate, and synthesize credible scientific literature relevant to urban ecology and biodiversity in Nepal, compile a structured Source Evaluation Table, and write a literature review synthesis.

### Supervisor Guidance
*\"Be critical of online information. A blog claiming 'all birds have vanished from Kathmandu' is an unverified anecdote; an open-access study documenting a 40% reduction in insectivorous species in core urban wards is empirical science. Always trace claims to peer-reviewed evidence.\"* — **Dr. Aarav Karki, Ecological Education Lead**

### Step-by-Step Instructions
1. **Download the Literature Review Template**:
   - Download *HBRI_Literature_Review_and_Source_Evaluation_Table.xlsx*.
2. **Review Open-Access Biological Sources**:
   - Examine the 5 provided reference works (e.g., Inskipp et al. Nepal Red List, Bhandari & Chalise Kathmandu urban park bird diversity, Katuwal et al. urban tree cover impacts, DNPWC Shivapuri inventories, and GBIF occurrence portals).
3. **Populate the Source Evaluation Table**:
   - For each source, record: Full Citation (APA style), Source Type (Peer-Reviewed, Institutional Report, Open Repository), Key Ecological Findings, Methodology, Credibility Score (1–5), and Identified Knowledge Gap.
4. **Synthesize Findings**:
   - Identify common ecological themes: Why do generalist species thrive while specialists retreat? How does canopy cover influence diversity?
5. **Author the Literature Review Summary**:
   - Write a 2-3 page document synthesizing prior research, explaining how previous findings inform your research question, and listing full APA references.

### Deliverables
- Completed Literature Review & Source Evaluation Table (`XLSX`).
- Literature Review Synthesis Document with APA Reference List (`PDF` or `DOCX`).

### Acceptance Criteria
- At least 5 credible, properly evaluated biological sources (no paywalled/fabricated references).
- Accurate assessment of methodologies and credibility criteria.
- Thoughtful identification of ecological knowledge gaps in Kathmandu urban research.
- Full bibliographic citations formatted consistently in APA 7th edition style.",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'document',
                'deliverables' => [
                    'Literature Review & Source Evaluation Table in XLSX',
                    'Literature Review Synthesis Document with APA References in PDF or DOCX',
                ],
                'rubric' => [
                    ['criterion' => 'Source Credibility & Critical Evaluation', 'title' => 'Source Credibility & Critical Evaluation', 'points' => 25, 'maxScore' => 25, 'description' => 'Rigorous differentiation between credible scientific evidence and unsubstantiated claims.'],
                    ['criterion' => 'Synthesis of Literature & Ecological Themes', 'title' => 'Synthesis of Literature & Ecological Themes', 'points' => 30, 'maxScore' => 30, 'description' => 'Coherent thematic synthesis connecting published findings to urban biodiversity in Nepal.'],
                    ['criterion' => 'Knowledge Gap Identification', 'title' => 'Knowledge Gap Identification', 'points' => 25, 'maxScore' => 25, 'description' => 'Insightful identification of what existing studies leave unexamined in Kathmandu Valley.'],
                    ['criterion' => 'Citation Quality & Academic Integrity', 'title' => 'Citation Quality & Academic Integrity', 'points' => 20, 'maxScore' => 20, 'description' => 'Zero fabricated citations; precise APA 7th edition bibliographic formatting.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 1 — Literature & Background',
                    'team' => 'Biology & Life Sciences',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => false,
                    'accepted_file_types' => ['.xlsx', '.docx', '.pdf'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'HBRI_Literature_Review_and_Source_Evaluation_Table.xlsx', 'title' => 'Literature Review & Source Evaluation Table (XLSX)', 'size' => '2 KB'],
                        ['filename' => 'HBRI_Biodiversity_Dataset_README_and_Attribution.pdf', 'title' => 'Dataset README & Project Dossier (PDF)', 'size' => '8 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'Nepal Journal Online (NepJOL): Open-Access Biological Journals', 'url' => 'https://www.nepjol.info', 'type' => 'National Research Portal'],
                        ['title' => 'Purdue OWL: APA Formatting and Style Guide (7th Edition)', 'url' => 'https://owl.purdue.edu/owl/research_and_citation/apa_style/index.html', 'type' => 'Citation Standard'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 03 — Research Ethics, Observation Protocol and Study Design
            // =========================================================================
            [
                'id' => 'task_bio_03',
                'internship_id' => $internshipId,
                'task_number' => 3,
                'title' => 'Research Ethics, Observation Protocol and Study Design',
                'short_description' => 'Design an ethical, desk-based biological observation protocol and sampling plan across Kathmandu habitat zones, incorporating non-invasive standards, bias mitigations, and student safety rules.',
                'background_context' => "Biological research requires strict ethical discipline. Fieldwork must never harm organisms or disrupt natural habitats, especially for secondary school researchers.\n\nSupervisor Guidance from Dr. Aarav Karki:\n'Ethical biology is non-invasive biology. Because you are conducting a desk-based educational internship, you are not collecting physical specimens, capturing birds, or wandering unsupervised into remote hillsides. Your task is to design a robust study protocol: defining how field data should be sampled (fixed-radius point counts, standardized morning hours), recognizing observer and detectability biases, and establishing strict safety and ethics rules.'",
                'instructions' => "### Objective
Design a standardized, desk-based biological observation protocol and study design across four Kathmandu Valley habitat types, ensuring strict adherence to ecological ethics, student safety mandates, and sampling bias mitigation.

### Supervisor Guidance
*\"A study design is the architectural blueprint of science. If your sampling duration varies wildly or you only look for birds near loud roads, your conclusions will be distorted by bias. Define standardized observation windows, fixed radii, and explicit non-disturbance rules.\"* — **Dr. Aarav Karki, Ecological Education Lead**

### Step-by-Step Instructions
1. **Download Protocol Templates**:
   - Download *HBRI_Study_Design_and_Observation_Protocol_Template.docx* and *HBRI_Field_Data_Collection_Sheet.xlsx*.
2. **Define Study Scope & Spatial Stratification**:
   - Detail the four habitat zones: Urban Parks (Ratna, Sankha), Campus Green (TU Kirtipur), Riparian Corridor (Bagmati), and Forest Fringe (Godavari, Shivapuri).
3. **Formulate the Observation Protocol**:
   - Establish non-invasive observation parameters: Standard 30-minute point count duration, 50-meter observation radius, visual and acoustic detection modes.
4. **Integrate Non-Disturbance Ethical Safeguards**:
   - Articulate zero-touch specimen policies, distance maintenance (>10 m from wildlife), and zero habitat disruption.
5. **Mitigate Ecological Sampling Biases**:
   - Detail strategies to address observer bias, detectability bias (conspicuous vs. cryptic species), and diurnal temporal bias.
6. **Author the Study Plan & Ethics Statement**:
   - Compile a 3-4 page study plan incorporating the observation protocol, ethics statement, and sample field data collection sheet.

### Deliverables
- Research Study Design & Observation Protocol Document (`PDF` or `DOCX`).
- Sample Field Data Collection Sheet (`XLSX`).
- Ethics, Safety & Limitations Statement (`PDF` or `DOCX`).

### Accepted Formats
PDF, DOCX, XLSX.

### Acceptance Criteria
- Complete stratification across urban, campus, riparian, and forest fringe habitats.
- Rigorous non-invasive sampling protocol with clear standardization metrics.
- Explicit compliance with student safety mandates (no pathogens, no specimen handling).
- Thoughtful identification of sampling biases and realistic mitigation approaches.",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'document',
                'deliverables' => [
                    'Research Study Design & Observation Protocol in PDF or DOCX',
                    'Field Data Collection Sheet in XLSX',
                    'Ethics, Safety & Limitations Statement in PDF or DOCX',
                ],
                'rubric' => [
                    ['criterion' => 'Study Design & Sampling Stratification', 'title' => 'Study Design & Sampling Stratification', 'points' => 30, 'maxScore' => 30, 'description' => 'Logical spatial stratification across Kathmandu habitat zones and ecological validity.'],
                    ['criterion' => 'Observation Protocol Rigor & Standardization', 'title' => 'Observation Protocol Rigor & Standardization', 'points' => 25, 'maxScore' => 25, 'description' => 'Clear point-count parameters, duration standards, and detection criteria.'],
                    ['criterion' => 'Ethical Safeguards & Student Safety Compliance', 'title' => 'Ethical Safeguards & Student Safety Compliance', 'points' => 25, 'maxScore' => 25, 'description' => 'Strict non-invasive rules, zero specimen handling, and complete age-appropriate safety.'],
                    ['criterion' => 'Sampling Bias Identification & Mitigations', 'title' => 'Sampling Bias Identification & Mitigations', 'points' => 20, 'maxScore' => 20, 'description' => 'Mature awareness of observer, detectability, and temporal sampling biases.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 2 — Study Design & Ethics',
                    'team' => 'Biology & Life Sciences',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => false,
                    'accepted_file_types' => ['.docx', '.pdf', '.xlsx'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'HBRI_Study_Design_and_Observation_Protocol_Template.docx', 'title' => 'Study Design & Protocol Template (DOCX)', 'size' => '3 KB'],
                        ['filename' => 'HBRI_Field_Data_Collection_Sheet.xlsx', 'title' => 'Field Data Collection Sheet (XLSX)', 'size' => '2 KB'],
                        ['filename' => 'HBRI_Biodiversity_Dataset_README_and_Attribution.pdf', 'title' => 'Dataset README & Project Dossier (PDF)', 'size' => '8 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'BirdLife International: Bird Monitoring and Survey Techniques', 'url' => 'https://www.birdlife.org', 'type' => 'Conservation Practice'],
                        ['title' => 'Department of National Parks and Wildlife Conservation Nepal: Wildlife Ethics & Research Guidelines', 'url' => 'https://dnpwc.gov.np', 'type' => 'Regulatory Framework'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 04 — Biodiversity Dataset Acquisition and Documentation
            // =========================================================================
            [
                'id' => 'task_bio_04',
                'internship_id' => $internshipId,
                'task_number' => 4,
                'title' => 'Biodiversity Dataset Acquisition and Documentation',
                'short_description' => 'Acquire and explore the supplied 70-record Kathmandu Valley biodiversity dataset, investigate Darwin Core data standards, and compile a comprehensive biological Data Dictionary.',
                'background_context' => "In modern biology, data management is as critical as field observation. Biological data repositories like GBIF and iNaturalist use standardized schemas so researchers globally can understand every record.\n\nSupervisor Guidance from Dr. Aarav Karki:\n'We have supplied a pre-curated 70-observation dataset capturing flora and fauna across six Kathmandu Valley sites. You do not need to wrestle with complex APIs or download gigabyte-sized files. Open the dataset, inspect the columns, understand how scientific names, geographic coordinates, and taxonomic classes are structured, and construct an authoritative Data Dictionary.'",
                'instructions' => "### Objective
Examine the supplied Kathmandu Valley biodiversity dataset, understand biological data standards (Darwin Core), identify licensing and attribution requirements, and author a comprehensive Data Dictionary.

### Supervisor Guidance
*\"A dataset without documentation is meaningless numbers. What does an observation count of 14 represent? What coordinate reference system is used? Your Data Dictionary provides the metadata that enables any researcher to interpret and reproduce your study.\"* — **Dr. Aarav Karki, Ecological Education Lead**

### Step-by-Step Instructions
1. **Download the Original Dataset & Data Dictionary Template**:
   - Download *HBRI_Kathmandu_Urban_Biodiversity_Original_Dataset.csv* (or `.xlsx`) and *HBRI_Biodiversity_Data_Dictionary_Template.xlsx*.
2. **Inspect the Dataset Structure**:
   - Verify all 70 biological records spanning Aves, Insecta, Magnoliopsida, Mammalia, and Reptilia across the six study sites.
3. **Examine Darwin Core Mapping**:
   - Map each dataset column to its international standard equivalent (e.g., `observation_id` $\rightarrow$ `occurrenceID`, `scientific_name` $\rightarrow$ `scientificName`, `latitude` $\rightarrow$ `decimalLatitude`).
4. **Author the Biological Data Dictionary**:
   - Complete the 15-field Data Dictionary defining: Field Name, Data Type, Allowed Range, Ecological Significance, Standard Term, and Null-Handling Rules.
5. **Document Data Provenance & Licensing**:
   - Write a short memo detailing the dataset provenance, Creative Commons licensing (CC BY-NC 4.0), educational simulation status, and direct relevance to your research question.

### Deliverables
- Original Dataset Reference (`CSV` or `XLSX`).
- Completed Biological Data Dictionary (`XLSX`).
- Dataset Source Attribution & Scope Memo (`PDF` or `DOCX`).

### Accepted Formats
CSV, XLSX, PDF, DOCX.

### Acceptance Criteria
- Complete definition of all 15 dataset fields with valid data types and biological descriptions.
- Accurate alignment with Darwin Core occurrence standards.
- Clear attribution statement acknowledging HBRI and public educational licensing.
- Logical explanation of how dataset variables connect to the student's research question.",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'spreadsheet',
                'deliverables' => [
                    'Original Dataset in CSV or XLSX',
                    'Biological Data Dictionary in XLSX',
                    'Dataset Source Attribution & Scope Memo in PDF or DOCX',
                ],
                'rubric' => [
                    ['criterion' => 'Data Dictionary Completeness & Precision', 'title' => 'Data Dictionary Completeness & Precision', 'points' => 30, 'maxScore' => 30, 'description' => 'Exhaustive definition of all 15 fields, data types, allowed values, and null rules.'],
                    ['criterion' => 'Taxonomic & Attribute Understanding', 'title' => 'Taxonomic & Attribute Understanding', 'points' => 25, 'maxScore' => 25, 'description' => 'Correct interpretation of Linnaean binomial nomenclature, taxonomic ranks, and habitats.'],
                    ['criterion' => 'Data Provenance & Attribution Rigor', 'title' => 'Data Provenance & Attribution Rigor', 'points' => 25, 'maxScore' => 25, 'description' => 'Clear attribution to HBRI, educational licensing, and ethical data usage.'],
                    ['criterion' => 'Relevance to Research Question', 'title' => 'Relevance to Research Question', 'points' => 20, 'maxScore' => 20, 'description' => 'Logical mapping of dataset attributes to the student’s independent and dependent variables.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 2 — Data Acquisition & Schema',
                    'team' => 'Biology & Life Sciences',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => false,
                    'accepted_file_types' => ['.csv', '.xlsx', '.pdf', '.docx'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'HBRI_Kathmandu_Urban_Biodiversity_Original_Dataset.csv', 'title' => 'Kathmandu Biodiversity Original Dataset (CSV)', 'size' => '9 KB'],
                        ['filename' => 'HBRI_Kathmandu_Urban_Biodiversity_Original_Dataset.xlsx', 'title' => 'Kathmandu Biodiversity Original Dataset (XLSX)', 'size' => '9 KB'],
                        ['filename' => 'HBRI_Biodiversity_Data_Dictionary_Template.xlsx', 'title' => 'Biodiversity Data Dictionary Template (XLSX)', 'size' => '2 KB'],
                        ['filename' => 'HBRI_Biodiversity_Dataset_README_and_Attribution.pdf', 'title' => 'Dataset README & Project Dossier (PDF)', 'size' => '8 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'Darwin Core Quick Reference Guide: Biodiversity Information Standards', 'url' => 'https://dwc.tdwg.org/terms/', 'type' => 'Global Data Standard'],
                        ['title' => 'iNaturalist: Understanding Research-Grade Observations and Licensing', 'url' => 'https://www.inaturalist.org', 'type' => 'Reference Portal'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 05 — Biological Data Organization and Quality Assessment
            // =========================================================================
            [
                'id' => 'task_bio_05',
                'internship_id' => $internshipId,
                'task_number' => 5,
                'title' => 'Biological Data Organization and Quality Assessment',
                'short_description' => 'Audit raw biodiversity records for data defects (missing values, duplicate rows, taxonomic typos, date formatting), perform systematic data cleaning, and maintain a transparent Data Quality Audit Log.',
                'background_context' => "Real-world ecological data is rarely pristine. Observers make typos in Latin names, field sheets get entered twice, and coordinates occasionally go missing.\n\nSupervisor Guidance from Dr. Aarav Karki:\n'In science, raw data is sacred: you must NEVER overwrite your original file. Create a duplicate copy, inspect every row for anomalies, and document every correction in our Data Quality Audit Log. When you find that Record BIO-033 is an exact duplicate of BIO-032, or that Record BIO-014 has a missing habitat type, log your rationale before resolving it.'",
                'instructions' => "### Objective
Inspect and audit the raw Kathmandu Valley biodiversity dataset for data quality defects, preserve the original raw dataset, produce a clean version, and compile a transparent Data Quality Audit Log.

### Supervisor Guidance
*\"Data cleaning is not about making data look pretty; it is about ensuring scientific truth. If you change a misspelled species name or impute a missing habitat based on site location, you must document your assumption. Transparent audit trails separate science from fabrication.\"* — **Dr. Aarav Karki, Ecological Education Lead**

### Step-by-Step Instructions
1. **Preserve Raw Dataset**:
   - Retain your original untouched file: `HBRI_Kathmandu_Urban_Biodiversity_Original_Dataset.csv` / `.xlsx`.
   - Save a working copy: `HBRI_Kathmandu_Biodiversity_Cleaned_[YourName].xlsx`.
2. **Download the Data Quality Audit Log Template**:
   - Download *HBRI_Data_Quality_Assessment_and_Cleaning_Log.xlsx*.
3. **Execute Systematic Data Audit**:
   - Inspect columns for missing values (e.g. BIO-014 missing habitat, BIO-028 missing count).
   - Check for duplicate rows (e.g. BIO-032 and BIO-033).
   - Verify date formatting uniformity (identify slash format `2026/05/02` in BIO-042).
   - Audit taxonomic class capitalization (e.g. lowercase `aves` in BIO-051).
   - Check Latin binomial spellings (identify typo `Passer domestica` in BIO-060).
4. **Implement Data Corrections & Remediation**:
   - Apply reasoned imputations and corrections (e.g. impute 'Urban Park' for Ratna Park record BIO-014, impute count of 1 for confirmed observation BIO-028, remove duplicate BIO-033).
5. **Populate the Audit Log**:
   - Record Defect ID, Record ID, Issue Description, Original Value, Action Taken, Cleaned Value, and Scientific Justification for all 6 identified defects.
6. **Author Data Quality Assessment Report**:
   - Write a 2-page report detailing the audit methodology, defect summary, assumptions made, and data integrity verification.

### Deliverables
- Original Untouched Dataset (`CSV` or `XLSX`).
- Cleaned Biological Dataset (`CSV` or `XLSX`).
- Completed Data Quality Audit Log (`XLSX`).
- Data Quality Assessment & Assumptions Report (`PDF` or `DOCX`).

### Accepted Formats
CSV, XLSX, PDF, DOCX.

### Acceptance Criteria
- Original raw dataset preserved completely unaltered.
- Identification and resolution of all 6 intentional data quality defects.
- Transparent audit log explaining actions and ecological justifications.
- Cleaned dataset free of formatting discrepancies, ready for quantitative analysis.",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'spreadsheet',
                'deliverables' => [
                    'Original Dataset in CSV or XLSX',
                    'Cleaned Dataset in CSV or XLSX',
                    'Data Quality Audit Log in XLSX',
                    'Data Quality Assessment & Assumptions Report in PDF or DOCX',
                ],
                'rubric' => [
                    ['criterion' => 'Data Quality Audit Thoroughness', 'title' => 'Data Quality Audit Thoroughness', 'points' => 30, 'maxScore' => 30, 'description' => 'Systematic detection of all missing values, duplicate entries, typos, and formatting anomalies.'],
                    ['criterion' => 'Cleaning Execution & Data Integrity', 'title' => 'Cleaning Execution & Data Integrity', 'points' => 30, 'maxScore' => 30, 'description' => 'Accurate, justified corrections and imputations without data distortion or fabrication.'],
                    ['criterion' => 'Original Data Preservation & Reproducibility', 'title' => 'Original Data Preservation & Reproducibility', 'points' => 20, 'maxScore' => 20, 'description' => 'Strict preservation of original raw file; reproducible transformation workflow.'],
                    ['criterion' => 'Documentation of Assumptions & Justifications', 'title' => 'Documentation of Assumptions & Justifications', 'points' => 20, 'maxScore' => 20, 'description' => 'Clear, professional audit log detailing the scientific reasoning for each change.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 3 — Data Quality & Cleaning',
                    'team' => 'Biology & Life Sciences',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => false,
                    'accepted_file_types' => ['.csv', '.xlsx', '.pdf', '.docx'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'HBRI_Data_Quality_Assessment_and_Cleaning_Log.xlsx', 'title' => 'Data Quality Assessment & Cleaning Log (XLSX)', 'size' => '2 KB'],
                        ['filename' => 'HBRI_Kathmandu_Urban_Biodiversity_Original_Dataset.xlsx', 'title' => 'Kathmandu Biodiversity Original Dataset (XLSX)', 'size' => '9 KB'],
                        ['filename' => 'HBRI_Biodiversity_Dataset_README_and_Attribution.pdf', 'title' => 'Dataset README & Project Dossier (PDF)', 'size' => '8 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'GBIF Best Practices for Publishing Biodiversity Data', 'url' => 'https://www.gbif.org/data-quality-requirements', 'type' => 'Data Quality Guide'],
                        ['title' => 'Data Carpentry for Biology: Spreadsheet Organization for Researchers', 'url' => 'https://datacarpentry.org/spreadsheet-ecology-lesson/', 'type' => 'Educational Tutorial'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 06 — Basic Biological Data Analysis and Visualization
            // =========================================================================
            [
                'id' => 'task_bio_06',
                'internship_id' => $internshipId,
                'task_number' => 6,
                'title' => 'Basic Biological Data Analysis and Visualization',
                'short_description' => 'Analyze the cleaned biodiversity dataset using spreadsheet formulas, calculate species richness and taxonomic proportions, and produce at least two informative biological charts.',
                'background_context' => "Ecologists transform raw observation tables into scientific insight through summary statistics and visual analytics.\n\nSupervisor Guidance from Dr. Aarav Karki:\n'Now comes the exciting phase: seeing what our Kathmandu Valley data actually reveals! You do not need programming code or complex statistical software. Using familiar spreadsheet functions (`COUNTIF`, `SUM`, Pivot Tables), calculate species richness across the four habitat zones, find the taxonomic class proportions, and build at least two clean, publication-ready charts.'",
                'instructions' => "### Objective
Perform quantitative descriptive biological analysis on the cleaned Kathmandu dataset using spreadsheet tools, compute core ecological metrics, generate at least two meaningful visualizations, and write a summary of findings.

### Supervisor Guidance
*\"A good biological chart tells a story at a glance. When you plot species richness across urban parks versus forest reserves, label your axes clearly, include units and sample sizes, and ensure your visual presentation is honest and free from visual distortion.\"* — **Dr. Aarav Karki, Ecological Education Lead**

### Step-by-Step Instructions
1. **Download Analysis Template**:
   - Download *HBRI_Biological_Data_Analysis_and_Chart_Workbook.xlsx*.
2. **Calculate Core Ecological Metrics**:
   - Calculate Total Observations (N) and Total Individual Organisms Count across the dataset.
   - Calculate Distinct Species Richness (S) per habitat zone (Urban Parks, Campus Green, Riparian Corridor, Forest Fringe).
   - Calculate Taxonomic Class Proportions (% Aves, % Insecta, % Magnoliopsida, % Mammalia, % Reptilia).
   - Identify Dominant Species (highest relative abundance in urban core vs. forest fringe).
3. **Construct Meaningful Biological Visualizations (Minimum 2 Charts)**:
   - **Chart 1:** Column/Bar chart comparing Species Richness (S) across the four habitat zones.
   - **Chart 2:** Pie or Donut chart showing Taxonomic Class composition across the Kathmandu study.
   - *(Optional Chart 3):* Relative frequency chart of dominant bird species in urban parks.
4. **Format Visualizations Professionally**:
   - Ensure all charts feature clear descriptive titles, labeled axes, clean color palettes, data labels, and source notes.
5. **Write Preliminary Findings Summary**:
   - Compile a 2-page document interpreting the quantitative patterns revealed by your formulas and charts.

### Deliverables
- Biological Data Analysis Spreadsheet Workbook (`XLSX`).
- Biological Charts and Figures (embedded in workbook or exported as `PNG`/`PDF`).
- Preliminary Findings Summary Document (`PDF` or `DOCX`).

### Accepted Formats
XLSX, CSV, PDF, DOCX, PNG.

### Acceptance Criteria
- Accurate mathematical calculations of species richness and abundance using spreadsheet formulas.
- At least two well-designed, properly labeled biological visualizations.
- Correct ecological interpretation without exaggerated or unsupported claims.
- Clear presentation of dominant species and habitat differences.",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'spreadsheet',
                'deliverables' => [
                    'Biological Data Analysis Workbook in XLSX',
                    'At least two Biological Charts in PNG, PDF, or embedded in XLSX',
                    'Preliminary Findings Summary Document in PDF or DOCX',
                ],
                'rubric' => [
                    ['criterion' => 'Analytical Calculations & Metric Accuracy', 'title' => 'Analytical Calculations & Metric Accuracy', 'points' => 30, 'maxScore' => 30, 'description' => 'Precision in calculating species richness, totals, relative abundance, and proportions.'],
                    ['criterion' => 'Visualization Quality & Chart Design', 'title' => 'Visualization Quality & Chart Design', 'points' => 25, 'maxScore' => 25, 'description' => 'Professional visual formatting, labeled axes, clear legends, and honest scaling.'],
                    ['criterion' => 'Interpretation of Ecological Patterns', 'title' => 'Interpretation of Ecological Patterns', 'points' => 25, 'maxScore' => 25, 'description' => 'Insightful explanation of community composition and habitat variation.'],
                    ['criterion' => 'Non-Exaggerated Scientific Reporting', 'title' => 'Non-Exaggerated Scientific Reporting', 'points' => 20, 'maxScore' => 20, 'description' => 'Objective reporting anchored strictly in empirical data without unsupported speculation.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 3 — Analysis & Visualization',
                    'team' => 'Biology & Life Sciences',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => false,
                    'accepted_file_types' => ['.xlsx', '.csv', '.pdf', '.docx', '.png'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'HBRI_Biological_Data_Analysis_and_Chart_Workbook.xlsx', 'title' => 'Biological Data Analysis & Chart Workbook (XLSX)', 'size' => '2 KB'],
                        ['filename' => 'HBRI_Biodiversity_Dataset_README_and_Attribution.pdf', 'title' => 'Dataset README & Project Dossier (PDF)', 'size' => '8 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'Microsoft Support: Create a Pivot Table and Calculate Summary Statistics in Excel', 'url' => 'https://support.microsoft.com', 'type' => 'Software Reference'],
                        ['title' => 'Khan Academy: Summarizing Data and Making Charts for Biology', 'url' => 'https://www.khanacademy.org/science/biology', 'type' => 'Educational Course'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 07 — Scientific Interpretation, Discussion and Limitations
            // =========================================================================
            [
                'id' => 'task_bio_07',
                'internship_id' => $internshipId,
                'task_number' => 7,
                'title' => 'Scientific Interpretation, Discussion and Limitations',
                'short_description' => 'Interpret your analytical findings in relation to your original research question and hypothesis, compare observations with published literature, evaluate study limitations, and recommend future research.',
                'background_context' => "Data alone is not science; science is the intellectual process of explaining what the data means, why observed patterns exist, and acknowledging what our data cannot tell us.\n\nSupervisor Guidance from Dr. Aarav Karki:\n'In this assignment, you step into the shoes of a mature researcher. Connect your Task 6 results back to the research question you formulated in Task 1. Compare your findings with the literature you reviewed in Task 2. Did the forest fringes exhibit significantly higher species richness? Why do House Sparrows and Feral Pigeons crowd Ratna Park? Most importantly: be honest about limitations—our 70 records cannot answer questions about night owls or winter migrants.'",
                'instructions' => "### Objective
Synthesize analytical results with your initial research question and hypothesis, explain underlying ecological mechanisms, compare findings with prior literature, identify methodological limitations, and propose future research directions.

### Supervisor Guidance
*\"Great scientists are distinguished by their humility. Never make sweeping claims that go beyond your data. If your data shows 21 species in Godavari and 11 in Ratna Park, you can conclude that observed spring richness was higher in the forest fringe; you cannot claim that urban parks are ecological deserts. State conclusions responsibly.\"* — **Dr. Aarav Karki, Ecological Education Lead**

### Step-by-Step Instructions
1. **Download the Discussion & Limitations Template**:
   - Download *HBRI_Results_Discussion_and_Limitations_Template.docx*.
2. **Evaluate Your Hypothesis**:
   - Explicitly state whether empirical data supports or refutes your Null (H0) and Alternative (H1) hypotheses.
3. **Analyze Ecological Drivers**:
   - Explain biological mechanisms causing observed patterns: canopy complexity, food web diversity, nesting site availability, and human disturbance.
4. **Compare Findings with Scientific Literature**:
   - Synthesize your results with findings from Bhandari & Chalise (2016), Inskipp et al. (2016), and Katuwal et al. (2020).
5. **Identify Methodological Limitations & Biases**:
   - Document at least three study limitations (e.g., sample size of 70 records, diurnal morning observation window, seasonal spring constraint, detectability bias).
6. **Formulate Future Research Recommendations**:
   - Propose realistic follow-up investigations (e.g., multi-season monitoring, acoustic bird logging, municipal urban green corridor design).

### Deliverables
- Scientific Interpretation and Discussion Document (`PDF` or `DOCX`).
- Comparative Literature Synthesis Matrix (`XLSX` or `DOCX`).
- Study Limitations & Future Directions Statement (`PDF` or `DOCX`).

### Accepted Formats
PDF, DOCX, PPTX.

### Acceptance Criteria
- Explicit, evidence-based evaluation of original research question and hypotheses.
- Rigorous comparison with published literature from Task 2.
- Clear articulation of at least three legitimate methodological limitations.
- Responsible, scientifically conservative conclusions avoiding unwarranted extrapolations.",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'document',
                'deliverables' => [
                    'Scientific Interpretation and Discussion Document in PDF or DOCX',
                    'Comparative Literature Synthesis Matrix in XLSX or DOCX',
                    'Study Limitations & Future Directions Statement in PDF or DOCX',
                ],
                'rubric' => [
                    ['criterion' => 'Synthesis with Research Question & Hypothesis', 'title' => 'Synthesis with Research Question & Hypothesis', 'points' => 30, 'maxScore' => 30, 'description' => 'Evidence-based evaluation of original hypotheses directly linked to analytical findings.'],
                    ['criterion' => 'Ecological Mechanism & Literature Comparison', 'title' => 'Ecological Mechanism & Literature Comparison', 'points' => 25, 'maxScore' => 25, 'description' => 'Sound biological explanation of drivers and thorough integration with prior literature.'],
                    ['criterion' => 'Methodological Limitations & Bias Awareness', 'title' => 'Methodological Limitations & Bias Awareness', 'points' => 25, 'maxScore' => 25, 'description' => 'Critical, transparent identification of study constraints, sample size, and sampling biases.'],
                    ['criterion' => 'Future Research & Responsible Recommendations', 'title' => 'Future Research & Responsible Recommendations', 'points' => 20, 'maxScore' => 20, 'description' => 'Feasible follow-up studies and practical urban conservation recommendations.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 4 — Interpretation & Discussion',
                    'team' => 'Biology & Life Sciences',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => false,
                    'accepted_file_types' => ['.docx', '.pdf', '.pptx'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'HBRI_Results_Discussion_and_Limitations_Template.docx', 'title' => 'Results, Discussion & Limitations Template (DOCX)', 'size' => '3 KB'],
                        ['filename' => 'HBRI_Biodiversity_Dataset_README_and_Attribution.pdf', 'title' => 'Dataset README & Project Dossier (PDF)', 'size' => '8 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'PLOS Biology: Ten Simple Rules for Writing the Discussion Section', 'url' => 'https://journals.plos.org/ploscompbiol/article?id=10.1371/journal.pcbi.1005619', 'type' => 'Academic Writing Reference'],
                        ['title' => 'Ecological Society of America: Communicating Science Responsibly', 'url' => 'https://www.esa.org', 'type' => 'Professional Standard'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 08 — Final Mini Research Report and Research Presentation
            // =========================================================================
            [
                'id' => 'task_bio_08',
                'internship_id' => $internshipId,
                'task_number' => 8,
                'title' => 'Final Mini Research Report and Research Presentation',
                'short_description' => 'Consolidate your entire research workflow into a formal academic Mini Research Report in PDF format and an Academic Research Poster or presentation slide deck.',
                'background_context' => "The final milestone of a scientific internship is communicating your findings to the broader scientific community.\n\nSupervisor Guidance from Dr. Aarav Karki:\n'Congratulations on completing your research inquiry! You have formulated a question, reviewed literature, designed a protocol, cleaned data, calculated metrics, and interpreted patterns. Now, synthesize your outputs into a polished, publication-ready Mini Research Report and an academic research poster. This capstone portfolio piece demonstrates your readiness for university-level science and will be proudly showcased in your verified Skill Passport.'",
                'instructions' => "### Objective
Assemble and refine all outputs from Assignments 1 through 7 into a comprehensive, professional Mini Research Report and create an academic research poster presentation summarizing your Kathmandu Valley biodiversity study.

### Supervisor Guidance
*\"A scientific report is a cohesive narrative of inquiry. Ensure your Abstract provides a complete 200-word overview, your Methods section is reproducible, your charts are high-resolution with captions, and your references are impeccable. Stand tall in your scientific voice.\"* — **Dr. Aarav Karki, Ecological Education Lead**

### Step-by-Step Instructions
1. **Download Capstone Templates**:
   - Download *HBRI_Final_Mini_Research_Report_Template.docx* and *HBRI_Academic_Research_Poster_Template.pptx*.
2. **Structure the Mini Research Report**:
   - Consolidate your work into the standard IMRAD format:
     1. Title & Author Affiliation
     2. Abstract (150–200 words summarizing problem, method, findings, and conclusion)
     3. Introduction & Background (from Tasks 1 & 2)
     4. Research Question & Hypotheses (from Task 1)
     5. Methodology & Study Design (from Tasks 3 & 4)
     6. Data Quality & Cleaning Summary (from Task 5)
     7. Results & Biological Charts (from Task 6)
     8. Discussion & Comparison with Literature (from Task 7)
     9. Study Limitations & Ethical Compliance (from Tasks 3 & 7)
     10. Conclusions & Conservation Recommendations
     11. Acknowledgments & APA References List
3. **Design the Academic Research Poster or Slide Presentation**:
   - Populate the 4-panel poster structure (Introduction/Question, Methodology/Dataset, Key Visual Results, Discussion/Recommendations).
4. **Compile Supporting Materials**:
   - Include your cleaned dataset and analysis spreadsheet.
5. **Write a Project Reflection**:
   - Write a 1-page personal reflection on what you learned about biological inquiry, scientific ethics, and your growth as a junior researcher.

### Deliverables
- Final Mini Research Report (`PDF` required; `DOCX` optional companion).
- Academic Research Poster or Presentation Deck (`PPTX`, `PDF`, or `PNG`).
- Supporting Cleaned Data & Analysis Workbook (`XLSX`).
- Personal Research Reflection Memo (`PDF` or `DOCX`).

### Accepted Formats
PDF, DOCX, PPTX, PNG, JPG, CSV, XLSX, ZIP.

### Acceptance Criteria
- Complete, publication-structured scientific report adhering to standard IMRAD format.
- Professional academic research poster communicating findings with high visual clarity.
- Full bibliographic citations in APA 7th edition without fabricated references.
- Thoughtful personal reflection detailing scientific growth and data literacy achievements.",
                'estimated_hours' => '6-8 hours',
                'submission_type' => 'document',
                'deliverables' => [
                    'Final Mini Research Report in PDF',
                    'Academic Research Poster or Slide Presentation in PPTX or PDF',
                    'Supporting Cleaned Dataset & Analysis Workbook in XLSX',
                    'Personal Research Reflection Memo in PDF or DOCX',
                ],
                'rubric' => [
                    ['criterion' => 'Scientific Report Structure & Completeness (IMRAD)', 'title' => 'Scientific Report Structure & Completeness (IMRAD)', 'points' => 30, 'maxScore' => 30, 'description' => 'Exemplary academic structure, clear abstract, rigorous methodology, and complete sections.'],
                    ['criterion' => 'Research Poster Design & Visual Communication', 'title' => 'Research Poster Design & Visual Communication', 'points' => 25, 'maxScore' => 25, 'description' => 'Aesthetic poster layout, legible typography, compelling charts, and concise narrative.'],
                    ['criterion' => 'Analytical Synthesis & Evidence Consistency', 'title' => 'Analytical Synthesis & Evidence Consistency', 'points' => 25, 'maxScore' => 25, 'description' => 'Seamless alignment between research question, empirical data, discussion, and conclusions.'],
                    ['criterion' => 'Self-Reflection & Scientific Growth', 'title' => 'Self-Reflection & Scientific Growth', 'points' => 20, 'maxScore' => 20, 'description' => 'Mature personal reflection on ethical biological research, data literacy, and skills acquired.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 4 — Capstone Report & Presentation',
                    'team' => 'Biology & Life Sciences',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => false,
                    'accepted_file_types' => ['.pdf', '.docx', '.pptx', '.png', '.jpg', '.csv', '.xlsx', '.zip'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'HBRI_Final_Mini_Research_Report_Template.docx', 'title' => 'Final Mini Research Report Template (DOCX)', 'size' => '3 KB'],
                        ['filename' => 'HBRI_Academic_Research_Poster_Template.pptx', 'title' => 'Academic Research Poster Template (PPTX)', 'size' => '2 KB'],
                        ['filename' => 'HBRI_Biodiversity_Dataset_README_and_Attribution.pdf', 'title' => 'Dataset README & Project Dossier (PDF)', 'size' => '8 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'Council of Science Editors: Scientific Style and Scientific Paper Publishing', 'url' => 'https://www.councilscienceeditors.org', 'type' => 'Publishing Standard'],
                        ['title' => 'Nature Education: How to Prepare a Scientific Presentation and Poster', 'url' => 'https://www.nature.com/scitable', 'type' => 'Academic Presentation Guide'],
                    ],
                ],
            ],
        ];
    }
}
