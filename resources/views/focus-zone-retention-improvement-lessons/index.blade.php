@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h1 class="h3 mb-1">Improvement Lessons Learned</h1>
    <p class="text-muted">Capture useful learning from completed work, challenges and successful practices.</p>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <div class="card mb-4"><div class="card-body">
        <form method="POST" action="{{ route('focus-zone.retention.improvement-lessons.store') }}">@csrf
            <div class="row g-3">
                <div class="col-md-4"><label class="form-label">Lesson title</label><input class="form-control" name="lesson_title" maxlength="180" required></div>
                <div class="col-md-3"><label class="form-label">Related action plan</label><select class="form-select" name="action_plan_id"><option value="">Not linked</option>@foreach($plans as $plan)<option value="{{ $plan->id }}">{{ $plan->title }}</option>@endforeach</select></div>
                <div class="col-md-3"><label class="form-label">Lesson type</label><select class="form-select" name="lesson_type"><option value="learning">Learning</option><option value="success">Success</option><option value="challenge">Challenge</option><option value="practice">Good practice</option></select></div>
                <div class="col-md-2"><label class="form-label">Visibility</label><select class="form-select" name="visibility"><option value="private">Private</option><option value="account">Account</option></select></div>
                <div class="col-md-6"><label class="form-label">Context</label><textarea class="form-control" name="context" rows="2"></textarea></div>
                <div class="col-md-6"><label class="form-label">Lesson learned</label><textarea class="form-control" name="lesson_learned" rows="2" required></textarea></div>
                <div class="col-md-12"><label class="form-label">Recommended practice</label><textarea class="form-control" name="recommended_practice" rows="2"></textarea></div>
            </div><button class="btn btn-primary mt-3">Save lesson</button>
        </form>
    </div></div>
    <div class="card"><div class="table-responsive"><table class="table table-hover mb-0">
        <thead><tr><th>Lesson</th><th>Type</th><th>Visibility</th><th>Recommended practice</th><th></th></tr></thead><tbody>
        @forelse($rows as $row)<tr><td><strong>{{ $row->lesson_title }}</strong><div class="small text-muted">{{ \Illuminate\Support\Str::limit($row->lesson_learned, 100) }}</div></td><td>{{ ucfirst($row->lesson_type) }}</td><td>{{ ucfirst($row->visibility) }}</td><td>{{ \Illuminate\Support\Str::limit($row->recommended_practice, 90) }}</td><td><form method="POST" action="{{ route('focus-zone.retention.improvement-lessons.destroy', $row->id) }}" onsubmit="return confirm('Delete this lesson?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
        @empty<tr><td colspan="5" class="text-center text-muted py-4">No lessons learned recorded.</td></tr>@endforelse
        </tbody></table></div><div class="card-body">{{ $rows->links() }}</div></div>
</div>
@endsection
