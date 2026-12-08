@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Book Details</h3>
        <a href="{{ route('books.index') }}" class="btn btn-secondary">Back to List</a>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <p><strong>Title:</strong> {{ $book->title }}</p>
            <p><strong>Author:</strong> {{ $book->author }}</p>
            <p><strong>ISBN:</strong> {{ $book->isbn }}</p>
            <p><strong>Category:</strong> {{ $book->category ?? 'N/A' }}</p>
            <p class="mb-0"><strong>Copies Available:</strong> {{ $book->copies_available }}</p>
        </div>
    </div>

    <h4>Borrowing History</h4>
    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-striped mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Borrower</th>
                        <th>Borrowed Date</th>
                        <th>Returned Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($book->borrowings as $borrowing)
                        <tr>
                            <td>{{ $borrowing->id }}</td>
                            <td>{{ $borrowing->borrower_name ?? 'N/A' }}</td>
                            <td>{{ $borrowing->borrowed_at ?? $borrowing->created_at }}</td>
                            <td>{{ $borrowing->returned_at ?? 'Not Returned' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">No borrowings found for this book.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection