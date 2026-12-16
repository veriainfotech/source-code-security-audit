# API and integration security checklist

Primary taxonomy: OWASP API Security Top 10:2023. Everything here is established from source code.

## Inbound endpoints

- **Authentication** (API2, CWE-306): which line authenticates this route? Check route groups, middleware order and
  exclusions, and versioned or legacy duplicates.
- **Object-level authorization / BOLA / IDOR** (API1, CWE-639): for every ID taken from path, query, body or header, is
  the loaded object checked against the caller or tenant? Include nested IDs and batch endpoints.
- **Function-level authorization** (API5, CWE-862, CWE-863): admin and staff operations, and whether a different HTTP
  method reaches the same handler unguarded.
- **Mass assignment** (API3, CWE-915): which request fields are bound to the model?
- **Excessive data exposure** (API3, CWE-200): what does the serializer emit, compared with what the caller may see?
- **Resource consumption** (API4, CWE-770): page size caps, batch sizes, expensive unauthenticated operations,
  OTP/SMS/email triggers without limits.
- **Sensitive business flows** (API6, CWE-799): automatable purchase, signup, referral or voting flows with no
  application-level control.
- **Inventory** (API9): debug, internal or deprecated endpoints still registered.

## GraphQL

Authorization per resolver and per field (not only at the root), depth/complexity limits, batching and aliases against
login or OTP, errors leaking internals.

## Webhooks (inbound)

- Signature verified over the raw body, before parsing or acting (CWE-347, CWE-345)
- Constant-time comparison (CWE-208)
- Timestamp tolerance and event-ID deduplication for replay (CWE-294)
- Idempotent processing of redelivery
- Payload IDs re-checked against local state before granting value

## OAuth2 / OIDC

`state` generated and verified (CWE-352); PKCE for public clients; exact redirect URI matching (CWE-601); ID token
signature, `iss`, `aud`, `exp`, `nonce`; account linking only on verified email (CWE-287).

## JWT

Pinned algorithms, signature verified before claims are read, `exp`/`aud`/`iss` enforced, key lookup by `kid`/`jku`
constrained, revocation where the application promises logout (CWE-347, CWE-613).

## Outbound clients

- URL or host influenced by a user → SSRF, including via redirects (API7, CWE-918)
- TLS certificate validation not disabled (CWE-295)
- Explicit timeouts (CWE-1088) and bounded retries; retries of non-idempotent calls carry an idempotency key
- Responses from external APIs validated before use in queries, templates, file paths or authorization decisions (API10,
  CWE-20)
- Credentials not sent to a redirected host, not logged (CWE-532)

## Service-to-service

How does the receiving code authenticate the caller? Trusting a header such as `X-User-Id` or `X-Internal` without a
verified credential is a finding when the handler is reachable by untrusted clients, and `POTENTIAL` when reachability
depends on deployment (CWE-290).

## Messages and events

Is consumer input treated as untrusted when producers include external parties? Deserialization format, tenant context
taken from the message, poison-message handling, at-least-once delivery without idempotency (CWE-502, CWE-837).

## WebSockets

Authentication at handshake, `Origin` check for cookie-authenticated sockets (CWE-1385), authorization per event and per
subscribed channel or room, not only at connect.

## Callback and redirect URLs

User-registered callback URLs are both an SSRF sink and a data-exfiltration path. Check validation at registration and
again at use.
