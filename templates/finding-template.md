# Security findings

## Finding ledger

One row per Finding ID ever recorded for this repository. Re-audits read this table.

| ID | Title | Severity | Verification | Re-audit status | Fingerprint (CWE \| path \| symbol) | First seen |
|---|---|---|---|---|---|---|
| {{SCSA-AREA-NNN}} | {{title}} | {{severity}} | {{CONFIRMED / POTENTIAL / NOT_VERIFIED}} | {{NEW for an initial audit; otherwise the re-audit status}} | {{CWE-n \| path \| symbol}} | {{YYYY-MM-DD}} |

## Findings

Repeat the block below for each finding, ordered by severity. All numbered fields are required; where one does not apply, say so and why.

---

<a id="{{scsa-area-nnn}}"></a>

### {{SCSA-AREA-NNN}} — {{Title}}

| # | Field | Value |
|---|---|---|
| 1 | Finding ID | {{SCSA-AREA-NNN}} |
| 2 | Title | {{title}} |
| 3 | Verification status | {{CONFIRMED / POTENTIAL / NOT_VERIFIED}} |
| 4 | Severity | {{Critical / High / Medium / Low / Informational}} |
| 5 | Confidence | {{HIGH / MEDIUM / LOW}} |
| 6 | CVSS 4.0 | {{vector + score or "not computed", or "not assigned" + reason}} |
| 7 | CWE | {{CWE-n name}} |
| 8 | OWASP | {{ASVS v5.0.0-Vx.y.z; Top 10:2025 Axx; API Top 10:2023 APIx where applicable}} |
| 9 | ISO | {{ISO/IEC 27001:2022 Annex A x.y, or "Not applicable"}} |
| 10 | NIST | {{SP 800-53 Rev. 5 XX-n; SSDF 1.1 task, or "Not applicable"}} |
| 11 | CIS | {{CIS Controls v8.1 Safeguard 16.x, or "Not applicable"}} |
| 12 | File | {{repository-relative path; list further instances}} |
| 13 | Lines | {{line or range}} |

#### 14. Code evidence

```{{language}}
{{shortest excerpt that shows the flaw, secrets redacted}}
```

Evidence chain:

1. {{Source — path:line — what}}
2. {{Propagation — path:line — what}}
3. {{Sink — path:line — what}}

Controls checked: {{where a mitigation could have been and what was found}}

#### 15. Technical explanation

{{explanation}}

#### 16. Attack prerequisites

{{role, access, configuration}}

#### 17. Attack scenario

{{credible steps, no weaponized payload}}

#### 18. Impact

{{business impact, data sensitivity, tenant impact, C/I/A}}

#### 19. Root cause

{{root cause}}

#### 20. Recommended remediation

{{fix specific to this code and framework}}

#### 21. Suggested regression test

{{test that fails today and passes after the fix; described, not added to the application}}

#### 22. Validation status

{{validator verdict, what the validator re-checked, and anything still unverified}}
