@extends('layouts.app')
@section('content')
<div class="container py-4"><h1 class="h4">Credit Note Documents · {{ $creditNote->credit_note_number }}</h1>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
<div class="card mb-3"><div class="card-body"><form method="POST" enctype="multipart/form-data" action="{{ route('focus-zone-credit-note-attachments.store',$creditNote) }}">@csrf
<label class="form-label">Upload PDF, JPG or PNG (maximum 10 MB)</label><div class="input-group"><input type="file" name="document" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required><button class="btn btn-primary">Upload privately</button></div></form></div></div>
<div class="card"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>File</th><th>Type</th><th>Size</th><th>Added</th><th></th></tr></thead><tbody>
@forelse($attachments as $attachment)<tr><td>{{ $attachment->original_name }}</td><td>{{ $attachment->mime_type }}</td><td>{{ number_format($attachment->file_size/1024,1) }} KB</td><td>{{ $attachment->created_at?->format('d M Y H:i') }}</td><td class="text-nowrap"><a class="btn btn-sm btn-outline-primary" href="{{ route('focus-zone-credit-note-attachments.download',[$creditNote,$attachment]) }}">Download</a> <form class="d-inline" method="POST" action="{{ route('focus-zone-credit-note-attachments.destroy',[$creditNote,$attachment]) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this document?')">Delete</button></form></td></tr>
@empty<tr><td colspan="5" class="text-center text-muted py-4">No documents uploaded.</td></tr>@endforelse
</tbody></table></div></div></div>
@endsection
