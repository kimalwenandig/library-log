@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Borrow a Book</h3>

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <form action="{{ route('borrowings.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Borrower Name</label>
                    <input type="text" name="borrower_name" class="form-control" value="{{ old('borrower_name') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Select Book</label>
                    <select name="book_id" class="form-select" required>
                        <option value="">-- Choose an available book --</option>
                        @forelse ($books as $book)
                            <option value="{{ $book->id }}" {{ old('book_id') == $book->id ? 'selected' : '' }}>
                                {{ $book->title }} (Available: {{ $book->copies_available }})
                            </option>
                        @empty
                            <option disabled>No books currently available</option>
                        @endforelse
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Borrow Book</button>
                <a href="{{ route('borrowings.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection
