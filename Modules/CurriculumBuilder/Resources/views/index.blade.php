@extends('layouts.app')
@section('content')
<div class="container py-4"><h1 class="h3">Curriculum Builder</h1><p class="text-muted">Prepare course outlines and submit them for review.</p>
@if(session('success'))<div class="alert alert-success">{{session('success')}}</div>@endif
<div class="card border-0 shadow-sm mb-4"><div class="card-body"><form method="POST" action="{{route('curriculum-builder.store')}}">@csrf
<div class="row g-2"><div class="col-md-5"><input class="form-control" name="title" placeholder="Course title" maxlength="180" required></div><div class="col-md-4"><input class="form-control" name="summary" placeholder="Short course summary"></div><div class="col-md-2"><select class="form-select" name="level"><option value="beginner">Beginner</option><option value="intermediate">Intermediate</option><option value="advanced">Advanced</option><option value="all_levels">All levels</option></select></div><div class="col-md-1"><button class="btn btn-primary">Create</button></div></div></form></div></div>
<div class="list-group">@forelse($drafts as $draft)<a class="list-group-item list-group-item-action" href="{{route('curriculum-builder.show',$draft)}}"><strong>{{$draft->title}}</strong><span class="badge text-bg-secondary float-end">{{ucfirst($draft->status)}}</span><div class="small text-muted">{{$draft->sections->count()}} sections · {{$draft->created_at->diffForHumans()}}</div></a>@empty<div class="list-group-item">No curriculum drafts yet.</div>@endforelse</div><div class="mt-3">{{$drafts->links()}}</div></div>
@endsection
