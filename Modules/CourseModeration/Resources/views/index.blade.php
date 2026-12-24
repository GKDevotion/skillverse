@extends('layouts.app')
@section('content')
<div class="container py-4"><h1 class="h3">Curriculum Review Queue</h1><p class="text-muted">Review instructor-submitted curriculum drafts.</p>
@if(session('success'))<div class="alert alert-success">{{session('success')}}</div>@endif
@forelse($drafts as $draft)<div class="card border-0 shadow-sm mb-3"><div class="card-body"><div class="d-flex justify-content-between"><h2 class="h5">{{$draft->title}}</h2><span class="badge text-bg-warning">{{str($draft->status)->replace('_',' ')->title()}}</span></div><p>{{$draft->summary}}</p><small class="text-muted">Instructor ID: {{$draft->instructor_id}} · Submitted: {{$draft->submitted_at}}</small>
<form method="POST" action="{{route('admin.curriculum-review.review',$draft->id)}}" class="mt-3">@csrf @method('PATCH')
<textarea class="form-control mb-2" name="admin_feedback" rows="2" maxlength="5000" placeholder="Feedback for instructor">{{$draft->admin_feedback}}</textarea>
<div class="d-flex gap-2"><button class="btn btn-success btn-sm" name="decision" value="approved">Approve draft</button><button class="btn btn-outline-primary btn-sm" name="decision" value="changes_requested">Request changes</button><button class="btn btn-outline-danger btn-sm" name="decision" value="rejected">Reject</button></div></form></div></div>
@empty<div class="alert alert-light border">No curriculum drafts are waiting for review.</div>@endforelse
{{$drafts->links()}}</div>
@endsection
