PACKAGE 31 — COURSE REVIEWS & RATINGS
Public approved reviews: /courses/{courseId}/reviews
Authenticated submission: POST /courses/{courseId}/reviews
Admin moderation: /admin/course-reviews
Course IDs are references without a courses-table FK. This avoids assuming the exact course schema. The submission does not verify enrolment; is_verified_enrolment remains false. Add a verified enrolment check against your actual Learning module before advertising a review as verified. Admin routes need administrator permission middleware.
