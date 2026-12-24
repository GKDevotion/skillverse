PACKAGE 25 — BOOKMARKS & SAVED LEARNING
Adds authenticated saved-item storage for courses, articles, challenges and events.
Routes: GET/POST /my-saved-items; DELETE /my-saved-items/{savedItem}
Route names: bookmarks.index, bookmarks.store, bookmarks.destroy
The module stores target type and ID without foreign keys because the target tables belong to separate modules.
The index intentionally displays stored labels and IDs; it does not guess target URLs or query unverified schemas.
