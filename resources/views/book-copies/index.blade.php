
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Copies Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Book Copies Management</h2>
            <p class="text-muted mb-0">Manage physical copies of library books</p>
        </div>

        <a href="{{ route('book-copies.create') }}" class="btn btn-primary">
            + Add Book Copy
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <form method="GET" action="{{ route('book-copies.index') }}" class="mb-4">
                <div class="input-group">
                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Search by copy code, book title or author..."
                        value="{{ $search }}"
                    >

                    <button class="btn btn-dark" type="submit">Search</button>

                    <a href="{{ route('book-copies.index') }}" class="btn btn-outline-secondary">
                        Reset
                    </a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Copy Code</th>
                            <th>Book Title</th>
                            <th>Author</th>
                            <th>Status</th>
                            <th width="180">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($copies as $copy)
                            <tr>
                                <td>{{ $copies->firstItem() + $loop->index }}</td>
                                <td>{{ $copy->copy_code }}</td>
                                <td>{{ $copy->book->title }}</td>
                                <td>{{ $copy->book->author }}</td>

                                <td>
                                    @if($copy->status === 'available')
                                        <span class="badge bg-success">Available</span>
                                    @elseif($copy->status === 'borrowed')
                                        <span class="badge bg-primary">Borrowed</span>
                                    @elseif($copy->status === 'damaged')
                                        <span class="badge bg-warning text-dark">Damaged</span>
                                    @elseif($copy->status === 'lost')
                                        <span class="badge bg-danger">Lost</span>
                                    @endif
                                </td>

                                <td>
                                    <a
                                        href="{{ route('book-copies.edit', $copy) }}"
                                        class="btn btn-sm btn-warning"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('book-copies.destroy', $copy) }}"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Are you sure you want to delete this copy?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-sm btn-danger">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    No book copies found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <div class="mt-3">
                {{ $copies->links('pagination::bootstrap-5') }}
            </div>

        </div>
    </div>

    <a href="{{ route('dashboard') }}" class="btn btn-outline-dark mt-3">
        Back to Dashboard
    </a>

</div>

</body>
</html>
