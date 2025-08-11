@extends('layouts')

@section('content')
   <div class="container">
     <div class="card p-4">
      <h1>Create Blog</h1>
        <form action="{{ route('blogs.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Title</label>
                <input type="text" name="title" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" class="form-control" required></textarea>
            </div>
            <button type="submit" class="btn btn-success mt-4">Save Post</button>
        </form>
     </div>
    </div>
@endsection