@extends('layouts.admin')

@section('title', 'Publish News & Event')
@section('page-title', 'Publish News / Event Article')

@section('content')
<form action="{{ route('admin.news.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @include('admin.news._form')
</form>
@endsection