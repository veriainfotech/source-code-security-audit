# Standards catalog and baseline

Baseline established **2026-12-16**, at plugin development time (version 0.1.0).

## Bundled baseline

"How verified" describes what was actually done on that date. "Secondary" means the official site was not readable and
the entry rests on search results; "Not re-verified" means it is recorded from prior knowledge and must be checked
before being relied on.

| Standard                          | Edition                            | Status                                                         | How verified 2026-12-16                                                  | Official source                                                                  |
|-----------------------------------|------------------------------------|----------------------------------------------------------------|--------------------------------------------------------------------------|----------------------------------------------------------------------------------|
| OWASP ASVS                        | 5.0.0 (May 2025)                   | Final (5.0.1 planned, unreleased)                              | Official site and repository                                             | https://github.com/OWASP/ASVS/tree/v5.0.0                                        |
| OWASP Top 10                      | 2025                               | Current                                                        | Official site                                                            | https://top10.owasp.org/2025/                                                    |
| OWASP API Security Top 10         | 2023                               | Current                                                        | Official site                                                            | https://api-security.owasp.org/                                                  |
| OWASP WSTG                        | 4.2                                | Final (5.0 in development)                                     | Official site                                                            | https://owasp.org/www-project-web-security-testing-guide/                        |
| OWASP SAMM                        | 2.0 model                          | Current                                                        | Official site                                                            | https://owaspsamm.org/model/                                                     |
| OWASP MASVS                       | 2.1.0                              | Current release                                                | Official repository releases                                             | https://github.com/OWASP/owasp-masvs/releases                                    |
| ISO/IEC 27001                     | 2022 + Amd 1:2024                  | Final                                                          | Secondary (iso.org refused automated access; search result of ISO pages) | https://www.iso.org/standard/27001                                               |
| ISO/IEC 27002                     | 2022                               | Final                                                          | Secondary                                                                | https://www.iso.org/standard/75652.html                                          |
| ISO/IEC 27034-1                   | 2011 (series has further parts)    | Believed final                                                 | Not re-verified                                                          | https://www.iso.org/standard/44378.html                                          |
| ISO/IEC 27701                     | 2025 (ed. 2; replaces 2019)        | Final, published 2025-10                                       | Secondary                                                                | https://www.iso.org/search.html?q=27701                                          |
| ISO/IEC 27035-1                   | 2023                               | Believed final                                                 | Secondary, edition only; status not confirmed                            | https://www.iso.org/search.html?q=27035-1                                        |
| ISO/IEC 27032                     | 2023                               | Believed final                                                 | Secondary, edition only; status not confirmed                            | https://www.iso.org/search.html?q=27032                                          |
| NIST CSF                          | 2.0 (CSWP 29, 2024-02-26)          | Final                                                          | Official site                                                            | https://csrc.nist.gov/pubs/cswp/29/the-nist-cybersecurity-framework-csf-20/final |
| NIST SP 800-218 (SSDF)            | 1.1 (2022-02)                      | Final                                                          | Official site                                                            | https://csrc.nist.gov/pubs/sp/800/218/final                                      |
| NIST SP 800-218 Rev. 1 (SSDF 1.2) | IPD 2025-12-17                     | **Draft** (no final found). Not a baseline                     | Official site                                                            | https://csrc.nist.gov/pubs/sp/800/218/r1/ipd                                     |
| NIST SP 800-53                    | Rev. 5, release 5.2.0 (2025-08-27) | Final                                                          | Official site                                                            | https://csrc.nist.gov/pubs/sp/800/53/r5/upd1/final                               |
| NIST SP 800-63                    | Revision 4 (2025-07)               | Final; supersedes 800-63-3                                     | Official site                                                            | https://csrc.nist.gov/pubs/sp/800/63/4/final                                     |
| NIST SP 800-218A                  | 2024-07-26                         | Final                                                          | Official site                                                            | https://csrc.nist.gov/pubs/sp/800/218/a/final                                    |
| CIS Critical Security Controls    | 8.1                                | Current                                                        | Version: official site. Safeguard 16.x titles: secondary                 | https://www.cisecurity.org/controls/v8-1                                         |
| CVSS                              | 4.0                                | Current                                                        | Official site                                                            | https://www.first.org/cvss/v4-0/                                                 |
| CWE                               | 5.0                                | Current per cwe.mitre.org (page date stamps were inconsistent) | Official site                                                            | https://cwe.mitre.org/                                                           |
| CAPEC                             | 3.9                                | Current                                                        | Official site                                                            | https://capec.mitre.org/                                                         |
| MITRE ATT&CK                      | 20.1 (2026-10)                     | Current                                                        | Official site                                                            | https://attack.mitre.org/resources/versions/                                     |
| NVD / CVE                         | Live databases                     | n/a                                                            | Not re-verified                                                          | https://nvd.nist.gov/                                                            |
| OSV                               | Live database                      | n/a                                                            | Official site reachable                                                  | https://osv.dev/                                                                 |

## Per-audit re-verification

At the start of each audit, if a web search or fetch tool is available:

1. Check the official source of each standard that will be cited for a newer final edition or a status change. Queries
   contain only standard names; nothing about the audited project.
2. Record in report 02: name, edition, publication status, verification date, source URL, and whether it is final,
   draft, withdrawn or superseded.
3. If a newer final edition exists than the bundled identifiers support, say so and keep mapping to the bundled edition
   unless the new identifiers can be read from the official source.
4. A draft is never the primary baseline while a final edition exists.

If no online tool is available or it fails, use this table and record "bundled baseline of 2026-12-16, not re-verified
this run".

## Citation rules

- Always cite edition with identifier: `ASVS v5.0.0-V8.2.2`, `ISO/IEC 27001:2022 Annex A 8.28`, `SP 800-53 Rev. 5 AC-3`,
  `CIS v8.1 Safeguard 16.12`.
- Do not reproduce ISO text. Use identifiers, short titles and own-words summaries.
- If an authoritative document is unavailable and a requirement's content is unknown, record the limitation. Do not
  reconstruct requirements from memory.
