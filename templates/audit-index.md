# Security audit: {{project name}}

| Field | Value |
|---|---|
| Audit type | {{INITIAL or RE_AUDIT}} |
| Execution status | {{IN_PROGRESS, COMPLETE, COMPLETE_WITH_LIMITATIONS or INCOMPLETE}} |
| Audit date | {{YYYY-MM-DD, local}} |
| Started at | {{ISO 8601 local timestamp with offset}} |
| Target root | {{absolute path}} |
| Commit | {{sha, or "not a Git repository"}} {{"(dirty working tree)" if applicable}} |
| Report directory | {{repository-relative path}} |
| Primary report of this date | {{"this directory", or link to ../../00-index.md for a same-day run}} |
| Baseline audit | {{"none", or repository-relative path of the previous audit}} |
| ASVS level | {{L1, L2 or L3}} |
| Report language | {{fa or en}} |
| Plugin | source-code-security-audit {{version}} |

## Scope

{{Two to five sentences: what application, which parts were audited, which were excluded.}}

## Reports

| # | Report |
|---|---|
| 01 | [Executive summary](01-executive-summary.md) |
| 02 | [Scope and methodology](02-scope-and-methodology.md) |
| 03 | [Repository inventory](03-repository-inventory.md) |
| 04 | [Security architecture and data flows](04-security-architecture-and-data-flows.md) |
| 05 | [Threat model](05-threat-model.md) |
| 06 | [Security findings](06-security-findings.md) |
| 07 | [OWASP assessment](07-owasp-assessment.md) |
| 08 | [ISO/IEC 27000 assessment](08-iso-27000-assessment.md) |
| 09 | [NIST assessment](09-nist-assessment.md) |
| 10 | [CIS assessment](10-cis-assessment.md) |
| 11 | [PHP security assessment](11-php-security-assessment.md) |
| 12 | [Node.js security assessment](12-nodejs-security-assessment.md) |
| 13 | [API and integration assessment](13-api-and-integration-assessment.md) |
| 14 | [Dependency and third-party code assessment](14-dependency-and-third-party-code-assessment.md) |
| 15 | [Analysis and test evidence](15-analysis-and-test-evidence.md) |
| 16 | [Remediation roadmap](16-remediation-roadmap.md) |
| 17 | [Coverage and limitations](17-coverage-and-limitations.md) |
| 18 | [Re-audit comparison](18-re-audit-comparison.md) |

## Handling

These reports describe unpatched weaknesses. Review who can read them before committing or sharing this directory.
