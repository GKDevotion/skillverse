@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h3 mb-1">Governance Controls</h1>
    <p class="text-muted">Maintain preventive, detective and corrective control records.</p>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <form method="POST" action="{{ route('focus-zone-retention-governance-controls.store') }}" class="card card-body mb-4">
        @csrf
        <div class="row g-3">
            <div class="col-md-8"><label class="form-label">Control name</label><input name="control_name" class="form-control" required maxlength="180"></div>
            <div class="col-md-4"><label class="form-label">Reference</label><input name="control_reference" class="form-control" maxlength="40"></div>
            <div class="col-12"><label class="form-label">Description</label><textarea name="control_description" class="form-control" rows="2"></textarea></div>
            @foreach(['control_type'=>['preventive','detective','corrective','directive'],'implementation_status'=>['planned','implemented','under_review','retired'],'effectiveness'=>['not_assessed','effective','partially_effective','ineffective']] as $field=>$values)
            <div class="col-md-4"><label class="form-label">{{ ucfirst(str_replace('_',' ',$field)) }}</label><select name="{{ $field }}" class="form-select">@foreach($values as $value)<option value="{{ $value }}">{{ str_replace('_',' ',ucfirst($value)) }}</option>@endforeach</select></div>
            @endforeach
            <div class="col-md-6"><label class="form-label">Last tested</label><input type="date" name="last_tested_on" class="form-control"></div>
            <div class="col-md-6"><label class="form-label">Next test due</label><input type="date" name="next_test_due" class="form-control"></div>
            <div class="col-12"><label class="form-label">Evidence notes</label><textarea name="evidence_notes" class="form-control" rows="2"></textarea></div>
        </div>
        <button class="btn btn-primary mt-3 align-self-start">Save control</button>
    </form>
    <div class="card"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Control</th><th>Type</th><th>Implementation</th><th>Effectiveness</th><th>Next test</th></tr></thead><tbody>
    @forelse($items as $item)<tr><td>{{ $item->control_name }}</td><td>{{ ucfirst($item->control_type) }}</td><td>{{ str_replace('_',' ',ucfirst($item->implementation_status)) }}</td><td>{{ str_replace('_',' ',ucfirst($item->effectiveness)) }}</td><td>{{ optional($item->next_test_due)->format('d M Y') }}</td></tr>
    @empty<tr><td colspan="5" class="text-center text-muted py-4">No controls recorded.</td></tr>@endforelse
    </tbody></table></div></div><div class="mt-3">{{ $items->links() }}</div>
</div>
@endsection
