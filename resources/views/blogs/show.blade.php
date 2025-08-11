@extends('layouts')

@section('content')
    <h1>{{ $blog->title }}</h1>
    <p>Slug: {{ $blog->slug }}</p>
    <p>Description: {{ $blog->description }}</p>
    <a href="{{ route('blogs.index') }}" class="btn btn-secondary">Back</a>
@endsection