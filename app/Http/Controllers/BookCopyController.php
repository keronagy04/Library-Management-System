<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookCopy;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookCopyController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $copies = BookCopy::query()
            ->with('book')
            ->when($search, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('copy_code', 'like', "%{$search}%")
                        ->orWhere('status', 'like', "%{$search}%")
                        ->orWhereHas('book', function ($bookQuery) use ($search) {
                            $bookQuery->where('title', 'like', "%{$search}%")
                                ->orWhere('author', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('book-copies.index', compact('copies', 'search'));
    }

    public function create()
    {
        $books = Book::orderBy('title')->get();

        return view('book-copies.create', compact('books'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_id' => ['required', 'exists:books,id'],
            'copy_code' => [
                'required',
                'string',
                'max:50',
                'unique:book_copies,copy_code',
            ],
        ]);

        $validated['status'] = BookCopy::STATUS_AVAILABLE;

        BookCopy::create($validated);

        return redirect()
            ->route('book-copies.index')
            ->with('success', 'Book copy added successfully.');
    }

    public function edit(BookCopy $bookCopy)
    {
        $books = Book::orderBy('title')->get();

        return view('book-copies.edit', compact('bookCopy', 'books'));
    }

    public function update(Request $request, BookCopy $bookCopy)
    {
        $hasLoanHistory = $bookCopy->loans()->exists();

        $hasActiveLoan = $bookCopy->loans()
            ->whereNull('returned_at')
            ->exists();

        $rules = [
            'status' => [
                'required',
                Rule::in([
                    BookCopy::STATUS_AVAILABLE,
                    BookCopy::STATUS_DAMAGED,
                    BookCopy::STATUS_LOST,
                ]),
            ],
        ];

        // Book identity fields cannot change after loan history exists.
        if (!$hasLoanHistory) {
            $rules['book_id'] = ['required', 'exists:books,id'];
            $rules['copy_code'] = [
                'required',
                'string',
                'max:50',
                Rule::unique('book_copies', 'copy_code')->ignore($bookCopy->id),
            ];
        }

        $validated = $request->validate($rules);

        if ($hasActiveLoan) {
            return back()
                ->withInput()
                ->with('error', 'Cannot manually change the status while this copy has an active loan.');
        }

        // Preserve the original book and copy code if loan history exists.
        if ($hasLoanHistory) {
            unset($validated['book_id'], $validated['copy_code']);
        }

        $bookCopy->update($validated);

        return redirect()
            ->route('book-copies.index')
            ->with('success', 'Book copy updated successfully.');
    }

    public function destroy(BookCopy $bookCopy)
    {
        if ($bookCopy->loans()->exists()) {
            return redirect()
                ->route('book-copies.index')
                ->with('error', 'Cannot delete this copy because it has loan records.');
        }

        $bookCopy->delete();

        return redirect()
            ->route('book-copies.index')
            ->with('success', 'Book copy deleted successfully.');
    }
}
