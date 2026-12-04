@extends('layouts.app')
@section('title', $book->title)
@section('content')
<div class="card content-card form-card"><div class="card-header bg-white py-3"><h1 class="h4 mb-0">Book details</h1></div><div class="card-body p-4">
    <dl class="row mb-0"><dt class="col-sm-4">Title</dt><dd class="col-sm-8">{{ $book->title }}</dd><dt class="col-sm-4">Author</dt><dd class="col-sm-8">{{ $book->author }}</dd><dt class="col-sm-4">ISBN</dt><dd class="col-sm-8">{{ $book->isbn }}</dd><dt class="col-sm-4">Category</dt><dd class="col-sm-8">{{ $book->category }}</dd><dt class="col-sm-4">Publication year</dt><dd class="col-sm-8">{{ $book->publication_year }}</dd><dt class="col-sm-4">Available copies</dt><dd class="col-sm-8">{{ $book->available_copies }}</dd><dt class="col-sm-4">Shelf</dt><dd class="col-sm-8">{{ $book->shelf ?: '—' }}</dd></dl>
    <div class="d-flex gap-2 mt-4"><a class="btn btn-library" href="{{ route('books.edit', $book) }}">Edit book</a><a class="btn btn-outline-secondary" href="{{ route('books.index') }}">Back to books</a></div>
</div></div>
@endsection
