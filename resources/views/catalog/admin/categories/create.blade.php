@extends('layouts.admin')
@section('title','Add category')
@section('page_heading','Add category')
@section('content')
<div class="card border-0 shadow-sm rounded-4 p-4">@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif<form method="POST" action="{{ route('admin.categories.store') }}">@include('catalog.admin.categories._form')</form></div>
@endsection
