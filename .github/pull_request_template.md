## Summary
<!-- 1–3 sentences: what changed and why. -->

## Risk & Impact
- Schema / migrations changed: yes / no
- Queues / retries / locking affected: yes / no
- Auth / policies / webhook signature logic affected: yes / no

## Verification
- Commands run locally (e.g., `php artisan test`, `./vendor/bin/pint --test`):

## Checklist
- [ ] No secrets, `.env` values, or real merchant/customer data included
- [ ] Migrations are reversible (or rollback note added)
- [ ] Tests added for new/changed behavior (or reason documented)