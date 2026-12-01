# SecureVault Lab — OWASP Top 10 Project

A hands-on security lab built to demonstrate and defend against OWASP Top 10 vulnerabilities, created as part of a college capstone project.

## Overview

**Scenario:** A fictional college student portal (SecureVault) where students can register, log in, view marks, and post comments. The project has two goals:

1. Build a **vulnerable version** of the app and successfully attack it (SQL Injection, XSS, Brute Force).
2. Build a **secure version** of the same app, applying real OWASP Top 10 controls, and prove the same attacks now fail.

All testing was performed only within an isolated local lab network (VMware, two Kali Linux VMs) — never against any real or third-party system.

## Project Structure

```
securevault-lab/
├── vulnerable/          # Intentionally insecure version
│   ├── db.php
│   ├── register.php
│   ├── login.php
│   ├── dashboard.php
│   ├── comments.php
│   └── logout.php
├── secure/              # Hardened version with OWASP Top 10 fixes
│   ├── db.php
│   ├── register.php
│   ├── login.php
│   ├── dashboard.php
│   ├── comments.php
│   └── logout.php
└── README.md
```

## Lab Environment

- **VM-1 (Server):** Kali Linux — Apache2, PHP, MariaDB
- **VM-2 (Attacker):** Kali Linux (linked clone) — nmap, Hydra, Firefox
- Network: both VMs on the same NAT/host-only network
- Database bound to `127.0.0.1` (internal-only, not reachable from outside the server)

## Vulnerabilities Demonstrated (vulnerable/)

| Vulnerability | OWASP Category | How it was exploited |
|---|---|---|
| SQL Injection | A05 - Injection | Login bypassed using `' OR '1'='1' -- -` as username |
| Stored XSS | A03 / Injection | `<script>alert("hacked")</script>` posted as a comment, executed for every viewer |
| Weak Authentication | A07 - Authentication Failures | Password cracked using Hydra against an unlimited-attempt login form |
| Plaintext Passwords | A04 - Cryptographic Failures | Passwords stored as-is in the database, no hashing |

## Security Controls Applied (secure/)

| Control ID | Control | Fixes |
|---|---|---|
| C-01 | Prepared Statements | A05 - Injection |
| C-02 | Input Validation | A05 - Injection |
| C-03 | Output Encoding (`htmlspecialchars`) | A03 - XSS |
| C-04 | Password Hashing (bcrypt) | A04 - Cryptographic Failures |
| C-05 | HTTPS / TLS | A04 - Cryptographic Failures |
| C-06 | Access Control Check (session match) | A01 - Broken Access Control |
| C-07 | Rate Limiting (5 attempts, 15 min lockout) | A07 - Authentication Failures |
| C-09 | Default Passwords Removed | A02 - Security Misconfiguration |
| C-10 | Components Updated | A03 - Supply Chain Failures |
| C-11 | Firewall Rules (UFW — only 80/443 open) | All |
| C-13 | Logging & Alerts | A09 - Logging & Alerting Failures |
| C-15 | Secure Session Management | A07 - Authentication Failures |
| C-16 | Regular Backup | All |

**Out of scope for this build:** C-08 (MFA/OTP), C-12 (file upload validation — no upload feature built), C-14 (SSRF protection — no URL-fetching feature exists).

## Results

| Attack | Vulnerable Version | Secure Version |
|---|---|---|
| SQL Injection (`' OR '1'='1' -- -`) | ✅ Login bypassed | ❌ Blocked — "Invalid username or password" |
| Stored XSS (`<script>alert("hacked")</script>`) | ✅ Popup executed | ❌ Blocked — shown as plain text |
| Brute Force (Hydra, 1000+ passwords) | ✅ Password cracked | ❌ Blocked — account locked after 5 attempts |

Full evidence (screenshots, nmap scans, Hydra output, logs, database backup) is documented separately and provided to the team's Report Writer.

## Team Roles

- **Developer / Builder:** Built both versions, configured the lab, firewall, and HTTPS
- **Tester:** Validated with boundary/invalid inputs
- **Report Writer:** Compiled the final project report with evidence

## Disclaimer

This project is for educational purposes only. All attacks were performed exclusively against systems built and owned by the project team, within an isolated virtual lab. No real, third-party, or production systems were targeted.
