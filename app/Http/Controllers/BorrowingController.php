<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BorrowingController extends Controller
{
    // List sa tanang borrow
    public function index()
    {
        $borrowings = Borrowing::with('book')->latest()->get();

        return view('borrowings.index', compact('borrowings'));
    }

    // Form para mag-borrow 
    public function create()
    {
        $books = Book::where('copies_available', '>', 0)->get();

        return view('borrowings.create', compact('books'));
    }

    // Pag-save sa borrowing record
    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_id' => 'required|exists:books,id',
            'borrower_name' => 'required|string|max:255',
        ]);

        $book = Book::findOrFail($validated['book_id']);

        // Check kung naa pa bay available copies
        if ($book->copies_available <= 0) {
            return back()
                ->withInput()
                ->with('error', 'Business Rule #1: Sorry, this book has no copies available.');
        }

        // Business Rule #2: Bawal mag-borrow usab ang parehong borrower sa parehong libro kung wala pa nauli
        $existingBorrow = Borrowing::where('book_id', $book->id)
            ->where('borrower_name', $validated['borrower_name'])
            ->whereNull('returned_at')
            ->first();

        if ($existingBorrow) {
            return back()
                ->withInput()
                ->with('error', 'Business Rule #2: You still have an unreturned copy of this book.');
        }

        DB::transaction(function () use ($book, $validated) {
            Borrowing::create([
                'book_id' => $book->id,
                'borrower_name' => $validated['borrower_name'],
                'borrowed_at' => now(),
                'due_date' => now()->addDays(7),
                'status' => 'borrowed',
            ]);

            $book->decrement('copies_available');
        });

        return redirect()
            ->route('borrowings.index')
            ->with('success', 'Book borrowed successfully!');
    }

    // Pag-uli sa libro
    public function returnBook(Borrowing $borrowing)
{
    $alreadyReturned = false;

    DB::transaction(function () use ($borrowing, &$alreadyReturned) {
        $lockedBorrowing = Borrowing::lockForUpdate()->find($borrowing->id);

        if (! $lockedBorrowing || $lockedBorrowing->returned_at !== null || $lockedBorrowing->status === 'returned') {
            $alreadyReturned = true;
            return;
        }

        $today = now();

        $lockedBorrowing->update([
            'returned_at' => $today,
            'status' => 'returned',
        ]);

        if ($lockedBorrowing->book_id) {
            $book = Book::lockForUpdate()->find($lockedBorrowing->book_id);

            if ($book) {
                if (
                    isset($book->copies_total) &&
                    $book->copies_available >= $book->copies_total
                ) {
                    return;
                }

                $book->increment('copies_available');
            }
        }
    });

    if ($alreadyReturned) {
        return redirect()
            ->route('borrowings.index')
            ->with('error', 'Book already returned.');
    }

    return redirect()
        ->route('borrowings.index')
        ->with('success', 'Book successfully returned.');
}
}