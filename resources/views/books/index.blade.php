@extends('layouts.app')

<style>
    /* Background picture para sa tibuok page */
    body {
        background-image: url('{{ asset('images/library-banners.jpg') }}');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        min-height: 100vh;
    }

    /* Wrapper para ma-center ang buttons ug ang white card */
    .main-wrapper {
        max-width: 1100px;
        margin: 0 auto;
    }

    /* Klaro nga puti nga card aron dali basahon ang table bisan naay background picture */
    .card {
        background-color: rgba(255, 255, 255, 0.96);
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.15);
        border-radius: 10px;
    }

    /* Para klaro gihapon ang Borrowing Records button ibabaw sa dark background */
    .btn-records {
        background-color: rgba(255, 255, 255, 0.92);
        font-weight: 600;
    }
</style>

@section('content')
<div class="main-wrapper py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
       <a href="{{ route('borrowings.index') }}" class="btn btn-primary">Borrowing Records</a>        
       <a href="{{ route('borrowings.create') }}" class="btn btn-success">Borrow a Book</a>
       <a href="{{ route('books.create') }}" class="btn btn-primary">+ Add Book</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="card mx-auto">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>ISBN</th>
                        <th>Category</th>
                        <th>Copies Available</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($books as $index => $book)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $book->title }}</td>
                            <td>{{ $book->author }}</td>
                            <td>{{ $book->isbn }}</td>
                            <td>{{ $book->category ?? 'N/A' }}</td>
                            <td>{{ $book->copies_available }}</td>
                            <td>
                                <a href="{{ route('books.show', $book->id) }}" class="btn btn-info btn-sm">Show</a>
                                <a href="{{ route('books.edit', $book->id) }}" class="btn btn-warning btn-sm">Edit</a>

                                <form action="{{ route('books.destroy', $book->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this book?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">No books found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection