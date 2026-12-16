# Audit scope

This is an **application source code** security audit. Infrastructure is audited separately, by someone else, with other
tools.

## In scope

First-party code and the security-relevant configuration that is part of the application's own behavior:

- Server-side and client-side source code, templates, migrations (read only)
- Routing, middleware, framework security configuration, DI/container wiring
- Database access as written in the application: queries, ORM use, transactions, tenant scoping
- HTTP clients, webhooks, service-to-service authentication, message producers and consumers
- TLS certificate validation performed by application clients (for example `CURLOPT_SSL_VERIFYPEER`,
  `rejectUnauthorized`)
- External API integrations and the handling of their responses
- Cookie flags, CORS policy and security headers **when set by application code**
- Dependency manifests, lockfiles and package-manager configuration committed with the code
- Secrets hardcoded in or committed with the source
- The project's own tests, as evidence of security testing coverage

## Out of scope

Do not assess, report findings on, or recommend work for:

- Operating system security and Linux server hardening
- Docker, Compose and container runtime security
- Nginx and Apache configuration, including `.htaccess` hardening
- Firewalls, network configuration, port scanning
- Cloud infrastructure and IAM
- Kubernetes, Helm, Terraform, Ansible and other infrastructure-as-code
- Database server hardening
- Redis, RabbitMQ, NATS and MinIO server configuration
- Server deployment and operating system security, CI runner hardening

## Boundary cases

| Seen                                                                                              | Treatment                                                                                                |
|---------------------------------------------------------------------------------------------------|----------------------------------------------------------------------------------------------------------|
| `docker-compose.yml` exposes a database port                                                      | Out of scope. No finding.                                                                                |
| Application code connects to Redis and `unserialize()`s cached user-controlled data               | In scope: unsafe deserialization in application code.                                                    |
| Nginx config lacks HSTS                                                                           | Out of scope.                                                                                            |
| Application middleware sets `Access-Control-Allow-Origin` by reflecting `Origin` with credentials | In scope.                                                                                                |
| Application S3/MinIO client generates presigned URLs from a user-supplied object key              | In scope: authorization and input handling.                                                              |
| Bucket policy is public in Terraform                                                              | Out of scope.                                                                                            |
| A live API key is hardcoded in a deployment file that happens to be in the repository             | Report only the committed secret (redacted), as a source-control exposure. Do not assess the deployment. |

If a risk can only be established by inspecting infrastructure, state it as an assumption or limitation in report 09 and
stop there.

## File classification

- **First-party**: written and maintained for this application. Audited.
- **Third-party**: `vendor/`, `node_modules/`, copied libraries, minified vendor bundles. Not line-audited; covered by
  the dependency assessment. First-party patches to them are first-party.
- **Generated**: build output, compiled assets, caches. Normally excluded with reason; inspected only for concrete
  exposure evidence such as committed source maps or embedded secrets.
- **Tests and fixtures**: read for coverage evidence and committed secrets; vulnerabilities that exist only in test code
  are Informational unless the code ships.
- **Previous audit output** (`audit/report/`): never treated as application code.
