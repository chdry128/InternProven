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
     * Run the database seeds to install the complete 24-task Cybersecurity Fundamentals Curriculum.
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
                'level' => 'Intermediate',
                'estimated_duration' => '8 weeks',
                'weekly_effort' => '8-10 hrs/week',
                'total_tasks' => 24,
                'description' => 'An intensive 8-week virtual cybersecurity operations simulation where you join SecureSphere Cyber Solutions as a Junior Cybersecurity Analyst. Guided by security supervisors, you will conduct baseline risk assessments, analyze network packet captures using Wireshark, examine Linux operating system security, evaluate web application weaknesses against the OWASP Top 10, calculate CVSS vulnerability scores, triage authentication log attacks, formulate incident response plans, and deliver executive security hardening reports for client NovaTech Solutions.',
                'learning_outcomes' => [
                    'Apply core cybersecurity principles (CIA Triad, threat modeling, attack surfaces, and ethical boundaries)',
                    'Analyze network traffic captures (PCAPs) using Wireshark to identify protocols and anomalous packet flows',
                    'Evaluate web application security weaknesses against the OWASP Top 10 in authorized local lab environments',
                    'Classify vulnerabilities and compute CVSS v3.1 severity scores to prioritize enterprise remediation',
                    'Investigate simulated security incidents, reconstruct attack timelines from authentication logs, and draft incident response plans',
                    'Formulate system hardening benchmarks (Linux permissions, firewall rules, least privilege, MFA) and present executive security briefings',
                ],
                'prerequisites' => [
                    'Basic computer literacy and foundational understanding of operating systems (Windows or Linux)',
                    'Interest in network communications, system defense, and information security ethics',
                    'A personal computer capable of viewing packet captures, inspecting log files, and editing spreadsheet models',
                ],
                'instructor_name' => 'Cybersecurity Operations Board',
                'instructor_title' => 'Senior Cybersecurity Operations Manager',
                'instructor_organization' => 'SecureSphere Cyber Solutions & Pathway',
            ]);

            // 2. Define the 24 curriculum milestones
            $curriculum = $this->getCurriculumData($internship->id);

            foreach ($curriculum as $taskData) {
                Task::updateOrCreate(
                    ['id' => $taskData['id']],
                    $taskData
                );
            }

            // 3. Re-synchronize total_tasks count on internship
            $actualCount = Task::where('internship_id', $internship->id)->count();
            $internship->update(['total_tasks' => $actualCount]);

            // 4. Re-calculate enrollment progress percentages for enrolled students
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
     * Complete curriculum data for all 24 tasks across 8 weeks for SecureSphere Cyber Solutions & NovaTech Solutions.
     */
    private function getCurriculumData(string $internshipId): array
    {
        return [
            // =========================================================================
            // WEEK 1 — Cybersecurity Onboarding and Fundamentals
            // =========================================================================
            [
                'id' => 'task_cyber_01', // Preserved for foreign key and existing test backward compatibility
                'internship_id' => $internshipId,
                'task_number' => 1,
                'title' => 'CS-01: Welcome to the Security Operations Team',
                'short_description' => 'Understand junior cybersecurity analyst responsibilities, review the NovaTech Solutions engagement scope, and master ethical hacking boundaries.',
                'background_context' => "Welcome to SecureSphere Cyber Solutions! You have joined our Security Operations Center (SOC) and Advisory Practice as a Junior Cybersecurity Analyst. SecureSphere provides managed detection and response, vulnerability assessments, and defensive architecture consulting.\n\nYour supervisor, Elena Rostova (Senior Cybersecurity Operations Manager), has briefed you on our new engagement: NovaTech Solutions. NovaTech is a 45-employee digital services firm that recently experienced suspicious network activity and wants to evaluate its security posture. Before conducting any technical assessments, you must understand your ethical responsibilities, strict authorization rules, and the legal frameworks governing cybersecurity analysis.",
                'instructions' => "### Objective\nUnderstand your duties as a Junior Cybersecurity Analyst, review the Rules of Engagement (RoE) for the NovaTech Solutions project, and complete the security onboarding questionnaire.\n\n### Workplace Context & Strict Authorization Rules\nIn professional cybersecurity, unauthorized scanning, credential testing, or accessing systems without written permission is strictly prohibited and illegal under computer fraud statutes. All exercises during this internship must take place solely on authorized local virtual machines, intentionally vulnerable training apps, or supplied sanitized datasets. Analysts must maintain absolute confidentiality regarding client assets and vulnerabilities.\n\n### Step-by-Step Instructions\n1. **Review Junior Analyst Core Duties**:\n   - Monitoring system alerts and identifying anomalous event traffic\n   - Documenting vulnerabilities and evaluating CVSS severity levels\n   - Reconstructing incident timelines from security logs\n   - Drafting clear, actionable remediation guidance for IT administrators\n2. **Study the NovaTech Solutions Engagement Scope**:\n   - Client: NovaTech Solutions (45 staff; on-premise Active Directory server, web customer portal, and remote employee laptops).\n   - Goal: Conduct a baseline security assessment, inspect network traffic, triage authentication logs, and draft an enterprise hardening roadmap.\n3. **Complete the Security Operations Onboarding Questionnaire**:\n   - Prompt 1: Explain the concept of Rules of Engagement (RoE) and why written authorization is mandatory before any security testing begins.\n   - Prompt 2: What is the legal and ethical distinction between authorized security assessment (ethical defense) and malicious computer intrusion?\n   - Prompt 3: What is the principle of Responsible Disclosure when a security vulnerability is identified in commercial software?\n   - Prompt 4: How does confidentiality protect client business continuity during an active security assessment?\n4. **Personal Introduction & Internship Goals**:\n   - Write a 150-250 word professional statement detailing your technical background, interest in defensive cybersecurity, and specific 8-week learning goals.\n\n### Deliverables\n- Completed Security Operations Onboarding Questionnaire responses\n- Personal Analyst Profile & 8-Week Professional Goals Statement\n\n### Acceptance Criteria\n- All 4 technical prompts answered thoroughly with accurate cybersecurity terminology\n- Clear comprehension of ethical authorization boundaries and Rules of Engagement\n- Professional writing style suitable for an enterprise security consulting firm",
                'estimated_hours' => '4-5 hours',
                'submission_type' => 'written_answer',
                'deliverables' => [
                    'Completed Security Operations Onboarding Questionnaire responses',
                    'Personal Analyst Profile & 8-Week Goals statement',
                ],
                'rubric' => [
                    ['criterion' => 'Cybersecurity Ethics & Authorization Rules', 'title' => 'Cybersecurity Ethics & Authorization Rules', 'points' => 30, 'maxScore' => 30, 'description' => 'Accurate comprehension of Rules of Engagement, legal boundaries, and authorized assessment standards.'],
                    ['criterion' => 'Client Engagement Context', 'title' => 'Client Engagement Context', 'points' => 25, 'maxScore' => 25, 'description' => 'Applies security concepts specifically to NovaTech Solutions business and network environment.'],
                    ['criterion' => 'Responsible Disclosure & Confidentiality', 'title' => 'Responsible Disclosure & Confidentiality', 'points' => 20, 'maxScore' => 20, 'description' => 'Demonstrates deep understanding of vulnerability disclosure protocols and data confidentiality.'],
                    ['criterion' => 'Goal Setting & Professional Readiness', 'title' => 'Goal Setting & Professional Readiness', 'points' => 15, 'maxScore' => 15, 'description' => 'Articulates clear, realistic 8-week learning milestones aligned with defensive cybersecurity operations.'],
                    ['criterion' => 'Formatting & Professional Presentation', 'title' => 'Formatting & Professional Presentation', 'points' => 10, 'maxScore' => 10, 'description' => 'Adheres to formal corporate communication standards with polished formatting.'],
                ],
            ],
            [
                'id' => 'task_cs_02',
                'internship_id' => $internshipId,
                'task_number' => 2,
                'title' => 'CS-02: Understanding Cybersecurity Threats and Risks',
                'short_description' => 'Analyze the CIA Triad, distinguish threats from vulnerabilities and risks, and construct an asset risk identification matrix for NovaTech Solutions.',
                'background_context' => "Before recommending defensive controls, security analysts must understand core risk terminology. A vulnerability is a flaw; a threat is a potential actor or event that exploits it; and risk is the resulting potential impact on the business. Elena Rostova has asked you to analyze NovaTech Solutions' core IT infrastructure using the CIA Triad (Confidentiality, Integrity, Availability), identify potential attack surfaces, and build a Threat and Risk Identification Matrix.",
                'instructions' => "### Objective\nDeconstruct NovaTech Solutions' business assets using the CIA Triad, differentiate threats, vulnerabilities, and risks, and produce an Asset Threat Identification Table.\n\n### NovaTech IT Asset Inventory\n1. **Asset 1: Customer Web Portal (`portal.novatech-solutions.local`)**: Customer-facing web application managing client project files and payment invoices.\n2. **Asset 2: Primary Domain Controller (`DC-01`)**: Windows Server managing employee credentials, Kerberos authentication, and Active Directory group policies.\n3. **Asset 3: Internal File Share (`FS-01`)**: Network-attached storage holding intellectual property, client contracts, and financial spreadsheets.\n4. **Asset 4: Remote Sales Laptops**: 15 Windows laptops connecting to the corporate network via VPN and public hotel/coffee shop Wi-Fi.\n\n### Step-by-Step Instructions\n1. **Define Core Security Concepts**:\n   - Provide concise, formal definitions of Confidentiality, Integrity, Availability, Vulnerability, Threat Actor, Attack Surface, and Risk (`Risk = Threat x Vulnerability x Impact`).\n2. **Evaluate Attack Surfaces**:\n   - Identify the external attack surface (public web portal, open remote access ports) vs internal attack surface (unrestricted file shares, workstation-to-workstation lateral movement).\n3. **Construct Threat and Risk Identification Matrix**:\n   - Table columns: `Asset Name`, `Primary CIA Attribute at Risk`, `Vulnerability Description`, `Threat Scenario`, `Potential Business Impact (High/Med/Low)`, `Initial Mitigation Recommendation`.\n4. **Write Executive Risk Briefing (2–3 pages)**:\n   - Highlight the single highest-risk scenario facing NovaTech (e.g. ransomware infection on FS-01 halting business operations).\n\n### Deliverables\n- Cybersecurity Fundamentals & Threat Analysis Worksheet (`PDF` or `DOCX`)\n- NovaTech Threat and Risk Identification Matrix Table (`.xlsx` or embedded `PDF`)\n\n### Acceptance Criteria\n- Clear, accurate definitions of all core security terms and the CIA Triad\n- Threat Matrix evaluates all 4 NovaTech assets across specific threats and vulnerabilities\n- Correct differentiation between vulnerability (the weakness) and threat (the exploitation scenario)",
                'estimated_hours' => '4-6 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'NovaTech_Cybersecurity_Threat_and_Risk_Worksheet.pdf',
                    'NovaTech_Asset_Threat_Identification_Matrix.xlsx',
                ],
                'rubric' => [
                    ['criterion' => 'CIA Triad & Theoretical Precision', 'title' => 'CIA Triad & Theoretical Precision', 'points' => 30, 'maxScore' => 30, 'description' => 'Accurate, precise definitions and application of Confidentiality, Integrity, and Availability principles.'],
                    ['criterion' => 'Threat vs Vulnerability vs Risk Distinction', 'title' => 'Threat vs Vulnerability vs Risk Distinction', 'points' => 25, 'maxScore' => 25, 'description' => 'Flawlessly separates system vulnerabilities from threat scenarios and calculated business risks.'],
                    ['criterion' => 'Attack Surface & Asset Evaluation', 'title' => 'Attack Surface & Asset Evaluation', 'points' => 20, 'maxScore' => 20, 'description' => 'Thorough analysis of NovaTech portal, domain controller, file share, and remote laptops.'],
                    ['criterion' => 'Business Impact & Mitigation Alignment', 'title' => 'Business Impact & Mitigation Alignment', 'points' => 15, 'maxScore' => 15, 'description' => 'Logically scores impact and proposes sensible baseline defensive controls.'],
                    ['criterion' => 'Document Formatting & Visual Polish', 'title' => 'Document Formatting & Visual Polish', 'points' => 10, 'maxScore' => 10, 'description' => 'Clean layout, structured tabular matrices, and professional executive styling.'],
                ],
            ],
            [
                'id' => 'task_cs_03',
                'internship_id' => $internshipId,
                'task_number' => 3,
                'title' => 'CS-03: Security Tools and Lab Environment Setup',
                'short_description' => 'Configure and document your safe local cybersecurity analysis environment using Wireshark, Linux utilities, and authorized virtual training labs.',
                'background_context' => "A professional analyst requires a reliable, isolated technical toolkit. Security assessments must never be conducted directly on production environments without containment. Elena Rostova has instructed you to configure or verify your local analysis environment: installing Wireshark for network packet analysis, verifying access to a Linux terminal (via local VirtualBox, WSL, or dual-boot), and reviewing authorized training labs. If hardware constraints prevent local virtualization, you may utilize pre-sanitized lab capture files and terminal logs.",
                'instructions' => "### Objective\nSet up or verify your local cybersecurity analysis toolkit (Wireshark, Linux environment), document toolchain functionality, and establish an Environment Verification Checklist.\n\n### Authorized Toolchain Options\n- **Packet Inspection**: Wireshark (free, open source network protocol analyzer).\n- **Linux Runtime**: Ubuntu, Kali Linux, Debian, or WSL (Windows Subsystem for Linux) running in VirtualBox or native terminal.\n- **Alternative / Low-Hardware Track**: If virtual machines cannot run on your laptop, analyze the supplied system screenshots, sanitized terminal captures, and pre-recorded training lab evidence provided in this milestone.\n\n### Step-by-Step Instructions\n1. **Verify Wireshark Installation**:\n   - Install or launch Wireshark.\n   - Confirm capture interface readiness and verify protocol dissector functionality.\n2. **Verify Linux Terminal Environment**:\n   - Open a Linux terminal (Ubuntu/Kali VM, WSL, or live environment).\n   - Run baseline diagnostic commands: `uname -a` (kernel version), `whoami` (current user), `ip addr` or `ifconfig` (network interface info), and `df -h` (storage status).\n3. **Review Safe Security Testing Resources**:\n   - Review OWASP guidelines for local test apps (Juice Shop, WebGoat) and explain why testing against unauthorized live IP addresses is prohibited.\n4. **Compile Environment Setup Verification Dossier**:\n   - Capture screenshots showing Wireshark running and terminal command outputs.\n   - Document installed software versions and purpose of each tool in the analyst workflow.\n\n### Deliverables\n- Security Environment Setup Checklist & Tool Guide (`PDF` or `DOCX`)\n- Environment Verification Screenshots & Terminal Evidence (`PDF` or embedded images)\n\n### Acceptance Criteria\n- Complete verification of Wireshark and Linux terminal environments (or thorough analysis of alternative lab evidence)\n- Verified understanding of the purpose of each security analysis tool\n- Explicit adherence to safe, contained educational testing protocols",
                'estimated_hours' => '4-6 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Cybersecurity_Environment_Setup_Checklist.pdf',
                    'Security_Lab_Environment_Verification_Screenshots.pdf',
                ],
                'rubric' => [
                    ['criterion' => 'Toolchain Configuration & Verification', 'title' => 'Toolchain Configuration & Verification', 'points' => 30, 'maxScore' => 30, 'description' => 'Complete verification of Wireshark, Linux CLI, and analysis utilities with visual evidence.'],
                    ['criterion' => 'Security Toolchain Comprehension', 'title' => 'Security Toolchain Comprehension', 'points' => 25, 'maxScore' => 25, 'description' => 'Clearly explains the operational purpose and use cases for each tool in security workflows.'],
                    ['criterion' => 'Terminal Diagnostics & Command Accuracy', 'title' => 'Terminal Diagnostics & Command Accuracy', 'points' => 20, 'maxScore' => 20, 'description' => 'Executes and explains fundamental Linux environment inspection commands correctly.'],
                    ['criterion' => 'Containment & Safe Testing Protocol', 'title' => 'Containment & Safe Testing Protocol', 'points' => 15, 'maxScore' => 15, 'description' => 'Demonstrates sound understanding of isolated testing environments and legal boundaries.'],
                    ['criterion' => 'Documentation & Evidence Presentation', 'title' => 'Documentation & Evidence Presentation', 'points' => 10, 'maxScore' => 10, 'description' => 'Clear layout, legible terminal screenshots, and well-organized verification checklist.'],
                ],
            ],

            // =========================================================================
            // WEEK 2 — Networking and Operating System Security
            // =========================================================================
            [
                'id' => 'task_cs_04',
                'internship_id' => $internshipId,
                'task_number' => 4,
                'title' => 'CS-04: Understand Networking Fundamentals',
                'short_description' => 'Master IPv4 addressing, subnetting, TCP/UDP protocols, and common service ports, and construct a network protocol security matrix for NovaTech.',
                'background_context' => "You cannot defend a network you do not understand. All cyber attacks traverse network protocols, routers, and ports. Elena Rostova has instructed you to conduct a review of NovaTech Solutions' corporate network architecture. You will examine the TCP/IP stack, differentiate TCP vs UDP transmission mechanisms, analyze common service ports (21, 22, 25, 53, 80, 443, 3389, 445), and construct a Network Protocol Security Comparison Table.",
                'instructions' => "### Objective\nMaster networking fundamentals (OSI vs TCP/IP models, IP addressing, TCP vs UDP), build a network protocol security matrix, and evaluate NovaTech's network boundary security.\n\n### NovaTech Corporate Network Architecture\n- Internal Subnet: `192.168.10.0/24` (Workstations & Printers; Default Gateway `192.168.10.1`)\n- Server DMZ Subnet: `10.0.50.0/24` (Web Server `10.0.50.10`, File Server `10.0.50.20`, DC `10.0.50.5`)\n- Public IP Gateway: `203.0.113.1` (Edge Firewall with NAT)\n\n### Step-by-Step Instructions\n1. **Analyze TCP/IP Protocol Stack**:\n   - Compare the 4-layer TCP/IP model with the 7-layer OSI model.\n   - Explain the 3-way TCP handshake (`SYN -> SYN-ACK -> ACK`) and how connection state tracking prevents spoofing.\n   - Contrast TCP connection-oriented reliability with UDP connectionless speed (DNS, DHCP, streaming).\n2. **Construct Network Protocol & Port Security Table**:\n   - Columns: `Port #`, `Protocol`, `Standard Service`, `Transport (TCP/UDP)`, `Inherent Security Risk`, `Secure Alternative (e.g. HTTP:80 vs HTTPS:443; Telnet:23 vs SSH:22)`.\n   - Detail ports: 20/21 (FTP), 22 (SSH), 23 (Telnet), 25 (SMTP), 53 (DNS), 80 (HTTP), 110 (POP3), 443 (HTTPS), 445 (SMB), 3389 (RDP).\n3. **Evaluate NovaTech Subnet Architecture**:\n   - Explain why separating the Server DMZ (`10.0.50.0/24`) from Workstations (`192.168.10.0/24`) limits lateral movement.\n4. **Author Networking Security Worksheet (3–4 pages)**:\n   - Detail protocol vulnerabilities and recommend boundary filtering rules.",
                'estimated_hours' => '4-6 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'NovaTech_Networking_Fundamentals_Worksheet.pdf',
                    'Network_Protocol_and_Port_Security_Table.xlsx',
                ],
                'rubric' => [
                    ['criterion' => 'Protocol & TCP/IP Stack Accuracy', 'title' => 'Protocol & TCP/IP Stack Accuracy', 'points' => 30, 'maxScore' => 30, 'description' => 'Accurately explains TCP/IP layers, IP vs MAC addressing, and the 3-way handshake mechanism.'],
                    ['criterion' => 'TCP vs UDP Functional Comparison', 'title' => 'TCP vs UDP Functional Comparison', 'points' => 25, 'maxScore' => 25, 'description' => 'Clearly differentiates reliability vs speed trade-offs with practical service examples.'],
                    ['criterion' => 'Port & Service Security Table', 'title' => 'Port & Service Security Table', 'points' => 20, 'maxScore' => 20, 'description' => 'Comprehensive table mapping 10 core ports to security risks and encrypted alternatives.'],
                    ['criterion' => 'Network Segmentation & DMZ Analysis', 'title' => 'Network Segmentation & DMZ Analysis', 'points' => 15, 'maxScore' => 15, 'description' => 'Evaluates the defensive isolation benefits of DMZ architecture for NovaTech servers.'],
                    ['criterion' => 'Document Polish & Diagram Quality', 'title' => 'Document Polish & Diagram Quality', 'points' => 10, 'maxScore' => 10, 'description' => 'Clean layout, formatted spreadsheet tables, and clear technical explanations.'],
                ],
            ],
            [
                'id' => 'task_cs_05',
                'internship_id' => $internshipId,
                'task_number' => 5,
                'title' => 'CS-05: Explore Linux Security and Essential Commands',
                'short_description' => 'Audit Linux file permissions, user accounts, process status, and system services in a local terminal, and draft a Linux Security Command Reference.',
                'background_context' => "Linux powers the vast majority of enterprise servers, cloud infrastructure, and security appliances, including NovaTech's web server. Understanding Linux user privileges, file permissions (Read, Write, Execute), and service management is foundational for security analysts. Elena Rostova has asked you to practice essential security inspection commands in your Linux environment, evaluate file permissions, and author an enterprise Linux Security Command Guide.",
                'instructions' => "### Objective\nExecute essential Linux security inspection commands in a local terminal, audit user permissions and running processes, and compile a Linux Security Command Reference Guide.\n\n### Core Security Areas to Inspect\n1. **User and Identity Auditing**: Current user (`whoami`, `id`), active logged-in sessions (`w`, `who`, `last`), user accounts file (`/etc/passwd`), password hash storage (`/etc/shadow` - permissions check).\n2. **File Permissions & Ownership**: Navigating directories (`pwd`, `ls -la`), understanding permission strings (`-rwxr-xr--`), modifying permissions (`chmod 750`, `chmod 600`), ownership modification (`chown user:group`).\n3. **Process & Service Inspection**: Listing running processes (`ps aux`, `top`, `htop`), checking listening network ports (`ss -tulpn` or `netstat -ant`), auditing active systemd services (`systemctl status`).\n4. **Package Management & Security Updates**: Updating system repositories (`sudo apt update`), inspecting pending security patches.\n\n### Step-by-Step Instructions\n1. Open your Linux terminal (VM, WSL, or live lab).\n2. Execute each category of diagnostic commands and capture sanitized terminal outputs or screenshots.\n3. Create a test directory `/tmp/security_lab` and demonstrate: creating a sensitive file, changing its permission to read-only by owner (`chmod 400`), and proving access is denied to non-owners.\n4. Author the Linux Security Command Reference Guide explaining what each command outputs and how analysts use it during a security audit.\n\n### Deliverables\n- Linux Security Command Reference Guide (`PDF` or `DOCX`)\n- Terminal Output Verification Evidence & Permissions Lab Screenshots (`PDF` or embedded images)\n\n### Acceptance Criteria\n- Accurate documentation of essential Linux security commands across users, permissions, processes, and network ports\n- Practical demonstration of file permission modification and principle of least privilege\n- Legible terminal screenshots or command output logs verifying successful execution",
                'estimated_hours' => '4-6 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Linux_Security_Command_Reference_Guide.pdf',
                    'Linux_Permissions_and_Process_Audit_Evidence.pdf',
                ],
                'rubric' => [
                    ['criterion' => 'Command Accuracy & Breadth', 'title' => 'Command Accuracy & Breadth', 'points' => 30, 'maxScore' => 30, 'description' => 'Accurately documents and executes essential security commands across identity, files, processes, and ports.'],
                    ['criterion' => 'File Permissions & Privilege Modeling', 'title' => 'File Permissions & Privilege Modeling', 'points' => 25, 'maxScore' => 25, 'description' => 'Clearly explains octal and symbolic chmod permissions (rwx) and ownership concepts.'],
                    ['criterion' => 'Process & Network Service Auditing', 'title' => 'Process & Network Service Auditing', 'points' => 20, 'maxScore' => 20, 'description' => 'Interprets ps, top, and ss/netstat outputs to identify listening services and suspicious PIDs.'],
                    ['criterion' => 'Practical Terminal Evidence Quality', 'title' => 'Practical Terminal Evidence Quality', 'points' => 15, 'maxScore' => 15, 'description' => 'Provides clean, verified terminal transcripts or screenshots demonstrating hands-on execution.'],
                    ['criterion' => 'Document Organization & Polish', 'title' => 'Document Organization & Polish', 'points' => 10, 'maxScore' => 10, 'description' => 'Structured command cheat-sheet format with clear headings, usage examples, and security context.'],
                ],
            ],
            [
                'id' => 'task_cs_06',
                'internship_id' => $internshipId,
                'task_number' => 6,
                'title' => 'CS-06: Analyze Network Traffic Using Wireshark',
                'short_description' => 'Inspect a supplied training packet capture (PCAP) using Wireshark, analyze protocol hierarchies, examine packet headers, and detect unencrypted credentials.',
                'background_context' => "Network packets never lie. When an attacker probes or compromises an asset, traces are left in network traffic. Elena Rostova has provided a sanitized educational packet capture (`novatech_training_capture.pcap`) recorded on NovaTech's gateway network. Your assignment is to open the capture in Wireshark, review the protocol hierarchy, apply display filters, reconstruct TCP streams, and detect cleartext unencrypted HTTP credentials.",
                'instructions' => "### Objective\nAnalyze an educational network packet capture in Wireshark, apply display filters, reconstruct TCP conversations, detect unencrypted credentials, and draft a Packet Analysis Report.\n\n### Training PCAP Scenario Data\n- **Capture File**: `novatech_training_capture.pcap` (supplied educational capture)\n- **Network Parameters**: Client workstation `192.168.10.45` communicating with Internal Server `10.0.50.10` and External DNS `8.8.8.8`\n- **Observed Protocols**: ARP, DNS, TCP, HTTP, ICMP\n- **Incident Trace**: Workstation `192.168.10.45` sent an unencrypted HTTP POST request to `http://portal.novatech-solutions.local/login.php` containing plain text credentials (`username=admin`, `password=NovaAdmin2026!`).\n\n### Step-by-Step Instructions\n1. **Protocol Hierarchy Statistics**:\n   - Open the PCAP in Wireshark (or examine the supplied packet evidence table).\n   - Navigate to `Statistics -> Protocol Hierarchy` and record the percentage breakdown of TCP, UDP, DNS, and HTTP traffic.\n2. **Apply Display Filters**:\n   - Filter for DNS queries: `dns.flags.response == 0` (inspect resolved domain names).\n   - Filter for HTTP traffic: `http.request.method == \"POST\"`.\n   - Filter for specific IP conversations: `ip.addr == 192.168.10.45`.\n3. **Follow TCP Stream Analysis**:\n   - Right-click the HTTP POST packet and select `Follow -> TCP Stream`.\n   - Reconstruct the full conversation between client and server.\n   - Identify the unencrypted login URL, user-agent string, and submitted password.\n4. **Author Packet Analysis Report (3–4 pages)**:\n   - Document observed traffic flows, identify security risks of cleartext HTTP, and recommend mandatory HTTPS / TLS enforcement.\n\n### Deliverables\n- Formal Wireshark Packet Analysis Report (`PDF` or `DOCX`)\n- Packet Evidence Screenshots & Stream Reconstructions (`PDF` or embedded images)\n\n### Acceptance Criteria\n- Accurate protocol hierarchy breakdown documenting observed network traffic\n- Correct application and explanation of Wireshark display filters\n- Successful identification and documentation of cleartext credentials in HTTP POST stream\n- Clear remediation recommendation outlining TLS/HTTPS encryption implementation",
                'estimated_hours' => '5-6 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'NovaTech_Wireshark_Packet_Analysis_Report.pdf',
                    'Wireshark_Packet_Dissection_Evidence.pdf',
                ],
                'rubric' => [
                    ['criterion' => 'Packet Dissection & Protocol Analysis', 'title' => 'Packet Dissection & Protocol Analysis', 'points' => 30, 'maxScore' => 30, 'description' => 'Accurate interpretation of packet headers, frame numbers, IP endpoints, and protocol statistics.'],
                    ['criterion' => 'Wireshark Display Filter Mastery', 'title' => 'Wireshark Display Filter Mastery', 'points' => 25, 'maxScore' => 25, 'description' => 'Correct syntax and explanation for IP, DNS, and HTTP display filters.'],
                    ['criterion' => 'Cleartext Credential Detection', 'title' => 'Cleartext Credential Detection', 'points' => 20, 'maxScore' => 20, 'description' => 'Successfully reconstructs TCP stream and isolates plain text credentials transmitted over HTTP.'],
                    ['criterion' => 'Remediation & Encryption Guidance', 'title' => 'Remediation & Encryption Guidance', 'points' => 15, 'maxScore' => 15, 'description' => 'Actionable recommendations for TLS 1.3 implementation, HSTS headers, and port 80 redirection.'],
                    ['criterion' => 'Evidence Presentation & Report Polish', 'title' => 'Evidence Presentation & Report Polish', 'points' => 10, 'maxScore' => 10, 'description' => 'High quality packet screenshot callouts, structured report sections, and executive clarity.'],
                ],
            ],

            // =========================================================================
            // WEEK 3 — Web Application Security Fundamentals
            // =========================================================================
            [
                'id' => 'task_cs_07',
                'internship_id' => $internshipId,
                'task_number' => 7,
                'title' => 'CS-07: Understand HTTP, HTTPS and Web Security',
                'short_description' => 'Deconstruct HTTP request/response anatomy, analyze TLS handshakes, evaluate security headers, and assess NovaTech web server configurations.',
                'background_context' => "Web applications are the primary target for external cyber attacks. NovaTech Solutions operates an external client portal. To evaluate its security, Elena Rostova has instructed you to analyze HTTP/HTTPS communications. You will examine the structure of HTTP requests and responses, investigate status codes and methods (GET, POST, PUT, DELETE), analyze TLS encryption mechanics, and evaluate critical defensive HTTP response headers (HSTS, CSP, X-Frame-Options, X-Content-Type-Options).",
                'instructions' => "### Objective\nDeconstruct HTTP request and response structures, analyze TLS encryption, evaluate security response headers, and compile a Web Security Configuration Assessment.\n\n### Web Security Anatomy Focus Areas\n1. **HTTP Request/Response Architecture**:\n   - Request: Request line (Method, URI, HTTP Version), Headers (Host, User-Agent, Cookie, Authorization), and Body payload.\n   - Response: Status line (e.g. 200 OK, 301 Moved, 401 Unauthorized, 403 Forbidden, 404 Not Found, 500 Internal Error), Headers, and HTML/JSON Body.\n2. **HTTPS & TLS Handshake Fundamentals**:\n   - How symmetric vs asymmetric cryptography operates during a TLS 1.3 handshake.\n   - Certificate Authorities (CAs), public keys, digital signatures, and session key exchange.\n3. **Critical Defensive HTTP Headers**:\n   - `Strict-Transport-Security (HSTS)`: Enforces HTTPS connections and prevents SSL stripping.\n   - `Content-Security-Policy (CSP)`: Mitigates Cross-Site Scripting (XSS) by restricting script execution sources.\n   - `X-Frame-Options`: Prevents Clickjacking attacks by disallowing iframe embedding.\n   - `X-Content-Type-Options: nosniff`: Prevents MIME-type sniffing vulnerabilities.\n\n### Step-by-Step Instructions\n1. Use Browser Developer Tools (Network Tab) or `curl -I` on an authorized training site.\n2. Capture sample request and response headers.\n3. Build a Security Header Audit Table comparing NovaTech's current missing headers against industry best practices.\n4. Write a Web Security Assessment Report explaining how missing headers expose users to clickjacking and script injection.\n\n### Deliverables\n- HTTP / HTTPS Protocol Analysis Worksheet (`PDF` or `DOCX`)\n- Web Security Header Audit Table (`.xlsx` or embedded `PDF`)\n\n### Acceptance Criteria\n- Complete breakdown of HTTP request/response anatomy and common status codes\n- Accurate explanation of TLS asymmetric/symmetric key exchange and certificate verification\n- Comprehensive evaluation of all 4 major security headers with concrete configuration examples",
                'estimated_hours' => '4-6 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'NovaTech_HTTP_HTTPS_Security_Worksheet.pdf',
                    'Web_Security_Headers_Audit_Table.xlsx',
                ],
                'rubric' => [
                    ['criterion' => 'HTTP Protocol Anatomy & Status Codes', 'title' => 'HTTP Protocol Anatomy & Status Codes', 'points' => 30, 'maxScore' => 30, 'description' => 'Thorough explanation of request/response headers, methods, payloads, and status codes.'],
                    ['criterion' => 'TLS Cryptography & Handshake Mechanism', 'title' => 'TLS Cryptography & Handshake Mechanism', 'points' => 25, 'maxScore' => 25, 'description' => 'Accurately explains public key exchange, certificate authority validation, and symmetric session keys.'],
                    ['criterion' => 'Defensive Security Headers Evaluation', 'title' => 'Defensive Security Headers Evaluation', 'points' => 20, 'maxScore' => 20, 'description' => 'Comprehensive analysis of HSTS, CSP, X-Frame-Options, and X-Content-Type-Options.'],
                    ['criterion' => 'Vulnerability Exposure Analysis', 'title' => 'Vulnerability Exposure Analysis', 'points' => 15, 'maxScore' => 15, 'description' => 'Directly links missing headers to practical attacks (SSL stripping, clickjacking, XSS).'],
                    ['criterion' => 'Documentation Polish & Technical Layout', 'title' => 'Documentation Polish & Technical Layout', 'points' => 10, 'maxScore' => 10, 'description' => 'Professional report styling, clear header code examples, and structured tables.'],
                ],
            ],
            [
                'id' => 'task_cs_08',
                'internship_id' => $internshipId,
                'task_number' => 8,
                'title' => 'CS-08: Identify Common Web Application Vulnerabilities',
                'short_description' => 'Analyze the OWASP Top 10 web vulnerabilities, evaluate code samples of SQL Injection and XSS, and build a Vulnerability Classification Matrix.',
                'background_context' => "The Open Web Application Security Project (OWASP) Top 10 represents the globally recognized consensus on the most critical security risks facing web applications. Elena Rostova has instructed you to review the OWASP Top 10 framework, analyze real-world vulnerability scenarios that could impact NovaTech Solutions' client portal, evaluate vulnerable vs remediated code snippets, and compile an OWASP Vulnerability Classification Matrix.",
                'instructions' => "### Objective\nStudy the OWASP Top 10 vulnerabilities, analyze code mechanisms for SQL Injection, XSS, and Broken Access Control, and build a Web Vulnerability Classification Matrix.\n\n### OWASP Core Vulnerabilities to Analyze\n1. **A01: Broken Access Control**: Users accessing unauthorized admin URLs or other users' private accounts (IDOR).\n2. **A02: Cryptographic Failures**: Transmitting sensitive data over unencrypted HTTP or storing passwords with weak hashing algorithms.\n3. **A03: Injection (SQL Injection)**: Malicious SQL statements inserted into user input fields (e.g. `' OR '1'='1`) manipulating backend queries.\n4. **A04: Insecure Design**: Flaws in business logic (e.g. infinite password guessing attempts without rate limiting).\n5. **A05: Security Misconfiguration**: Default passwords, directory listing enabled, detailed server error stack traces displayed to users.\n6. **A07: Identification and Authentication Failures**: Permitting weak passwords, session fixation, lack of Multi-Factor Authentication (MFA).\n\n### Step-by-Step Instructions\n1. **Analyze Vulnerable Code Snippets**:\n   - Review a vulnerable PHP SQL query: `\$sql = \"SELECT * FROM users WHERE user='\" . \$_POST['username'] . \"'\";`.\n   - Contrast with secure parameterized prepared statements: `\$stmt = \$pdo->prepare('SELECT * FROM users WHERE user = :user');`.\n2. **Analyze Cross-Site Scripting (XSS)**:\n   - Contrast Reflected vs Stored XSS and explain how output encoding (`htmlspecialchars()`) neutralizes script execution.\n3. **Construct Vulnerability Classification Matrix**:\n   - Columns: `OWASP Category`, `Vulnerability Title`, `Attack Mechanism`, `Potential Business Impact`, `Primary Remediation Control`.\n4. **Author Web Vulnerability Synthesis Report (3–4 pages)**:\n   - Detail impact scenarios for NovaTech Solutions.",
                'estimated_hours' => '4-6 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'OWASP_Web_Vulnerabilities_Analysis_Report.pdf',
                    'OWASP_Top_10_Classification_Matrix.xlsx',
                ],
                'rubric' => [
                    ['criterion' => 'OWASP Top 10 Framework Comprehension', 'title' => 'OWASP Top 10 Framework Comprehension', 'points' => 30, 'maxScore' => 30, 'description' => 'Thorough, accurate understanding of top web security risks including injection and broken access control.'],
                    ['criterion' => 'Code-Level Vulnerability Analysis', 'title' => 'Code-Level Vulnerability Analysis', 'points' => 25, 'maxScore' => 25, 'description' => 'Clearly explains how unvalidated concatenation causes SQLi and how prepared statements remediate it.'],
                    ['criterion' => 'XSS & Client-Side Risk Evaluation', 'title' => 'XSS & Client-Side Risk Evaluation', 'points' => 20, 'maxScore' => 20, 'description' => 'Differentiates Reflected, Stored, and DOM XSS and explains context-aware output encoding.'],
                    ['criterion' => 'Remediation Controls & Defense-in-Depth', 'title' => 'Remediation Controls & Defense-in-Depth', 'points' => 15, 'maxScore' => 15, 'description' => 'Proposes practical, multi-layered defensive controls (input validation, least privilege, CSP).'],
                    ['criterion' => 'Matrix Quality & Report Polish', 'title' => 'Matrix Quality & Report Polish', 'points' => 10, 'maxScore' => 10, 'description' => 'Well-organized classification matrix, clean code block formatting, and executive clarity.'],
                ],
            ],
            [
                'id' => 'task_cs_09',
                'internship_id' => $internshipId,
                'task_number' => 9,
                'title' => 'CS-09: Perform a Safe Web Security Assessment in a Local Lab',
                'short_description' => 'Inspect an authorized local training web application (or supplied sanitized HTTP request/response dataset) and document web security findings.',
                'background_context' => "Practical security assessment requires hands-on investigation under strict containment. Elena Rostova has authorized you to conduct a baseline security inspection of an intentionally vulnerable training application in your local lab (e.g. OWASP Juice Shop, DVWA, or our supplied sanitized HTTP dataset). You will use browser developer tools to inspect client-side JavaScript, observe unvalidated inputs, verify password policy enforcement, and document your findings without touching any unauthorized systems.",
                'instructions' => "### Objective\nExecute a safe, contained web application inspection in a local lab (or examine supplied sanitized web inspection captures), identify 4 distinct security weaknesses, and draft a Local Lab Assessment Report.\n\n### Strict Authorization Notice\nAll assessment activities must be conducted solely against your local loopback address (`http://localhost` or `http://127.0.0.1`) running an authorized training app, or by analyzing the sanitized training dataset provided below. NEVER point testing tools at external websites or unauthorized IPs.\n\n### Lab Inspection Focus Areas\n1. **Finding 1: Verbose Server Error Stack Trace**: Submitting special characters into a search field causes the web server to return a raw PHP/SQL database error exposing table names and internal directory paths.\n2. **Finding 2: Missing Rate Limiting on Login**: Attempting 10 rapid incorrect password submissions returns no lockout, CAPTCHA, or throttle delay.\n3. **Finding 3: Sensitive Data in Client-Side JavaScript**: Inspecting browser Developer Tools (Sources/Debugger tab) reveals hardcoded internal API endpoints and developer comments.\n4. **Finding 4: Insecure Direct Object Reference (IDOR) Potential**: Inspecting URL parameters (`/invoice.php?id=104`) suggests lack of authorization checks when altering the ID parameter.\n\n### Step-by-Step Instructions\n1. Open your local training application or analyze the provided sanitized inspection logs.\n2. Document each finding with: Description, Steps to Reproduce, Evidence (screenshots or HTTP headers), Severity, and Remediation.\n3. Author the formal Local Lab Web Security Assessment Report.\n\n### Deliverables\n- Local Lab Web Security Assessment Report (`PDF` or `DOCX`)\n- Sanitized Lab Inspection Screenshots & Evidence (`PDF` or embedded images)\n\n### Acceptance Criteria\n- Complete documentation of 4 distinct security weaknesses discovered in the authorized lab\n- Detailed steps to reproduce with sanitized screenshots or HTTP request/response snippets\n- Explicit adherence to safe testing boundaries and zero testing of external networks",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'NovaTech_Local_Lab_Web_Security_Report.pdf',
                    'Local_Lab_Inspection_Evidence_Screenshots.pdf',
                ],
                'rubric' => [
                    ['criterion' => 'Safe Lab Protocol & Authorization Compliance', 'title' => 'Safe Lab Protocol & Authorization Compliance', 'points' => 30, 'maxScore' => 30, 'description' => 'Strict containment to local authorized environment; zero unauthorized network traffic.'],
                    ['criterion' => 'Vulnerability Identification & Reproducibility', 'title' => 'Vulnerability Identification & Reproducibility', 'points' => 25, 'maxScore' => 25, 'description' => 'Accurately discovers and documents 4 distinct weaknesses with reproducible steps.'],
                    ['criterion' => 'Technical Evidence Quality', 'title' => 'Technical Evidence Quality', 'points' => 20, 'maxScore' => 20, 'description' => 'Provides clear screenshots, HTTP request/response snippets, and developer console traces.'],
                    ['criterion' => 'Remediation Recommendations', 'title' => 'Remediation Recommendations', 'points' => 15, 'maxScore' => 15, 'description' => 'Offers practical, secure coding and configuration fixes for each observed weakness.'],
                    ['criterion' => 'Report Structure & Technical Polish', 'title' => 'Report Structure & Technical Polish', 'points' => 10, 'maxScore' => 10, 'description' => 'Adheres to formal consulting vulnerability reporting standards with clear headings.'],
                ],
            ],

            // =========================================================================
            // WEEK 4 — Vulnerability Assessment and Risk Management
            // =========================================================================
            [
                'id' => 'task_cs_10',
                'internship_id' => $internshipId,
                'task_number' => 10,
                'title' => 'CS-10: Conduct a Vulnerability Assessment in a Training Lab',
                'short_description' => 'Analyze a supplied vulnerability scan report for NovaTech Solutions, parse open ports and outdated services, and compile a Raw Findings Register.',
                'background_context' => "Automated vulnerability scanners generate voluminous technical data that security analysts must parse, filter, and validate. False positives are common, and raw scanner output must be translated into meaningful findings. Elena Rostova has provided the sanitized output of a network vulnerability scan (`novatech_internal_scan.xml` / report) conducted on NovaTech Solutions' server DMZ. Your task is to analyze the scan output, identify affected assets, catalog exposed ports, and build a Raw Findings Register.",
                'instructions' => "### Objective\nParse an automated vulnerability scan report, eliminate false positives, catalog affected host IP addresses and ports, and compile a structured Raw Findings Register.\n\n### Supplied Vulnerability Scan Findings (NovaTech Server DMZ)\n1. **Host `10.0.50.10` (Web Server)**:\n   - Port 80/TCP Open: Apache HTTPD 2.4.41 (Outdated; vulnerable to CVE-2021-41773 path traversal / RCE).\n   - Port 443/TCP Open: OpenSSL 1.1.1 (Supports deprecated TLS 1.0 and TLS 1.1 ciphers).\n2. **Host `10.0.50.20` (File Server)**:\n   - Port 445/TCP Open: Microsoft Windows SMBv1 protocol enabled (Critical vulnerability to EternalBlue / SMB exploits).\n   - Port 3389/TCP Open: Remote Desktop Protocol (RDP) accessible without Network Level Authentication (NLA).\n3. **Host `10.0.50.5` (Domain Controller)**:\n   - Port 88/TCP Open: Kerberos authentication service active.\n   - Port 389/TCP Open: LDAP directory service permitting unencrypted simple bind requests.\n\n### Step-by-Step Instructions\n1. Review the scan data and verify host IP addresses, hostnames, and operating systems.\n2. Build the Raw Findings Register in Excel detailing: Finding ID, Host IP, Port/Protocol, CVE Identifier (if applicable), Vulnerability Name, Scanner Severity Rating, and Description.\n3. Validate Findings: Differentiate genuine exploitable risks from informational service banners.\n4. Write a Scan Analysis Memorandum explaining the scan methodology and data validation process.\n\n### Deliverables\n- Raw Findings Register Workbook (`.xlsx`)\n- Vulnerability Scan Analysis Memorandum (`PDF` or `DOCX`)\n\n### Acceptance Criteria\n- Complete cataloging of all 6 vulnerabilities across the 3 target hosts\n- Proper identification of CVE numbers, affected ports, and service versions\n- Clear distinction between actionable security risks and informational scanner notices",
                'estimated_hours' => '4-6 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'NovaTech_Raw_Findings_Register.xlsx',
                    'Vulnerability_Scan_Analysis_Memorandum.pdf',
                ],
                'rubric' => [
                    ['criterion' => 'Scan Output Parsing & Asset Mapping', 'title' => 'Scan Output Parsing & Asset Mapping', 'points' => 30, 'maxScore' => 30, 'description' => 'Flawless extraction of host IPs, open ports, software versions, and vulnerability descriptions.'],
                    ['criterion' => 'CVE Correlation & Technical Rigor', 'title' => 'CVE Correlation & Technical Rigor', 'points' => 25, 'maxScore' => 25, 'description' => 'Accurately correlates outdated services (Apache 2.4.41, SMBv1) with specific known CVEs.'],
                    ['criterion' => 'Validation & False Positive Filtering', 'title' => 'Validation & False Positive Filtering', 'points' => 20, 'maxScore' => 20, 'description' => 'Demonstrates critical thinking by distinguishing exploitable flaws from informational banners.'],
                    ['criterion' => 'Methodology & Assessment Context', 'title' => 'Methodology & Assessment Context', 'points' => 15, 'maxScore' => 15, 'description' => 'Clearly explains vulnerability assessment phases, scanning parameters, and limitations.'],
                    ['criterion' => 'Register Organization & Formatting', 'title' => 'Register Organization & Formatting', 'points' => 10, 'maxScore' => 10, 'description' => 'Clean spreadsheet layout, auto-filters, frozen header rows, and professional styling.'],
                ],
            ],
            [
                'id' => 'task_cs_11',
                'internship_id' => $internshipId,
                'task_number' => 11,
                'title' => 'CS-11: Classify Vulnerabilities Using CVSS Concepts',
                'short_description' => 'Calculate CVSS v3.1 base metrics for 6 NovaTech vulnerabilities, categorize severity levels, and model business risk prioritization.',
                'background_context' => "Subjective severity labels like 'critical' or 'moderate' cause disagreements between security teams and IT departments. The Common Vulnerability Scoring System (CVSS v3.1) provides an open mathematical framework to calculate objective vulnerability scores from 0.0 to 10.0. Elena Rostova has asked you to evaluate the 6 vulnerabilities discovered on NovaTech Solutions' servers, compute their CVSS Base Metric vectors, categorize them into severity tiers, and model remediation priorities.",
                'instructions' => "### Objective\nCalculate CVSS v3.1 Base Metrics for 6 NovaTech vulnerabilities, generate CVSS vector strings, assign severity tiers (Low, Medium, High, Critical), and build a Risk Prioritization Model.\n\n### CVSS v3.1 Base Metric Dimensions\n1. **Exploitability Metrics**:\n   - **Attack Vector (AV)**: Network (N), Adjacent (A), Local (L), Physical (P)\n   - **Attack Complexity (AC)**: Low (L), High (H)\n   - **Privileges Required (PR)**: None (N), Low (L), High (H)\n   - **User Interaction (UI)**: None (N), Required (R)\n   - **Scope (S)**: Unchanged (U), Changed (C)\n2. **Impact Metrics**:\n   - **Confidentiality Impact (C)**: None (N), Low (L), High (H)\n   - **Integrity Impact (I)**: None (N), Low (L), High (H)\n   - **Availability Impact (A)**: None (N), Low (L), High (H)\n3. **CVSS v3.1 Severity Rating Scale**:\n   - None (0.0), Low (0.1–3.9), Medium (4.0–6.9), High (7.0–8.9), Critical (9.0–10.0)\n\n### Step-by-Step Instructions\n1. Calculate the CVSS Base Score and vector string for each of the 6 vulnerabilities identified in Task CS-10 (e.g. Apache Path Traversal, SMBv1, Deprecated TLS, Insecure LDAP, RDP without NLA, Cleartext HTTP).\n2. Build a CVSS Classification Spreadsheet showing individual metric selections, calculated scores, and vector strings.\n3. Model remediation prioritization: Explain why an unauthenticated remote code execution vulnerability (CVSS 9.8) must be remediated within 24 hours, whereas weak TLS ciphers (CVSS 5.3) can be scheduled for the monthly maintenance window.\n4. Write a CVSS Scoring Rationale Report explaining your metric choices.\n\n### Deliverables\n- CVSS v3.1 Vulnerability Classification Workbook (`.xlsx`)\n- CVSS Scoring Rationale & Severity Report (`PDF` or `DOCX`)\n\n### Acceptance Criteria\n- Complete CVSS v3.1 metric evaluation and vector strings for all 6 vulnerabilities\n- Correct assignment of severity tiers according to the official CVSS scale\n- Logical, evidence-backed justification for every Base Metric score selection",
                'estimated_hours' => '4-6 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'NovaTech_CVSS_Vulnerability_Classification.xlsx',
                    'CVSS_Scoring_Rationale_Report.pdf',
                ],
                'rubric' => [
                    ['criterion' => 'CVSS v3.1 Metric Calculation Precision', 'title' => 'CVSS v3.1 Metric Calculation Precision', 'points' => 30, 'maxScore' => 30, 'description' => 'Accurately evaluates Exploitability (AV, AC, PR, UI) and Impact (C, I, A) metrics with valid vector strings.'],
                    ['criterion' => 'Severity Tier Categorization', 'title' => 'Severity Tier Categorization', 'points' => 25, 'maxScore' => 25, 'description' => 'Correctly categorizes scores into Critical (9.0-10), High (7.0-8.9), Medium (4.0-6.9), and Low (0.1-3.9).'],
                    ['criterion' => 'Scoring Rationale & Technical Justification', 'title' => 'Scoring Rationale & Technical Justification', 'points' => 20, 'maxScore' => 20, 'description' => 'Thorough technical justification for metric selections based on actual exploit requirements.'],
                    ['criterion' => 'Remediation Prioritization Strategy', 'title' => 'Remediation Prioritization Strategy', 'points' => 15, 'maxScore' => 15, 'description' => 'Establishes sensible Service Level Agreements (SLAs) for patch turnaround based on CVSS severity.'],
                    ['criterion' => 'Spreadsheet Usability & Polish', 'title' => 'Spreadsheet Usability & Polish', 'points' => 10, 'maxScore' => 10, 'description' => 'Clean table formatting, conditional color formatting matching CVSS severity, and clear labels.'],
                ],
            ],
            [
                'id' => 'task_cs_12',
                'internship_id' => $internshipId,
                'task_number' => 12,
                'title' => 'CS-12: Prepare a Vulnerability Assessment Report',
                'short_description' => 'Author a professional Vulnerability Assessment Report for NovaTech Solutions leadership, including Executive Summary, Findings, Risk Ratings, and Remediation Roadmap.',
                'background_context' => "Technical scan numbers are useless to a client if they are not communicated effectively. NovaTech Solutions' executive leadership needs a formal Vulnerability Assessment Report. The report must translate complex technical findings into clear business risk terms, provide an executive summary for non-technical executives, and deliver a detailed remediation roadmap for the IT administration team. Elena Rostova has tasked you with authoring this milestone consulting report.",
                'instructions' => "### Objective\nAuthor an executive-level Vulnerability Assessment Report for NovaTech Solutions synthesizing the findings from Tasks CS-10 and CS-11 into a formal consulting document.\n\n### Report Sectional Requirements\n1. **Executive Summary (1 Page)**: Assessment scope, overall security posture rating, high-level risk summary, and key recommendations.\n2. **Assessment Methodology & Scope (1 Page)**: Assessment boundaries (Server DMZ `10.0.50.0/24`), tools utilized, and limitations.\n3. **Summary Risk Dashboard**: Chart/table of vulnerabilities by severity (e.g. 2 Critical, 2 High, 2 Medium).\n4. **Detailed Technical Findings (3–4 Pages)**: For each vulnerability, document:\n   - Finding Title & CVSS v3.1 Score\n   - Affected Asset (Host IP, Port, Service)\n   - Description of the Flaw\n   - Business Impact (Potential Breach Scenario)\n   - Step-by-Step Remediation Instructions (e.g. registry key to disable SMBv1, Apache update commands)\n5. **Remediation Roadmap & Patch SLA Schedule**: Immediate (24-48 hrs), Short-Term (14 days), and Routine (30 days).\n\n### Step-by-Step Instructions\n1. Compile and format all technical findings from earlier milestones.\n2. Draft the executive summary in professional, non-alarmist business prose.\n3. Detail exact configuration and patching instructions for IT administrators.\n4. Format into a publication-ready consulting document.\n\n### Deliverables\n- Formal Vulnerability Assessment Report (`PDF` or `DOCX`, 6–8 pages)\n- Executive Summary Presentation Briefing (`PDF` or `DOCX`)\n\n### Acceptance Criteria\n- Complete coverage of all 5 mandatory report sections\n- Detailed technical findings with accurate CVSS scores and specific remediation steps\n- Professional executive consulting layout, typography, and clear severity callouts",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'NovaTech_Vulnerability_Assessment_Report.pdf',
                    'Vulnerability_Assessment_Executive_Summary.pdf',
                ],
                'rubric' => [
                    ['criterion' => 'Report Architecture & Completeness', 'title' => 'Report Architecture & Completeness', 'points' => 30, 'maxScore' => 30, 'description' => 'Comprehensive 6-8 page report covering Executive Summary, Scope, Findings, and Remediation.'],
                    ['criterion' => 'Technical Findings Rigor & Accuracy', 'title' => 'Technical Findings Rigor & Accuracy', 'points' => 25, 'maxScore' => 25, 'description' => 'Accurate description of vulnerabilities, affected assets, CVSS vectors, and business impact.'],
                    ['criterion' => 'Actionable Remediation Guidance', 'title' => 'Actionable Remediation Guidance', 'points' => 20, 'maxScore' => 20, 'description' => 'Concrete, executable configuration steps and patch guidance for IT administration staff.'],
                    ['criterion' => 'Remediation SLA & Prioritization Roadmap', 'title' => 'Remediation SLA & Prioritization Roadmap', 'points' => 15, 'maxScore' => 15, 'description' => 'Sensible prioritization schedule balancing security urgency against operational stability.'],
                    ['criterion' => 'Professional Presentation & Executive Tone', 'title' => 'Professional Presentation & Executive Tone', 'points' => 10, 'maxScore' => 10, 'description' => 'Publication-quality formatting, severity badge callouts, clean tables, and executive prose.'],
                ],
            ],

            // =========================================================================
            // WEEK 5 — Security Monitoring and Threat Analysis
            // =========================================================================
            [
                'id' => 'task_cs_13',
                'internship_id' => $internshipId,
                'task_number' => 13,
                'title' => 'CS-13: Understand Security Logs and Monitoring',
                'short_description' => 'Analyze Windows Event Logs and Linux Syslog formats, identify critical event IDs (4624, 4625), and construct a Security Log Audit Reference.',
                'background_context' => "Prevention will eventually fail; detection is mandatory. Security Information and Event Management (SIEM) systems rely on continuous log analysis to detect intrusions. Elena Rostova has instructed you to review security log formats across Windows Active Directory and Linux servers. You will inspect standard event log schemas, understand timestamp synchronization (UTC vs local time), analyze critical Windows Event IDs (4624 successful login, 4625 failed login, 4720 user created), and compile a Log Analysis Reference Guide.",
                'instructions' => "### Objective\nDeconstruct Windows Security Event Logs and Linux Syslog formats, map key event IDs, evaluate log retention and time synchronization requirements, and author a Log Analysis Reference Guide.\n\n### Key Log Architectures to Study\n1. **Windows Security Event Logs**:\n   - Event ID `4624`: An account was successfully logged on (Logon Types: 2=Interactive, 3=Network, 10=RemoteInteractive/RDP).\n   - Event ID `4625`: An account failed to log on (Sub-status codes: `0xC000006A` wrong password, `0xC0000064` user does not exist).\n   - Event ID `4672`: Special privileges assigned to new logon (Admin rights granted).\n   - Event ID `4720`: A user account was created.\n   - Event ID `1102`: The audit log was cleared (high indicator of malicious evasion).\n2. **Linux Syslog & Auth Logs (`/var/log/auth.log` or `/var/log/secure`)**:\n   - `sshd: Failed password for invalid user ... from ... port ... ssh2`\n   - `sshd: Accepted publickey for ... from ... port ... ssh2`\n   - `sudo: ... : COMMAND=...` (privileged command execution tracing)\n\n### Step-by-Step Instructions\n1. Analyze sample Windows event log extracts and Linux auth log lines.\n2. Detail why Network Time Protocol (NTP) synchronization is critical when correlating events across multiple servers.\n3. Build a Security Log Event Reference Table mapping event IDs to threat detection indicators.\n4. Draft a Log Monitoring & Retention Guidelines memorandum.",
                'estimated_hours' => '4-6 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Security_Log_Monitoring_and_Event_Reference_Guide.pdf',
                    'Security_Event_ID_Detection_Table.xlsx',
                ],
                'rubric' => [
                    ['criterion' => 'Log Schema & Event ID Comprehension', 'title' => 'Log Schema & Event ID Comprehension', 'points' => 30, 'maxScore' => 30, 'description' => 'Thorough, accurate understanding of Windows 4624, 4625, 4672, 4720 and Linux auth.log formats.'],
                    ['criterion' => 'Logon Type & Authentication Context', 'title' => 'Logon Type & Authentication Context', 'points' => 25, 'maxScore' => 25, 'description' => 'Correctly differentiates Logon Type 2 (Interactive/Console), Type 3 (Network/SMB), and Type 10 (RDP).'],
                    ['criterion' => 'Time Synchronization & Log Integrity', 'title' => 'Time Synchronization & Log Integrity', 'points' => 20, 'maxScore' => 20, 'description' => 'Articulates why NTP time accuracy and append-only log storage are mandatory for forensics.'],
                    ['criterion' => 'Threat Detection Indicators', 'title' => 'Threat Detection Indicators', 'points' => 15, 'maxScore' => 15, 'description' => 'Directly links specific log patterns to brute-force, account creation, and audit tampering threats.'],
                    ['criterion' => 'Reference Guide Layout & Polish', 'title' => 'Reference Guide Layout & Polish', 'points' => 10, 'maxScore' => 10, 'description' => 'Clean reference cheat-sheet format, clear tables, and executive presentation quality.'],
                ],
            ],
            [
                'id' => 'task_cs_14',
                'internship_id' => $internshipId,
                'task_number' => 14,
                'title' => 'CS-14: Analyze Security Logs and Identify Suspicious Activity',
                'short_description' => 'Analyze a supplied 75-record authentication log dataset from NovaTech, detect brute-force attacks and off-hours anomalies, and build an Excel triage dashboard.',
                'background_context' => "Automated attacker scripts launch password spraying and brute-force attempts continuously against internet-facing servers. Elena Rostova has provided an educational dataset of 75 authentication log records (`novatech_auth_events.csv`) collected from NovaTech's perimeter server. Your task is to ingest the logs into Excel, analyze timestamp patterns and source IP addresses, detect automated brute-force attacks, identify compromised accounts, and compile an Authentication Incident Analysis Report.",
                'instructions' => "### Objective\nTriage a 75-record authentication dataset in Excel, detect brute-force patterns and anomalous off-hours access, isolate malicious IP addresses, and write an incident triage report.\n\n### Supplied Authentication Log Dataset Parameters\n- **Log Dataset**: 75 sequential authentication events (AUTH-1001 to AUTH-1075) over a 48-hour window.\n- **Fields**: `Timestamp`, `Event_ID`, `Target_User`, `Source_IP`, `Logon_Type`, `Status_Result (SUCCESS / FAILURE)`, `Failure_Reason`.\n- **Key Threat Scenarios Embedded in Data**:\n  1. Brute-Force SSH/RDP Probe: IP `203.0.113.88` launched 38 rapid failed login attempts (Event 4625) against accounts `root`, `admin`, `guest`, and `user` between 02:15 AM and 02:22 AM.\n  2. Targeted Password Guessing: Account `jcarter` suffered 8 consecutive failed logins from external IP `198.51.100.14`.\n  3. Successful Compromise / Anomaly: At 03:42 AM, account `jcarter` successfully authenticated (Event 4624, Logon Type 10) from foreign IP `198.51.100.14`, followed immediately by admin privilege escalation (Event 4672).\n\n### Step-by-Step Instructions\n1. Ingest the dataset into Excel and format timestamps and status codes.\n2. Apply pivot tables and filtering to calculate: Total Failures vs Successes by Source IP; Top targeted usernames.\n3. Build an Authentication Triage Spreadsheet highlighting suspicious bursts.\n4. Write the Authentication Security Analysis Report documenting the attack progression.\n\n### Deliverables\n- Authentication Log Analysis Workbook (`.xlsx`)\n- Authentication Incident Triage & Evidence Report (`PDF` or `DOCX`)\n\n### Acceptance Criteria\n- Complete parsing and statistical breakdown of all 75 log records\n- Precise identification of the brute-force source IP and targeted accounts\n- Accurate detection of the successful compromise event for user `jcarter` at 03:42 AM\n- Clear immediate containment recommendations (firewall IP blocking, account password reset)",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'NovaTech_Authentication_Log_Analysis.xlsx',
                    'Authentication_Incident_Triage_Report.pdf',
                ],
                'rubric' => [
                    ['criterion' => 'Log Triage & Pattern Detection', 'title' => 'Log Triage & Pattern Detection', 'points' => 30, 'maxScore' => 30, 'description' => 'Accurately isolates high-frequency brute-force attempts and anomalous off-hours logins.'],
                    ['criterion' => 'Compromised Account Identification', 'title' => 'Compromised Account Identification', 'points' => 25, 'maxScore' => 25, 'description' => 'Correctly identifies successful unauthorized login for account jcarter following password guessing.'],
                    ['criterion' => 'Pivot Table & Statistical Summarization', 'title' => 'Pivot Table & Statistical Summarization', 'points' => 20, 'maxScore' => 20, 'description' => 'Spreadsheet models failure frequencies by IP and user with clear charts and conditional formatting.'],
                    ['criterion' => 'Incident Containment Recommendations', 'title' => 'Incident Containment Recommendations', 'points' => 15, 'maxScore' => 15, 'description' => 'Proposes immediate, actionable defensive steps (IP banning, credential revocation, MFA enforcement).'],
                    ['criterion' => 'Evidence Presentation & Report Polish', 'title' => 'Evidence Presentation & Report Polish', 'points' => 10, 'maxScore' => 10, 'description' => 'Executive-grade report formatting, structured event evidence tables, and clear analysis tone.'],
                ],
            ],
            [
                'id' => 'task_cs_15',
                'internship_id' => $internshipId,
                'task_number' => 15,
                'title' => 'CS-15: Investigate a Simulated Security Incident',
                'short_description' => 'Investigate a simulated account compromise on NovaTech network, reconstruct the chronological incident timeline, and determine blast radius.',
                'background_context' => "Following the suspicious authentication activity identified in Task CS-14, NovaTech's IT administrator reported unexpected outbound connections and modified file timestamps on File Server `FS-01`. Elena Rostova has declared a formal simulated security incident investigation. You will review the correlated incident evidence packet, construct a minute-by-minute Incident Timeline, assess the blast radius of affected systems, and author an Initial Incident Investigation Report.",
                'instructions' => "### Objective\nInvestigate a simulated multi-stage security incident at NovaTech Solutions, construct a chronological Incident Timeline, determine affected assets, and draft an Initial Investigation Report.\n\n### Correlated Incident Evidence Packet\n- **Phase 1 (External Reconnaissance & Brute Force)**: 02:15 AM - 02:22 AM: IP `203.0.113.88` attacks external gateway.\n- **Phase 2 (Credential Compromise)**: 03:42 AM: External IP `198.51.100.14` logs into remote VPN with valid credentials for employee `jcarter`.\n- **Phase 3 (Privilege Escalation)**: 03:45 AM: Process `powershell.exe` executed under `jcarter` context with elevated privileges; local admin group queried.\n- **Phase 4 (Lateral Movement)**: 04:02 AM: SMB session established from workstation `192.168.10.45` to File Server `10.0.50.20` (`FS-01`) accessing sensitive client contracts directory.\n- **Phase 5 (Data Staging / Exfiltration Attempt)**: 04:18 AM: Archive `client_records.zip` created in `/tmp`; 120MB outbound connection initiated to external IP `198.51.100.14`.\n\n### Step-by-Step Instructions\n1. Review all evidence artifacts and verify time synchronization.\n2. Construct the chronological Incident Timeline table (Timestamp, Stage, System Affected, Action Observed, Evidence Source).\n3. Assess the Blast Radius: Identify all compromised accounts (`jcarter`), affected endpoints (workstation `192.168.10.45`, file server `10.0.50.20`), and potentially exposed data.\n4. Formulate immediate containment actions (isolate workstation from LAN, revoke VPN tokens, kill active SMB sessions).\n5. Author the Initial Incident Investigation Report.\n\n### Deliverables\n- Initial Incident Investigation Report (`PDF` or `DOCX`, 4–5 pages)\n- Chronological Incident Timeline Schedule (`.xlsx` or embedded `PDF` table)\n\n### Acceptance Criteria\n- Complete, chronologically ordered incident timeline reconstructing all 5 attack phases\n- Accurate blast radius evaluation identifying compromised accounts, systems, and data\n- Sound tactical containment recommendations preventing further exfiltration",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'NovaTech_Initial_Incident_Investigation_Report.pdf',
                    'Chronological_Incident_Timeline_Schedule.xlsx',
                ],
                'rubric' => [
                    ['criterion' => 'Timeline Reconstruction & Forensic Logic', 'title' => 'Timeline Reconstruction & Forensic Logic', 'points' => 30, 'maxScore' => 30, 'description' => 'Flawless chronological reconstruction mapping brute force, VPN compromise, lateral movement, and staging.'],
                    ['criterion' => 'Blast Radius & Impact Assessment', 'title' => 'Blast Radius & Impact Assessment', 'points' => 25, 'maxScore' => 25, 'description' => 'Thorough evaluation of compromised accounts, traversed endpoints, and exposed confidential data.'],
                    ['criterion' => 'Evidence Correlation & Synthesis', 'title' => 'Evidence Correlation & Synthesis', 'points' => 20, 'maxScore' => 20, 'description' => 'Synthesizes authentication logs, process executions, and network connections into unified narrative.'],
                    ['criterion' => 'Immediate Containment Protocols', 'title' => 'Immediate Containment Protocols', 'points' => 15, 'maxScore' => 15, 'description' => 'Proposes decisive, realistic containment steps (network isolation, session termination, token revocation).'],
                    ['criterion' => 'Report Architecture & Investigative Polish', 'title' => 'Report Architecture & Investigative Polish', 'points' => 10, 'maxScore' => 10, 'description' => 'Professional incident report formatting, clear forensic timeline tables, and executive clarity.'],
                ],
            ],

            // =========================================================================
            // WEEK 6 — Incident Response and Security Operations
            // =========================================================================
            [
                'id' => 'task_cs_16',
                'internship_id' => $internshipId,
                'task_number' => 16,
                'title' => 'CS-16: Understand the Incident Response Lifecycle',
                'short_description' => 'Study the 6-phase Incident Response Lifecycle (NIST SP 800-61 / SANS) and illustrate lifecycle application to the NovaTech incident.',
                'background_context' => "Handling a cyber attack in an ad-hoc, panicked manner leads to deleted evidence, incomplete containment, and repeated reinfections. Professional security operations follow standardized incident response frameworks, primarily NIST Special Publication 800-61 and the SANS 6-Phase Model. Elena Rostova has instructed you to study the Incident Response Lifecycle (Preparation, Detection & Analysis, Containment, Eradication, Recovery, Post-Incident Activity) and map the NovaTech compromise across all 6 phases.",
                'instructions' => "### Objective\nMaster the 6-phase Incident Response Lifecycle, map each phase to the NovaTech Solutions security incident, and design an Incident Response Workflow Diagram.\n\n### The 6-Phase Incident Response Lifecycle (NIST / SANS)\n1. **Phase 1: Preparation**: Establishing security tools, trained personnel, communication channels, baseline backups, and policies before an attack occurs.\n2. **Phase 2: Detection & Analysis**: Identifying deviations from normal baselines, parsing alerts, validating indicators of compromise (IoCs), and scoping incident severity.\n3. **Phase 3: Containment**: Limiting damage and preventing lateral expansion (Short-term containment: network cable pull/segmentation; Long-term containment: rebuilding clean subnets).\n4. **Phase 4: Eradication**: Eliminating malware, closing backdoors, revoking compromised credentials, and removing attacker persistence mechanisms.\n5. **Phase 5: Recovery**: Restoring systems to clean production operations, validating system integrity, enhanced monitoring, and staged reconnect.\n6. **Phase 6: Post-Incident Activity (Lessons Learned)**: Analyzing root causes, documenting executive post-mortem, and updating defenses to prevent recurrence.\n\n### Step-by-Step Instructions\n1. Explain the operational requirements and challenges of each of the 6 phases.\n2. Apply each phase specifically to the NovaTech Solutions account compromise.\n3. Construct an Incident Response Lifecycle Diagram or Flowchart mapping decision gates.\n4. Author an Incident Response Framework Assessment Report (3–4 pages).\n\n### Deliverables\n- Incident Response Lifecycle Analysis Document (`PDF` or `DOCX`)\n- Incident Response Workflow Diagram / Flowchart (`PDF` or embedded image)\n\n### Acceptance Criteria\n- Accurate explanation of all 6 phases of the NIST SP 800-61 / SANS lifecycle\n- Concrete, realistic application of each phase to the NovaTech account compromise scenario\n- Clean visual diagram illustrating the cyclical relationship and feedback loop between post-incident lessons and preparation",
                'estimated_hours' => '4-6 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Incident_Response_Lifecycle_Analysis.pdf',
                    'NovaTech_IR_Lifecycle_Workflow_Diagram.pdf',
                ],
                'rubric' => [
                    ['criterion' => 'Framework Comprehension & Sequence', 'title' => 'Framework Comprehension & Sequence', 'points' => 30, 'maxScore' => 30, 'description' => 'Flawless comprehension of NIST SP 800-61 / SANS phases from Preparation through Lessons Learned.'],
                    ['criterion' => 'Scenario Application & Contextual Depth', 'title' => 'Scenario Application & Contextual Depth', 'points' => 25, 'maxScore' => 25, 'description' => 'Applies each lifecycle stage directly to the NovaTech incident (containment, eradication, recovery).'],
                    ['criterion' => 'Evidence Preservation & Forensics Rationale', 'title' => 'Evidence Preservation & Forensics Rationale', 'points' => 20, 'maxScore' => 20, 'description' => 'Explains how proper containment protects volatile RAM and forensic evidence for investigation.'],
                    ['criterion' => 'Workflow Diagram & Visual Architecture', 'title' => 'Workflow Diagram & Visual Architecture', 'points' => 15, 'maxScore' => 15, 'description' => 'Clear visual diagram mapping operational decision points and post-incident feedback loops.'],
                    ['criterion' => 'Document Polish & Professional Tone', 'title' => 'Document Polish & Professional Tone', 'points' => 10, 'maxScore' => 10, 'description' => 'High quality consulting layout, clear headings, and structured executive presentation.'],
                ],
            ],
            [
                'id' => 'task_cs_17',
                'internship_id' => $internshipId,
                'task_number' => 17,
                'title' => 'CS-17: Develop an Incident Response Plan',
                'short_description' => 'Develop a formal Incident Response Plan (IRP) for NovaTech Solutions, establishing CSIRT roles, severity escalation matrices, and response checklists.',
                'background_context' => "NovaTech Solutions currently possesses no documented Incident Response Plan. When the recent account compromise occurred, employees did not know who to notify, leading to a 3-hour delay before IT took action. Elena Rostova has instructed you to author a formal, customized Incident Response Plan (IRP) for NovaTech Solutions. The plan will establish the Computer Security Incident Response Team (CSIRT) structure, define severity classification levels, outline external notification rules, and provide a quick-reference Incident Response Checklist.",
                'instructions' => "### Objective\nAuthor a formal, operational Incident Response Plan (IRP) for NovaTech Solutions, establish CSIRT roles and escalation matrices, and construct an emergency response checklist.\n\n### NovaTech IRP Structural Specifications\n1. **Purpose & Scope**: Governing all information assets, servers, cloud services, and employee workstations across NovaTech Solutions.\n2. **CSIRT Roles & Responsibilities**:\n   - Incident Commander (Head of IT / Operations Manager)\n   - Lead Technical Investigator (Senior Systems Administrator / SecureSphere Analyst)\n   - Communications & Legal Lead (Company Legal Counsel)\n   - Management Sponsor (Chief Executive Officer)\n3. **Incident Severity Classification Matrix**:\n   - Severity 1 (Critical): Active ransomware, widespread data exfiltration, domain controller compromise.\n   - Severity 2 (High): Compromise of single server or administrator account, limited lateral movement.\n   - Severity 3 (Medium): Isolated malware on non-critical workstation, localized phishing attack.\n   - Severity 4 (Low): Port scans, single failed brute-force attempt, minor policy violation.\n4. **Escalation & Communication Procedures**: Internal communication channels (secure out-of-band messaging), executive notification triggers, regulatory/law enforcement reporting guidelines.\n5. **Emergency Incident Response Checklist**: Quick-action step-by-step triage card for on-duty IT staff.\n\n### Step-by-Step Instructions\n1. Draft all core sections of the IRP tailored to NovaTech's 45-employee organizational size.\n2. Build the Severity Classification & Escalation Matrix in tabular format.\n3. Formulate the 1-page Actionable Incident Response Checklist.\n\n### Deliverables\n- Formal NovaTech Incident Response Plan Document (`PDF` or `DOCX`, 5–7 pages)\n- Emergency Incident Response Checklist & Escalation Matrix (`PDF` or `.xlsx`)\n\n### Acceptance Criteria\n- Complete operational coverage across team roles, severity tiers, escalation rules, and legal contacts\n- Realistic procedures appropriate for a small-to-medium enterprise without bloated bureaucracy\n- Quick-action emergency checklist that non-specialist IT staff can execute during an active crisis",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'NovaTech_Incident_Response_Plan.pdf',
                    'NovaTech_IR_Checklist_and_Escalation_Matrix.pdf',
                ],
                'rubric' => [
                    ['criterion' => 'IRP Architecture & Operational Completeness', 'title' => 'IRP Architecture & Operational Completeness', 'points' => 30, 'maxScore' => 30, 'description' => 'Comprehensive coverage of CSIRT roles, severity classification, containment procedures, and communication.'],
                    ['criterion' => 'Severity Classification & Escalation Matrix', 'title' => 'Severity Classification & Escalation Matrix', 'points' => 25, 'maxScore' => 25, 'description' => 'Logical 4-tier severity matrix with clear technical criteria and mandatory notification triggers.'],
                    ['criterion' => 'CSIRT Roles & Organizational Realism', 'title' => 'CSIRT Roles & Organizational Realism', 'points' => 20, 'maxScore' => 20, 'description' => 'Well-defined responsibilities for Incident Commander, Technical Lead, Legal, and Executive Sponsor.'],
                    ['criterion' => 'Emergency Actionable Checklist', 'title' => 'Emergency Actionable Checklist', 'points' => 15, 'maxScore' => 15, 'description' => 'Clear, prioritized 1-page response checklist suitable for immediate operational deployment.'],
                    ['criterion' => 'Document Formatting & Policy Polish', 'title' => 'Document Formatting & Policy Polish', 'points' => 10, 'maxScore' => 10, 'description' => 'Impeccable policy document styling, formal governance layout, and professional clarity.'],
                ],
            ],
            [
                'id' => 'task_cs_18',
                'internship_id' => $internshipId,
                'task_number' => 18,
                'title' => 'CS-18: Perform a Simulated Incident Investigation',
                'short_description' => 'Conduct an in-depth forensic investigation of the NovaTech compromise, evaluate eradication procedures, and draft a Post-Incident Review Report.',
                'background_context' => "With the incident contained, the security operations team must perform root-cause analysis, verify eradication of all attacker artifacts, and conduct the post-mortem review. Elena Rostova has tasked you with leading the final phase of the NovaTech Solutions investigation. You will analyze forensic disk and memory evidence extracts, confirm complete eradication of attacker persistence mechanisms, design recovery verification steps, and author a comprehensive Post-Incident Review (Lessons Learned) Report.",
                'instructions' => "### Objective\nExecute root-cause analysis on the NovaTech security compromise, formulate eradication and recovery procedures, and author a formal Post-Incident Lessons Learned Report.\n\n### Forensic Investigation Data & Findings\n1. **Root-Cause Analysis**: Attack originated via automated credential stuffing against unauthenticated VPN gateway lacking Multi-Factor Authentication (MFA). Employee `jcarter` reused a personal password that had leaked in a third-party breach.\n2. **Attacker Persistence Mechanism**: Attacker created a scheduled task `WindowsUpdateSync` on File Server `FS-01` set to beacon out to command-and-control IP `198.51.100.14` every 6 hours.\n3. **Data Loss Assessment**: Correlated firewall logs confirm `client_records.zip` (120MB containing 350 client contact records) was exfiltrated before network isolation was enacted.\n\n### Step-by-Step Instructions\n1. **Document Eradication Actions**:\n   - Deleting the malicious scheduled task `WindowsUpdateSync` and associated reverse shell scripts.\n   - Complete re-imaging of workstation `192.168.10.45` from golden image.\n   - Global Active Directory password reset for all 45 employees; mandatory revocation of all active Kerberos ticket granting tickets (TGT).\n2. **Design Recovery & Verification Protocol**:\n   - Step-by-step restoration of `FS-01` from clean offline backup.\n   - Implementation of enhanced endpoint detection and response (EDR) agent monitoring.\n3. **Author Post-Incident Review (Lessons Learned) Report (4–6 pages)**:\n   - Executive summary of the breach.\n   - Root cause and attack chain breakdown.\n   - Business impact and data disclosure requirements.\n   - Top 5 preventative recommendations to prevent recurrence.",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'NovaTech_Post_Incident_Review_Report.pdf',
                    'Eradication_and_Recovery_Action_Plan.xlsx',
                ],
                'rubric' => [
                    ['criterion' => 'Root-Cause & Attack Chain Analysis', 'title' => 'Root-Cause & Attack Chain Analysis', 'points' => 30, 'maxScore' => 30, 'description' => 'Masterful forensic diagnosis tracing root cause from credential reuse to persistence and exfiltration.'],
                    ['criterion' => 'Eradication & Persistence Removal', 'title' => 'Eradication & Persistence Removal', 'points' => 25, 'maxScore' => 25, 'description' => 'Thorough eradication plan addressing scheduled tasks, re-imaging, and Kerberos ticket revocation.'],
                    ['criterion' => 'Recovery Verification & Staged Reconnect', 'title' => 'Recovery Verification & Staged Reconnect', 'points' => 20, 'maxScore' => 20, 'description' => 'Solid operational protocols ensuring clean recovery from validated backups with enhanced logging.'],
                    ['criterion' => 'Lessons Learned & Preventative Controls', 'title' => 'Lessons Learned & Preventative Controls', 'points' => 15, 'maxScore' => 15, 'description' => 'Actionable preventative recommendations (mandatory MFA, EDR deployment, password policy update).'],
                    ['criterion' => 'Report Architecture & Executive Polish', 'title' => 'Report Architecture & Executive Polish', 'points' => 10, 'maxScore' => 10, 'description' => 'Executive-ready consulting layout, detailed attack diagrams, and professional forensic tone.'],
                ],
            ],

            // =========================================================================
            // WEEK 7 — Security Hardening and Professional Reporting
            // =========================================================================
            [
                'id' => 'task_cs_19',
                'internship_id' => $internshipId,
                'task_number' => 19,
                'title' => 'CS-19: Perform Basic Linux System Hardening',
                'short_description' => 'Apply Center for Internet Security (CIS) hardening principles to Linux servers, configure host firewalls (UFW), and enforce SSH key authentication.',
                'background_context' => "Default operating system installations prioritize out-of-the-box convenience over security, leaving unused network services, weak password policies, and permissive file permissions active. Elena Rostova has instructed you to perform a system hardening assessment on NovaTech Solutions' Linux web server based on the Center for Internet Security (CIS) Benchmarks. You will design a hardening specification covering SSH security, Uncomplicated Firewall (UFW) rules, service reduction, and automated security patching.",
                'instructions' => "### Objective\nApply CIS Linux Benchmark hardening recommendations, configure host-based firewall rules (UFW), disable unnecessary services, secure SSH access, and author a Linux Hardening Guide.\n\n### Linux Hardening Specifications (NovaTech Web Server `10.0.50.10`)\n1. **SSH Daemon Hardening (`/etc/ssh/sshd_config`)**:\n   - Disable root login: `PermitRootLogin no`\n   - Disable password-based authentication: `PasswordAuthentication no` (Enforce SSH public key authentication)\n   - Restrict protocol to SSHv2 and set idle timeout: `ClientAliveInterval 300`, `ClientAliveCountMax 2`\n   - Change default port or bind to specific management interface.\n2. **Host Firewall Configuration (UFW - Uncomplicated Firewall)**:\n   - Set default policies: `sudo ufw default deny incoming`, `sudo ufw default allow outgoing`\n   - Allow essential services only: Port 443/TCP (HTTPS), Port 80/TCP (HTTP redirection), Port 22/TCP (SSH restricted to admin subnet `192.168.10.0/24`)\n   - Enable firewall: `sudo ufw enable` and verify status with `sudo ufw status verbose`.\n3. **Service & Package Reduction**:\n   - Audit and disable unused legacy services (`rsh`, `telnet`, `ftp`, `cups`).\n   - Configure unattended security updates (`unattended-upgrades`).\n4. **Filesystem Hardening**:\n   - Enforce restrictive permissions on sensitive configuration files (`chmod 600 /etc/ssh/sshd_config`, `chmod 644 /etc/passwd`, `chmod 600 /etc/shadow`).\n\n### Step-by-Step Instructions\n1. Review the configuration directives in your local Linux environment or analysis worksheet.\n2. Write out exact configuration commands and parameter settings.\n3. Build a Linux Security Hardening Checklist.\n4. Author the Linux Hardening & CIS Benchmark Compliance Report.\n\n### Deliverables\n- Linux Server Hardening & CIS Benchmark Report (`PDF` or `DOCX`)\n- Master Linux Security Hardening Checklist (`.xlsx` or embedded `PDF`)\n\n### Acceptance Criteria\n- Complete hardening coverage: SSH key enforcement, UFW firewall rules, service reduction, and permissions\n- Exact syntax and configuration directives for all recommended security modifications\n- Practical evaluation of administrative impact ensuring server usability is maintained",
                'estimated_hours' => '4-6 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'NovaTech_Linux_Server_Hardening_Report.pdf',
                    'Master_Linux_Security_Hardening_Checklist.xlsx',
                ],
                'rubric' => [
                    ['criterion' => 'CIS Benchmark & Hardening Technical Rigor', 'title' => 'CIS Benchmark & Hardening Technical Rigor', 'points' => 30, 'maxScore' => 30, 'description' => 'Accurate, industry-standard hardening directives across SSH, kernel parameters, and services.'],
                    ['criterion' => 'Host Firewall (UFW) Configuration', 'title' => 'Host Firewall (UFW) Configuration', 'points' => 25, 'maxScore' => 25, 'description' => 'Flawless default-deny incoming policy and restricted ingress rules for HTTPS and admin SSH.'],
                    ['criterion' => 'SSH Key Authentication & Access Control', 'title' => 'SSH Key Authentication & Access Control', 'points' => 20, 'maxScore' => 20, 'description' => 'Properly eliminates password authentication and disables direct root login.'],
                    ['criterion' => 'Patch Management & Service Minimization', 'title' => 'Patch Management & Service Minimization', 'points' => 15, 'maxScore' => 15, 'description' => 'Configures automated security updates and disables legacy, vulnerable network protocols.'],
                    ['criterion' => 'Checklist Usability & Report Polish', 'title' => 'Checklist Usability & Report Polish', 'points' => 10, 'maxScore' => 10, 'description' => 'Clear executive reporting, structured verification tables, and professional technical prose.'],
                ],
            ],
            [
                'id' => 'task_cs_20',
                'internship_id' => $internshipId,
                'task_number' => 20,
                'title' => 'CS-20: Review Access Control and Password Security',
                'short_description' => 'Audit identity and access management (IAM), enforce the Principle of Least Privilege, design Multi-Factor Authentication (MFA) policies, and evaluate password security.',
                'background_context' => "Identity is the new perimeter. The compromise of employee `jcarter` proved that weak access controls and absence of Multi-Factor Authentication (MFA) allow attackers to bypass external firewalls entirely. Elena Rostova has instructed you to perform an Identity and Access Management (IAM) audit for NovaTech Solutions. You will evaluate password policies against NIST SP 800-63B guidelines, implement Role-Based Access Control (RBAC) schemas, enforce Least Privilege, and design an enterprise MFA Rollout Policy.",
                'instructions' => "### Objective\nAudit access control schemas, design a Role-Based Access Control (RBAC) matrix for NovaTech Solutions, evaluate modern NIST password guidelines, and draft an enterprise MFA Implementation Policy.\n\n### Access Control Governance Focus Areas\n1. **Principle of Least Privilege (PoLP)**:\n   - Users and services must operate with only the minimum permissions necessary to complete job functions.\n   - Eliminate shared administrator accounts; separate daily user accounts from privileged admin accounts.\n2. **Role-Based Access Control (RBAC) Matrix**:\n   - Define roles for NovaTech: Executive, Project Manager, Software Developer, Sales Representative, Systems Administrator, External Client.\n   - Map read, write, edit, and delete permissions across DC-01, File Server FS-01, Client Portal, and Financial Records.\n3. **Modern NIST Password Guidelines (NIST SP 800-63B)**:\n   - Length over complexity (minimum 15-character passphrases).\n   - Eliminating arbitrary 90-day password expiration rules (which encourage predictable variations like `Spring2026!`).\n   - Mandatory screening against known breached password lists.\n4. **Multi-Factor Authentication (MFA) Architecture**:\n   - Something you know (password/PIN), something you have (FIDO2 hardware key / authenticator app), something you are (biometrics).\n   - Disallow insecure SMS/email OTP; mandate TOTP app or WebAuthn/FIDO2 keys for all VPN and corporate accounts.\n\n### Step-by-Step Instructions\n1. Construct the NovaTech Role-Based Access Control (RBAC) Matrix in Excel.\n2. Contrast legacy password rules with modern NIST SP 800-63B standards.\n3. Formulate the enterprise Multi-Factor Authentication (MFA) Rollout Roadmap.\n4. Write the Access Control & Identity Security Audit Report.\n\n### Deliverables\n- Identity & Access Management (IAM) Audit Report (`PDF` or `DOCX`)\n- Role-Based Access Control (RBAC) Permissions Matrix (`.xlsx`)\n\n### Acceptance Criteria\n- Complete RBAC matrix mapping 6 organizational roles across all critical NovaTech data assets\n- Accurate application of NIST SP 800-63B password recommendations\n- Concrete, phased rollout strategy for hardware/app-based MFA across remote and on-premise staff",
                'estimated_hours' => '4-6 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'NovaTech_IAM_and_Access_Control_Audit.pdf',
                    'NovaTech_RBAC_Permissions_Matrix.xlsx',
                ],
                'rubric' => [
                    ['criterion' => 'Principle of Least Privilege Application', 'title' => 'Principle of Least Privilege Application', 'points' => 30, 'maxScore' => 30, 'description' => 'Rigorous enforcement of minimal privilege separation across standard users and administrators.'],
                    ['criterion' => 'RBAC Matrix Architecture & Completeness', 'title' => 'RBAC Matrix Architecture & Completeness', 'points' => 25, 'maxScore' => 25, 'description' => 'Comprehensive multi-role permissions matrix covering all company assets and functional departments.'],
                    ['criterion' => 'NIST SP 800-63B Password Modernization', 'title' => 'NIST SP 800-63B Password Modernization', 'points' => 20, 'maxScore' => 20, 'description' => 'Replaces archaic complexity/rotation rules with length, passphrase, and breach-screening standards.'],
                    ['criterion' => 'MFA Implementation & Protocol Selection', 'title' => 'MFA Implementation & Protocol Selection', 'points' => 15, 'maxScore' => 15, 'description' => 'Sound architectural justification for TOTP/FIDO2 authenticator keys over vulnerable SMS verification.'],
                    ['criterion' => 'Document Formatting & Policy Polish', 'title' => 'Document Formatting & Policy Polish', 'points' => 10, 'maxScore' => 10, 'description' => 'Clean tabular permissions structure, professional policy prose, and executive presentation quality.'],
                ],
            ],
            [
                'id' => 'task_cs_21',
                'internship_id' => $internshipId,
                'task_number' => 21,
                'title' => 'CS-21: Prepare a Security Audit and Recommendations Report',
                'short_description' => 'Consolidate cumulative security findings into an enterprise Security Audit Report for NovaTech Solutions, featuring a centralized Risk Register.',
                'background_context' => "As the consulting engagement nears completion, Elena Rostova has tasked you with consolidating all technical findings from the past 7 weeks into an authoritative Security Audit Report for NovaTech Solutions. You will assemble a centralized Risk Register compiling network vulnerabilities, web application flaws, authentication weaknesses, and incident response deficiencies, prioritize remediation actions based on business risk, and author an executive advisory briefing.",
                'instructions' => "### Objective\nSynthesize all security findings across network, OS, web app, and access control domains into a centralized Risk Register and author an enterprise Security Audit Report.\n\n### Centralized Risk Register Components\nConsolidate findings across the entire engagement:\n1. Critical Risk: Unpatched SMBv1 on File Server `FS-01` (Ransomware risk).\n2. Critical Risk: Outdated Apache 2.4.41 Path Traversal / RCE on Web Portal.\n3. High Risk: Remote access VPN lacking Multi-Factor Authentication (MFA).\n4. High Risk: Missing security headers (HSTS, CSP) and unencrypted HTTP login.\n5. Medium Risk: Weak password complexity policy and unmonitored event logs.\n6. Medium Risk: Absence of formal Incident Response Plan and CSIRT team.\n\n### Step-by-Step Instructions\n1. **Build Master Risk Register Worksheet**:\n   - Columns: `Risk ID`, `Category (Network/Web/OS/IAM/IR)`, `Vulnerability Description`, `Threat Scenario`, `Affected Asset`, `Likelihood (1-5)`, `Impact (1-5)`, `Risk Score (L x I)`, `CVSS Equivalent`, `Remediation Priority (Immediate/High/Med)`, `Remediation Owner`, `Target Completion Window`.\n2. **Structure the Formal Security Audit Report**:\n   - Executive Summary with overall security posture rating.\n   - Risk heatmap illustrating likelihood vs impact of identified threats.\n   - Prioritized 30/60/90-day remediation roadmap with estimated effort.\n3. Complete the executive audit report and supporting risk register.\n\n### Deliverables\n- Formal Security Audit and Recommendations Report (`PDF` or `DOCX`, 5–7 pages)\n- Master Enterprise Risk Register Workbook (`.xlsx`)\n\n### Acceptance Criteria\n- Complete synthesis of all findings from Weeks 1–7 into an integrated, prioritized Risk Register\n- Quantitative risk scoring (Likelihood x Impact) aligning with technical CVSS evaluations\n- Actionable, realistic 30/60/90-day remediation roadmap tailored for a small-to-medium business",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'NovaTech_Security_Audit_and_Recommendations_Report.pdf',
                    'NovaTech_Master_Risk_Register.xlsx',
                ],
                'rubric' => [
                    ['criterion' => 'Synthesis of Security Findings', 'title' => 'Synthesis of Security Findings', 'points' => 30, 'maxScore' => 30, 'description' => 'Masterfully consolidates network, web app, IAM, and incident findings into unified assessment.'],
                    ['criterion' => 'Risk Register Architecture & Scoring', 'title' => 'Risk Register Architecture & Scoring', 'points' => 25, 'maxScore' => 25, 'description' => 'Robust risk scoring combining qualitative Likelihood x Impact with quantitative CVSS vectors.'],
                    ['criterion' => 'Prioritized 30/60/90-Day Roadmap', 'title' => 'Prioritized 30/60/90-Day Roadmap', 'points' => 20, 'maxScore' => 20, 'description' => 'Realistic, staged remediation schedule balancing security urgency with business operational continuity.'],
                    ['criterion' => 'Executive Presentation & Business Value', 'title' => 'Executive Presentation & Business Value', 'points' => 15, 'maxScore' => 15, 'description' => 'Translates technical vulnerabilities into tangible business continuity and liability risks.'],
                    ['criterion' => 'Document & Spreadsheet Polish', 'title' => 'Document & Spreadsheet Polish', 'points' => 10, 'maxScore' => 10, 'description' => 'Executive-grade consulting layout, formatted risk tables, and professional technical writing.'],
                ],
            ],

            // =========================================================================
            // WEEK 8 — Final Cybersecurity Assessment and Handover
            // =========================================================================
            [
                'id' => 'task_cs_22',
                'internship_id' => $internshipId,
                'task_number' => 22,
                'title' => 'CS-22: Conduct a Complete Security Assessment in a Local Lab',
                'short_description' => 'Execute an end-to-end security assessment across network, web, and host components in an authorized local lab and compile technical evidence dossiers.',
                'background_context' => "In preparation for the final client handover, Elena Rostova has instructed you to perform an integrated validation assessment of the simulated NovaTech environment. You will review network traffic, inspect host hardening configurations, evaluate web application endpoints, verify log monitoring pipelines, and assemble an exhaustive Technical Evidence Dossier verifying all assessment findings and remediation tests under strict safe lab boundaries.",
                'instructions' => "### Objective\nExecute an integrated validation security assessment across network, web, and host components, assemble technical evidence artifacts, and compile an Assessment Checklist Dossier.\n\n### Assessment Validation Protocol\n1. **Network Layer Validation**: Review network segmentation between DMZ (`10.0.50.0/24`) and LAN (`192.168.10.0/24`); verify unencrypted protocols are disabled.\n2. **Web Application Validation**: Confirm web security headers (HSTS, CSP) in test environment; test input validation on search and login forms.\n3. **Host Security Validation**: Verify UFW firewall status, inspect SSH configuration (`PermitRootLogin no`), and check file permissions on sensitive files.\n4. **Log Monitoring Validation**: Confirm authentication failure events (4625 / auth.log) generate alerts in monitoring logs.\n\n### Step-by-Step Instructions\n1. Execute all validation checks in your local lab environment (or analyze the supplied comprehensive validation evidence packet).\n2. Populate the Master Security Assessment Checklist detailing status, verification evidence, and technician sign-off.\n3. Author the Preliminary Technical Handover Memorandum.\n\n### Deliverables\n- Master Security Assessment Checklist & Validation Dossier (`.xlsx`)\n- Preliminary Technical Assessment Memorandum (`PDF` or `DOCX`)\n\n### Acceptance Criteria\n- Complete technical verification across network, web, host, and logging layers\n- Clear documentation of test evidence (screenshots, command transcripts, config snippets)\n- Strict adherence to safe, contained assessment protocols",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'NovaTech_Master_Security_Assessment_Checklist.xlsx',
                    'Preliminary_Technical_Handover_Memorandum.pdf',
                ],
                'rubric' => [
                    ['criterion' => 'Multi-Layer Technical Verification', 'title' => 'Multi-Layer Technical Verification', 'points' => 30, 'maxScore' => 30, 'description' => 'Comprehensive validation spanning network segmentation, web headers, host configs, and log pipelines.'],
                    ['criterion' => 'Evidence Artifact Quality & Authenticity', 'title' => 'Evidence Artifact Quality & Authenticity', 'points' => 25, 'maxScore' => 25, 'description' => 'Provides verifiable, legible screenshots, terminal outputs, and configuration snippets.'],
                    ['criterion' => 'Checklist Structure & Audit Trail', 'title' => 'Checklist Structure & Audit Trail', 'points' => 20, 'maxScore' => 20, 'description' => 'Systematic checklist detailing test parameters, expected vs observed results, and pass/fail criteria.'],
                    ['criterion' => 'Safe Assessment Protocol Compliance', 'title' => 'Safe Assessment Protocol Compliance', 'points' => 15, 'maxScore' => 15, 'description' => 'Complete adherence to authorized educational testing boundaries.'],
                    ['criterion' => 'Dossier Formatting & Professional Polish', 'title' => 'Dossier Formatting & Professional Polish', 'points' => 10, 'maxScore' => 10, 'description' => 'Clean spreadsheet layout, structured audit sections, and executive consulting prose.'],
                ],
            ],
            [
                'id' => 'task_cs_23',
                'internship_id' => $internshipId,
                'task_number' => 23,
                'title' => 'CS-23: Prepare the Final Cybersecurity Assessment Report',
                'short_description' => 'Author the definitive 8-12 page formal Cybersecurity Assessment Report for NovaTech Solutions, synthesizing all findings, risks, and remediation strategies.',
                'background_context' => "This is the flagship deliverable of your engagement at SecureSphere Cyber Solutions. NovaTech Solutions' Chief Executive Officer and Board of Directors will review this formal report to allocate cybersecurity capital and authorize IT changes. Elena Rostova has tasked you with authoring the definitive, formal Cybersecurity Assessment Report. It must combine executive-level business context with deep technical findings, CVSS risk ratings, and an actionable remediation roadmap.",
                'instructions' => "### Objective\nAuthor the definitive 8–12 page formal Cybersecurity Assessment Report for NovaTech Solutions adhering to international security consulting standards.\n\n### Report Sectional Requirements\n1. **Title Page & Table of Contents**: Client Name, Advisory Firm, Author Title, Date, Document Classification.\n2. **1.0 Executive Summary (1.5 pages)**: High-level overview of security posture, major business risks, and strategic roadmap.\n3. **2.0 Engagement Scope & Rules of Engagement (1 page)**: Assessment boundaries, authorized assets, methodology, and limitations.\n4. **3.0 Network & Infrastructure Security (2 pages)**: Subnet architecture, Wireshark packet analysis, port exposure, and firewall rules.\n5. **4.0 Web Application Vulnerability Assessment (2 pages)**: OWASP Top 10 evaluation, code flaws, missing security headers, and CVSS scores.\n6. **5.0 Incident Investigation & Security Operations (2 pages)**: Chronological timeline of the account compromise, blast radius, and IRP recommendations.\n7. **6.0 Prioritized Remediation Roadmap (2 pages)**: Staged 30/60/90-day action plan, estimated costs, and IT ownership.\n8. **7.0 Appendices & References (1 page)**: Complete Risk Register summary, CVSS scoring vectors, and CIS benchmark references.\n\n### Step-by-Step Instructions\n1. Author all 7 core sections in polished, objective consulting prose.\n2. Embed clean technical diagrams, packet evidence snippets, and risk matrix tables.\n3. Format with executive typography, headers/footers, and automated page numbering.\n\n### Deliverables\n- Definitive Formal Cybersecurity Assessment Report (`PDF` or `DOCX`, 8–12 pages)\n- Executive Summary Standalone Document (`PDF` or `DOCX`)\n\n### Acceptance Criteria\n- Complete coverage of all 7 mandatory report sections with thorough technical depth\n- Contains professional embedded diagrams, CVSS vectors, and specific remediation steps\n- Flawless document styling, grammar, and authoritative security consulting tone",
                'estimated_hours' => '6-8 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'NovaTech_Final_Cybersecurity_Assessment_Report.pdf',
                    'NovaTech_Executive_Assessment_Briefing.pdf',
                ],
                'rubric' => [
                    ['criterion' => 'Report Architecture & Completeness', 'title' => 'Report Architecture & Completeness', 'points' => 30, 'maxScore' => 30, 'description' => 'Comprehensive 8-12 page formal report covering all 7 mandatory consulting sections in rigorous depth.'],
                    ['criterion' => 'Technical Depth & Evidence Synthesis', 'title' => 'Technical Depth & Evidence Synthesis', 'points' => 25, 'maxScore' => 25, 'description' => 'Masterful synthesis of packet captures, vulnerability scans, CVSS scores, and incident timelines.'],
                    ['criterion' => 'Remediation Roadmap & Strategic Value', 'title' => 'Remediation Roadmap & Strategic Value', 'points' => 20, 'maxScore' => 20, 'description' => 'Actionable, prioritized 30/60/90-day remediation guidance that directly resolves client security risks.'],
                    ['criterion' => 'Visual Integration & Data Presentation', 'title' => 'Visual Integration & Data Presentation', 'points' => 15, 'maxScore' => 15, 'description' => 'High quality embedded network diagrams, risk heatmaps, and formatted vulnerability callouts.'],
                    ['criterion' => 'Publication Polish & Consulting Standard', 'title' => 'Publication Polish & Consulting Standard', 'points' => 10, 'maxScore' => 10, 'description' => 'Flawless grammar, consistent citations, professional typography, and board-ready presentation.'],
                ],
            ],
            [
                'id' => 'task_cs_24',
                'internship_id' => $internshipId,
                'task_number' => 24,
                'title' => 'CS-24: Present Findings to the Security Supervisor',
                'short_description' => 'Deliver the capstone executive presentation to the SecureSphere security committee, present a 12-slide board deck, and author a professional career reflection.',
                'background_context' => "Congratulations on reaching the capstone milestone of your Cybersecurity Fundamentals Internship! Throughout the past 8 weeks, you have analyzed network traffic, evaluated Linux permissions, audited web applications against the OWASP Top 10, calculated CVSS scores, investigated account compromises, and formulated incident response plans.\n\nNow, Elena Rostova and the SecureSphere Cyber Solutions leadership committee have invited you to present the definitive Executive Security Briefing on NovaTech Solutions. You will deliver a polished 12-slide executive slide deck, present an oral briefing summary, and complete a reflective self-assessment on your growth as a cybersecurity professional.",
                'instructions' => "### Objective\nSynthesize your cumulative findings across all 8 weeks into an executive slide presentation for NovaTech leadership, deliver an oral presentation briefing script, and complete your professional internship reflection.\n\n### Capstone Presentation Structure (12-Slide Deck)\n- **Slide 1**: Title Slide (Project NovaTech Security Posture Assessment)\n- **Slide 2**: Executive Summary & High-Level Security Posture Rating\n- **Slide 3**: Assessment Scope, Network Architecture, and Methodology\n- **Slide 4**: Network Traffic Findings (Wireshark PCAP & Cleartext Protocol Risks)\n- **Slide 5**: Web Application Security (OWASP Top 10 Weaknesses & Missing Headers)\n- **Slide 6**: Host Security & System Hardening (Linux CIS Benchmarks & Permissions)\n- **Slide 7**: Vulnerability Assessment & CVSS Severity Breakdown\n- **Slide 8**: Incident Investigation Case Study (Account Compromise & Blast Radius)\n- **Slide 9**: Incident Response Plan & CSIRT Escalation Architecture\n- **Slide 10**: Access Control Modernization (NIST Passwords & Mandatory MFA)\n- **Slide 11**: Prioritized 30/60/90-Day Remediation Roadmap & Budget Estimates\n- **Slide 12**: Summary Conclusion & Strategic Recommendations\n\n### Step-by-Step Instructions\n1. **Build the 12-Slide Executive Slide Deck**:\n   - Format in PPTX or PDF with clean visual design, bold takeaways, and data diagrams.\n2. **Author the Oral Briefing Script / Executive Summary (2 pages)**:\n   - Provide speaker notes summarizing each slide in articulate executive spoken tone.\n3. **Complete the Professional Internship Self-Reflection (300–500 words)**:\n   - Evaluate technical competencies developed across packet analysis, vulnerability assessment, incident response, and executive reporting.\n   - Explain how this real-world simulation shaped your understanding of defensive cybersecurity and legal ethics.\n\n### Deliverables\n- Executive Board Presentation Deck (`PDF` or `PPTX`, 12 polished slides)\n- Oral Presentation Briefing Script & Speaker Notes (`PDF` or `DOCX`)\n- Junior Cybersecurity Analyst Internship Reflection Document (`PDF` or `DOCX`)\n\n### Acceptance Criteria\n- Slide deck thoroughly covers all 12 key project domains with clean executive visual design\n- All presentation metrics reconcile with supporting technical models across all 8 weeks\n- Speaker notes provide clear, confident verbal talking points for an executive audience\n- Written reflection demonstrates genuine analytical growth, technical mastery, and career readiness",
                'estimated_hours' => '6-8 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'NovaTech_Executive_Security_Board_Presentation.pdf',
                    'Oral_Security_Briefing_Script.pdf',
                    'Junior_Cybersecurity_Analyst_Reflection.pdf',
                ],
                'rubric' => [
                    ['criterion' => 'Executive Slide Deck Quality & Synthesis', 'title' => 'Executive Slide Deck Quality & Synthesis', 'points' => 30, 'maxScore' => 30, 'description' => 'Distills 8 weeks of security analysis into a compelling, visually polished 12-slide board-level presentation.'],
                    ['criterion' => 'Data Integrity & Technical Continuity', 'title' => 'Data Integrity & Technical Continuity', 'points' => 25, 'maxScore' => 25, 'description' => 'All slide figures tie accurately to supporting models and scans across all 8 weeks without inconsistencies.'],
                    ['criterion' => 'Strategic Persuasiveness & Recommendations', 'title' => 'Strategic Persuasiveness & Recommendations', 'points' => 20, 'maxScore' => 20, 'description' => 'Recommendations are financially grounded, prioritized, and actionable for senior management.'],
                    ['criterion' => 'Oral Script & Communication Clarity', 'title' => 'Oral Script & Communication Clarity', 'points' => 15, 'maxScore' => 15, 'description' => 'Speaker notes demonstrate articulate, confident executive communication suitable for leadership.'],
                    ['criterion' => 'Professional Reflection & Growth', 'title' => 'Professional Reflection & Growth', 'points' => 10, 'maxScore' => 10, 'description' => 'Insightful self-assessment reflecting on analytical mastery, critical thinking, and career goals.'],
                ],
            ],
        ];
    }
}
