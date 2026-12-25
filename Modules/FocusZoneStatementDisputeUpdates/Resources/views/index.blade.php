@extends('layouts.app')
@section('content')
<div class="container py-4"><a href="{{ route('focus-zone-statement-disputes.show',$case) }}">← {{ $case->case_number }}</a><h1 class="h4 mt-3">Case Communication & Updates</h1>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<form method="POST" action="{{ route('focus-zone-statement-disputes.updates.store',$case) }}" class="card card-body mb-4">@csrf
<label class="form-label">Update type</label><select name="update_type" class="form-select mb-3">@foreach(['call','email','meeting','supplier_reply','internal_note','other'] as $v)<option value="{{ $v }}">{{ ucfirst(str_replace('_',' ',$v)) }}</option>@endforeach</select>
<label class="form-label">Details</label><textarea name="message" class="form-control mb-3" rows="3" maxlength="5000" required></textarea>
<label class="form-label">When did it happen? (optional)</label><input type="datetime-local" name="occurred_at" class="form-control mb-3"><button class="btn btn-primary">Add update</button></form>
<div class="list-group">@forelse($updates as $update)<div class="list-group-item"><div class="d-flex justify-content-between"><strong>{{ ucfirst(str_replace('_',' ',$update->update_type)) }}</strong><small class="text-muted">{{ ($update->occurred_at ?: $update->created_at)?->format('d M Y, H:i') }}</small></div><p class="mb-0 mt-2" style="white-space:pre-wrap">{{ $update->message }}</p></div>@empty<div class="list-group-item text-muted">No updates recorded.</div>@endforelse</div><div class="mt-3">{{ $updates->links() }}</div></div>
@endsection
