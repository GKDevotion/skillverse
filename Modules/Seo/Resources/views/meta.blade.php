@php($seo = $seo ?? null)
@if($seo)
<title>{{ $seo->meta_title ?: config('app.name') }}</title>
@if($seo->meta_description)<meta name="description" content="{{ $seo->meta_description }}">@endif
@if($seo->canonical_url)<link rel="canonical" href="{{ $seo->canonical_url }}">@endif
<meta name="robots" content="{{ $seo->robots }}">
@endif
