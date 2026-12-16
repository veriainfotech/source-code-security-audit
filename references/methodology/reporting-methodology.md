# Reporting methodology

The output contract is defined in `${CLAUDE_PLUGIN_ROOT}/references/reporting/unified-audit-report-standard.md` and the layout of files `00` to `10` in `${CLAUDE_PLUGIN_ROOT}/templates/`. Both are binding. This file adds only what is specific to security audits.

## Category

Category `security`, `audit_type: security`, ID prefix `SEC` (`SEC-YYYYMMDD-NNN`).

## Specialist reports

A run writes 22 files: the 11 common files and these 11, each following `templates/specialist-report.md`.

| File | Content |
|---|---|
| `11-owasp-assessment.md` | ASVS requirement results at the selected level; Top 10, API Top 10, WSTG mappings; SAMM code-level observations; MASVS or `NOT_APPLICABLE` |
| `12-iso-27000-assessment.md` | 27001 Annex A / 27002 and related ISO family mappings with code evidence |
| `13-nist-assessment.md` | CSF 2.0, SSDF, SP 800-53, SP 800-63, and 800-218A when relevant |
| `14-cis-assessment.md` | Applicable CIS Controls and Safeguards |
| `15-php-security-assessment.md` | PHP and PHP framework results, or `NOT_APPLICABLE` with evidence of absence |
| `16-nodejs-security-assessment.md` | Node.js/TypeScript backend and framework results, or `NOT_APPLICABLE` with evidence of absence |
| `17-frontend-security-assessment.md` | Browser-side code and template results, including XSS and token handling, or `NOT_APPLICABLE` with evidence of absence |
| `18-api-and-integration-assessment.md` | Endpoint authorization matrix, webhooks, inter-service and external communication |
| `19-database-access-and-data-security-assessment.md` | Query construction, SQL and NoSQL injection surface, tenant scoping, sensitive data handling and data protection in code |
| `20-dependency-security-assessment.md` | Components and versions; verified vulnerabilities and unverified dependency risks in separate subsections |
| `21-threat-model.md` | Assets, actors, entry points, attack surfaces, threat scenarios, assumptions, abuse cases |

Reports 11 to 14 put their control mappings under `## Assessment` as a table with the columns: Standard, Edition, Control / requirement ID, Requirement summary, Applicability, Evidence (`path:line`), Result, Finding IDs, Gap explanation. Result is one of `IMPLEMENTED`, `PARTIALLY_IMPLEMENTED`, `NOT_IMPLEMENTED_OR_NOT_EVIDENCED`, `NOT_APPLICABLE`, `NOT_ASSESSED`. Gaps that are not vulnerabilities get IDs `SEC-GAP-NNN`. Never claim certification or overall compliance.

## Domain content of the common files

- `02-scope-and-methodology.md`: under Method, include the ASVS level with its justification and each standard's edition and verification date.
- `04-architecture-and-data-flows.md`: trust boundaries, authentication and authorization boundaries, sensitive data flows. No infrastructure diagrams.
- `06-standards-assessment.md`: the summary across OWASP, ISO/IEC 27000, NIST and CIS, with links to reports 11 to 14.
- `09-coverage-and-limitations.md`: one row for each of the 23 coverage areas in the audit methodology.

## Domain details of a finding

Every security finding ends with this subsection:

```markdown
#### Domain details

| Item | Value |
|---|---|
| CWE | <CWE-n name> |
| CVSS 4.0 | <vector + score or "not computed", or "not assigned" + reason> |
| OWASP | <ASVS v5.0.0-Vx.y.z; Top 10:2025 Axx; API Top 10:2023 APIx where applicable> |
| ISO | <ISO/IEC 27001:2022 Annex A x.y, or "Not applicable"> |
| NIST | <SP 800-53 Rev. 5 XX-n; SSDF 1.1 task, or "Not applicable"> |
| CIS | <CIS Controls v8.1 Safeguard 16.x, or "Not applicable"> |

Evidence chain:

1. Source: <path:line, what>
2. Propagation: <path:line, what>
3. Sink: <path:line, what>

- Controls checked: <where a mitigation could have been and what was found>
- Attack prerequisites: <role, access, configuration>
- Attack scenario: <credible steps, no weaponized payload>
- Validation: <validator verdict, what was re-checked, anything still unverified>
```

The fingerprint's root cause key is the CWE ID.

## Additional completeness checks

- Every compliance row has an identifier, edition, evidence and result.
- No secret values: search the reports for the secrets seen during the audit and for key patterns (`AKIA`, `-----BEGIN`, `password =`).
- Spot-check at least the `CRITICAL` and `HIGH` findings: the cited `path:line` contains the quoted code.

## Baselines written by plugin versions before 0.3.0

Versions up to 0.2.0 wrote reports without frontmatter. For a re-audit, such a run is also a valid baseline when its `00-index.md` records execution status `COMPLETE` or `COMPLETE_WITH_LIMITATIONS` and `06-security-findings.md` contains a finding ledger. Read its findings from that file. Findings carried over keep their original `SCSA-<AREA>-<NNN>` IDs; new findings get `SEC` IDs.
