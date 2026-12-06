
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Reports</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('dashboard') }}">
            Library Management System
        </a>

        <a href="{{ route('dashboard') }}" class="btn btn-outline-light btn-sm">
            Dashboard
        </a>
    </div>
</nav>

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Library Reports</h2>
            <p class="text-muted mb-0">Overview of library activity and statistics</p>
        </div>

        <button onclick="window.print()" class="btn btn-dark">
            Print Report
        </button>
    </div>

    {{-- General Statistics --}}
    <h5 class="mb-3">General Statistics</h5>

    <div class="row g-3 mb-4">

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Students</p>
                    <h3>{{ $totalStudents }}</h3>
                    <small class="text-success">
                        {{ $activeStudents }} Active
                    </small>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Books</p>
                    <h3>{{ $totalBooks }}</h3>
                    <small class="text-muted">Book titles</small>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Copies</p>
                    <h3>{{ $totalCopies }}</h3>
                    <small class="text-muted">Physical copies</small>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Loans</p>
                    <h3>{{ $totalLoans }}</h3>
                    <small class="text-muted">All loan records</small>
                </div>
            </div>
        </div>

    </div>

    {{-- Copy Status --}}
    <h5 class="mb-3">Book Copies Status</h5>

    <div class="row g-3 mb-4">

        <div class="col-md-3">
            <div class="card border-success shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Available</p>
                    <h3 class="text-success">{{ $availableCopies }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-primary shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Borrowed</p>
                    <h3 class="text-primary">{{ $borrowedCopies }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-warning shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Damaged</p>
                    <h3 class="text-warning">{{ $damagedCopies }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-danger shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Lost</p>
                    <h3 class="text-danger">{{ $lostCopies }}</h3>
                </div>
            </div>
        </div>

    </div>

    {{-- Loan Statistics --}}
    <h5 class="mb-3">Loan Statistics</h5>

    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <p class="text-muted mb-1">Active Loans</p>
                    <h3>{{ $activeLoans }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <p class="text-muted mb-1">Overdue Loans</p>
                    <h3 class="text-danger">{{ $overdueLoans }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <p class="text-muted mb-1">Returned Loans</p>
                    <h3 class="text-success">{{ $returnedLoans }}</h3>
                </div>
            </div>
        </div>

    </div>

    {{-- Most Borrowed Books --}}
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Top 5 Most Borrowed Books</h5>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Book Title</th>
                            <th>Author</th>
                            <th>Number of Loans</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($mostBorrowedBooks as $index => $book)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $book->title }}</td>
                                <td>{{ $book->author }}</td>
                                <td>{{ $book->loans_count }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">
                                    No loan records available yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<style>
    @media print {
        nav, button {
            display: none !important;
        }

        body {
            background: white !important;
        }

        .card {
            break-inside: avoid;
        }
    }
</style>

</body>
</html>
