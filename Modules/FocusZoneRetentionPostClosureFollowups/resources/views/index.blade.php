@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h3">Post-Closure Follow-ups</h1>
    <p class="text-muted">Schedule and track checks after a retention milestone has been closed.</p>
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if($errors->any()) <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div> @endif

    <div class="card shadow-sm mb-4"><div class="card-body">
        <h2 class="h5">Create follow-up</h2>
        <form method="POST" action="{{ route('focus-zone-retention-post-closure-followups.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Title</label><input class="form-control" name="title" maxlength="180" required></div>
                <div class="col-md-3"><label class="form-label">Milestone ID (optional)</label><input class="form-control" type="number" min="1" name="milestone_id"></div>
                <div class="col-md-3"><label class="form-label">Due date</label><input class="form-control" type="date" name="due_date"></div>
                <div class="col-md-3"><label class="form-label">Priority</label><select class="form-select" name="priority">@foreach(['low','normal','high','urgent'] as $v)<option value="{{ $v }}">{{ ucfirst($v) }}</option>@endforeach</select></div>
                <div class="col-md-3"><label class="form-label">Status</label><select class="form-select" name="status">@foreach(['open','in_progress','completed','cancelled'] as $v)<option value="{{ $v }}">{{ ucfirst(str_replace('_',' ',$v)) }}</option>@endforeach</select></div>
                <div class="col-12"><label class="form-label">Purpose</label><textarea class="form-control" name="purpose" rows="2"></textarea></div>
                <div class="col-12"><label class="form-label">Outcome note</label><textarea class="form-control" name="outcome_note" rows="2"></textarea></div>
                <div class="col-12"><button class="btn btn-primary">Save follow-up</button></div>
            </div>
        </form>
    </div></div>

    <div class="card shadow-sm"><div class="card-body">
        <div class="table-responsive"><table class="table table-striped align-middle">
            <thead><tr><th>Title</th><th>Due</th><th>Priority</th><th>Status</th><th>Outcome</th><th>Delete</th></tr></thead>
            <tbody>
            @forelse($items as $item)
                <tr><td>{{ $item->title }}<div class="small text-muted">{{ $item->purpose }}</div></td>
                    <td>{{ optional($item->due_date)->format('d M Y') ?: '—' }}</td><td>{{ ucfirst($item->priority) }}</td>
                    <td>{{ ucfirst(str_replace('_',' ',$item->status)) }}</td><td>{{ \Illuminate\Support\Str::limit($item->outcome_note, 80) }}</td>
                    <td><form method="POST" action="{{ route('focus-zone-retention-post-closure-followups.destroy', $item) }}" onsubmit="return confirm('Delete this follow-up?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td>
                </tr>
            @empty <tr><td colspan="6" class="text-muted">No follow-ups recorded.</td></tr> @endforelse
            </tbody>
        </table></div>
        {{ $items->links() }}
    </div></div>
</div>
@endsection
