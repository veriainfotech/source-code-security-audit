# NIST references: code-level mapping

Editions and verification status are in `standards-catalog.md`. Summaries below are this plugin's wording. Map a control
only when application code provides evidence for or against it; NIST compliance of a system or organization is never
claimed.

## SP 800-53 Rev. 5 (release 5.2.0) — priority controls

| ID    | Control                                                  | Code evidence to look for                                                                               |
|-------|----------------------------------------------------------|---------------------------------------------------------------------------------------------------------|
| AC-3  | Access Enforcement                                       | Server-side authorization on every protected operation and object                                       |
| AC-6  | Least Privilege                                          | Default roles, over-broad permissions, privileged operations exposed to ordinary users                  |
| IA-2  | Identification and Authentication (Organizational Users) | Authentication of staff/organizational users, MFA paths                                                 |
| IA-5  | Authenticator Management                                 | Password storage, reset flows, hardcoded authenticators, token lifecycle                                |
| AU-2  | Event Logging                                            | Which security events the application records                                                           |
| AU-3  | Content of Audit Records                                 | Actor, action, object, time, outcome in records                                                         |
| AU-9  | Protection of Audit Information                          | Whether application users can alter or delete audit records                                             |
| SC-8  | Transmission Confidentiality and Integrity               | Client TLS verification, plain-HTTP endpoints hardcoded for sensitive calls. Server TLS is out of scope |
| SC-13 | Cryptographic Protection                                 | Algorithm and mode choices in code                                                                      |
| SC-23 | Session Authenticity                                     | Session fixation, token validation, CSRF-relevant session handling                                      |
| SI-10 | Information Input Validation                             | Validation and injection prevention                                                                     |
| SI-11 | Error Handling                                           | Error responses and information disclosure                                                              |
| SA-8  | Security and Privacy Engineering Principles              | Fail-closed design, centralization of controls                                                          |
| SA-11 | Developer Testing and Evaluation                         | Security tests present in the repository                                                                |
| SA-15 | Development Process, Standards, and Tools                | Committed analysis or quality configuration; the process itself is `NOT_ASSESSED`                       |

Families to consider beyond the list when evidence exists: other `AC`, `IA`, `AU`, `SC`, `SI`, `SA` controls, and `SR`
(Supply Chain Risk Management, for example SR-3, SR-4, SR-11) for dependency provenance and integrity evidence.

Cite as `SP 800-53 Rev. 5 AC-3`.

## SP 800-218 SSDF 1.1

Tasks with realistic code-level evidence:

- `PW.1.1` risk modeling (only if threat-model artifacts exist)
- `PW.4.1`, `PW.4.4` reuse and verification of third-party components
- `PW.5.1` secure coding practices
- `PW.7.2` code review and analysis (artifacts only)
- `PW.8.2` executable code testing (tests present)
- `PW.9.1`, `PW.9.2` secure default settings in the application
- `PS.1.1` protection of code (committed secrets are relevant counter-evidence)
- `RV.1.1` identifying vulnerabilities in components

Organizational practices (`PO.*` and most of `RV.*`) are `NOT_ASSESSED`. SSDF 1.2 is a draft and is not a baseline.

## CSF 2.0

Use for high-level traceability only, at category or subcategory level: `PR.AA` identity management, authentication and
access control; `PR.DS` data security; `PR.PS` platform security, including `PR.PS-06` secure software development;
`ID.RA` risk assessment; `DE.CM` continuous monitoring (code-level logging hooks only). `GV`, `RS`, `RC` are normally
`NOT_ASSESSED`.

## SP 800-63-4

Applies when the application implements identity proofing, authentication or federation. Relevant volumes: 800-63A-4
(proofing), 800-63B-4 (authentication and authenticator management: password rules, rate limiting, session management,
recovery), 800-63C-4 (federation and assertions). Cite the volume and, only when verified against the official text, the
section. Do not assign an IAL, AAL or FAL to the application.

## SP 800-218A

Only when the repository contains AI model development code (training, fine-tuning, model or dataset pipelines). Merely
calling a hosted LLM API does not by itself make it applicable; such calls are reviewed as external integrations.
