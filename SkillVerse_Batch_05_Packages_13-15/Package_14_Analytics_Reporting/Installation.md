# Package 14 – Analytics & Reporting

Adds a small first-party event tracker and admin reporting page for event volume, estimated sessions and top pages. This is not a replacement for Google Analytics or Search Console, and it does not include revenue attribution, cohort analytics, export or consent management.

Install the migration and route include. To record an event from a trusted server-side workflow, inject `Modules\\Analytics\\Services\\AnalyticsService` and call `record('course_enrolled', $userId, '/courses/example')`.

The public tracking endpoint accepts a small validated event name and page path. Add a consent-aware frontend call for `page_view` only after your privacy/consent policy allows it. Avoid sending names, email addresses, passwords, full query strings or other personal data into analytics.
