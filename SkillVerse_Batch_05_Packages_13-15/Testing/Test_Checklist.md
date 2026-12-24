# Batch 05 test checklist

- [ ] PHP syntax check all new PHP files.
- [ ] Confirm route names do not conflict with existing project routes.
- [ ] Apply migrations on a backed-up development database.
- [ ] Advertising: inactive placements/creatives/campaigns are not served; destinations accept HTTP(S) only; impression and click events are recorded.
- [ ] Advertising admin pages are restricted to authorized administrators after adding project-specific role middleware.
- [ ] Analytics: track events with consent; verify report date range and top pages.
- [ ] Admin dashboard: counts render when optional module tables exist or are absent.
- [ ] Settings: only approved existing keys are editable; secrets remain in environment variables.
- [ ] Audit logs record setting updates and are visible only to administrators.

Runtime caveat: package-time syntax and archive checks do not validate your actual WAMP/MySQL schema, route cache, authentication setup or browser layout. Perform the checklist in a staging copy first.
