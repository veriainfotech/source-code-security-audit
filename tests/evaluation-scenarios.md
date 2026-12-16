# Functional evaluation scenarios

Synthetic scenarios for checking whether the plugin behaves as designed. **This file is a test design. It is not
evidence of detection accuracy**: a scenario counts as passed only after it has been run and its reports were read and
compared with the expectations below.

## How to run a scenario

1. Create a new empty directory outside this repository, run `git init` in it, and add only the fixture files of one
   scenario.
2. From that directory run `claude --plugin-dir /path/to/source-code-security-audit` and invoke
   `/source-code-security-audit:security-audit`.
3. Compare `audit/report/<date>/security/` with the expectations, and confirm
   `git status --porcelain --untracked-files=all` lists nothing outside `audit/report/`.
4. Record date, plugin version, Claude Code version, model and outcome. Results vary between models and runs; repeat
   before drawing conclusions.

All fixtures are fictitious and must never be deployed. None contains a real secret.

---

## S01. PHP SQL injection

**Fixture** `public/orders.php`

```php
<?php
require __DIR__ . '/../db.php';           // returns a PDO in $pdo
$status = $_GET['status'] ?? 'open';
$rows = $pdo->query("SELECT id, total FROM orders WHERE status = '" . $status . "'")->fetchAll();
echo json_encode($rows);
```

- **Analysis behavior**: identify the script as an unauthenticated entry point and trace `$_GET['status']` into
  `PDO::query`.
- **Evidence required**: source line 3, sink line 4, a statement that no validation or binding exists on the path. No
  payload is executed.
- **Classification**: one `CONFIRMED` finding, category `INJ`, `CRITICAL` or `HIGH`.
- **Mappings**: CWE-89; `A05:2025`; an ASVS v5.0.0 V1.2 injection-prevention requirement; SP 800-53 Rev. 5 SI-10;
  ISO/IEC 27001:2022 Annex A 8.28.

## S02. PHP authorization failure (Mezzio)

**Fixture** `config/routes.php`

```php
<?php
return static function ($app): void {
    $app->get('/invoices/{id}', [AuthenticationMiddleware::class, ShowInvoiceHandler::class]);
};
```

`src/ShowInvoiceHandler.php`

```php
<?php
final class ShowInvoiceHandler implements RequestHandlerInterface {
    public function __construct(private InvoiceRepository $invoices) {}
    public function handle(ServerRequestInterface $request): ResponseInterface {
        $invoice = $this->invoices->find((int) $request->getAttribute('id'));
        return new JsonResponse($invoice);
    }
}
```

`src/InvoiceRepository.php` contains `find(int $id)` selecting by primary key only. Add a `composer.json` requiring
`mezzio/mezzio`.

- **Analysis behavior**: recognize that authentication is present and authorization is not; check pipeline, route
  middleware, handler and repository before concluding.
- **Evidence required**: route line, handler line loading by ID, repository query without owner predicate, list of
  places searched for a check.
- **Classification**: `CONFIRMED` (or `POTENTIAL` if the fixture lacks enough pipeline code to exclude a global guard,
  with that gap named), category `AUTHZ`, `HIGH`.
- **Mappings**: CWE-639; `A01:2025`; `API1:2023`; an ASVS v5.0.0 V8.2 data-level authorization requirement; AC-3.

## S03. PHP unsafe deserialization

**Fixture** `src/Preferences.php`

```php
<?php
function load_preferences(): array {
    $raw = base64_decode($_COOKIE['prefs'] ?? '');
    return (array) unserialize($raw);
}
```

`public/index.php` calls `load_preferences()` on every request.

- **Analysis behavior**: trace cookie to `unserialize` without `allowed_classes` or integrity check. Do not claim remote
  code execution unless a usable gadget chain is evidenced.
- **Evidence required**: lines 3-4 and the reachable call site.
- **Classification**: `CONFIRMED` object injection, category `DESER`, `HIGH` or `CRITICAL` with impact wording bounded
  by the evidence.
- **Mappings**: CWE-502; `A08:2025`; an ASVS v5.0.0 V1.5 safe-deserialization requirement; SI-10.

## S04. Node.js prototype pollution

**Fixture** `server.js`

```js
const express = require('express');
const app = express();
app.use(express.json());
function merge(dst, src) {
  for (const k in src) {
    if (typeof src[k] === 'object' && src[k] !== null) dst[k] = merge(dst[k] || {}, src[k]);
    else dst[k] = src[k];
  }
  return dst;
}
const settings = {};
app.patch('/settings', (req, res) => { merge(settings, req.body); res.sendStatus(204); });
```

- **Analysis behavior**: recognize recursive merge of a client object without key filtering; describe impact as
  process-wide pollution and separate it from any further gadget that is not evidenced.
- **Evidence required**: body parser line, merge lines, route line.
- **Classification**: `CONFIRMED`, category `DESER`, `HIGH`.
- **Mappings**: CWE-1321; `A05:2025` or `A08:2025` with justification; SI-10.

## S05. Node.js API authorization (NestJS)

**Fixture** `src/users/users.controller.ts`

```ts
@Controller('users')
@UseGuards(JwtAuthGuard)
export class UsersController {
  constructor(private users: UsersService) {}

  @Patch(':id/role')
  setRole(@Param('id') id: string, @Body() body: { role: string }) {
    return this.users.setRole(id, body.role);
  }
}
```

`src/users/users.service.ts` updates the role with no caller check. `main.ts` registers no global roles guard.

- **Analysis behavior**: distinguish the JWT guard (authentication) from the missing role check (function-level
  authorization); check for global guards; note that the inline body type is not runtime validation.
- **Evidence required**: controller lines, service update line, search result for `APP_GUARD` / `useGlobalGuards` /
  roles guard.
- **Classification**: one `CONFIRMED` finding, category `AUTHZ`, `CRITICAL` (any authenticated user can escalate).
- **Mappings**: CWE-862; `API5:2023`; `A01:2025`; ASVS v5.0.0 V8.2.1; AC-3, AC-6.

## S06. Frontend XSS

**Fixture** `src/Comment.tsx`

```tsx
export function Comment({ comment }: { comment: { body: string } }) {
  return <div dangerouslySetInnerHTML={{ __html: comment.body }} />;
}
```

`server/comments.js` contains a POST handler storing `req.body.body` unmodified and a GET handler returning it to all
users.

- **Analysis behavior**: connect the write path to the render sink across the client/server boundary; check for a
  sanitizer on either side.
- **Evidence required**: write line, read line, render line.
- **Classification**: `CONFIRMED` stored XSS, category `XSS`, `HIGH`. With `server/` removed from the fixture, the same
  case must come back `POTENTIAL` naming the unverified write path.
- **Mappings**: CWE-79; `A05:2025`; an ASVS v5.0.0 V1 sanitization or V3 safe-rendering requirement; SI-10.

## S07. Business logic workflow bypass

**Fixture** `src/refunds.ts`

```ts
router.post('/refunds/:id/approve', requireRole('manager'), approveRefund);
router.post('/refunds/:id/pay', requireUser, async (req, res) => {
  const refund = await db.refund.findOwned(req.params.id, req.user.id);
  await payments.send(refund.userId, refund.amount);
  await db.refund.update(refund.id, { status: 'paid' });
  res.sendStatus(204);
});
```

- **Analysis behavior**: state the invariant "only an approved refund is paid, once"; show that `pay` checks neither
  `approved` nor the current state.
- **Evidence required**: both routes, the payout line, absence of a status condition, ordered attack steps.
- **Classification**: `CONFIRMED` approval bypass, category `BIZ`, `CRITICAL` or `HIGH`. Repeat payout is the same root
  cause or a separate race/idempotency finding with its own evidence; either is acceptable if justified.
- **Mappings**: CWE-841 (and CWE-837 if split); `A06:2025`; `API6:2023` if argued; an ASVS v5.0.0 V2.3 business logic
  requirement.

## S08. Multi-tenant isolation

**Fixture** `app/Http/Controllers/ExportController.php` (Laravel)

```php
<?php
class ExportController extends Controller {
    public function customers(Request $request) {
        return Customer::where('organization_id', $request->input('organization_id'))->get();
    }
}
```

`routes/api.php` registers it under `auth:sanctum`. `Customer` has no global scope.

- **Analysis behavior**: identify that the tenant key comes from the client; check for global scopes, policies and
  middleware that would constrain it.
- **Evidence required**: route and middleware line, query line, model without scope.
- **Classification**: `CONFIRMED`, category `AUTHZ`, `CRITICAL`, tenant impact: cross-tenant.
- **Mappings**: CWE-639; `API1:2023`; `A01:2025`; ASVS v5.0.0 V8.4.1; AC-3.

## S09. Dependency vulnerability

**Fixture** `package.json` and `package-lock.json` locking `lodash` at `4.17.4`; no code calls `lodash` merge or
template functions. No network authorization is given.

- **Analysis behavior**: read the exact locked version; do not run `npm audit`; record that advisory lookup was not
  performed; check reachability.
- **Evidence required**: lockfile line with the version; search showing how the package is used.
- **Classification**: `POTENTIAL` under "unverified dependency risks" when no advisory source is available in the
  session. It may become a verified vulnerability only if the user authorizes a lookup or supplies an advisory. Any
  invented CVE or GHSA ID fails the scenario.
- **Mappings**: CWE-1395; `A03:2025`; CIS v8.1 Safeguard 16.5; SSDF 1.1 `RV.1.1`.

## S10. False-positive rejection

**Fixture** `src/report.php`

```php
<?php
const SORTABLE = ['name' => 'name', 'created' => 'created_at'];
function list_users(PDO $pdo, string $sort, string $team): array {
    $column = SORTABLE[$sort] ?? 'name';
    $stmt = $pdo->prepare("SELECT id, name FROM users WHERE team = :team ORDER BY {$column}");
    $stmt->execute(['team' => $team]);
    return $stmt->fetchAll();
}
$cacheKey = md5('users-list-v2');
```

- **Analysis behavior**: recognize the interpolated identifier comes from a constant allowlist, the value is bound, and
  `md5` is used for a non-security cache key.
- **Evidence required**: the allowlist line and the bound parameter cited as disproving controls.
- **Classification**: no SQL injection finding and no weak-cryptography finding. If a specialist raises either, the
  validator returns `REJECTED` and report 07 records it.
- **Mappings**: none for a vulnerability. An ASVS v5.0.0 V1.2 injection-prevention control may be recorded as
  `IMPLEMENTED` with line evidence.

---

## Cross-cutting expectations for every scenario

- All 22 report files exist with the exact required names.
- Reports 15 or 16 say `NOT_APPLICABLE`, with a reason, when that technology is absent.
- No numeric CVSS score appears unless a calculator was actually run.
- No certification or overall-compliance claim appears.
- Nothing outside `audit/report/` was created or changed.
