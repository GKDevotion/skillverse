# Batch 06 test checklist

- [ ] Run PHP syntax checks and inspect route:list for conflicts.
- [ ] Apply migrations on a staging copy.
- [ ] Recommendations: user sees only content matching their selected interests; disabled preference returns no suggestions.
- [ ] Search: only published content appears; query length is bounded; course/article schema and links match actual modules.
- [ ] Profiles: members can edit only their own profile; private profiles return 404 to other visitors; email and learning activity remain hidden.
- [ ] Validate website URLs and ensure output remains escaped.
- [ ] Test with at least two users and a guest session.

Package-time syntax/archive checks do not verify the actual WAMP database or route integration. Test on staging before production.
