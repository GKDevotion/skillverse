@csrf

<div class="mb-3">
    <label class="form-label">Title</label>
    <input
        type="text"
        name="title"
        class="form-control"
        maxlength="180"
        required
        value="{{ old('title', $record->title ?? '') }}"
    >
    @error('title')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Reference code</label>
        <input
            type="text"
            name="reference_code"
            class="form-control"
            maxlength="80"
            value="{{ old('reference_code', $record->reference_code ?? '') }}"
        >
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-select" required>
            @foreach(['pending' => 'Pending', 'in_progress' => 'In progress', 'completed' => 'Completed', 'on_hold' => 'On hold'] as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $record->status ?? 'pending') === $value)>
                    {{ $label }}
                </option>
            @endforeach
        </select>
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Due date</label>
    <input
        type="date"
        name="due_date"
        class="form-control"
        value="{{ old('due_date', isset($record) && $record->due_date ? $record->due_date->format('Y-m-d') : '') }}"
    >
</div>

<div class="mb-3">
    <label class="form-label">Notes</label>
    <textarea name="notes" rows="4" maxlength="5000" class="form-control">{{ old('notes', $record->notes ?? '') }}</textarea>
</div>

<button type="submit" class="btn btn-primary">Save</button>
<a href="{{ route('sv.p518.index') }}" class="btn btn-outline-secondary">Cancel</a>
