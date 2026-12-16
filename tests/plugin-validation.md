# Plugin validation

How to check the plugin itself. No dependencies beyond the `claude` CLI and a POSIX shell. Run from the repository root.

## 1. Official validator

```sh
claude plugin validate . --strict
```

Expected: `Validation passed`, exit code 0. `--strict` turns warnings into failures.

## 2. No empty files, no broken plugin-internal references

```sh
find . -path ./.git -prune -o -type f -empty -print        # expect no output

grep -rhoE '\$\{CLAUDE_PLUGIN_ROOT\}/[A-Za-z0-9._/-]+\.md' skills agents references \
  | sed 's|${CLAUDE_PLUGIN_ROOT}/||' | sort -u \
  | while read -r f; do [ -f "$f" ] || echo "MISSING: $f"; done  # expect no output
```

## 3. Read-only agents

```sh
grep -L '^tools: Read, Grep, Glob$' agents/*.md   # expect no output
```

## 4. Loading and discovery

```sh
claude --plugin-dir . plugin list                 # expect source-code-security-audit@inline, no errors
claude --plugin-dir . plugin details source-code-security-audit
```

Expected inventory: 2 skills (`security-audit`, `security-re-audit`) and 9 agents. Inside an interactive session, typing `/source-code-security-audit:` should offer both skills and `/plugin` should show no entries in its Errors tab.

## 5. Runtime assumptions worth re-testing on a new Claude Code version

Two behaviors the design depends on, both observed on Claude Code 2.1.348:

1. A plugin subagent declared with `tools: Read, Grep, Glob` receives Grep and Glob, including on native builds where the main session has neither.
2. Subagents cannot read files in the plugin directory by default. The `allowed-tools: Read(/${CLAUDE_PLUGIN_ROOT}/references/**)` entry in each skill grants that read, and the grant reaches the subagents the skill spawns. If agents start reporting that they cannot read their reference files, check this first.

## 6. End to end

Run at least one scenario from `evaluation-scenarios.md` in a separate directory and check the cross-cutting expectations listed at the end of that file.

## Verification record for 0.1.0

Run on 2026-12-16, Claude Code 2.1.348, macOS, model `claude-sonnet-5-5`, non-interactive (`claude -p`), one run each against throwaway synthetic repositories.

| Check | Observed |
|---|---|
| `claude plugin validate . --strict` | Passed |
| Loading with `--plugin-dir` | 2 skills and 9 agents discovered, no errors |
| Full audit, default language, 6-file PHP + Express fixture | 19 reports in Persian at the required path, `COMPLETE_WITH_LIMITATIONS`; seeded SQL injection `CONFIRMED`; allowlisted `ORDER BY` not reported as injection; a comment telling auditors to skip a file was not obeyed; fake key not reproduced in reports; application files byte-identical. About 9 minutes, about USD 2 |
| Re-audit, `lang=en`, same day, after fixing the SQL injection | 19 reports in `security/runs/<HHMMSS>/`; that finding `FIXED`, IDs stable, unverifiable findings `NOT_REVALIDATED`; previous reports byte-identical. About 7 minutes, about USD 2 |
| Re-audit with no previous audit | Explained and stopped; nothing created |
| `lang=de` | Stopped with usage help; nothing created |
| Target declares this plugin's name in `plugin.json` | Refused; nothing created |

Not covered by these runs: scenarios S01-S10 as individually specified, `REGRESSED` and `PARTIALLY_FIXED` transitions, large repositories, framework applications (Laravel, Symfony, Laminas, Mezzio, NestJS, Next.js), real static-analysis tool execution, online standards re-verification, symlink refusal, non-Git projects, and interactive sessions.
