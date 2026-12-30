@extends('layouts.admin')

@section('title', 'Edit Hero Banner')
@section('page-title', 'Edit Hero Banner')

@section('content')
<form action="{{ route('admin.hero-slides.update', $heroSlide) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    @include('admin.hero_slides._form')
</form>
@endsection