## [1.0.0] - 2026-07-12
- Polymorphic lead register scoped per owner via owner-access
- Optional polymorphic subject a lead is interested in (e.g. a product)
- Status lifecycle (new, qualified, contacted, won, lost, dismissed) with a dedicated status action
- DB-level deduplication per owner via a unique fingerprint of the lead's strongest identity
- Scoring, contact details, and a metadata JSON column for host-specific fields
