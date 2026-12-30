# Payment Operations & Reconciliation Platform

Showcase project (sandbox/synthetic data only) demonstrating idempotent payment creation,
signed webhook ingestion, duplicate/out-of-order event recovery, queued CSV settlement imports,
and row-locked reconciliation in Laravel 13[cite: 6, 11].

## Planned Queues (Horizon)
- `payments-high`
- `webhooks`
- `reconciliation`
- `default`[cite: 11]