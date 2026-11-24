<?php

namespace Database\Seeders;

use App\Models\Enrollment;
use App\Models\Internship;
use App\Models\Submission;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AutonomousRoboticsCurriculumSeeder extends Seeder
{
    /**
     * Run the database seeds to install the complete 10-assignment Autonomous Robotics & Embedded Systems Curriculum.
     */
    public function run(): void
    {
        DB::transaction(function () {
            // 1. Locate and update the Autonomous Robotics Internship record
            $internship = Internship::where('id', 'int_nc5aghbm')
                ->orWhere('slug', 'autonomous-robotics-embedded-systems')
                ->first();

            if (!$internship) {
                $internship = new Internship();
                $internship->id = 'int_nc5aghbm';
            }

            $internship->fill([
                'title' => 'Autonomous Robotics & Embedded Systems',
                'slug' => 'autonomous-robotics-embedded-systems',
                'discipline' => 'Autonomous Robotics & Embedded Systems',
                'level' => 'Beginner',
                'academic_tier' => 'bachelor',
                'target_audience' => 'Students interested in robotics, electronics, programming, automation, and engineering',
                'estimated_duration' => '8 weeks',
                'weekly_effort' => '8–10 hours per week',
                'total_tasks' => 10,
                'status' => 'published',
                'featured' => true,
                'is_featured' => true,
                'recommended' => true,
                'final_project_title' => 'Autonomous Greenhouse Monitoring Robot',
                'instructor_name' => 'Er. Bibek Thapa',
                'instructor_title' => 'Lead Robotics & Embedded Systems Engineer & Hardware Practice Lead',
                'instructor_organization' => 'Himalayan Robotics Lab (HRL)',
                'short_description' => 'A practical 8-week simulation-first robotics engineering virtual internship designing an autonomous greenhouse monitoring robot at Himalayan Robotics Lab.',
                'description' => 'An intensive 8-week virtual engineering internship at the Himalayan Robotics Lab (HRL). As a Junior Robotics & Embedded Systems Engineer, you will design, simulate, program, and verify the Autonomous Greenhouse Monitoring Robot (AGMR-1)—a wheeled robotic rover engineered to patrol greenhouse crop aisles, measure environmental microclimates (temperature, humidity, ambient light), execute reactive ultrasonic obstacle avoidance, and stream structured telemetry. Guided by lead robotics engineer Er. Bibek Thapa, you will translate engineering problems into functional requirements, design low-voltage electronics circuits in free online simulators (Wokwi / Tinkercad Circuits), write clean embedded C++ Arduino firmware, interface sensors (DHT22, LDR) and motor actuators (L298N dual H-Bridge), design navigation trajectories, implement autonomous collision avoidance state machines, analyze serial telemetry data logs, and produce professional engineering documentation and slide decks. Physical hardware is completely optional—every milestone has an authentic, 100% free simulation-based completion path.',
                'learning_outcomes' => [
                    'Translate engineering problem statements into functional and non-functional robotic system specifications and block diagrams',
                    'Analyze basic electronics circuits applying Ohm\'s Law, current budgeting, and component selection (resistors, LEDs, microcontrollers, H-bridges)',
                    'Develop structured, non-blocking embedded C++ firmware for microcontrollers utilizing the Arduino framework and millis() timers',
                    'Interface environmental transducers (digital DHT22 and analog LDR photoresistors), performing ADC scaling and sensor calibration',
                    'Control DC gear motor actuators using dual H-Bridge motor drivers (L298N) and PWM duty-cycle speed modulation',
                    'Analyze mobile robot chassis kinematics, differential drive maneuvering, and coordinate-based greenhouse path navigation',
                    'Implement reactive autonomous obstacle avoidance state machines using ultrasonic time-of-flight echolocation (HC-SR04)',
                    'Structure real-time serial UART telemetry data logging and interpret operational robotic mission logs in spreadsheets',
                    'Execute systematic integration verification testing, troubleshoot hardware/firmware failure modes, and maintain diagnostic bug logs',
                    'Author comprehensive engineering capstone reports, circuit schematics, and boardroom slide decks for your Skill Passport portfolio',
                ],
                'prerequisites' => [
                    'Basic computer literacy, enthusiasm for robotics, electronics, and practical engineering problem-solving',
                    'Foundational math and science curiosity (basic algebra and electricity concepts: voltage, current, resistance)',
                    'Access to a computer with a modern web browser capable of running free online simulators (Wokwi, Tinkercad Circuits, Draw.io). Physical hardware and paid software tools are strictly NOT required.',
                ],
                'next_task_id' => 'task_robot_01',
                'next_task_title' => 'Assignment 1: Robotics Project Brief and System Requirements',
            ]);
            $internship->save();

            // 2. Define the exact 10 curriculum milestones
            $curriculum = $this->getCurriculumData($internship->id);
            $newCurriculumIds = array_column($curriculum, 'id');

            foreach ($curriculum as $taskData) {
                Task::updateOrCreate(
                    ['id' => $taskData['id']],
                    $taskData
                );
            }

            // Clean up obsolete tasks with no submissions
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
     * Complete 10-assignment curriculum data for Himalayan Robotics Lab & AGMR-1 Rover.
     */
    private function getCurriculumData(string $internshipId): array
    {
        $commonFileTypes = ['.pdf', '.docx', '.doc', '.xlsx', '.csv', '.pptx', '.png', '.jpg', '.ino', '.c', '.cpp', '.txt', '.zip'];

        return [
            // =========================================================================
            // ASSIGNMENT 01 — Robotics Project Brief and System Requirements
            // =========================================================================
            [
                'id' => 'task_robot_01',
                'internship_id' => $internshipId,
                'task_number' => 1,
                'title' => 'Robotics Project Brief and System Requirements',
                'short_description' => 'Review the Autonomous Greenhouse Monitoring Robot (AGMR-1) project brief, distinguish robotics subsystems, define functional and non-functional requirements, build a system block diagram, and establish safety constraints.',
                'background_context' => "Welcome to the Himalayan Robotics Lab (HRL)! You have joined our robotics engineering practice as a Junior Robotics & Embedded Systems Engineer.\n\nSupervisor Guidance from Er. Bibek Thapa (Lead Robotics & Embedded Systems Engineer):\n'Welcome to the engineering team! Before cutting wire or writing a line of firmware, professional robotics engineers define system specifications. Our agricultural research partner needs an Autonomous Greenhouse Monitoring Robot (AGMR-1) capable of patrolling greenhouse crop aisles, sampling microclimates (temperature, humidity, light), avoiding dynamic obstacles, and reporting telemetry. Your first assignment is to decompose this challenge, specify functional and non-functional requirements, architect a system block diagram, and outline low-voltage engineering safety protocols.'",
                'instructions' => "### Objective
Deconstruct the Autonomous Greenhouse Monitoring Robot engineering challenge, formulate comprehensive functional and non-functional requirements, construct a system architecture block diagram, and outline project safety constraints.

### Supervisor Guidance
*\"A strong robotics engineer never says 'the robot will be fast and smart'. We state measurable requirements: 'The robot shall detect obstacles at a distance greater than or equal to 20 cm and execute an evasive turn within 100 milliseconds.' Detail and precision define real engineering.\"* — **Er. Bibek Thapa, Lead Robotics Engineer**

### Step-by-Step Instructions
1. **Review Engineering Project Dossier**:
   - Study the AGMR-1 greenhouse operational scenario, environmental challenges (high humidity, temperature spikes), and mobile patrolling needs.
2. **Deconstruct Robotics Core Subsystems**:
   - Differentiate Central Processing (MCU), Environmental Sensing, Locomotion & Actuation, Power Management, and Telemetry.
3. **Formulate Requirements Specification**:
   - Define at least 5 Functional Requirements (e.g. differential drive locomotion, obstacle detection, 1Hz sensor polling, CSV telemetry stream).
   - Define at least 3 Non-Functional Requirements (e.g. 5V regulated logic, sub-100ms response loop, dimensional envelope &le; 250x250mm).
4. **Architect System Block Diagram**:
   - Create a clear visual diagram illustrating power flow, sensor signal inputs to the microcontroller, motor driver control lines, and telemetry outputs.
5. **Establish Safety Constraints & Project Plan**:
   - Document low-voltage (5V/3.3V) compliance, inductive isolation rules, and an 8-week developmental milestone plan.

### Deliverables
- Project Requirements Document (DOCX or PDF)
- Functional & Non-Functional Requirements Specification Table
- System Architecture Block Diagram (PNG, PDF, or embedded)
- Initial 8-Week Engineering Project Roadmap

### Accepted Formats
PDF, DOCX, PPTX, PNG.

### Acceptance Criteria
- Thorough analysis of the greenhouse monitoring operational scenario.
- Well-structured requirements table with clear IDs, descriptions, and verification methods.
- Clear, readable system block diagram illustrating all 5 core subsystems and signal directions.
- Strict adherence to educational low-voltage safety standards.",
                'estimated_hours' => '8-10 hours',
                'submission_type' => 'document',
                'deliverables' => [
                    'Project Requirements Document in DOCX or PDF',
                    'Functional & Non-Functional Requirements Table in DOCX or PDF',
                    'System Architecture Block Diagram in PNG or PDF',
                    'Initial 8-Week Project Plan in DOCX or PDF',
                ],
                'rubric' => [
                    ['criterion' => 'Engineering Problem Definition & Context', 'title' => 'Engineering Problem Definition & Context', 'points' => 25, 'maxScore' => 25, 'description' => 'Comprehension of greenhouse agricultural robotics challenges and operating environment.'],
                    ['criterion' => 'Requirements Specification Rigor', 'title' => 'Requirements Specification Rigor', 'points' => 30, 'maxScore' => 30, 'description' => 'Precision, measurability, and completeness of functional and non-functional requirements.'],
                    ['criterion' => 'System Block Diagram & Architecture', 'title' => 'System Block Diagram & Architecture', 'points' => 25, 'maxScore' => 25, 'description' => 'Clarity and technical accuracy in mapping power, sensor inputs, MCU, and motor actuators.'],
                    ['criterion' => 'Safety Constraints & Project Roadmap', 'title' => 'Safety Constraints & Project Roadmap', 'points' => 20, 'maxScore' => 20, 'description' => 'Identification of electrical safety boundaries and realism of 8-week development plan.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 1 — Requirements & System Design',
                    'team' => 'Autonomous Robotics & Embedded Systems',
                    'requires_file' => true,
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'accepted_file_types' => $commonFileTypes,
                    'downloadable_templates' => [
                        ['filename' => 'HRL_Greenhouse_Robot_Project_Dossier_and_README.pdf', 'title' => 'Project Dossier & Safety Charter (PDF)', 'size' => '10 KB'],
                        ['filename' => 'HRL_Robotics_System_Requirements_and_Block_Diagram_Template.docx', 'title' => 'System Requirements & Diagram Template (DOCX)', 'size' => '3 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'NASA Systems Engineering Handbook: Requirements Development', 'url' => 'https://www.nasa.gov/general/nasa-systems-engineering-handbook/', 'type' => 'Official Guide'],
                        ['title' => 'Arduino: Introduction to Embedded Systems Architecture', 'url' => 'https://docs.arduino.cc/learn/starting-guide/getting-started-arduino/', 'type' => 'Tutorial'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 02 — Electronics Fundamentals and Circuit Design
            // =========================================================================
            [
                'id' => 'task_robot_02',
                'internship_id' => $internshipId,
                'task_number' => 2,
                'title' => 'Electronics Fundamentals and Circuit Design',
                'short_description' => 'Understand voltage, current, resistance, and Ohm\'s Law, identify robotic electronic components, calculate current budgets and LED limiting resistors, and simulate a circuit in Wokwi or Tinkercad Circuits.',
                'background_context' => "Before connecting physical or virtual hardware, engineers must master the fundamental physics of electrical circuits.\n\nSupervisor Guidance from Er. Bibek Thapa:\n'Every robot failure begins with an electrical error—an overloaded regulator, a missing current-limiting resistor, or an unisolated motor spike. In Assignment 2, you will calculate current draws using Ohm's Law (V = I * R), select components for the AGMR-1 power budget, design a sensor-and-indicator circuit in Wokwi or Tinkercad Circuits, and verify circuit safety.'",
                'instructions' => "### Objective
Master core electronics fundamentals for embedded robotics, perform foundational Ohm's Law calculations, compile a component specification catalog, and design a simulated indicator-and-sensor circuit in a browser-based simulator.

### Step-by-Step Instructions
1. **Review Electronics Fundamentals**:
   - Voltage (V), Current (I), Resistance (R), Power (P = V * I).
   - Digital Signals (HIGH = 5V, LOW = 0V) vs Analog Signals (continuous voltage 0.0V - 5.0V).
2. **Perform Electrical Engineering Calculations**:
   - Calculate LED current-limiting resistor: For a red indicator LED (V_forward = 2.0V, I = 15 mA) powered from 5V: `R = (5.0 - 2.0) / 0.015 = 200 ohms`. Select nearest standard value (220 ohms).
   - Calculate total nominal power budget: Sum MCU (45mA), Sensors (18mA), Indicators (20mA), and Motors (400mA nominal).
3. **Compile Component Catalog (XLSX)**:
   - Identify Microcontroller (Arduino Uno), DHT22, LDR photoresistor, HC-SR04, L298N driver, TT gear motors, resistors, and capacitors.
4. **Design & Simulate Circuit in Wokwi or Tinkercad**:
   - Construct a circuit containing an Arduino Uno, status LED with 220R resistor, push button with pullup, and LDR voltage divider with 10k fixed resistor.
   - Run simulation and verify that changing light slider modifies the analog voltage.
5. **Document Circuit Architecture**:
   - Author a 2-page circuit description document with simulation screenshot evidence.

### Deliverables
- Electronics Fundamentals & Component Catalog (XLSX)
- Circuit Schematic Diagram or Simulator Project Link
- Electrical Calculations Memo (DOCX or PDF)
- Circuit Simulation Screenshot Evidence (PNG or embedded)

### Accepted Formats
PDF, DOCX, XLSX, PNG, JPG, ZIP, supported simulator links.

### Acceptance Criteria
- Accurate electrical calculations for LED resistance and subsystem power budget.
- Complete component identification table covering all sensors, MCU, and driver ICs.
- Working circuit design in Wokwi or Tinkercad Circuits with clear simulation screenshot.
- Verified understanding of low-voltage DC safety principles.",
                'estimated_hours' => '8-10 hours',
                'submission_type' => 'document',
                'deliverables' => [
                    'Electronics Workbook & Component Catalog in XLSX',
                    'Circuit Schematic Diagram or Simulator Link',
                    'Electrical Calculations Memo in DOCX or PDF',
                    'Simulation Screenshot Evidence in PNG or PDF',
                ],
                'rubric' => [
                    ['criterion' => 'Ohm\'s Law & Electrical Calculations', 'title' => 'Ohm\'s Law & Electrical Calculations', 'points' => 30, 'maxScore' => 30, 'description' => 'Accuracy of resistance, current draw, and power consumption calculations.'],
                    ['criterion' => 'Component Selection & Interface Knowledge', 'title' => 'Component Selection & Interface Knowledge', 'points' => 25, 'maxScore' => 25, 'description' => 'Appropriateness of component ratings, pin assignments, and voltage compatibilities.'],
                    ['criterion' => 'Circuit Simulation Execution & Evidence', 'title' => 'Circuit Simulation Execution & Evidence', 'points' => 25, 'maxScore' => 25, 'description' => 'Quality and functional correctness of circuit layout in Wokwi or Tinkercad.'],
                    ['criterion' => 'Circuit Documentation & Electrical Safety', 'title' => 'Circuit Documentation & Electrical Safety', 'points' => 20, 'maxScore' => 20, 'description' => 'Clarity of schematic annotations and adherence to low-voltage safety practices.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 2 — Electronics & Circuit Design',
                    'team' => 'Autonomous Robotics & Embedded Systems',
                    'requires_file' => true,
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'accepted_file_types' => $commonFileTypes,
                    'downloadable_templates' => [
                        ['filename' => 'HRL_Electronics_Fundamentals_and_Circuit_Design_Workbook.xlsx', 'title' => 'Electronics Fundamentals Workbook (XLSX)', 'size' => '2 KB'],
                        ['filename' => 'HRL_Greenhouse_Robot_Project_Dossier_and_README.pdf', 'title' => 'Project Dossier & Safety Charter (PDF)', 'size' => '10 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'All About Circuits: Ohm\'s Law and DC Circuits', 'url' => 'https://www.allaboutcircuits.com/textbook/direct-current/', 'type' => 'Textbook Chapter'],
                        ['title' => 'Wokwi: Arduino Simulator Getting Started', 'url' => 'https://docs.wokwi.com/guides/getting-started', 'type' => 'Simulator Documentation'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 03 — Microcontroller Programming Fundamentals
            // =========================================================================
            [
                'id' => 'task_robot_03',
                'internship_id' => $internshipId,
                'task_number' => 3,
                'title' => 'Microcontroller Programming Fundamentals',
                'short_description' => 'Master embedded C++ programming: structure setup() and loop(), configure digital I/O pins, implement non-blocking timing with millis(), create an interactive mode switcher, and test in simulation.',
                'background_context' => "The microcontroller is the brain of the autonomous robot.\n\nSupervisor Guidance from Er. Bibek Thapa:\n'In embedded robotics, poor software freezes physical machines. Never use blocking delay() calls in production robot code, because while the processor is delayed, it cannot read emergency stop buttons or detect incoming obstacles. In Assignment 3, you will write structured Arduino C++ code using millis() timer scheduling, read digital pushbuttons with software debouncing, and control visual/audio status indicators.'",
                'instructions' => "### Objective
Write, simulate, and document clean, modular embedded C++ firmware for an Arduino Uno microcontroller, demonstrating digital input/output, serial diagnostics, and non-blocking timing execution.

### Step-by-Step Instructions
1. **Understand Microcontroller Execution Flow**:
   - Dissect the Arduino execution lifecycle: hardware bootloader -> `setup()` initialization -> infinite cyclic `loop()`.
2. **Implement Non-Blocking Timing with `millis()`**:
   - Replace blocking `delay()` with a timestamp differential check (`currentMillis - previousMillis >= interval`) to toggle an LED at a 500ms cadence while maintaining CPU responsiveness.
3. **Configure Digital Inputs with Internal Pullup**:
   - Configure `pinMode(BUTTON_PIN, INPUT_PULLUP)` to detect pushbutton presses without requiring external resistors.
   - Implement simple software state debouncing to prevent false multiple triggers.
4. **Implement State Toggle & Audio Alert**:
   - Toggle system mode between Standby (Mode 0) and Active Monitoring (Mode 1).
   - Drive a piezo buzzer on Pin 13 using `tone()` for audio feedback on mode changes.
5. **Run Simulation & Capture Evidence**:
   - Run firmware in Wokwi simulator, open Serial Monitor (9600 baud), verify diagnostic log outputs, and capture screenshots.

### Deliverables
- Embedded Firmware Source Code (INO, C, CPP, or TXT)
- Wokwi Simulator Project Link or Configuration
- Serial Monitor Diagnostic Output Logs
- Firmware Architecture & Functionality Memo (DOCX or PDF)

### Accepted Formats
INO, C, CPP, TXT, PDF, DOCX, PNG, JPG, ZIP.

### Acceptance Criteria
- Complete, syntactically valid Arduino C++ source code with zero compilation errors.
- Successful implementation of non-blocking timer logic using `millis()`.
- Reliable pushbutton mode toggling with serial telemetry feedback.
- Simulation evidence showing working LED blinking and serial monitor logs.",
                'estimated_hours' => '8-10 hours',
                'submission_type' => 'document',
                'deliverables' => [
                    'Embedded Firmware Source Code in INO, C, CPP, or TXT',
                    'Wokwi Simulator Project Link or Configuration',
                    'Serial Monitor Diagnostic Output Logs',
                    'Firmware Architecture Memo in DOCX or PDF',
                ],
                'rubric' => [
                    ['criterion' => 'Firmware Structure & C++ Syntax', 'title' => 'Firmware Structure & C++ Syntax', 'points' => 30, 'maxScore' => 30, 'description' => 'Code quality, modular design, variable naming, and proper setup/loop architecture.'],
                    ['criterion' => 'Non-Blocking Timing & CPU Responsiveness', 'title' => 'Non-Blocking Timing & CPU Responsiveness', 'points' => 30, 'maxScore' => 30, 'description' => 'Implementation of millis() scheduling without blocking delay() statements.'],
                    ['criterion' => 'I/O Pin Configuration & Interactivity', 'title' => 'I/O Pin Configuration & Interactivity', 'points' => 20, 'maxScore' => 20, 'description' => 'Digital pin modes, internal pullup handling, and responsive state toggling.'],
                    ['criterion' => 'Simulation Verification & Serial Diagnostics', 'title' => 'Simulation Verification & Serial Diagnostics', 'points' => 20, 'maxScore' => 20, 'description' => 'Clarity of serial output logs and verification of firmware execution in simulator.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 3 — Microcontroller Programming',
                    'team' => 'Autonomous Robotics & Embedded Systems',
                    'requires_file' => true,
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'accepted_file_types' => $commonFileTypes,
                    'downloadable_templates' => [
                        ['filename' => 'HRL_Microcontroller_Arduino_C_Starter_Code.ino', 'title' => 'Microcontroller Arduino Starter Code (INO)', 'size' => '2 KB'],
                        ['filename' => 'HRL_Microcontroller_Programming_Guide.docx', 'title' => 'Microcontroller Programming Guide (DOCX)', 'size' => '2 KB'],
                        ['filename' => 'HRL_Greenhouse_Robot_Project_Dossier_and_README.pdf', 'title' => 'Project Dossier & Safety Charter (PDF)', 'size' => '10 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'Arduino: Blink Without Delay Tutorial', 'url' => 'https://docs.arduino.cc/built-in-examples/digital/BlinkWithoutDelay/', 'type' => 'Official Tutorial'],
                        ['title' => 'Wokwi: Simulating Pushbuttons and LEDs', 'url' => 'https://docs.wokwi.com/parts/wokwi-pushbutton', 'type' => 'Guide'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 04 — Sensors and Environmental Data Collection
            // =========================================================================
            [
                'id' => 'task_robot_04',
                'internship_id' => $internshipId,
                'task_number' => 4,
                'title' => 'Sensors and Environmental Data Collection',
                'short_description' => 'Interface the DHT22 digital temperature/humidity sensor and LDR analog photoresistor, perform ADC voltage scaling to estimate light lux, log environmental readings, and establish microclimatic alert thresholds.',
                'background_context' => "Robots perceive the physical world through sensors.\n\nSupervisor Guidance from Er. Pooja Adhikari & Er. Bibek Thapa:\n'In our greenhouse monitoring robot, environmental data collection is the core mission deliverable. You will interface a digital DHT22 sensor (measuring temperature and relative humidity) and an analog Light Dependent Resistor (LDR). You will convert 10-bit ADC raw readings (0-1023) into meaningful engineering units, log sample readings, and implement automatic threshold alerts (e.g. flagging temperature >32C or humidity >85%).'",
                'instructions' => "### Objective
Interface environmental sensors to the microcontroller in simulation, write firmware routines to sample digital and analog signals, calibrate readings into physical units, log sample data, and implement microclimatic warning alerts.

### Step-by-Step Instructions
1. **Sensor Interface & Circuit Topology**:
   - Connect DHT22 digital sensor to Pin D2 with 10k pullup resistor.
   - Connect LDR in series with a 10k fixed resistor to Analog Pin A0 forming a voltage divider.
2. **Develop Sensor Firmware Routine**:
   - Include DHT library, read temperature in Celsius (`dht.readTemperature()`), read relative humidity (`dht.readHumidity()`).
   - Read analog light intensity (`analogRead(LDRPIN)`) and apply calibration formula to estimate ambient Lux.
3. **Implement Non-Blocking Sensor Sampling**:
   - Sample environmental sensors at a stable 2-second interval (0.5 Hz) without interrupting main loop execution.
   - Implement `isnan()` null-safety validation to catch communication drops.
4. **Program Microclimate Alert Logic**:
   - High Temperature Alert: Print warning when `temp > 32.0 C`.
   - High Humidity Alert: Print warning when `humidity > 85.0%`.
5. **Log Sensor Data & Document Limitations**:
   - Collect and organize 8 sample readings across different simulated greenhouse zones in a spreadsheet. Document physical sensor limitations (e.g. DHT22 2-second response time latency).

### Deliverables
- Sensor Interfacing Firmware Source Code (INO, C, CPP, or TXT)
- Environmental Sensor Calibration & Readings Log (XLSX or CSV)
- Wokwi Simulation Screenshot showing Active Serial Sensor Stream
- Sensor Capabilities & Physical Limitations Report (DOCX or PDF)

### Accepted Formats
INO, C, CPP, CSV, XLSX, PDF, PNG, JPG, ZIP.

### Acceptance Criteria
- Complete, runnable sensor firmware reading temperature, humidity, and analog light.
- Verified analog ADC conversion formula mapping voltage to light estimation.
- Functional threshold alert logic triggering on simulated microclimate extremes.
- Structured spreadsheet log containing authentic simulated environmental readings.",
                'estimated_hours' => '8-10 hours',
                'submission_type' => 'document',
                'deliverables' => [
                    'Sensor Firmware Source Code in INO, C, CPP, or TXT',
                    'Environmental Readings Log in XLSX or CSV',
                    'Simulation Screenshot showing Serial Stream in PNG or PDF',
                    'Sensor Capabilities & Limitations Report in DOCX or PDF',
                ],
                'rubric' => [
                    ['criterion' => 'Sensor Interfacing & Circuit Integration', 'title' => 'Sensor Interfacing & Circuit Integration', 'points' => 30, 'maxScore' => 30, 'description' => 'Correctness of DHT22 one-wire and LDR voltage divider circuit wiring and pin assignments.'],
                    ['criterion' => 'Signal Conversion & ADC Calibration Accuracy', 'title' => 'Signal Conversion & ADC Calibration Accuracy', 'points' => 25, 'maxScore' => 25, 'description' => 'Mathematical accuracy in converting analog ADC values to estimated light lux.'],
                    ['criterion' => 'Data Logging & Threshold Alert Logic', 'title' => 'Data Logging & Threshold Alert Logic', 'points' => 25, 'maxScore' => 25, 'description' => 'Proper execution of non-blocking polling, error handling, and threshold alerts.'],
                    ['criterion' => 'Sensor Analysis & Physical Limitations', 'title' => 'Sensor Analysis & Physical Limitations', 'points' => 20, 'maxScore' => 20, 'description' => 'Comprehension of response time latency, accuracy tolerances, and environmental noise.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 4 — Sensors & Data Collection',
                    'team' => 'Autonomous Robotics & Embedded Systems',
                    'requires_file' => true,
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'accepted_file_types' => $commonFileTypes,
                    'downloadable_templates' => [
                        ['filename' => 'HRL_Sensor_Interfacing_DHT22_LDR_Code.ino', 'title' => 'Sensor Interfacing Code (INO)', 'size' => '2 KB'],
                        ['filename' => 'HRL_Sensor_Calibration_and_Environmental_Readings.xlsx', 'title' => 'Sensor Readings Log (XLSX)', 'size' => '2 KB'],
                        ['filename' => 'HRL_Greenhouse_Robot_Project_Dossier_and_README.pdf', 'title' => 'Project Dossier & Safety Charter (PDF)', 'size' => '10 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'Adafruit: DHT22 Humidity and Temperature Sensor Guide', 'url' => 'https://learn.adafruit.com/dht', 'type' => 'Hardware Guide'],
                        ['title' => 'Arduino: Analog Input and Voltage Dividers', 'url' => 'https://docs.arduino.cc/built-in-examples/analog/AnalogInput/', 'type' => 'Tutorial'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 05 — Actuators, Motor Control and Robot Movement
            // =========================================================================
            [
                'id' => 'task_robot_05',
                'internship_id' => $internshipId,
                'task_number' => 5,
                'title' => 'Actuators, Motor Control and Robot Movement',
                'short_description' => 'Understand actuator physics and motor drivers, wire an L298N dual H-Bridge in simulation, implement PWM speed control, write directional movement functions (forward, reverse, turn, stop), and verify locomotion.',
                'background_context' => "Actuators convert electrical energy into physical mechanical motion.\n\nSupervisor Guidance from Er. Bibek Thapa:\n'Mobile robots require controlled traction. In Assignment 5, you will interface two DC gear motors to an L298N dual H-Bridge driver. You will explore why microcontrollers must never be wired directly to motors (inductive back-EMF and excessive current draw), use Pulse Width Modulation (PWM) on Arduino pins 5 and 6 to regulate speed, and create modular locomotion routines: moveForward(), moveBackward(), turnRight(), turnLeft(), and stopMotors().'",
                'instructions' => "### Objective
Design and simulate the robotic motor actuation subsystem, write modular directional movement routines with PWM speed modulation, understand H-bridge driver principles, and verify locomotive behaviors in simulation.

### Step-by-Step Instructions
1. **Analyze Motor Driver & H-Bridge Principles**:
   - Study how four internal transistors in an H-bridge allow reversible DC motor direction.
   - Explain why direct microcontroller driving is fatal to microchips (overcurrent and inductive spikes).
2. **Wire L298N Dual H-Bridge to Microcontroller**:
   - ENA (PWM Pin 5) and ENB (PWM Pin 6) for speed modulation.
   - IN1 (Pin 7), IN2 (Pin 8) for Left Motor direction.
   - IN3 (Pin 11), IN4 (Pin 12) for Right Motor direction.
3. **Program Modular Locomotion Functions**:
   - `moveForward(int speed)`: Both motors forward at specified PWM (0-255).
   - `moveBackward(int speed)`: Both motors reverse.
   - `turnRight(int speed)`: Left motor forward, right motor reverse (zero-radius point turn).
   - `turnLeft(int speed)`: Left motor reverse, right motor forward.
   - `stopMotors()`: Disable PWM and set direction lines LOW (safe coast stop).
4. **Execute Movement Calibration Routine**:
   - Program a test sequence: Forward 2s -> Stop 1s -> Turn Right 90-deg -> Stop 1s -> Turn Left 90-deg -> Stop 1s -> Reverse 1.5s -> Stop.
5. **Simulate & Document Actuation Subsystem**:
   - Run simulation, capture serial telemetry verification, and author a technical motor control worksheet.

### Deliverables
- Motor Control & Locomotion Firmware Source Code (INO, C, CPP, or TXT)
- Actuator & Motor Driver Technical Worksheet (DOCX or PDF)
- Locomotion Calibration Execution Log or Simulator Link
- Motor Subsystem Simulation Screenshot Evidence

### Accepted Formats
INO, C, CPP, PDF, DOCX, PNG, JPG, ZIP, supported simulator links.

### Acceptance Criteria
- Complete, runnable Arduino C++ motor control code with all 5 movement functions.
- Implementation of PWM speed control via `analogWrite()` on ENA/ENB lines.
- Clear technical explanation of H-Bridge transistor topologies and flyback diode protection.
- Successful demonstration of movement calibration sequence in simulator.",
                'estimated_hours' => '8-10 hours',
                'submission_type' => 'document',
                'deliverables' => [
                    'Motor Control Firmware Source Code in INO, C, CPP, or TXT',
                    'Actuator & Motor Driver Technical Worksheet in DOCX or PDF',
                    'Locomotion Calibration Execution Log',
                    'Motor Simulation Screenshot Evidence in PNG or PDF',
                ],
                'rubric' => [
                    ['criterion' => 'H-Bridge Driver Architecture & Wiring', 'title' => 'H-Bridge Driver Architecture & Wiring', 'points' => 30, 'maxScore' => 30, 'description' => 'Correctness of L298N pin wiring, logic truth table, and electrical isolation.'],
                    ['criterion' => 'Modular Movement Function Implementation', 'title' => 'Modular Movement Function Implementation', 'points' => 30, 'maxScore' => 30, 'description' => 'Code quality and precision of forward, reverse, turn, and stop functions.'],
                    ['criterion' => 'PWM Speed Control & Calibration', 'title' => 'PWM Speed Control & Calibration', 'points' => 20, 'maxScore' => 20, 'description' => 'Implementation of duty-cycle speed modulation and turn timing calibration.'],
                    ['criterion' => 'Technical Documentation & Safety Comprehension', 'title' => 'Technical Documentation & Safety Comprehension', 'points' => 20, 'maxScore' => 20, 'description' => 'Explanation of back-EMF inductive suppression and safe motor power isolation.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 5 — Actuators & Motor Control',
                    'team' => 'Autonomous Robotics & Embedded Systems',
                    'requires_file' => true,
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'accepted_file_types' => $commonFileTypes,
                    'downloadable_templates' => [
                        ['filename' => 'HRL_Motor_Control_L298N_HBridge_Code.ino', 'title' => 'Motor Control Starter Code (INO)', 'size' => '2 KB'],
                        ['filename' => 'HRL_Actuator_and_Motor_Driver_Worksheet.docx', 'title' => 'Actuator & Motor Driver Worksheet (DOCX)', 'size' => '2 KB'],
                        ['filename' => 'HRL_Greenhouse_Robot_Project_Dossier_and_README.pdf', 'title' => 'Project Dossier & Safety Charter (PDF)', 'size' => '10 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'Electronics Tutorials: H-Bridge Motor Control', 'url' => 'https://www.electronics-tutorials.ws/blog/h-bridge.html', 'type' => 'Electronics Tutorial'],
                        ['title' => 'Arduino: Secrets of Arduino PWM', 'url' => 'https://docs.arduino.cc/learn/microcontrollers/analog-output/', 'type' => 'Guide'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 06 — Robot Architecture and Basic Navigation
            // =========================================================================
            [
                'id' => 'task_robot_06',
                'internship_id' => $internshipId,
                'task_number' => 6,
                'title' => 'Robot Architecture and Basic Navigation',
                'short_description' => 'Deconstruct mobile robot physical architecture (chassis, wheels, castor, wheelbase), analyze differential drive kinematics, design a 10m x 8m greenhouse coordinate grid map, and plan a safe patrol trajectory.',
                'background_context' => "Robots move through physical geometry and spatial reference frames.\n\nSupervisor Guidance from Er. Bibek Thapa:\n'In Assignment 6, you transition into spatial mobile robotics. You will detail the mechanical layout of the AGMR-1 rover (wheel diameter 65mm, wheelbase 150mm, differential drive with passive rear castor). You will map out a 10m x 8m agricultural greenhouse layout with crop rows and turning bays, and compute a waypoint patrol trajectory that systematically covers each crop bed without colliding with plant trellises.'",
                'instructions' => "### Objective
Analyze mobile robot physical chassis geometry, derive differential drive kinematic parameters, construct a 10m x 8m greenhouse environment coordinate map, and design an autonomous waypoint patrol navigation path.

### Step-by-Step Instructions
1. **Define Robot Physical Geometry & Kinematics**:
   - Drive Type: 2-Wheel Differential Drive with rear passive omnidirectional castor wheel.
   - Wheel Dimensions: Diameter d = 65 mm, Circumference C = pi * d ≈ 204.2 mm.
   - Track Width (Wheelbase): W = 150 mm.
   - Kinematics: Explain how wheel speed differentials (Δv = v_R - v_L) produce angular turning velocity (ω = Δv / W).
2. **Design Greenhouse Environment Grid Map (10m x 8m)**:
   - Establish Cartesian coordinate origin [0,0] at base station charging dock.
   - Map 3 distinct crop rows: Row 1 (Tomatoes, Y = 2.0m), Row 2 (Cucumbers, Y = 4.0m), Row 3 (Peppers, Y = 6.0m).
   - Design 1.2m wide navigable aisles and clear turning bays at East (X = 9.5m) and West (X = 0.5m).
3. **Plan Serpentine Waypoint Navigation Trajectory**:
   - Define ordered waypoint sequence from Start Dock [0,0] -> Row 1 Entry -> Traverse Row 1 -> Turn -> Row 2 Entry -> Traverse Row 2 -> Return to Dock.
4. **Analyze Movement Constraints & Safety Buffers**:
   - Calculate wheel rotations required to traverse an 8-meter row (8000 mm / 204.2 mm ≈ 39.2 rotations).
   - Specify minimum 20 cm safety buffer from raised planting beds.

### Deliverables
- Robot Physical Architecture & Kinematics Document (DOCX or PDF)
- 10m x 8m Greenhouse Environment Coordinate Map (PNG, PDF, or embedded)
- Serpentine Patrol Waypoint Trajectory Table
- Navigation Planning & Movement Constraints Rationale Memo (DOCX or PDF)

### Accepted Formats
PDF, DOCX, PNG, JPG, supported simulator links.

### Acceptance Criteria
- Clear specification of robot chassis dimensions, wheel circumference, and track width.
- Fully dimensioned 10m x 8m greenhouse coordinate map with crop rows and turning bays.
- Logical ordered waypoint list covering all crop rows with safe clearance buffers.
- Correct kinematic derivation connecting wheel RPM to linear travel distance.",
                'estimated_hours' => '8-10 hours',
                'submission_type' => 'document',
                'deliverables' => [
                    'Robot Architecture & Kinematics Document in DOCX or PDF',
                    'Greenhouse Environment Coordinate Map in PNG or PDF',
                    'Patrol Waypoint Trajectory Table in DOCX or XLSX',
                    'Navigation Planning Rationale Memo in DOCX or PDF',
                ],
                'rubric' => [
                    ['criterion' => 'Mechanical Architecture & Kinematics', 'title' => 'Mechanical Architecture & Kinematics', 'points' => 30, 'maxScore' => 30, 'description' => 'Precision of chassis dimensions, differential drive kinematics, and wheel rotation math.'],
                    ['criterion' => 'Greenhouse Grid Map & Spatial Layout', 'title' => 'Greenhouse Grid Map & Spatial Layout', 'points' => 25, 'maxScore' => 25, 'description' => 'Quality and dimensional clarity of the 10m x 8m greenhouse coordinate map.'],
                    ['criterion' => 'Waypoint Trajectory & Coverage Planning', 'title' => 'Waypoint Trajectory & Coverage Planning', 'points' => 25, 'maxScore' => 25, 'description' => 'Logic, efficiency, and completeness of the row-by-row serpentine patrol route.'],
                    ['criterion' => 'Safety Buffers & Operational Constraints', 'title' => 'Safety Buffers & Operational Constraints', 'points' => 20, 'maxScore' => 20, 'description' => 'Appropriateness of clearance buffers, turning bays, and collision mitigation margins.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 6 — Architecture & Navigation',
                    'team' => 'Autonomous Robotics & Embedded Systems',
                    'requires_file' => true,
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'accepted_file_types' => $commonFileTypes,
                    'downloadable_templates' => [
                        ['filename' => 'HRL_Greenhouse_Navigation_Map_and_Architecture_Template.docx', 'title' => 'Navigation Map & Architecture Template (DOCX)', 'size' => '2 KB'],
                        ['filename' => 'HRL_Greenhouse_Robot_Project_Dossier_and_README.pdf', 'title' => 'Project Dossier & Safety Charter (PDF)', 'size' => '10 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'MIT OpenCourseWare: Introduction to Mobile Robotics', 'url' => 'https://ocw.mit.edu/courses/electrical-engineering-and-computer-science/', 'type' => 'Course Materials'],
                        ['title' => 'ROS.org: Differential Drive Mobile Robot Concepts', 'url' => 'https://wiki.ros.org/diff_drive_controller', 'type' => 'Technical Reference'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 07 — Obstacle Detection and Autonomous Decision-Making
            // =========================================================================
            [
                'id' => 'task_robot_07',
                'internship_id' => $internshipId,
                'task_number' => 7,
                'title' => 'Obstacle Detection and Autonomous Decision-Making',
                'short_description' => 'Interface the HC-SR04 ultrasonic sensor, calculate time-of-flight distance, implement a finite state machine for autonomous collision avoidance, simulate reactive turning behaviors, and document test scenarios.',
                'background_context' => "Autonomous intelligence begins with reactive sensory-motor loops.\n\nSupervisor Guidance from Er. Bibek Thapa:\n'A robot that cannot detect obstacles will crash within minutes. In Assignment 7, you will interface an HC-SR04 ultrasonic transducer. Using the speed of sound (343 m/s), you will calculate echo pulse distance, program a finite state machine with states (STATE_FORWARD, STATE_REVERSE, STATE_AVOIDANCE_TURN), and implement reactive decision logic that executes an emergency stop and turn whenever an obstacle appears within 20 cm.'",
                'instructions' => "### Objective
Program and simulate autonomous reactive obstacle avoidance for the AGMR-1 rover using an HC-SR04 ultrasonic sensor and a robust finite state machine architecture.

### Step-by-Step Instructions
1. **Interface HC-SR04 Ultrasonic Sensor**:
   - Trigger Pin 9 (outputs 10 microsecond HIGH pulse).
   - Echo Pin 10 (measures return pulse duration using `pulseIn()`).
2. **Implement Time-of-Flight Physics Calculation**:
   - `Distance (cm) = (EchoDurationMicroseconds * 0.0343) / 2.0`.
   - Add timeout protection (25,000 microseconds = 4.2m) to prevent CPU hang.
3. **Develop Finite State Machine Architecture**:
   - `STATE_FORWARD`: Cruise forward (PWM 160) while distance > 25.0 cm.
   - `STATE_OBSTACLE_DETECTED`: Warning triggered when distance &le; 25.0 cm.
   - `STATE_REVERSE`: Emergency stop & reverse for 600ms when distance &le; 15.0 cm (audible alert on buzzer).
   - `STATE_AVOIDANCE_TURN`: Point turn right (PWM 175) for 750ms until path clears (>25cm).
4. **Test & Verify in Wokwi Simulation**:
   - Test 3 distinct scenarios: (A) Clear unobstructed path, (B) Static obstacle placed at 20 cm, (C) Sudden close-range obstacle placed at 10 cm.
5. **Document Algorithmic Limitations**:
   - Analyze sensor blind spots: acoustic beam dispersion angle (15 degrees), soft sound-absorbing materials (leaves/fabrics), and specular reflection angles.

### Deliverables
- Autonomous Obstacle Avoidance Firmware Source Code (INO, C, CPP, or TXT)
- Finite State Machine Decision Flowchart (DOCX or PDF)
- Obstacle Avoidance Simulator Test Scenarios & Results Log
- Echolocation Limitations & Sensor Blind Spots Memo (DOCX or PDF)

### Accepted Formats
INO, C, CPP, PDF, DOCX, PNG, JPG, ZIP, supported simulation links.

### Acceptance Criteria
- Clean, compilable Arduino C++ source code implementing the complete 4-state machine.
- Accurate time-of-flight distance calculation with timeout protection.
- Verified obstacle avoidance in Wokwi simulator with visible serial debug logs.
- Realistic critical analysis of ultrasonic sensor physical limitations in agricultural settings.",
                'estimated_hours' => '8-10 hours',
                'submission_type' => 'document',
                'deliverables' => [
                    'Obstacle Avoidance Firmware Source Code in INO, C, CPP, or TXT',
                    'State Machine Decision Flowchart in DOCX or PDF',
                    'Test Scenarios & Results Log in DOCX or PDF',
                    'Sensor Limitations Memo in DOCX or PDF',
                ],
                'rubric' => [
                    ['criterion' => 'Echolocation Distance Algorithm Accuracy', 'title' => 'Echolocation Distance Algorithm Accuracy', 'points' => 25, 'maxScore' => 25, 'description' => 'Precision of ultrasonic pulse timing, speed-of-sound math, and timeout handling.'],
                    ['criterion' => 'Finite State Machine Architecture & Logic', 'title' => 'Finite State Machine Architecture & Logic', 'points' => 30, 'maxScore' => 30, 'description' => 'Clarity and robustness of state transitions between forward, reverse, and turning.'],
                    ['criterion' => 'Simulator Test Execution & Responsiveness', 'title' => 'Simulator Test Execution & Responsiveness', 'points' => 25, 'maxScore' => 25, 'description' => 'Verification across obstacle scenarios (clear, warning, emergency stop) in Wokwi.'],
                    ['criterion' => 'Engineering Limitations Analysis', 'title' => 'Engineering Limitations Analysis', 'points' => 20, 'maxScore' => 20, 'description' => 'Comprehension of beam spread angles, specular reflection, and acoustic absorption.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 7 — Obstacle Detection & Autonomous Logic',
                    'team' => 'Autonomous Robotics & Embedded Systems',
                    'requires_file' => true,
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'accepted_file_types' => $commonFileTypes,
                    'downloadable_templates' => [
                        ['filename' => 'HRL_Autonomous_Obstacle_Avoidance_Logic_Code.ino', 'title' => 'Obstacle Avoidance Logic Code (INO)', 'size' => '3 KB'],
                        ['filename' => 'HRL_Obstacle_Detection_Decision_Flowchart.docx', 'title' => 'Decision Flowchart Template (DOCX)', 'size' => '2 KB'],
                        ['filename' => 'HRL_Greenhouse_Robot_Project_Dossier_and_README.pdf', 'title' => 'Project Dossier & Safety Charter (PDF)', 'size' => '10 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'Arduino: Ping Ultrasonic Range Finder Tutorial', 'url' => 'https://docs.arduino.cc/built-in-examples/sensors/Ping/', 'type' => 'Official Tutorial'],
                        ['title' => 'Wokwi: Simulating HC-SR04 Distance Sensors', 'url' => 'https://docs.wokwi.com/parts/wokwi-hc-sr04', 'type' => 'Simulator Guide'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 08 — Telemetry, Data Logging and System Monitoring
            // =========================================================================
            [
                'id' => 'task_robot_08',
                'internship_id' => $internshipId,
                'task_number' => 8,
                'title' => 'Telemetry, Data Logging and System Monitoring',
                'short_description' => 'Structure real-time serial telemetry streams, log robot mission data in CSV format (timestamp, state, distance, temp, humidity, light, battery voltage), and build a spreadsheet monitoring dashboard.',
                'background_context' => "Robotics engineers monitor physical machines remotely through structured telemetry streams.\n\nSupervisor Guidance from Er. Bibek Thapa:\n'When your robot is operating deep inside a greenhouse tunnel, you need diagnostic visibility. In Assignment 8, you will format the AGMR-1 serial output into standardized Comma-Separated Values (CSV). You will stream mission timestamps, operational states, ultrasonic distance, temperature, humidity, ambient light, and simulated battery voltage. Then, you will import this telemetry into a spreadsheet dashboard to visualize robot health and detect anomalies.'",
                'instructions' => "### Objective
Design and implement a structured serial UART telemetry protocol for the AGMR-1 rover, log multi-sensor mission records in CSV format, construct a visual monitoring dashboard in a spreadsheet, and interpret mission diagnostics.

### Step-by-Step Instructions
1. **Design Telemetry Data Packet Schema**:
   - Field 1: `timestamp_ms` (Microcontroller uptime in milliseconds).
   - Field 2: `mission_time_sec` (Calculated mission seconds).
   - Field 3: `robot_state` (STATE_FORWARD, STATE_AVOIDANCE_TURN, STATE_REVERSE).
   - Field 4: `obstacle_distance_cm` (HC-SR04 reading).
   - Field 5: `temp_c` (DHT22 temperature).
   - Field 6: `humidity_pct` (DHT22 humidity).
   - Field 7: `light_lux` (Estimated ambient light).
   - Field 8: `battery_voltage_v` (Simulated battery level, nominal 7.4V).
   - Field 9: `motor_left_pwm` & `motor_right_pwm`.
   - Field 10: `diagnostic_flag` (NOMINAL, OBSTACLE_AVOIDANCE, HEAT_ALERT).
2. **Implement Telemetry Transmission Routine**:
   - Write an efficient, non-blocking serial print routine executing at 1.0 Hz cadence.
3. **Capture and Log 10+ Seconds of Mission Telemetry (CSV/XLSX)**:
   - Capture mission data from simulation into a CSV log file.
4. **Build System Monitoring Dashboard (XLSX)**:
   - Import telemetry into spreadsheet, construct dual-axis line charts showing Temperature vs Humidity, and track Obstacle Distance vs Robot State over time.
5. **Author Diagnostic Interpretation Memo**:
   - Analyze mission timeline, identify obstacle evasion events, and evaluate battery discharge trends.

### Deliverables
- Robot Mission Telemetry Log (CSV & XLSX)
- Telemetry Transmission Firmware Routine (INO, C, CPP, or TXT)
- Spreadsheet Monitoring Dashboard with Charts (XLSX)
- Telemetry Interpretation & Diagnostic Memo (DOCX or PDF)

### Accepted Formats
CSV, XLSX, INO, C, CPP, PDF, PNG, JPG, ZIP.

### Acceptance Criteria
- Standardized, comma-separated telemetry schema with uniform column headers.
- Accurate non-blocking serial output synchronization at 1 Hz.
- Functional spreadsheet dashboard featuring clear visual multi-parameter time-series charts.
- Objective engineering interpretation of robot states and environmental trends.",
                'estimated_hours' => '8-10 hours',
                'submission_type' => 'spreadsheet',
                'deliverables' => [
                    'Robot Mission Telemetry Log in CSV or XLSX',
                    'Telemetry Firmware Routine in INO, C, CPP, or TXT',
                    'Spreadsheet Monitoring Dashboard in XLSX',
                    'Telemetry Diagnostic Memo in DOCX or PDF',
                ],
                'rubric' => [
                    ['criterion' => 'Telemetry Schema Design & Standardization', 'title' => 'Telemetry Schema Design & Standardization', 'points' => 25, 'maxScore' => 25, 'description' => 'Completeness, logical ordering, and unit precision of the telemetry packet schema.'],
                    ['criterion' => 'Firmware Telemetry Transmission Efficiency', 'title' => 'Firmware Telemetry Transmission Efficiency', 'points' => 25, 'maxScore' => 25, 'description' => 'Non-blocking serial transmission cadence and clean string formatting.'],
                    ['criterion' => 'Monitoring Dashboard & Visualization Quality', 'title' => 'Monitoring Dashboard & Visualization Quality', 'points' => 30, 'maxScore' => 30, 'description' => 'Quality, axis scaling, and clarity of spreadsheet telemetry charts.'],
                    ['criterion' => 'Diagnostic Interpretation & Anomaly Detection', 'title' => 'Diagnostic Interpretation & Anomaly Detection', 'points' => 20, 'maxScore' => 20, 'description' => 'Insightfulness of mission event timeline analysis and robot state correlation.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 8 — Telemetry & System Monitoring',
                    'team' => 'Autonomous Robotics & Embedded Systems',
                    'requires_file' => true,
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'accepted_file_types' => $commonFileTypes,
                    'downloadable_templates' => [
                        ['filename' => 'HRL_Robot_Telemetry_and_Mission_Log.csv', 'title' => 'Sample Telemetry Log (CSV)', 'size' => '2 KB'],
                        ['filename' => 'HRL_Robot_Telemetry_and_Mission_Log.xlsx', 'title' => 'Sample Telemetry Log (XLSX)', 'size' => '2 KB'],
                        ['filename' => 'HRL_Greenhouse_Robot_Project_Dossier_and_README.pdf', 'title' => 'Project Dossier & Safety Charter (PDF)', 'size' => '10 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'Arduino: Serial Communication and Data Formatting', 'url' => 'https://docs.arduino.cc/language-reference/en/functions/communication/serial/', 'type' => 'Reference'],
                        ['title' => 'Data Visualization: Time-Series Charting in Spreadsheets', 'url' => 'https://support.google.com/docs/answer/190718', 'type' => 'Guide'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 09 — Integration, Testing and Troubleshooting
            // =========================================================================
            [
                'id' => 'task_robot_09',
                'internship_id' => $internshipId,
                'task_number' => 9,
                'title' => 'Integration, Testing and Troubleshooting',
                'short_description' => 'Integrate all subsystems (sensors, motors, obstacle avoidance, telemetry) into a unified firmware build, execute a comprehensive 6-scenario verification test matrix, diagnose bugs, and maintain a troubleshooting log.',
                'background_context' => "System integration is where individual components prove whether they can operate as a unified robot.\n\nSupervisor Guidance from Er. Bibek Thapa:\n'In robotics, subsystems often work independently but fail when combined: sensor noise triggers false motor stops, or motor electrical spikes corrupt sensor reads. In Assignment 9, you will integrate your sensor routines, motor drivers, obstacle avoidance state machine, and telemetry logger into a unified master firmware sketch. You will execute a 6-scenario test matrix, record bugs, and document troubleshooting fixes.'",
                'instructions' => "### Objective
Integrate all hardware and firmware subsystems of the AGMR-1 rover, execute a formal 6-scenario test verification plan, document failures and troubleshooting remediations, and compile a verified integration matrix.

### Step-by-Step Instructions
1. **Develop Master Integrated Firmware Sketch**:
   - Merge DHT22, LDR, HC-SR04, L298N motor drivers, status indicators, and CSV telemetry logging into a single cohesive, non-blocking Arduino sketch.
2. **Execute 6-Scenario Test Verification Matrix**:
   - TC-SYS-001: Power-up, boot banner, and I/O pin initialization.
   - TC-SYS-002: Environmental sensor sampling accuracy (DHT22 reading under nominal conditions).
   - TC-SYS-003: Ambient light ADC response scaling.
   - TC-SYS-004: Obstacle detection threshold response (<15cm emergency stop, reverse, and turn).
   - TC-SYS-005: Differential drive 90-degree turn calibration (PWM 175 for 750ms).
   - TC-SYS-006: Continuous 60-second CSV telemetry logging with zero dropped frames.
3. **Maintain Diagnostic Bug & Troubleshooting Log**:
   - Document at least 3 simulated engineering bugs encountered during integration (e.g. sensor polling collision, pulseIn() timeout blocking motors, PWM pin conflict) and detail the corrective engineering action taken.
4. **Update System Schematic & Architecture**:
   - Reflect any final pin or timing adjustments in an updated system diagram.

### Deliverables
- Master Integrated Firmware Source Code (INO, C, CPP, or ZIP)
- Comprehensive Integration Test Matrix (XLSX or DOCX)
- Diagnostic Bug & Troubleshooting Log
- Updated System Schematic & Integration Verification Report (DOCX or PDF)

### Accepted Formats
ZIP, INO, C, CPP, PDF, DOCX, CSV, XLSX, PNG, JPG, supported project links.

### Acceptance Criteria
- Complete master firmware integrating all subsystems without pin conflicts or blocking delays.
- Full execution of all 6 test scenarios with explicit pass/fail criteria and recorded results.
- Detailed troubleshooting log explaining at least 3 genuine engineering issues and their code fixes.
- Updated system schematic accurately matching the final pin assignments.",
                'estimated_hours' => '8-10 hours',
                'submission_type' => 'document',
                'deliverables' => [
                    'Master Integrated Firmware Source Code in INO, C, CPP, or ZIP',
                    'Integration Test Matrix in XLSX or DOCX',
                    'Bug & Troubleshooting Log in DOCX or XLSX',
                    'System Schematic & Verification Report in DOCX or PDF',
                ],
                'rubric' => [
                    ['criterion' => 'System Integration & Firmware Synthesis', 'title' => 'System Integration & Firmware Synthesis', 'points' => 30, 'maxScore' => 30, 'description' => 'Completeness and stability of unified firmware combining sensors, motors, and telemetry.'],
                    ['criterion' => 'Test Matrix Rigor & Scenario Coverage', 'title' => 'Test Matrix Rigor & Scenario Coverage', 'points' => 25, 'maxScore' => 25, 'description' => 'Systematic verification across normal operating, boundary, and obstacle failure conditions.'],
                    ['criterion' => 'Troubleshooting Analysis & Bug Diagnosis', 'title' => 'Troubleshooting Analysis & Bug Diagnosis', 'points' => 25, 'maxScore' => 25, 'description' => 'Depth of failure mode analysis, root cause diagnosis, and effective code remediations.'],
                    ['criterion' => 'Technical Documentation & Architecture Updates', 'title' => 'Technical Documentation & Architecture Updates', 'points' => 20, 'maxScore' => 20, 'description' => 'Accuracy of updated schematics, pin maps, and final verification report.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 8 — Integration & Testing',
                    'team' => 'Autonomous Robotics & Embedded Systems',
                    'requires_file' => true,
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'accepted_file_types' => $commonFileTypes,
                    'downloadable_templates' => [
                        ['filename' => 'HRL_Integration_Testing_and_Troubleshooting_Matrix.xlsx', 'title' => 'Integration Testing Matrix (XLSX)', 'size' => '2 KB'],
                        ['filename' => 'HRL_Greenhouse_Robot_Project_Dossier_and_README.pdf', 'title' => 'Project Dossier & Safety Charter (PDF)', 'size' => '10 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'IEEE: Best Practices in Embedded Systems Testing', 'url' => 'https://www.computer.org/resources/embedded-software-testing', 'type' => 'Technical Article'],
                        ['title' => 'Arduino: Debugging and Code Optimization Tips', 'url' => 'https://docs.arduino.cc/learn/programming/debugging-with-arduino/', 'type' => 'Guide'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 10 — Final Autonomous Robotics Project and Engineering Documentation
            // =========================================================================
            [
                'id' => 'task_robot_10',
                'internship_id' => $internshipId,
                'task_number' => 10,
                'title' => 'Final Autonomous Robotics Project and Engineering Documentation',
                'short_description' => 'Compile the capstone Autonomous Greenhouse Monitoring Robot engineering report (PDF), deliver a 10-slide technical design presentation (PPTX), compile the master code repository, and document personal engineering reflection.',
                'background_context' => "The culmination of your 8-week engineering development.\n\nSupervisor Guidance from Er. Bibek Thapa:\n'Congratulations on completing the engineering lifecycle of the AGMR-1 rover! You have formulated specifications, calculated circuit power, programmed embedded microcontrollers, interfaced sensors, driven motor actuators, planned greenhouse trajectories, implemented autonomous obstacle avoidance, logged telemetry, and performed integration testing. In this final capstone, you will synthesize your complete engineering portfolio into a formal Capstone Engineering Report and a 10-slide design review presentation, ready for your professional Skill Passport.'",
                'instructions' => "### Objective
Synthesize your complete 8-week engineering development into a comprehensive Autonomous Robotics Capstone Report, author a 10-slide technical boardroom presentation, package your complete source code repository, and document personal engineering reflection.

### Step-by-Step Instructions
1. **Compile the Final Engineering Capstone Report (PDF)**:
   - Executive Engineering Summary
   - Problem Definition & Operating Context
   - Functional & Non-Functional System Requirements Matrix
   - Electronics Schematics, Component Catalog & Power Budget
   - Embedded Firmware Architecture & Non-Blocking State Machine
   - Environmental Sensor Subsystem Calibration & Readings Analysis
   - Locomotion, Differential Drive Kinematics & H-Bridge Control
   - Greenhouse Environment Grid Map & Waypoint Navigation Path
   - Obstacle Detection Echolocation Math & Reactive Avoidance Results
   - Telemetry Stream Protocol, Mission Log & Monitoring Dashboard
   - Integration Test Results Matrix & Troubleshooting Log
   - Low-Voltage Electrical Safety Compliance Audit
   - Future Physical Prototype Roadmap (PCB design, 3D printing chassis, solar dock)
2. **Author Technical Design Review Slide Deck (PPTX or PDF)**:
   - 10 structured slides covering the agricultural problem, block diagram, electronics schematic, firmware structure, motor locomotion, navigation map, obstacle avoidance logic, telemetry charts, and prototype roadmap.
3. **Package Complete Source Code Repository**:
   - Complete `.ino` or `.zip` containing all verified sketches with clear headers and inline comments.
4. **Write Personal Engineering Reflection**:
   - 250-word reflection evaluating your technical growth in embedded programming, circuit design, simulation modeling, and systems engineering thinking.

### Deliverables
- Final Autonomous Robotics Engineering Report (PDF)
- Technical Design Review Presentation Slide Deck (PPTX or PDF)
- Complete Integrated Source Code Archive (ZIP or INO)
- Personal Engineering Reflection Statement (DOCX or PDF)

### Accepted Formats
PDF, DOCX, PPTX, INO, C, CPP, ZIP, PNG, JPG, MP4 where supported, and external links.

### Acceptance Criteria
- Seamless, rigorous synthesis of all 9 preceding assignments into a professional engineering report.
- Comprehensive technical presentation slide deck suitable for an engineering design review.
- Clean, fully commented, compilable source code repository.
- Thoughtful personal reflection detailing technical milestones and embedded systems competencies.",
                'estimated_hours' => '8-10 hours',
                'submission_type' => 'document',
                'deliverables' => [
                    'Final Autonomous Robotics Engineering Report in PDF',
                    'Technical Design Review Presentation in PPTX or PDF',
                    'Complete Source Code Repository in ZIP or INO',
                    'Personal Engineering Reflection Statement in DOCX or PDF',
                ],
                'rubric' => [
                    ['criterion' => 'Engineering Synthesis & Systems Completeness', 'title' => 'Engineering Synthesis & Systems Completeness', 'points' => 30, 'maxScore' => 30, 'description' => 'Completeness and technical depth across requirements, electronics, firmware, locomotion, and telemetry.'],
                    ['criterion' => 'Code Quality & Firmware Robustness', 'title' => 'Code Quality & Firmware Robustness', 'points' => 25, 'maxScore' => 25, 'description' => 'Architecture, readability, non-blocking execution, and inline commenting of master firmware.'],
                    ['criterion' => 'Testing Verification & Diagnostic Rigor', 'title' => 'Testing Verification & Diagnostic Rigor', 'points' => 25, 'maxScore' => 25, 'description' => 'Thoroughness of simulation test results, telemetry charts, and troubleshooting diagnostics.'],
                    ['criterion' => 'Executive Presentation & Reflective Evaluation', 'title' => 'Executive Presentation & Reflective Evaluation', 'points' => 20, 'maxScore' => 20, 'description' => 'Quality of 10-slide presentation deck and depth of personal engineering reflection.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 8 — Capstone Engineering Project',
                    'team' => 'Autonomous Robotics & Embedded Systems',
                    'requires_file' => true,
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'accepted_file_types' => $commonFileTypes,
                    'downloadable_templates' => [
                        ['filename' => 'HRL_Final_Autonomous_Robotics_Engineering_Report_Template.docx', 'title' => 'Final Engineering Report Template (DOCX)', 'size' => '3 KB'],
                        ['filename' => 'HRL_Executive_Robotics_Presentation_Template.pptx', 'title' => 'Executive Presentation Template (PPTX)', 'size' => '3 KB'],
                        ['filename' => 'HRL_Greenhouse_Robot_Project_Dossier_and_README.pdf', 'title' => 'Project Dossier & Safety Charter (PDF)', 'size' => '10 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'IEEE: Writing Professional Engineering Reports', 'url' => 'https://www.ieee.org/publications/authors/author-templates.html', 'type' => 'Documentation'],
                        ['title' => 'Robotics: Future of Autonomous Precision Agriculture', 'url' => 'https://www.sciencedirect.com/topics/agricultural-and-biological-sciences/agricultural-robots', 'type' => 'Review Article'],
                    ],
                ],
            ],
        ];
    }
}
