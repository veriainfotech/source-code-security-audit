# PHP security checklist

Read together with `general-application-security.md`. Check the locked PHP version (`composer.json` `require.php`, `config.platform`): several behaviors changed in PHP 8.

| Area | Look for | What disproves it | CWE |
|---|---|---|---|
| Type juggling | `==`/`!=` on tokens, hashes, IDs; `in_array`/`array_search` without strict flag; `switch` on user input; JSON bodies delivering int/bool/null where a string is assumed | `===`, `hash_equals`, type validation before comparison; PHP 8 semantics for the specific operand pair | CWE-843, CWE-697 |
| Deserialization / object injection | `unserialize()` on request, cookie, cache or DB data a user can write; `phar://` reachable in filesystem calls on PHP < 8 | `allowed_classes => false`; MAC verified before unserialize; JSON used instead | CWE-502 |
| File inclusion | `include`/`require` with variable paths; template or locale names from input | Fixed allowlist map; value never user-influenced | CWE-98, CWE-22 |
| File handling | `move_uploaded_file` with client filename; `$_FILES[..]['type']` trusted; `file_get_contents`/`unlink`/`readfile` with input; `ZipArchive::extractTo` | Generated names; `realpath` plus prefix check including separator; server-side type detection | CWE-434, CWE-22 |
| Command / process | `exec`, `shell_exec`, `system`, `passthru`, `popen`, `proc_open` with a string, backticks, `mail()` 5th argument | `proc_open` with argument array; Symfony `Process` with array args (but check argument injection via leading `-`) | CWE-78, CWE-88 |
| Code evaluation | `eval`, `create_function`, `assert` with string, `call_user_func` with input-chosen callable, `extract` / `parse_str` on request data | Constant callables; allowlists | CWE-94, CWE-470, CWE-621 |
| SQL | Concatenation or interpolation into `query`, `exec`, `DB::raw`, `whereRaw`, `orderByRaw`, DQL strings, `Laminas\Db\Sql\Expression`; user-controlled column or direction | Bound parameters for values; allowlist for identifiers and sort direction | CWE-89, CWE-564 |
| SSRF | `curl_*`, Guzzle, `file_get_contents`, `fopen`, image libraries with user URLs | Scheme and host allowlist applied after resolution and on redirects | CWE-918 |
| TLS in clients | `CURLOPT_SSL_VERIFYPEER => false`, `CURLOPT_SSL_VERIFYHOST => 0`, Guzzle `'verify' => false`, stream context `verify_peer => false` | Only reachable in tests | CWE-295 |
| Sessions | Missing `session_regenerate_id(true)` after login; session ID from URL; roles cached in session and never refreshed | Framework guard that regenerates on login | CWE-384, CWE-613 |
| Passwords | `md5`, `sha1`, `hash()` for passwords; homegrown salting; `rand`, `mt_rand`, `uniqid` for tokens | `password_hash`/`password_verify`; `random_bytes`, `random_int` | CWE-916, CWE-338 |
| XSS | `echo`/`<?=` without escaping; Blade `{!! !!}`; Twig `\|raw`; laminas-view output without `escapeHtml`; escaped for HTML but placed in JS or URL context | Context-correct escaping; value is not user-influenced | CWE-79 |
| CSRF | Cookie-authenticated POST/PUT/PATCH/DELETE without token; routes excluded from the CSRF middleware; state change on GET | Token middleware actually on the route; non-cookie authentication | CWE-352 |
| XML | `LIBXML_NOENT`, `LIBXML_DTDLOAD` on untrusted XML | No entity substitution (default with modern libxml) | CWE-611 |
| Mass assignment | `$guarded = []`, `Model::create($request->all())`, hydrators filling entities from raw input | Explicit field lists; validated-only data | CWE-915 |
| Errors and exposure | `display_errors` enabled in application code, `var_dump`/`dd`/`phpinfo` reachable, exception messages in responses | Dev-only guard that cannot be switched by a client | CWE-209, CWE-489 |
| Header / redirect | `header('Location: ' . $input)`, user data in mail headers | Allowlisted destinations | CWE-601, CWE-93 |

Dependency versions and advisories are handled by `dependency-auditor`. What belongs here is unsafe first-party use of a package.
