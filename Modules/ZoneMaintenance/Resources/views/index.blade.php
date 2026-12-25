@extends('layouts.app')
@section('content')
<div class="container py-4"><h2>Focus Zone Maintenance</h2><p class="text-muted">Keep work and study environments organised with recurring tasks.</p>
@if(session('success'))<div class="alert alert-success">{{session('success')}}</div>@endif
<div class="card mb-4"><div class="card-body"><h5>Add maintenance task</h5>
<form method="POST" action="{{route('zone-maintenance.store')}}">@csrf<div class="row g-2">
<div class="col-md-3"><input class="form-control" name="title" maxlength="150" placeholder="Clean desk surface" required></div>
<div class="col-md-2"><select class="form-select" name="focus_zone_id"><option value="">General</option>@foreach($zones as $z)<option value="{{$z->id}}">{{$z->name}}</option>@endforeach</select></div>
<div class="col-md-2"><select class="form-select" name="maintenance_type">@foreach(['cleaning','organisation','device','comfort','supplies','other'] as $v)<option value="{{$v}}">{{ucfirst($v)}}</option>@endforeach</select></div>
<div class="col-md-2"><select class="form-select" name="frequency">@foreach(['daily','weekly','monthly','quarterly','as_needed'] as $v)<option value="{{$v}}">{{ucfirst(str_replace('_',' ',$v))}}</option>@endforeach</select></div>
<div class="col-md-2"><input class="form-control" type="date" name="next_due_on"></div><div class="col-md-1"><button class="btn btn-primary">Add</button></div></div></form></div></div>
<div class="row g-3">@forelse($tasks as $task)<div class="col-lg-6"><div class="card h-100"><div class="card-body">
<div class="d-flex justify-content-between"><div><h5>{{$task->title}}</h5><small class="text-muted">{{$task->zone?->name ?? 'General'}} · {{ucfirst($task->maintenance_type)}} · {{ucfirst($task->frequency)}}</small><p class="small mb-1">Next due: {{$task->next_due_on?->format('d M Y') ?? 'Not scheduled'}}</p></div><span class="badge {{$task->is_active?'bg-success':'bg-secondary'}}">{{$task->is_active?'Active':'Paused'}}</span></div>
@if($task->is_active)<form method="POST" action="{{route('zone-maintenance.complete',$task)}}" class="row g-2 mt-2">@csrf
<div class="col-md-4"><input class="form-control form-control-sm" type="date" name="completed_on" value="{{now()->toDateString()}}" max="{{now()->toDateString()}}" required></div>
<div class="col-md-3"><input class="form-control form-control-sm" type="number" name="duration_minutes" min="0" max="1440" value="5" required></div>
<div class="col-md-5"><input class="form-control form-control-sm" name="notes" placeholder="Optional note"></div><div class="col-12"><button class="btn btn-sm btn-primary">Record completion</button></div></form>@endif
<div class="mt-2"><form class="d-inline" method="POST" action="{{route('zone-maintenance.toggle',$task)}}">@csrf @method('PATCH')<button class="btn btn-sm btn-outline-secondary">{{$task->is_active?'Pause':'Activate'}}</button></form>
<form class="d-inline" method="POST" action="{{route('zone-maintenance.destroy',$task)}}" onsubmit="return confirm('Delete task and history?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></div>
</div></div></div>@empty<div class="col-12"><div class="alert alert-light">No maintenance tasks yet.</div></div>@endforelse</div></div>
@endsection
