# Package 15 – Admin Dashboard & Platform Settings

Adds a basic admin overview, settings key/value storage and an audit log for setting updates. Admin routes currently require authentication only; attach your existing administrator role/permission middleware before production. Do not expose these routes to ordinary users.

The dashboard checks whether optional tables exist before querying them, so it can be installed alongside the previous module batches. Settings are intentionally not a secret store: keep credentials, API tokens and encryption keys in `.env`/secret management. The settings form edits only keys already present; seed approved setting keys through a controlled process.

Audit records capture the actor, action, setting key and a one-way hash of the IP address. Define retention and access policies for audit logs.
