@extends('layouts.admin')
@section('title','Edit category')
@section('page_heading','Edit category')
@section('content')
<div class="card border-0 shadow-sm rounded-4 p-4">@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif<form method="POST" action="{{ route('admin.categories.update',$category) }}">@method('PUT')@include('catalog.admin.categories._form')</form></div>
@endsection
