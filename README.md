# source-code-security-audit

A Claude Code plugin that performs evidence-based security audits of application source code and writes the results as Markdown reports into the audited repository.

It audits **source code only**. It is not an infrastructure scanner, a penetration testing tool, or a certification.

> Version 0.2.0. See [Limitations](#limitations) before relying on its output.

## Supported technologies

| Area | Coverage |
|---|---|
| PHP | Laravel, Symfony, Laminas, Mezzio; other frameworks with generic checks |
| Server-side JS/TS | Express, NestJS, Next.js; other frameworks with generic checks |
| Frontend | React, Vue, Angular, Next.js client code, server-rendered templates |
| Communication | REST, GraphQL, webhooks, OAuth2, JWT, WebSockets, outbound HTTP, queues |
| Dependencies | Composer; npm, Yarn and pnpm manifests and lockfiles |
| Project shapes | Monoliths, modular applications, microservice repositories, monorepos |

## Requirements

- Claude Code (developed and tested on 2.1.348)
- Git is recommended in the audited project, not required
- Nothing else: no packages, no MCP servers, no hooks, no Docker, no database

## Installation and use

Clone this repository anywhere, then start Claude Code **in the project you want to audit** and point it at the clone:

```sh
git clone <this-repository-url> ~/tools/source-code-security-audit

cd /path/to/your/php-or-node-project
claude --plugin-dir ~/tools/source-code-security-audit
```

The plugin is loaded for that session only. Nothing is installed globally.

## Commands

| Command | What it does |
|---|---|
| `/source-code-security-audit:security-audit` | Full audit, reports in English |
| `/source-code-security-audit:security-audit lang=fa` | Full audit, reports in Persian |
| `/source-code-security-audit:security-re-audit` | Compare against the latest previous audit, reports in English |
| `/source-code-security-audit:security-re-audit lang=fa` | Same, reports in Persian |

Both run only when typed explicitly. English (`lang=en`) is the default; Persian is available with `lang=fa`. Identifiers, status tokens, CWE IDs, CVSS vectors, code and file names stay in English in both languages.

### Example: a PHP project

```sh
cd ~/code/billing-api          # Laminas / Mezzio / Laravel / Symfony ...
claude --plugin-dir ~/tools/source-code-security-audit
> /source-code-security-audit:security-audit lang=fa
```

### Example: a Node.js project, audited and later re-audited

```sh
cd ~/code/dashboard            # Express / NestJS / Next.js ...
claude --plugin-dir ~/tools/source-code-security-audit
> /source-code-security-audit:security-audit
# ...fix the findings, commit...
> /source-code-security-audit:security-re-audit
```

## Audit process

1. **Discovery**: inventory of languages, frameworks, entry points and first-party code.
2. **Threat model**: assets, trust boundaries, data flows, abuse cases; selection of the ASVS level (L2 by default).
3. **Specialized audits**: only the agents relevant to the detected code, in parallel.
4. **Static checks**: locally available tools that are safe to run. Anything needing network access or able to execute project code needs your approval first.
5. **Validation**: a separate agent re-reads the code and tries to disprove every candidate finding.
6. **Compliance mapping**: ASVS 5.0.0 and other OWASP references, ISO/IEC 27000 family, NIST, CIS v8.1.
7. **Risk assessment**: severity, confidence, and a CVSS 4.0 vector where the evidence justifies one.
8. **Reports**: 19 files, followed by completeness checks.

## Report structure

```text
<audited-repository>/
└── audit/report/<YYYY-MM-DD>/security/
    ├── 00-index.md
    ├── 01-executive-summary.md
    ├── 02-scope-and-methodology.md
    ├── 03-repository-inventory.md
    ├── 04-security-architecture-and-data-flows.md
    ├── 05-threat-model.md
    ├── 06-security-findings.md
    ├── 07-owasp-assessment.md
    ├── 08-iso-27000-assessment.md
    ├── 09-nist-assessment.md
    ├── 10-cis-assessment.md
    ├── 11-php-security-assessment.md
    ├── 12-nodejs-security-assessment.md
    ├── 13-api-and-integration-assessment.md
    ├── 14-dependency-and-third-party-code-assessment.md
    ├── 15-analysis-and-test-evidence.md
    ├── 16-remediation-roadmap.md
    ├── 17-coverage-and-limitations.md
    ├── 18-re-audit-comparison.md
    └── runs/<HHMMSS>/        # later runs on the same day, same 19 files
```

The date is the local date of the machine. Existing reports are never overwritten.

## Plugin architecture

```text
.claude-plugin/plugin.json    manifest
skills/                       the two orchestrators (the only components that write reports)
agents/                       nine subagents, each limited to Read, Grep, Glob
references/methodology/       process, scope, evidence rules, risk, reporting
references/standards/         dated standards baseline and control mappings
references/technical/         vulnerability checklists by domain
references/frameworks/        PHP and JS/TS framework specifics
templates/                    report templates
tests/                        evaluation scenarios, behavioral contract, validation steps
```

| Agent | Responsibility |
|---|---|
| `repository-discovery` | Inventory and work split |
| `php-security-auditor` | PHP and PHP frameworks |
| `nodejs-security-auditor` | Server-side Node.js and TypeScript |
| `frontend-security-auditor` | Browser-side code and templates |
| `api-integration-auditor` | APIs, webhooks, outbound and service-to-service communication |
| `business-logic-auditor` | Workflows, tenancy, races, financial logic |
| `dependency-auditor` | Manifests and lockfiles |
| `standards-compliance-auditor` | Control mapping with code evidence |
| `findings-validator` | Independent verification of every candidate finding |

## Security and permission boundaries

It helps to know which boundaries are enforced by Claude Code and which are instructions to the model.

**Enforced by Claude Code**
- The nine subagents have only `Read`, `Grep` and `Glob`. They cannot write files, run commands or use the network.
- `Edit` and `NotebookEdit` are removed while a skill is active.
- The skills pre-approve only reading the plugin's own manifest, reference and template files (and, for the re-audit, the audit skill file). Other actions go through your normal permission settings.

**Instructed, not sandboxed**
- The orchestrator needs `Write` for the reports and uses `Bash` for Git, directory creation and approved tools. That it writes only under `audit/report/`, does not run the application and asks before network lookups is required by its instructions; the plugin ships no hook or sandbox that enforces it. Read permission prompts before approving them, especially if you use an auto-accepting permission mode.

**Recommendations**
- For untrusted code, run the audit on a disposable clone. The audit treats repository content as data, but no prompt-level defense against prompt injection is complete.
- Source code that Claude reads is sent to the model provider configured for your Claude Code, as in any Claude Code session. The plugin sends it nowhere else.
- Reports describe unpatched vulnerabilities. Decide deliberately whether `audit/` should be committed. The plugin does not edit your `.gitignore`.

## Out of scope

OS and server hardening, Docker and container runtime, Nginx/Apache configuration, firewalls and network scanning, cloud infrastructure, Kubernetes and IaC, and the configuration of database servers, Redis, RabbitMQ, NATS or MinIO. Application code that talks to these systems is in scope. Details: [audit-scope.md](references/methodology/audit-scope.md).

## Limitations

- Findings come from LLM-driven static review. There will be false negatives and, despite validation, false positives. Runs are not deterministic. Treat the output as input to a human reviewer.
- Nothing is executed, so runtime-only behavior cannot be confirmed.
- Without authorized advisory lookups, dependency vulnerabilities are mostly reported as unverified risks.
- Large repositories may be sampled; report 17 states what was not read. A full audit can take a long time and use a significant number of tokens.
- CVSS 4.0 numeric scores are given only if a calculator was available; otherwise the report has the vector and a calculator link.
- ISO editions and CIS safeguard titles in the bundled baseline were partly verified through secondary sources. See [standards-catalog.md](references/standards/standards-catalog.md).
- Compliance reports describe code-level evidence. They do not establish ISO, NIST or CIS compliance.
- Detection accuracy has not been measured. The scenarios in [tests/evaluation-scenarios.md](tests/evaluation-scenarios.md) are provided for that purpose.

## Troubleshooting

| Problem | Check |
|---|---|
| Commands do not appear | Was Claude Code started with `--plugin-dir <absolute path to this repo>`? Run `claude --plugin-dir <path> plugin list`, or look at the Errors tab in `/plugin` |
| Permission prompt or denial for files under the plugin directory | The skill pre-approves its references and templates. If your settings or Claude Code version still block them, add `--add-dir <path to this repo>` |
| Agents say they cannot read their reference files | Same as above |
| Non-interactive run (`claude -p`) writes nothing | Writing reports and running `mkdir`/`git`/`date` need permission. Grant them for that run, e.g. `--permission-mode acceptEdits` with suitable `--allowedTools` |
| Re-audit says no baseline exists | It needs `audit/report/*/security/00-index.md` with status `COMPLETE` or `COMPLETE_WITH_LIMITATIONS` |
| Audit refuses to start | It will not audit this plugin's repository, or write through a symlinked `audit/` directory |

## Local development

```sh
claude plugin validate . --strict
claude --plugin-dir . plugin details source-code-security-audit
```

Edit files and run `/reload-plugins` in an open session to pick up changes. More checks: [tests/plugin-validation.md](tests/plugin-validation.md). Behavior that changes should keep [tests/expected-behavior.md](tests/expected-behavior.md) true.

## Updating the plugin

Users of a clone update with `git pull` and start a new session. Maintainers bump `version` in `.claude-plugin/plugin.json`, add a `CHANGELOG.md` entry, run the validation steps and tag the release. Refresh `references/standards/standards-catalog.md` (and the ASVS index, when a new ASVS release is adopted) as part of a release.

## Publishing in a Git repository

1. Review the content and choose a license; add a `LICENSE` file. Note that the ASVS index in `references/standards/owasp.md` is adapted from OWASP ASVS under CC BY-SA 4.0 and keeps that license and attribution.
2. Set your own `author`, and optionally `homepage`, `repository` and `license`, in `plugin.json`.
3. Run `claude plugin validate . --strict` and at least one end-to-end evaluation scenario.
4. Commit, push, and tag `v0.1.0`.
5. A marketplace entry can be added later as a separate step; this release deliberately ships without marketplace configuration.
