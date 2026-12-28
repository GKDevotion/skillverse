@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h3 mb-1">Governance Risk Register</h1>
    <p class="text-muted">Identify risks, assess exposure and record mitigation plans.</p>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <form method="POST" action="{{ route('focus-zone-retention-governance-risks.store') }}" class="card card-body mb-4">
        @csrf
        <div class="row g-3">
            <div class="col-md-8"><label class="form-label">Risk title</label><input name="title" class="form-control" required maxlength="180" value="{{ old('title') }}"></div>
            <div class="col-md-4"><label class="form-label">Reference</label><input name="risk_reference" class="form-control" maxlength="40" value="{{ old('risk_reference') }}"></div>
            <div class="col-12"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="2">{{ old('description') }}</textarea></div>
            @foreach(['likelihood'=>['rare','unlikely','possible','likely','almost_certain'],'impact'=>['minor','moderate','major','severe'],'risk_level'=>['low','medium','high','critical'],'status'=>['identified','mitigating','accepted','closed']] as $field=>$values)
            <div class="col-md-3"><label class="form-label">{{ ucfirst(str_replace('_',' ',$field)) }}</label><select name="{{ $field }}" class="form-select">@foreach($values as $value)<option value="{{ $value }}" @selected(old($field, $field==='likelihood'?'possible':($field==='impact'?'moderate':($field==='risk_level'?'medium':'identified')))===$value)>{{ str_replace('_',' ',ucfirst($value)) }}</option>@endforeach</select></div>
            @endforeach
            <div class="col-md-8"><label class="form-label">Mitigation plan</label><textarea name="mitigation_plan" class="form-control" rows="2">{{ old('mitigation_plan') }}</textarea></div>
            <div class="col-md-4"><label class="form-label">Review date</label><input type="date" name="review_date" class="form-control" value="{{ old('review_date') }}"></div>
        </div>
        <button class="btn btn-primary mt-3 align-self-start">Add risk</button>
    </form>
    <div class="card"><div class="table-responsive"><table class="table table-hover mb-0">
        <thead><tr><th>Risk</th><th>Likelihood</th><th>Impact</th><th>Level</th><th>Status</th><th>Review</th></tr></thead>
        <tbody>
        @forelse($items as $item)
        <tr><td>{{ $item->title }}<div class="small text-muted">{{ $item->risk_reference }}</div></td><td>{{ str_replace('_',' ',ucfirst($item->likelihood)) }}</td><td>{{ ucfirst($item->impact) }}</td><td>{{ ucfirst($item->risk_level) }}</td><td>{{ ucfirst($item->status) }}</td><td>{{ optional($item->review_date)->format('d M Y') }}</td></tr>
        @empty<tr><td colspan="6" class="text-center text-muted py-4">No risks recorded.</td></tr>@endforelse
        </tbody>
    </table></div></div>
    <div class="mt-3">{{ $items->links() }}</div>
</div>
@endsection
