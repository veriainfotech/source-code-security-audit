# Business logic security

## Invariant-first method

1. List entities with state or value: orders, invoices, balances, memberships, invitations, approvals, subscriptions,
   coupons.
2. For each, write the invariants the code appears to intend. Cite where the intent is visible (enum, guard, validation
   message, test, UI flow).
3. Enumerate all writers of the relevant fields with Grep, including jobs, webhooks, admin tools, imports and bulk
   actions.
4. For each writer, check whether it enforces the invariant. The finding is usually the one writer that does not.

## Patterns to trace

| Pattern                | Question                                                                                                  | CWE                      |
|------------------------|-----------------------------------------------------------------------------------------------------------|--------------------------|
| Workflow manipulation  | Can a later step's endpoint be called without the earlier step having happened?                           | CWE-841                  |
| Approval bypass        | Can the requester approve their own request, or edit it after approval?                                   | CWE-863                  |
| State transitions      | Is the current state checked in the same atomic operation that changes it?                                | CWE-372, CWE-367         |
| Tenant isolation       | Does any path take the tenant ID from the client, or load by primary key alone?                           | CWE-639                  |
| Ownership manipulation | Can `owner_id`, `user_id` or a parent reference be changed to someone else's?                             | CWE-639, CWE-915         |
| Privilege escalation   | Can a user grant a role at or above their own, or invite into a role they lack?                           | CWE-269                  |
| Race conditions        | Do two parallel requests both pass a check that only one should?                                          | CWE-362                  |
| Duplicate execution    | Does a retried request, job or webhook pay, ship or credit twice?                                         | CWE-837                  |
| Financial manipulation | Negative quantities, client-supplied price or currency, rounding, discount stacking, refund above capture | CWE-840, CWE-682, CWE-20 |
| Validation bypass      | Is a rule enforced on create but not update, in web but not API, on single but not bulk?                  | CWE-20                   |
| Trust assumptions      | Is a client-supplied "paid", "verified" or "success" flag believed?                                       | CWE-602, CWE-345         |
| Bulk operations        | Is authorization evaluated per item or once for the whole list?                                           | CWE-862                  |
| Sequencing             | Is value granted before payment or verification completes, or not revoked on failure?                     | CWE-696                  |

## Threshold for reporting

A business logic candidate states: the invariant, the path that violates it with `path:line` for each hop, the actor,
the ordered steps, and the gain. Without a path, record the question as `NOT_VERIFIED` or drop it. Product decisions
that merely look unusual are not vulnerabilities.
