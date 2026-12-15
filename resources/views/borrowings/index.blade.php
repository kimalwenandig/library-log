@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Borrowing Records</h3>
        <div>
            <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">View Books</a>
            <a href="{{ route('borrowings.create') }}" class="btn btn-primary">Borrow a Book</a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-striped mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Borrower</th>
                        <th>Book Title</th>
                        <th>Borrowed Date</th>
                        <th>Returned Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($borrowings as $borrowing)
                        <tr>
                            <td>{{ $borrowing->id }}</td>
                            <td>{{ $borrowing->borrower_name }}</td>
                            <td>{{ $borrowing->book->title ?? 'N/A' }}</td>
                            <td>{{ $borrowing->borrowed_at }}</td>
                            <td>
                                 @if ($borrowing->returned_at)
                                    <span class="badge bg-success">{{ $borrowing->returned_at }}</span>
                                 @else
                                     <span class="badge bg-warning text-dark">Borrowed</span>
                                @endif
                            </td>
                            <td>
                                @if (!$borrowing->returned_at)
                                    <form action="{{ route('borrowings.return', $borrowing->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Confirm returning this book?')">
                                            Return Book
                                        </button>
                                    </form>
                                @else
                                    <button class="btn btn-secondary btn-sm" disabled>Returned</button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">No borrowing records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
