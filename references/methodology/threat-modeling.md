# Threat modeling

Threat modeling here serves the code review: it decides where to read most carefully and which abuse cases to trace. It
is built from the source code, and anything assumed rather than read is labeled an assumption.

## Procedure

1. **Assets.** What would hurt if read, changed or made unavailable: credentials, personal data, tenant data, money or
   balances, admin capabilities, signing keys, audit records. Name the models, tables or classes that hold them.
2. **Actors.** At minimum: anonymous internet user, authenticated user, authenticated user of another tenant,
   lower-privileged staff, malicious integration or webhook sender, compromised dependency. Drop actors the application
   cannot have.
3. **Entry points.** Every route group, GraphQL operation, webhook, socket event, queue consumer, scheduled job that
   reads external data, CLI command taking untrusted input, file import.
4. **Trust boundaries.** Where data or identity changes trust level: browser → server, unauthenticated → authenticated,
   user → admin, tenant → tenant, service → service, external API → application, database → template.
5. **Data flows.** For each important asset, trace entry → validation → authorization → processing → storage → output,
   with `path:line` anchors.
6. **Threats.** Apply STRIDE per boundary (Spoofing, Tampering, Repudiation, Information disclosure, Denial of service,
   Elevation of privilege). Keep only threats that have a plausible path in this code.
7. **Abuse cases.** Write the application-specific ones, which checklists miss: "approve my own refund", "accept an
   invitation issued for another organization", "change price between quote and capture".
8. **Priorities.** Rank threats by exposure × asset value. Pass the top ones into the specialist agent prompts.

## Output for report 21

| Threat ID | Actor | Entry point | Boundary crossed | Asset | Scenario | Existing controls (`path:line`) | Result |
|-----------|-------|-------------|------------------|-------|----------|---------------------------------|--------|

`Result` links to a Finding ID, or says `Mitigated in code`, `Not verified`, or `Not examined`. Threat IDs use `T-NNN`.

## Diagrams

Report 04 may use Mermaid `flowchart` diagrams of application components, trust boundaries and data flows. Nodes are
code-level things (modules, handlers, services, external APIs the code calls). Do not draw servers, networks, clusters
or deployment topology.

## Related references

STRIDE is a working aid. Cite CAPEC patterns or MITRE ATT&CK techniques only where they add something specific (see
`../standards/supporting-taxonomies.md`).
