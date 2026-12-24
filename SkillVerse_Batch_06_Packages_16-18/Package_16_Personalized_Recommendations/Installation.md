# Package 16 – Personalized Recommendations

Provides a simple interest-based course recommendation service and a learner preference toggle. It uses Category Engine's `user_interests` table and assumes published courses have `category_id`, `status`, `title`, `slug`, `summary` and `created_at`. Check your actual Package 05 course schema before enabling it; adjust the query if your column names differ.

This is transparent category matching, not an AI model. The impression table is provided for future measurement; the current view does not automatically record impressions.
