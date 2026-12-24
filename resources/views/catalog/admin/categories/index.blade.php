@extends('layouts.admin')
@section('title','Manage categories')
@section('page_heading','Categories')
@section('page_description','Create and organize the learning areas available on SkillVerse.')
@section('content')
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<div class="d-flex justify-content-end mb-3"><a href="{{ route('admin.categories.create') }}" class="btn btn-sv-primary">Add category</a></div>
<div class="card border-0 shadow-sm rounded-4"><div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Category</th><th>Subcategories</th><th>Topics</th><th>Status</th><th></th></tr></thead><tbody>
@forelse($categories as $category)<tr><td><strong>{{ $category->name }}</strong><div class="small text-secondary">{{ $category->slug }}</div></td><td>{{ $category->subcategories_count }}</td><td>{{ $category->topics_count }}</td><td>{{ $category->is_active?'Active':'Inactive' }}</td><td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.categories.edit',$category) }}">Edit</a><form class="d-inline" method="POST" action="{{ route('admin.categories.destroy',$category) }}" onsubmit="return confirm('Archive this category?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Archive</button></form></td></tr>
@empty<tr><td colspan="5" class="text-center py-4 text-secondary">No categories found.</td></tr>@endforelse
</tbody></table></div></div><div class="mt-3">{{ $categories->links() }}</div>
@endsection
