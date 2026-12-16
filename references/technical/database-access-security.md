# Database access security checklist

Scope is how application code uses the database. Database server configuration is out of scope.

## Query construction

- Values reach the database as bound parameters (CWE-89).
- Identifiers that cannot be bound (table, column, `ORDER BY`, direction) come from an allowlist.
- `LIKE` patterns from users escape wildcards where that matters.
- Raw escape hatches of the ORM or query builder are read individually.
- Second-order injection: stored values later concatenated into SQL.
- NoSQL filters do not accept operator objects from clients (CWE-943).

## Scoping and ownership

- Multi-tenant queries include the tenant predicate, including joins, subqueries, counts, exports, search and aggregate
  endpoints (CWE-639, CWE-863).
- Global scopes or filters are not disabled (`withoutGlobalScopes`, filter `disable`) on user-reachable paths.
- Jobs and consumers re-establish tenant context instead of inheriting an empty or stale one.
- Soft-deleted rows are not reachable where deletion is meant to revoke access.

## Consistency

- Read-check-write on balances, stock, quotas or one-time tokens uses a transaction with the right lock or an atomic
  conditional update (CWE-362, CWE-367).
- Uniqueness that security depends on is backed by a unique constraint, not only a prior `SELECT`.
- Multi-statement operations that must succeed together share a transaction, and failures roll back.
- External calls inside transactions are checked for partial-failure behavior.

## Data handling

- Passwords, tokens and reset codes are stored hashed where verification is all that is needed (CWE-257, CWE-916).
- Sensitive columns are excluded from default serialization (CWE-200).
- Query logging does not record credentials or personal data (CWE-532).
- Migrations and seeders do not create default privileged accounts with known passwords (CWE-1392). Migrations are read,
  never run.

## Evidence

An injection finding cites the entry point, each hop, and the query-building line. "Uses raw SQL" alone is not a
finding.
