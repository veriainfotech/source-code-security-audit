# Reporting methodology

## Report location

Reports are written inside the **target application repository**, never inside the plugin.

1. `ROOT` is the Git top-level directory of the current project, or the current project directory when it is not a Git repository.
2. Get the date from the local machine with `date +%F` (`DATE`) and the time with `date +%H%M%S` (`TIME`). Never take them from memory or from an example.
3. Run each command below as its **own Bash call, with literal paths**. Do not combine them with `&&`, loops, variables or command substitution: single commands can be matched by the user's permission rules and are easy for the user to review, a script is neither.
4. Check for symbolic links with `ls -ld` on each of `ROOT/audit`, `ROOT/audit/report`, `ROOT/audit/report/DATE` and `ROOT/audit/report/DATE/security` (a path that does not exist is fine). If any is a symbolic link, stop and tell the user: a link could redirect writes outside the repository.
5. Claim the directory:
   1. `mkdir -p ROOT/audit/report/DATE`
   2. `mkdir ROOT/audit/report/DATE/security` (no `-p`). If it succeeds, this is `REPORT_DIR`.
   3. Only if it failed because the directory already exists: `mkdir -p ROOT/audit/report/DATE/security/runs` (after the same `ls -ld` check on `runs`), then `mkdir ROOT/audit/report/DATE/security/runs/TIME` (no `-p`). If that exists too, try `TIME-2`, `TIME-3`, and so on. The one that succeeds is `REPORT_DIR`.

   `mkdir` without `-p` fails on an existing directory, which is what guarantees an earlier run is never reused.
6. Immediately write `REPORT_DIR/00-index.md` from the index template with status `IN_PROGRESS`. This proves reports can be written **before** any expensive analysis starts. If directory creation or this write is denied or fails, stop now and tell the user which permission is needed; do not run the audit.
7. The first run of a day gets `audit/report/<YYYY-MM-DD>/security/`. Later runs get `audit/report/<YYYY-MM-DD>/security/runs/<HHMMSS>/` and record the primary directory in their `00-index.md`. Files of earlier runs, including the primary `00-index.md`, are not modified to mention the new run.

## Files

All 19, always, with exactly these names:

| File | Content | Template |
|---|---|---|
| `00-index.md` | Identification, date, project, scope, report inventory with links, execution status | `audit-index.md` |
| `01-executive-summary.md` | Overall assessment, critical and high findings, main weaknesses, compliance gaps, key recommendations, limitations | `executive-summary.md` |
| `02-scope-and-methodology.md` | Scope, exclusions, methodology, standards with editions and verification dates, tools actually used, techniques, ASVS level + justification, limitations | — |
| `03-repository-inventory.md` | Languages, frameworks and versions, modules, source directories, entry points, API coverage, manifests, files inspected, files excluded and why, unreviewed components | — |
| `04-security-architecture-and-data-flows.md` | Components, trust boundaries, authentication boundaries, authorization boundaries, sensitive data flows, inter-module communication, external integrations. No infrastructure diagrams | — |
| `05-threat-model.md` | Assets, actors, entry points, attack surfaces, threat scenarios, assumptions, abuse cases | — |
| `06-security-findings.md` | Finding ledger, then every validated finding in full | `finding-template.md` |
| `07-owasp-assessment.md` | ASVS requirement results at the selected level; Top 10, API Top 10, WSTG mappings; SAMM code-level observations; MASVS or Not Applicable | `compliance-template.md` |
| `08-iso-27000-assessment.md` | 27001 Annex A / 27002 and related ISO family mappings with code evidence | `compliance-template.md` |
| `09-nist-assessment.md` | CSF 2.0, SSDF, SP 800-53, SP 800-63, and 800-218A when relevant | `compliance-template.md` |
| `10-cis-assessment.md` | Applicable CIS Controls and Safeguards | `compliance-template.md` |
| `11-php-security-assessment.md` | PHP and PHP framework results, referencing Finding IDs; or Not Applicable with evidence of absence | — |
| `12-nodejs-security-assessment.md` | Node.js/TypeScript backend and framework results; or Not Applicable with evidence of absence | — |
| `13-api-and-integration-assessment.md` | Endpoint authorization matrix, webhooks, inter-service and external communication | — |
| `14-dependency-and-third-party-code-assessment.md` | Components and versions; verified vulnerabilities and unverified dependency risks in separate sections | — |
| `15-analysis-and-test-evidence.md` | Analysis performed, agents run, tools detected, commands actually run with outcomes, checks Not Performed, rejected candidates | — |
| `16-remediation-roadmap.md` | Critical, High, Medium, Low, Informational, in that order; related fixes grouped; each item lists Finding IDs and a verification step | — |
| `17-coverage-and-limitations.md` | Coverage matrix and insufficient-evidence list | `coverage-template.md` |
| `18-re-audit-comparison.md` | Re-audit: baseline reference, per-finding transitions, new findings, compliance comparison. Initial audit: a statement that no comparison was performed | — |

Templates are in `${CLAUDE_PLUGIN_ROOT}/templates/`.

## Ownership of content

A finding is described in full once, in report 06. Other reports refer to it by ID and link (`[SCSA-INJ-001](06-security-findings.md#scsa-inj-001)`). Give each finding heading an explicit anchor `<a id="scsa-inj-001"></a>` so links work in any language.

## Language

- `fa`: prose, headings and table labels in Persian. `en`: in English.
- Unchanged in both: file names, Finding IDs, status tokens (`CONFIRMED`, `IMPLEMENTED`, `FIXED`, …), standard names and identifiers, CWE IDs, CVSS vectors, code, paths, commands.
- Keep established technical terms in English inside Persian text (SQL Injection, middleware, token). Put code and paths in backticks so bidirectional text renders correctly.
- Templates are written in English and describe structure; translate their labels for `fa`.

## Completeness checks

Run all of them before the final status is set:

1. All 19 files exist in `REPORT_DIR` and none is empty (`ls -la`).
2. No unresolved template placeholders: search the reports for `{{`.
3. Every Finding ID referenced anywhere exists in the report 06 ledger.
4. Every finding in the ledger has a full entry with all required fields, or (re-audit only) is a carried-over `FIXED` entry with its closing evidence.
5. Severity and status of each finding agree across reports 01, 06, 16 and 17; counts in 01 equal counts in the ledger.
6. Every relative link between reports points to an existing file.
7. Every compliance row has an identifier, edition, evidence and result. No claim of certification or of overall compliance with ISO, NIST or CIS.
8. No secret values: search the reports for the secrets seen during the audit and for key patterns (`AKIA`, `-----BEGIN`, `password =`).
9. Spot-check at least the Critical and High findings: the cited `path:line` contains the quoted code.
10. Re-audit only: every baseline ledger ID has exactly one status in report 18.

## Execution status

- `COMPLETE` — all applicable areas assessed, all checks pass.
- `COMPLETE_WITH_LIMITATIONS` — reports are valid, some areas are partial or not assessed; limitations are listed.
- `INCOMPLETE` — a phase failed or reports are missing. State what. An `INCOMPLETE` run is not a valid re-audit baseline.
- `IN_PROGRESS` — interim value only.

Static-only analysis is the normal mode of this plugin and does not by itself prevent `COMPLETE`.
