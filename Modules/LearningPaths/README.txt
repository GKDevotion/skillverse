PACKAGE 26 — LEARNING PATHS
Public routes: /learning-paths and /learning-paths/{slug}
Authenticated action: POST /learning-paths/{learningPath}/start
This package stores course IDs without a courses-table foreign key because the earlier course schema must not be assumed.
Learning path authoring/admin CRUD is intentionally not included in this batch. Create paths and ordered course items through a trusted admin workflow after checking the installed course table.
