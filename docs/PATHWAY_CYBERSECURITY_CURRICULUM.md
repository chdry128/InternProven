# PATHWAY — CYBERSECURITY FUNDAMENTALS INTERNSHIP CURRICULUM

## 1. Program Overview

- **Internship:** Cybersecurity Fundamentals Internship
- **Program ID:** `int_cyber_02`
- **Slug:** `cybersecurity-fundamentals`
- **Duration:** 8 Weeks (24 Milestones, 3 Milestones per Week)
- **Level:** Intermediate (Beginner to Intermediate progression)
- **Weekly Commitment:** 8–10 hours / week
- **Delivery Model:** 100% Online Virtual Internship (Advisory & Security Operations Simulation)
- **Host Advisory Simulation:** SecureSphere Cyber Solutions (Managed Detection, Incident Response & Penetration Testing Practice)
- **Intern Role:** Junior Cybersecurity Analyst
- **Direct Supervisor:** Elena Rostova, Senior Cybersecurity Operations Manager
- **Continuous Client Simulation:** NovaTech Solutions (Mid-sized IT Services & SaaS firm with 45 on-premise and remote personnel)
- **Primary Toolset:** VirtualBox / VMware Workstation Player, Kali Linux, Ubuntu Server 22.04 LTS, Wireshark, Nmap, OWASP Juice Shop / DVWA, Burp Suite Community Edition, OpenVAS / Greenbone Community Edition, Suricata / Snort, Wazuh / Security Onion, Splunk Free / ELK, Sysinternals Suite, Autopsy / FTK Imager, NIST Cybersecurity Framework (CSF 2.0), CIS Benchmarks v8, CVSS v3.1 / v4.0 Calculator.

---

## 2. Ethical and Cybersecurity Safety Requirements

All practical cybersecurity exercises throughout this curriculum adhere to strict safety, legal, and operational containment boundaries:
1. **Isolated Sandbox Environments:** All vulnerability scanning, web exploits, and packet inspections are conducted strictly against the student's own local virtual machines (e.g., Host-Only / NAT Network) or intentionally vulnerable training applications (OWASP Juice Shop, Damn Vulnerable Web App - DVWA).
2. **Authorized Datasets:** Network packet captures (`.pcap`), host authentication logs, and SIEM records are provided as pre-captured, sanitized forensic fixtures.
3. **No External or Unauthorized Scanning:** Students are strictly prohibited from targeting external websites, corporate IP ranges, or unauthorized third-party infrastructure.
4. **Non-Destructive Testing:** All simulated exploitation is purely diagnostic and proof-of-concept, designed to validate remediation strategies and establish defense-in-depth controls.

---

## 3. Weekly Curriculum Structure & Detailed Specifications

### WEEK 1 — Onboarding, Security Fundamentals & Threat Modeling

#### CS-01: Welcome to the Security Operations Team
- **ID:** `task_cyber_01` | **Task Number:** 1 | **Estimated Hours:** 4–5 hours
- **Submission Type:** `written_answer` (In-platform Executive Brief)
- **Workplace Scenario:** You have officially joined SecureSphere Cyber Solutions as a Junior Cybersecurity Analyst. Elena Rostova (Senior Cybersecurity Operations Manager) welcomes you to the team and assigns you to our primary client engagement: NovaTech Solutions. NovaTech is a growing firm providing IT services and SaaS solutions, with 45 employees across corporate HQ and remote locations. Your first milestone is to review our standard operating procedures, internalize the CIA triad, review the NIST Cybersecurity Framework (CSF 2.0), establish rules of engagement, and formulate your 8-week professional goals.
- **Objectives:**
  - Understand junior security analyst responsibilities and SOC workflows.
  - Apply the CIA Triad (Confidentiality, Integrity, Availability) to real business scenarios.
  - Review the 6 core functions of the NIST CSF 2.0 (Govern, Identify, Protect, Detect, Respond, Recover).
  - Internalize legal boundaries, computer crime statutes, and ethical disclosure policies.
  - Formulate personal 8-week internship learning objectives.
- **Deliverables:**
  - Security Analyst Onboarding Response & Ethical Compliance Acknowledgement.
  - Professional 8-Week Cybersecurity Development Plan (200–300 words).
- **100-Point Evaluation Rubric (5 Criteria):**
  - *CIA Triad & Security Principles* (25 pts): Accurate understanding and contextual application of confidentiality, integrity, and availability.
  - *NIST CSF 2.0 Comprehension* (25 pts): Clear identification and articulation of the 6 NIST CSF core functions applied to client infrastructure.
  - *Ethics & Legal Compliance* (20 pts): Strict adherence to authorized testing boundaries, scope limitations, and responsible disclosure.
  - *Goal Setting & Professional Focus* (20 pts): Specific, measurable 8-week learning milestones aligned with modern security operations.
  - *Clarity & Professional Communication* (10 pts): Well-organized, executive-ready technical writing and terminology.

#### CS-02: Client Security Context & Asset Inventory
- **ID:** `task_cs_02` | **Task Number:** 2 | **Estimated Hours:** 4–6 hours
- **Submission Type:** `file_upload` (Asset Inventory Spreadsheet `.xlsx` + Scope Document `.pdf`)
- **Workplace Scenario:** Before assessing security controls, an analyst must catalog what assets exist and establish boundary scope. Elena Rostova has provided NovaTech's raw IT infrastructure notes. You will categorize servers, workstations, cloud services, databases, network hardware, and sensitive data repositories. You must classify each asset by criticality (High, Medium, Low), confidentiality level (Public, Internal, Confidential, Restricted), data custodian, and regulatory exposure.
- **NovaTech Asset Overview:**
  - Active Directory Domain Controller (`DC-01`, Windows Server 2022)
  - ERP & Accounting Database (`SQL-01`, MariaDB / MySQL with client financial and payroll records)
  - Public Web & Customer Support Portal (`WEB-01`, Ubuntu Linux 22.04 LTS running Nginx & PHP)
  - Remote Access VPN Gateway (`VPN-01`, OpenVPN Appliance for 35 remote engineers)
  - 45 User Workstations (Windows 11 Enterprise and macOS laptops)
  - AWS Cloud S3 Storage Buckets (hosting customer backups and billing archives)
- **Objectives:**
  - Build an enterprise-grade hardware, software, and data asset register.
  - Assign CIA criticality ratings and sensitivity tiers based on business impact.
  - Define authorized in-scope versus out-of-scope assessment boundaries.
- **Deliverables:**
  - Comprehensive IT Asset Inventory Register (`.xlsx` or `.pdf`).
  - Scoping & Security Boundary Definition Document (`.pdf`).
- **100-Point Evaluation Rubric (5 Criteria):**
  - *Inventory Completeness* (30 pts): Thorough categorization of all on-premise, cloud, network, and data assets.
  - *Criticality & Sensitivity Classification* (25 pts): Justified High/Medium/Low criticality rankings and accurate data tiering.
  - *Scope Definition & Boundaries* (20 pts): Clear differentiation between in-scope operational assets and excluded third-party services.
  - *Risk Identification* (15 pts): Highlights single points of failure, shadow IT risks, and unmanaged endpoints.
  - *Document Quality & Structure* (10 pts): Clean tabular formatting, professional layout, and executive readability.

#### CS-03: Baseline Threat Modeling & Attack Surface Analysis
- **ID:** `task_cs_03` | **Task Number:** 3 | **Estimated Hours:** 4–6 hours
- **Submission Type:** `file_upload` (STRIDE Threat Model Report `.pdf` + Data Flow Diagram `.pdf`)
- **Workplace Scenario:** With the asset inventory defined, Elena Rostova has instructed you to perform an initial threat model of NovaTech's external attack surface and data flows using the Microsoft STRIDE methodology (Spoofing, Tampering, Repudiation, Information Disclosure, Denial of Service, Elevation of Privilege). You will evaluate potential threat actors (cybercriminals, disgruntled insiders, automated botnets) and identify trust boundaries across NovaTech's hybrid environment.
- **Objectives:**
  - Create a Level 1 Data Flow Diagram (DFD) showing external users, perimeter firewalls, DMZ web services, internal LAN, and database storage.
  - Apply the STRIDE framework systematically to each trust boundary.
  - Identify top 5 architectural threat scenarios threatening NovaTech's core operations.
- **Deliverables:**
  - Threat Modeling Analysis Report (`.pdf`).
  - Architecture & Data Flow Diagram with Trust Boundaries (`.pdf` or `.png`).
- **100-Point Evaluation Rubric (5 Criteria):**
  - *STRIDE Methodology Application* (30 pts): Rigorous decomposition across all 6 STRIDE threat categories.
  - *Data Flow Diagram Accuracy* (25 pts): Precise visual depiction of processes, data stores, external entities, and trust boundaries.
  - *Threat Scenario Plausibility* (20 pts): Realistic threat scenarios tailored to NovaTech's hybrid infrastructure.
  - *Initial Mitigation Recommendations* (15 pts): Feasible, high-impact defense countermeasures mapped to identified threats.
  - *Executive Summary & Polish* (10 pts): Professional presentation suitable for management review.

---

### WEEK 2 — Network Security & Operating System Hardening

#### CS-04: Network Reconnaissance & Port Scanning Analysis
- **ID:** `task_cs_04` | **Task Number:** 4 | **Estimated Hours:** 5–7 hours
- **Submission Type:** `file_upload` (Network Reconnaissance & Port Scan Report `.pdf`)
- **Workplace Scenario:** Elena Rostova has authorized you to conduct passive and active port scans against a local target virtual machine (`192.168.56.101`) representing NovaTech's perimeter DMZ services. Using Nmap within your Kali Linux VM, you will perform SYN stealth scans, version detection, UDP discovery, and NSE default vulnerability script scans. You will document listening ports, service versions, banner discrepancies, and unencrypted legacy protocols.
- **Lab Environment:**
  - Kali Linux VM (`192.168.56.100`) as the scanning workstation.
  - Target Lab VM (`192.168.56.101`) running simulated NovaTech perimeter services.
- **Objectives:**
  - Execute structured Nmap scans using `-sS`, `-sV`, `-sU`, `-p-`, and `--script=default,vuln`.
  - Document all listening TCP and UDP ports and service version headers.
  - Identify dangerous obsolete protocols (e.g., Telnet on port 23, plaintext FTP on port 21).
  - Draft port remediation and firewall filtering recommendations.
- **Deliverables:**
  - Network Reconnaissance Technical Assessment Report (`.pdf`).
  - Annotated Nmap scan command outputs and terminal logs (`.txt` or `.log`).
- **100-Point Evaluation Rubric (5 Criteria):**
  - *Scan Execution & Syntax Precision* (25 pts): Correct use of Nmap flags, timing templates, and targeted port ranges.
  - *Service & Version Identification* (25 pts): Complete inventory of open ports, software versions, and banner fingerprints.
  - *Exposure & Risk Analysis* (20 pts): Insightful identification of unnecessary exposed services and plaintext risks.
  - *Remediation Plan* (20 pts): Practical firewall rules, service shutdowns, and port filtering recommendations.
  - *Report Structure & Documentation* (10 pts): Clean formatting with organized command outputs, tables, and screenshots.

#### CS-05: Packet Analysis & Protocol Inspection with Wireshark
- **ID:** `task_cs_05` | **Task Number:** 5 | **Estimated Hours:** 5–7 hours
- **Submission Type:** `file_upload` (Wireshark Traffic Analysis Report `.pdf`)
- **Workplace Scenario:** SecureSphere's monitoring sensor captured a 15-minute network traffic slice (`novatech_internal_traffic.pcap`) from NovaTech's office subnet (`10.0.4.0/24`). Elena Rostova has assigned you to analyze the capture file using Wireshark. You must inspect the TCP 3-way handshake, extract plaintext credentials transmitted over unencrypted HTTP, detect suspicious ARP spoofing broadcasts, and analyze DNS queries for potential command-and-control (C2) domain lookups.
- **Supplied Dataset:**
  - `novatech_internal_traffic.pcap` (Sample packet capture containing 8,420 packets: standard DNS queries, HTTP basic auth traffic, SSH handshakes, anomalous ARP broadcasts, and high-frequency beaconing DNS requests to dynamic DNS domains).
- **Objectives:**
  - Apply Wireshark display filters (`http.request.method == "POST"`, `dns.flags.response == 1`, `arp.duplicate-address-detected`, `tcp.flags.reset == 1`).
  - Extract credentials submitted across plaintext HTTP login forms.
  - Reconstruct TCP conversation streams to analyze transmitted payload contents.
  - Detect suspicious beaconing behavior indicative of malware communications.
- **Deliverables:**
  - Wireshark Packet Inspection & Forensic Analysis Report (`.pdf`).
  - Annotated Wireshark display filter queries and packet evidence snippets.
- **100-Point Evaluation Rubric (5 Criteria):**
  - *Filter Proficiency & Methodology* (25 pts): Demonstrated mastery of Wireshark protocol filters, stream following, and packet dissection.
  - *Credential & Data Leakage Discovery* (25 pts): Successful identification of unencrypted passwords and sensitive HTTP payloads.
  - *Anomalous Traffic Detection* (20 pts): Accurate identification of suspicious DNS beaconing and ARP anomalies.
  - *Network Defense Countermeasures* (20 pts): Detailed recommendations for TLS enforcement, 802.1X port security, and DNS sinkholing.
  - *Evidence Presentation* (10 pts): High-resolution screenshots of packet headers, hex view, and clear explanatory captions.

#### CS-06: Windows and Linux Operating System Hardening
- **ID:** `task_cs_06` | **Task Number:** 6 | **Estimated Hours:** 5–7 hours
- **Submission Type:** `file_upload` (OS Hardening Checklist `.xlsx` + Implementation Verification Report `.pdf`)
- **Workplace Scenario:** Following the initial scan findings, Elena Rostova has instructed you to develop and verify baseline operating system hardening procedures for NovaTech's two primary platforms: Windows Server 2022 (Domain Controller) and Ubuntu Server 22.04 LTS (Web Application Server). You will benchmark current configurations against Center for Internet Security (CIS) Level 1 benchmarks, configure strong password and lockout policies, disable insecure legacy protocols (SMBv1, LLMNR, NTLMv1), disable root SSH login, and configure local host firewalls (`UFW` and Windows Defender Firewall with Advanced Security).
- **Objectives:**
  - Audit current OS configurations against CIS Level 1 Hardening Benchmarks.
  - Implement Windows Group Policy Objects (GPOs) for account lockout (5 invalid attempts), password complexity (minimum 14 characters), and audit logging.
  - Harden Linux `/etc/ssh/sshd_config` (disable root login, enforce key-based authentication, change default port, set `MaxAuthTries 3`).
  - Configure host firewall rules enforcing principle of least privilege.
- **Deliverables:**
  - OS Hardening Benchmark Verification Checklist (`.xlsx` or `.pdf`).
  - Hardening Implementation Report with before-and-after audit logs (`.pdf`).
- **100-Point Evaluation Rubric (5 Criteria):**
  - *CIS Benchmark Alignment* (25 pts): Comprehensive mapping of OS controls to CIS Level 1 recommendations for Windows and Linux.
  - *Authentication & Access Controls* (25 pts): Proper configuration of password complexity, account lockout, and SSH key authentication.
  - *Service & Protocol Hardening* (20 pts): Successful disabling of legacy protocols, unnecessary daemons, and administrative exposures.
  - *Host Firewall Configuration* (20 pts): Strict default-deny ingress rules with verified exceptions for authorized ports only.
  - *Verification & Audit Documentation* (10 pts): Verifiable proof of configuration changes (diff logs, registry export snippets, terminal output).

---

### WEEK 3 — Web Application Security & OWASP Top 10

#### CS-07: OWASP Top 10 Vulnerability Assessment
- **ID:** `task_cs_07` | **Task Number:** 7 | **Estimated Hours:** 5–7 hours
- **Submission Type:** `file_upload` (OWASP Top 10 Technical Audit Report `.pdf`)
- **Workplace Scenario:** NovaTech operates an internal client management portal. Elena Rostova has authorized you to conduct a targeted security evaluation against an isolated local instance of the application (simulated using OWASP Juice Shop or DVWA on your local machine). You will systematically test for OWASP Top 10 vulnerabilities, focusing on Broken Access Control (A01:2021), Cryptographic Failures (A02:2021), and Injection (A03:2021). You will document reproduction steps, assess business impact, and recommend remediation code.
- **Test Environment:**
  - Local container or VM running OWASP Juice Shop (`http://localhost:3000`) or DVWA.
  - Web browser Developer Tools and HTTP proxy.
- **Objectives:**
  - Evaluate the target application against the latest OWASP Top 10 vulnerability categories.
  - Identify Insecure Direct Object References (IDOR) allowing unauthorized account access.
  - Assess password hashing algorithms, session token entropy, and transmission security.
  - Validate findings with reproducible proof-of-concept steps without causing denial of service.
- **Deliverables:**
  - OWASP Top 10 Vulnerability Audit Report (`.pdf`).
  - Technical appendix with HTTP request/response proofs and vulnerability reproduction steps.
- **100-Point Evaluation Rubric (5 Criteria):**
  - *OWASP Methodology Coverage* (25 pts): Systematic evaluation across key OWASP categories with thorough methodology.
  - *Vulnerability Identification Precision* (25 pts): Clear reproduction of IDOR, insecure session tokens, and cryptographic flaws.
  - *Business Impact Assessment* (20 pts): Realistic calculation of data loss, reputational damage, and regulatory exposure.
  - *Code-Level Remediation* (20 pts): Practical, secure code snippets and architectural fixes to eliminate discovered flaws.
  - *Documentation & Formatting* (10 pts): Professional report formatting with annotated HTTP requests and clear risk ratings.

#### CS-08: SQL Injection and Cross-Site Scripting (XSS) Deep Dive
- **ID:** `task_cs_08` | **Task Number:** 8 | **Estimated Hours:** 5–7 hours
- **Submission Type:** `file_upload` (SQLi and XSS Deep Dive Technical Report `.pdf`)
- **Workplace Scenario:** During preliminary testing of NovaTech's support ticketing module, you discovered several user input fields that reflect directly into backend SQL queries and frontend HTML templates. Elena Rostova has asked you to perform a deep-dive technical assessment on these two high-risk vulnerability classes in your isolated lab environment. You will demonstrate how unescaped user input can lead to SQL injection authentication bypass and Reflected/Stored Cross-Site Scripting (XSS), followed by drafting defense-in-depth code fixes using parameterized prepared statements and context-aware HTML entity encoding.
- **Code Audit Snippets Under Evaluation:**
  - Vulnerable SQL: `$sql = "SELECT * FROM users WHERE email = '" . $_POST['email'] . "' AND password = '" . $_POST['password'] . "'";`
  - Vulnerable XSS: `echo "<div>Welcome back, " . $_GET['username'] . "!</div>";`
- **Objectives:**
  - Demonstrate SQL injection bypass payloads (`' OR '1'='1' --`) in safe local lab.
  - Demonstrate Reflected and Stored XSS vectors (`<script>alert(document.domain)</script>`).
  - Rewrite vulnerable SQL query using PDO parameterized statements with bound parameters.
  - Implement secure output encoding (`htmlspecialchars($input, ENT_QUOTES, 'UTF-8')`) and Content Security Policy (CSP) headers.
- **Deliverables:**
  - SQLi & XSS Technical Deep Dive Report (`.pdf`).
  - Secure Code Remediation Patch (`.php` or `.txt` diff file).
- **100-Point Evaluation Rubric (5 Criteria):**
  - *Injection Analysis & Mechanism* (25 pts): Lucid explanation of query concatenation vulnerabilities and execution context.
  - *XSS Vector Analysis & Execution* (25 pts): Accurate differentiation between Reflected, Stored, and DOM-based XSS vectors.
  - *Parameterized Query Remediation* (20 pts): Flawless implementation of prepared statements using bound parameters.
  - *Output Encoding & CSP Implementation* (20 pts): Correct context-aware encoding and robust Content Security Policy header design.
  - *Technical Polish & Code Presentation* (10 pts): Clean diff comparisons, annotated code listings, and clear remediation instructions.

#### CS-09: Intercepting Proxies and Session Management Testing
- **ID:** `task_cs_09` | **Task Number:** 9 | **Estimated Hours:** 5–7 hours
- **Submission Type:** `file_upload` (Session Security & Proxy Assessment Report `.pdf`)
- **Workplace Scenario:** Web application firewalls cannot stop vulnerabilities rooted in broken business logic or insecure session management. Elena Rostova has instructed you to configure Burp Suite Community Edition as an intercepting proxy to evaluate NovaTech's session handling lifecycle. You will capture HTTP traffic, inspect cookie attributes (`HttpOnly`, `Secure`, `SameSite=Strict`), test for session fixation, analyze session token randomness, and verify proper session termination upon logout.
- **Lab Environment:**
  - Burp Suite Community Edition configured to intercept traffic from a dedicated test browser.
  - Local vulnerable web application with authentication and cookie generation.
- **Objectives:**
  - Configure Burp Suite proxy listener, CA certificate, and browser traffic redirection.
  - Inspect authentication response headers for cookie security flags (`Secure`, `HttpOnly`, `SameSite`).
  - Test session termination: determine if active session tokens remain valid after user logout.
  - Evaluate privilege escalation through cookie manipulation and parameter tampering.
- **Deliverables:**
  - Web Application Session Management Assessment Report (`.pdf`).
  - Burp Suite proxy HTTP history export and annotated request/response logs.
- **100-Point Evaluation Rubric (5 Criteria):**
  - *Proxy Configuration & Interception* (25 pts): Proper proxy setup, CA certificate installation, and traffic interception methodology.
  - *Cookie Flag & Attribute Analysis* (25 pts): Thorough evaluation of `HttpOnly`, `Secure`, and `SameSite` flags across all session cookies.
  - *Session Lifecycle & Fixation Testing* (20 pts): Rigorous testing of token invalidation on logout and resistance to session fixation attacks.
  - *Privilege Escalation & Tampering* (20 pts): Accurate demonstration of parameter manipulation resistance and session token entropy.
  - *Clarity & Evidence Documentation* (10 pts): Organized Burp Suite screenshots, clean headers, and professional formatting.

---

### WEEK 4 — Vulnerability Assessment & Patch Management

#### CS-10: Automated Vulnerability Scanning & Tool Calibration
- **ID:** `task_cs_10` | **Task Number:** 10 | **Estimated Hours:** 5–7 hours
- **Submission Type:** `file_upload` (Automated Vulnerability Scan Report `.pdf`)
- **Workplace Scenario:** While manual testing provides deep insight into specific workflows, enterprise security requires automated vulnerability scanners to maintain visibility across dozens of systems. Elena Rostova has assigned you to configure and execute an automated vulnerability scan against NovaTech's staging lab environment using OpenVAS / Greenbone Community Edition (or Nessus Essentials / Nmap Vulners script). You must calibrate scan policies to avoid service disruption, execute the scan, and export the raw vulnerability assessment report.
- **Lab Targets:**
  - Staging Subnet (`192.168.56.0/24`) hosting 1 Windows server, 1 Linux server, and 1 network appliance simulator.
- **Objectives:**
  - Configure scan targets, port ranges, and credentialed vs. non-credentialed scan profiles.
  - Execute automated vulnerability scan ensuring safe operational bandwidth.
  - Export structured scan results in PDF and XML/CSV formats.
  - Document tool calibration settings and scan execution metrics.
- **Deliverables:**
  - Automated Vulnerability Scan Executive Report (`.pdf`).
  - Raw vulnerability scan output data file (`.csv` or `.xml`).
- **100-Point Evaluation Rubric (5 Criteria):**
  - *Scanner Configuration & Policy Calibration* (25 pts): Proper selection of scan profiles, credentials, and safe operational rate limits.
  - *Scan Execution & Target Coverage* (25 pts): Comprehensive scanning across all designated lab targets without service downtime.
  - *Output Hygiene & Data Export* (20 pts): Clean extraction of structured vulnerability data with accurate metadata.
  - *Tool Limitation Analysis* (20 pts): Insightful evaluation of automated scanner limitations, blind spots, and false-positive tendencies.
  - *Professional Layout* (10 pts): Well-formatted report with executive summary, scan parameters, and target topology.

#### CS-11: Vulnerability Analysis, Triaging and False Positive Elimination
- **ID:** `task_cs_11` | **Task Number:** 11 | **Estimated Hours:** 5–7 hours
- **Submission Type:** `file_upload` (Vulnerability Triage & Validation Matrix `.xlsx` + Technical Brief `.pdf`)
- **Workplace Scenario:** Automated scanners frequently produce false positives, duplicate findings, or misclassified severity scores based solely on package banner versions without verifying if vulnerable code is reachable. Elena Rostova has handed you the raw scanner output containing 38 flagged vulnerabilities. Your task is to triage these findings: investigate each vulnerability, eliminate false positives, verify exploitability in NovaTech's specific environment, and build a validated vulnerability matrix.
- **Supplied Dataset:**
  - Raw vulnerability scan output table with 38 findings ranging from Apache 2.4.41 mod_proxy CVEs, OpenSSH 8.2p1 banner flags, TLS 1.0 support, to missing HTTP security headers and Samba misconfigurations.
- **Objectives:**
  - Investigate 38 automated findings using NVD (National Vulnerability Database) and CVE records.
  - Differentiate true vulnerabilities from false positives caused by backported Linux security patches.
  - Assess compensating controls that mitigate theoretical risk in NovaTech's network.
  - Consolidate duplicates into a verified, actionable triage register.
- **Deliverables:**
  - Validated Vulnerability Triage Register (`.xlsx` or `.pdf`).
  - False-Positive Elimination Technical Rationale Document (`.pdf`).
- **100-Point Evaluation Rubric (5 Criteria):**
  - *Triaging Accuracy & Verification* (30 pts): Accurate identification of genuine vulnerabilities versus scanner banner false positives.
  - *Backporting Analysis* (20 pts): Correct recognition of distro-specific backported security fixes (e.g., Ubuntu CVE backports).
  - *Compensating Control Evaluation* (20 pts): Realistic assessment of perimeter firewalls and subnet segmentation reducing exposure.
  - *Vulnerability Matrix Completeness* (20 pts): Well-structured register with CVE IDs, affected systems, verified severity, and triage rationale.
  - *Clarity & Presentation* (10 pts): Professional spreadsheet layout and clear technical justification.

#### CS-12: CVSS Scoring, Risk Prioritization & Remediation Roadmap
- **ID:** `task_cs_12` | **Task Number:** 12 | **Estimated Hours:** 5–7 hours
- **Submission Type:** `file_upload` (CVSS v3.1 Scoring Calculator `.xlsx` + Executive Remediation Roadmap `.pdf`)
- **Workplace Scenario:** Management cannot fix every vulnerability simultaneously; security operations must translate technical flaws into business risk and prioritize patches based on objective scoring. Elena Rostova has tasked you with calculating CVSS v3.1 Base, Temporal, and Environmental scores for the top 8 validated vulnerabilities identified at NovaTech. You will factor in Attack Vector (AV), Attack Complexity (AC), Privileges Required (PR), User Interaction (UI), and Scope (S), producing a prioritized 30-60-90 day remediation roadmap.
- **Objectives:**
  - Calculate CVSS v3.1 Base Metrics for 8 validated vulnerabilities.
  - Adjust scores using Temporal Metrics (Exploit Code Maturity, Remediation Level) and Environmental Metrics (Modified Base Metrics).
  - Create a 30-60-90 Day Remediation Roadmap aligning patch deployment with business maintenance windows.
  - Formulate compensating controls for legacy systems that cannot be patched immediately.
- **Deliverables:**
  - CVSS v3.1 Scoring Model Worksheet (`.xlsx` or `.pdf`).
  - Executive Vulnerability Remediation Roadmap & Policy Brief (`.pdf`).
- **100-Point Evaluation Rubric (5 Criteria):**
  - *CVSS Metric Calculation Precision* (30 pts): Flawless computation of Base, Temporal, and Environmental scores with accurate vector strings.
  - *Risk Prioritization Logic* (25 pts): Defensible ranking of vulnerabilities balancing technical exploitability with business criticality.
  - *Remediation Roadmap Feasibility* (20 pts): Realistic 30-60-90 day timeline with defined change control and rollback plans.
  - *Compensating Controls Strategy* (15 pts): Robust interim mitigations for systems requiring delayed patch maintenance.
  - *Executive Report Polish* (10 pts): High-impact executive visual summary, clear charts, and professional typography.

---

### WEEK 5 — Security Monitoring, Log Analysis & SIEM Operations

#### CS-13: Security Log Analysis: Windows Event Logs and Linux Syslog
- **ID:** `task_cs_13` | **Task Number:** 13 | **Estimated Hours:** 5–7 hours
- **Submission Type:** `file_upload` (Log Investigation Report `.pdf`)
- **Workplace Scenario:** Logs are the primary ground truth during any security investigation. Elena Rostova has provided you with raw log archives from NovaTech's primary systems: Windows Security Event Logs (`Security.evtx` exported to XML) from the Domain Controller and `/var/log/auth.log` from the Ubuntu Web Server. You will analyze these logs to detect brute-force attacks, successful logins after multiple failures, privileged account additions, and suspicious PowerShell execution.
- **Supplied Dataset:**
  - Windows Event Log extract (2,500 events): Event ID 4624 (Logon), 4625 (Failed Logon), 4720 (User Created), 4728 (Member Added to Security Group), 4688 (Process Creation).
  - Linux `auth.log` extract (3,200 lines): SSH invalid user attempts, PAM authentication failures, and `sudo` privilege escalation commands.
- **Objectives:**
  - Filter Windows Event Logs for critical security IDs (4624, 4625, 4720, 4728, 4688).
  - Analyze Linux `auth.log` using grep, awk, and regex to count failed SSH login attempts by source IP.
  - Correlate authentication timeline to identify successful compromise following brute-force attempts.
  - Identify unauthorized local administrator account creation.
- **Deliverables:**
  - Host Security Log Analysis & Investigation Report (`.pdf`).
  - Log parsing scripts or command history log (`.sh` or `.ps1`).
- **100-Point Evaluation Rubric (5 Criteria):**
  - *Log Event Identification* (25 pts): Precise tracking of critical Windows Event IDs and Linux authentication messages.
  - *Brute-Force Pattern Detection* (25 pts): Accurate aggregation and timeline reconstruction of automated login attacks.
  - *Privilege Escalation Discovery* (20 pts): Successful pinpointing of unauthorized user creation and administrative group changes.
  - *Analytical Query Efficiency* (20 pts): Clean, effective command-line parsing using PowerShell, grep, or awk.
  - *Report Structure & Visual Evidence* (10 pts): Clear tables, timeline diagrams, and annotated log excerpts.

#### CS-14: Intrusion Detection Systems (IDS/IPS) & Rule Authoring
- **ID:** `task_cs_14` | **Task Number:** 14 | **Estimated Hours:** 5–7 hours
- **Submission Type:** `file_upload` (Suricata IDS Rule Validation Report `.pdf`)
- **Workplace Scenario:** To protect NovaTech's internal network from known exploits and scanning activity, Elena Rostova has tasked you with deploying and configuring Suricata (or Snort) within your lab environment. You will review default signature rule sets, analyze alert telemetry, and author custom IDS rules to detect unauthorized Nmap scans, SQL injection attempts, and cleartext password transmissions across NovaTech's network segments.
- **Objectives:**
  - Configure Suricata engine, interface bindings, and rule paths in `suricata.yaml`.
  - Author custom Snort/Suricata rules (`alert tcp any any -> $HOME_NET 80 (msg:"CUSTOM SQLi Attempt"; content:"UNION SELECT"; nocase; sid:1000001; rev:1;)`).
  - Replay test traffic and PCAP files to verify rule triggering.
  - Analyze `fast.log` and `eve.json` alert outputs to eliminate rule false positives.
- **Deliverables:**
  - Custom IDS Rule Development & Validation Report (`.pdf`).
  - Tested custom rules file (`.rules`).
- **100-Point Evaluation Rubric (5 Criteria):**
  - *Suricata Configuration & Setup* (25 pts): Proper network interface configuration, variable definitions, and rule inclusion.
  - *Custom Rule Syntax & Optimization* (25 pts): Correct rule headers, options, content matches, flags, and unique SID management.
  - *Detection Validation & Testing* (20 pts): Clear proof of rule triggering against simulated attacks and PCAP replays.
  - *False Positive Tuning* (20 pts): Effective thresholding and flow direction controls to minimize alert fatigue.
  - *Documentation & Deliverable Quality* (10 pts): Clear explanations of each rule parameter and verified alert logs.

#### CS-15: SIEM Dashboards, Alert Triaging & Threat Hunting
- **ID:** `task_cs_15` | **Task Number:** 15 | **Estimated Hours:** 5–7 hours
- **Submission Type:** `file_upload` (SIEM Threat Hunting Report `.pdf` + Dashboard Export `.json`)
- **Workplace Scenario:** In modern SOC operations, individual log files are centralized into a Security Information and Event Management (SIEM) platform. SecureSphere has ingested NovaTech's aggregated firewall, host, and web logs into a simulated SIEM environment (Wazuh, Splunk Free, or ELK stack). Elena Rostova has tasked you with building an operational SOC monitoring dashboard, defining automated alert thresholds, triaging a simulated alert queue, and conducting a proactive threat hunt for beaconing malware.
- **Objectives:**
  - Build visualization panels tracking failed logins by country/IP, top targeted web endpoints, and outbound data volume.
  - Create alert correlation rules for impossible travel logins and mass file modifications.
  - Triage 10 incoming SOC alert tickets: classify into True Positive, False Positive, or Benign Positive.
  - Execute proactive threat hunt queries searching for anomalous PowerShell processes launching encoded commands.
- **Deliverables:**
  - SIEM Threat Hunting & SOC Operations Report (`.pdf`).
  - SIEM Dashboard Configuration Export (`.json` or screenshot proof).
- **100-Point Evaluation Rubric (5 Criteria):**
  - *SIEM Dashboard Design* (25 pts): High-utility visualizations reflecting critical SOC metrics and operational clarity.
  - *Correlation Rule Logic* (25 pts): Robust alert thresholds detecting multi-stage attack patterns with minimal noise.
  - *Alert Triage Accuracy* (20 pts): Correct disposition and categorization across all 10 triage test tickets.
  - *Threat Hunting Methodology* (20 pts): Systematic hypothesis-driven search uncovering hidden attacker activities.
  - *Executive Presentation* (10 pts): Professional dashboard screenshots, structured ticket summaries, and recommendations.

---

### WEEK 6 — Incident Response, Forensics & Malware Analysis

#### CS-16: Incident Response Playbook & Triage Procedures
- **ID:** `task_cs_16` | **Task Number:** 16 | **Estimated Hours:** 5–7 hours
- **Submission Type:** `file_upload` (Incident Response Playbook `.pdf`)
- **Workplace Scenario:** When an attack occurs, panic leads to mistakes. Prepared organizations rely on standard Incident Response (IR) playbooks. Elena Rostova has instructed you to author an enterprise Incident Response Playbook for NovaTech based on the NIST SP 800-61 Rev. 2 framework (Preparation, Detection & Analysis, Containment, Eradication, Recovery, Post-Incident Activity). Your playbook must provide step-by-step guidance for two critical scenarios: a Ransomware Infection on an internal workstation and an Account Compromise on the remote VPN portal.
- **Objectives:**
  - Formulate incident classification criteria and severity matrix (P1 Critical to P4 Low).
  - Define roles and responsibilities (Incident Commander, Lead Investigator, Communications Officer, Legal).
  - Draft step-by-step response workflows for Ransomware outbreak and VPN Credential stuffing.
  - Specify evidence preservation protocols ensuring chain of custody.
- **Deliverables:**
  - Standard Incident Response Playbook (`.pdf`).
  - Incident Severity Classification Matrix & Contact Escalation Flowchart (`.pdf`).
- **100-Point Evaluation Rubric (5 Criteria):**
  - *NIST Framework Alignment* (25 pts): Rigorous coverage of all 6 NIST SP 800-61 stages with concrete operational steps.
  - *Scenario Workflow Specificity* (25 pts): Actionable, detailed containment and eradication procedures for ransomware and account compromise.
  - *Escalation & Communication Protocols* (20 pts): Clear trigger criteria, response time SLAs, and executive/legal communication guidelines.
  - *Evidence Preservation & Forensics* (20 pts): Proper chain-of-custody protocols, memory preservation commands, and isolation steps.
  - *Playbook Usability & Polish* (10 pts): Clean, rapid-reference visual layout with checklists, callout boxes, and decision trees.

#### CS-17: Digital Forensics & Artifact Extraction
- **ID:** `task_cs_17` | **Task Number:** 17 | **Estimated Hours:** 5–7 hours
- **Submission Type:** `file_upload` (Digital Forensic Investigation Report `.pdf`)
- **Workplace Scenario:** At 09:14 AM, NovaTech's HR manager reported their laptop (`WS-HR-04`) began exhibiting severe slowdowns, anti-virus alerts, and unfamiliar desktop shortcuts. Elena Rostova secured a forensic raw disk image (`novatech_hr_evidence.E01` / `.raw`) and RAM dump. You are assigned to perform a dead-box forensic investigation using Autopsy, FTK Imager, or volatility. You will examine Prefetch files, UserAssist registry keys, browser download histories, Shellbags, and USB mount histories to reconstruct the timeline of compromise.
- **Supplied Forensic Artifacts:**
  - Evidence disk extract containing Windows registry hives (`SYSTEM`, `SOFTWARE`, `NTUSER.DAT`), `C:\Windows\Prefetch`, and Google Chrome SQLite history database.
- **Objectives:**
  - Calculate SHA-256 cryptographic hashes of evidence files to verify integrity.
  - Parse Windows Prefetch files (`.pf`) to prove malware execution and timestamps.
  - Extract browser download history and cache to identify initial phishing delivery URL.
  - Reconstruct an unbroken minute-by-minute timeline of user and attacker actions.
- **Deliverables:**
  - Digital Forensics Investigation Report (`.pdf`).
  - Cryptographic Verification & Artifact Evidence Appendix (`.txt` or `.pdf`).
- **100-Point Evaluation Rubric (5 Criteria):**
  - *Chain of Custody & Hash Verification* (20 pts): Proper handling, SHA-256 calculation, and verification of evidence integrity.
  - *Artifact Extraction & Analysis* (25 pts): Deep extraction of Prefetch, Registry, Browser history, and LNK shortcut files.
  - *Timeline Reconstruction* (25 pts): Flawless chronological sequencing of initial delivery, execution, and persistence.
  - *Root Cause Determination* (20 pts): Defensible identification of patient zero delivery vector and compromised credentials.
  - *Forensic Report Standards* (10 pts): Objective, fact-based writing suitable for presentation in court or executive review.

#### CS-18: Basic Malware Triage and Static Analysis
- **ID:** `task_cs_18` | **Task Number:** 18 | **Estimated Hours:** 5–7 hours
- **Submission Type:** `file_upload` (Malware Analysis Report `.pdf`)
- **Workplace Scenario:** The forensic investigation of `WS-HR-04` isolated a suspicious executable: `invoice_oct2026_review.pdf.exe` (SHA-256: `e3b0c44298fc1c149afbf4c8996fb92427ae41e4649b934ca495991b7852b855`). Elena Rostova has authorized you to conduct basic static and dynamic triage within an air-gapped, isolated REMnux / Flare-VM sandbox. You must analyze file headers, embedded strings, imported DLL functions, compile timestamps, and conduct OSINT threat intelligence queries against VirusTotal and MalwareBazaar to identify malware family and C2 infrastructure.
- **Safety Directive:** All actions must occur inside a disconnected VM sandbox. Do not run or upload real malware.
- **Objectives:**
  - Extract human-readable ASCII and Unicode strings using `strings` and `FLOSS`.
  - Analyze Portable Executable (PE) headers, sections (`.text`, `.data`, `.rsrc`), and entropy scores.
  - Inspect Import Address Table (IAT) for suspicious APIs (`VirtualAlloc`, `WriteProcessMemory`, `CreateRemoteThread`, `InternetOpenA`).
  - Document Indicators of Compromise (IoCs): file hashes, dropped files, registry keys, and C2 IP addresses.
- **Deliverables:**
  - Malware Triage & Static Analysis Report (`.pdf`).
  - Structured IoC Export Document (`STIX/TAXII` format or `.csv`).
- **100-Point Evaluation Rubric (5 Criteria):**
  - *Sandbox Containment & Safety* (20 pts): Strict adherence to isolation boundaries and safe analysis protocols.
  - *PE Header & String Analysis* (25 pts): Thorough extraction of compile time, packing status, and high-value embedded strings.
  - *API & Capability Mapping* (25 pts): Insightful correlation of imported Windows APIs to malware capabilities (injection, networking, persistence).
  - *Indicator of Compromise (IoC) Extraction* (20 pts): Precise, complete list of hashes, registry paths, and C2 network domains.
  - *Report Structure & Visuals* (10 pts): Clear technical documentation with PE tool screenshots and risk rating.

---

### WEEK 7 — Identity, Access Management & Security Governance

#### CS-19: Identity & Access Management (IAM) and Principle of Least Privilege
- **ID:** `task_cs_19` | **Task Number:** 19 | **Estimated Hours:** 5–7 hours
- **Submission Type:** `file_upload` (IAM Policy Framework & Role Matrix `.xlsx` + Technical Report `.pdf`)
- **Workplace Scenario:** Over 80% of data breaches involve compromised credentials or excessive administrative privileges. Elena Rostova has tasked you with auditing NovaTech's user access permissions across their Active Directory and AWS cloud environments. You will identify account privilege creep, orphan accounts belonging to departed contractors, lack of Multi-Factor Authentication (MFA), and shared administrative logins. You will design a Role-Based Access Control (RBAC) matrix and formalize a Least-Privilege IAM policy.
- **Supplied Dataset:**
  - User and permissions audit spreadsheet (62 user accounts, assigned AD security groups, cloud IAM role policies, last login timestamps, and MFA status).
- **Objectives:**
  - Audit user permissions against principle of least privilege and separation of duties.
  - Identify dormant accounts (>90 days inactive), former contractors, and excessive Domain Admin privileges.
  - Design an enterprise Role-Based Access Control (RBAC) matrix for 6 functional departments.
  - Formulate mandatory MFA enforcement policy and Privileged Access Management (PAM) guidelines.
- **Deliverables:**
  - Enterprise RBAC Permissions Matrix (`.xlsx` or `.pdf`).
  - IAM Hardening Policy & Recommendations Report (`.pdf`).
- **100-Point Evaluation Rubric (5 Criteria):**
  - *Privilege Audit Accuracy* (25 pts): Complete identification of privilege creep, inactive accounts, and segregation of duties conflicts.
  - *RBAC Model Architecture* (25 pts): Well-structured, functional role definitions matching NovaTech's business operations.
  - *MFA & PAM Implementation Plan* (20 pts): Clear, enforceable policies for MFA enforcement and break-glass administrative access.
  - *Policy Document Completeness* (20 pts): Authoritative IAM governance guidelines covering onboarding, transfer, and offboarding.
  - *Professional Layout* (10 pts): Clean spreadsheet tables, clear matrix legends, and executive formatting.

#### CS-20: Security Awareness Training & Phishing Simulation Campaign
- **ID:** `task_cs_20` | **Task Number:** 20 | **Estimated Hours:** 5–7 hours
- **Submission Type:** `file_upload` (Phishing Campaign Blueprint & Employee Training Curriculum `.pdf`)
- **Workplace Scenario:** The human element remains the most frequent target of initial access brokers. Elena Rostova has assigned you to design a simulated phishing campaign and employee security awareness training module for NovaTech's 45 employees. You will craft two realistic simulated phishing templates (one generic IT password reset notification and one highly targeted executive spear-phishing wire transfer request), establish reporting mechanisms, and author a micro-learning training module.
- **Objectives:**
  - Design two ethical phishing simulation scenarios with visible red flags (mismatched sender domains, urgent tone, generic greetings, fake login URLs).
  - Define campaign success metrics: click rate, credential submission rate, and employee report rate.
  - Draft positive, non-punitive employee remediation workflows for staff who click simulated links.
  - Author a 15-minute interactive security awareness training outline focusing on credential protection and social engineering.
- **Deliverables:**
  - Phishing Simulation Campaign Blueprint (`.pdf`).
  - Employee Security Awareness Training Slides/Brochure (`.pdf` or `.pptx`).
- **100-Point Evaluation Rubric (5 Criteria):**
  - *Phishing Scenario Realism & Safety* (25 pts): Realistic, ethical simulation templates with educational red flags and clear disclaimers.
  - *Metric Framework Design* (25 pts): Well-defined KPIs tracking reporting velocity, vulnerability rate, and improvement over time.
  - *Remediation & Just-in-Time Training* (20 pts): Constructive, supportive learning experience for employees without punitive measures.
  - *Awareness Content Quality* (20 pts): Engaging, actionable guidance covering social engineering, MFA fatigue, and reporting procedures.
  - *Design Polish & Visual Quality* (10 pts): Professional template mockups, clean typography, and corporate styling.

#### CS-21: Compliance Frameworks: NIST CSF, CIS Controls & ISO 27001
- **ID:** `task_cs_21` | **Task Number:** 21 | **Estimated Hours:** 5–7 hours
- **Submission Type:** `file_upload` (Compliance Gap Assessment Matrix `.xlsx` + Executive Governance Summary `.pdf`)
- **Workplace Scenario:** NovaTech's enterprise clients are requesting proof of cybersecurity compliance before renewing annual service contracts. Elena Rostova has instructed you to perform a formal Compliance Gap Assessment comparing NovaTech's current security posture against the NIST Cybersecurity Framework (CSF 2.0), CIS Critical Security Controls v8, and ISO/IEC 27001:2022 standards. You will benchmark current maturity levels (Tier 1 Partial to Tier 4 Adaptive), identify compliance deficits, and draft an audit-ready governance roadmap.
- **Objectives:**
  - Map NovaTech's security controls to the 18 CIS Critical Security Controls v8.
  - Score organizational maturity across NIST CSF 2.0 functions (Govern, Identify, Protect, Detect, Respond, Recover).
  - Identify top 6 critical compliance gaps requiring immediate capital and policy investment.
  - Author executive compliance brief demonstrating business value to NovaTech board of directors.
- **Deliverables:**
  - Cybersecurity Compliance Gap Assessment Matrix (`.xlsx` or `.pdf`).
  - Executive Compliance & Governance Briefing Document (`.pdf`).
- **100-Point Evaluation Rubric (5 Criteria):**
  - *Framework Mapping Rigor* (25 pts): Accurate, thorough alignment of existing controls against CIS Controls and NIST CSF 2.0.
  - *Maturity Scoring Accuracy* (25 pts): Objective, defensible maturity tier ratings backed by technical audit evidence.
  - *Gap Prioritization & Impact* (20 pts): Clear identification of contractual and regulatory non-compliance liabilities.
  - *Executive Business Justification* (20 pts): Articulation of compliance as a revenue enabler rather than an operational cost center.
  - *Document Structure & Formatting* (10 pts): Executive-ready report layout, spider charts/radar diagrams, and clean summary tables.

---

### WEEK 8 — Capstone Assessment, Remediation & Executive Defense

#### CS-22: Enterprise Security Assessment & Capstone Synthesis
- **ID:** `task_cs_22` | **Task Number:** 22 | **Estimated Hours:** 6–8 hours
- **Submission Type:** `file_upload` (Comprehensive Capstone Security Assessment Report `.pdf`)
- **Workplace Scenario:** Over the past 7 weeks, you have evaluated NovaTech Solutions across network topology, operating systems, web applications, vulnerability management, logging, incident response, and governance. Elena Rostova has instructed you to assemble all findings into a master, unified Enterprise Cybersecurity Assessment Report. This capstone deliverable must synthesize all technical discoveries, assign an overall organizational security posture rating, and present an integrated defense-in-depth architecture.
- **Objectives:**
  - Synthesize technical findings from Weeks 1 through 7 into a single unified report.
  - Formulate an integrated Defense-in-Depth security model (Perimeter, Network, Endpoint, Application, Data).
  - Calculate total enterprise cyber risk score combining likelihood and business financial impact.
  - Provide a prioritized Master Remediation Action Plan with resource estimates.
- **Deliverables:**
  - Master Enterprise Cybersecurity Assessment Report (`.pdf`, 12–18 pages).
- **100-Point Evaluation Rubric (5 Criteria):**
  - *Synthesis & Completeness* (30 pts): Exhaustive, harmonious integration of technical findings across all 7 preceding domains.
  - *Defense-in-Depth Architecture* (25 pts): Robust, multi-layered security model addressing physical, network, host, app, and data tiers.
  - *Risk Scoring & Financial Context* (20 pts): Defensible calculation of risk severity weighted by financial impact and business disruption.
  - *Action Plan Feasibility* (15 pts): Practical, prioritized remediation steps with estimated person-hours and tool recommendations.
  - *Executive Report Standards* (10 pts): Flawless corporate typography, table of contents, executive summary, and diagrams.

#### CS-23: Security Remediation Verification & Re-Testing
- **ID:** `task_cs_23` | **Task Number:** 23 | **Estimated Hours:** 5–7 hours
- **Submission Type:** `file_upload` (Remediation Verification & Re-Test Audit Report `.pdf`)
- **Workplace Scenario:** NovaTech's engineering and IT operations teams have implemented the first phase of your recommended remediation measures: closed unauthorized perimeter ports, deployed TLS 1.3 certificates, implemented parameterized SQL queries in the ticketing portal, enforced MFA on remote VPN access, and hardened host firewalls. Elena Rostova has assigned you to perform formal remediation verification and re-testing to certify that previously discovered vulnerabilities have been effectively resolved without introducing regressions.
- **Objectives:**
  - Re-execute targeted Nmap scans to verify closure of legacy ports (21, 23, 8080).
  - Re-test web application input fields to confirm neutralization of SQL injection payloads.
  - Verify TLS certificate configuration and cipher suite enforcement using testssl.sh or SSL Labs simulator.
  - Issue formal Remediation Verification Certificates for resolved findings.
- **Deliverables:**
  - Remediation Verification & Re-Testing Audit Report (`.pdf`).
  - Side-by-side Before/After Verification Evidence Matrix (`.xlsx` or `.pdf`).
- **100-Point Evaluation Rubric (5 Criteria):**
  - *Re-Testing Rigor & Methodology* (25 pts): Systematic verification testing using identical test vectors to validate remediation efficacy.
  - *Regression Analysis* (25 pts): Thorough testing ensuring security patches did not break core application functionality.
  - *Evidence Comparison Quality* (20 pts): Clear side-by-side before-and-after proof (port scans, HTTP responses, cipher checks).
  - *Residual Risk Assessment* (20 pts): Honest, objective evaluation of remaining residual risks and long-term monitoring needs.
  - *Audit Certificate Formatting* (10 pts): Formal compliance sign-off document with professional sign-off blocks and timestamps.

#### CS-24: Executive Presentation, Boardroom Defense & Portfolio
- **ID:** `task_cs_24` | **Task Number:** 24 | **Estimated Hours:** 6–8 hours
- **Submission Type:** `file_upload` (Executive Board Presentation Slides `.pptx` or `.pdf` + Final Portfolio Summary `.pdf`)
- **Workplace Scenario:** Technical reports are essential for engineers, but executive leadership and board directors make final budget allocations based on high-level strategic summaries. Elena Rostova has invited you to co-present the final cybersecurity assessment and strategic roadmap to NovaTech's Board of Directors and Chief Information Officer (CIO). You will prepare a 12–15 slide executive presentation translating complex technical risks into business ROI, followed by compiling your complete 8-week internship portfolio.
- **Objectives:**
  - Create a high-impact, C-level executive presentation summarizing NovaTech's security transformation.
  - Translate technical vulnerabilities (SQLi, open ports, unhardened OS) into business risk, liability, and brand impact.
  - Present the 3-year Cybersecurity Strategic Roadmap with estimated budget allocations.
  - Assemble all 24 completed deliverables into a cohesive professional cybersecurity portfolio.
- **Deliverables:**
  - Executive Board Presentation Slides (`.pptx` or `.pdf`, 12–15 slides).
  - 8-Week Professional Internship Portfolio Index & Career Reflection Statement (`.pdf`).
- **100-Point Evaluation Rubric (5 Criteria):**
  - *Executive Translation & Strategic Vision* (30 pts): Skillful translation of technical security findings into board-level business risk and ROI.
  - *Slide Quality & Visual Storytelling* (25 pts): Elegant, professional slide layout with high-impact data visualization and minimal text crowding.
  - *Roadmap & Budget Justification* (20 pts): Realistic multi-year strategic roadmap with prioritized capital investments.
  - *Portfolio Completeness & Reflection* (15 pts): Comprehensive index of all 24 completed project milestones and thoughtful career growth analysis.
  - *Delivery Polish & Executive Readiness* (10 pts): Articulate speaker notes, professional tone, and boardroom-ready deliverable packaging.

---

## 4. Continuous Client Scenario & Educational Fixtures

### Fictional Enterprise Profile: NovaTech Solutions
- **Industry:** Managed IT Services & Cloud Accounting Software Provider
- **Headquarters:** Austin, Texas (Single HQ facility + 35 remote employees across North America)
- **Personnel:** 45 full-time employees (Executive, Software Engineering, IT Operations, Customer Support, HR, Finance)
- **Network Footprint:**
  - On-Premise Subnet: `10.0.4.0/24` (Corporate workstations, switches, local domain controller)
  - Perimeter DMZ: `192.168.56.0/24` (Public web server, customer ticketing portal, OpenVPN gateway)
  - Cloud Infrastructure: AWS US-East-1 (Production SaaS instances, RDS database, S3 billing archives)
- **Primary Data Assets:**
  - Customer financial transaction records and billing history
  - Proprietary source code for SaaS accounting platform
  - Employee PII, payroll data, and banking routing numbers
  - Active Directory credentials and customer VPN access certificates

### Toolset and Safe Practice Matrix
| Discipline Area | Tool / Environment | Operational Mode |
|:---|:---|:---|
| Network Reconnaissance | Nmap 7.94 | Local VirtualBox Host-Only VM (`192.168.56.101`) |
| Packet Inspection | Wireshark 4.2 | Static analysis of supplied `novatech_internal_traffic.pcap` |
| Web Application Security | OWASP Juice Shop / DVWA | Local Docker container (`http://localhost:3000`) |
| Proxy & Session Testing | Burp Suite Community Edition | Local loopback proxy (`127.0.0.1:8080`) |
| Vulnerability Scanning | OpenVAS / Greenbone Community | Local private subnet scanning with rate limits |
| Security Log Analysis | PowerShell / Bash / Python | Pre-extracted `.evtx` and `.log` sanitized test fixtures |
| Intrusion Detection | Suricata 7.0 | Local traffic monitoring and PCAP playback |
| Forensic Artifacts | Autopsy / FTK Imager / Volatility | Dead-box analysis of provided `.E01` disk images |
| Frameworks & Scoring | NIST CSF 2.0, CIS v8, CVSS v3.1 | Standardized spreadsheet templates and calculators |

---

## 5. Sequential Unlocking Progression

Pathway enforces strict pedagogical scaffolding via sequential milestone unlocking:
1. **Milestone Unlocking:** Only Task 1 (`task_cyber_01`, CS-01) is initially unlocked upon enrollment. Subsequent tasks unlock sequentially:
   $$\text{CS-01} \longrightarrow \text{CS-02} \longrightarrow \text{CS-03} \longrightarrow \dots \longrightarrow \text{CS-24}$$
2. **Deterministic Evaluation:** Submissions are reviewed by administrators via the Admin Review Queue. Upon approval, the next sequential task automatically unlocks, progress percentage updates dynamically, and the student receives in-platform notifications.
3. **Capstone Credentialing:** Completion and approval of Milestone 24 (`task_cs_24`, CS-24) triggers program graduation and issuance of a digitally signed, publicly verifiable Pathway Certificate of Completion.

