@once
<meta name="csrf-token" content="{{ csrf_token() }}">
<script>
(function () {
    const endpoint = @json(route('content-views.store'));
    const type = @json($type ?? 'article');
    const contentId = Number(@json($id ?? 0));
    if (!contentId || !['article','course','resource','event','challenge'].includes(type)) return;
    const key = 'sv-view-' + type + '-' + contentId;
    try { if (sessionStorage.getItem(key)) return; } catch (e) {}
    fetch(endpoint, {
        method: 'POST', credentials: 'same-origin',
        headers: {'Content-Type':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]')?.content || '', 'Accept':'application/json'},
        body: JSON.stringify({type: type, content_id: contentId})
    }).then(function (r) { if (r.ok) { try { sessionStorage.setItem(key, '1'); } catch (e) {} } }).catch(function () {});
})();
</script>
@endonce
