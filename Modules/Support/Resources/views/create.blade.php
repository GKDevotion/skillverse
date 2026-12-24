@extends('layouts.app')
@section('content')
<div class="container py-5" style="max-width:760px">
    <h1 class="h3">How can we help?</h1><p class="text-muted">Send our support team a message. Please do not include passwords or payment-card details.</p>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <form method="POST" action="{{ route('support.store') }}" class="card card-body">@csrf
        @guest<label class="form-label">Email address</label><input class="form-control mb-3" type="email" name="guest_email" value="{{ old('guest_email') }}" required>@endguest
        <label class="form-label">Subject</label><input class="form-control mb-3" name="subject" maxlength="191" value="{{ old('subject') }}" required>
        <label class="form-label">Category</label><select class="form-select mb-3" name="category">
            @foreach(['general'=>'General','account'=>'Account','learning'=>'Learning','billing'=>'Billing','technical'=>'Technical','safety'=>'Safety'] as $key=>$label)<option value="{{ $key }}" @selected(old('category')===$key)>{{ $label }}</option>@endforeach
        </select>
        <label class="form-label">Message</label><textarea class="form-control mb-3" name="message" rows="6" minlength="20" maxlength="10000" required>{{ old('message') }}</textarea>
        <button class="btn btn-primary" type="submit">Submit Request</button>
    </form>
</div>
@endsection
