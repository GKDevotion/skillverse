@extends('layouts.app')
@section('content')
<div class="container py-4"><a href="{{route('curriculum-builder.index')}}">← My curriculum drafts</a><h1 class="h3 mt-2">{{$draft->title}}</h1><p class="text-muted">{{$draft->summary}}</p>
@if(session('success'))<div class="alert alert-success">{{session('success')}}</div>@endif
@if($draft->status==='draft')
<div class="card border-0 shadow-sm mb-3"><div class="card-body"><h2 class="h5">Add section</h2><form method="POST" action="{{route('curriculum-builder.sections.store',$draft)}}">@csrf<div class="input-group"><input class="form-control" name="title" maxlength="180" placeholder="Section title" required><button class="btn btn-outline-primary">Add section</button></div></form></div></div>
@endif
@foreach($draft->sections as $section)<div class="card border-0 shadow-sm mb-3"><div class="card-body"><h2 class="h5">{{$section->title}}</h2>
@foreach($section->lessons as $lesson)<div class="border-top py-2"><strong>{{$lesson->title}}</strong><div class="small text-muted">{{ucfirst(str_replace('_',' ',$lesson->content_type))}} · {{$lesson->duration_minutes}} min</div><p class="mb-0">{{$lesson->summary}}</p></div>@endforeach
@if($draft->status==='draft')<form method="POST" action="{{route('curriculum-builder.lessons.store',[$draft,$section])}}" class="border-top pt-3 mt-2">@csrf
<div class="row g-2"><div class="col-md-4"><input class="form-control" name="title" placeholder="Lesson title" required></div><div class="col-md-3"><select class="form-select" name="content_type"><option value="text">Text</option><option value="video_url">Video URL</option><option value="external_link">External link</option></select></div><div class="col-md-2"><input class="form-control" type="number" name="duration_minutes" min="1" max="600" value="5" required></div><div class="col-md-3"><input class="form-control" name="summary" placeholder="Short summary"></div><div class="col-12"><textarea class="form-control" name="content" rows="2" placeholder="Lesson text or URL"></textarea></div><div class="col-12"><button class="btn btn-sm btn-outline-primary">Add lesson</button></div></div></form>@endif
</div></div>@endforeach
@if($draft->status==='draft')<form method="POST" action="{{route('curriculum-builder.submit',$draft)}}" onsubmit="return confirm('Submit this curriculum for review?')">@csrf<button class="btn btn-primary">Submit for review</button></form>@else<div class="alert alert-info">Current status: {{ucfirst($draft->status)}}. Admin feedback: {{$draft->admin_feedback ?: 'Not reviewed yet.'}}</div>@endif
</div>
@endsection
