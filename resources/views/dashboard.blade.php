
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Library Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
        }

        .dashboard-card {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            border: 0;
            height: 100%;
        }

        .dashboard-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.12);
        }

        .card-icon {
            font-size: 2rem;
            margin-bottom: 1rem;
        }

        .dashboard-card .card-body {
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
        }

        .dashboard-card .card-text {
            flex-grow: 1;
        }

        .dashboard-card .btn {
            margin-top: 1rem;
        }
    </style>
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">

        <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">
            Library Management System
        </a>

        <div class="d-flex align-items-center gap-3">

            <span class="text-white">
                {{ auth()->user()->name }}
            </span>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm">
                    Logout
                </button>
            </form>

        </div>
    </div>
</nav>

<div class="container py-5">

    <!-- Welcome Section -->
    <div class="mb-4">
        <h2 class="fw-bold">Dashboard</h2>
        <p class="text-muted">
            Welcome to the Library Management System.
        </p>
    </div>

    <!-- User Information -->
    <div class="card shadow-sm border-0 mb-5">
        <div class="card-body p-4">

            <h4 class="mb-3">
                Welcome, {{ auth()->user()->name }}
            </h4>

            <p class="text-muted">
                You are successfully logged in.
            </p>

            <div class="row">

                <div class="col-md-6 mb-2">
                    <strong>Email:</strong>
                    {{ auth()->user()->email }}
                </div>

                <div class="col-md-6 mb-2">
                    <strong>Role:</strong>
                    <span class="badge bg-primary">
                        {{ ucfirst(auth()->user()->role) }}
                    </span>
                </div>

            </div>

            @if(auth()->user()->isAdmin())
                <div class="alert alert-success mt-3 mb-0">
                    You have Admin access.
                </div>
            @else
                <div class="alert alert-info mt-3 mb-0">
                    You have Librarian access.
                </div>
            @endif

        </div>
    </div>

    <!-- Management Section -->
    <div class="mb-4">
        <h4 class="fw-bold">Library Management</h4>
        <p class="text-muted">
            Select a section to manage the library.
        </p>
    </div>

    <div class="row g-4">

        <!-- Students -->
        <div class="col-md-6 col-lg-4">
            <div class="card dashboard-card shadow-sm">
                <div class="card-body">
                    <div class="card-icon">👨‍🎓</div>
                    <h5 class="card-title">Students Management</h5>
                    <p class="card-text text-muted">
                        Add, edit, search and manage library students.
                    </p>
                    <a href="{{ route('students.index') }}" class="btn btn-primary w-100">
                        Manage Students
                    </a>
                </div>
            </div>
        </div>

        <!-- Categories -->
        <div class="col-md-6 col-lg-4">
            <div class="card dashboard-card shadow-sm">
                <div class="card-body">
                    <div class="card-icon">📂</div>
                    <h5 class="card-title">Categories Management</h5>
                    <p class="card-text text-muted">
                        Create and manage book categories.
                    </p>
                    <a href="{{ route('categories.index') }}" class="btn btn-primary w-100">
                        Manage Categories
                    </a>
                </div>
            </div>
        </div>

        <!-- Books -->
        <div class="col-md-6 col-lg-4">
            <div class="card dashboard-card shadow-sm">
                <div class="card-body">
                    <div class="card-icon">📚</div>
                    <h5 class="card-title">Books Management</h5>
                    <p class="card-text text-muted">
                        Manage books and their information.
                    </p>
                    <a href="{{ route('books.index') }}" class="btn btn-primary w-100">
                        Manage Books
                    </a>
                </div>
            </div>
        </div>

        <!-- Book Copies -->
        <div class="col-md-6 col-lg-4">
            <div class="card dashboard-card shadow-sm">
                <div class="card-body">
                    <div class="card-icon">📖</div>
                    <h5 class="card-title">Book Copies</h5>
                    <p class="card-text text-muted">
                        Manage physical copies and their availability.
                    </p>
                    <a href="{{ route('book-copies.index') }}" class="btn btn-primary w-100">
                        Manage Book Copies
                    </a>
                </div>
            </div>
        </div>

        <!-- Loans -->
        <div class="col-md-6 col-lg-4">
            <div class="card dashboard-card shadow-sm">
                <div class="card-body">
                    <div class="card-icon">🔄</div>
                    <h5 class="card-title">Loans Management</h5>
                    <p class="card-text text-muted">
                        Manage borrowing and returning operations.
                    </p>
                    <a href="{{ route('loans.index') }}" class="btn btn-primary w-100">
                        Manage Loans
                    </a>
                </div>
            </div>
        </div>

        <!-- Users: Admin Only -->
        @if(auth()->user()->isAdmin())
            <div class="col-md-6 col-lg-4">
                <div class="card dashboard-card shadow-sm">
                    <div class="card-body">
                        <div class="card-icon">👥</div>
                        <h5 class="card-title">Users Management</h5>
                        <p class="card-text text-muted">
                            Manage Admin and Librarian accounts.
                        </p>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-primary w-100">
                            Manage Users
                        </a>
                    </div>
                </div>
            </div>
        @endif

        <!-- Reports -->
        <div class="col-md-6 col-lg-4">
            <div class="card dashboard-card shadow-sm">
                <div class="card-body">
                    <div class="card-icon">📈</div>
                    <h5 class="card-title">Reports</h5>
                    <p class="card-text text-muted">
                        View library reports and borrowing statistics.
                    </p>
                    <a href="{{ route('reports.index') }}" class="btn btn-primary w-100">
                        View Reports
                    </a>
                </div>
            </div>
        </div>

    </div>

    <footer class="text-center text-muted mt-5">
        <small>
            Library Management System &copy; {{ date('Y') }}
        </small>
    </footer>

</div>

</body>
</html>
