Package 79 – Content helpfulness and issue feedback

Add to article/course/resource/event detail Blade pages:
@include('contentfeedback::partials.feedback', ['type' => 'article', 'id' => $article->id])

Allowed types: article, course, resource, event.
Votes require a signed-in user. Issue comments may be submitted by guests and are rate-limited.
The partial expects a CSRF meta tag in the shared page head:
<meta name="csrf-token" content="{{ csrf_token() }}">

Content IDs are stored as polymorphic references; this package does not validate that a referenced
record exists in another module. Use only from trusted content detail pages.
