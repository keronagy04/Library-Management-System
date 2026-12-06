
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Book</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">

    <div class="card shadow-sm border-0 mx-auto" style="max-width: 650px;">

        <div class="card-header bg-warning">
            <h4 class="mb-0">Edit Book</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('books.update', $book) }}" method="POST">

                @method('PUT')

                @include('books._form', [
                    'book' => $book,
                    'buttonText' => 'Update Book'
                ])

            </form>

        </div>
    </div>

</div>

</body>
</html>
