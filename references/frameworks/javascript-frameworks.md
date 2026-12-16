# JavaScript / TypeScript framework notes

Detect the framework and locked version from the lockfile. Behavior differs across major versions.

## Express

- Middleware ordering: routes registered before `app.use(auth)` are unauthenticated. Read the bootstrap top to bottom,
  including routers mounted later.
- Route authorization: per-router versus per-route guards; `router.param` loaders without ownership checks.
- Body parsing: size limits; `extended: true` producing nested objects that reach merges or NoSQL filters; raw body
  availability for webhook signatures.
- CORS implementation: reflected `Origin` or permissive function combined with `credentials: true`; unanchored origin
  regexes.
- Error handling: four-argument error handler present and not returning stacks; async handler rejections in Express 4.
- `trust proxy` combined with IP-based decisions.

## NestJS

- **Guards**: global (`APP_GUARD`, `useGlobalGuards`) versus controller versus method; `@Public()`-style decorators that
  opt out; guards returning `true` on missing metadata.
- **Interceptors**: cached responses shared across users; interceptors that log bodies.
- **Pipes and DTO validation**: `ValidationPipe` registered, with `whitelist` / `forbidNonWhitelisted`; DTO properties
  without decorators; `@Body() body: any`; nested objects without `@ValidateNested`.
- **Exception filters**: internal errors serialized to clients.
- **Module boundaries**: providers exported and used by another module that assumes the caller already authorized;
  microservice `@MessagePattern` handlers without authentication.
- **Serialization**: entities returned directly; `@Exclude` without `ClassSerializerInterceptor` in effect.
- Gateways (WebSocket) and GraphQL resolvers need their own guard check.

## Next.js

- **Server Actions**: each exported `'use server'` function is a callable endpoint. Check authentication, authorization
  and argument validation inside it.
- **Route Handlers** (`app/**/route.ts`) and `pages/api/*`: per-method authorization.
- **Middleware / proxy**: auth that exists only in middleware may not cover every path (matcher gaps) and should be
  re-checked at the data access layer; check the locked version against known middleware-bypass advisories via the
  dependency auditor.
- **Server Components**: data passed as props to Client Components is serialized to the browser; look for whole records
  with private fields.
- **SSRF**: server-side `fetch` of user-influenced URLs; broad `images.remotePatterns`; redirects built from `Host`.
- **Caching isolation**: per-user data in shared `fetch` cache, `unstable_cache` or `use cache` without the user or
  tenant in the key; static rendering of personalized pages.
- **Environment variable exposure**: secrets prefixed `NEXT_PUBLIC_`, or listed under `env` in `next.config.*`.

## React, Vue, Angular (client)

See `../technical/frontend-security.md` for sinks. Also check route guards used as authorization, and SSR variants for
state-serialization XSS.

## Other frameworks

Fastify, Koa, Hapi, AdonisJS, Nuxt, SvelteKit, Remix, tRPC, Apollo Server and similar: find the route or procedure
registry, the lifecycle hook where authentication runs, per-operation authorization, the runtime validation layer and
the response serialization. Fastify hook encapsulation and tRPC `publicProcedure` usage deserve explicit checks.
