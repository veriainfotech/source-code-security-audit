# Node.js and TypeScript (server-side) security checklist

Read together with `general-application-security.md`.

| Area | Look for | What disproves it | CWE |
|---|---|---|---|
| Prototype pollution | Recursive merge, clone or path-set over user objects; `obj[a][b] = v` with user-controlled keys; old `lodash.merge`/`set`; query parsers producing nested objects | Keys `__proto__`, `constructor`, `prototype` rejected; `Map` or `Object.create(null)`; schema validation that strips unknown keys before the merge | CWE-1321 |
| Command injection | `child_process.exec`/`execSync` with interpolation; `spawn(..., {shell: true})` | `execFile`/`spawn` with argument array and no shell (still check leading `-`) | CWE-78, CWE-88 |
| Unsafe evaluation | `eval`, `new Function`, `vm` used as a sandbox, `setTimeout` with a string, dynamic `require`/`import()` of a user value | Constant input; fixed allowlist. `vm` is not a security boundary | CWE-94, CWE-95 |
| Path traversal | `path.join(base, userValue)` then `fs.*` or `res.sendFile`; archive extraction | `path.resolve` plus containment check with separator; `sendFile` with `root` | CWE-22 |
| SSRF | `fetch`, `axios`, `got`, `undici`, headless browsers, image/PDF renderers with user URLs | Scheme/host allowlist, private-range rejection after DNS resolution, redirects re-checked | CWE-918 |
| SQL injection | Template strings in `query()`, Prisma `$queryRawUnsafe`/`$executeRawUnsafe`, `knex.raw` with interpolation, Sequelize `literal` | Placeholders; Prisma tagged-template `$queryRaw` | CWE-89 |
| NoSQL injection | `find({ user: req.body.user })` where the value may be an object; `$where`; user-built filters | Runtime type check to string; `sanitizeFilter`; schema validation | CWE-943 |
| Deserialization | `node-serialize`, `funcster`, `js-yaml` 3.x `load` with full schema, revivers that instantiate types | Plain `JSON.parse`; safe schemas | CWE-502 |
| ReDoS | Nested quantifiers or overlapping alternation on long user strings; `new RegExp(userInput)` | Input length bounded before matching; escaped input; linear-time engine | CWE-1333 |
| Event-loop DoS | `*Sync` crypto/fs/zlib in request handlers; unbounded JSON bodies; CPU loops sized by input | Size limits; worker offload | CWE-400, CWE-770 |
| Async races | Check, `await`, then write on shared state (balances, coupons, quotas); unawaited authorization promises (`if (canAccess(u))` where `canAccess` is async) | Atomic update, transaction with lock, unique constraint; `await` present | CWE-362, CWE-367 |
| JWT | `jwt.decode` used as verification; algorithm not pinned; missing `exp`, `aud`, `iss` checks; fallback secret (`process.env.X \|\| 'secret'`) | `verify` with pinned algorithms and claims checks; startup fails without key | CWE-347, CWE-345, CWE-798 |
| Sessions | No regeneration on login; default `MemoryStore` semantics relied on for revocation; missing cookie flags | `req.session.regenerate`; flags set | CWE-384, CWE-614 |
| Authorization | Auth middleware present but no ownership check; `findById(req.params.id)` returned directly | Query scoped by user or tenant; policy check on the loaded object | CWE-639, CWE-862 |
| Randomness | `Math.random()` for tokens, codes, IDs used as secrets | `crypto.randomBytes`, `crypto.randomUUID`, `crypto.randomInt` | CWE-338 |
| TLS in clients | `rejectUnauthorized: false`, `NODE_TLS_REJECT_UNAUTHORIZED = '0'` | Test-only code path | CWE-295 |
| Errors and exposure | `res.json(err)`, `err.stack` in responses, ORM entities with password hashes serialized, unhandled rejections in handlers | Error mapper; explicit response DTOs | CWE-209, CWE-200 |

TypeScript types provide no runtime protection. Dependency advisories are handled by `dependency-auditor`.
