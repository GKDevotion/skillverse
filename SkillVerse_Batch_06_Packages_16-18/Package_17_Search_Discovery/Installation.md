# Package 17 – Search & Discovery

Adds a server-rendered search page for published courses and articles. Search uses database `LIKE` matching and bounded result counts; it is suitable as a first pass, not typo-tolerant full-text search. Verify that your course table uses `summary` and that your article table uses `excerpt`, `published_at` and `slug`; update the query/view if your installed batches use different field names.

The route is public and escaped Blade output is used. Add database full-text indexes only after reviewing your real schema and MySQL version.
