<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookController extends Controller
{
    private const CATEGORIES = ['Computer Science', 'Engineering', 'Mathematics', 'Khmer Literature', 'English', 'Science', 'History', 'General'];

    public function index(Request $request): View
    {
        $query = Book::query();
        if ($request->filled('q')) {
            $term = trim($request->string('q')->toString());
            $query->where(fn ($q) => $q->where('title', 'like', "%{$term}%")->orWhere('author', 'like', "%{$term}%"));
        }
        if ($request->filled('category')) {
            $query->where('category', $request->string('category')->toString());
        }

        $books = $query->orderBy('title')->paginate(10)->withQueryString();
        $categories = collect(self::CATEGORIES)->merge(Book::query()->distinct()->pluck('category'))->filter()->unique()->sort()->values();

        return view('books.index', compact('books', 'categories'));
    }

    public function create(): View
    {
        return view('books.form', ['book' => new Book(), 'categories' => self::CATEGORIES]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        Book::create($data);

        return redirect()->route('books.index')->with('success', 'Book added successfully.');
    }

    public function show(Book $book): View
    {
        return view('books.show', compact('book'));
    }

    public function edit(Book $book): View
    {
        return view('books.form', ['book' => $book, 'categories' => self::CATEGORIES]);
    }

    public function update(Request $request, Book $book): RedirectResponse
    {
        $book->update($this->validated($request, $book));

        return redirect()->route('books.index')->with('success', 'Book updated successfully.');
    }

    public function destroy(Book $book): RedirectResponse
    {
        try {
            $book->delete();
        } catch (QueryException) {
            return redirect()->route('books.index')->with('error', 'This book has borrowing records and cannot be deleted.');
        }

        return redirect()->route('books.index')->with('success', 'Book deleted successfully.');
    }

    private function validated(Request $request, ?Book $book = null): array
    {
        $request->merge(['isbn' => preg_replace('/[-\s]/', '', (string) $request->input('isbn'))]);

        return $request->validate([
            'isbn' => ['required', 'string', 'digits:13', Rule::unique('books', 'isbn')->ignore($book?->book_id, 'book_id')],
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'publication_year' => ['required', 'integer', 'min:1900', 'max:' . now()->year],
            'available_copies' => ['required', 'integer', 'min:0', 'max:100000'],
            'shelf' => ['nullable', 'string', 'max:50'],
        ]);
    }
}
