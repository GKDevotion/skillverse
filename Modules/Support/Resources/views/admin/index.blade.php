@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h1 class="h3 mb-3">Support Inbox</h1>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <div class="btn-group mb-3">
        @foreach(['open'=>'Open','in_progress'=>'In Progress','resolved'=>'Resolved','closed'=>'Closed','all'=>'All'] as $key=>$label)
            <a class="btn btn-sm {{ $status===$key?'btn-primary':'btn-outline-primary' }}" href="{{ route('admin.support.index',['status'=>$key]) }}">{{ $label }}</a>
        @endforeach
    </div>
    @forelse($requests as $ticket)
        <div class="card mb-3"><div class="card-body">
            <div class="d-flex justify-content-between"><h2 class="h5">{{ $ticket->subject }}</h2><small class="text-muted">#{{ $ticket->id }} · {{ $ticket->created_at->format('d M Y H:i') }}</small></div>
            <p class="small text-muted mb-2">{{ $ticket->user->name ?? $ticket->guest_email ?? 'Unknown requester' }} · {{ ucfirst($ticket->category) }}</p>
            <p>{{ $ticket->message }}</p>
            <form method="POST" action="{{ route('admin.support.update',$ticket) }}" class="row g-2">@csrf @method('PATCH')
                <div class="col-md-3"><label class="form-label">Status</label><select class="form-select" name="status">@foreach(['open','in_progress','resolved','closed'] as $v)<option value="{{ $v }}" @selected($ticket->status===$v)>{{ ucfirst(str_replace('_',' ',$v)) }}</option>@endforeach</select></div>
                <div class="col-md-2"><label class="form-label">Priority</label><select class="form-select" name="priority">@foreach(['low','normal','high','urgent'] as $v)<option value="{{ $v }}" @selected($ticket->priority===$v)>{{ ucfirst($v) }}</option>@endforeach</select></div>
                <div class="col-md-5"><label class="form-label">Internal/public reply text</label><textarea class="form-control" name="admin_reply" rows="2">{{ $ticket->admin_reply }}</textarea></div>
                <div class="col-md-2 d-flex align-items-end"><button class="btn btn-primary w-100">Update</button></div>
            </form>
        </div></div>
    @empty<div class="alert alert-light border">No support requests in this view.</div>@endforelse
    {{ $requests->links() }}
</div>
@endsection
