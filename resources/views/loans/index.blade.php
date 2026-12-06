
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loans Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Loans Management</h2>
            <p class="text-muted mb-0">Manage book borrowing and returns</p>
        </div>

        <a href="{{ route('loans.create') }}" class="btn btn-primary">
            + New Loan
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

            <form method="GET" action="{{ route('loans.index') }}" class="mb-4">
                <div class="input-group">
                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Search by student, student number, book or copy code..."
                        value="{{ $search }}"
                    >

                    <button class="btn btn-dark" type="submit">Search</button>

                    <a href="{{ route('loans.index') }}" class="btn btn-outline-secondary">
                        Reset
                    </a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Student</th>
                            <th>Book</th>
                            <th>Copy Code</th>
                            <th>Borrowed At</th>
                            <th>Due At</th>
                            <th>Returned At</th>
                            <th>Status</th>
                            <th>Handled By</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($loans as $loan)
                            <tr>
                                <td>{{ $loans->firstItem() + $loop->index }}</td>

                                <td>
                                    {{ $loan->student->name }}
                                    <br>
                                    <small class="text-muted">
                                        {{ $loan->student->student_number }}
                                    </small>
                                </td>

                                <td>{{ $loan->bookCopy->book->title }}</td>

                                <td>{{ $loan->bookCopy->copy_code }}</td>

                                <td>{{ $loan->borrowed_at->format('Y-m-d') }}</td>

                                <td>{{ $loan->due_at->format('Y-m-d') }}</td>

                                <td>
                                    {{ $loan->returned_at?->format('Y-m-d') ?? '-' }}
                                </td>

                                <td>
                                    @if($loan->returned_at)
                                        <span class="badge bg-success">Returned</span>
                                    @elseif($loan->isLate())
                                        <span class="badge bg-danger">Late</span>
                                    @else
                                        <span class="badge bg-primary">Borrowed</span>
                                    @endif
                                </td>

                                <td>{{ $loan->handledBy->name }}</td>

                                <td>
                                    @if(!$loan->returned_at)
                                        <a
                                            href="{{ route('loans.return.form', $loan) }}"
                                            class="btn btn-sm btn-success"
                                        >
                                            Return
                                        </a>
                                    @else
                                        <span class="text-muted">Completed</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center text-muted py-4">
                                    No loans found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <div class="mt-3">
                {{ $loans->links('pagination::bootstrap-5') }}
            </div>

        </div>
    </div>

    <a href="{{ route('dashboard') }}" class="btn btn-outline-dark mt-3">
        Back to Dashboard
    </a>

</div>

</body>
</html>
