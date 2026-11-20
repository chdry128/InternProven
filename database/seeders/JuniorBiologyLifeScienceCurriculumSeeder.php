<?php

namespace Database\Seeders;

use App\Models\Enrollment;
use App\Models\Internship;
use App\Models\Submission;
use App\Models\Task;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JuniorBiologyLifeScienceCurriculumSeeder extends Seeder
{
    /**
     * Seed the InternProven Junior Biology & Life Science Research Curriculum.
     */
    public function run(): void
    {
        DB::transaction(function () {
            // 1. Create or update Program 03
            $internship = Internship::updateOrCreate(
                ['id' => 'int_jr_bio_03'],
                [
                    'slug' => 'biology-life-science-research',
                    'title' => 'Biology & Life Science Research',
                    'discipline' => 'Science',
                    'academic_tier' => 'junior',
                    'status' => 'draft', // Initial draft status per prompt section 8
                    'level' => 'Beginner',
                    'total_tasks' => 10,
                    'estimated_duration' => '4 weeks',
                    'weekly_effort' => '3-5 hrs/week',
                    'enrollment_fee' => 0.00,
                    'currency' => 'NPR',
                    'target_audience' => '+2 Science (Grade 11 & Grade 12) Students (Biology preferred)',
                    'final_project_title' => 'Biodiversity & Ecosystem Research Portfolio',
                    'description' => 'A structured, field-and-lab biological research simulation designed specifically for +2 students in Nepal. Working as a Junior Biology Research Assistant at the Himalayan Biodiversity Institute, you will apply Grade 11/12 botany, zoology, ecology, and cell biology concepts to real Himalayan ecosystems. You will formulate biological hypotheses, conduct non-invasive field observations, compute biodiversity indices (Simpson\'s Index), analyze stomatal and physiological datasets, evaluate the threat of invasive plant species, and compile a comprehensive Biodiversity Research Portfolio.',
                    'short_description' => 'Hands-on biological research simulation for +2 Science students: investigate Himalayan ecosystems, compute diversity indices, and evaluate conservation solutions.',
                    'learning_outcomes' => [
                        'Formulate null and alternative biological hypotheses and design controlled observational experiments',
                        'Synthesize peer-reviewed biological literature regarding Nepal\'s endemic and threatened flora and fauna',
                        'Conduct safe, non-invasive ecological field sampling using standardized quadrat and transect protocols',
                        'Perform botanical morphometric measurements and connect morphological traits to climatic adaptations',
                        'Calculate ecological diversity indices (Species Richness, Shannon-Wiener, and Simpson\'s Diversity Index)',
                        'Evaluate the ecological displacement caused by Invasive Alien Species (e.g., Mikania micrantha, Lantana camara)',
                        'Calibrate microscopic fields of view and calculate actual cellular dimensions from micrographic imagery',
                        'Author an evidence-based biological conservation portfolio and community education media',
                    ],
                    'prerequisites' => [
                        'Currently enrolled in or completed Grade 11 or 12 (+2 Science with Biology or equivalent)',
                        'Understanding of basic school biology: cell structure, plant anatomy, food webs, and taxonomic kingdoms',
                        'Access to a camera/smartphone for non-invasive outdoor photography of local plants/leaves',
                        'Access to a computer or tablet with internet access and spreadsheet software (Google Sheets or Excel)',
                        'Commitment to ethical, non-destructive wildlife observation (no capturing, no damaging flora)',
                    ],
                    'curriculum_connections' => [
                        'Botany & Plant Physiology' => 'Plant morphology, stomatal regulation, transpiration, chlorophyll absorption, and xerophytic/mesophytic adaptations',
                        'Zoology & Wildlife Ecology' => 'Ecological niches, trophic levels, species interactions, endemic Himalayan fauna, and habitat fragmentation',
                        'Ecology & Biodiversity' => 'Ecosystem equilibrium, species richness, Simpson\'s Index, IUCN conservation status, and protected areas in Nepal',
                        'Cytology & Microscopy' => 'Cell theory, magnification calculations, field of view calibration, and cellular organelles',
                    ],
                    'instructor_name' => 'Dr. Anupama Thapa, Ph.D.',
                    'instructor_title' => 'Senior Biodiversity Specialist & Botanical Researcher',
                    'instructor_organization' => 'Himalayan Biodiversity Institute & InternProven Junior',
                    'featured' => false,
                    'is_featured' => true,
                    'recommended' => true,
                    'next_task_title' => 'Task 1: The Biological Method: Formulating Testable Hypotheses',
                    'next_task_id' => 'task_jr_bio_01',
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
            // WEEK 1 — Biological Inquiry & Field Observation Protocol
            // =========================================================================
            [
                'id' => 'task_jr_bio_01',
                'internship_id' => $internshipId,
                'task_number' => 1,
                'title' => 'Task 1: The Biological Method: Formulating Testable Hypotheses',
                'short_description' => 'Observe living organisms in your local environment, distinguish biological observations from assumptions, and formulate formal null (H0) and alternative (H1) hypotheses.',
                'background_context' => "Welcome to the Himalayan Biodiversity Institute! Biology is the empirical science of life. Before conducting laboratory assays or field conservation campaigns, biological scientists formulate precise, testable hypotheses based on rigorous natural observation. As a Junior Biology Research Assistant, your first assignment is to practice biological inquiry on plant and insect life in your immediate home, garden, or local park environment.",
                'instructions' => "### 1. Introduction & Overview\nIn this task, you will step into the shoes of a field naturalist. You will make systematic observations of living organisms, formulate a testable causal question, and structure formal scientific hypotheses.\n\n### 2. Learning Objectives (+2 Biology Curriculum)\n- Understand the steps of the Scientific Method in biological sciences: Observation -> Question -> Hypothesis Formulation -> Prediction -> Experimental/Observational Design.\n- Distinguish between **Null Hypothesis (\$H_0\$)** and **Alternative Hypothesis (\$H_1\$)**.\n- Identify Independent Variables, Dependent Variables, and Controlled Environmental Variables in biological systems.\n\n### 3. Background Biological Concepts\n- **Empirical Observation vs. Inference:** Observation is what you perceive directly (e.g., 'Plants on the north side of the wall have larger leaf surfaces'). Inference is an assumed interpretation (e.g., 'They grow bigger leaves because they like shade').\n- **Null Hypothesis (\$H_0\$):** States that there is no significant difference or effect between the variables being tested.\n- **Alternative Hypothesis (\$H_1\$):** States that the observed phenomenon is driven by a specific biological cause or relationship.\n\n### 4. Workplace Simulation & Scenario\nThe Himalayan Biodiversity Institute is launching an Urban Ecology Baseline across Nepalese cities. Dr. Anupama Thapa has assigned you to develop a research hypothesis proposal focused on one of three observable urban biological phenomena:\n- *Track A:* Leaf surface area variation between sun-exposed vs. shade-grown plants of the same species.\n- *Track B:* Pollinator visitation frequencies (bees, butterflies, hoverflies) on flowering plants across different hours of the morning.\n- *Track C:* Lichen growth coverage on tree bark relative to distance from high-traffic urban roads (air quality bio-indicators).\n\n### 5. Step-by-Step Instructions\n1. **Choose Your Research Track:** Select Track A, Track B, or Track C.\n2. **Conduct Initial Preliminary Observation (30-45 minutes):** Spend time safely observing your chosen subject outdoors (balcony, home garden, school compound, or neighborhood green space).\n3. **Record at least 5 distinct observations** with date, time, and environmental context.\n4. **Formulate the Biological Question & Hypotheses:** Draft formal \$H_0\$ and \$H_1\$ statements.\n5. **Operationalize Variables:** Explicitly define independent, dependent, and 3 controlled variables.\n6. **Compile Research Hypothesis Memo (350-450 words).**",
                'estimated_hours' => '3-4 hours',
                'due_in_days' => 3,
                'submission_type' => 'file_upload',
                'submission_config' => [
                    'type' => 'file_upload',
                    'acceptedFormats' => ['.pdf', '.docx', '.png', '.jpg'],
                    'maxFileSizeMb' => 25,
                ],
                'deliverables' => [
                    ['id' => 'd1', 'title' => 'Field Journal Observations Record', 'description' => 'Log of 5 distinct preliminary empirical observations', 'required' => true],
                    ['id' => 'd2', 'title' => 'Biological Research Hypothesis Memo (350-450 words)', 'description' => 'Formal H0, H1 statements with variable controls', 'required' => true],
                ],
                'rubric' => [
                    ['id' => 'r1', 'title' => 'Hypothesis Rigor & Causal Logic', 'description' => 'Testable, falsifiable, and mutually exclusive H0 and H1', 'maxScore' => 35],
                    ['id' => 'r2', 'title' => 'Variable Operationalization', 'description' => 'Accurate assignment of independent, dependent, and controlled variables', 'maxScore' => 30],
                    ['id' => 'r3', 'title' => 'Field Observation Quality', 'description' => 'Detailed, objective, empirical biological notes', 'maxScore' => 20],
                    ['id' => 'r4', 'title' => 'Scientific Communication', 'description' => 'Clear syntax conforming to biological literature standards', 'maxScore' => 15],
                ],
            ],

            [
                'id' => 'task_jr_bio_02',
                'internship_id' => $internshipId,
                'task_number' => 2,
                'title' => 'Task 2: Himalayan Biodiversity & Literature Review on Endemic Species',
                'short_description' => 'Conduct a scientific literature review on Nepal’s unique biodiversity, investigate endemic and endangered species, and evaluate IUCN Red List conservation classifications.',
                'background_context' => "Nepal accounts for only 0.1% of global land area, yet harbors over 3.2% of the world's known flora and 1.1% of fauna due to its extreme altitudinal gradient (60m in the Terai to 8,848m at Sagarmatha). Understanding this biological wealth requires reviewing scientific publications, herbarium records, and IUCN conservation databases. In this task, you will investigate a threatened Himalayan species and author a literature review brief.",
                'instructions' => "### 1. Introduction & Overview\nBefore biologists begin laboratory or conservation work, they synthesize existing scientific knowledge. In this assignment, you will evaluate peer-reviewed articles and institutional reports on Nepal\'s biodiversity.\n\n### 2. Learning Objectives (+2 Biology Curriculum)\n- Understand the biogeographical zones of Nepal: Terai-Duar savanna, Mid-Hills subtropical/temperate forests, and High Himalayan alpine meadows.\n- Understand the definition of **Endemism** (species native to a single defined geographic locality).\n- Analyze IUCN Red List Conservation Categories: Critically Endangered (CR), Endangered (EN), Vulnerable (VU), Near Threatened (NT), and Least Concern (LC).\n- Synthesize academic literature and write proper APA/scientific bibliographic citations.\n\n### 3. Background Biological Concepts\n- **Altitudinal Zonation:** Temperature and atmospheric pressure decrease with altitude, creating distinct biological bioclimatic belts and driving specialized evolutionary adaptations.\n- **Threat Factors in Nepal:** Poaching, habitat fragmentation due to infrastructure, invasive species, and climate-induced upward timberline shifts.\n\n### 4. Workplace Simulation & Scenario\nThe Himalayan Biodiversity Institute is updating its Conservation Priority Roster. Your supervisor, Dr. Anupama Thapa, has asked you to author a 400-500 word Scientific Literature Review focusing on one threatened or endemic species found in Nepal: Red Panda (*Ailurus fulgens*), Snow Leopard (*Panthera uncia*), Himalayan Yew (*Taxus wallichiana*), or Spikenard / Jatamansi (*Nardostachys jatamansi*).\n\n### 5. Step-by-Step Instructions\n1. Select one species from the roster.\n2. Search credible scientific literature via Google Scholar or IUCN Red List.\n3. Structure your review covering Taxonomy, Morphological Adaptations, Conservation Status & Threats, and Protected Interventions.\n4. Include at least 3 credible citations in APA style.",
                'estimated_hours' => '3-4 hours',
                'due_in_days' => 3,
                'submission_type' => 'file_upload',
                'submission_config' => [
                    'type' => 'file_upload',
                    'acceptedFormats' => ['.pdf', '.docx'],
                    'maxFileSizeMb' => 25,
                ],
                'deliverables' => [
                    ['id' => 'd1', 'title' => 'Scientific Literature Review (400-500 words)', 'description' => 'Detailed biological profile of a threatened Himalayan species', 'required' => true],
                    ['id' => 'd2', 'title' => 'APA Reference List', 'description' => 'At least 3 peer-reviewed or institutional citations', 'required' => true],
                ],
                'rubric' => [
                    ['id' => 'r1', 'title' => 'Taxonomic & Biological Precision', 'description' => 'Flawless binomial nomenclature and accurate physiological concepts', 'maxScore' => 35],
                    ['id' => 'r2', 'title' => 'Ecological Adaptation Analysis', 'description' => 'Deep understanding of niche specializations in the Himalayan biome', 'maxScore' => 30],
                    ['id' => 'r3', 'title' => 'Conservation Assessment', 'description' => 'Accurate synthesis of IUCN criteria and anthropogenic pressures', 'maxScore' => 20],
                    ['id' => 'r4', 'title' => 'Bibliographic Integrity', 'description' => 'Proper APA citations from legitimate scientific literature', 'maxScore' => 15],
                ],
            ],

            [
                'id' => 'task_jr_bio_03',
                'internship_id' => $internshipId,
                'task_number' => 3,
                'title' => 'Task 3: Safe Field Observation & Photographic Sampling Protocol',
                'short_description' => 'Design and execute a non-invasive field sampling protocol using 1m x 1m quadrat or line transect methods to inventory local plant and insect species.',
                'background_context' => "Biologists do not wander through ecosystems aimlessly; they use systematic spatial sampling protocols to obtain representative, unbiased ecological data. Two of the most standard methods taught in ecology are quadrat sampling (for stationary plants and ground cover) and line transect sampling. In this task, you will design a safe, non-invasive 1m x 1m quadrat survey in a local outdoor setting and document species with photographic evidence.",
                'instructions' => "### 1. Introduction & Overview\nIn this practical assignment, you will build a physical or visual 1m x 1m sampling quadrat and catalog plant and micro-fauna diversity without causing harm to any living organism.\n\n### 2. Learning Objectives (+2 Biology Curriculum)\n- Understand the mathematical and biological basis of **Quadrat Sampling** and **Line Transects**.\n- Calculate **Species Density** (individuals per unit area) and **Percentage Cover**:\n  $$\\text{Density} = \\frac{\\text{Total individuals of a species}}{\\text{Total area sampled } (m^2)}$$\n- Practice non-destructive, non-invasive photographic data collection.\n\n### 3. Step-by-Step Instructions\n1. Construct a temporary 1m x 1m frame using 4m of string and corner markers.\n2. Deploy 3 sampling plots across contrasting micro-habitats (lawn, canopy shade, footpath verge).\n3. Take high-resolution overhead photos of each quadrat.\n4. Count morphotypes and compute species density and percentage cover.\n5. Draft a 300-word Field Sampling Methodology Report.",
                'estimated_hours' => '3-4 hours',
                'due_in_days' => 3,
                'submission_type' => 'file_upload',
                'submission_config' => [
                    'type' => 'file_upload',
                    'acceptedFormats' => ['.pdf', '.docx', '.png', '.jpg'],
                    'maxFileSizeMb' => 25,
                ],
                'deliverables' => [
                    ['id' => 'd1', 'title' => '3 Labeled Photographs of Field Quadrats', 'description' => 'Overhead photographic evidence with spatial labels', 'required' => true],
                    ['id' => 'd2', 'title' => 'Field Sampling Ledger Table', 'description' => 'Species counts, density, and percentage cover metrics', 'required' => true],
                    ['id' => 'd3', 'title' => '300-word Field Protocol Report', 'description' => 'Methodology, bias control, and ethical field observations', 'required' => true],
                ],
                'rubric' => [
                    ['id' => 'r1', 'title' => 'Quadrat Protocol Execution', 'description' => 'Systematic deployment of 1m x 1m quadrat frames', 'maxScore' => 35],
                    ['id' => 'r2', 'title' => 'Photographic Quality', 'description' => 'Clear visual evidence and proper spatial labeling', 'maxScore' => 25],
                    ['id' => 'r3', 'title' => 'Ecological Density Calculations', 'description' => 'Accurate calculations of species density and percentage cover', 'maxScore' => 25],
                    ['id' => 'r4', 'title' => 'Safety & Ethical Compliance', 'description' => 'Strict adherence to non-destructive field observation ethics', 'maxScore' => 15],
                ],
            ],

            [
                'id' => 'task_jr_bio_04',
                'internship_id' => $internshipId,
                'task_number' => 4,
                'title' => 'Task 4: Botanical Identification & Leaf Morphometrics Analysis',
                'short_description' => 'Collect non-destructive photographic leaf specimens, measure morphometric dimensions (length, width, aspect ratio, surface area), and correlate leaf shape with climatic adaptation.',
                'background_context' => "Leaves are the solar panels of the living world. Their shape, surface area, cuticle thickness, and margin reflect millions of years of evolutionary adaptation to sunlight, temperature, and moisture availability. In morphometrics, biologists apply quantitative geometric measurements to biological structures. In this assignment, you will measure and compare leaf morphometrics across two contrasting plant species to investigate evolutionary adaptations.",
                'instructions' => "### 1. Introduction & Overview\nIn this task, you will combine botanical observation with quantitative measurement. You will analyze leaf morphology to explain how plants optimize light absorption while minimizing water loss.\n\n### 2. Learning Objectives (+2 Biology Curriculum)\n- Understand leaf anatomy and morphological classification: simple vs. compound, venation patterns (parallel vs. reticulate), leaf margin, and petiole attachment.\n- Calculate **Leaf Aspect Ratio** and estimate **Leaf Blade Surface Area (\$A\$)**:\n  \$\$A \\approx 0.67 \\times L \\times W\$\$\n- Connect leaf morphology to ecological adaptations: Xerophytic vs. Mesophytic vs. Hydrophytic traits.\n\n### 3. Step-by-Step Instructions\n1. Harmlessly collect 5 fallen leaves from Species A (broadleaf dicot) and 5 from Species B (narrow/waxy leaf).\n2. Photograph each leaf flat against a white sheet with a metric ruler scale.\n3. Measure Length (\$L\$), Width (\$W\$), Aspect Ratio (\$L/W\$), and Area (\$A\$).\n4. Compute Mean and Standard Deviation for both species in a spreadsheet.\n5. Draft a 350-word Botanical Adaptation Analysis Report.",
                'estimated_hours' => '3-4 hours',
                'due_in_days' => 3,
                'submission_type' => 'file_upload',
                'submission_config' => [
                    'type' => 'file_upload',
                    'acceptedFormats' => ['.pdf', '.xlsx', '.csv', '.docx', '.png'],
                    'maxFileSizeMb' => 25,
                ],
                'deliverables' => [
                    ['id' => 'd1', 'title' => 'Calibration Photographs of 10 Leaf Specimens', 'description' => 'Photos featuring metric calibration scale', 'required' => true],
                    ['id' => 'd2', 'title' => 'Morphometric Spreadsheet Table', 'description' => 'Measurements of L, W, aspect ratio, area, and descriptive stats', 'required' => true],
                    ['id' => 'd3', 'title' => '350-word Botanical Adaptation Analysis Report', 'description' => 'Comparative analysis linking morphology to climate adaptations', 'required' => true],
                ],
                'rubric' => [
                    ['id' => 'r1', 'title' => 'Morphometric Accuracy', 'description' => 'Precise geometric measurements using metric calibration', 'maxScore' => 35],
                    ['id' => 'r2', 'title' => 'Botanical Classification', 'description' => 'Correct identification of lamina, venation, and margin characteristics', 'maxScore' => 25],
                    ['id' => 'r3', 'title' => 'Physiological & Climatic Analysis', 'description' => 'Sound scientific reasoning linking leaf surface area to water/light trade-offs', 'maxScore' => 25],
                    ['id' => 'r4', 'title' => 'Tabular Documentation', 'description' => 'Clean presentation of descriptive statistics and metric units', 'maxScore' => 15],
                ],
            ],

            [
                'id' => 'task_jr_bio_05',
                'internship_id' => $internshipId,
                'task_number' => 5,
                'title' => 'Task 5: Plant Physiology: Modeling Transpiration & Stomatal Dynamics',
                'short_description' => 'Analyze laboratory experimental datasets on plant transpiration rates under variable environmental conditions (temperature, humidity, wind velocity, and light intensity).',
                'background_context' => "Over 97% of water absorbed by plant roots is lost to the atmosphere through transpiration, mainly through microscopic epidermal pores called stomata. Stomatal aperture is actively regulated by guard cells responding to environmental cues. In this task, you will analyze a controlled potometer experiment dataset to investigate how atmospheric factors control transpirational flux.",
                'instructions' => "### 1. Introduction & Overview\nIn this physiological investigation, you will evaluate how abiotic variables drive water movement through the xylem via transpirational pull (cohesion-tension theory).\n\n### 2. Learning Objectives (+2 Biology Curriculum)\n- Understand stomatal regulation mechanism (\$K^+\$ ion hypothesis, guard cell turgidity).\n- Analyze the physics of the Cohesion-Tension theory.\n- Evaluate the impact of Temperature, Humidity, and Wind Velocity on transpiration flux (\$mL/hr/m^2\$).\n\n### 3. Step-by-Step Instructions\n1. Download `potometer_transpiration_data.csv`.\n2. Compute Mean Transpiration Rate and Standard Error (\$SE\$) across 4 experimental conditions.\n3. Create a clustered column chart with custom standard error bars.\n4. Write a 300-400 word Plant Physiology Technical Memo explaining boundary layer resistance and vapor pressure deficit.",
                'estimated_hours' => '3-4 hours',
                'due_in_days' => 3,
                'submission_type' => 'file_upload',
                'submission_config' => [
                    'type' => 'file_upload',
                    'acceptedFormats' => ['.pdf', '.xlsx', '.docx'],
                    'maxFileSizeMb' => 25,
                ],
                'deliverables' => [
                    ['id' => 'd1', 'title' => 'Transpiration Calculations Spreadsheet', 'description' => 'Mean rates, standard error, and area-standardized flux', 'required' => true],
                    ['id' => 'd2', 'title' => 'Column Chart with Standard Error Bars', 'description' => 'Publication-quality graphic comparing 4 climate conditions', 'required' => true],
                    ['id' => 'd3', 'title' => '300-400 word Plant Physiology Technical Memo', 'description' => 'Mechanistic interpretation of stomatal dynamics and VPD', 'required' => true],
                ],
                'rubric' => [
                    ['id' => 'r1', 'title' => 'Physiological Computations', 'description' => 'Correct calculation of mean rates and area-standardized transpiration flux', 'maxScore' => 35],
                    ['id' => 'r2', 'title' => 'Visual Chart & Error Bars', 'description' => 'Clear column chart properly displaying standard error bars', 'maxScore' => 25],
                    ['id' => 'r3', 'title' => 'Mechanistic Explanation', 'description' => 'Sound biological explanation of VPD, boundary layers, and stomata', 'maxScore' => 30],
                    ['id' => 'r4', 'title' => 'Agronomic Relevance', 'description' => 'Practical recommendations for irrigation management in Nepal', 'maxScore' => 10],
                ],
            ],

            [
                'id' => 'task_jr_bio_06',
                'internship_id' => $internshipId,
                'task_number' => 6,
                'title' => 'Task 6: Community Ecology: Calculating Species Richness & Simpson\'s Diversity Index',
                'short_description' => 'Apply mathematical ecology to biological survey datasets, compute Species Richness (S) and Simpson’s Diversity Index (1 - D), and evaluate ecosystem health.',
                'background_context' => "Biodiversity is not just the total number of species in an area; it also encompasses how evenly individuals are distributed among those species. A forest with 10 species where 99% of trees belong to one single species is far less biodiverse and resilient than a forest with 10 species distributed evenly. Ecologists use Simpson\'s Diversity Index to quantify this balance mathematically. In this task, you will compare biodiversity between a pristine native broadleaf forest and a disturbed urban woodland in Nepal.",
                'instructions' => "### 1. Introduction & Overview\nIn this task, you will combine arithmetic with community ecology. You will calculate biodiversity indices to determine which forest ecosystem exhibits greater ecological stability.\n\n### 2. Learning Objectives (+2 Biology Curriculum)\n- Understand **Species Richness (\$S\$)** vs. **Species Evenness**.\n- Calculate **Simpson\'s Index (\$D\$)** and **Simpson\'s Index of Diversity (\$1 - D\$)**:\n  \$\$D = \\frac{\\sum n_i(n_i - 1)}{N(N - 1)}\$\$\n- Interpret \$1 - D\$ values (0 = monoculture, 1 = maximum diversity).\n\n### 3. Step-by-Step Instructions\n1. Download `forest_biodiversity_survey.csv`.\n2. Compute \$n_i(n_i - 1)\$, \$D\$, and \$1 - D\$ for Site Alpha (pristine broadleaf).\n3. Compute \$n_i(n_i - 1)\$, \$D\$, and \$1 - D\$ for Site Beta (disturbed pine monoculture).\n4. Create a clean comparative summary table.\n5. Draft a 300-400 word Ecological Health & Forest Management Memo.",
                'estimated_hours' => '3-4 hours',
                'due_in_days' => 3,
                'submission_type' => 'file_upload',
                'submission_config' => [
                    'type' => 'file_upload',
                    'acceptedFormats' => ['.pdf', '.xlsx', '.docx'],
                    'maxFileSizeMb' => 25,
                ],
                'deliverables' => [
                    ['id' => 'd1', 'title' => 'Simpson\'s Diversity Index Calculation Spreadsheet', 'description' => 'Step-by-step mathematical derivation for Sites Alpha and Beta', 'required' => true],
                    ['id' => 'd2', 'title' => '300-400 word Ecological Health & Forest Management Memo', 'description' => 'Discussion of species evenness, resilience, and conservation interventions', 'required' => true],
                ],
                'rubric' => [
                    ['id' => 'r1', 'title' => 'Mathematical Derivation', 'description' => 'Correct formulaic execution of Simpson\'s D and 1-D', 'maxScore' => 40],
                    ['id' => 'r2', 'title' => 'Ecological Interpretation', 'description' => 'Clear distinction between species richness and proportional evenness', 'maxScore' => 30],
                    ['id' => 'r3', 'title' => 'Conservation Management Advice', 'description' => 'Sound, feasible ecological recommendations for park buffer zones', 'maxScore' => 20],
                    ['id' => 'r4', 'title' => 'Presentation Quality', 'description' => 'Clean layout with clear labeling and units', 'maxScore' => 10],
                ],
            ],

            [
                'id' => 'task_jr_bio_07',
                'internship_id' => $internshipId,
                'task_number' => 7,
                'title' => 'Task 7: Invasive Alien Species Investigation: Ecological Displacement in Nepal',
                'short_description' => 'Investigate the biological mechanisms of Invasive Alien Plant Species (IAPS) in Nepal (e.g., Mikania micrantha or Lantana camara) and evaluate mitigation strategies.',
                'background_context' => "Invasive Alien Plant Species (IAPS) are among the greatest threats to global biodiversity and food security. In Nepal, aggressive invasive weeds like *Mikania micrantha* ('mile-a-minute' weed) in Chitwan National Park and *Lantana camara* in the Mid-Hills smother native vegetation, alter soil biochemistry through allelopathy, and deplete forage for endangered herbivores like the Greater One-horned Rhino. In this assignment, you will evaluate the biological traits of invasive weeds and write a case study assessment.",
                'instructions' => "### 1. Introduction & Overview\nIn this task, you will explore the ecological crisis posed by bio-invasions. You will analyze why certain non-native species proliferate explosively in novel ecosystems and design a scientifically sound containment strategy.\n\n### 2. Learning Objectives (+2 Biology Curriculum)\n- Understand traits of successful bio-invaders: rapid phenotypic plasticity, high seed fecundity, **Enemy Release Hypothesis**, and **Allelopathy**.\n- Analyze multi-year spatial infestation data and calculate percentage expansion rates.\n- Design an Integrated Pest & Weed Management (IPWM) plan.\n\n### 3. Step-by-Step Instructions\n1. Inspect `invasive_weed_chitwan_data.csv`.\n2. Calculate the 10-year percentage expansion rate of *Mikania micrantha* from 2015 to 2024.\n3. Analyze biological traits: asexual nodal propagation, allelochemical emissions, and canopy smothering.\n4. Draft a 400-500 word Invasive Alien Species Technical Brief proposing non-chemical containment.",
                'estimated_hours' => '3-4 hours',
                'due_in_days' => 3,
                'submission_type' => 'file_upload',
                'submission_config' => [
                    'type' => 'file_upload',
                    'acceptedFormats' => ['.pdf', '.docx'],
                    'maxFileSizeMb' => 25,
                ],
                'deliverables' => [
                    ['id' => 'd1', 'title' => 'Invasive Alien Species Technical Brief (400-500 words)', 'description' => 'In-depth analysis of invasion ecology and biological mechanisms', 'required' => true],
                    ['id' => 'd2', 'title' => 'Infestation Expansion Calculation & IPWM Strategy', 'description' => 'Calculations and community-based weed mitigation framework', 'required' => true],
                ],
                'rubric' => [
                    ['id' => 'r1', 'title' => 'Invasion Biology Analysis', 'description' => 'Sound evaluation of life-history traits, allelopathy, and competitive exclusion', 'maxScore' => 35],
                    ['id' => 'r2', 'title' => 'Quantitative Growth Calculation', 'description' => 'Correct percentage expansion math based on multi-year survey data', 'maxScore' => 25],
                    ['id' => 'r3', 'title' => 'Ecological Management Strategy', 'description' => 'Feasible, environmentally safe weed control interventions', 'maxScore' => 25],
                    ['id' => 'r4', 'title' => 'Professional Reporting', 'description' => 'Clear executive style suitable for protected area authorities', 'maxScore' => 15],
                ],
            ],

            [
                'id' => 'task_jr_bio_08',
                'internship_id' => $internshipId,
                'task_number' => 8,
                'title' => 'Task 8: Virtual Microscopy & Cellular Scale Calculations',
                'short_description' => 'Analyze high-resolution plant tissue micrographs, calibrate field of view, calculate linear magnification and actual cell dimensions, and sketch cellular anatomy.',
                'background_context' => "Microscopy is the cornerstone of cytology and histopathology. However, looking through a lens is not enough; biologists must know the exact physical scale of what they observe. If an image of a plant cell measures 30 mm on a screen, what was its true size in micrometers (\\mu m)? In this task, you will calibrate microscopic fields of view, calculate cell sizes from calibrated micrographs, and produce a labeled biological drawing conforming to strict histological drawing conventions.",
                'instructions' => "### 1. Introduction & Overview\nIn this laboratory simulation, you will master the quantitative mathematics of biological microscopy: magnification, field of view calibration, and specimen measurement.\n\n### 2. Learning Objectives (+2 Biology Curriculum)\n- Master the microscopy formula: \$M = I / A\$ and \$A = I / M\$.\n- Convert between millimeters (mm) and micrometers (\$1 \\text{ mm} = 1000 \\; \\mu m\$).\n- Practice Royal Society of Biology drawing standards: single-stroke pencil lines, horizontal ruled labels, and scale bars.\n\n### 3. Step-by-Step Instructions\n1. Measure the embedded \$100 \\; \\mu m\$ calibration scale bar in mm.\n2. Compute linear magnification (\$M\$).\n3. Measure 5 individual epidermal cells and compute Mean Actual Length and Width in \$\\mu m\$.\n4. Create a labeled biological pencil line drawing of 3 connected plant cells on unlined paper.\n5. Include horizontal label lines and a \$50 \\; \\mu m\$ scale bar.",
                'estimated_hours' => '3-4 hours',
                'due_in_days' => 3,
                'submission_type' => 'file_upload',
                'submission_config' => [
                    'type' => 'file_upload',
                    'acceptedFormats' => ['.pdf', '.docx', '.png', '.jpg'],
                    'maxFileSizeMb' => 25,
                ],
                'deliverables' => [
                    ['id' => 'd1', 'title' => 'Microscopy Scale Calibration Worksheet', 'description' => 'Step-by-step mathematical calculations for magnification and actual cell dimensions in micrometers', 'required' => true],
                    ['id' => 'd2', 'title' => 'Biological Line Drawing with Scale Bar', 'description' => 'Hand-drawn line drawing with horizontal labels and calculated scale bar', 'required' => true],
                ],
                'rubric' => [
                    ['id' => 'r1', 'title' => 'Microscopy Scale Calculations', 'description' => 'Correct use of I = A x M and accurate metric unit conversion to micrometers', 'maxScore' => 35],
                    ['id' => 'r2', 'title' => 'Biological Drawing Technique', 'description' => 'Strict adherence to formal botanical drawing rules and clean line work', 'maxScore' => 35],
                    ['id' => 'r3', 'title' => 'Cytological Accuracy', 'description' => 'Correct anatomical placement and labeling of plant organelles', 'maxScore' => 20],
                    ['id' => 'r4', 'title' => 'Presentation Quality', 'description' => 'Neat layout and clear tabular data organization', 'maxScore' => 10],
                ],
            ],

            [
                'id' => 'task_jr_bio_09',
                'internship_id' => $internshipId,
                'task_number' => 9,
                'title' => 'Task 9: Conservation Science Communication: Community Biodiversity Infographic',
                'short_description' => 'Translate complex biological research into an engaging, visually compelling educational infographic or poster aimed at raising community conservation awareness.',
                'background_context' => "Science has no impact if it remains locked in technical journals. Conservation biologists must be skilled communicators who can explain ecological threats to local communities, park buffer-zone residents, and youth. In this assignment, you will synthesize your biological knowledge into a high-impact, visual educational infographic or digital poster promoting local biodiversity conservation in Nepal.",
                'instructions' => "### 1. Introduction & Overview\nIn this creative science communication task, you will transform rigorous ecological data into an inspiring visual asset designed for community education.\n\n### 2. Learning Objectives (+2 Biology Curriculum)\n- Practice Science Communication (SciComm): translating ecological findings into clear, inspiring public messages.\n- Design visual hierarchies: headline hook, ecological context, quantitative data callout, visual diagram, and community action checklist.\n- Foster grassroots conservation stewardship.\n\n### 3. Step-by-Step Instructions\n1. Select a theme: Pollinator Protection, Wetland Conservation, Forest Corridor Preservation, or Invasive Weed Eradication.\n2. Design an educational infographic poster using Canva, Google Slides, or hand art.\n3. Include a catchy hook, quantitative statistic, visual diagram, 3-4 citizen actions, and institutional credits.\n4. Draft a 200-word SciComm Design Rationale Memo.",
                'estimated_hours' => '3-4 hours',
                'due_in_days' => 3,
                'submission_type' => 'file_upload',
                'submission_config' => [
                    'type' => 'file_upload',
                    'acceptedFormats' => ['.pdf', '.png', '.jpg'],
                    'maxFileSizeMb' => 25,
                ],
                'deliverables' => [
                    ['id' => 'd1', 'title' => 'Community Biodiversity Infographic', 'description' => 'Finished digital poster or scanned artwork (PDF or high-res image)', 'required' => true],
                    ['id' => 'd2', 'title' => 'SciComm Design Rationale Memo (200 words)', 'description' => 'Explanation of visual hierarchy, messaging choices, and audience focus', 'required' => true],
                ],
                'rubric' => [
                    ['id' => 'r1', 'title' => 'Biological Accuracy', 'description' => 'Factually sound presentation of ecological principles and biodiversity metrics', 'maxScore' => 35],
                    ['id' => 'r2', 'title' => 'Visual Layout & Design', 'description' => 'Engaging typography, clean visual hierarchy, and cohesive color palette', 'maxScore' => 30],
                    ['id' => 'r3', 'title' => 'Community Action Feasibility', 'description' => 'Practical, safe, and impactful conservation recommendations', 'maxScore' => 20],
                    ['id' => 'r4', 'title' => 'SciComm Strategy Memo', 'description' => 'Clear justification of communication approach and audience adaptation', 'maxScore' => 15],
                ],
            ],

            [
                'id' => 'task_jr_bio_10',
                'internship_id' => $internshipId,
                'task_number' => 10,
                'title' => 'Task 10: Capstone Project: Biodiversity & Ecosystem Research Portfolio',
                'short_description' => 'Compile and synthesize your 9 research tasks into a comprehensive, 8-12 page scientific portfolio assessing the ecological health of a Himalayan ecosystem.',
                'background_context' => "Congratulations on reaching your final Capstone Project at the Himalayan Biodiversity Institute! You have mastered biological inquiry, literature review, field quadrat sampling, leaf morphometrics, transpiration physiology, community diversity mathematics (Simpson\'s Index), invasive species dynamics, virtual microscopy, and science communication. Now, you will compile these scientific achievements into a definitive capstone deliverable: The Biodiversity & Ecosystem Research Portfolio.",
                'instructions' => "### 1. Introduction & Overview\nA research portfolio is a comprehensive scientific archive demonstrating a researcher\'s investigative range, analytical competence, and scientific integrity. In this final capstone, you will synthesize your field data, experimental calculations, and conservation proposals into a single, cohesive academic document.\n\n### 2. Learning Objectives (+2 Biology Curriculum)\n- Synthesize diverse sub-disciplines of high school biology (botany, zoology, ecology, cytology, physiology) into an interconnected scientific narrative.\n- Practice professional academic portfolio assembly: Executive Abstract, Literature Review, Field & Laboratory Methodologies, Quantitative Ecological Analysis, Conservation Policy Brief, and Photographic Plates.\n- Build an authenticated academic credential for your permanent InternProven Skill Passport.\n\n### 3. Step-by-Step Instructions\n1. Assemble artifacts from Tasks 1 through 9.\n2. Write a 300-word Executive Abstract.\n3. Format into a formal 11-section research report (8-12 pages in PDF).\n4. Include photographic plates of quadrats, leaf morphometrics, and histological line drawing.\n5. Include full mathematical derivation of Simpson\'s Diversity Index and 3 policy recommendations.",
                'estimated_hours' => '5 hours',
                'due_in_days' => 5,
                'submission_type' => 'file_upload',
                'submission_config' => [
                    'type' => 'file_upload',
                    'acceptedFormats' => ['.pdf'],
                    'maxFileSizeMb' => 25,
                ],
                'deliverables' => [
                    ['id' => 'd1', 'title' => 'Comprehensive 8-12 page Capstone Portfolio (PDF)', 'description' => 'Complete academic research document adhering to 11-part framework', 'required' => true],
                    ['id' => 'd2', 'title' => 'Executive Abstract & Scientific Photographic Plates', 'description' => 'Formal abstract and labeled visual documentation plates', 'required' => true],
                ],
                'rubric' => [
                    ['id' => 'r1', 'title' => 'Scientific Rigor & Multi-Disciplinary Synthesis', 'description' => 'Mastery across botany, zoology, ecology, physiology, and cytology', 'maxScore' => 30],
                    ['id' => 'r2', 'title' => 'Quantitative Accuracy & Empirical Data', 'description' => 'Flawless calculation of ecological and morphometric indices', 'maxScore' => 25],
                    ['id' => 'r3', 'title' => 'Evidence-Based Conservation Strategy', 'description' => 'Realistic, community-focused ecological interventions', 'maxScore' => 20],
                    ['id' => 'r4', 'title' => 'Document Polish & Academic Structure', 'description' => 'Adherence to the formal 11-part portfolio layout and professional formatting', 'maxScore' => 15],
                    ['id' => 'r5', 'title' => 'Bibliographic Rigor & Ethical Standards', 'description' => 'Accurate APA citations and adherence to non-invasive wildlife guidelines', 'maxScore' => 10],
                ],
            ],
        ];
    }
}
