# Dependency security checklist

Read-only review of manifests, lockfiles and committed package-manager configuration. No installs, no updates, no
network unless the user authorized it through the orchestrator.

## Inventory

- Exact resolved versions: `composer.lock` `packages` / `packages-dev`; `package-lock.json` `packages`; `yarn.lock`
  resolution entries; `pnpm-lock.yaml` `packages` / `snapshots`.
- Direct or transitive; production or development; which workspace.
- Manifest without lockfile: versions are unknown and builds are not reproducible (CWE-1357).
- Manifest and lockfile out of sync, or several competing lockfiles for one package.

## Checks

| Check                    | Evidence                                                                                                                                                            | CWE              |
|--------------------------|---------------------------------------------------------------------------------------------------------------------------------------------------------------------|------------------|
| Known vulnerability      | Package + resolved version + citable advisory (GHSA, CVE, OSV ID or vendor advisory) + applicable conditions                                                        | CWE-1395         |
| Abandoned / deprecated   | `"abandoned"` in `composer.lock`; `"deprecated"` in npm lockfile entries; vendor end-of-life notice                                                                 | CWE-1104         |
| Package integrity        | Missing or weak `integrity` / `shasum`; lockfile `resolved` URLs on unexpected hosts                                                                                | CWE-494          |
| Untrusted sources        | Git or tarball URLs, `http://` registries, Composer `repositories` to personal forks, `secure-http: false`                                                          | CWE-829          |
| Installation scripts     | `preinstall`/`install`/`postinstall`/`prepare` in first-party manifests; `hasInstallScript` in lockfile; Composer `scripts` and `allow-plugins`                     | CWE-506, CWE-829 |
| Dependency confusion     | Internal-looking unscoped names; private scope without a pinned registry in `.npmrc`; Composer private packages resolvable from Packagist                           | CWE-427          |
| Version constraints      | `*`, `latest`, open-ended `>=`, `dev-master`, `minimum-stability: dev`                                                                                              | CWE-1357         |
| Unnecessary dependencies | Declared production dependency with no import or use found by search (check config-driven loading before reporting)                                                 | CWE-1104         |
| Malicious indicators     | Typosquat-like names, install scripts that fetch and execute, obfuscated first-party-vendored code. Report as indicators for human review, not as confirmed malware | CWE-506          |
| Runtime end of life      | `require.php` or `engines.node` allowing only unsupported runtime versions, verified against the vendor's support page or marked unverified                         | CWE-1104         |

## Classification

- **Verified vulnerability**: all four elements present. State whether first-party code reaches the affected
  functionality; if unknown, say so.
- **Unverified dependency risk**: anything else, including versions that look old or familiar from training data. Never
  fabricate advisory IDs.

Advisory sources: https://osv.dev, https://github.com/advisories, https://nvd.nist.gov, vendor advisories.
