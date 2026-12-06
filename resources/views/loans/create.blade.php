
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Loan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">

    <div class="card shadow-sm border-0 mx-auto" style="max-width: 700px;">

        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Create New Loan</h4>
        </div>

        <div class="card-body">

            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            @if($students->isEmpty())
                <div class="alert alert-warning">
                    No active students are available. Add or activate a student first.
                </div>
            @elseif($copies->isEmpty())
                <div class="alert alert-warning">
                    No available book copies. Add copies or check their status.
                </div>
            @else

                <div class="alert alert-info">
                    <strong>Loan policy</strong>
                    <br>
                    Loan duration: {{ $loanDays }} days
                    <br>
                    Maximum active loans per student: {{ $maxActiveLoans }}
                </div>

                <form action="{{ route('loans.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Student</label>

                        <select
                            name="student_id"
                            class="form-select @error('student_id') is-invalid @enderror"
                            required
                        >
                            <option value="">Select Student</option>

                            @foreach($students as $student)
                                <option
                                    value="{{ $student->id }}"
                                    {{ old('student_id') == $student->id ? 'selected' : '' }}
                                >
                                    {{ $student->name }} - {{ $student->student_number }}
                                </option>
                            @endforeach
                        </select>

                        @error('student_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Book Copy</label>

                        <select
                            name="book_copy_id"
                            class="form-select @error('book_copy_id') is-invalid @enderror"
                            required
                        >
                            <option value="">Select Available Copy</option>

                            @foreach($copies as $copy)
                                <option
                                    value="{{ $copy->id }}"
                                    {{ old('book_copy_id') == $copy->id ? 'selected' : '' }}
                                >
                                    {{ $copy->book->title }}
                                    - {{ $copy->copy_code }}
                                </option>
                            @endforeach
                        </select>

                        @error('book_copy_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Confirm Loan
                    </button>

                    <a href="{{ route('loans.index') }}" class="btn btn-secondary">
                        Cancel
                    </a>

                </form>

            @endif

        </div>
    </div>

</div>

</body>
</html>
