@extends('layouts.app')
@php($editing = $book->exists)
@section('title', $editing ? 'Edit book' : 'New book')
@section('content')
<div class="card content-card form-card"><div class="card-header bg-white py-3"><h1 class="h4 mb-0">{{ $editing ? 'Edit book' : '＋ New book' }}</h1></div>
<div class="card-body p-4">
    <form method="POST" action="{{ $editing ? route('books.update', $book) : route('books.store') }}" novalidate>
        @csrf @if ($editing) @method('PUT') @endif
        <div class="row g-3">
            <div class="col-md-6"><label for="isbn" class="form-label">ISBN <span class="text-danger">*</span></label><input id="isbn" name="isbn" value="{{ old('isbn', $book->isbn) }}" class="form-control @error('isbn') is-invalid @enderror" maxlength="17" inputmode="numeric" placeholder="978-0-13-468599-1" required>@error('isbn')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="col-md-6"><label for="category" class="form-label">Category <span class="text-danger">*</span></label><select id="category" name="category" class="form-select @error('category') is-invalid @enderror" required><option value="">Choose a category</option>@foreach ($categories as $category)<option value="{{ $category }}" @selected(old('category', $book->category ?: 'Computer Science') === $category)>{{ $category }}</option>@endforeach @if ($book->category && !in_array($book->category, $categories, true))<option selected>{{ $book->category }}</option>@endif</select>@error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="col-12"><label for="title" class="form-label">Title <span class="text-danger">*</span></label><input id="title" name="title" value="{{ old('title', $book->title) }}" class="form-control @error('title') is-invalid @enderror" maxlength="255" required>@error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="col-md-6"><label for="author" class="form-label">Author <span class="text-danger">*</span></label><input id="author" name="author" value="{{ old('author', $book->author) }}" class="form-control @error('author') is-invalid @enderror" maxlength="255" required>@error('author')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="col-6 col-md-3"><label for="publication_year" class="form-label">Year <span class="text-danger">*</span></label><input type="number" id="publication_year" name="publication_year" value="{{ old('publication_year', $book->publication_year) }}" min="1900" max="{{ now()->year }}" class="form-control @error('publication_year') is-invalid @enderror" required>@error('publication_year')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="col-6 col-md-3"><label for="available_copies" class="form-label">Copies <span class="text-danger">*</span></label><input type="number" id="available_copies" name="available_copies" value="{{ old('available_copies', $book->available_copies ?? 1) }}" min="0" class="form-control @error('available_copies') is-invalid @enderror" required>@error('available_copies')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="col-md-6"><label for="shelf" class="form-label">Shelf</label><input id="shelf" name="shelf" value="{{ old('shelf', $book->shelf) }}" class="form-control @error('shelf') is-invalid @enderror" maxlength="50" placeholder="e.g. A-01">@error('shelf')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
        </div>
        <div class="d-flex gap-2 mt-4"><button type="submit" class="btn btn-library">▣ {{ $editing ? 'Update' : 'Save' }}</button><a href="{{ route('books.index') }}" class="btn btn-outline-secondary">Cancel</a></div>
    </form>
</div></div>
@endsection
