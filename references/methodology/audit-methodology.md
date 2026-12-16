# Audit methodology

The audit is evidence-driven: a conclusion is only as strong as the source-code evidence behind it, and anything not
examined is reported as not examined.

## Phases

| Phase                            | Output                                     | Owner                          | Exit condition                                                           |
|----------------------------------|--------------------------------------------|--------------------------------|--------------------------------------------------------------------------|
| 1. Repository discovery          | Inventory of first-party code              | `repository-discovery`         | Every top-level directory is classified or listed as uninspected         |
| 2. Architecture and threat model | Trust boundaries, data flows, threats      | Orchestrator                   | Every entry-point class has at least one threat considered               |
| 3. Specialized code audits       | Candidate findings + coverage statements   | Specialist agents, in parallel | Every applicable agent returned coverage, or its scope is `NOT_ASSESSED` |
| 4. Static analysis               | Tool results, commands, non-runs           | Orchestrator                   | Every considered tool is recorded as run, unavailable, or not authorized |
| 5. Validation                    | Verdict per candidate                      | `findings-validator`           | No candidate without a verdict                                           |
| 6. Compliance mapping            | Control results and gap records            | `standards-compliance-auditor` | Every mapping traces to an identifier and evidence                       |
| 7. Risk assessment               | Priority, confidence, CVSS where justified | Orchestrator                   | Every retained finding is rated                                          |
| 8. Reporting                     | 22 Markdown reports                        | Orchestrator                   | Completeness checks pass                                                 |

## Coverage areas

Each area ends the audit as `ASSESSED`, `PARTIALLY_ASSESSED`, `NOT_ASSESSED` or `NOT_APPLICABLE` in report 09. Areas are
not limited to the OWASP Top 10.

1. Application security architecture
2. Threat modeling
3. Authentication
4. Authorization and access control
5. Input validation
6. Output encoding
7. Injection prevention
8. API security
9. Database access security
10. File upload and processing
11. Encryption and cryptography
12. Session and token security
13. Business logic security
14. Logging and audit trails
15. Error handling
16. Data privacy and sensitive information
17. Frontend security
18. Application communication and integrations
19. PHP security
20. Node.js security
21. Framework-specific security
22. Dependencies and third-party components
23. Security testing coverage (what security-relevant behavior the project's own tests exercise, assessed by reading
    them)

## Adapting to the repository shape

- **Monolith**: split specialist work by domain or top-level module when it is too large for one pass.
- **Modular application**: audit each module, then the seams: shared auth, shared helpers, cross-module calls that
  assume the caller already authorized.
- **Microservices in one repository**: treat each service as a trust boundary. Check how each service authenticates its
  callers; "internal" is not an authorization control.
- **Monorepo**: inventory each workspace/package separately, including its manifests and lockfile ownership. Coverage is
  reported per package.

## Sampling

Prefer full reading of security-relevant code: entry points, auth, data access, file handling, outbound calls, payment
and state-changing flows. When size forces sampling, order by exposure (unauthenticated entry points first), record what
was sampled and how, and mark the area `PARTIALLY_ASSESSED`. Never describe a sampled area as fully assessed.

## Static analysis tools

Check availability with `command -v <tool>` and, for project-local binaries, by looking for the file (`vendor/bin/…`,
`node_modules/.bin/…`). Never install anything, and never use `npx`, `pnpm dlx` or similar, which can download code.

| Tool                    | Policy                                                                                                                                                           | Safe form                                                                                                                                                                 |
|-------------------------|------------------------------------------------------------------------------------------------------------------------------------------------------------------|---------------------------------------------------------------------------------------------------------------------------------------------------------------------------|
| Semgrep                 | Run only with rules already on disk                                                                                                                              | `semgrep scan --metrics=off --disable-version-check --config <local rules> --json <path>`. `--config auto`, `p/…` and registry rules need network: authorization required |
| Gitleaks                | May run locally                                                                                                                                                  | `gitleaks dir --redact=100 --no-banner <path>` (older versions: `detect --no-git --redact`). Always redacted; report to stdout                                            |
| Trivy                   | May run only with an existing local DB, filesystem mode                                                                                                          | `trivy fs --offline-scan --skip-db-update --skip-java-db-update --scanners vuln,secret <path>`. Never `misconfig`, `image`, `k8s`                                         |
| OSV-Scanner             | Offline DB only, otherwise authorization required                                                                                                                | `osv-scanner --offline …`                                                                                                                                                 |
| Composer Audit          | Network: authorization required                                                                                                                                  | `composer audit --locked --no-plugins --no-scripts`                                                                                                                       |
| npm / yarn / pnpm audit | Network: authorization required                                                                                                                                  | `npm audit --package-lock-only --ignore-scripts`                                                                                                                          |
| PHPStan, Psalm          | Authorization required: their project configuration can load bootstrap files and plugins, which executes code from the audited repository, and they write caches | Explain this when asking                                                                                                                                                  |

Rules:

- Ask once, listing each tool, the exact command and what leaves the machine. No answer, or a non-interactive session,
  means not authorized.
- Send tool output to stdout. Do not let a tool write report or cache files into the target repository.
- Secret-scanning output is used for locations and types only.
- A tool hit is a candidate finding and goes through validation like any other. A clean tool run is not evidence that an
  area is secure.
- Verify flags against the installed version's `--help` before running. If the safe form is not supported, do not run
  the tool.

## Checks that are never performed

Running the application or its tests, sending requests to it, executing proof-of-concept payloads, fuzzing, penetration
testing, network or port scanning, and anything that mutates data. Where one of these would be needed to settle a
question, the finding stays `POTENTIAL` or `NOT_VERIFIED` and report 07 lists the test as Not Performed.

## Domain workflow

The audit skills run a common sequence of steps. This section says what those steps mean for a security audit. The phases above are how the work is done.

### Read for this domain

Nothing beyond the common methodology files at this point. Specialist agents load their own references from `references/technical/`, `references/frameworks/` and `references/standards/`.

### Discovery

Spawn `source-code-security-audit:repository-discovery` with `ROOT` (and the `path` scope, if any) and wait for its inventory. Check the inventory against a file count (`git ls-files` or `find`); if material directories are missing, send it back for them.

Then read `${CLAUDE_PLUGIN_ROOT}/references/methodology/threat-modeling.md` and, from the inventory and the key files, build the data-flow description and threat model. Choose the ASVS verification level (default L2) and record the justification. Re-verify standard editions as `${CLAUDE_PLUGIN_ROOT}/references/standards/standards-catalog.md` describes; if online research is unavailable, use the bundled baseline and record that.

### Analysis

Select agents from evidence in the inventory:

| Agent (`source-code-security-audit:` prefix) | Run when |
|---|---|
| `php-security-auditor` | First-party PHP code exists |
| `nodejs-security-auditor` | First-party server-side JavaScript/TypeScript exists |
| `frontend-security-auditor` | Browser-side code or server-rendered templates exist |
| `api-integration-auditor` | Endpoints, webhooks, queues, sockets or outbound clients exist |
| `business-logic-auditor` | There are user roles, ownership, tenants, money or stateful workflows |
| `dependency-auditor` | Any supported manifest or lockfile exists |

Do not spawn an agent whose technology is absent; record `NOT_APPLICABLE` with the evidence. Spawn the selected agents in parallel, in one message. Each prompt contains `ROOT`, the exact paths in scope, the relevant part of the inventory and threat model, and any user-stated constraints. Agents return candidates with temporary IDs; you assign final IDs. If an agent fails or returns no coverage statement, retry it once with a narrower scope; if it fails again, mark that scope `NOT_ASSESSED`.

In a re-audit, also give each relevant agent the baseline findings for its area, with this task: locate the code as it is now, trace the original attack scenario end to end, and report with current evidence whether each path to the sink is closed, including sibling paths and bypasses of the fix. Cover the whole current codebase for new findings, not only the diff.

Then run the checks permitted by "Static analysis tools" above.

### Validation

Merge candidates and spawn `source-code-security-audit:findings-validator` (in batches if there are many). Pass claims, locations and proposed classifications, without the authoring agents' commentary. Every candidate, and in a re-audit every proposed `FIXED`, `PARTIALLY_FIXED` and `REGRESSED` status, must come back with a verdict. A `FIXED` the validator cannot confirm becomes `NOT_REVALIDATED` or `PARTIALLY_FIXED`.

### Standards assessment and rating

Spawn `source-code-security-audit:standards-compliance-auditor` with `ROOT`, the ASVS level, the inventory and the validated findings. Spot-check its identifiers against `${CLAUDE_PLUGIN_ROOT}/references/standards/` and remove any mapping you cannot trace. In a re-audit, compare control results with the baseline and flag differences caused only by a different standard edition, ASVS level or scope. Rate every retained finding with `${CLAUDE_PLUGIN_ROOT}/references/methodology/risk-assessment.md`.
