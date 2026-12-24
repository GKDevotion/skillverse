# Test checklist

## Static checks
- [ ] Run `php -l` on each new PHP file.
- [ ] Confirm ZIP integrity after extraction.
- [ ] Confirm route includes are present exactly once.

## WAMP / database checks
- [ ] Back up database.
- [ ] Run each package migration command.
- [ ] Confirm tables: `instructor_profiles`, `course_certificates`, `referral_codes`, `referrals`.
- [ ] Confirm no existing user/course/profile tables were dropped or recreated.

## Functional checks
- [ ] Authenticated learner can submit an instructor application.
- [ ] Admin can review only after admin permission middleware is attached.
- [ ] Learner can view only their own certificate.
- [ ] Public verification shows valid/invalid status without exposing private user data.
- [ ] Referral code is stable per user.
- [ ] Self-referral and duplicate referred-user association are rejected.
- [ ] Qualification is invoked only from verified backend completion logic.
- [ ] Existing Package 09 points ledger receives rewards only after its actual service is integrated.

Actual WAMP/MySQL/browser execution has not been performed by the package generator.
