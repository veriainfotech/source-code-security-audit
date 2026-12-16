# OWASP references

Editions and verification status are recorded in `standards-catalog.md`.

## How each is used

| Reference                | Role in the audit                                                                                                               | Identifier format  |
|--------------------------|---------------------------------------------------------------------------------------------------------------------------------|--------------------|
| ASVS 5.0.0               | **Primary technical verification baseline**                                                                                     | `v5.0.0-V8.2.2`    |
| Top 10:2025              | Risk category of a finding; secondary to ASVS                                                                                   | `A01:2025`         |
| API Security Top 10:2023 | Risk category for API findings                                                                                                  | `API1:2023`        |
| WSTG v4.2                | How a behavior would be tested dynamically; cited for suggested tests, never as a test that was run                             | `WSTG-v42-ATHZ-04` |
| SAMM 2.0                 | Observations only where the repository shows a practice (Secure Build, Security Testing, Defect Management). No maturity scores | Practice name      |
| MASVS 2.1.0              | Only when mobile application source exists, otherwise `NOT_APPLICABLE`                                                          | `MASVS-STORAGE-1`  |

## Selecting the ASVS level

- **L1** — basic controls; low-risk applications without meaningful sensitive data.
- **L2** — default for business applications.
- **L3** — high-risk or highly sensitive: payments or balances at scale, health data, identity providers, safety impact.

Levels are cumulative: L2 includes all L1 requirements, L3 includes all. State the level and the evidence for choosing
it.

## Top 10:2025

A01 Broken Access Control · A02 Security Misconfiguration · A03 Software Supply Chain Failures · A04 Cryptographic
Failures · A05 Injection · A06 Insecure Design · A07 Authentication Failures · A08 Software or Data Integrity Failures ·
A09 Security Logging and Alerting Failures · A10 Mishandling of Exceptional Conditions

## API Security Top 10:2023

API1 Broken Object Level Authorization · API2 Broken Authentication · API3 Broken Object Property Level Authorization ·
API4 Unrestricted Resource Consumption · API5 Broken Function Level Authorization · API6 Unrestricted Access to
Sensitive Business Flows · API7 Server Side Request Forgery · API8 Security Misconfiguration · API9 Improper Inventory
Management · API10 Unsafe Consumption of APIs

## WSTG v4.2 categories

INFO, CONF, IDNT, ATHN, ATHZ, SESS, INPV, ERRH, CRYP, BUSL, CLNT, APIT. Cite a numbered test ID only if verified against
the v4.2 guide; otherwise cite the category.

## Infrastructure-leaning requirements

Some ASVS requirements (parts of V12 Secure Communication and V13 Configuration in particular) can only be verified
against deployed infrastructure. Assess the part implemented in application code; mark the remainder `NOT_ASSESSED` with
reason "infrastructure, out of scope".

## ASVS 5.0.0 requirement index

All 345 requirements with their level, generated from the official v5.0.0 English CSV. Descriptions are **abridged** to
support lookup (truncated with `…`); read the official text for the full requirement before relying on a borderline
mapping.

Source: OWASP Application Security Verification Standard 5.0.0, © The OWASP Foundation,
licensed [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0/). This index is an abridged adaptation and is
shared under the same license. https://github.com/OWASP/ASVS/tree/v5.0.0

### V1 Encoding and Sanitization

**V1.1 Encoding and Sanitization Architecture**

- `V1.1.1` L2 — input is decoded or unescaped into a canonical form only once, it is only decoded when encoded data in
  that form is expected, and that …
- `V1.1.2` L2 — the application performs output encoding and escaping either as a final step before being used by the
  interpreter for which it is …

**V1.2 Injection Prevention**

- `V1.2.1` L1 — output encoding for an HTTP response, HTML document, or XML document is relevant for the context
  required, such as encoding the …
- `V1.2.2` L1 — when dynamically building URLs, untrusted data is encoded according to its context (e.g., URL encoding
  or base64url encoding for query …
- `V1.2.3` L1 — output encoding or escaping is used when dynamically building JavaScript content (including JSON), to
  avoid changing the message or …
- `V1.2.4` L1 — data selection or database queries (e.g., SQL, HQL, NoSQL, Cypher) use parameterized queries, ORMs,
  entity frameworks, or are …
- `V1.2.5` L1 — the application protects against OS command injection and that operating system calls use parameterized
  OS queries or use contextual …
- `V1.2.6` L2 — the application protects against LDAP injection vulnerabilities, or that specific security controls to
  prevent LDAP injection have …
- `V1.2.7` L2 — the application is protected against XPath injection attacks by using query parameterization or
  precompiled queries.
- `V1.2.8` L2 — LaTeX processors are configured securely (such as not using the "--shell-escape" flag) and an allowlist
  of commands is used to prevent …
- `V1.2.9` L2 — the application escapes special characters in regular expressions (typically using a backslash) to
  prevent them from being …
- `V1.2.10` L3 — the application is protected against CSV and Formula Injection. The application must follow the
  escaping rules defined in RFC 4180 …

**V1.3 Sanitization**

- `V1.3.1` L1 — all untrusted HTML input from WYSIWYG editors or similar is sanitized using a well-known and secure HTML
  sanitization library or …
- `V1.3.2` L1 — the application avoids the use of eval () or other dynamic code execution features such as Spring
  Expression Language (SpEL). Where …
- `V1.3.3` L2 — data being passed to a potentially dangerous context is sanitized beforehand to enforce safety measures,
  such as only allowing …
- `V1.3.4` L2 — user-supplied Scalable Vector Graphics (SVG) scriptable content is validated or sanitized to contain
  only tags and attributes (such as …
- `V1.3.5` L2 — the application sanitizes or disables user-supplied scriptable or expression template language content,
  such as Markdown, CSS or XSL …
- `V1.3.6` L2 — the application protects against Server-side Request Forgery (SSRF) attacks, by validating untrusted
  data against an allowlist of …
- `V1.3.7` L2 — the application protects against template injection attacks by not allowing templates to be built based
  on untrusted input. Where …
- `V1.3.8` L2 — the application appropriately sanitizes untrusted input before use in Java Naming and Directory
  Interface (JNDI) queries and that JNDI …
- `V1.3.9` L2 — the application sanitizes content before it is sent to memcache to prevent injection attacks.
- `V1.3.10` L2 — format strings which might resolve in an unexpected or malicious way when used are sanitized before
  being processed.
- `V1.3.11` L2 — the application sanitizes user input before passing to mail systems to protect against SMTP or IMAP
  injection.
- `V1.3.12` L3 — regular expressions are free from elements causing exponential backtracking, and ensure untrusted input
  is sanitized to mitigate ReDoS …

**V1.4 Memory, String, and Unmanaged Code**

- `V1.4.1` L2 — the application uses memory-safe string, safer memory copy and pointer arithmetic to detect or prevent
  stack, buffer, or heap …
- `V1.4.2` L2 — sign, range, and input validation techniques are used to prevent integer overflows.
- `V1.4.3` L2 — dynamically allocated memory and resources are released, and that references or pointers to freed memory
  are removed or set to null to …

**V1.5 Safe Deserialization**

- `V1.5.1` L1 — the application configures XML parsers to use a restrictive configuration and that unsafe features such
  as resolving external entities …
- `V1.5.2` L2 — deserialization of untrusted data enforces safe input handling, such as using an allowlist of object
  types or restricting …
- `V1.5.3` L3 — different parsers used in the application for the same data type (e.g., JSON parsers, XML parsers, URL
  parsers), perform parsing in a …

### V2 Validation and Business Logic

**V2.1 Validation and Business Logic Documentation**

- `V2.1.1` L1 — the application's documentation defines input validation rules for how to check the validity of data
  items against an expected …
- `V2.1.2` L2 — the application's documentation defines how to validate the logical and contextual consistency of
  combined data items, such as …
- `V2.1.3` L2 — expectations for business logic limits and validations are documented, including both per-user and
  globally across the application.

**V2.2 Input Validation**

- `V2.2.1` L1 — input is validated to enforce business or functional expectations for that input. This should either use
  positive validation against …
- `V2.2.2` L1 — the application is designed to enforce input validation at a trusted service layer. While client-side
  validation improves usability …
- `V2.2.3` L2 — the application ensures that combinations of related data items are reasonable according to the
  pre-defined rules.

**V2.3 Business Logic Security**

- `V2.3.1` L1 — the application will only process business logic flows for the same user in the expected sequential step
  order and without skipping …
- `V2.3.2` L2 — business logic limits are implemented per the application's documentation to avoid business logic flaws
  being exploited.
- `V2.3.3` L2 — transactions are being used at the business logic level such that either a business logic operation
  succeeds in its entirety or it is …
- `V2.3.4` L2 — business logic level locking mechanisms are used to ensure that limited quantity resources (such as
  theater seats or delivery slots) …
- `V2.3.5` L3 — high-value business logic flows require multi-user approval to prevent unauthorized or accidental
  actions. This could include but is …

**V2.4 Anti-automation**

- `V2.4.1` L2 — anti-automation controls are in place to protect against excessive calls to application functions that
  could lead to data …
- `V2.4.2` L3 — business logic flows require realistic human timing, preventing excessively rapid transaction
  submissions.

### V3 Web Frontend Security

**V3.1 Web Frontend Security Documentation**

- `V3.1.1` L3 — application documentation states the expected security features that browsers using the application must
  support (such as HTTPS, HTTP …

**V3.2 Unintended Content Interpretation**

- `V3.2.1` L1 — security controls are in place to prevent browsers from rendering content or functionality in HTTP
  responses in an incorrect context …
- `V3.2.2` L1 — content intended to be displayed as text, rather than rendered as HTML, is handled using safe rendering
  functions (such as …
- `V3.2.3` L3 — the application avoids DOM clobbering when using client-side JavaScript by employing explicit variable
  declarations, performing strict …

**V3.3 Cookie Setup**

- `V3.3.1` L1 — cookies have the 'Secure' attribute set, and if the '\__Host-' prefix is not used for the cookie name,
  the '__Secure-' prefix must be …
- `V3.3.2` L2 — each cookie's 'SameSite' attribute value is set according to the purpose of the cookie, to limit
  exposure to user interface redress …
- `V3.3.3` L2 — cookies have the '__Host-' prefix for the cookie name unless they are explicitly designed to be shared
  with other hosts.
- `V3.3.4` L2 — if the value of a cookie is not meant to be accessible to client-side scripts (such as a session token),
  the cookie must have the …
- `V3.3.5` L3 — when the application writes a cookie, the cookie name and value length combined are not over 4096 bytes.
  Overly large cookies will not …

**V3.4 Browser Security Mechanism Headers**

- `V3.4.1` L1 — a Strict-Transport-Security header field is included on all responses to enforce an HTTP Strict
  Transport Security (HSTS) policy. A …
- `V3.4.2` L1 — the Cross-Origin Resource Sharing (CORS) Access-Control-Allow-Origin header field is a fixed value by
  the application, or if the …
- `V3.4.3` L2 — HTTP responses include a Content-Security-Policy response header field which defines directives to
  ensure the browser only loads and …
- `V3.4.4` L2 — all HTTP responses contain an 'X-Content-Type-Options: nosniff' header field. This instructs browsers
  not to use content sniffing and …
- `V3.4.5` L2 — the application sets a referrer policy to prevent leakage of technically sensitive data to third-party
  services via the 'Referer' HTTP …
- `V3.4.6` L2 — the web application uses the frame-ancestors directive of the Content-Security-Policy header field for
  every HTTP response to ensure …
- `V3.4.7` L3 — the Content-Security-Policy header field specifies a location to report violations.
- `V3.4.8` L3 — all HTTP responses that initiate a document rendering (such as responses with Content-Type text/html),
  include the …

**V3.5 Browser Origin Separation**

- `V3.5.1` L1 — Verify that, if the application does not rely on the CORS preflight mechanism to prevent disallowed
  cross-origin requests to use …
- `V3.5.2` L1 — Verify that, if the application relies on the CORS preflight mechanism to prevent disallowed
  cross-origin use of sensitive …
- `V3.5.3` L1 — HTTP requests to sensitive functionality use appropriate HTTP methods such as POST, PUT, PATCH, or
  DELETE, and not methods defined by …
- `V3.5.4` L2 — separate applications are hosted on different hostnames to leverage the restrictions provided by
  same-origin policy, including how …
- `V3.5.5` L2 — messages received by the postMessage interface are discarded if the origin of the message is not
  trusted, or if the syntax of the …
- `V3.5.6` L3 — JSONP functionality is not enabled anywhere across the application to avoid Cross-Site Script Inclusion
  (XSSI) attacks.
- `V3.5.7` L3 — data requiring authorization is not included in script resource responses, like JavaScript files, to
  prevent Cross-Site Script …
- `V3.5.8` L3 — authenticated resources (such as images, videos, scripts, and other documents) can be loaded or embedded
  on behalf of the user only …

**V3.6 External Resource Integrity**

- `V3.6.1` L3 — client-side assets, such as JavaScript libraries, CSS, or web fonts, are only hosted externally (e.g.,
  on a Content Delivery Network) …

**V3.7 Other Browser Security Considerations**

- `V3.7.1` L2 — the application only uses client-side technologies which are still supported and considered secure.
  Examples of technologies which do …
- `V3.7.2` L2 — the application will only automatically redirect the user to a different hostname or domain (which is
  not controlled by the …
- `V3.7.3` L3 — the application shows a notification when the user is being redirected to a URL outside of the
  application's control, with an option …
- `V3.7.4` L3 — the application's top-level domain (e.g., site.tld) is added to the public preload list for HTTP Strict
  Transport Security (HSTS). …
- `V3.7.5` L3 — the application behaves as documented (such as warning the user or blocking access) if the browser used
  to access the application does …

### V4 API and Web Service

**V4.1 Generic Web Service Security**

- `V4.1.1` L1 — every HTTP response with a message body contains a Content-Type header field that matches the actual
  content of the response, …
- `V4.1.2` L2 — only user-facing endpoints (intended for manual web-browser access) automatically redirect from HTTP to
  HTTPS, while other services or …
- `V4.1.3` L2 — any HTTP header field used by the application and set by an intermediary layer, such as a load balancer,
  a web proxy, or a …
- `V4.1.4` L3 — only HTTP methods that are explicitly supported by the application or its API (including OPTIONS during
  preflight requests) can be …
- `V4.1.5` L3 — per-message digital signatures are used to provide additional assurance on top of transport protections
  for requests or transactions …

**V4.2 HTTP Message Structure Validation**

- `V4.2.1` L2 — all application components (including load balancers, firewalls, and application servers) determine
  boundaries of incoming HTTP …
- `V4.2.2` L3 — when generating HTTP messages, the Content-Length header field does not conflict with the length of the
  content as determined by the …
- `V4.2.3` L3 — the application does not send nor accept HTTP/2 or HTTP/3 messages with connection-specific header
  fields such as Transfer-Encoding to …
- `V4.2.4` L3 — the application only accepts HTTP/2 and HTTP/3 requests where the header fields and values do not
  contain any CR (\r), LF (\n), or …
- `V4.2.5` L3 — Verify that, if the application (backend or frontend) builds and sends requests, it uses validation,
  sanitization, or other mechanisms …

**V4.3 GraphQL**

- `V4.3.1` L2 — a query allowlist, depth limiting, amount limiting, or query cost analysis is used to prevent GraphQL or
  data layer expression Denial …
- `V4.3.2` L2 — GraphQL introspection queries are disabled in the production environment unless the GraphQL API is meant
  to be used by other parties.

**V4.4 WebSocket**

- `V4.4.1` L1 — WebSocket over TLS (WSS) is used for all WebSocket connections.
- `V4.4.2` L2 — Verify that, during the initial HTTP WebSocket handshake, the Origin header field is checked against a
  list of origins allowed for the …
- `V4.4.3` L2 — Verify that, if the application's standard session management cannot be used, dedicated tokens are being
  used for this, which comply …
- `V4.4.4` L2 — dedicated WebSocket session management tokens are initially obtained or validated through the previously
  authenticated HTTPS session …

### V5 File Handling

**V5.1 File Handling Documentation**

- `V5.1.1` L2 — the documentation defines the permitted file types, expected file extensions, and maximum size
  (including unpacked size) for each …

**V5.2 File Upload and Content**

- `V5.2.1` L1 — the application will only accept files of a size which it can process without causing a loss of
  performance or a denial of service …
- `V5.2.2` L1 — when the application accepts a file, either on its own or within an archive such as a zip file, it
  checks if the file extension …
- `V5.2.3` L2 — the application checks compressed files (e.g., zip, gz, docx, odt) against maximum allowed uncompressed
  size and against maximum …
- `V5.2.4` L3 — a file size quota and maximum number of files per user are enforced to ensure that a single user cannot
  fill up the storage with too …
- `V5.2.5` L3 — the application does not allow uploading compressed files containing symlinks unless this is
  specifically required (in which case it …
- `V5.2.6` L3 — the application rejects uploaded images with a pixel size larger than the maximum allowed, to prevent
  pixel flood attacks.

**V5.3 File Storage**

- `V5.3.1` L1 — files uploaded or generated by untrusted input and stored in a public folder, are not executed as
  server-side program code when …
- `V5.3.2` L1 — when the application creates file paths for file operations, instead of user-submitted filenames, it
  uses internally generated or …
- `V5.3.3` L3 — server-side file processing, such as file decompression, ignores user-provided path information to
  prevent vulnerabilities such as zip …

**V5.4 File Download**

- `V5.4.1` L2 — the application validates or ignores user-submitted filenames, including in a JSON, JSONP, or URL
  parameter and specifies a filename …
- `V5.4.2` L2 — file names served (e.g., in HTTP response header fields or email attachments) are encoded or sanitized
  (e.g., following RFC 6266) to …
- `V5.4.3` L2 — files obtained from untrusted sources are scanned by antivirus scanners to prevent serving of known
  malicious content.

### V6 Authentication

**V6.1 Authentication Documentation**

- `V6.1.1` L1 — application documentation defines how controls such as rate limiting, anti-automation, and adaptive
  response, are used to defend …
- `V6.1.2` L2 — a list of context-specific words is documented in order to prevent their use in passwords. The list
  could include permutations of …
- `V6.1.3` L2 — Verify that, if the application includes multiple authentication pathways, these are all documented
  together with the security …

**V6.2 Password Security**

- `V6.2.1` L1 — user set passwords are at least 8 characters in length although a minimum of 15 characters is strongly
  recommended.
- `V6.2.2` L1 — users can change their password.
- `V6.2.3` L1 — password change functionality requires the user's current and new password.
- `V6.2.4` L1 — passwords submitted during account registration or password change are checked against an available set
  of, at least, the top 3000 …
- `V6.2.5` L1 — passwords of any composition can be used, without rules limiting the type of characters permitted. There
  must be no requirement for a …
- `V6.2.6` L1 — password input fields use type=password to mask the entry. Applications may allow the user to
  temporarily view the entire masked …
- `V6.2.7` L1 — "paste" functionality, browser password helpers, and external password managers are permitted.
- `V6.2.8` L1 — the application verifies the user's password exactly as received from the user, without any
  modifications such as truncation or case …
- `V6.2.9` L2 — passwords of at least 64 characters are permitted.
- `V6.2.10` L2 — a user's password stays valid until it is discovered to be compromised or the user rotates it. The
  application must not require …
- `V6.2.11` L2 — the documented list of context specific words is used to prevent easy to guess passwords being created.
- `V6.2.12` L2 — passwords submitted during account registration or password changes are checked against a set of
  breached passwords.

**V6.3 General Authentication Security**

- `V6.3.1` L1 — controls to prevent attacks such as credential stuffing and password brute force are implemented
  according to the application's …
- `V6.3.2` L1 — default user accounts (e.g., "root", "admin", or "sa") are not present in the application or are
  disabled.
- `V6.3.3` L2 — either a multi-factor authentication mechanism or a combination of single-factor authentication
  mechanisms, must be used in order to …
- `V6.3.4` L2 — Verify that, if the application includes multiple authentication pathways, there are no undocumented
  pathways and that security …
- `V6.3.5` L3 — users are notified of suspicious authentication attempts (successful or unsuccessful). This may include
  authentication attempts from …
- `V6.3.6` L3 — email is not used as either a single-factor or multi-factor authentication mechanism.
- `V6.3.7` L3 — users are notified after updates to authentication details, such as credential resets or modification of
  the username or email address.
- `V6.3.8` L3 — valid users cannot be deduced from failed authentication challenges, such as by basing on error
  messages, HTTP response codes, or …

**V6.4 Authentication Factor Lifecycle and Recovery**

- `V6.4.1` L1 — system generated initial passwords or activation codes are securely randomly generated, follow the
  existing password policy, and …
- `V6.4.2` L1 — password hints or knowledge-based authentication (so-called "secret questions") are not present.
- `V6.4.3` L2 — a secure process for resetting a forgotten password is implemented, that does not bypass any enabled
  multi-factor authentication …
- `V6.4.4` L2 — if a multi-factor authentication factor is lost, evidence of identity proofing is performed at the same
  level as during enrollment.
- `V6.4.5` L3 — renewal instructions for authentication mechanisms which expire are sent with enough time to be carried
  out before the old …
- `V6.4.6` L3 — administrative users can initiate the password reset process for the user, but that this does not allow
  them to change or choose the …

**V6.5 General Multi-factor authentication requirements**

- `V6.5.1` L2 — lookup secrets, out-of-band authentication requests or codes, and time-based one-time passwords (TOTPs)
  are only successfully usable …
- `V6.5.2` L2 — Verify that, when being stored in the application's backend, lookup secrets with less than 112 bits of
  entropy (19 random alphanumeric …
- `V6.5.3` L2 — lookup secrets, out-of-band authentication code, and time-based one-time password seeds, are generated
  using a Cryptographically …
- `V6.5.4` L2 — lookup secrets and out-of-band authentication codes have a minimum of 20 bits of entropy (typically 4
  random alphanumeric characters …
- `V6.5.5` L2 — out-of-band authentication requests, codes, or tokens, as well as time-based one-time passwords (TOTPs)
  have a defined lifetime. Out …
- `V6.5.6` L3 — any authentication factor (including physical devices) can be revoked in case of theft or other loss.
- `V6.5.7` L3 — biometric authentication mechanisms are only used as secondary factors together with either something
  you have or something you know.
- `V6.5.8` L3 — time-based one-time passwords (TOTPs) are checked based on a time source from a trusted service and not
  from an untrusted or client …

**V6.6 Out-of-Band authentication mechanisms**

- `V6.6.1` L2 — authentication mechanisms using the Public Switched Telephone Network (PSTN) to deliver One-time
  Passwords (OTPs) via phone or SMS are …
- `V6.6.2` L2 — out-of-band authentication requests, codes, or tokens are bound to the original authentication request
  for which they were generated …
- `V6.6.3` L2 — a code based out-of-band authentication mechanism is protected against brute force attacks by using rate
  limiting. Consider also using …
- `V6.6.4` L3 — Verify that, where push notifications are used for multi-factor authentication, rate limiting is used to
  prevent push bombing attacks. …

**V6.7 Cryptographic authentication mechanism**

- `V6.7.1` L3 — the certificates used to verify cryptographic authentication assertions are stored in a way protects
  them from modification.
- `V6.7.2` L3 — the challenge nonce is at least 64 bits in length, and statistically unique or unique over the lifetime
  of the cryptographic device.

**V6.8 Authentication with an Identity Provider**

- `V6.8.1` L2 — Verify that, if the application supports multiple identity providers (IdPs), the user's identity cannot
  be spoofed via another …
- `V6.8.2` L2 — the presence and integrity of digital signatures on authentication assertions (for example on JWTs or
  SAML assertions) are always …
- `V6.8.3` L2 — SAML assertions are uniquely processed and used only once within the validity period to prevent replay
  attacks.
- `V6.8.4` L2 — Verify that, if an application uses a separate Identity Provider (IdP) and expects specific
  authentication strength, methods, or …

### V7 Session Management

**V7.1 Session Management Documentation**

- `V7.1.1` L2 — the user's session inactivity timeout and absolute maximum session lifetime are documented, are
  appropriate in combination with other …
- `V7.1.2` L2 — the documentation defines how many concurrent (parallel) sessions are allowed for one account as well as
  the intended behaviors and …
- `V7.1.3` L2 — all systems that create and manage user sessions as part of a federated identity management ecosystem
  (such as SSO systems) are …

**V7.2 Fundamental Session Management Security**

- `V7.2.1` L1 — the application performs all session token verification using a trusted, backend service.
- `V7.2.2` L1 — the application uses either self-contained or reference tokens that are dynamically generated for
  session management, i.e. not using …
- `V7.2.3` L1 — if reference tokens are used to represent user sessions, they are unique and generated using a
  cryptographically secure pseudo-random …
- `V7.2.4` L1 — the application generates a new session token on user authentication, including re-authentication, and
  terminates the current session …

**V7.3 Session Timeout**

- `V7.3.1` L2 — there is an inactivity timeout such that re-authentication is enforced according to risk analysis and
  documented security decisions.
- `V7.3.2` L2 — there is an absolute maximum session lifetime such that re-authentication is enforced according to risk
  analysis and documented …

**V7.4 Session Termination**

- `V7.4.1` L1 — when session termination is triggered (such as logout or expiration), the application disallows any
  further use of the session. For …
- `V7.4.2` L1 — the application terminates all active sessions when a user account is disabled or deleted (such as an
  employee leaving the company).
- `V7.4.3` L2 — the application gives the option to terminate all other active sessions after a successful change or
  removal of any authentication …
- `V7.4.4` L2 — all pages that require authentication have easy and visible access to logout functionality.
- `V7.4.5` L2 — application administrators are able to terminate active sessions for an individual user or for all
  users.

**V7.5 Defenses Against Session Abuse**

- `V7.5.1` L2 — the application requires full re-authentication before allowing modifications to sensitive account
  attributes which may affect …
- `V7.5.2` L2 — users are able to view and (having authenticated again with at least one factor) terminate any or all
  currently active sessions.
- `V7.5.3` L3 — the application requires further authentication with at least one factor or secondary verification
  before performing highly sensitive …

**V7.6 Federated Re-authentication**

- `V7.6.1` L2 — session lifetime and termination between Relying Parties (RPs) and Identity Providers (IdPs) behave as
  documented, requiring …
- `V7.6.2` L2 — creation of a session requires either the user's consent or an explicit action, preventing the creation
  of new application sessions …

### V8 Authorization

**V8.1 Authorization Documentation**

- `V8.1.1` L1 — authorization documentation defines rules for restricting function-level and data-specific access based
  on consumer permissions and …
- `V8.1.2` L2 — authorization documentation defines rules for field-level access restrictions (both read and write)
  based on consumer permissions and …
- `V8.1.3` L3 — the application's documentation defines the environmental and contextual attributes (including but not
  limited to, time of day, user …
- `V8.1.4` L3 — authentication and authorization documentation defines how environmental and contextual factors are used
  in decision-making, in …

**V8.2 General Authorization Design**

- `V8.2.1` L1 — the application ensures that function-level access is restricted to consumers with explicit permissions.
- `V8.2.2` L1 — the application ensures that data-specific access is restricted to consumers with explicit permissions
  to specific data items to …
- `V8.2.3` L2 — the application ensures that field-level access is restricted to consumers with explicit permissions to
  specific fields to mitigate …
- `V8.2.4` L3 — adaptive security controls based on a consumer's environmental and contextual attributes (such as time
  of day, location, IP address, …

**V8.3 Operation Level Authorization**

- `V8.3.1` L1 — the application enforces authorization rules at a trusted service layer and doesn't rely on controls
  that an untrusted consumer could …
- `V8.3.2` L3 — changes to values on which authorization decisions are made are applied immediately. Where changes
  cannot be applied immediately, …
- `V8.3.3` L3 — access to an object is based on the originating subject's (e.g. consumer's) permissions, not on the
  permissions of any intermediary or …

**V8.4 Other Authorization Considerations**

- `V8.4.1` L2 — multi-tenant applications use cross-tenant controls to ensure consumer operations will never affect
  tenants with which they do not …
- `V8.4.2` L3 — access to administrative interfaces incorporates multiple layers of security, including continuous
  consumer identity verification, …

### V9 Self-contained Tokens

**V9.1 Token source and integrity**

- `V9.1.1` L1 — self-contained tokens are validated using their digital signature or MAC to protect against tampering
  before accepting the token's …
- `V9.1.2` L1 — only algorithms on an allowlist can be used to create and verify self-contained tokens, for a given
  context. The allowlist must …
- `V9.1.3` L1 — key material that is used to validate self-contained tokens is from trusted pre-configured sources for
  the token issuer, preventing …

**V9.2 Token content**

- `V9.2.1` L1 — Verify that, if a validity time span is present in the token data, the token and its content are
  accepted only if the verification …
- `V9.2.2` L2 — the service receiving a token validates the token to be the correct type and is meant for the intended
  purpose before accepting the …
- `V9.2.3` L2 — the service only accepts tokens which are intended for use with that service (audience). For JWTs, this
  can be achieved by validating …
- `V9.2.4` L2 — Verify that, if a token issuer uses the same private key for issuing tokens to different audiences, the
  issued tokens contain an …

### V10 OAuth and OIDC

**V10.1 Generic OAuth and OIDC Security**

- `V10.1.1` L2 — tokens are only sent to components that strictly need them. For example, when using a
  backend-for-frontend pattern for browser-based …
- `V10.1.2` L2 — the client only accepts values from the authorization server (such as the authorization code or ID
  Token) if these values result from …

**V10.2 OAuth Client**

- `V10.2.1` L2 — Verify that, if the code flow is used, the OAuth client has protection against browser-based request
  forgery attacks, commonly known …
- `V10.2.2` L2 — Verify that, if the OAuth client can interact with more than one authorization server, it has a defense
  against mix-up attacks. For …
- `V10.2.3` L3 — the OAuth client only requests the required scopes (or other authorization parameters) in requests to
  the authorization server.

**V10.3 OAuth Resource Server**

- `V10.3.1` L2 — the resource server only accepts access tokens that are intended for use with that service (audience).
  The audience may be included in …
- `V10.3.2` L2 — the resource server enforces authorization decisions based on claims from the access token that define
  delegated authorization. If …
- `V10.3.3` L2 — if an access control decision requires identifying a unique user from an access token (JWT or related
  token introspection response), …
- `V10.3.4` L2 — Verify that, if the resource server requires specific authentication strength, methods, or recentness,
  it verifies that the presented …
- `V10.3.5` L3 — the resource server prevents the use of stolen access tokens or replay of access tokens (from
  unauthorized parties) by requiring …

**V10.4 OAuth Authorization Server**

- `V10.4.1` L1 — the authorization server validates redirect URIs based on a client-specific allowlist of pre-registered
  URIs using exact string …
- `V10.4.2` L1 — Verify that, if the authorization server returns the authorization code in the authorization response,
  it can be used only once for a …
- `V10.4.3` L1 — the authorization code is short-lived. The maximum lifetime can be up to 10 minutes for L1 and L2
  applications and up to 1 minute for …
- `V10.4.4` L1 — for a given client, the authorization server only allows the usage of grants that this client needs to
  use. Note that the grants …
- `V10.4.5` L1 — the authorization server mitigates refresh token replay attacks for public clients, preferably using
  sender-constrained refresh …
- `V10.4.6` L2 — Verify that, if the code grant is used, the authorization server mitigates authorization code
  interception attacks by requiring proof …
- `V10.4.7` L2 — if the authorization server supports unauthenticated dynamic client registration, it mitigates the risk
  of malicious client …
- `V10.4.8` L2 — refresh tokens have an absolute expiration, including if sliding refresh token expiration is applied.
- `V10.4.9` L2 — refresh tokens and reference access tokens can be revoked by an authorized user using the authorization
  server user interface, to …
- `V10.4.10` L2 — confidential client is authenticated for client-to-authorized server backchannel requests such as
  token requests, pushed authorization …
- `V10.4.11` L2 — the authorization server configuration only assigns the required scopes to the OAuth client.
- `V10.4.12` L3 — for a given client, the authorization server only allows the 'response_mode' value that this client
  needs to use. For example, by …
- `V10.4.13` L3 — grant type 'code' is always used together with pushed authorization requests (PAR).
- `V10.4.14` L3 — the authorization server issues only sender-constrained (Proof-of-Possession) access tokens, either
  with certificate-bound access …
- `V10.4.15` L3 — Verify that, for a server-side client (which is not executed on the end-user device), the
  authorization server ensures that the …
- `V10.4.16` L3 — the client is confidential and the authorization server requires the use of strong client
  authentication methods (based on public-key …

**V10.5 OIDC Client**

- `V10.5.1` L2 — the client (as the relying party) mitigates ID Token replay attacks. For example, by ensuring that the
  'nonce' claim in the ID Token …
- `V10.5.2` L2 — the client uniquely identifies the user from ID Token claims, usually the 'sub' claim, which cannot be
  reassigned to other users (for …
- `V10.5.3` L2 — the client rejects attempts by a malicious authorization server to impersonate another authorization
  server through authorization …
- `V10.5.4` L2 — the client validates that the ID Token is intended to be used for that client (audience) by checking
  that the 'aud' claim from the …
- `V10.5.5` L2 — Verify that, when using OIDC back-channel logout, the relying party mitigates denial of service through
  forced logout and cross-JWT …

**V10.6 OpenID Provider**

- `V10.6.1` L2 — the OpenID Provider only allows values 'code', 'ciba', 'id_token', or 'id_token code' for response
  mode. Note that 'code' is preferred …
- `V10.6.2` L2 — the OpenID Provider mitigates denial of service through forced logout. By obtaining explicit
  confirmation from the end-user or, if …

**V10.7 Consent Management**

- `V10.7.1` L2 — the authorization server ensures that the user consents to each authorization request. If the identity
  of the client cannot be …
- `V10.7.2` L2 — when the authorization server prompts for user consent, it presents sufficient and clear information
  about what is being consented to. …
- `V10.7.3` L2 — the user can review, modify, and revoke consents which the user has granted through the authorization
  server.

### V11 Cryptography

**V11.1 Cryptographic Inventory and Documentation**

- `V11.1.1` L2 — there is a documented policy for management of cryptographic keys and a cryptographic key lifecycle
  that follows a key management …
- `V11.1.2` L2 — a cryptographic inventory is performed, maintained, regularly updated, and includes all cryptographic
  keys, algorithms, and …
- `V11.1.3` L3 — cryptographic discovery mechanisms are employed to identify all instances of cryptography in the
  system, including encryption, …
- `V11.1.4` L3 — a cryptographic inventory is maintained. This must include a documented plan that outlines the
  migration path to new cryptographic …

**V11.2 Secure Cryptography Implementation**

- `V11.2.1` L2 — industry-validated implementations (including libraries and hardware-accelerated implementations) are
  used for cryptographic …
- `V11.2.2` L2 — the application is designed with crypto agility such that random number, authenticated encryption, MAC,
  or hashing algorithms, key …
- `V11.2.3` L2 — all cryptographic primitives utilize a minimum of 128-bits of security based on the algorithm, key
  size, and configuration. For …
- `V11.2.4` L3 — all cryptographic operations are constant-time, with no 'short-circuit' operations in comparisons,
  calculations, or returns, to avoid …
- `V11.2.5` L3 — all cryptographic modules fail securely, and errors are handled in a way that does not enable
  vulnerabilities, such as Padding Oracle …

**V11.3 Encryption Algorithms**

- `V11.3.1` L1 — insecure block modes (e.g., ECB) and weak padding schemes (e.g., PKCS#1 v1.5) are not used.
- `V11.3.2` L1 — only approved ciphers and modes such as AES with GCM are used.
- `V11.3.3` L2 — encrypted data is protected against unauthorized modification preferably by using an approved
  authenticated encryption method or by …
- `V11.3.4` L3 — nonces, initialization vectors, and other single-use numbers are not used for more than one encryption
  key and data-element pair. The …
- `V11.3.5` L3 — any combination of an encryption algorithm and a MAC algorithm is operating in encrypt-then-MAC mode.

**V11.4 Hashing and Hash-based Functions**

- `V11.4.1` L1 — only approved hash functions are used for general cryptographic use cases, including digital
  signatures, HMAC, KDF, and random bit …
- `V11.4.2` L2 — passwords are stored using an approved, computationally intensive, key derivation function (also known
  as a "password hashing …
- `V11.4.3` L2 — hash functions used in digital signatures, as part of data authentication or data integrity are
  collision resistant and have …
- `V11.4.4` L2 — the application uses approved key derivation functions with key stretching parameters when deriving
  secret keys from passwords. The …

**V11.5 Random Values**

- `V11.5.1` L2 — all random numbers and strings which are intended to be non-guessable must be generated using a
  cryptographically secure pseudo-random …
- `V11.5.2` L3 — the random number generation mechanism in use is designed to work securely, even under heavy demand.

**V11.6 Public Key Cryptography**

- `V11.6.1` L2 — only approved cryptographic algorithms and modes of operation are used for key generation and seeding,
  and digital signature …
- `V11.6.2` L3 — approved cryptographic algorithms are used for key exchange (such as Diffie-Hellman) with a focus on
  ensuring that key exchange …

**V11.7 In-Use Data Cryptography**

- `V11.7.1` L3 — full memory encryption is in use that protects sensitive data while it is in use, preventing access by
  unauthorized users or processes.
- `V11.7.2` L3 — data minimization ensures the minimal amount of data is exposed during processing, and ensure that data
  is encrypted immediately after …

### V12 Secure Communication

**V12.1 General TLS Security Guidance**

- `V12.1.1` L1 — only the latest recommended versions of the TLS protocol are enabled, such as TLS 1.2 and TLS 1.3. The
  latest version of the TLS …
- `V12.1.2` L2 — only recommended cipher suites are enabled, with the strongest cipher suites set as preferred. L3
  applications must only support …
- `V12.1.3` L2 — the application validates that mTLS client certificates are trusted before using the certificate
  identity for authentication or …
- `V12.1.4` L3 — proper certification revocation, such as Online Certificate Status Protocol (OCSP) Stapling, is enabled
  and configured.
- `V12.1.5` L3 — Encrypted Client Hello (ECH) is enabled in the application's TLS settings to prevent exposure of
  sensitive metadata, such as the …

**V12.2 HTTPS Communication with External Facing Services**

- `V12.2.1` L1 — TLS is used for all connectivity between a client and external facing, HTTP-based services, and does
  not fall back to insecure or …
- `V12.2.2` L1 — external facing services use publicly trusted TLS certificates.

**V12.3 General Service to Service Communication Security**

- `V12.3.1` L2 — an encrypted protocol such as TLS is used for all inbound and outbound connections to and from the
  application, including monitoring …
- `V12.3.2` L2 — TLS clients validate certificates received before communicating with a TLS server.
- `V12.3.3` L2 — TLS or another appropriate transport encryption mechanism used for all connectivity between internal,
  HTTP-based services within the …
- `V12.3.4` L2 — TLS connections between internal services use trusted certificates. Where internally generated or
  self-signed certificates are used, …
- `V12.3.5` L3 — services communicating internally within a system (intra-service communications) use strong
  authentication to ensure that each …

### V13 Configuration

**V13.1 Configuration Documentation**

- `V13.1.1` L2 — all communication needs for the application are documented. This must include external services which
  the application relies upon and …
- `V13.1.2` L3 — for each service the application uses, the documentation defines the maximum number of concurrent
  connections (e.g., connection pool …
- `V13.1.3` L3 — the application documentation defines resource‑management strategies for every external system or
  service it uses (e.g., databases, …
- `V13.1.4` L3 — the application's documentation defines the secrets that are critical for the security of the
  application and a schedule for rotating …

**V13.2 Backend Communication Configuration**

- `V13.2.1` L2 — communications between backend application components that don't support the application's standard
  user session mechanism, including …
- `V13.2.2` L2 — communications between backend application components, including local or operating system services,
  APIs, middleware, and data …
- `V13.2.3` L2 — if a credential has to be used for service authentication, the credential being used by the consumer is
  not a default credential …
- `V13.2.4` L2 — an allowlist is used to define the external resources or systems with which the application is
  permitted to communicate (e.g., for …
- `V13.2.5` L2 — the web or application server is configured with an allowlist of resources or systems to which the
  server can send requests or load …
- `V13.2.6` L3 — where the application connects to separate services, it follows the documented configuration for each
  connection, such as maximum …

**V13.3 Secret Management**

- `V13.3.1` L2 — a secrets management solution, such as a key vault, is used to securely create, store, control access
  to, and destroy backend secrets. …
- `V13.3.2` L2 — access to secret assets adheres to the principle of least privilege.
- `V13.3.3` L3 — all cryptographic operations are performed using an isolated security module (such as a vault or
  hardware security module) to securely …
- `V13.3.4` L3 — secrets are configured to expire and be rotated based on the application's documentation.

**V13.4 Unintended Information Leakage**

- `V13.4.1` L1 — the application is deployed either without any source control metadata, including the .git or .svn
  folders, or in a way that these …
- `V13.4.2` L2 — debug modes are disabled for all components in production environments to prevent exposure of debugging
  features and information …
- `V13.4.3` L2 — web servers do not expose directory listings to clients unless explicitly intended.
- `V13.4.4` L2 — using the HTTP TRACE method is not supported in production environments, to avoid potential information
  leakage.
- `V13.4.5` L2 — documentation (such as for internal APIs) and monitoring endpoints are not exposed unless explicitly
  intended.
- `V13.4.6` L3 — the application does not expose detailed version information of backend components.
- `V13.4.7` L3 — the web tier is configured to only serve files with specific file extensions to prevent unintentional
  information, configuration, and …

### V14 Data Protection

**V14.1 Data Protection Documentation**

- `V14.1.1` L2 — all sensitive data created and processed by the application has been identified and classified into
  protection levels. This includes …
- `V14.1.2` L2 — all sensitive data protection levels have a documented set of protection requirements. This must
  include (but not be limited to) …

**V14.2 General Data Protection**

- `V14.2.1` L1 — sensitive data is only sent to the server in the HTTP message body or header fields, and that the URL
  and query string do not contain …
- `V14.2.2` L2 — the application prevents sensitive data from being cached in server components, such as load balancers
  and application caches, or …
- `V14.2.3` L2 — defined sensitive data is not sent to untrusted parties (e.g., user trackers) to prevent unwanted
  collection of data outside of the …
- `V14.2.4` L2 — controls around sensitive data related to encryption, integrity verification, retention, how the data
  is to be logged, access controls …
- `V14.2.5` L3 — caching mechanisms are configured to only cache responses which have the expected content type for that
  resource and do not contain …
- `V14.2.6` L3 — the application only returns the minimum required sensitive data for the application's functionality.
  For example, only returning some …
- `V14.2.7` L3 — sensitive information is subject to data retention classification, ensuring that outdated or
  unnecessary data is deleted …
- `V14.2.8` L3 — sensitive information is removed from the metadata of user-submitted files unless storage is consented
  to by the user.

**V14.3 Client-side Data Protection**

- `V14.3.1` L1 — authenticated data is cleared from client storage, such as the browser DOM, after the client or session
  is terminated. The …
- `V14.3.2` L2 — the application sets sufficient anti-caching HTTP response header fields (i.e., Cache-Control:
  no-store) so that sensitive data is not …
- `V14.3.3` L2 — data stored in browser storage (such as localStorage, sessionStorage, IndexedDB, or cookies) does not
  contain sensitive data, with the …

### V15 Secure Coding and Architecture

**V15.1 Secure Coding and Architecture Documentation**

- `V15.1.1` L1 — application documentation defines risk based remediation time frames for 3rd party component versions
  with vulnerabilities and for …
- `V15.1.2` L2 — an inventory catalog, such as software bill of materials (SBOM), is maintained of all third-party
  libraries in use, including …
- `V15.1.3` L2 — the application documentation identifies functionality which is time-consuming or resource-demanding.
  This must include how to prevent …
- `V15.1.4` L3 — application documentation highlights third-party libraries which are considered to be "risky
  components".
- `V15.1.5` L3 — application documentation highlights parts of the application where "dangerous functionality" is being
  used.

**V15.2 Security Architecture and Dependencies**

- `V15.2.1` L1 — the application only contains components which have not breached the documented update and remediation
  time frames.
- `V15.2.2` L2 — the application has implemented defenses against loss of availability due to functionality which is
  time-consuming or …
- `V15.2.3` L2 — the production environment only includes functionality that is required for the application to
  function, and does not expose …
- `V15.2.4` L3 — third-party components and all of their transitive dependencies are included from the expected
  repository, whether internally owned or …
- `V15.2.5` L3 — the application implements additional protections around parts of the application which are documented
  as containing "dangerous …

**V15.3 Defensive Coding**

- `V15.3.1` L1 — the application only returns the required subset of fields from a data object. For example, it should
  not return an entire data …
- `V15.3.2` L2 — where the application backend makes calls to external URLs, it is configured to not follow redirects
  unless it is intended …
- `V15.3.3` L2 — the application has countermeasures to protect against mass assignment attacks by limiting allowed
  fields per controller and action, …
- `V15.3.4` L2 — all proxying and middleware components transfer the user's original IP address correctly using trusted
  data fields that cannot be …
- `V15.3.5` L2 — the application explicitly ensures that variables are of the correct type and performs strict equality
  and comparator operations. This …
- `V15.3.6` L2 — JavaScript code is written in a way that prevents prototype pollution, for example, by using Set () or
  Map () instead of object literals.
- `V15.3.7` L2 — the application has defenses against HTTP parameter pollution attacks, particularly if the application
  framework makes no distinction …

**V15.4 Safe Concurrency**

- `V15.4.1` L3 — shared objects in multi-threaded code (such as caches, files, or in-memory objects accessed by multiple
  threads) are accessed safely …
- `V15.4.2` L3 — checks on a resource's state, such as its existence or permissions, and the actions that depend on them
  are performed as a single …
- `V15.4.3` L3 — locks are used consistently to avoid threads getting stuck, whether by waiting on each other or
  retrying endlessly, and that locking …
- `V15.4.4` L3 — resource allocation policies prevent thread starvation by ensuring fair access to resources, such as by
  leveraging thread pools, …

### V16 Security Logging and Error Handling

**V16.1 Security Logging Documentation**

- `V16.1.1` L2 — an inventory exists documenting the logging performed at each layer of the application's technology
  stack, what events are being …

**V16.2 General Logging**

- `V16.2.1` L2 — each log entry includes necessary metadata (such as when, where, who, what) that would allow for a
  detailed investigation of the …
- `V16.2.2` L2 — time sources for all logging components are synchronized, and that timestamps in security event
  metadata use UTC or include an …
- `V16.2.3` L2 — the application only stores or broadcasts logs to the files and services that are documented in the log
  inventory.
- `V16.2.4` L2 — logs can be read and correlated by the log processor that is in use, preferably by using a common
  logging format.
- `V16.2.5` L2 — when logging sensitive data, the application enforces logging based on the data's protection level. For
  example, it may not be allowed …

**V16.3 Security Events**

- `V16.3.1` L2 — all authentication operations are logged, including successful and unsuccessful attempts. Additional
  metadata, such as the type of …
- `V16.3.2` L2 — failed authorization attempts are logged. For L3, this must include logging all authorization
  decisions, including logging when …
- `V16.3.3` L2 — the application logs the security events that are defined in the documentation and also logs attempts
  to bypass the security controls, …
- `V16.3.4` L2 — the application logs unexpected errors and security control failures such as backend TLS failures.

**V16.4 Log Protection**

- `V16.4.1` L2 — all logging components appropriately encode data to prevent log injection.
- `V16.4.2` L2 — logs are protected from unauthorized access and cannot be modified.
- `V16.4.3` L2 — logs are securely transmitted to a logically separate system for analysis, detection, alerting, and
  escalation. The aim is to ensure …

**V16.5 Error Handling**

- `V16.5.1` L2 — a generic message is returned to the consumer when an unexpected or security-sensitive error occurs,
  ensuring no exposure of sensitive …
- `V16.5.2` L2 — the application continues to operate securely when external resource access fails, for example, by
  using patterns such as circuit …
- `V16.5.3` L2 — the application fails gracefully and securely, including when an exception occurs, preventing fail-open
  conditions such as processing …
- `V16.5.4` L3 — a "last resort" error handler is defined which will catch all unhandled exceptions. This is both to
  avoid losing error details that …

### V17 WebRTC

**V17.1 TURN Server**

- `V17.1.1` L2 — the Traversal Using Relays around NAT (TURN) service only allows access to IP addresses that are not
  reserved for special purposes …
- `V17.1.2` L3 — the Traversal Using Relays around NAT (TURN) service is not susceptible to resource exhaustion when
  legitimate users attempt to open a …

**V17.2 Media**

- `V17.2.1` L2 — the key for the Datagram Transport Layer Security (DTLS) certificate is managed and protected based on
  the documented policy for …
- `V17.2.2` L2 — the media server is configured to use and support approved Datagram Transport Layer Security (DTLS)
  cipher suites and a secure …
- `V17.2.3` L2 — Secure Real-time Transport Protocol (SRTP) authentication is checked at the media server to prevent
  Real-time Transport Protocol (RTP) …
- `V17.2.4` L2 — the media server is able to continue processing incoming media traffic when encountering malformed
  Secure Real-time Transport Protocol …
- `V17.2.5` L3 — the media server is able to continue processing incoming media traffic during a flood of Secure
  Real-time Transport Protocol (SRTP) …
- `V17.2.6` L3 — the media server is not susceptible to the "ClientHello" Race Condition vulnerability in Datagram
  Transport Layer Security (DTLS) by …
- `V17.2.7` L3 — any audio or video recording mechanisms associated with the media server are able to continue
  processing incoming media traffic during …
- `V17.2.8` L3 — the Datagram Transport Layer Security (DTLS) certificate is checked against the Session Description
  Protocol (SDP) fingerprint …

**V17.3 Signaling**

- `V17.3.1` L2 — the signaling server is able to continue processing legitimate incoming signaling messages during a
  flood attack. This should be …
- `V17.3.2` L2 — the signaling server is able to continue processing legitimate signaling messages when encountering
  malformed signaling message that …
