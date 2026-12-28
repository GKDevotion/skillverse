@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h3 mb-1">Closure Communications</h1>
            <p class="text-muted mb-0">Record communications related to retention milestone closure.</p>
        </div>
    </div>

    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h2 class="h5">Add communication record</h2>
            <form method="POST" action="{{ route('focus-zone-retention-closure-communications.store') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label">Subject</label><input class="form-control" name="subject" maxlength="180" required value="{{ old('subject') }}"></div>
                    <div class="col-md-6"><label class="form-label">Audience / recipient</label><input class="form-control" name="audience" maxlength="160" value="{{ old('audience') }}"></div>
                    <div class="col-md-3"><label class="form-label">Milestone ID (optional)</label><input class="form-control" type="number" min="1" name="milestone_id" value="{{ old('milestone_id') }}"></div>
                    <div class="col-md-3"><label class="form-label">Channel</label><select class="form-select" name="channel">@foreach(['email','meeting','message','announcement','other'] as $v)<option value="{{ $v }}">{{ ucfirst($v) }}</option>@endforeach</select></div>
                    <div class="col-md-3"><label class="form-label">Date</label><input class="form-control" type="date" name="communication_date" value="{{ old('communication_date') }}"></div>
                    <div class="col-md-3"><label class="form-label">Status</label><select class="form-select" name="status">@foreach(['planned','recorded','follow_up_needed','closed'] as $v)<option value="{{ $v }}">{{ ucfirst(str_replace('_',' ',$v)) }}</option>@endforeach</select></div>
                    <div class="col-12"><label class="form-label">Summary</label><textarea class="form-control" name="summary" rows="2">{{ old('summary') }}</textarea></div>
                    <div class="col-12"><label class="form-label">Follow-up note</label><textarea class="form-control" name="follow_up_note" rows="2">{{ old('follow_up_note') }}</textarea></div>
                    <div class="col-12"><button class="btn btn-primary">Save record</button></div>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm"><div class="card-body">
        <h2 class="h5">My records</h2>
        <div class="table-responsive"><table class="table table-striped align-middle">
            <thead><tr><th>Subject</th><th>Audience</th><th>Channel</th><th>Date</th><th>Status</th><th>Summary</th><th>Delete</th></tr></thead>
            <tbody>
            @forelse($items as $item)
                <tr>
                    <td>{{ $item->subject }}</td><td>{{ $item->audience ?: '—' }}</td><td>{{ ucfirst($item->channel) }}</td>
                    <td>{{ optional($item->communication_date)->format('d M Y') ?: '—' }}</td><td>{{ ucfirst(str_replace('_',' ',$item->status)) }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($item->summary, 90) }}</td>
                    <td><form method="POST" action="{{ route('focus-zone-retention-closure-communications.destroy', $item) }}" onsubmit="return confirm('Delete this record?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td>
                </tr>
            @empty <tr><td colspan="7" class="text-muted">No communication records yet.</td></tr> @endforelse
            </tbody>
        </table></div>
        {{ $items->links() }}
    </div></div>
</div>
@endsection
