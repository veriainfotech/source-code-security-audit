# Frontend security checklist

| Area | Look for | What disproves it | CWE |
|---|---|---|---|
| DOM XSS | `innerHTML`, `outerHTML`, `insertAdjacentHTML`, `document.write`, jQuery `.html()` fed from URL, storage, messages or API data | `textContent`; maintained sanitizer applied to the final string | CWE-79 |
| Framework opt-outs | React `dangerouslySetInnerHTML`; Vue `v-html`, runtime template compilation; Angular `bypassSecurityTrust*`; Svelte `{@html}` | Value is constant or sanitized after all transformations | CWE-79 |
| Reflected / stored XSS | Server templates or SSR output with escaping disabled; user content from the API rendered through an opt-out; Markdown renderers with raw HTML enabled | Auto-escaping in effect for that context | CWE-79 |
| State serialization | `JSON.stringify(state)` embedded in a `<script>` block | Serializer that escapes `<` and line separators | CWE-79 |
| Unsafe URLs | User value in `href`, `src`, `iframe`, `window.open` allowing `javascript:` or `data:` | Scheme allowlist after URL parsing | CWE-79 |
| Open redirect | `location = params.get('next')`, router push of a full user URL | Same-origin check by parsed origin (not `startsWith`) | CWE-601 |
| Token storage | Long-lived or refresh tokens in `localStorage`/`sessionStorage` or readable cookies | `HttpOnly` cookie session. Rate by XSS exposure and token power | CWE-922 |
| Client-side trust | Price, role, feature entitlement or validation enforced only in the browser | Server-side enforcement found for the same rule | CWE-602 |
| UI-only authorization | Route guards or hidden buttons as the only check | Server endpoint performs the check | CWE-862 |
| Shipped secrets | Private keys or privileged tokens in client code; secrets behind `NEXT_PUBLIC_`, `VITE_`, `REACT_APP_` | Key is publishable by design (verify its type) | CWE-798, CWE-200 |
| Source maps | Committed production `.map` files, or application build config that emits and publishes them | Maps are dev-only or not published. No code evidence, no finding | CWE-540 |
| CSRF interactions | Credentialed requests without the anti-CSRF token the backend expects; state change through GET links | Token attached; non-cookie auth | CWE-352 |
| `postMessage` | Listener without `event.origin` check; `postMessage(data, '*')` with sensitive data | Exact origin comparison | CWE-346 |
| Tabnabbing | `window.open` of untrusted URLs without `noopener` | `noopener` set, or browser default for `<a target="_blank">` suffices | CWE-1022 |
| Third-party scripts | Scripts loaded from external origins without SRI into authenticated or payment pages | SRI, or self-hosted | CWE-829, CWE-353 |

For stored XSS, the evidence chain must include where an attacker writes the value, not only where it is rendered. If the write path is outside the repository, the finding is `POTENTIAL`.
