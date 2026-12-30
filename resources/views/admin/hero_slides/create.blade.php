@extends('layouts.admin')

@section('title', 'Add Hero Banner')
@section('page-title', 'Add New Hero Banner')

@section('content')
<form action="{{ route('admin.hero-slides.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @include('admin.hero_slides._form')
</form>
@endsection