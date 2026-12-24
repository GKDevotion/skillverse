@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h1 class="h3 mb-3">Course Review Moderation</h1>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <div class="btn-group mb-3">@foreach(['pending'=>'Pending','approved'=>'Approved','rejected'=>'Rejected','all'=>'All'] as $key=>$label)
        <a class="btn btn-sm {{ $status===$key?'btn-primary':'btn-outline-primary' }}" href="{{ route('admin.course-reviews.index',['status'=>$key]) }}">{{ $label }}</a>
    @endforeach</div>
    @forelse($reviews as $review)
        <div class="card mb-3"><div class="card-body">
            <div class="d-flex justify-content-between"><strong>{{ $review->title ?: 'Course #'.$review->course_id }}</strong><span class="badge bg-secondary">{{ ucfirst($review->status) }}</span></div>
            <small class="text-muted">{{ $review->user->name ?? 'User' }} · Course #{{ $review->course_id }} · {{ $review->rating }}/5</small>
            <p class="mt-2">{{ $review->review }}</p>
            <form method="POST" action="{{ route('admin.course-reviews.update',$review) }}" class="d-flex gap-2">@csrf @method('PATCH')
                <select class="form-select" name="status" style="max-width:200px">@foreach(['pending','approved','rejected'] as $s)<option value="{{ $s }}" @selected($review->status===$s)>{{ ucfirst($s) }}</option>@endforeach</select>
                <button class="btn btn-primary btn-sm">Save</button>
            </form>
        </div></div>
    @empty<div class="alert alert-light border">No reviews in this queue.</div>@endforelse
    {{ $reviews->links() }}
</div>
@endsection
