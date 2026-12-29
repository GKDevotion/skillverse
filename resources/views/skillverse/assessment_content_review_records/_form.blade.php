<div class="mb-3">
    <label class="form-label" for="title">Title <span class="text-danger">*</span></label>
    <input class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $record->title ?? '') }}" maxlength="180" required>
    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label" for="reference_code">Reference code</label>
        <input class="form-control" id="reference_code" name="reference_code" value="{{ old('reference_code', $record->reference_code ?? '') }}" maxlength="80">
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label" for="status">Status</label>
        <select class="form-select" id="status" name="status" required>
            @foreach(['open' => 'Open', 'in_review' => 'In review', 'approved' => 'Approved', 'rejected' => 'Rejected', 'completed' => 'Completed', 'on_hold' => 'On hold'] as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $record->status ?? 'open') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
</div>
<div class="mb-3">
    <label class="form-label" for="due_date">Due date</label>
    <input type="date" class="form-control" id="due_date" name="due_date" value="{{ old('due_date', isset($record) && $record->due_date ? $record->due_date->format('Y-m-d') : '') }}">
</div>
<div class="mb-3">
    <label class="form-label" for="notes">Notes</label>
    <textarea class="form-control" id="notes" name="notes" rows="4" maxlength="10000">{{ old('notes', $record->notes ?? '') }}</textarea>
</div>
