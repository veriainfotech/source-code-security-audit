# CIS Critical Security Controls v8.1

Version verified on cisecurity.org on 2026-12-16; safeguard titles for Control 16 were cross-checked against secondary
sources (see `standards-catalog.md`). Summaries are this plugin's wording. Official
document: https://www.cisecurity.org/controls/v8-1

## Control 16 — Application Software Security

| Safeguard | Title                                                                                       | What source code can show                                                                                      | Typical result                                                |
|-----------|---------------------------------------------------------------------------------------------|----------------------------------------------------------------------------------------------------------------|---------------------------------------------------------------|
| 16.1      | Establish and Maintain a Secure Application Development Process                             | Committed contribution or security process documents                                                           | `NOT_ASSESSED` for operation of the process                   |
| 16.2      | Establish and Maintain a Process to Accept and Address Software Vulnerabilities             | `SECURITY.md` or a disclosure contact                                                                          | Partial evidence at most                                      |
| 16.3      | Perform Root Cause Analysis on Security Vulnerabilities                                     | Rarely anything; re-audits may show whether whole bug classes were fixed                                       | Usually `NOT_ASSESSED`                                        |
| 16.4      | Establish and Manage an Inventory of Third-Party Software Components                        | Manifests, lockfiles, SBOM                                                                                     | Assessable                                                    |
| 16.5      | Use Up-to-Date and Trusted Third-Party Software Components                                  | Locked versions, sources, abandoned packages, advisories                                                       | Assessable, within advisory access                            |
| 16.6      | Establish and Maintain a Severity Rating System and Process for Application Vulnerabilities | Organizational                                                                                                 | `NOT_ASSESSED`                                                |
| 16.7      | Use Standard Hardening Configuration Templates for Application Infrastructure               | Infrastructure                                                                                                 | `NOT_APPLICABLE` to this audit (infrastructure, out of scope) |
| 16.8      | Separate Production and Non-Production Systems                                              | Mostly infrastructure                                                                                          | `NOT_ASSESSED`; only code-level dev backdoors are relevant    |
| 16.9      | Train Developers in Application Security Concepts and Secure Coding                         | Organizational                                                                                                 | `NOT_ASSESSED`                                                |
| 16.10     | Apply Secure Design Principles in Application Architectures                                 | Least privilege, server-side validation, explicit error handling, centralized controls                         | Assessable                                                    |
| 16.11     | Leverage Vetted Modules or Services for Application Security Components                     | Homegrown versus established auth, crypto, session, escaping                                                   | Assessable                                                    |
| 16.12     | Implement Code-Level Security Checks                                                        | SAST or security lint configuration and tests committed                                                        | Partial: presence, not operation                              |
| 16.13     | Conduct Application Penetration Testing                                                     | Nothing; this audit is not a penetration test                                                                  | `NOT_ASSESSED`                                                |
| 16.14     | Conduct Threat Modeling                                                                     | Committed threat-model artifacts. The threat model produced by this audit does not count as the organization's | Usually `NOT_ASSESSED`                                        |

## Other Controls, only with application-code evidence

| Control                     | Examples of relevant evidence                                                                  |
|-----------------------------|------------------------------------------------------------------------------------------------|
| 3 Data Protection           | Encryption of sensitive fields by the application, data exposure, retention and deletion logic |
| 5 Account Management        | Default accounts seeded by the application, dormant-account handling in code                   |
| 6 Access Control Management | Role assignment and revocation logic, MFA enforcement in code                                  |
| 8 Audit Log Management      | Application security event logging                                                             |

Cite a specific safeguard number outside Control 16 only if verified against the official document; otherwise cite the
Control. Infrastructure-only safeguards are excluded.
