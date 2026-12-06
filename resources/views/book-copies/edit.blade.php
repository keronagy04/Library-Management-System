
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Book Copy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">

    <div class="card shadow-sm border-0 mx-auto" style="max-width: 650px;">

        <div class="card-header bg-warning">
            <h4 class="mb-0">Edit Book Copy</h4>
        </div>

        <div class="card-body">

            <div class="alert alert-info">
                Current Status:
                <strong>{{ ucfirst($bookCopy->status) }}</strong>
                <br>
                Copy status is managed through borrowing and return operations.
            </div>

            <form action="{{ route('book-copies.update', $bookCopy) }}" method="POST">

                @method('PUT')

                @include('book-copies._form', [
                    'bookCopy' => $bookCopy,
                    'buttonText' => 'Update Book Copy'
                ])

            </form>

        </div>
    </div>

</div>

</body>
</html>
