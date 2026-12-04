@extends('layouts.app')
@section('title', 'Books')
@section('content')
<div class="d-flex align-items-center justify-content-between gap-3 mb-3">
    <h1 class="h3 mb-0">Books <span class="badge text-bg-secondary fs-6 align-middle">{{ $books->total() }}</span></h1>
    <a class="btn btn-library" href="{{ route('books.create') }}">＋ New book</a>
</div>
<section class="card content-card">
    <div class="card-body pb-2">
        <form method="GET" action="{{ route('books.index') }}" class="row g-2 align-items-center mb-3">
            <div class="col-12 col-lg-6"><label class="visually-hidden" for="book-search">Search by title or author</label><div class="input-group"><span class="input-group-text" aria-hidden="true">⌕</span><input id="book-search" class="form-control" name="q" value="{{ request('q') }}" placeholder="Search by title or author"></div></div>
            <div class="col-12 col-sm-5 col-lg-3"><label class="visually-hidden" for="book-category">Category</label><select class="form-select" id="book-category" name="category"><option value="">All categories</option>@foreach ($categories as $category)<option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>@endforeach</select></div>
            <div class="col-6 col-sm-3 col-lg-1"><button class="btn btn-library w-100" type="submit">Filter</button></div>
            <div class="col-6 col-sm-4 col-lg-2"><a class="btn btn-outline-secondary w-100" href="{{ route('books.index') }}">Reset</a></div>
        </form>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th scope="col">ISBN</th><th scope="col">Title / Author</th><th scope="col">Category</th><th scope="col">Year</th><th scope="col">Copies</th><th scope="col" class="text-end">Action</th></tr></thead>
                <tbody>
                @forelse ($books as $book)
                    <tr>
                        <td class="text-secondary text-nowrap">{{ $book->isbn }}</td>
                        <td><div class="book-title">{{ $book->title }}</div><div class="book-author">{{ $book->author }}</div></td>
                        <td><span class="badge text-bg-light border">{{ $book->category }}</span></td>
                        <td>{{ $book->publication_year }}</td>
                        <td><span class="badge {{ $book->available_copies ? 'text-bg-success' : 'text-bg-danger' }}">{{ $book->available_copies ? $book->available_copies . ' ' . ($book->available_copies === 1 ? 'copy' : 'copies') : 'No copies' }}</span></td>
                        <td><div class="action-group">
                            <a class="btn btn-sm btn-outline-primary action-button" href="{{ route('books.show', $book) }}" aria-label="View {{ $book->title }}" title="View"><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M1 8s2.4-4 7-4 7 4 7 4-2.4 4-7 4-7-4-7-4Z"/><circle cx="8" cy="8" r="1.8"/></svg></a>
                            <a class="btn btn-sm btn-outline-secondary action-button" href="{{ route('books.edit', $book) }}" aria-label="Edit {{ $book->title }}" title="Edit"><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="m11 2 3 3-8.5 8.5-3.5.8.8-3.5L11 2Z"/><path d="m9.5 3.5 3 3"/></svg></a>
                            <button class="btn btn-sm btn-outline-danger action-button" type="button" data-bs-toggle="modal" data-bs-target="#deleteBook{{ $book->book_id }}" aria-label="Delete {{ $book->title }}" title="Delete"><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 4h10M6 4V2h4v2m2 0-.6 10H4.6L4 4m2.5 2v5m3-5v5"/></svg></button>
                        </div></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-secondary py-5">No books match your search.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if ($books->hasPages())<div class="card-footer bg-white d-flex justify-content-between align-items-center flex-wrap gap-2"><small class="text-secondary">Showing {{ $books->firstItem() }} to {{ $books->lastItem() }} of {{ $books->total() }} results</small>{{ $books->onEachSide(1)->links() }}</div>@else<div class="card-footer bg-white"><small class="text-secondary">Showing {{ $books->count() }} of {{ $books->total() }} results</small></div>@endif
</section>
@foreach ($books as $book)<div class="modal fade" id="deleteBook{{ $book->book_id }}" tabindex="-1" aria-labelledby="deleteBookLabel{{ $book->book_id }}" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content"><div class="modal-header"><h2 class="modal-title fs-5" id="deleteBookLabel{{ $book->book_id }}">Delete book</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div><div class="modal-body">Delete <strong>{{ $book->title }}</strong>? This cannot be undone. Books with borrowing records are protected.</div><div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button><form method="POST" action="{{ route('books.destroy', $book) }}">@csrf @method('DELETE')<button class="btn btn-danger" type="submit">Delete</button></form></div></div></div></div>@endforeach
@endsection
