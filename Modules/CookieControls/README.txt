Package 75 – Reopen cookie preferences

Include this partial in the public site's footer:
@include('cookiecontrols::partials.reopen-consent')

The Batch 23 cookie banner partial must also be included in the same page before </body>.
If module view namespaces are unavailable, copy this partial to resources/views/partials and
include it using that view path.
