# PHP framework notes

Detect the framework and locked version from `composer.lock`. A framework default is a starting hypothesis; confirm it
is enabled and applied to the route in question.

## Laravel

- Route definitions and groups: which middleware actually wraps each route (`routes/*.php`, `bootstrap/app.php` in 11+,
  `app/Http/Kernel.php` in 10 and earlier).
- Authorization: policies exist is not the same as policies are called. Look for `authorize`, `can`, FormRequest
  `authorize()` returning `true` unconditionally, route-model binding without scoping.
- `$fillable` / `$guarded`, `forceFill`, `$request->all()`.
- `DB::raw`, `whereRaw`, `orderByRaw`, column names from input.
- Blade `{!! !!}`; CSRF exclusions; signed routes checked with the signature middleware.
- `APP_KEY` handling, cookie encryption exceptions, queued jobs carrying serialized models across tenants.

## Symfony

- `security.yaml`: firewalls, `access_control` order (first match wins), `PUBLIC_ACCESS` patterns that are too broad.
- `#[IsGranted]` and voters: actually invoked for the object in question.
- Forms: `csrf_protection` disabled, `allow_extra_fields`.
- Doctrine: DQL and native SQL concatenation; filters disabled.
- Twig `|raw`, `autoescape` changes; serializer groups exposing fields; profiler or debug enabled by application code
  paths.

## Laminas (MVC) and Mezzio

Check each of the following explicitly and report where it was checked.

- **PSR-7 request handling**: use of `getParsedBody()`, `getQueryParams()`, `getAttribute()`; whether attributes such as
  the user identity can be populated from client input; trust in `X-Forwarded-*` headers in application code.
- **PSR-15 middleware pipelines**: read `config/pipeline.php` and per-route middleware arrays. Is authentication before
  anything that acts? Does any middleware call `$handler->handle()` after a failed check, or catch and continue?
- **Middleware execution order**: routing → authentication → authorization → dispatch. Authorization placed before
  `RouteMiddleware` has no route result to decide on. In MVC, check event listener priorities on `MvcEvent::EVENT_ROUTE`
  and `EVENT_DISPATCH`.
- **Route-level authorization**: build the list of routes from `config/routes.php` or `router.routes` and match each to
  its guard, including child routes and routes added by modules or config providers.
- **Authentication vs. authorization separation**: an identity check is not a permission check. Inspect
  laminas-permissions-acl / -rbac usage, default allow rules, and unknown-resource behavior.
- **Input filters**: `InputFilter` defined but `isValid()` not called; `getRawValues()` or the raw body used after
  validation; `setValidationGroup` narrowing checks.
- **Service container**: factories and delegators that replace or skip security services; aliases overridden by a later
  module.
- **Configuration merging**: `ConfigAggregator` order and `config/autoload/{,*.}{global,local}.php` precedence; security
  settings weakened by a later provider; debug or error-display flags; stale config cache assumptions.
- **Database adapters and query builders**: `$adapter->query($sql)` with interpolation, `Laminas\Db\Sql\Expression`,
  `Predicate\Literal`, string `where()` clauses, unquoted identifiers from input.
- **Session and cookie handling**: laminas-session or mezzio-session config, ID regeneration on login, cookie flags,
  session validators.
- **Exception handling**: `display_exceptions`, `ErrorResponseGenerator` in development mode, listeners that return
  exception messages.

## Other frameworks

CodeIgniter, Yii, CakePHP, Slim, WordPress plugins and custom front controllers: apply the same questions. Find the
route table, the authentication point, the authorization decision, the input validation layer, the query layer and the
output escaping default. For WordPress check capability checks and nonces on every `wp_ajax_*` handler and REST
`permission_callback`.
