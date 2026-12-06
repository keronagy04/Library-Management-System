
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Return Book</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">

    <div class="card shadow-sm border-0 mx-auto" style="max-width: 650px;">

        <div class="card-header bg-success text-white">
            <h4 class="mb-0">Return Book</h4>
        </div>

        <div class="card-body">

            <div class="mb-4">
                <p>
                    <strong>Student:</strong>
                    {{ $loan->student->name }}
                </p>

                <p>
                    <strong>Book:</strong>
                    {{ $loan->bookCopy->book->title }}
                </p>

                <p>
                    <strong>Copy Code:</strong>
                    {{ $loan->bookCopy->copy_code }}
                </p>

                <p>
                    <strong>Borrowed At:</strong>
                    {{ $loan->borrowed_at->format('Y-m-d') }}
                </p>

                <p>
                    <strong>Due At:</strong>
                    {{ $loan->due_at->format('Y-m-d') }}
                </p>

                @if($loan->isLate())
                    <div class="alert alert-danger">
                        This loan is late.
                    </div>
                @endif
            </div>

            <form action="{{ route('loans.return', $loan) }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Book Copy Condition</label>

                    <select
                        name="copy_status"
                        class="form-select @error('copy_status') is-invalid @enderror"
                        required
                    >
                        <option value="available"
                            {{ old('copy_status', 'available') === 'available' ? 'selected' : '' }}>
                            Available - Good Condition
                        </option>

                        <option value="damaged"
                            {{ old('copy_status') === 'damaged' ? 'selected' : '' }}>
                            Damaged
                        </option>

                        <option value="lost"
                            {{ old('copy_status') === 'lost' ? 'selected' : '' }}>
                            Lost
                        </option>
                    </select>

                    @error('copy_status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button
                    type="submit"
                    class="btn btn-success"
                    onclick="return confirm('Confirm returning this book?')"
                >
                    Confirm Return
                </button>

                <a href="{{ route('loans.index') }}" class="btn btn-secondary">
                    Cancel
                </a>

            </form>

        </div>
    </div>

</div>

</body>
</html>
