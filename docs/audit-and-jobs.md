# Audit Logs and Background Work

## Audit logging

Sensitive actions use `SensitiveActionPerformed` events and `StoreAuditLog`.

Each audit row contains:

- Actor
- Action
- Resource type
- Resource ID
- Relevant metadata
- IP address
- User agent
- Timestamp

Audit rows are append-only through application code. Passwords, session tokens, authentication secrets, and payment card details are never stored.

Only users with `audit-logs.view` may view audit logs.

## Jobs

`GenerateReportJob` is the queueable report-generation entry point. Reports are expected to write to authorized storage and be exposed through permission-protected routes.

## Notifications

`NoticePublishedNotification` sends database and mail notifications for published notices. Mail delivery is queued and uses the configured queue backend.
