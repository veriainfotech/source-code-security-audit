# Risk assessment

## Priority

Priority levels are defined in the unified report standard; this section calibrates them for security findings. Priority
is the severity rating of the finding: it describes the realistic consequence in this application given the stated
prerequisites. It is assigned after validation.

| Priority        | Typical meaning                                                                                                                                                            |
|-----------------|----------------------------------------------------------------------------------------------------------------------------------------------------------------------------|
| `CRITICAL`      | Unauthenticated or low-effort compromise of the application, its data at scale, other tenants, or money. Example: unauthenticated SQL injection reaching user data.        |
| `HIGH`          | Serious compromise with meaningful prerequisites (a normal account, a specific feature), or narrower unauthenticated impact. Example: IDOR exposing other users' invoices. |
| `MEDIUM`        | Limited impact or several prerequisites. Example: stored XSS reachable only between staff members of one tenant.                                                           |
| `LOW`           | Minor impact or hard to exploit. Example: user enumeration through differing error messages.                                                                               |
| `INFORMATIONAL` | Hardening or maintainability with no demonstrated attack path.                                                                                                             |

For a `POTENTIAL` finding, rate the priority it would have if the open link holds; the verification status shows that it
is unproven. `NOT_VERIFIED` items get priority `Not rated`.

## Factors to record

For each finding, state the ones that drove the rating:

- Business impact in this application's terms
- Sensitivity of the data involved
- Exploit prerequisites and privileges required
- Attack surface: unauthenticated, authenticated, internal-only
- Tenant impact: none, same tenant, cross-tenant
- Confidentiality, integrity and availability consequences

## CVSS 4.0

Specification: https://www.first.org/cvss/v4-0/

Provide a vector only for `CONFIRMED` findings where every Base metric can be justified from evidence:

`CVSS:4.0/AV:_/AC:_/AT:_/PR:_/UI:_/VC:_/VI:_/VA:_/SC:_/SI:_/SA:_`

- Give a one-line justification for each non-obvious metric.
- A CVSS 4.0 numeric score comes from the official MacroVector lookup and interpolation. It cannot be estimated. Publish
  a numeric score only if it was computed with a CVSS 4.0 calculator actually available in the session. Otherwise write
  `Score: not computed` with the vector and a link to `https://www.first.org/cvss/calculator/4.0#<vector>` so the reader
  can compute it.
- If Base metrics cannot be justified, write `CVSS: not assigned` and the reason.
- A published CVE's vendor or NVD score for a dependency may be quoted with its source. It is not the score of this
  application's exposure.

## What not to do

- No aggregate "security score", grade or percentage for the application.
- No severity inflation from the number of standards a finding maps to.
- No severity reduction because of infrastructure controls that were not audited (a WAF, a private network). Note them
  as unverified assumptions instead.
