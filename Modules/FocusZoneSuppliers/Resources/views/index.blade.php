@extends('layouts.app')
@section('content')
<div class="container py-4"><h2>Focus Zone Suppliers</h2><p class="text-muted">Keep your own directory of suppliers for workspace and study supplies.</p>
@if(session('success'))<div class="alert alert-success">{{session('success')}}</div>@endif
<div class="card mb-4"><div class="card-body"><h5>Add supplier</h5><form method="POST" action="{{route('focus-zone-suppliers.store')}}">@csrf
<div class="row g-2"><div class="col-md-4"><input class="form-control" name="supplier_name" placeholder="Supplier name" maxlength="150" required></div>
<div class="col-md-3"><input class="form-control" name="contact_name" placeholder="Contact person"></div><div class="col-md-2"><input class="form-control" type="email" name="email" placeholder="Email"></div>
<div class="col-md-3"><input class="form-control" name="phone" placeholder="Phone"></div><div class="col-md-6"><input class="form-control" type="url" name="website" placeholder="https://website.example"></div>
<div class="col-md-6"><input class="form-control" name="notes" placeholder="Notes"></div><div class="col-12"><button class="btn btn-primary">Save supplier</button></div></div></form></div></div>
<div class="row g-3">@forelse($suppliers as $s)<div class="col-lg-6"><div class="card h-100"><div class="card-body">
<div class="d-flex justify-content-between"><h5>{{$s->supplier_name}}</h5><span class="badge {{$s->is_active?'bg-success':'bg-secondary'}}">{{$s->is_active?'Active':'Inactive'}}</span></div>
<div class="small text-muted">{{$s->contact_name}} · {{$s->email}} · {{$s->phone}}</div>@if($s->website)<a href="{{$s->website}}" target="_blank" rel="noopener noreferrer">{{$s->website}}</a>@endif
@if($s->notes)<p class="mt-2 mb-2">{{$s->notes}}</p>@endif
<form class="d-inline" method="POST" action="{{route('focus-zone-suppliers.toggle',$s)}}">@csrf @method('PATCH')<button class="btn btn-sm btn-outline-secondary">{{$s->is_active?'Deactivate':'Activate'}}</button></form>
<form class="d-inline" method="POST" action="{{route('focus-zone-suppliers.destroy',$s)}}" onsubmit="return confirm('Delete this supplier?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form>
</div></div></div>@empty<div class="col-12"><div class="alert alert-light">No suppliers saved.</div></div>@endforelse</div>{{ $suppliers->links() }}</div>
@endsection
