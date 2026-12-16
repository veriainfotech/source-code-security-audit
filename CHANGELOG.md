# Changelog

This project follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and [Semantic Versioning](https://semver.org/).

## [0.2.0] - 2026-12-16

### Changed
- Default report language is now English. Persian remains available with `lang=fa`.

## [0.1.0] - 2026-12-16

Initial release.

### Added
- `security-audit` skill: full source code security audit producing 19 Markdown reports in the target repository.
- `security-re-audit` skill: comparison against the latest valid previous audit with `FIXED`, `PARTIALLY_FIXED`, `STILL_PRESENT`, `REGRESSED`, `NEW` and `NOT_REVALIDATED` statuses.
- Nine read-only subagents: repository discovery, PHP, Node.js, frontend, API and integrations, business logic, dependencies, standards compliance, and independent findings validation.
- Methodology, standards, technical and framework references, including an abridged index of all 345 OWASP ASVS 5.0.0 requirements.
- Standards baseline established on 2026-12-16.
- Report templates, Persian (default) and English report output.
- Evaluation scenarios, behavioral contract and validation instructions.
