# Package 13 – Advertising & Ad Management

Includes placement/campaign/creative records, a basic admin entry screen, active creative selection service, impression/click tracking and sponsored labelling.

Install the migration and route include from the shared integration notes. Protect `/admin/advertising` with your existing administrator permission middleware before deployment; routes are intentionally not tied to a guessed role alias.

This is a first-party/direct-sponsorship ad manager. It is **not** Google AdSense integration and does not guarantee Google AdSense approval. For AdSense, use the official ad code and publisher account, publish original useful content, add privacy/cookie disclosures as legally required, and comply with Google's current policies. Never click your own ads or incentivize invalid clicks.

Ad impression tracking requires a frontend integration to call the impression endpoint. The included ad service can select creatives by placement code; add a Blade component/partial in your layout to render selected ads and call tracking after the ad is visible. Avoid loading ads on sensitive pages or placing them where they can be mistaken for navigation.
