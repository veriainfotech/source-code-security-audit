# General application security checklist

Language-independent checks. Each item is a question to answer from code, with the CWE usually involved. A hit is a
place to read, not a finding.

## Input, output and injection

- Is input validated server-side, by allowlist where the domain permits, after canonicalization? (CWE-20, CWE-180)
- Is output encoded for its actual context: HTML, attribute, URL, JavaScript, CSV, email header? (CWE-79, CWE-116,
  CWE-1236, CWE-93)
- Does untrusted data reach an interpreter: SQL, NoSQL, shell, LDAP, XPath, template engine, expression language?
  (CWE-89, CWE-943, CWE-78, CWE-90, CWE-643, CWE-1336)
- Are XML parsers resolving external entities? (CWE-611)
- Is untrusted text written into logs without neutralizing line breaks? (CWE-117)

## Authentication

- Are credentials verified with a password hashing function (Argon2id, bcrypt, scrypt)? (CWE-916)
- Do login, reset, MFA and invitation flows limit attempts and avoid user enumeration? (CWE-307, CWE-204)
- Are reset and verification tokens random, single-use, expiring and bound to the account? (CWE-640, CWE-330, CWE-613)
- Can any alternative path (API, legacy route, SSO callback, "remember me") skip a required factor? (CWE-288)

## Authorization

- Is every object access tied to the current principal or tenant at the server? (CWE-639, CWE-862, CWE-863)
- Are privileged functions checked at the function, not only hidden in a menu? (CWE-862)
- Can a client set role, owner, tenant, price or status fields? (CWE-915)
- Does the application fail closed when a policy, role or config value is missing? (CWE-636)

## Sessions and tokens

- Is the session identifier regenerated on login and privilege change, and invalidated on logout and password change?
  (CWE-384, CWE-613)
- Are cookies set by the application `HttpOnly`, `Secure`, with a deliberate `SameSite`? (CWE-1004, CWE-614, CWE-1275)
- Are cookie-authenticated state changes protected against CSRF? (CWE-352)

## Files

- Do user-controlled names or paths reach filesystem APIs? Is the resolved path confined? (CWE-22)
- Uploads: server-side type decision, size limit, generated name, storage outside executable locations, authorization on
  download. (CWE-434, CWE-400)
- Archives and media processing: entry path checks, decompression limits. (CWE-22, CWE-409)

## Cryptography and secrets

- Hardcoded or committed keys, passwords, tokens. Report redacted. (CWE-798, CWE-321)
- Non-cryptographic randomness used for tokens. (CWE-338)
- Broken or misused primitives: ECB, static IV, unauthenticated encryption, MD5/SHA-1 for security. (CWE-327, CWE-329,
  CWE-353)
- Secret or MAC comparison that is not constant-time. (CWE-208)

## Data protection and privacy

- Sensitive fields in API responses, logs, URLs, caches, exports or analytics calls. (CWE-200, CWE-532, CWE-598,
  CWE-359)
- Sensitive data stored unencrypted where the application is responsible for protecting it. (CWE-311, CWE-312)
- Personal data: is collection and deletion behavior in code consistent with what the application claims? Relevant to
  ISO/IEC 27701 mapping.

## Logging and audit trails

- Are authentication events, authorization failures and privileged or financial actions recorded with actor, object,
  time and outcome? (CWE-778)
- Can a user alter or delete records that serve as audit evidence? (CWE-284)
- Are there hooks for detecting and responding to incidents (alerts, lockouts, events)? Relevant to ISO/IEC 27035
  mapping.

## Error handling and resilience

- Stack traces, SQL or internal paths returned to clients; debug mode switchable by request. (CWE-209, CWE-489)
- Exceptions caught in a way that continues with an allow decision. (CWE-636, CWE-755)
- Unbounded page sizes, loops, uploads or expensive operations driven by input. (CWE-770, CWE-400)

## Security testing coverage

Read the project's tests. Note whether authorization denials, cross-tenant access, validation failures and previously
fixed vulnerabilities are exercised. Missing tests are a coverage observation or compliance gap, not a vulnerability by
themselves.
