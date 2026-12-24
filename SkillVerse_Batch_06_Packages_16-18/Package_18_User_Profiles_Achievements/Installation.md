# Package 18 – User Profiles & Achievements

Adds optional public profile fields and a private profile editor. It deliberately does not expose learning history, email, points or badge data. The public route uses the existing `users.name` value as the profile URL identifier; if usernames are not unique or editable in your app, introduce a dedicated unique public username column before production.

This package does not implement new badge-awarding logic; use the existing Gamification module for badge records and build a privacy-controlled badge section in a later enhancement.
