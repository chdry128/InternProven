<?php

namespace Database\Seeders;

use App\Models\Enrollment;
use App\Models\Internship;
use App\Models\Submission;
use App\Models\Task;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CybersecurityCurriculumSeeder extends Seeder
{
    /**
     * Run the database seeds to install the complete 10-assignment Cybersecurity Fundamentals Curriculum.
     */
    public function run(): void
    {
        DB::transaction(function () {
            // 1. Locate and update the Cybersecurity Fundamentals Internship
            $internship = Internship::where('id', 'int_cyber_02')
                ->orWhere('slug', 'cybersecurity-fundamentals')
                ->firstOrFail();

            $internship->update([
                'title' => 'Cybersecurity Fundamentals Internship',
                'slug' => 'cybersecurity-fundamentals',
                'discipline' => 'Cybersecurity & Information Security',
                'level' => 'Intermediate',
                'estimated_duration' => '8 weeks',
                'weekly_effort' => '8–10 hours per week',
                'total_tasks' => 10,
                'featured' => true,
                'recommended' => true,
                'instructor_name' => 'Aakash Shrestha',
                'instructor_title' => 'Information Security Lead & Senior Security Analyst',
                'instructor_organization' => 'Himalayan Digital Services & Pathway Cybersecurity Practice',
                'description' => 'A rigorous 8-week virtual cybersecurity consulting and operations simulation where you join Himalayan Digital Services Pvt. Ltd. as a Junior Cybersecurity Analyst Intern. Guided by senior security supervisors, you will build an enterprise security asset inventory, conduct qualitative risk assessments using a 5x5 threat matrix, audit Linux server security and configure system hardening controls, analyze network packet captures in Wireshark to detect plaintext exposures and scan anomalies, execute an authorized vulnerability assessment against a local training target (OWASP Juice Shop), investigate top OWASP web application vulnerabilities, formulate prioritized remediation plans separating quick wins from structural upgrades, investigate a simulated phishing credential compromise, author a CIS Controls defensive security roadmap, and deliver a comprehensive boardroom-grade Cybersecurity Assessment Dossier.',
                'learning_outcomes' => [
                    'Catalog enterprise IT assets, evaluate data sensitivity, and establish structured security asset inventories',
                    'Execute qualitative threat and risk assessments utilizing a 5x5 Likelihood vs. Impact scoring methodology',
                    'Inspect Linux operating system security configurations, enforce SSH key authentication, and verify UFW firewall rules',
                    'Analyze network traffic captures (PCAPs) in Wireshark to inspect DNS, identify plaintext credential transmissions, and detect port probes',
                    'Conduct authorized, scope-bounded vulnerability assessments against local training applications following strict Rules of Engagement',
                    'Investigate OWASP Top 10 web application vulnerabilities (Broken Access Control, SQL Injection, XSS, Security Misconfigurations)',
                    'Formulate phased security remediation plans categorizing interventions into immediate quick wins and architectural upgrades',
                    'Execute security incident response protocols (NIST SP 800-61r2) to investigate credential compromises and data exfiltration',
                    'Design defensive security roadmaps aligned with CIS Controls v8 (Implementation Group 1) and the NIST Cybersecurity Framework',
                    'Synthesize technical security findings, risk registers, and remediation timelines into executive board-level presentations',
                ],
                'prerequisites' => [
                    'Basic computer literacy and foundational understanding of operating systems (Windows, Linux, or macOS)',
                    'Interest in computer networking, security defense principles, and information security ethics',
                    'A personal computer capable of viewing packet captures, inspecting log transcripts, and editing spreadsheet models',
                ],
            ]);

            // 2. Define the exact 10 curriculum milestones
            $curriculum = $this->getCurriculumData($internship->id);
            $newCurriculumIds = array_column($curriculum, 'id');

            foreach ($curriculum as $taskData) {
                Task::updateOrCreate(
                    ['id' => $taskData['id']],
                    $taskData
                );
            }

            // Clean up obsolete tasks (e.g. task_cs_02 .. task_cs_24) with no submissions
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

            // 4. Update progress calculations for enrolled students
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
     * Complete curriculum data for all 10 assignments for Himalayan Digital Services.
     */
    private function getCurriculumData(string $internshipId): array
    {
        return [
            // =========================================================================
            // ASSIGNMENT 01 — Understand the Company and Identify Security Assets
            // =========================================================================
            [
                'id' => 'task_cyber_01',
                'internship_id' => $internshipId,
                'task_number' => 1,
                'title' => 'Understand the Company and Identify Security Assets',
                'short_description' => 'Review the Himalayan Digital Services security brief, identify critical IT assets (public web server, internal portal, customer MySQL DB, office NAS, developer staging VM), and compile a structured Security Asset Inventory.',
                'background_context' => "Welcome to Himalayan Digital Services! You have joined our security operations practice in Naxal, Kathmandu as a Junior Cybersecurity Analyst Intern.\n\nSupervisor Guidance from Aakash Shrestha (Information Security Lead):\n'Welcome to the security team! In information security, you cannot protect what you do not know you own. Your first assignment is to review our corporate security brief, identify our digital assets—including our public cloud VPS, internal staff portal, client database, and office workstations—classify their sensitivity (Confidential, Internal, Public), and produce a complete Security Asset Inventory workbook.'",
                'instructions' => "### Objective
Review the corporate security brief for Himalayan Digital Services Pvt. Ltd., understand its cloud and on-premises technology architecture, identify and classify core IT assets, and author a Security Asset Inventory Workbook.

### Supervisor Guidance
*\"Asset inventory is Control #1 of the CIS Critical Security Controls for a reason. If a rogue machine is connected to the office network or an unmanaged cloud server is left running, attackers will find it before you do. Record IP addresses, custodians, data sensitivity, and current defense controls for every asset.\"* — **Aakash Shrestha, Information Security Lead**

### Why This Work Matters
Defensive cybersecurity begins with asset visibility. Comprehensive asset mapping prevents shadow IT, ensures vulnerability scanners cover all critical endpoints, and establishes clear ownership for incident response.

### Step-by-Step Instructions
1. **Download Briefing & Asset Inventory Template**:
   - Download *Himalayan_Digital_Company_Security_Brief.pdf*, *HDS_Cybersecurity_Lab_Setup_and_README.pdf*, and *HDS_Security_Asset_Inventory_Template.xlsx*.
2. **Review Organizational Infrastructure**:
   - Note the three operational environments: Public Web Server (VPS), Internal Staff Portal (192.168.10.15), and Office LAN / Client Database (192.168.10.20).
3. **Populate the Security Asset Inventory**:
   - For each asset, record: Asset ID, Asset Name, Category (Server, Network, Storage, Data, Workstation), IP/Hostname, Custodian/Owner, Data Sensitivity (Confidential, Internal, Public), Business Criticality (Critical, High, Medium, Low), and Existing Security Controls.
4. **Identify Initial Security Concerns**:
   - Flag observable deficits such as unencrypted HTTP on the internal portal and lack of MFA.
5. **Author Company Security Overview**:
   - Compile a 2-3 page executive summary outlining the organizational context, asset criticality, and security posture gaps.

### Deliverables
- Completed Security Asset Inventory Workbook (`XLSX`).
- Company Security Overview & Initial Concerns Summary (`PDF` or `DOCX`).

### Acceptance Criteria
- Complete identification of all primary hardware, virtual server, database, and data assets.
- Accurate assignment of data sensitivity ratings and business criticality levels.
- Explicit identification of initial security concerns and architectural attack surfaces.
- Professional documentation with clear technical reasoning.",
                'estimated_hours' => '6-8 hours',
                'submission_type' => 'spreadsheet',
                'deliverables' => [
                    'Security Asset Inventory Workbook in XLSX',
                    'Company Security Overview & Initial Concerns Summary in PDF or DOCX',
                ],
                'rubric' => [
                    ['criterion' => 'Asset Discovery & Scope Completeness', 'title' => 'Asset Discovery & Scope Completeness', 'points' => 25, 'maxScore' => 25, 'description' => 'Thoroughness in identifying servers, databases, network hardware, workstations, and client repositories.'],
                    ['criterion' => 'Sensitivity & Criticality Classification', 'title' => 'Sensitivity & Criticality Classification', 'points' => 30, 'maxScore' => 30, 'description' => 'Accuracy and business justification in classifying data sensitivity (PII/Confidential) and criticality ratings.'],
                    ['criterion' => 'Security Threat Awareness & Attack Surfaces', 'title' => 'Security Threat Awareness & Attack Surfaces', 'points' => 25, 'maxScore' => 25, 'description' => 'Insightful identification of architectural vulnerabilities, unencrypted services, and exposure points.'],
                    ['criterion' => 'Documentation Quality & Presentation', 'title' => 'Documentation Quality & Presentation', 'points' => 20, 'maxScore' => 20, 'description' => 'Clean tabular layout, structured formatting, and professional cybersecurity communication.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 1 — Asset Identification',
                    'team' => 'Cybersecurity & Information Security',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => false,
                    'accepted_file_types' => ['.xlsx', '.csv', '.pdf', '.docx'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'Himalayan_Digital_Company_Security_Brief.pdf', 'title' => 'Company Security Brief (PDF)', 'size' => '9 KB'],
                        ['filename' => 'HDS_Cybersecurity_Lab_Setup_and_README.pdf', 'title' => 'Lab Setup & README Guide (PDF)', 'size' => '5 KB'],
                        ['filename' => 'HDS_Security_Asset_Inventory_Template.xlsx', 'title' => 'Security Asset Inventory Template (XLSX)', 'size' => '2 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'Center for Internet Security (CIS): CIS Control 01 - Inventory of Enterprise Assets', 'url' => 'https://www.cisecurity.org/controls/inventory-and-control-of-enterprise-assets', 'type' => 'Security Standard'],
                        ['title' => 'NIST Computer Security Resource Center: Asset Identification & Management', 'url' => 'https://csrc.nist.gov/projects/hardware-security/asset-identification', 'type' => 'NIST Reference'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 02 — Perform Basic Security Risk Assessment
            // =========================================================================
            [
                'id' => 'task_cyber_02',
                'internship_id' => $internshipId,
                'task_number' => 2,
                'title' => 'Perform Basic Security Risk Assessment',
                'short_description' => 'Evaluate identified assets against potential threat scenarios, calculate risk scores using a 5x5 Likelihood vs. Impact qualitative matrix, and compile a prioritized Security Risk Register.',
                'background_context' => "Security teams have finite budgets and time. We must prioritize defensive controls based on evidence-based risk assessment.\n\nSupervisor Guidance from Aakash Shrestha:\n'Analyze the digital assets you documented in Task 1 for Himalayan Digital Services. Consider realistic threat scenarios for a tech firm in Kathmandu: rogue Wi-Fi sniffing on our unencrypted internal portal, credential phishing against client service staff, SQL injection targeting our customer database, and ransomware targeting our unsegmented NAS backup. Use our standard 5x5 Likelihood x Impact scoring methodology to build a prioritized Security Risk Register.'",
                'instructions' => "### Objective
Execute a qualitative security risk assessment across Himalayan Digital Services' assets, apply a standard 5x5 Likelihood versus Impact scoring matrix, evaluate risk severities, and author a prioritized Security Risk Register.

### Supervisor Guidance
*\"Risk is the intersection of a threat exploiting a vulnerability to cause business impact. A critical database with no internet exposure has low likelihood; a public portal with a known SQL injection has high likelihood and catastrophic impact. Use math, logic, and commercial reality to score each risk.\"* — **Aakash Shrestha, Information Security Lead**

### Step-by-Step Instructions
1. **Download Risk Register Template**:
   - Download *HDS_Security_Risk_Register_Template.xlsx*.
2. **Apply 5x5 Qualitative Risk Methodology**:
   - **Likelihood (1–5)**: 1 (Rare), 2 (Unlikely), 3 (Possible), 4 (Likely), 5 (Almost Certain).
   - **Impact (1–5)**: 1 (Insignificant), 2 (Minor), 3 (Moderate), 4 (Major), 5 (Catastrophic).
   - **Risk Score**: `Likelihood x Impact` (Scores 15–25 = High/Critical; 8–14 = Medium; 1–7 = Low).
3. **Formulate Threat Scenarios for Core Assets**:
   - Plaintext credential eavesdropping on internal portal (Port 80 HTTP).
   - Staff credential theft via deceptive phishing email and lack of MFA.
   - Unauthorized customer database extraction via SQL injection.
   - Ransomware encryption of office NAS shared backups.
   - Public web server defacement via unpatched web software.
4. **Define Mitigation Controls & Residual Risk**:
   - Propose specific, realistic technical safeguards for each scenario and compute post-mitigation residual risk.
5. **Author Risk Assessment Summary**:
   - Write a 2-3 page executive summary outlining the top 3 organizational risks and recommended priorities.

### Deliverables
- Completed Security Risk Register (`XLSX`).
- Threat & Risk Assessment Summary Report (`PDF` or `DOCX`).

### Acceptance Criteria
- Systematic risk scoring across at least 6 distinct operational threat scenarios.
- Correct mathematical calculation of risk scores and severity classifications.
- Logical proposed mitigations and realistic residual risk evaluations.
- Professional report tailored for executive decision-makers.",
                'estimated_hours' => '6-8 hours',
                'submission_type' => 'spreadsheet',
                'deliverables' => [
                    'Security Risk Register in XLSX',
                    'Threat and Risk Assessment Summary Report in PDF or DOCX',
                ],
                'rubric' => [
                    ['criterion' => 'Threat & Vulnerability Identification', 'title' => 'Threat & Vulnerability Identification', 'points' => 30, 'maxScore' => 30, 'description' => 'Realism and technical precision in mapping threats and vulnerabilities to specific organizational assets.'],
                    ['criterion' => 'Qualitative Risk Scoring & 5x5 Matrix', 'title' => 'Qualitative Risk Scoring & 5x5 Matrix', 'points' => 30, 'maxScore' => 30, 'description' => 'Accurate application of the 5x5 matrix, logical likelihood/impact ratings, and mathematical scoring.'],
                    ['criterion' => 'Risk Prioritization & Severity Grading', 'title' => 'Risk Prioritization & Severity Grading', 'points' => 20, 'maxScore' => 20, 'description' => 'Effective ranking of threats from critical to low with clear business impact justifications.'],
                    ['criterion' => 'Mitigation Feasibility & Report Polish', 'title' => 'Mitigation Feasibility & Report Polish', 'points' => 20, 'maxScore' => 20, 'description' => 'Practicality of recommended defensive controls, clear residual risk scoring, and professional writing.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 2 — Risk Assessment',
                    'team' => 'Cybersecurity & Information Security',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => false,
                    'accepted_file_types' => ['.xlsx', '.csv', '.pdf', '.docx'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'HDS_Security_Risk_Register_Template.xlsx', 'title' => 'Security Risk Register Template (XLSX)', 'size' => '2 KB'],
                        ['filename' => 'Himalayan_Digital_Company_Security_Brief.pdf', 'title' => 'Company Security Brief (PDF)', 'size' => '9 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'NIST Special Publication 800-30: Guide for Conducting Risk Assessments', 'url' => 'https://csrc.nist.gov/publications/detail/sp/800-30/rev-1/final', 'type' => 'NIST Standard'],
                        ['title' => 'CISA: Cyber Risk Assessment Methodology & Fundamentals', 'url' => 'https://www.cisa.gov/resources-tools/services/cyber-resilience-review-crr', 'type' => 'CISA Guide'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 03 — Linux Security Fundamentals and System Hardening
            // =========================================================================
            [
                'id' => 'task_cyber_03',
                'internship_id' => $internshipId,
                'task_number' => 3,
                'title' => 'Linux Security Fundamentals and System Hardening',
                'short_description' => 'Audit an authorized Linux environment (user accounts, UID 0 verification, shadow file policies, SSH daemon hardening, world-writable file permissions, and UFW firewall rules) and build a System Hardening Checklist.',
                'background_context' => "Linux systems power our public servers and developer environments. Default out-of-the-box configurations leave dangerous attack surfaces exposed.\n\nSupervisor Guidance from Aakash Shrestha:\n'Inspect our Linux server staging configuration for Himalayan Digital Services. Audit /etc/passwd for rogue UID 0 accounts, check password expiration parameters in /etc/login.defs, evaluate SSH settings for root login and password authentication, search for world-writable cron scripts, and examine UFW firewall status. Formulate an evidence-based System Hardening Checklist with verified bash commands.'",
                'instructions' => "### Objective
Perform an operating system security inspection on a Linux server environment (local virtual machine, WSL, or supplied command evidence transcript), detect insecure misconfigurations, and compile a System Hardening Checklist.

### Supervisor Guidance
*\"Server hardening is about minimizing the attack surface. Every unnecessary listening port, every world-writable file in /etc, and allowing SSH root login with passwords gives attackers an open door. Inspect the system systematically and document every command used.\"* — **Aakash Shrestha, Information Security Lead**

### Step-by-Step Instructions
1. **Download Hardening Checklist Template**:
   - Download *HDS_Linux_Security_Inspection_and_Hardening_Checklist.xlsx* and *HDS_Cybersecurity_Lab_Setup_and_README.pdf*.
2. **Execute Linux Audit Inspections (Local VM, WSL, or Evidence Log)**:
   - **User Accounts**: Run `cat /etc/passwd | awk -F: '$3 == 0 {print $1}'` to verify only `root` has UID 0. Identify dormant test users (`guest`, `temp_dev`).
   - **Password Policy**: Audit `/etc/login.defs` for `PASS_MAX_DAYS` and minimum password lengths.
   - **SSH Daemon Configuration**: Inspect `/etc/ssh/sshd_config` for `PermitRootLogin` and `PasswordAuthentication`.
   - **File Permissions**: Scan for dangerous world-writable files using `find /etc -perm -o+w`.
   - **Firewall Status**: Verify Uncomplicated Firewall state using `sudo ufw status verbose`.
   - **Listening Services**: Identify open network sockets using `ss -tulwn`.
   - **Package Updates**: Review pending security patches with `apt list --upgradable`.
3. **Formulate Hardening Recommendations**:
   - Provide concrete bash commands to remediate each identified vulnerability.
4. **Compile Assessment Report & Evidence**:
   - Author a 3-page report documenting audit findings, command outputs, and the completed checklist.

### Deliverables
- Linux Security Assessment Report (`PDF` or `DOCX`).
- Command Evidence & System Inspection Output Log (`TXT` or `PDF`).
- Completed Linux System Hardening Checklist (`XLSX`).

### Acceptance Criteria
- Thorough inspection across user accounts, SSH, file permissions, firewall, and running services.
- Correct identification of misconfigurations (e.g. world-writable cron scripts, disabled firewall).
- Actionable, syntactically correct Linux hardening commands.
- Clear technical documentation and verified command outputs.",
                'estimated_hours' => '8-10 hours',
                'submission_type' => 'document',
                'deliverables' => [
                    'Linux Security Assessment Report in PDF or DOCX',
                    'Command Evidence & System Inspection Output Log in TXT or PDF',
                    'Linux System Hardening Checklist in XLSX',
                ],
                'rubric' => [
                    ['criterion' => 'System Inspection Rigor & Command Execution', 'title' => 'System Inspection Rigor & Command Execution', 'points' => 30, 'maxScore' => 30, 'description' => 'Systematic verification of user accounts, shadow policies, file permissions, and open network sockets.'],
                    ['criterion' => 'Identification of Insecure Misconfigurations', 'title' => 'Identification of Insecure Misconfigurations', 'points' => 30, 'maxScore' => 30, 'description' => 'Precision in isolating SSH root login risks, disabled UFW firewall, and world-writable files.'],
                    ['criterion' => 'Hardening Countermeasure Formulations', 'title' => 'Hardening Countermeasure Formulations', 'points' => 25, 'maxScore' => 25, 'description' => 'Technical validity, syntax correctness, and security effectiveness of proposed bash hardening commands.'],
                    ['criterion' => 'Technical Documentation & Evidence Verification', 'title' => 'Technical Documentation & Evidence Verification', 'points' => 15, 'maxScore' => 15, 'description' => 'Clarity of command output logs, professional formatting, and structured checklist presentation.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 2–3 — Linux Security & Hardening',
                    'team' => 'Cybersecurity & Information Security',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => false,
                    'accepted_file_types' => ['.pdf', '.docx', '.xlsx', '.txt'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'HDS_Linux_Security_Inspection_and_Hardening_Checklist.xlsx', 'title' => 'Linux Hardening Checklist (XLSX)', 'size' => '2 KB'],
                        ['filename' => 'HDS_Cybersecurity_Lab_Setup_and_README.pdf', 'title' => 'Lab Setup & README Guide (PDF)', 'size' => '5 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'Center for Internet Security (CIS): CIS Ubuntu Linux Benchmark Guidelines', 'url' => 'https://www.cisecurity.org/benchmark/ubuntu_linux', 'type' => 'Security Benchmark'],
                        ['title' => 'Debian / Ubuntu Official Security Hardening Manual', 'url' => 'https://www.debian.org/doc/manuals/securing-debian-manual/', 'type' => 'System Manual'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 04 — Network Fundamentals and Traffic Analysis
            // =========================================================================
            [
                'id' => 'task_cyber_04',
                'internship_id' => $internshipId,
                'task_number' => 4,
                'title' => 'Network Fundamentals and Traffic Analysis',
                'short_description' => 'Analyze packet capture files (PCAP) in Wireshark, inspect TCP/UDP protocol handshakes, DNS resolutions, identify unencrypted HTTP plaintext credential exposures, and detect port probe anomalies.',
                'background_context' => "Packets on a wire do not lie. Network traffic analysis reveals exactly what applications are transmitting across internal and external network boundaries.\n\nSupervisor Guidance from Aakash Shrestha:\n'Examine our supplied office network packet capture (HDS_Sample_Network_Traffic_Capture.pcap). Trace the DNS resolution for portal.internal.hds, inspect the TCP handshake, and observe Packet #3: an employee login over unencrypted HTTP exposing their plaintext password! Contrast that with encrypted TLS 1.3 traffic in Packet #4, and investigate the suspicious port probe in Packet #5. Document your findings in the Network Traffic Analysis Worksheet.'",
                'instructions' => "### Objective
Inspect and analyze a supplied network packet capture file (`.pcap`) and packet transcript using Wireshark (or protocol analysis tools), decode core network layers, isolate security exposures, and compile a Network Traffic Analysis Report.

### Supervisor Guidance
*\"Network analysis teaches you how the internet really works under the hood. In Wireshark, apply display filters like 'http.request.method == POST' or 'dns'. When you see an employee's username and password sitting in cleartext on Packet #3, you immediately understand why HTTPS and transport encryption are mandatory.\"* — **Aakash Shrestha, Information Security Lead**

### Step-by-Step Instructions
1. **Download Packet Capture & Analysis Worksheet**:
   - Download *HDS_Sample_Network_Traffic_Capture.pcap*, *HDS_Sample_Network_Traffic_Log.txt*, and *HDS_Network_Traffic_Analysis_Worksheet.xlsx*.
2. **Inspect Network Protocol Flow in Wireshark (or Transcript Log)**:
   - **Packet #1 (DNS)**: Decode the UDP query from 192.168.10.105 resolving `portal.internal.hds` against the local DNS gateway (192.168.10.1).
   - **Packet #2 (TCP Handshake)**: Analyze the TCP [SYN] packet initiating a connection to port 80.
   - **Packet #3 (HTTP Plaintext)**: Inspect the HTTP POST to `/login.php`. Extract the submitted credentials (`username=sita.adhikari&password=Summer2024!`) and evaluate the sniffing risk.
   - **Packet #4 (TLS 1.3 Encrypted)**: Examine the TLS Client Hello to the public server on port 443; explain why packet sniffers cannot read encrypted payloads.
   - **Packet #5 (Port Reconnaissance)**: Inspect the unsolicited TCP SYN probe from developer VM 192.168.10.50 to port 445 on workstation 192.168.10.105.
3. **Populate Network Traffic Analysis Worksheet**:
   - Complete table rows for all 5 packets documenting source/destination IPs, ports, protocols, security implications, and defense controls.
4. **Author Traffic Analysis Report**:
   - Author a 3-page report with annotated screenshots explaining the findings and network segmentation recommendations.

### Deliverables
- Network Traffic Analysis Report in `PDF` or `DOCX`.
- Completed Protocol Identification Worksheet in `XLSX`.
- Annotated Packet Highlights / Screenshots in `PDF` or `PNG`.

### Acceptance Criteria
- Accurate technical breakdown of DNS, TCP, HTTP, and TLS protocol layers.
- Clear identification and documentation of the plaintext credential interception vulnerability.
- Insightful analysis of the internal port reconnaissance probe.
- Actionable network defense recommendations (TLS enforcement, VLAN segmentation).",
                'estimated_hours' => '8-10 hours',
                'submission_type' => 'document',
                'deliverables' => [
                    'Network Traffic Analysis Report in PDF or DOCX',
                    'Protocol Identification Worksheet in XLSX',
                    'Annotated Packet Highlights in PDF or PNG',
                ],
                'rubric' => [
                    ['criterion' => 'Protocol Breakdown & Traffic Inspection', 'title' => 'Protocol Breakdown & Traffic Inspection', 'points' => 30, 'maxScore' => 30, 'description' => 'Precision in identifying IP addressing, TCP handshakes, DNS queries, and transport mechanisms.'],
                    ['criterion' => 'Plaintext Credential Exposure Detection', 'title' => 'Plaintext Credential Exposure Detection', 'points' => 30, 'maxScore' => 30, 'description' => 'Thorough analysis of Packet #3 cleartext HTTP credentials and practical eavesdropping risks.'],
                    ['criterion' => 'Network Anomaly & Reconnaissance Isolation', 'title' => 'Network Anomaly & Reconnaissance Isolation', 'points' => 20, 'maxScore' => 20, 'description' => 'Accurate evaluation of the Packet #5 port probe, lateral movement risks, and VLAN recommendations.'],
                    ['criterion' => 'Technical Network Reporting & Visuals', 'title' => 'Technical Network Reporting & Visuals', 'points' => 20, 'maxScore' => 20, 'description' => 'High quality annotated Wireshark captures, professional formatting, and clear technical writing.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 3–4 — Network & Traffic Analysis',
                    'team' => 'Cybersecurity & Information Security',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => false,
                    'accepted_file_types' => ['.pdf', '.docx', '.xlsx', '.png', '.jpg'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'HDS_Sample_Network_Traffic_Capture.pcap', 'title' => 'Sample Network Packet Capture (PCAP)', 'size' => '1 KB'],
                        ['filename' => 'HDS_Sample_Network_Traffic_Log.txt', 'title' => 'Network Packet Transcript & Log (TXT)', 'size' => '2 KB'],
                        ['filename' => 'HDS_Network_Traffic_Analysis_Worksheet.xlsx', 'title' => 'Traffic Analysis Worksheet (XLSX)', 'size' => '2 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'Wireshark User Guide: Protocol Analysis & Packet Capture Fundamentals', 'url' => 'https://www.wireshark.org/docs/wsug_html_chunked/', 'type' => 'Official Guide'],
                        ['title' => 'Internet Engineering Task Force (IETF): RFC 8446 - The TLS 1.3 Protocol', 'url' => 'https://datatracker.ietf.org/doc/html/rfc8446', 'type' => 'RFC Standard'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 05 — Perform an Authorized Vulnerability Assessment
            // =========================================================================
            [
                'id' => 'task_cyber_05',
                'internship_id' => $internshipId,
                'task_number' => 5,
                'title' => 'Perform an Authorized Vulnerability Assessment',
                'short_description' => 'Define written Rules of Engagement (ROE), execute an authorized vulnerability assessment against a local training target (OWASP Juice Shop / local lab), rule out false positives, and compile a findings register.',
                'background_context' => "Security assessments must always be bound by formal authorization and strict scope controls. Professional ethical hackers never test outside written Rules of Engagement.\n\nSupervisor Guidance from Aakash Shrestha:\n'You will conduct an authorized vulnerability assessment against our designated local training sandbox for Himalayan Digital Services. First, draft a formal Rules of Engagement (ROE) document defining authorized IP targets, allowed testing tools, testing hours, and out-of-scope boundaries. Then, discover vulnerabilities, verify findings to eliminate false positives, calculate preliminary CVSS scores, and compile a structured findings spreadsheet.'",
                'instructions' => "### Objective
Draft formal Rules of Engagement (ROE) for an authorized vulnerability assessment, inspect an authorized local training application (OWASP Juice Shop, local testbed, or supplied lab findings), eliminate false positives, calculate CVSS v3.1 scores, and compile a Vulnerability Assessment Report.

### Supervisor Guidance
*\"In the cybersecurity industry, the difference between an ethical security analyst and a criminal hacker is written authorization and strict scope adherence. Clearly document what is in scope, what is out of bounds (no denial-of-service, no third-party APIs), and verify every automated scanner finding manually.\"* — **Aakash Shrestha, Information Security Lead**

### Step-by-Step Instructions
1. **Download Scope & Findings Template**:
   - Download *HDS_Authorized_Vulnerability_Assessment_Scope_and_Findings.xlsx* and *HDS_Cybersecurity_Lab_Setup_and_README.pdf*.
2. **Author the Rules of Engagement (ROE)**:
   - Define Assessment Type (Non-destructive Web Vulnerability Assessment).
   - In-Scope Targets (`http://localhost:3000`, `192.168.10.50`, or supplied test endpoints).
   - Explicit Out-of-Scope Exclusions (No production networks, no third-party payment gateways, no DoS).
3. **Execute Vulnerability Discovery & Verification**:
   - Identify vulnerabilities: SQL Injection in project search, Broken Access Control on user administration, Stored XSS in feedback forms, Default Admin Credentials on staging containers, and Missing Security Headers.
   - Perform manual verification to eliminate false positives.
4. **Calculate CVSS v3.1 Severity Ratings**:
   - Assign Base Metrics (Attack Vector, Attack Complexity, Privileges Required, User Interaction, Scope, Confidentiality, Integrity, Availability) and compute CVSS scores.
5. **Compile Initial Assessment Report**:
   - Author a 3-page report summarizing methodology, scope adherence, verified findings, and immediate containment recommendations.

### Deliverables
- Authorized Assessment Scope & Rules of Engagement Document (`PDF` or `DOCX`).
- Vulnerability Findings Spreadsheet in `XLSX`.
- Initial Vulnerability Assessment Report in `PDF` or `DOCX`.

### Acceptance Criteria
- Formal, professional Rules of Engagement document with clear legal authorization boundaries.
- Accurate technical description of at least 5 distinct vulnerability findings.
- Correct calculation of CVSS v3.1 scores and severity rankings.
- Professional evidence presentation and false-positive elimination.",
                'estimated_hours' => '8-10 hours',
                'submission_type' => 'spreadsheet',
                'deliverables' => [
                    'Authorized Vulnerability Assessment Scope and Findings in XLSX',
                    'Initial Vulnerability Assessment Report in PDF or DOCX',
                ],
                'rubric' => [
                    ['criterion' => 'Scope Definition & ROE Adherence', 'title' => 'Scope Definition & ROE Adherence', 'points' => 25, 'maxScore' => 25, 'description' => 'Precision in defining authorized targets, testing windows, out-of-bounds restrictions, and legal boundaries.'],
                    ['criterion' => 'Vulnerability Discovery & Technical Rigor', 'title' => 'Vulnerability Discovery & Technical Rigor', 'points' => 30, 'maxScore' => 30, 'description' => 'Technical accuracy in documenting SQLi, broken access control, XSS, default passwords, and missing headers.'],
                    ['criterion' => 'False-Positive Filtering & CVSS Scoring', 'title' => 'False-Positive Filtering & CVSS Scoring', 'points' => 25, 'maxScore' => 25, 'description' => 'Soundness in calculating CVSS v3.1 scores and verifying reproducibility of reported weaknesses.'],
                    ['criterion' => 'Professional Reporting & Evidence', 'title' => 'Professional Reporting & Evidence', 'points' => 20, 'maxScore' => 20, 'description' => 'Clear executive summaries, clean spreadsheet structure, and professional documentation.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 4 — Authorized Vulnerability Assessment',
                    'team' => 'Cybersecurity & Information Security',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => false,
                    'accepted_file_types' => ['.xlsx', '.csv', '.pdf', '.docx'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'HDS_Authorized_Vulnerability_Assessment_Scope_and_Findings.xlsx', 'title' => 'Assessment Scope and Findings (XLSX)', 'size' => '2 KB'],
                        ['filename' => 'HDS_Cybersecurity_Lab_Setup_and_README.pdf', 'title' => 'Lab Setup & README Guide (PDF)', 'size' => '5 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'OWASP Foundation: Web Security Testing Guide (WSTG)', 'url' => 'https://owasp.org/www-project-web-security-testing-guide/', 'type' => 'Testing Guide'],
                        ['title' => 'FIRST.org: Common Vulnerability Scoring System (CVSS v3.1) Specification', 'url' => 'https://www.first.org/cvss/v3.1/specification-document', 'type' => 'CVSS Standard'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 06 — Understand and Document Common Web Security Vulnerabilities
            // =========================================================================
            [
                'id' => 'task_cyber_06',
                'internship_id' => $internshipId,
                'task_number' => 6,
                'title' => 'Understand and Document Common Web Security Vulnerabilities',
                'short_description' => 'Investigate top OWASP web application vulnerabilities (Broken Access Control, SQL Injection, Stored XSS, Security Misconfigurations, and Authentication Weaknesses) and build a Vulnerability-to-Mitigation Matrix.',
                'background_context' => "Web applications represent the primary external attack surface for technology companies. Understanding attack vectors is essential for designing resilient code defenses.\n\nSupervisor Guidance from Aakash Shrestha:\n'Deep dive into the top OWASP web security vulnerabilities discovered in our test applications for Himalayan Digital Services: Broken Access Control (IDOR), SQL Injection, Stored Cross-Site Scripting, and Default Credentials. For each vulnerability, document its underlying technical mechanism, explain its potential commercial impact on Himalayan Digital Services, provide safe lab proof-of-concept evidence, and specify defensive code and server configuration countermeasures.'",
                'instructions' => "### Objective
Analyze common web application vulnerabilities aligned with the OWASP Top 10, demonstrate proof-of-concept mechanisms in a safe lab environment, evaluate commercial business impacts, and build a Vulnerability-to-Mitigation Matrix.

### Supervisor Guidance
*\"Never stop at pointing out a flaw; always deliver the defensive solution. If you find SQL injection, show how parameterized prepared statements fix it. If you find broken access control, explain how server-side session checks enforce least privilege. That is how security analysts add real value to engineering teams.\"* — **Aakash Shrestha, Information Security Lead**

### Step-by-Step Instructions
1. **Download Vulnerability Matrix Template**:
   - Download *HDS_Web_Vulnerability_to_Mitigation_Matrix.xlsx*.
2. **Analyze 5 Core OWASP Vulnerability Categories**:
   - **A01:2021 — Broken Access Control**: Explain Insecure Direct Object References (IDOR) where changing an ID parameter exposes another user's private data.
   - **A02:2021 — Cryptographic Failures**: Analyze plaintext HTTP credential exposure and lack of transport encryption.
   - **A03:2021 — Injection (SQLi & XSS)**: Explain how unvalidated inputs manipulate backend SQL syntax or execute arbitrary JavaScript in victim browsers.
   - **A05:2021 — Security Misconfiguration**: Examine default administrative credentials and sensitive directory listing.
   - **A07:2021 — Identification & Authentication Failures**: Analyze weak passwords, lack of rate-limiting, and missing MFA.
3. **Define Dual-Layer Defensive Mitigations**:
   - Detail defensive code solutions (e.g. prepared statements, HTML entity encoding).
   - Detail defensive configuration solutions (e.g. Content Security Policy headers, Nginx TLS enforcement, account lockout policies).
4. **Author Web Vulnerability Analysis Report**:
   - Author a 3-page report explaining the findings and safe demonstration proofs.

### Deliverables
- Web Security Vulnerability Analysis Report (`PDF` or `DOCX`).
- Completed Vulnerability-to-Mitigation Matrix (`XLSX`).
- Safe Lab Demonstration Evidence (`PDF` or `PNG`).

### Acceptance Criteria
- Clear technical explanation of all 5 specified OWASP vulnerability categories.
- Realistic proof-of-concept evidence conducted strictly within authorized test environments.
- Accurate, actionable defensive code snippets and server configuration fixes.
- Professional report formatting and matrix completeness.",
                'estimated_hours' => '8-10 hours',
                'submission_type' => 'document',
                'deliverables' => [
                    'Web Security Vulnerability Analysis Report in PDF or DOCX',
                    'Vulnerability-to-Mitigation Matrix in XLSX',
                    'Safe Lab Demonstration Evidence in PDF or PNG',
                ],
                'rubric' => [
                    ['criterion' => 'Vulnerability Technical Mechanics', 'title' => 'Vulnerability Technical Mechanics', 'points' => 30, 'maxScore' => 30, 'description' => 'Clarity and depth in explaining the underlying technical root cause of SQLi, IDOR, XSS, and misconfigurations.'],
                    ['criterion' => 'Business Impact & Risk Evaluation', 'title' => 'Business Impact & Risk Evaluation', 'points' => 25, 'maxScore' => 25, 'description' => 'Realism in assessing commercial, legal, and operational consequences for Himalayan Digital Services.'],
                    ['criterion' => 'Defensive Code & Config Mitigations', 'title' => 'Defensive Code & Config Mitigations', 'points' => 25, 'maxScore' => 25, 'description' => 'Correctness and technical viability of proposed prepared statements, CSP headers, and access controls.'],
                    ['criterion' => 'Documentation Clarity & Matrix Quality', 'title' => 'Documentation Clarity & Matrix Quality', 'points' => 20, 'maxScore' => 20, 'description' => 'Structured tabular presentation, clean formatting, and clear executive communication.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 4–5 — Web Application Security',
                    'team' => 'Cybersecurity & Information Security',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => false,
                    'accepted_file_types' => ['.pdf', '.docx', '.xlsx', '.png'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'HDS_Web_Vulnerability_to_Mitigation_Matrix.xlsx', 'title' => 'Vulnerability-to-Mitigation Matrix (XLSX)', 'size' => '2 KB'],
                        ['filename' => 'HDS_Authorized_Vulnerability_Assessment_Scope_and_Findings.xlsx', 'title' => 'Scope and Findings Dataset (XLSX)', 'size' => '2 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'OWASP Top 10 Web Application Security Risks', 'url' => 'https://owasp.org/www-project-top-ten/', 'type' => 'Standard Reference'],
                        ['title' => 'PortSwigger Web Security Academy: SQLi and XSS Fundamentals', 'url' => 'https://portswigger.net/web-security', 'type' => 'Tutorial Platform'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 07 — Security Assessment and Remediation Planning
            // =========================================================================
            [
                'id' => 'task_cyber_07',
                'internship_id' => $internshipId,
                'task_number' => 7,
                'title' => 'Security Assessment and Remediation Planning',
                'short_description' => 'Consolidate all vulnerability findings, grade severities using CVSS v3.1 metrics, distinguish immediate quick wins from long-term architectural upgrades, and build an actionable Security Remediation Plan.',
                'background_context' => "Discovering vulnerabilities is only half the battle. Delivering a prioritized, business-viable remediation plan is what truly protects an organization.\n\nSupervisor Guidance from Aakash Shrestha:\n'Review all findings across our servers, network, and web applications for Himalayan Digital Services. Categorize them into Critical, High, Medium, and Low severities. Build a phased Remediation Plan: identify zero-cost immediate quick wins for Week 1 (enforcing TLS, disabling SSH root login, closing directory indexing), 30-day technical hardening (parameterized queries, MFA deployment), and 90-day architectural improvements (immutable backups, network VLANs). Include owner assignments and resource estimates.'",
                'instructions' => "### Objective
Consolidate technical findings from Linux inspection, network capture, and web application assessments, prioritize vulnerabilities using CVSS severity ratings, and develop an actionable 3-phase Security Remediation Plan.

### Supervisor Guidance
*\"A technology company cannot halt business operations to patch 20 things simultaneously. You must separate high-impact zero-cost 'quick wins' (like toggling an Nginx config to kill plaintext HTTP) from long-term engineering projects. Structure your plan with clear phases, deadlines, and designated owners.\"* — **Aakash Shrestha, Information Security Lead**

### Step-by-Step Instructions
1. **Download Remediation Plan Template**:
   - Download *HDS_Security_Remediation_Plan_Template.docx* and *HDS_Security_Risk_Register_Template.xlsx*.
2. **Consolidate & Prioritize Vulnerability Findings**:
   - Classify all 6 core findings into **Critical**, **High**, **Medium**, and **Low** severities based on verified CVSS scores.
3. **Structure 3-Phase Phased Remediation Schedule**:
   - **Phase 1: Immediate Quick Wins (Days 1–7)**: Enforce internal portal TLS encryption, disable SSH root password login on dev VM, close open directory indexing on `/backups/`.
   - **Phase 2: Short-Term Hardening (Days 8–30)**: Rewrite database search endpoints using parameterized prepared statements, deploy TOTP multi-factor authentication across staff accounts, segment dev VM on separate VLAN.
   - **Phase 3: Long-Term Upgrades (Days 31–90)**: Implement 3-2-1 immutable cloud backup retention, conduct quarterly phishing simulations, deploy centralized SIEM logging.
4. **Assign Ownership & Resource Estimates**:
   - Specify required engineering hours, software costs (NPR), and responsible staff roles.
5. **Author the Remediation Plan**:
   - Author a 4-page executive document providing clear implementation guidance.

### Deliverables
- Prioritized Master Vulnerability Register (`XLSX`).
- Comprehensive Security Remediation Plan (`PDF` or `DOCX`).
- Remediation Implementation Verification Checklist (`XLSX`).

### Acceptance Criteria
- Complete consolidation of all previously discovered technical vulnerabilities.
- Sound prioritization distinguishing immediate quick wins from long-term projects.
- Explicit resource estimates, timelines, and role assignments.
- Professional executive presentation and actionable technical recommendations.",
                'estimated_hours' => '8-10 hours',
                'submission_type' => 'document',
                'deliverables' => [
                    'Security Remediation Plan in PDF or DOCX',
                    'Prioritized Master Vulnerability Register in XLSX',
                    'Remediation Implementation Checklist in XLSX',
                ],
                'rubric' => [
                    ['criterion' => 'Vulnerability Classification & CVSS', 'title' => 'Vulnerability Classification & CVSS', 'points' => 25, 'maxScore' => 25, 'description' => 'Precision in grading vulnerabilities into Critical, High, Medium, and Low using verified CVSS vectors.'],
                    ['criterion' => 'Remediation Prioritization & Phasing', 'title' => 'Remediation Prioritization & Phasing', 'points' => 30, 'maxScore' => 30, 'description' => 'Logical segregation into Phase 1 Quick Wins (Days 1-7), Phase 2 (Days 8-30), and Phase 3 (Days 31-90).'],
                    ['criterion' => 'Technical Countermeasure Precision', 'title' => 'Technical Countermeasure Precision', 'points' => 25, 'maxScore' => 25, 'description' => 'Feasibility, technical accuracy, and security impact of proposed remediation interventions.'],
                    ['criterion' => 'Operational Realism & Resource Planning', 'title' => 'Operational Realism & Resource Planning', 'points' => 20, 'maxScore' => 20, 'description' => 'Realistic engineering effort estimates, cost considerations, and clear role ownership.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 5 — Remediation Planning',
                    'team' => 'Cybersecurity & Information Security',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => false,
                    'accepted_file_types' => ['.pdf', '.docx', '.xlsx'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'HDS_Security_Remediation_Plan_Template.docx', 'title' => 'Security Remediation Plan Template (DOCX)', 'size' => '4 KB'],
                        ['filename' => 'HDS_Security_Risk_Register_Template.xlsx', 'title' => 'Security Risk Register Template (XLSX)', 'size' => '2 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'CISA: Known Exploited Vulnerabilities Catalog & Remediation Guidance', 'url' => 'https://www.cisa.gov/known-exploited-vulnerabilities-catalog', 'type' => 'Remediation Guide'],
                        ['title' => 'NIST Special Publication 800-40: Enterprise Patch Management Planning', 'url' => 'https://csrc.nist.gov/publications/detail/sp/800-40/rev-4/final', 'type' => 'NIST Standard'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 08 — Security Incident Response Simulation
            // =========================================================================
            [
                'id' => 'task_cyber_08',
                'internship_id' => $internshipId,
                'task_number' => 8,
                'title' => 'Security Incident Response Simulation',
                'short_description' => 'Investigate a simulated security incident (INC-2024-0402: credential phishing lure followed by an unauthorized Singapore portal login and customer CSV export), reconstruct the attack timeline, and formulate containment actions.',
                'background_context' => "When an incident occurs, a security analyst must act methodically under pressure to contain the breach, preserve forensic evidence, and eradicate the adversary.\n\nSupervisor Guidance from Aakash Shrestha:\n'An urgent incident has been reported: Client Services Manager Sita Adhikari clicked a phishing email at 08:55, and at 09:08 an unauthorized login from Singapore downloaded 50 client records from our internal portal! You will act as Junior Incident Responder for Himalayan Digital Services. Follow the NIST SP 800-61r2 incident handling lifecycle: reconstruct the exact timeline, execute containment actions, preserve log evidence, draft an incident investigation report, and specify preventative controls.'",
                'instructions' => "### Objective
Execute a tabletop Security Incident Response investigation for simulated incident INC-2024-0402, analyze phishing headers and authentication logs, reconstruct the attack timeline, apply NIST SP 800-61r2 containment protocols, and author an Incident Post-Mortem Report.

### Supervisor Guidance
*\"During an active breach, containment is urgent, but evidence preservation is paramount. Do not reboot machines or wipe logs without capturing forensically sound copies. Terminate compromised sessions, block attacker IPs at the firewall, force password resets, and trace what data was accessed.\"* — **Aakash Shrestha, Information Security Lead**

### Step-by-Step Instructions
1. **Download Incident Dossier & Worksheet**:
   - Download *HDS_Security_Incident_Response_Simulation_Dossier.pdf* and *HDS_Incident_Timeline_and_Response_Worksheet.xlsx*.
2. **Analyze Incident Evidence Artifacts**:
   - **Phishing Email**: Analyze typosquatted domain (`himalayandigital-support.com`), fake urgent password expiration subject, and credential-harvesting landing page.
   - **Authentication Logs**: Verify user click at 08:55 NPT, unauthorized login from Singapore IP (128.199.204.88) at 09:08, sensitive client endpoint access at 09:10, and CSV export of 50 client records at 09:12.
3. **Execute NIST SP 800-61r2 Incident Phases**:
   - **Phase 1: Detection & Analysis**: Validate alerts, confirm credential compromise, determine exfiltrated records.
   - **Phase 2: Containment**: Revoke active user web sessions, block malicious Singapore IP at firewall, isolate phishing domain at perimeter DNS.
   - **Phase 3: Eradication**: Administratively reset user password, issue MFA authenticator token, check mailbox for unauthorized forwarding rules.
   - **Phase 4: Recovery**: Restore account with verified identity, monitor login logs for recurring attempts.
   - **Phase 5: Post-Incident Activity**: Complete timeline log and document lessons learned.
4. **Compile Incident Post-Mortem Report**:
   - Author a 3-page report covering timeline, root-cause analysis, containment actions, legal disclosures, and preventative controls.

### Deliverables
- Incident Investigation & Post-Mortem Report in `PDF` or `DOCX`.
- Completed Incident Timeline & Evidence Log in `XLSX`.
- Incident Response Containment Checklist in `XLSX`.

### Acceptance Criteria
- Accurate chronological reconstruction of all attack events from phishing delivery to exfiltration.
- Adherence to the NIST SP 800-61r2 incident response lifecycle.
- Decisive, forensically sound containment and eradication recommendations.
- Professional post-incident reporting with concrete preventative controls.",
                'estimated_hours' => '8-10 hours',
                'submission_type' => 'document',
                'deliverables' => [
                    'Incident Investigation & Post-Mortem Report in PDF or DOCX',
                    'Incident Timeline & Evidence Log in XLSX',
                    'Incident Response Containment Checklist in XLSX',
                ],
                'rubric' => [
                    ['criterion' => 'Incident Reconstruction & Timeline', 'title' => 'Incident Reconstruction & Timeline', 'points' => 30, 'maxScore' => 30, 'description' => 'Precision in chronological reconstruction of events from phishing email delivery to data exfiltration.'],
                    ['criterion' => 'Containment Strategy & Evidence Preservation', 'title' => 'Containment Strategy & Evidence Preservation', 'points' => 30, 'maxScore' => 30, 'description' => 'Technical soundness of session termination, IP/DNS blocking, and forensic log preservation.'],
                    ['criterion' => 'Root Cause Analysis & Threat Actor Profiling', 'title' => 'Root Cause Analysis & Threat Actor Profiling', 'points' => 20, 'maxScore' => 20, 'description' => 'Insight into social engineering tactics, missing MFA vulnerabilities, and attacker objectives.'],
                    ['criterion' => 'Post-Incident Reporting & Preventative Controls', 'title' => 'Post-Incident Reporting & Preventative Controls', 'points' => 20, 'maxScore' => 20, 'description' => 'Clarity of the post-mortem report, actionable lessons learned, and preventative safeguards.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 6 — Incident Response Simulation',
                    'team' => 'Cybersecurity & Information Security',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => false,
                    'accepted_file_types' => ['.pdf', '.docx', '.xlsx'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'HDS_Security_Incident_Response_Simulation_Dossier.pdf', 'title' => 'Incident Response Dossier (PDF)', 'size' => '9 KB'],
                        ['filename' => 'HDS_Incident_Timeline_and_Response_Worksheet.xlsx', 'title' => 'Incident Timeline Worksheet (XLSX)', 'size' => '2 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'NIST Special Publication 800-61 Rev. 2: Incident Handling Guide', 'url' => 'https://csrc.nist.gov/publications/detail/sp/800-61/rev-2/final', 'type' => 'NIST Standard'],
                        ['title' => 'CISA: Cyber Incident Response Plan (CIRP) Guidance', 'url' => 'https://www.cisa.gov/resources-tools/services/incident-response', 'type' => 'CISA Reference'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 09 — Develop a Basic Security Improvement Plan
            // =========================================================================
            [
                'id' => 'task_cyber_09',
                'internship_id' => $internshipId,
                'task_number' => 9,
                'title' => 'Develop a Basic Security Improvement Plan',
                'short_description' => 'Develop a proportionate, budget-conscious defensive security improvement roadmap for Himalayan Digital Services aligned with CIS Controls v8 and NIST Cybersecurity Framework (CSF).',
                'background_context' => "Ad-hoc security fixes leave blind spots. A robust defensive posture requires a coherent security improvement roadmap aligned with proven industry frameworks.\n\nSupervisor Guidance from Aakash Shrestha:\n'Develop a practical 90-day Security Improvement Roadmap for Himalayan Digital Services. Small businesses in Nepal cannot afford enterprise security suites, so your recommendations must be cost-effective and proportionate: enforce the CIS Implementation Group 1 (IG1) baseline, mandate TOTP multi-factor authentication, implement 3-2-1 backup discipline with offsite immutability, roll out employee security awareness, and establish centralized logging.'",
                'instructions' => "### Objective
Formulate a comprehensive, proportionate Defensive Security Improvement Roadmap for Himalayan Digital Services Pvt. Ltd., aligned with CIS Controls v8 (Implementation Group 1) and the NIST Cybersecurity Framework (CSF 2.0).

### Supervisor Guidance
*\"A security plan that bankrupts a 22-person technology company will be thrown in the trash. Tailor your recommendations: leverage free open-source tools (authenticator apps, UFW firewalls, Let's Encrypt certificates), establish basic security policies, and train staff. Real security is about discipline and hygiene.\"* — **Aakash Shrestha, Information Security Lead**

### Step-by-Step Instructions
1. **Download Roadmap & Controls Checklist**:
   - Download *HDS_Security_Improvement_Roadmap_Template.docx* and *HDS_Security_Controls_and_Safeguards_Checklist.xlsx*.
2. **Align Defensive Safeguards with CIS Controls v8 (IG1 Baseline)**:
   - **Control 01 (Asset Management)**: Formal monthly hardware/software inventory updates.
   - **Control 03 (Data Protection)**: End-to-end TLS 1.3 encryption in transit, AES-256 for backups at rest.
   - **Control 05 (Account Management)**: 14+ character password policy and mandatory TOTP MFA.
   - **Control 07 (Vulnerability Management)**: Monthly automated OS patching and quarterly vulnerability scans.
   - **Control 10 (Malware Defenses)**: Active antivirus endpoint protection with daily signature updates.
   - **Control 11 (Data Recovery)**: 3-2-1 backup strategy with monthly restoration testing drills.
   - **Control 12 (Network Infrastructure)**: Departmental VLAN segmentation (dev VM isolated from office LAN).
   - **Control 14 (Security Awareness)**: Quarterly phishing simulation and security hygiene workshops.
3. **Construct 90-Day Implementation Priority Matrix**:
   - Categorize controls into Priority 1 (Immediate / Days 1–30), Priority 2 (High / Days 31–60), and Priority 3 (Medium / Days 61–90).
4. **Author the Security Improvement Roadmap**:
   - Author a 3-page executive document providing clear governance policies and Key Risk Indicators (KRIs).

### Deliverables
- Security Improvement Roadmap in `PDF` or `DOCX`.
- Security Controls & Safeguards Checklist in `XLSX`.
- Implementation Priority & Resource Allocation Matrix in `XLSX`.

### Acceptance Criteria
- Full alignment with CIS Controls v8 Implementation Group 1 (IG1).
- Highly proportionate, budget-conscious recommendations suitable for a small tech business.
- Structured 90-day implementation matrix with clear milestones and role ownership.
- Professional formatting and executive-ready communication.",
                'estimated_hours' => '6-8 hours',
                'submission_type' => 'document',
                'deliverables' => [
                    'Security Improvement Roadmap in PDF or DOCX',
                    'Security Controls and Safeguards Checklist in XLSX',
                    'Implementation Priority Matrix in XLSX',
                ],
                'rubric' => [
                    ['criterion' => 'Framework Alignment (CIS & NIST)', 'title' => 'Framework Alignment (CIS & NIST)', 'points' => 25, 'maxScore' => 25, 'description' => 'Rigor in mapping defensive controls to CIS Controls v8 (IG1) and NIST CSF functions.'],
                    ['criterion' => 'Defensive Control Selection & Depth', 'title' => 'Defensive Control Selection & Depth', 'points' => 30, 'maxScore' => 30, 'description' => 'Technical relevance and coverage across identity, data encryption, patch management, and backups.'],
                    ['criterion' => 'Proportionate Budget & Resource Realism', 'title' => 'Proportionate Budget & Resource Realism', 'points' => 25, 'maxScore' => 25, 'description' => 'Feasibility of recommendations for a 22-person tech firm; effective utilization of open-source solutions.'],
                    ['criterion' => 'Strategic Presentation & Governance', 'title' => 'Strategic Presentation & Governance', 'points' => 20, 'maxScore' => 20, 'description' => 'Professional roadmap formatting, clear milestone schedules, and executive policy governance.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 6–7 — Defensive Security Planning',
                    'team' => 'Cybersecurity & Information Security',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => false,
                    'accepted_file_types' => ['.pdf', '.docx', '.xlsx'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'HDS_Security_Improvement_Roadmap_Template.docx', 'title' => 'Security Improvement Roadmap Template (DOCX)', 'size' => '1 KB'],
                        ['filename' => 'HDS_Security_Controls_and_Safeguards_Checklist.xlsx', 'title' => 'Security Controls Checklist (XLSX)', 'size' => '2 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'Center for Internet Security: CIS Controls Implementation Group 1 (IG1)', 'url' => 'https://www.cisecurity.org/controls/cis-controls-list', 'type' => 'Security Controls'],
                        ['title' => 'NIST Cybersecurity Framework (CSF 2.0) Core Components', 'url' => 'https://www.nist.gov/cyberframework', 'type' => 'Framework Guide'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 10 — Final Cybersecurity Assessment Project
            // =========================================================================
            [
                'id' => 'task_cyber_10',
                'internship_id' => $internshipId,
                'task_number' => 10,
                'title' => 'Final Cybersecurity Assessment Project',
                'short_description' => 'Consolidate the complete 8-week security assessment into an executive-grade Cybersecurity Dossier (15 mandatory sections), master risk and vulnerability registers, and a 12-slide boardroom presentation.',
                'background_context' => "The capstone project consolidates your analytical investigations into an audit-ready, boardroom-grade cybersecurity report for executive leadership.\n\nSupervisor Guidance from Aakash Shrestha:\n'Congratulations on completing all technical milestones! You will now synthesize your entire internship portfolio for Himalayan Digital Services: corporate asset inventory, threat risk assessment, Linux hardening, network packet analysis, authorized vulnerability findings, incident response post-mortem, and defensive roadmap. Package this into a master 15-section report, consolidated risk/vulnerability workbooks, and a 12-slide executive presentation for Managing Director Prakash Neupane and the Board.'",
                'instructions' => "### Objective
Synthesize the complete 8-week cybersecurity assessment into an executive Cybersecurity Assessment Dossier (covering all 15 required sections), consolidated master spreadsheets, and a 12-slide executive presentation.

### Supervisor Guidance
*\"This final deliverable is your flagship cybersecurity portfolio project. When a prospective Chief Information Security Officer (CISO) reviews your portfolio, they will see that you can identify security risks, inspect packets and systems, handle incidents, and present strategic defensive solutions to company executives.\"* — **Aakash Shrestha, Information Security Lead**

### Step-by-Step Instructions
1. **Download Capstone Dossier & Presentation Templates**:
   - Download *HDS_Final_Cybersecurity_Assessment_Report_Template.docx* and *HDS_Executive_Cybersecurity_Presentation_Template.pptx*.
2. **Consolidate Technical Findings & Registers**:
   - Combine Asset Inventory, Risk Register, Linux Hardening Checklist, Network Traffic Log, Vulnerability Findings, and Incident Post-Mortem into a unified master documentation package.
3. **Author the Comprehensive 15-Section Cybersecurity Report**:
   - 1. Executive Summary & Enterprise Risk Score
   - 2. Organization Background & Technology Architecture
   - 3. Assessment Scope, Authorization & Rules of Engagement
   - 4. Cybersecurity Asset Inventory & Criticality
   - 5. Threat Landscape & Qualitative Risk Assessment
   - 6. Linux Operating System Security & Hardening Assessment
   - 7. Network Protocol & Traffic Analysis (Wireshark Findings)
   - 8. Authorized Vulnerability Assessment (Lab Findings)
   - 9. Web Application Security Analysis (OWASP Top 10 Deep Dive)
   - 10. Risk Prioritization Schedule & CVSS Vector Analysis
   - 11. Security Incident Response Simulation (INC-2024-0402)
   - 12. Recommended Defensive Security Controls (CIS Controls Mapping)
   - 13. Phased Remediation Roadmap (Immediate, 30-Day, 90-Day)
   - 14. Assessment Assumptions, Limitations & Safety Disclosures
   - 15. References, Standard Frameworks & Supporting Evidence
4. **Prepare the 12-Slide Executive Boardroom Presentation**:
   - Construct a polished slide deck summarizing executive takeaways, top vulnerabilities, incident findings, and the 90-day defensive roadmap.

### Deliverables
- Final Cybersecurity Assessment Report in `PDF` or `DOCX` (covering all 15 sections).
- Master Security Risk & Vulnerability Register in `XLSX`.
- Executive Boardroom Presentation Slide Deck in `PPTX` or `PDF`.

### Acceptance Criteria
- Complete coverage of all 15 mandatory reporting sections.
- Flawless technical consistency across vulnerability severities, CVSS scores, and timelines.
- Proportionate, highly practical management recommendations.
- Boardroom-grade design, polished typography, and executive communication.",
                'estimated_hours' => '10-12 hours',
                'submission_type' => 'document',
                'deliverables' => [
                    'Final Cybersecurity Assessment Report in PDF or DOCX',
                    'Master Security Risk & Vulnerability Register in XLSX',
                    'Executive Boardroom Presentation Slide Deck in PPTX or PDF',
                ],
                'rubric' => [
                    ['criterion' => 'Comprehensive Reporting & Synthesis', 'title' => 'Comprehensive Reporting & Synthesis', 'points' => 30, 'maxScore' => 30, 'description' => 'Complete coverage of all 15 report sections, seamless synthesis of assessment findings, and narrative flow.'],
                    ['criterion' => 'Technical Rigor & Empirical Evidence', 'title' => 'Technical Rigor & Empirical Evidence', 'points' => 25, 'maxScore' => 25, 'description' => 'Technical consistency in CVSS scoring, Wireshark packet references, and reproducible hardening commands.'],
                    ['criterion' => 'Strategic Recommendations & Governance', 'title' => 'Strategic Recommendations & Governance', 'points' => 25, 'maxScore' => 25, 'description' => 'Quality, feasibility, and CIS Controls alignment of the proposed defensive security interventions.'],
                    ['criterion' => 'Boardroom Presentation & Slide Deck', 'title' => 'Boardroom Presentation & Slide Deck', 'points' => 20, 'maxScore' => 20, 'description' => 'Boardroom-grade formatting, polished typography, and effective visual data communication in the executive deck.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 8 — Capstone Security Assessment',
                    'team' => 'Cybersecurity & Information Security',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => false,
                    'accepted_file_types' => ['.pdf', '.docx', '.xlsx', '.pptx', '.zip'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'HDS_Final_Cybersecurity_Assessment_Report_Template.docx', 'title' => 'Final Cybersecurity Assessment Report Template (DOCX)', 'size' => '3 KB'],
                        ['filename' => 'HDS_Executive_Cybersecurity_Presentation_Template.pptx', 'title' => 'Executive Cybersecurity Presentation Template (PPTX)', 'size' => '2 KB'],
                        ['filename' => 'Himalayan_Digital_Company_Security_Brief.pdf', 'title' => 'Company Security Brief (PDF)', 'size' => '9 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'SANS Institute: Information Security Assessment Reporting Best Practices', 'url' => 'https://www.sans.org/white-papers/33214/', 'type' => 'Industry Whitepaper'],
                        ['title' => 'CISA: Presenting Cyber Risks to Senior Executives', 'url' => 'https://www.cisa.gov/resources-tools/services/cyber-essentials', 'type' => 'CISA Guide'],
                    ],
                ],
            ],
        ];
    }
}
