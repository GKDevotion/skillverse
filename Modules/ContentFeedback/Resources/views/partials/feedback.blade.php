@props(['type', 'id'])

<div class="card card-body my-4" data-sv-content-feedback>
    <strong>Was this {{ $type }} helpful?</strong>
    <div class="d-flex gap-2 mt-2">
        <button type="button" class="btn btn-outline-success btn-sm" data-helpful="1">Yes</button>
        <button type="button" class="btn btn-outline-secondary btn-sm" data-helpful="0">Not really</button>
    </div>
    <div class="small text-muted mt-2" data-feedback-message>Sign in to record a helpfulness vote.</div>
    <form method="POST" action="{{ route('content-feedback.comment') }}" class="mt-3">
        @csrf
        <input type="hidden" name="content_type" value="{{ $type }}">
        <input type="hidden" name="content_id" value="{{ $id }}">
        <label class="form-label" for="sv-feedback-reason-{{ $type }}-{{ $id }}">Report a content issue (optional)</label>
        <select class="form-select form-select-sm mb-2" id="sv-feedback-reason-{{ $type }}-{{ $id }}" name="reason">
            <option value="outdated">Outdated information</option>
            <option value="incorrect">Incorrect information</option>
            <option value="unclear">Unclear explanation</option>
            <option value="technical_issue">Technical issue</option>
            <option value="other">Other</option>
        </select>
        <textarea class="form-control form-control-sm mb-2" name="comment" rows="2" maxlength="1500" placeholder="Add details (optional)"></textarea>
        <button class="btn btn-outline-primary btn-sm">Send feedback</button>
    </form>
</div>

<script>
(function () {
    const card = document.currentScript.previousElementSibling;
    if (!card || !card.matches('[data-sv-content-feedback]')) return;
    const message = card.querySelector('[data-feedback-message]');
    card.querySelectorAll('[data-helpful]').forEach(function (button) {
        button.addEventListener('click', async function () {
            const token = document.querySelector('meta[name="csrf-token"]')?.content;
            if (!token) {
                message.textContent = 'Please sign in and ensure the page includes a CSRF meta tag.';
                return;
            }
            button.disabled = true;
            try {
                const response = await fetch(@json(route('content-feedback.vote')), {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': token},
                    body: JSON.stringify({
                        content_type: @json($type),
                        content_id: @json((int) $id),
                        was_helpful: button.dataset.helpful === '1'
                    })
                });
                const result = await response.json();
                message.textContent = result.message || 'Feedback could not be saved.';
            } catch (_) {
                message.textContent = 'Unable to submit feedback. Please try again.';
            } finally {
                button.disabled = false;
            }
        });
    });
})();
</script>
