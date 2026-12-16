@extends('layouts.app')

@section('content')
<style>
    /* Simple ug klaro nga CSS para sayon sabton sa students */
    .library-banner {
        position: relative;
        border-radius: 12px;
        overflow: hidden;
        min-height: 150px;
        background-size: cover;
        background-position: center;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
    }

    .library-banner::before {
        content: "";
        position: absolute;
        inset: 0;
        /* Dark overlay para klaro basahon ang puti nga text sa ibabaw sa picture */
        background: rgba(15, 23, 42, 0.65);
    }

    .library-banner-content {
        position: relative;
        z-index: 1;
        padding: 24px;
        width: 100%;
        color: #ffffff;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .library-banner-sub {
        color: #e2e8f0;
        font-size: 0.95rem;
        margin: 4px 0 0;
    }

    .filter-bar {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 16px;
    }

    /* Klaro nga pula nga highlight para sa overdue rows */
    .overdue-row td {
        background-color: #fde2e4 !important;
        color: #7f1d1d;
    }
</style>

<div class="container py-3">
    {{-- 1. Library Banner gamit ang gi-attach nga picture --}}
    <div class="library-banner" style="background-image: url('{{ asset('images/library-banner.jpg') }}');">
        <div class="library-banner-content">
            <div>
                <h3 class="mb-0 fw-bold">Library Borrowing Log</h3>
                <p class="library-banner-sub">Monitor borrowed books, due dates, returns, and overdue items</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('books.index') }}" class="btn btn-light btn-sm">View Books</a>
                <a href="{{ route('borrowings.create') }}" class="btn btn-warning btn-sm fw-semibold">Borrow a Book</a>
            </div>
        </div>
    </div>

    {{-- 2. Flash Messages (Success / Error) --}}
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- 3. Status Filter Buttons --}}
    <div class="filter-bar">
        <a href="{{ route('borrowings.index') }}"
           class="btn btn-sm {{ empty($status) ? 'btn-dark' : 'btn-outline-dark' }}">
            All
        </a>

        <a href="{{ route('borrowings.index', ['status' => 'not_returned']) }}"
           class="btn btn-sm {{ ($status ?? '') === 'not_returned' ? 'btn-primary' : 'btn-outline-primary' }}">
            Not Returned
        </a>

        <a href="{{ route('borrowings.index', ['status' => 'returned']) }}"
           class="btn btn-sm {{ ($status ?? '') === 'returned' ? 'btn-success' : 'btn-outline-success' }}">
            Returned
        </a>

        <a href="{{ route('borrowings.index', ['status' => 'overdue']) }}"
           class="btn btn-sm {{ ($status ?? '') === 'overdue' ? 'btn-danger' : 'btn-outline-danger' }}">
            Overdue
        </a>
    </div>

    {{-- 4. Borrowing Table --}}
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Borrower</th>
                            <th>Book Title</th>
                            <th>Borrowed Date</th>
                            <th>Due Date</th>
                            <th>Returned Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($borrowings as $borrowing)
                            @php
                                // Overdue kon wala pa ma-return ug lapas na sa due_date
                                $isOverdue = is_null($borrowing->returned_at)
                                    && !is_null($borrowing->due_date)
                                    && \Carbon\Carbon::parse($borrowing->due_date)->lt(today());
                            @endphp

                            {{-- I-highlight sa pula ang overdue rows --}}
                            <tr class="{{ $isOverdue ? 'overdue-row' : '' }}">
                                <td>{{ $borrowing->id }}</td>
                                <td class="fw-semibold">{{ $borrowing->borrower_name }}</td>
                                <td>{{ $borrowing->book->title ?? 'N/A' }}</td>
                                <td>{{ $borrowing->borrowed_at }}</td>
                                <td>{{ $borrowing->due_date ?? '-' }}</td>
                                <td>{{ $borrowing->returned_at ?? '-' }}</td>
                                <td>
                                    @if (!is_null($borrowing->returned_at))
                                        <span class="badge bg-success">Returned</span>
                                    @elseif ($isOverdue)
                                        <span class="badge bg-danger">Overdue</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Not Returned</span>
                                    @endif
                                </td>
                                <td>
                                    @if (!$borrowing->returned_at)
                                        <form action="{{ route('borrowings.return', $borrowing->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="btn btn-success btn-sm"
                                                    onclick="return confirm('Confirm returning this book?')">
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
                                <td colspan="8" class="text-center py-4 text-muted">
                                    No borrowing records found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection