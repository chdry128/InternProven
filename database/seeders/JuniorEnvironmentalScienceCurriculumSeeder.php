<?php

namespace Database\Seeders;

use App\Models\Enrollment;
use App\Models\Internship;
use App\Models\Submission;
use App\Models\Task;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JuniorEnvironmentalScienceCurriculumSeeder extends Seeder
{
    /**
     * Seed the InternProven Junior Environmental Science & Sustainability Research Curriculum.
     */
    public function run(): void
    {
        DB::transaction(function () {
            // 1. Create or update Program 01
            $internship = Internship::updateOrCreate(
                ['id' => 'int_jr_env_01'],
                [
                    'slug' => 'environmental-science-sustainability-research',
                    'title' => 'Environmental Science & Sustainability Research',
                    'discipline' => 'Science',
                    'academic_tier' => 'junior',
                    'status' => 'draft', // Initial draft status per prompt section 8
                    'level' => 'Beginner',
                    'total_tasks' => 10,
                    'estimated_duration' => '4 weeks',
                    'weekly_effort' => '3-5 hrs/week',
                    'enrollment_fee' => 0.00,
                    'currency' => 'NPR',
                    'target_audience' => '+2 Science (Grade 11 & Grade 12) Students',
                    'final_project_title' => 'Environmental Research & Sustainability Report',
                    'description' => 'A structured, project-based scientific research internship for +2 students in Nepal. Working as a Junior Environmental Research Assistant at GreenFuture Research, you will investigate a local ecological challenge, formulate hypotheses, collect and analyse observational data, connect evidence to school-level chemistry and biology principles, and deliver a publishable sustainability action plan.',
                    'short_description' => 'Hands-on environmental research simulation for +2 Science students: investigate local pollution, analyse field datasets, and draft evidence-based sustainability solutions.',
                    'learning_outcomes' => [
                        'Formulate testable environmental hypotheses and identify independent and dependent variables',
                        'Synthesize scientific literature from credible peer-reviewed and institutional environmental sources',
                        'Design safe, ethical community observational checklists and clean tabular field datasets',
                        'Construct clear data visualisations and apply descriptive statistics to environmental findings',
                        'Explain ecological degradation using Grade 11/12 biology and chemistry principles (biogeochemical cycles, pH, eutrophication, polymers)',
                        'Develop feasible, community-focused sustainability proposals and present scientific findings professionally',
                    ],
                    'prerequisites' => [
                        'Currently enrolled in or completed Grade 11 or 12 (+2 Science or equivalent high school program)',
                        'Foundational understanding of school-level ecology, basic chemistry, and arithmetic percentages',
                        'Access to a computer or smartphone with an internet connection and spreadsheet software (Google Sheets or Excel)',
                        'Commitment to safe, observational study without hazardous chemical testing or unsupervised fieldwork',
                    ],
                    'curriculum_connections' => [
                        'Biology' => 'Ecology, ecosystems, energy flow, food webs, biodiversity loss, and human environmental impact',
                        'Chemistry' => 'Water quality, pH scale, chemical oxygen demand, greenhouse gases, non-biodegradable polymers, and acid precipitation',
                        'Physics' => 'Energy conservation, renewable solar/hydro resources, thermodynamics in ecosystems, and environmental acoustics',
                        'Mathematics' => 'Descriptive statistics, frequency distributions, percentage changes, ratios, linear trends, and chart interpretation',
                    ],
                    'instructor_name' => 'Prof. Kripa Sharma, Ph.D.',
                    'instructor_title' => 'Senior Environmental Research Fellow',
                    'instructor_organization' => 'GreenFuture Research & InternProven Junior',
                    'featured' => false,
                    'is_featured' => true,
                    'recommended' => true,
                    'next_task_title' => 'Task 1: Environmental Problem Identification',
                    'next_task_id' => 'task_jr_env_01',
                ]
            );

            // 2. Insert all 10 tasks
            $tasks = $this->getTasks($internship->id);

            foreach ($tasks as $taskData) {
                Task::updateOrCreate(
                    ['id' => $taskData['id']],
                    $taskData
                );
            }

            // Synchronize task count
            $actualCount = Task::where('internship_id', $internship->id)->count();
            $internship->update(['total_tasks' => $actualCount]);
        });
    }

    private function getTasks(string $internshipId): array
    {
        return [
            // =========================================================================
            // WEEK 1 — Research Foundations
            // =========================================================================
            [
                'id' => 'task_jr_env_01',
                'internship_id' => $internshipId,
                'task_number' => 1,
                'title' => 'Task 1: Environmental Problem Identification',
                'short_description' => 'Select a real-world environmental issue affecting a community in Nepal, define its scope, and write a 300-400 word problem statement with evidence.',
                'background_context' => "Welcome to GreenFuture Research! As a Junior Environmental Research Assistant, you have been assigned to our Himalayan Ecological Monitoring Unit. Before any scientific team can propose solutions or conduct field studies, researchers must clearly define the problem they are addressing. In Nepal, communities face diverse ecological challenges—from urban air quality in Kathmandu to plastic accumulation in river basins and agricultural soil degradation in the Terai. Your initial briefing requires you to choose one specific issue and build an evidence-backed problem statement.",
                'instructions' => "### 1. Introduction & Overview
In this foundational task, you will practice identifying and defining an environmental issue. Good scientific research starts with a specific, observable problem rather than a vague complaint.

### 2. Learning Objectives (+2 Science Curriculum)
- Connect classroom knowledge of ecosystem disruption and pollution to real local environments.
- Distinguish between primary environmental causes (e.g., untreated municipal runoff) and symptoms (e.g., algal blooms).
- Practice objective, evidence-based scientific writing.

### 3. Background Scientific Concepts
- **Ecosystem Equilibrium:** Natural systems maintain a delicate balance of biotic and abiotic factors. Human activities disrupt this equilibrium.
- **Pollution Typology:** Point source (traceable to a single pipe/site) vs. non-point source pollution (diffuse agricultural runoff or widespread street litter).
- **Biodiversity Stressors:** Habitat fragmentation, invasive species, and persistent non-biodegradable wastes.

### 4. Workplace Simulation & Scenario
GreenFuture Research has initiated an environmental observatory across provincial municipalities in Nepal. Your team supervisor, Prof. Kripa Sharma, has requested that you prepare an initial Problem Briefing Memo identifying an ecological problem you have observed or studied in your municipality, district, or region.

### 5. Step-by-Step Instructions
1. **Select an Environmental Focus Area:** Choose one of the following themes in a Nepalese setting:
   - *Option A:* Single-use plastic waste accumulation along rivers or public corridors.
   - *Option B:* Urban particulate air pollution (\$PM_{2.5}$ / \$PM_{10}$) during winter inversion months.
   - *Option C:* Domestic solid waste management and landfill overflow.
   - *Option D:* Urban stream / water quality degradation in local river systems (e.g., Bagmati, Bishnumati, Seti, or local tributaries).
   - *Option E:* Forest fringe degradation, roadside soil erosion, or loss of green canopy.
2. **Draft the Problem Title:** Create a precise, formal title specifying the issue and geographic focus (e.g., *'Assessment of Single-Use Plastic Waste Density Along the Bishnumati River Corridor in Ward 16, Kathmandu'*).
3. **Write the Problem Description (300–400 words):**
   - **Context:** Where does this problem occur and who or what is affected?
   - **Root Causes:** What human activities, industrial processes, or infrastructural gaps cause this issue?
   - **Ecological & Human Health Impact:** How does it impact local flora, fauna, soil, water, or human residents?
   - **Need for Investigation:** Why is current action insufficient, and why does this issue deserve structured study?
4. **Attach Evidence & Observations:** Provide at least two reliable references (e.g., reports from the Ministry of Forests and Environment, ICIMOD, municipal waste audits, or peer-reviewed environmental articles) or detailed personal observations from safe public locations.
5. **Review Submission Checklist:** Verify word count, formatting, and safety standards before uploading.

### 6. Worked Example
*Problem Title:* Rapid Accumulation of Multi-layer Plastic Packaging in Suburban Drain Outfalls: A Case Study of Ward 4, Lalitpur Metropolitan City.  
*Sample Excerpt:* Over the past three years, municipal open drainage canals in Ward 4 have experienced chronic blockages due to low-density polyethylene (LDPE) and metallized polypropylene food packaging. During pre-monsoon precipitation events, stagnant water pools behind these blockages, creating vector breeding habitats for mosquitoes (*Culex* species) and contaminating shallow groundwater wells used by twenty-four local households...

### 7. Learning Resources & Study References
- Department of Environment, Nepal (Air Quality Monitoring Bulletins): safe open portal.
- ICIMOD Environmental Knowledge Portal (Himalayan waste and atmosphere reports).
- Nepal Central Bureau of Statistics (CBS) Environment Statistics Compendium.

### 8. Recommended Free Tools
- Google Docs or LibreOffice Writer for drafting.
- Google Earth / OpenStreetMap (to verify geographic locations and ward boundaries safely).

### 9. Submission Checklist
- [ ] Descriptive Problem Title with geographic focus.
- [ ] 300–400 word formal problem description addressing context, causes, impacts, and need.
- [ ] At least two cited sources or documented observational notes.
- [ ] Optional safe photograph, municipal map clip, or schematic diagram.

### 10. Evaluation Rubric & Marking Scheme
- **Problem Identification & Focus (25 pts):** Clear, well-scoped issue defined with precise geographic and ecological boundaries.
- **Scientific Relevance & Cause Analysis (25 pts):** Correctly connects physical observations to ecological principles (matter cycles, pollution types).
- **Supporting Evidence & Documentation (25 pts):** Cites at least two credible institutional/scientific sources or verifiable public observations.
- **Clarity, Structure & Professionalism (25 pts):** Well-organized writing (300–400 words), free from emotional exaggeration or unverified claims.

### 11. Common Pitfalls to Avoid
- *Being too broad:* Writing about 'Global Climate Change' instead of a tangible local issue in Nepal.
- *Prescribing solutions prematurely:* Task 1 is about diagnosing the problem; solutions come in Task 8.
- *Lacking evidence:* Making claims like 'the whole city is ruined' without citing a report or observational count.

### 12. Safety, Ethics & Academic Integrity
- **Safety Rule:** Conduct observations only from safe, publicly accessible sidewalks or public grounds. Do NOT enter landfills, dangerous riverbanks, private properties, or active industrial zones.
- **Integrity Rule:** Cite all external facts with author/organization and year. Never fabricate data or quotes.",
                'estimated_hours' => '3-4 hours',
                'submission_type' => 'written_answer',
                'deliverables' => [
                    ['id' => 'd1', 'title' => 'Formal Problem Title & Scope', 'description' => 'Targeted topic with defined geographic location', 'required' => true],
                    ['id' => 'd2', 'title' => 'Problem Statement Essay (300-400 words)', 'description' => 'Covering context, causes, impacts, and justification for research', 'required' => true],
                    ['id' => 'd3', 'title' => 'Two Verified References or Observational Citations', 'description' => 'Institutional reports, news audits, or scientific publications', 'required' => true],
                ],
                'rubric' => [
                    ['id' => 'r1', 'title' => 'Problem Identification & Focus', 'description' => 'Clear, well-scoped issue with geographical and ecological bounds', 'maxScore' => 25],
                    ['id' => 'r2', 'title' => 'Scientific Relevance & Root Causes', 'description' => 'Accurately connects observations to ecological and environmental principles', 'maxScore' => 25],
                    ['id' => 'r3', 'title' => 'Supporting Evidence & Citations', 'description' => 'Includes at least two credible sources or structured field notes', 'maxScore' => 25],
                    ['id' => 'r4', 'title' => 'Clarity & Professional Tone', 'description' => 'Well-structured 300-400 word essay with objective scientific language', 'maxScore' => 25],
                ],
            ],

            [
                'id' => 'task_jr_env_02',
                'internship_id' => $internshipId,
                'task_number' => 2,
                'title' => 'Task 2: Research Question & Hypothesis Formulation',
                'short_description' => 'Translate your environmental problem into a testable research question, develop null and alternative hypotheses, and identify variables.',
                'background_context' => "A scientific investigation cannot proceed on general curiosity alone; it requires precision. At GreenFuture Research, all junior investigators must frame their chosen inquiry into a falsifiable hypothesis and clearly define which factors will be measured (dependent variable) and which conditions or comparisons will be investigated (independent variable).",
                'instructions' => "### 1. Introduction & Overview
In this task, you will convert the problem identified in Task 1 into a rigorous scientific research question and formulate testable hypotheses.

### 2. Learning Objectives (+2 Science Curriculum)
- Understand the scientific method: question, hypothesis, variable isolation, and experimental control.
- Distinguish between independent variables (cause), dependent variables (effect/measurement), and controlled/confounding variables.
- Write directional hypotheses supported by scientific rationale.

### 3. Background Scientific Concepts
- **Falsifiability:** A scientific hypothesis must be capable of being proven wrong through observation or measurement.
- **Independent Variable (\$X$):** The factor being compared, categorized, or monitored across locations/times.
- **Dependent Variable (\$Y$):** The measured outcome (e.g., count of plastic items, turbidity level, percentage cover).
- **Confounding Factors:** External variables (such as recent rain, day of the week, or holiday traffic) that could distort results if ignored.

### 4. Workplace Simulation & Scenario
Your supervisor at GreenFuture Research has approved your problem focus from Task 1. Now, you must prepare a Research Design Brief defining your central research question, hypothesis, and variable classification matrix.

### 5. Step-by-Step Instructions
1. **Formulate the Central Research Question:**
   - Must be clear, focused, and measurable.
   - Avoid yes/no questions; use analytical formats such as *'To what extent does X vary between Location A and Location B?'* or *'How does the volume of Y change over time period Z?'*
2. **Formulate Your Hypotheses:**
   - **Alternative Hypothesis (\$H_1$):** State the expected relationship or difference based on your understanding of the science.
   - **Null Hypothesis (\$H_0$):** State that there is no significant difference or relationship.
3. **Define Your Research Variables:**
   - *Independent Variable:* What condition, location, or time factor are you investigating?
   - *Dependent Variable:* What exact metric will you count, estimate, or measure? Include units (e.g., items per $10\\text{ m}^2$, milligrams per liter, subjective rating on a 1-5 scale).
   - *Controlled / Confounding Variables:* List at least two extraneous factors you must hold constant or note during data collection.
4. **Explain Your Methodological Rationale (150–200 words):** Explain why this question is practically investigate-able by a junior student without requiring specialized laboratory apparatus or hazardous activities.

### 6. Worked Example
*Research Question:* How does the density of single-use plastic food packaging differ between a commercial marketplace corridor and a nearby residential riverside footpath in Ward 3, Pokhara?  
*Alternative Hypothesis (\$H_1$):* Commercial marketplace corridors exhibit a significantly higher density of discarded plastic packaging ($>3\\times$) compared to residential river footpaths due to higher pedestrian turnover and insufficient public disposal receptacles.  
*Null Hypothesis (\$H_0$):* There is no significant difference in plastic packaging density between commercial and residential corridors.  
*Independent Variable:* Location type (Commercial market vs. Residential riverside).  
*Dependent Variable:* Number of discarded plastic items per 50-meter walking transect.  
*Controlled Factors:* Time of observation (recorded before municipal morning street cleaning), weather conditions (no heavy rain within 6 hours).

### 7. Learning Resources & Study References
- Khan Academy: 'The Scientific Method' and 'Controlled Experiments'.
- OpenStax Biology 2e: Chapter 1 — The Study of Life and Scientific Inquiry.

### 8. Recommended Free Tools
- Google Docs or Word processor.
- Concept mapping software (e.g., Draw.io or hand-drawn legible flowcharts).

### 9. Submission Checklist
- [ ] Central research question written in standard scientific format.
- [ ] Formal \$H_1$ (Alternative) and \$H_0$ (Null) hypotheses.
- [ ] Clear categorization of Independent, Dependent, and Controlled/Confounding variables with measurement units.
- [ ] 150-200 word methodological feasibility explanation.

### 10. Evaluation Rubric & Marking Scheme
- **Research Question Quality (25 pts):** Specific, non-trivial, and practically measurable.
- **Hypothesis Formulation (25 pts):** Testable, grounded in scientific logic, with clearly articulated \$H_1$ and \$H_0$.
- **Variable Identification & Control (25 pts):** Correctly classifies variables and addresses potential confounding factors.
- **Feasibility & Safety Analysis (25 pts):** Proposes safe, accessible investigation methods suitable for +2 level study.

### 11. Common Pitfalls to Avoid
- Writing a research question that cannot be answered with data (e.g., 'Why do people not care about nature?').
- Forgetting to define measurement units for the dependent variable.
- Proposing dangerous chemical tests instead of safe observational metrics.

### 12. Safety, Ethics & Academic Integrity
- Hypotheses must be your original work. Do not copy questions verbatim from internet forums.",
                'estimated_hours' => '3-4 hours',
                'submission_type' => 'written_answer',
                'deliverables' => [
                    ['id' => 'd1', 'title' => 'Formal Research Question', 'description' => 'Measurable and analytical scientific inquiry', 'required' => true],
                    ['id' => 'd2', 'title' => 'Hypothesis Pair (H1 and H0)', 'description' => 'Testable alternative and null hypotheses', 'required' => true],
                    ['id' => 'd3', 'title' => 'Variables Classification Matrix', 'description' => 'Independent, dependent, and controlled variables with units', 'required' => true],
                    ['id' => 'd4', 'title' => 'Methodological Feasibility Rationale', 'description' => '150-200 words justifying the safety and practicality of the investigation', 'required' => true],
                ],
                'rubric' => [
                    ['id' => 'r1', 'title' => 'Research Question Quality', 'description' => 'Specific, measurable, and relevant to Nepalese environmental context', 'maxScore' => 25],
                    ['id' => 'r2', 'title' => 'Hypothesis Logic & Structure', 'description' => 'Falsifiable, directional alternative hypothesis and corresponding null hypothesis', 'maxScore' => 25],
                    ['id' => 'r3', 'title' => 'Variable Identification & Rigor', 'description' => 'Clearly defines independent, dependent, and confounding variables with units', 'maxScore' => 25],
                    ['id' => 'r4', 'title' => 'Feasibility & Scientific Reasoning', 'description' => 'Realistic rationale demonstrating how data can be collected safely', 'maxScore' => 25],
                ],
            ],

            [
                'id' => 'task_jr_env_03',
                'internship_id' => $internshipId,
                'task_number' => 3,
                'title' => 'Task 3: Scientific Literature Review',
                'short_description' => 'Locate three credible scientific or institutional sources related to your research topic, summarize key findings, compare perspectives, and write a 300-word review.',
                'background_context' => "Before collecting data, researchers conduct a literature review to discover what is already known and identify gaps in existing knowledge. In environmental research in South Asia, numerous reports from universities, environmental NGOs, and governmental agencies offer valuable baseline data. Your task at GreenFuture Research is to examine three credible sources and synthesize their findings.",
                'instructions' => "### 1. Introduction & Overview
In this task, you will locate three credible secondary sources (academic articles, institutional environmental briefs, or governmental reports), evaluate their methodology, and synthesize their findings into a cohesive 300-word literature review.

### 2. Learning Objectives (+2 Science Curriculum)
- Evaluate the credibility and authority of scientific publications vs. unverified internet claims.
- Practice scientific synthesis: finding common patterns and contradictions across multiple sources.
- Master formal citation standards (APA format: Author, Year, Title, Publisher/URL).

### 3. Background Scientific Concepts
- **Primary vs. Secondary Scientific Literature:** Primary sources report original research findings; secondary sources summarize and analyze existing studies.
- **Peer Review:** The evaluation of work by one or more people with similar competencies to maintain academic quality.
- **Baseline Data:** Historical benchmarks used to determine whether environmental conditions are improving or worsening.

### 4. Workplace Simulation & Scenario
Prof. Kripa Sharma has requested a Literature Briefing Document to establish baseline knowledge before your team approves any fieldwork. You will review three authoritative reports on your chosen environmental topic and prepare an integrated summary.

### 5. Step-by-Step Instructions
1. **Search for Three Credible Sources:**
   - Must be published by recognized educational, research, governmental, or international bodies (e.g., Tribhuvan University Central Department of Environmental Science, ICIMOD, Nepal Ministry of Forests and Environment, WHO, UNEP, or scientific journals via Google Scholar).
   - Avoid generic Wikipedia entries, anonymous blogs, or commercial advertisements.
2. **Analyze Each Source (Source Summaries):**
   - Record: Full Title, Author(s)/Organization, Publication Year, and verified URL.
   - Identify: What main scientific claim or measurement does the source report?
   - Identify: What methodology did the authors use (e.g., air sensor network, municipal waste sampling, water chemistry titrations)?
3. **Synthesize the Literature (300-word Review):**
   - Paragraph 1: Common findings across the literature (e.g., 'All three studies confirm that seasonal temperature inversions severely trap particulate matter in bowl-shaped valleys...').
   - Paragraph 2: Comparisons or differences (Did one study focus on industrial sources while another highlighted vehicular emissions?).
   - Paragraph 3: Unanswered questions or research gaps that your student study aims to address locally.
4. **Compile Standard References:** Write out full citations in APA format at the conclusion of your text.

### 6. Worked Example
*Source 1 Citation:* ICIMOD (2022). Air Quality and Atmospheric Brown Clouds in the Hindu Kush Himalaya: Summary for Policymakers. Kathmandu: International Centre for Integrated Mountain Development.  
*Key Takeaway:* Particulate matter concentrations (\$PM_{2.5}$) exceed WHO safe thresholds by up to ten times during dry winter months due to a combination of brick kilns, cross-border haze, and calm wind patterns.  
*Synthesis Excerpt:* Recent atmospheric evaluations in Nepal emphasize that local topography dramatically exacerbates anthropogenic pollution. While ICIMOD (2022) focuses on regional transboundary transport of aerosols, municipal monitoring by the Department of Environment (2023) highlights localized vehicular emissions along major transit arteries as the dominant daytime pollutant source...

### 7. Learning Resources & Study References
- Google Scholar (scholar.google.com) — search with filters e.g., 'Nepal plastic waste management', 'Kathmandu water quality'.
- ResearchGate (open-access environmental papers).
- Nepal Journals Online (NepJOL: nepjol.info) — repository of Nepalese academic journals.

### 8. Recommended Free Tools
- Google Scholar for discovery.
- Google Docs or LibreOffice for writing.

### 9. Submission Checklist
- [ ] Three complete source citations (Title, Author, Year, Source URL).
- [ ] Key findings summary for each of the three sources (approx. 50-75 words each).
- [ ] 300-word cohesive literature synthesis comparing findings and identifying knowledge gaps.
- [ ] APA style bibliography block.

### 10. Evaluation Rubric & Marking Scheme
- **Source Credibility & Selection (30 pts):** All three sources originate from authoritative scientific, academic, or governmental organizations.
- **Scientific Understanding & Accuracy (30 pts):** Demonstrates sound comprehension of the findings and methodologies reported in the sources.
- **Synthesis & Comparative Analysis (20 pts):** Connects the sources effectively rather than merely writing three isolated paragraphs.
- **Academic Referencing & Citation Rigor (20 pts):** Accurate, consistent citation formatting with zero plagiarized text.

### 11. Common Pitfalls to Avoid
- Citing non-scientific lifestyle blogs or opinion pieces.
- Copying and pasting abstracts directly instead of summarizing in your own words.
- Not explaining how the literature relates to your specific research question.

### 12. Safety, Ethics & Academic Integrity
- **Zero Plagiarism Policy:** Express all ideas in your own words. Quotations must be placed in quotation marks with exact attribution.",
                'estimated_hours' => '4-5 hours',
                'submission_type' => 'written_answer',
                'deliverables' => [
                    ['id' => 'd1', 'title' => 'Three Credible Source Citations & Summaries', 'description' => 'Author, Year, Title, Link, and core findings for 3 authoritative reports', 'required' => true],
                    ['id' => 'd2', 'title' => 'Integrated Literature Synthesis (300 words)', 'description' => 'Comparative overview identifying commonalities, contrasts, and research gaps', 'required' => true],
                    ['id' => 'd3', 'title' => 'Formal APA Reference List', 'description' => 'Accurately formatted bibliographic references', 'required' => true],
                ],
                'rubric' => [
                    ['id' => 'r1', 'title' => 'Source Credibility & Relevance', 'description' => 'Uses peer-reviewed, governmental, or institutional scientific publications', 'maxScore' => 30],
                    ['id' => 'r2', 'title' => 'Comprehension of Scientific Content', 'description' => 'Accurately captures data, methodologies, and core conclusions', 'maxScore' => 30],
                    ['id' => 'r3', 'title' => 'Synthesis & Gap Analysis', 'description' => 'Compares perspectives and highlights gaps relevant to the student project', 'maxScore' => 20],
                    ['id' => 'r4', 'title' => 'Referencing Rigor & Academic Honesty', 'description' => 'Original student writing with accurate APA citations', 'maxScore' => 20],
                ],
            ],

            // =========================================================================
            // WEEK 2 — Data Collection and Analysis
            // =========================================================================
            [
                'id' => 'task_jr_env_04',
                'internship_id' => $internshipId,
                'task_number' => 4,
                'title' => 'Task 4: Design a Data Collection Method & Field Protocol',
                'short_description' => 'Design a standardized observational checklist or anonymous survey instrument, establish sampling boundaries, and formulate a safety protocol.',
                'background_context' => "Reliable scientific research depends on standardized data collection protocols. If different observers collect data differently, the results cannot be compared. At GreenFuture Research, every field campaign operates under a strict Field Observation Protocol that defines where, when, and how measurements are recorded while safeguarding student safety and privacy.",
                'instructions' => "### 1. Introduction & Overview
In this task, you will design the instrument and protocol you will use to gather evidence for your research question. You will produce a complete observation sheet or survey template along with sampling instructions.

### 2. Learning Objectives (+2 Science Curriculum)
- Understand sampling methodology: random sampling, systematic sampling, and transects.
- Identify and mitigate observational bias and sampling error.
- Create unambiguous data recording sheets with operational definitions for every metric.
- Integrate safety, ethics, and privacy protections into fieldwork design.

### 3. Background Scientific Concepts
- **Operational Definition:** A clear, unambiguous description of what constitutes a measurement (e.g., 'Plastic bottle: any PET container $>100\\text{ mL}$ with recognizable beverage labelling').
- **Transect Sampling:** Recording observations along a measured line or corridor at set intervals.
- **Sampling Bias:** When the sample collected does not accurately reflect the overall population (e.g., observing litter only on Monday morning after street sweeping).

### 4. Workplace Simulation & Scenario
You are preparing the Field Protocol Manual for GreenFuture Research. Your protocol will be used either by yourself to record non-hazardous visual observations, or to analyze existing public environmental datasets safely.

### 5. Step-by-Step Instructions
1. **Determine Your Data Strategy:**
   - *Option 1 (Direct Visual Observation):* Standardized tally checklist (e.g., counting discarded items, visible drain inflows, or canopy cover percentage along a measured 100m sidewalk transect).
   - *Option 2 (Secondary Public Sensor / Archive Audit):* Standardized data logging sheet extracting daily Air Quality Index (\$PM_{2.5}$) metrics from Department of Environment monitoring stations.
   - *Option 3 (Anonymous Community Perception Survey):* A 5-question anonymous questionnaire surveying local residents on perceived water quality or waste collection frequency.
2. **Draft the Data Collection Template:**
   - Header fields: Observer ID, Date, Start Time, End Time, Weather Conditions, Exact Location/Ward.
   - Structured Recording Table: Column headings, item categories, tally marks, and calculated totals.
   - Operational Definitions: A brief guide defining what fits into each category so that two independent observers would record the exact same numbers.
3. **Define the Sampling Protocol:**
   - *Where:* Describe the exact boundaries (e.g., 'North side of sidewalk along Ring Road between km 4 and km 4.2').
   - *When:* What days and times will data be gathered? Why were those times chosen?
   - *Frequency / Sample Size:* How many observations, transects, or survey responses will be gathered? (Minimum recommendation: 30 observations or 3 distinct observation sessions).
4. **Safety, Privacy & Ethics Protocol:**
   - Explicitly confirm: No personal identifiable information (names, phone numbers, faces) will be collected.
   - Confirm safety guidelines: Daylight hours only, accompanied by a peer/guardian if outdoors, avoiding roads with heavy unbuffered traffic, and never handling waste items with bare hands.

### 6. Worked Example
*Observation Category Definition:*  
- *Category 1 (Rigid Plastics):* Beverage bottles (PET), food tubs (PP), and bottle caps.  
- *Category 2 (Flexible Films):* Single-use grocery carrier bags, polythene packaging, and instant noodle wrappers.  
- *Category 3 (Paper/Cardboard):* Cartons, promotional flyers, and tissue products.  
*Sampling Routine:* Walk a 100-meter straight transect along the western sidewalk of Ward 5 Public Park at 16:00 on three consecutive weekdays. Tally items visible within 1 meter of the pavement edge on both sides.

### 7. Learning Resources & Study References
- EPA (US Environmental Protection Agency): 'Volunteer Estuary Monitoring Manual — Chapter 3: Designing a Sampling Plan'.
- Citizen Science Association: Open Guidelines for Community Ecological Audits.

### 8. Recommended Free Tools
- Google Sheets / Microsoft Excel (to create the recording table).
- Printout or mobile digital note form.

### 9. Submission Checklist
- [ ] Complete observational recording sheet or survey template with all column headers.
- [ ] Operational definitions for all recorded metrics.
- [ ] Sampling plan specifying location boundaries, timing, and sample size rationale.
- [ ] Dedicated Safety, Ethics & Privacy Protocol section.

### 10. Evaluation Rubric & Marking Scheme
- **Methodological Design & Relevance (30 pts):** The protocol directly aligns with and collects appropriate data for the research question.
- **Clarity of Operational Definitions (25 pts):** Clear, objective definitions prevent observer confusion and classification error.
- **Sampling Rigor & Bias Minimization (25 pts):** Addresses location, timing, and acknowledges potential sources of sample bias.
- **Safety, Ethics & Privacy Protections (20 pts):** Thorough safety instructions with zero privacy violations or hazardous fieldwork requirements.

### 11. Common Pitfalls to Avoid
- Designing vague categories like 'Bad Trash' instead of specific material classifications.
- Planning an unrealistic sample size that cannot be completed within 3 hours.
- Collecting survey data without keeping responses completely anonymous.

### 12. Safety, Ethics & Academic Integrity
- **Mandatory Safety Rule:** Never physically touch or collect discarded medical waste, broken glass, or chemical containers. Use visual counting methods only.",
                'estimated_hours' => '3-4 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    ['id' => 'd1', 'title' => 'Standardized Data Collection Sheet Template', 'description' => 'Complete blank template with headers, categories, and tally columns (PDF/DOCX/XLSX)', 'required' => true],
                    ['id' => 'd2', 'title' => 'Operational Definitions Guide', 'description' => 'Clear descriptions of what constitutes each recorded metric', 'required' => true],
                    ['id' => 'd3', 'title' => 'Sampling Plan & Protocols Document', 'description' => 'Explains location, timing, sample size, and safety/ethics rules', 'required' => true],
                ],
                'rubric' => [
                    ['id' => 'r1', 'title' => 'Method Relevance & Alignment', 'description' => 'Instrument is properly calibrated to test the central hypothesis', 'maxScore' => 30],
                    ['id' => 'r2', 'title' => 'Operational Clarity & Standardization', 'description' => 'Provides precise, unambiguous definitions for all measured variables', 'maxScore' => 25],
                    ['id' => 'r3', 'title' => 'Sampling Rigor & Bias Awareness', 'description' => 'Logically justifies observation times, locations, and controls for bias', 'maxScore' => 25],
                    ['id' => 'r4', 'title' => 'Safety, Privacy & Ethical Protocol', 'description' => 'Non-hazardous visual study with full participant anonymity', 'maxScore' => 20],
                ],
            ],

            [
                'id' => 'task_jr_env_05',
                'internship_id' => $internshipId,
                'task_number' => 5,
                'title' => 'Task 5: Dataset Preparation & Data Cleaning',
                'short_description' => 'Organize your field observations or synthetic dataset into a structured spreadsheet with labeled columns, clean anomalies, and compute summary totals and averages.',
                'background_context' => "Raw field notes are rarely ready for mathematical analysis. They often contain missing entries, typos, or inconsistent units. At GreenFuture Research, all observational logs are entered into a validated digital master dataset with strict separation between raw recorded values and computed formulas. In this task, you will transform your observations (or the provided GreenFuture synthetic dataset) into an analysis-ready spreadsheet.",
                'instructions' => "### 1. Introduction & Overview
In this task, you will take raw environmental observations and structure them into a professional, cleaned spreadsheet file (.xlsx) with a standardized data dictionary.

### 2. Learning Objectives (+2 Science Curriculum)
- Master spreadsheet data entry conventions: one row per observation, one column per variable.
- Clean datasets by detecting null values, duplicate entries, and inconsistent data types.
- Apply fundamental mathematical formulas (`SUM`, `AVERAGE`, `COUNT`, `PERCENTAGE`) to environmental metrics.
- Create a data dictionary explaining column names, variable types, and measurement units.

### 3. Background Scientific Concepts
- **Tidy Data Structure:** Each variable forms a column, each observation forms a row, and each type of observational unit forms a table.
- **Data Integrity:** Ensuring that numbers are stored as numeric types (not text) so calculations are mathematically reliable.
- **Descriptive Statistics:** Summarizing large collections of raw observations into meaningful summary values (Mean, Range, Sum).

### 4. Workplace Simulation & Scenario
You have returned from your observation period (or downloaded the synthetic GreenFuture Community Waste Dataset from the student resources repository). Prof. Kripa Sharma has requested the Cleaned Master Dataset with all calculated summary rows and a formal data dictionary before your team begins chart generation.

### 5. Step-by-Step Instructions
1. **Access the Dataset:**
   - Use either your collected field observations (minimum 25–40 records), OR download the provided `sample_litter_audit_dataset.xlsx` from the resources folder.
2. **Structure the Spreadsheet Columns:**
   - Column A: `Record_ID` (unique identifier e.g., REC_001, REC_002).
   - Column B: `Date` (YYYY-MM-DD format).
   - Column C: `Location_Zone` (e.g., Commercial_Market, Residential_Footpath).
   - Column D: `Substrate_Type` (e.g., Pavement, Vegetated_Verge, Waterway_Edge).
   - Column E: `Material_Category` (e.g., Plastic_PET, Plastic_Film, Paper, Metal, Organic).
   - Column F: `Item_Count` (positive integer).
   - Column G: `Estimated_Weight_Grams` or `Degradation_Status`.
3. **Execute Data Cleaning:**
   - Identify and remove accidental duplicate rows.
   - Standardize text casing (ensure 'plastic' and 'Plastic' use consistent capitalization).
   - Fill or flag missing entries using standard conventions (`N/A`).
4. **Implement Summary Calculations:**
   - Total items observed across all sessions using `=SUM(...)`.
   - Average count per location or category using `=AVERAGE(...)`.
   - Percentage contribution of each category using `=(Category_Total / Grand_Total) * 100`.
   - Keep calculated summary cells clearly separated from the raw data rows (e.g., in a separate summary block or second sheet tab).
5. **Create a Data Dictionary Tab:**
   - Table detailing: `Column Name`, `Data Type` (Numeric, Text, Date), `Measurement Units`, and `Description`.

### 6. Worked Example
*Data Dictionary Sample Entry:*  
`Item_Count` | Numeric (Integer) | Count of discrete discarded pieces | Total pieces counted within the 1-meter transect corridor during the 15-minute observation interval.

### 7. Learning Resources & Study References
- Microsoft Excel & Google Sheets Training: 'Organizing and Formatting Data in Spreadsheets'.
- Environmental Data Initiative: 'Best Practices for Data Dictionary Creation'.

### 8. Recommended Free Tools
- Google Sheets (free with Google account) or LibreOffice Calc / Microsoft Excel.

### 9. Submission Checklist
- [ ] Cleaned `.xlsx` or `.csv` spreadsheet file uploaded.
- [ ] Raw data organized with clean columns and consistent formatting.
- [ ] Accurate spreadsheet formulas for totals, averages, and percentage distributions.
- [ ] Dedicated Data Dictionary tab or section defining all fields.

### 10. Evaluation Rubric & Marking Scheme
- **Data Cleanliness & Organization (35 pts):** Zero duplicate rows, consistent naming, correctly formatted dates and numbers.
- **Mathematical Accuracy & Formula Usage (25 pts):** Correct application of `=SUM`, `=AVERAGE`, and percentage calculations.
- **Data Dictionary Quality (25 pts):** Thorough definitions, units, and descriptions for every column.
- **Separation of Raw and Calculated Data (15 pts):** Professional presentation separating raw observations from analytical summaries.

### 11. Common Pitfalls to Avoid
- Hard-coding calculation numbers manually instead of using dynamic spreadsheet formulas.
- Mixing text and numbers in the same column (e.g., typing '5 pieces' instead of number `5`).
- Leaving unformatted decimal places (e.g., `33.3333333%` instead of `33.3%`).

### 12. Safety, Ethics & Academic Integrity
- Ensure the dataset contains zero real names, phone numbers, or private addresses.",
                'estimated_hours' => '3-5 hours',
                'submission_type' => 'spreadsheet',
                'deliverables' => [
                    ['id' => 'd1', 'title' => 'Cleaned Master Spreadsheet (.xlsx)', 'description' => 'Organized dataset with verified formulas for SUM, AVERAGE, and percentages', 'required' => true],
                    ['id' => 'd2', 'title' => 'Data Dictionary Sheet / Section', 'description' => 'Comprehensive table defining all column names, types, and units', 'required' => true],
                ],
                'rubric' => [
                    ['id' => 'r1', 'title' => 'Data Cleanliness & Formatting', 'description' => 'Proper column headers, consistent datatypes, and absence of syntax anomalies', 'maxScore' => 35],
                    ['id' => 'r2', 'title' => 'Calculation & Formula Accuracy', 'description' => 'Correct use of spreadsheet formulas for aggregations and proportions', 'maxScore' => 25],
                    ['id' => 'r3', 'title' => 'Data Dictionary Rigor', 'description' => 'Clear operational documentation for all variables and measurement units', 'maxScore' => 25],
                    ['id' => 'r4', 'title' => 'Data Architecture & Layout', 'description' => 'Separates raw observational entries from aggregated analytical summaries', 'maxScore' => 15],
                ],
            ],

            [
                'id' => 'task_jr_env_06',
                'internship_id' => $internshipId,
                'task_number' => 6,
                'title' => 'Task 6: Data Visualisation and Interpretation',
                'short_description' => 'Create at least two publication-quality charts from your dataset, identify patterns and extremes, and write a 200-word scientific interpretation.',
                'background_context' => "Data tables alone rarely communicate insights effectively to the public or policy makers. At GreenFuture Research, scientists transform raw datasets into clear visual charts that reveal trends, disparities, and anomalies. In this task, you will build two distinct charts and write a structured analytical narrative interpreting what your data demonstrates—and acknowledging what it cannot prove.",
                'instructions' => "### 1. Introduction & Overview
In this task, you will create two informative, well-labeled charts from your cleaned dataset and write a 200-word analytical interpretation.

### 2. Learning Objectives (+2 Science Curriculum)
- Select the appropriate chart type for specific data relationships (Bar charts for categorical comparisons; Pie/Donut for proportions; Line graphs for temporal trends).
- Master chart anatomy: clear titles, axis labels with units, legends, and clean data scales.
- Derive scientific observations: identify maxima, minima, percentage contrasts, and distribution skews.
- Recognize the boundaries of observational data: distinguish correlation from causation and identify limitations.

### 3. Background Scientific Concepts
- **Categorical Comparison:** Comparing discrete groups (e.g., plastic vs. organic waste volume).
- **Temporal Trends:** Tracking changes across time (e.g., hourly air quality shifts from morning to evening).
- **Observational Limitations:** Recognizing that discovering more litter near a shop does not prove that shop customers dropped it.

### 4. Workplace Simulation & Scenario
Your team is preparing the visual figures for GreenFuture's upcoming Quarterly Environmental Bulletin. Prof. Kripa Sharma has requested two standalone figures along with an interpretive scientific caption block for each.

### 5. Step-by-Step Instructions
1. **Select Two Chart Types Based on Your Data:**
   - *Chart 1 (Categorical Comparison):* A Bar Chart comparing total item counts across material categories or across the studied zones.
   - *Chart 2 (Proportional or Temporal):* A Pie Chart showing the percentage composition of waste categories, OR a Line Chart showing changes across observation days/times.
2. **Format Charts to Professional Standards:**
   - Descriptive title that states the figure's core finding (not just 'Chart 1').
   - Both X-axis and Y-axis labeled with clear metric names and units (e.g., 'Total Observed Items (Count)').
   - Clean color palette with legible fonts; avoid garish 3D effects.
3. **Draft the 200-Word Scientific Interpretation:**
   - **Extreme Observations:** Identify the highest (maximum) and lowest (minimum) recorded metrics with exact numbers.
   - **Core Findings:** Explain three distinct empirical observations from the visuals.
   - **Limitations & Boundaries:** Clearly describe what this dataset *cannot* prove (e.g., 'This visual shows that film plastic was the most numerous item counted, but it does not measure the chemical toxicity or decomposition rate of the materials').

### 6. Worked Example
*Figure 1 Title:* Distribution of Discarded Municipal Solid Waste by Material Category along Bishnumati River Corridor (N = 342 items).  
*Interpretation Excerpt:* Figure 1 indicates that single-use plastic films constituted the overwhelming majority of observed waste items, accounting for 54.4% (n = 186) of total recorded debris, followed by rigid plastics at 22.8% (n = 78). In contrast, metallic waste represented the lowest observed category at only 3.2% (n = 11), likely reflecting the economic incentive for informal scrap collectors to scavenge recyclable metals. However, because this survey counted discrete pieces rather than measuring total dry mass, light plastic films appear disproportionately dominant relative to heavier organic debris...

### 7. Learning Resources & Study References
- Claus O. Wilke: 'Fundamentals of Data Visualization' (free open textbook).
- Storytelling with Data: 'Choosing the Right Chart Type'.

### 8. Recommended Free Tools
- Google Sheets / Excel Chart Tools.
- Canva or Draw.io (for annotating chart figures if desired).

### 9. Submission Checklist
- [ ] Two distinct, fully labeled charts embedded or uploaded as image/PDF.
- [ ] Complete axis labels with measurement units on both figures.
- [ ] 200-word structured interpretation citing exact numerical values.
- [ ] Clear scientific limitations statement explaining what the data cannot conclude.

### 10. Evaluation Rubric & Marking Scheme
- **Chart Selection & Professional Formatting (20 pts):** Appropriate chart types chosen with clean scales, clear titles, and complete axis labels.
- **Accuracy of Numerical Representation (30 pts):** Chart elements faithfully reflect the underlying dataset without distortion or truncated misleading axes.
- **Empirical Interpretation & Analysis (30 pts):** Identifies highest/lowest values, explains three distinct findings with precision.
- **Scientific Boundaries & Limitations (20 pts):** Thoughtfully articulates data limitations without making unwarranted causal leaps.

### 11. Common Pitfalls to Avoid
- Submitting pie charts with 15 tiny, unreadable slices.
- Missing axis labels or missing units (e.g., writing 'Weight' without specifying 'grams' or 'kilograms').
- Claiming the data 'proves' why people litter without having surveyed personal motives.

### 12. Safety, Ethics & Academic Integrity
- Ensure all charts reflect authentic calculations from your Task 5 dataset.",
                'estimated_hours' => '3-4 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    ['id' => 'd1', 'title' => 'Two Publication-Quality Charts (PDF/PNG)', 'description' => 'Accurately formatted figures with full titles, axes, and legends', 'required' => true],
                    ['id' => 'd2', 'title' => 'Analytical Interpretation Essay (200 words)', 'description' => 'Detailed scientific analysis of findings, maxima/minima, and limitations', 'required' => true],
                ],
                'rubric' => [
                    ['id' => 'r1', 'title' => 'Chart Selection & Formatting', 'description' => 'Appropriate visual format with complete titles, axes, units, and clean legends', 'maxScore' => 20],
                    ['id' => 'r2', 'title' => 'Visual Accuracy & Data Integrity', 'description' => 'Faithfully maps the underlying dataset without distortion or misleading axes', 'maxScore' => 30],
                    ['id' => 'r3', 'title' => 'Empirical Scientific Interpretation', 'description' => 'Identifies extreme values and articulates three sound, evidence-based conclusions', 'maxScore' => 30],
                    ['id' => 'r4', 'title' => 'Critical Awareness of Limitations', 'description' => 'Explicitly describes what the observational data cannot prove or infer', 'maxScore' => 20],
                ],
            ],

            // =========================================================================
            // WEEK 3 — Scientific Application
            // =========================================================================
            [
                'id' => 'task_jr_env_07',
                'internship_id' => $internshipId,
                'task_number' => 7,
                'title' => 'Task 7: Scientific Explanation of Findings',
                'short_description' => 'Connect your empirical findings to Grade 11/12 biology and chemistry concepts: biogeochemical cycles, synthetic polymers, biodegradation, and ecosystem stress.',
                'background_context' => "Data becomes scientific when it is interpreted through natural laws and established principles. At GreenFuture Research, field measurements are never presented in isolation; they are explained using molecular chemistry, ecosystem trophic flows, and environmental toxicology. In this task, you will take the empirical results from Weeks 1 and 2 and explain the underlying biological and chemical mechanisms that cause them.",
                'instructions' => "### 1. Introduction & Overview
In this task, you will write a 500–700 word scientific paper connecting your observed data directly to school-level chemistry, biology, and physics concepts.

### 2. Learning Objectives (+2 Science Curriculum)
- Apply +2 Biology concepts: food chains, bioaccumulation, biomagnification, microbial decomposition, and habitat degradation.
- Apply +2 Chemistry concepts: molecular structure of synthetic polymers (polyethylene, polypropylene), persistent organic pollutants, chemical oxygen demand (COD), and water pH balance.
- Synthesize empirical numbers with theoretical physical principles into an academic scientific discussion.

### 3. Background Scientific Concepts
- **Polymer Recalcitrance:** Carbon-carbon single bonds in petrochemical plastics resist bacterial enzymatic breakdown, persisting for hundreds of years.
- **Biomagnification:** Toxins absorbed at lower trophic levels (e.g., microplastics ingested by zooplankton) accumulate in higher concentrations in apex predators.
- **Eutrophication & Hypoxia:** Organic waste enrichment causes rapid microbial proliferation, depleting dissolved oxygen (\$DO$) and causing aquatic mortality.

### 4. Workplace Simulation & Scenario
You have submitted your charts to GreenFuture Research. Now, Prof. Kripa Sharma has assigned you to draft Section 4 ('Scientific Discussion') of the forthcoming research report. Your role is to explain *why* these environmental patterns occur and *what* biological and chemical processes they disrupt.

### 5. Step-by-Step Instructions
1. **Review Your Empirical Findings:** Summarize your two primary numerical findings from Task 6 in 2–3 sentences.
2. **Draft the Biological Mechanism Section (200 words):**
   - How does this environmental stressor impact local ecological communities?
   - Connect to cellular and organismal biology: ingestion of indigestible materials, disruption of plant photosynthesis through surface dust deposition, or habitat loss.
   - Explain trophic consequences: how disruptions to primary producers ripple through consumer tiers.
3. **Draft the Chemical / Physical Mechanism Section (200 words):**
   - Connect to chemical principles: molecular stability of synthetic compounds, leaching of phthalates/additives, or chemical interactions in aqueous environments.
   - If analyzing air pollution: explain thermodynamic temperature inversions that trap atmospheric aerosols beneath colder mountain air layers.
   - If analyzing water: explain dissolved oxygen depletion and biochemical oxygen demand.
4. **Draft the Long-Term Ecological Prognosis (150 words):**
   - What happens to the surrounding ecosystem if current rates continue unmitigated over a 10-year horizon?
5. **Review and Polish:** Verify that you have used precise scientific terminology rather than colloquial language (e.g., use 'trophic level' rather than 'food food steps'; 'photodegradation' rather than 'sun melting').

### 6. Worked Example
*Excerpt:* The dominance of low-density polyethylene (LDPE) packaging identified in our transect analysis (54.4% of debris) presents a severe biochemical hazard to the local riparian corridor. Unlike biopolymers such as cellulose, synthetic petrochemical polymers consist of high-molecular-weight aliphatic hydrocarbon chains stabilized by strong covalent carbon-carbon bonds (\$C-C$), which native microbial decomposers like *Pseudomonas* cannot readily hydrolyze. Under ambient UV radiation, these macro-plastics undergo slow photodegradation rather than true biodegradation, fragmenting into micro-particulates ($<5\\text{ mm}$) that adsorb hydrophobic persistent organic pollutants (POPs) from agricultural runoff...

### 7. Learning Resources & Study References
- OpenStax Chemistry 2e: Chapter 20 — Organic Chemistry and Polymers.
- OpenStax Biology 2e: Chapter 46 — Ecosystems and the Biosphere.
- NCERT / NEB Grade 11 & 12 Biology and Chemistry Textbooks (Ecology and Environmental Chemistry chapters).

### 8. Recommended Free Tools
- Google Docs or Word processor with word count tracking.

### 9. Submission Checklist
- [ ] 500–700 word structured scientific explanation document.
- [ ] Explicit integration of at least two +2 Biology concepts (trophic levels, decomposition, bioaccumulation).
- [ ] Explicit integration of at least two +2 Chemistry or Physics concepts (polymer bonds, solution pH, atmospheric inversion).
- [ ] Accurate scientific terminology and objective academic tone.

### 10. Evaluation Rubric & Marking Scheme
- **Scientific Accuracy & Terminology (35 pts):** Correctly utilizes +2 curriculum scientific definitions and concepts without misconceptions.
- **Connection to Empirical Evidence (30 pts):** Directly links theoretical science to the numbers and patterns found in the student's dataset.
- **Depth of Reasoning & Cause-and-Effect (20 pts):** Explains molecular and ecological mechanisms rather than simply repeating that pollution is bad.
- **Structure, Style & Academic Tone (15 pts):** Formal 500–700 word essay with logical transitions and professional scientific prose.

### 11. Common Pitfalls to Avoid
- Writing a generic moral essay on 'save mother earth' without mentioning scientific terms or empirical findings.
- Misunderstanding polymer breakdown (confusing fragmentation into microplastics with biological decomposition).
- Writing under the 500-word minimum threshold.

### 12. Safety, Ethics & Academic Integrity
- Ensure all explanations represent your own understanding. Synthesize ideas without copying directly from textbooks.",
                'estimated_hours' => '4-5 hours',
                'submission_type' => 'written_answer',
                'deliverables' => [
                    ['id' => 'd1', 'title' => 'Scientific Discussion Paper (500-700 words)', 'description' => 'In-depth explanation connecting empirical data to +2 biology and chemistry principles', 'required' => true],
                ],
                'rubric' => [
                    ['id' => 'r1', 'title' => 'Scientific Accuracy & Curriculum Alignment', 'description' => 'Demonstrates sound mastery of school-level biology and chemistry concepts', 'maxScore' => 35],
                    ['id' => 'r2', 'title' => 'Integration with Empirical Findings', 'description' => 'Effectively links biological and chemical mechanisms to collected dataset values', 'maxScore' => 30],
                    ['id' => 'r3', 'title' => 'Mechanistic Scientific Reasoning', 'description' => 'Explains cellular, chemical, and ecosystem cause-and-effect processes', 'maxScore' => 20],
                    ['id' => 'r4', 'title' => 'Academic Writing Quality & Vocabulary', 'description' => 'Meets 500-700 word requirement using rigorous scientific terminology', 'maxScore' => 15],
                ],
            ],

            [
                'id' => 'task_jr_env_08',
                'internship_id' => $internshipId,
                'task_number' => 8,
                'title' => 'Task 8: Practical Sustainability Solution Proposal & Infographic',
                'short_description' => 'Propose a feasible, evidence-based sustainability solution for the community, outline resource requirements, and design a one-page educational infographic.',
                'background_context' => "Science serves society when research informs constructive action. At GreenFuture Research, all research reports culminate in practical, actionable recommendations. Having identified the problem, collected data, and explained the scientific mechanisms, you will now design a feasible community-level intervention and create an awareness infographic.",
                'instructions' => "### 1. Introduction & Overview
In this task, you will draft a two-page Sustainability Action Proposal targeting local stakeholders and create a visually appealing educational infographic.

### 2. Learning Objectives (+2 Science Curriculum)
- Translate scientific diagnosis into practical, community-appropriate interventions.
- Evaluate engineering, social, and economic feasibility (budget, stakeholders, barriers).
- Formulate quantitative Key Performance Indicators (KPIs) to measure project success.
- Communicate complex scientific insights through accessible visual infographics.

### 3. Background Scientific Concepts
- **Waste Hierarchy:** Rethink $\to$ Reduce $\to$ Reuse $\to$ Recycle $\to$ Recover $\to$ Dispose.
- **Source Segregation:** Separating biodegradable organic waste from non-biodegradable polymers at the household level to prevent landfill contamination.
- **Circular Economy Principles:** Designing systems where materials are recaptured and cycled rather than discarded into natural sinks.

### 4. Workplace Simulation & Scenario
GreenFuture Research has been invited to present actionable solutions to the local Ward Committee and School Environmental Club. Prof. Kripa Sharma has tasked you with developing an Evidence-Based Sustainability Solution Brief accompanied by an awareness infographic.

### 5. Step-by-Step Instructions
1. **Develop the Intervention Concept:**
   - Propose a realistic, low-cost intervention targeted at your surveyed area (e.g., establishing a 3-bin source-segregation system in public schools, a localized composting cooperative, or a shopkeeper bulk-packaging incentive program).
   - Avoid unrealistic proposals (e.g., 'buying a 10-million-dollar incinerator').
2. **Draft the Solution Proposal Document (Approx. 400–600 words):**
   - *Target Beneficiaries:* Who benefits directly from this intervention?
   - *Implementation Workflow:* What are the step-by-step milestones across Months 1–6?
   - *Estimated Material & Resource Requirements:* What physical items, approvals, and volunteer hours are needed?
   - *Foreseeable Challenges & Mitigation:* What cultural, financial, or weather hurdles could arise, and how will your team overcome them?
   - *Measurable Success Indicators (KPIs):* Define at least two measurable outcomes (e.g., 'Reduce plastic litter density along transect by $40\\%$ within 90 days').
3. **Design the Public Awareness Infographic:**
   - One-page visual summary designed for community bulletin boards, social media, or student noticeboards.
   - Must include: Clear Headline, 3 Key Facts from your research, 3 Action Steps citizens can take, and an encouraging closing call to action.

### 6. Worked Example
*Proposed Project:* 'Zero-Waste Tuckshop Initiative: Piloting Reusable Stainless-Steel Tiffin Subscriptions in Ward 4 Secondary Schools.'  
*Core Milestone 1:* Audit existing plastic packaging waste generated during midday school lunch breaks (Weeks 1–2).  
*Core Milestone 2:* Partner with school administration and canteen operators to introduce deposit-based steel containers (Weeks 3–6).  
*Quantitative KPI:* Decrease single-use food wrapper counts in the school perimeter from an average of 84 items/day to fewer than 10 items/day by Month 3.

### 7. Learning Resources & Study References
- UNEP (United Nations Environment Programme): 'Single-Use Plastics: A Roadmap for Sustainability'.
- Solid Waste Management Management Board Nepal: Community Composting Guidelines.

### 8. Recommended Free Tools
- Google Docs or Word for the proposal text.
- Canva (canva.com, free educational tier) or Google Slides for creating the one-page infographic.

### 9. Submission Checklist
- [ ] Written proposal document (400–600 words) covering beneficiaries, workflow, resources, barriers, and measurable KPIs.
- [ ] One-page designed infographic (PDF or PNG) containing research findings and actionable public steps.

### 10. Evaluation Rubric & Marking Scheme
- **Feasibility & Practical Relevance (30 pts):** Solution is realistic, localized, and achievable within a Nepalese community setting.
- **Scientific Grounding & Logic (25 pts):** Directly addresses the root causes and findings documented in Weeks 1 and 2.
- **Measurable Impact & Success Metrics (25 pts):** Defines precise, quantitative KPIs to verify whether the intervention succeeds.
- **Infographic Quality & Visual Communication (20 pts):** Clean layout, engaging design, accurate facts, and clear community action items.

### 11. Common Pitfalls to Avoid
- Proposing generic ideas like 'we must punish polluters' without an operational implementation plan.
- Creating an infographic crammed with tiny, unreadable paragraphs of text instead of visual bullet points.
- Failing to connect the solution to the specific dataset gathered earlier.

### 12. Safety, Ethics & Academic Integrity
- Ensure community recommendations are constructive, respectful, and adhere to local municipal laws.",
                'estimated_hours' => '4-5 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    ['id' => 'd1', 'title' => 'Written Sustainability Proposal (400-600 words)', 'description' => 'Comprehensive action brief covering beneficiaries, workflow, barriers, and KPIs', 'required' => true],
                    ['id' => 'd2', 'title' => 'One-Page Educational Infographic (PDF/PNG)', 'description' => 'Visually engaging public awareness poster with key facts and action steps', 'required' => true],
                ],
                'rubric' => [
                    ['id' => 'r1', 'title' => 'Feasibility & Contextual Relevance', 'description' => 'Practical, realistic, and tailored to Nepalese municipal or school settings', 'maxScore' => 30],
                    ['id' => 'r2', 'title' => 'Scientific Grounding & Root Cause Focus', 'description' => 'Directly counters the empirical degradation mechanisms identified in the research', 'maxScore' => 25],
                    ['id' => 'r3', 'title' => 'Quantitative KPIs & Monitoring Framework', 'description' => 'Defines measurable indicators to evaluate real-world intervention success', 'maxScore' => 25],
                    ['id' => 'r4', 'title' => 'Visual Communication & Design Polish', 'description' => 'High-impact infographic layout with clear visual hierarchy and community guidance', 'maxScore' => 20],
                ],
            ],

            // =========================================================================
            // WEEK 4 — Professional Delivery
            // =========================================================================
            [
                'id' => 'task_jr_env_09',
                'internship_id' => $internshipId,
                'task_number' => 9,
                'title' => 'Task 9: Research Presentation Slide Deck',
                'short_description' => 'Synthesize your research into a professional 5-7 slide presentation deck summarizing your problem, hypothesis, methodology, charts, scientific discussion, and proposal.',
                'background_context' => "Scientific research is only complete when it is communicated effectively to stakeholders. At GreenFuture Research, investigators present their findings at symposiums, stakeholder briefings, and policy panels. In this task, you will translate your complete 4-week research journey into a concise, professional 5–7 slide presentation deck.",
                'instructions' => "### 1. Introduction & Overview
In this task, you will create a 5–7 slide scientific presentation deck (.pdf or .pptx) summarizing your research from initial problem identification to final sustainability solution.

### 2. Learning Objectives (+2 Science Curriculum)
- Master professional scientific presentation design: high signal-to-noise ratio, minimal clutter, strong visual hierarchy.
- Synthesize extensive research documents into bulleted executive summaries.
- Present empirical charts and scientific explanations clearly for diverse audiences.

### 3. Background Scientific Concepts
- **Scientific Communication:** Translating technical data and theoretical mechanisms into accessible executive slides without sacrificing accuracy.
- **Slide Architecture:** Title and lead-in claim, central evidence graphic, and 2–3 structured takeaway bullet points per slide.

### 4. Workplace Simulation & Scenario
You have been scheduled to present your project at the GreenFuture Junior Environmental Symposium. Your slide deck will be evaluated by your academic supervisor and senior fellows.

### 5. Step-by-Step Instructions
1. **Structure Your Slide Deck (5–7 Slides Exactly):**
   - **Slide 1: Title & Author Details:** Project title, student name, academic affiliation (+2 College/School), student role (*Junior Environmental Research Assistant*), and date.
   - **Slide 2: Environmental Problem & Context:** Background of the study area, root causes, and significance.
   - **Slide 3: Research Question & Hypotheses:** Central research question, \$H_1$, \$H_0$, and key variables with units.
   - **Slide 4: Methodology & Field Protocol:** Sampling locations, transect design, data collection instruments, and safety measures.
   - **Slide 5: Key Findings & Data Visualisations:** Embed your two best charts from Task 6 with clear numerical takeaways.
   - **Slide 6: Scientific Discussion & Underlying Mechanisms:** Concise bullet points linking observed data to biology and chemistry concepts.
   - **Slide 7: Proposed Sustainability Solution & Action Steps:** Concrete intervention concept, expected KPIs, and concluding takeaway.
2. **Design Standards:**
   - Use clean typography (e.g., Arial, Inter, Calibri) with minimum 18pt font for body text.
   - Maintain a cohesive color palette matching environmental themes (navy, evergreen, off-white).
   - Avoid long walls of continuous text; use structured bullet points and bold key numbers.
3. **Export & Verify:** Export your presentation as a clean PDF or PPTX file.

### 6. Worked Example
*Slide 5 Layout:*  
- Header: *'Empirical Finding: Single-Use Film Plastics Dominate Corridor Debris ($54.4\\%$)'*  
- Left column: High-resolution Bar Chart showing item counts across categories.  
- Right column: 3 Key Observations:  
  1. 186 out of 342 total items comprised thin polyethylene packaging.  
  2. Commercial zones exhibited $3.8\\times$ higher debris density than residential corridors.  
  3. Recyclable metals accounted for $<4\\%$, indicating strong economic scavenger efficiency.

### 7. Learning Resources & Study References
- Duarte, Nancy: 'Slide:ology: The Art and Science of Creating Great Presentations'.
- Nature Scientific Careers: 'How to Prepare a Clear and Compelling Scientific Talk'.

### 8. Recommended Free Tools
- Google Slides (slides.google.com), Microsoft PowerPoint, or Canva Slides.

### 9. Submission Checklist
- [ ] 5–7 slide presentation deck exported as PDF or PPTX.
- [ ] Covers all 7 required sections in logical scientific sequence.
- [ ] High-resolution charts and diagrams embedded cleanly.
- [ ] Free of spelling errors and cluttered text blocks.

### 10. Evaluation Rubric & Marking Scheme
- **Structure & Narrative Flow (20 pts):** Follows standard scientific conference format from problem to solution.
- **Evidence Presentation & Visual Polish (25 pts):** Charts and data points are crisp, accurately labeled, and prominently highlighted.
- **Scientific Depth & Explanation (25 pts):** Clearly communicates the biological and chemical mechanisms driving the findings.
- **Slide Design & Professionalism (20 pts):** Clean layout, legible fonts, cohesive palette, and absence of distracting animations.
- **Citations & Credibility (10 pts):** Acknowledges secondary sources and institutional partners appropriately.

### 11. Common Pitfalls to Avoid
- Putting 300 words of tiny text onto a single slide.
- Forgetting to label numbers and percentages on data slides.
- Exceeding the 7-slide limit.

### 12. Safety, Ethics & Academic Integrity
- Ensure all charts and content represent your original research completed in this program.",
                'estimated_hours' => '3-4 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    ['id' => 'd1', 'title' => 'Presentation Slide Deck (5-7 Slides, PDF/PPTX)', 'description' => 'Complete conference-style slide presentation synthesizing the entire research study', 'required' => true],
                ],
                'rubric' => [
                    ['id' => 'r1', 'title' => 'Scientific Structure & Flow', 'description' => 'Covers all required phases from problem to solution in logical sequence', 'maxScore' => 20],
                    ['id' => 'r2', 'title' => 'Data Presentation & Chart Integration', 'description' => 'Embeds publication-quality figures with clear empirical callouts', 'maxScore' => 25],
                    ['id' => 'r3', 'title' => 'Scientific Depth & Mechanical Explanation', 'description' => 'Accurately communicates biological and chemical mechanisms', 'maxScore' => 25],
                    ['id' => 'r4', 'title' => 'Visual Hierarchy & Slide Aesthetics', 'description' => 'Professional typography, uncluttered design, and high readability', 'maxScore' => 20],
                    ['id' => 'r5', 'title' => 'Academic Citations & Acknowledgments', 'description' => 'Cites sources and datasets correctly with academic rigor', 'maxScore' => 10],
                ],
            ],

            [
                'id' => 'task_jr_env_10',
                'internship_id' => $internshipId,
                'task_number' => 10,
                'title' => 'Task 10: Final Research Portfolio & Capstone Report',
                'short_description' => 'Assemble your complete 4-week environmental study into a formal 10-section Environmental Research & Sustainability Report (PDF), accompanied by your cleaned master dataset.',
                'background_context' => "This is the capstone milestone of your InternProven Junior experience. At GreenFuture Research, all completed research campaigns culminate in a Comprehensive Technical Report archived in the official academic registry. In this final milestone, you will assemble, revise, and polish all previous milestone deliverables into a unified, publication-grade scientific portfolio.",
                'instructions' => "### 1. Introduction & Overview
In this final capstone task, you will consolidate your research work into an integrated 10-section academic research report (PDF) and compile your complete research archive.

### 2. Learning Objectives (+2 Science Curriculum)
- Master end-to-end scientific compilation: uniting problem definition, literature review, methodology, data analysis, discussion, and practical solutions into an integrated capstone manuscript.
- Write an informative scientific abstract summarizing an entire research project within 150–200 words.
- Reflect on research limitations, ethical safeguards, and avenues for future study.
- Complete a professional portfolio piece suitable for university applications, scholarship portfolios, and future academic interviews.

### 3. Background Scientific Concepts
- **Capstone Synthesis:** An integrated academic report follows strict structural conventions to allow peer review and replication.
- **Abstract Formulation:** A concise, standalone summary covering: (1) Background/Problem, (2) Objective/Hypothesis, (3) Methodology, (4) Key Results, and (5) Conclusions/Recommendations.

### 4. Workplace Simulation & Scenario
The Board of Academic Reviewers at GreenFuture Research and InternProven Junior has opened final portfolio evaluations. You are submitting your complete research capstone for formal credential review and academic registry archiving.

### 5. Step-by-Step Instructions
1. **Compile the 10 Required Sections in Sequence:**
   - **Section 1: Title Page & Abstract (150-200 words):** Complete study title, student author name, school/+2 institution, student role (*Junior Environmental Research Assistant*), submission date, and an executive abstract.
   - **Section 2: Introduction & Problem Context:** Revised and expanded problem statement from Task 1.
   - **Section 3: Research Question & Hypotheses:** Central research question, alternative (\$H_1$) and null (\$H_0$) hypotheses, and classified variables table from Task 2.
   - **Section 4: Literature Review:** Synthesized literature review comparing the three authoritative sources from Task 3.
   - **Section 5: Methodology & Field Protocol:** Sampling design, boundaries, operational definitions, checklist template, and safety guidelines from Task 4.
   - **Section 6: Empirical Data & Visualisations:** Clean data summaries, tables, and the two final formatted charts from Tasks 5 and 6.
   - **Section 7: Scientific Discussion:** Biological mechanisms (ecosystem, trophic impact) and chemical/physical mechanisms (polymers, water chemistry, atmospheric physics) from Task 7.
   - **Section 8: Sustainability Action Proposal:** Actionable community intervention, implementation workflow, and quantitative KPIs from Task 8.
   - **Section 9: Research Limitations & Future Directions:** What could not be measured, what potential biases existed, and what should future researchers investigate next?
   - **Section 10: References & Appendices:** Formal APA bibliography of all cited sources, plus raw observation field logs.
2. **Review Mentor Feedback & Incorporate Revisions:**
   - Review any reviewer comments from Tasks 1 through 9. Implement those refinements in this final consolidated manuscript.
3. **Format as a Formal Publication Document:**
   - Use standard 1-inch margins, clear section headings, page numbers, and consistent line spacing.
   - Include figure captions for all embedded charts (e.g., 'Figure 1: Percentage Distribution of Waste Categories...').
4. **Final Export & Submission:**
   - Export the complete manuscript as a single, polished PDF file.
   - Ensure your cleaned dataset spreadsheet (.xlsx) is ready for archive verification.

### 6. Worked Example
*Abstract Format:*  
**Abstract:** Anthropogenic solid waste accumulation along urban waterways poses significant ecological and public health threats in the Kathmandu Valley. This study investigated the density and composition of non-biodegradable waste along a 100-meter corridor of the Bishnumati River in Ward 16, Kathmandu. Utilizing standardized visual transect sampling across three observation sessions (N = 342 discrete items), the study tested the hypothesis that commercial market corridors exhibit significantly higher waste density than residential footpaths. Empirical analysis revealed that single-use film plastics constituted 54.4% of all observed debris, with commercial corridors experiencing 3.8 times higher waste frequency than residential corridors. Biologically, this persistent plastic accumulation fragments into microplastics, impairing aquatic trophic pathways and blocking drainage outfalls. To address these findings, an evidence-based tuckshop container substitution proposal was formulated, targeting a 40% reduction in film plastic waste within 90 days. This capstone highlights the critical role of standardized citizen science in municipal sustainability monitoring.

### 7. Learning Resources & Study References
- Nature Careers: 'Writing a Research Paper for Beginners'.
- APA Style Guide (7th Edition) for manuscript structure and references.

### 8. Recommended Free Tools
- Google Docs / Microsoft Word / LibreOffice Writer (exporting to PDF).
- Adobe Acrobat Reader (to verify final PDF layout before upload).

### 9. Submission Checklist
- [ ] Complete 10-section formal research report exported as a single PDF.
- [ ] 150–200 word standalone executive abstract.
- [ ] All previous milestone feedback addressed and incorporated.
- [ ] Cleaned master spreadsheet dataset attached or archived.
- [ ] Complete APA bibliography and appendices included.

### 10. Evaluation Rubric & Marking Scheme
- **Research Rigor & Scientific Completeness (25 pts):** Thoroughly addresses all 10 required sections with high academic integrity.
- **Scientific Accuracy & Theoretical Grounding (20 pts):** Demonstrates sound mastery of +2 biology and chemistry mechanisms.
- **Data Analysis & Visual Excellence (20 pts):** Clear, accurate charts with robust statistical interpretation and limitations analysis.
- **Sustainability Solution Quality (15 pts):** Feasible, localized proposal with realistic implementation steps and measurable KPIs.
- **Report Polish & Formatting (10 pts):** Professional academic structure, typography, page numbering, and figure captions.
- **References & Evidence Trail (10 pts):** Complete, accurate APA citations with verifiable raw data appendices.

### 11. Common Pitfalls to Avoid
- Submitting individual disconnected homework files instead of a unified capstone manuscript.
- Leaving placeholder text or unedited draft notes in the final PDF.
- Omitting the executive abstract or the research limitations section.

### 12. Safety, Ethics & Academic Integrity
- **Final Certification Rule:** This capstone report must represent authentic student investigation and original writing. It will be archived in the InternProven Academic Registry upon verification.",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    ['id' => 'd1', 'title' => 'Final Environmental Research & Sustainability Report (Complete PDF)', 'description' => 'Comprehensive 10-section capstone report including abstract, empirical data, discussion, and solution proposal', 'required' => true],
                    ['id' => 'd2', 'title' => 'Final Master Dataset (.xlsx)', 'description' => 'Cleaned spreadsheet containing raw observations, dictionary, and calculated statistics', 'required' => true],
                ],
                'rubric' => [
                    ['id' => 'r1', 'title' => 'Research Rigor & Scientific Completeness', 'description' => 'Contains all 10 required sections thoroughly developed with academic integrity', 'maxScore' => 25],
                    ['id' => 'r2', 'title' => 'Scientific Accuracy & Curriculum Connections', 'description' => 'Correctly applies +2 level biology and chemistry principles throughout the manuscript', 'maxScore' => 20],
                    ['id' => 'r3', 'title' => 'Empirical Analysis & Data Integrity', 'description' => 'High quality charts, correct descriptive calculations, and rigorous limitations analysis', 'maxScore' => 20],
                    ['id' => 'r4', 'title' => 'Sustainability Solution & Practical Feasibility', 'description' => 'Actionable, community-centered proposal with realistic workflows and quantitative KPIs', 'maxScore' => 15],
                    ['id' => 'r5', 'title' => 'Manuscript Polish & Visual Presentation', 'description' => 'Publication-quality layout, typography, figure captions, and clean formatting', 'maxScore' => 10],
                    ['id' => 'r6', 'title' => 'Academic Referencing & Verifiable Evidence', 'description' => 'Strict APA referencing and transparent observational appendices', 'maxScore' => 10],
                ],
            ],
        ];
    }
}
