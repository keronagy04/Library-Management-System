
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Book Copy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">

    <div class="card shadow-sm border-0 mx-auto" style="max-width: 650px;">

        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Add New Book Copy</h4>
        </div>

        <div class="card-body">

            @if($books->isEmpty())
                <div class="alert alert-warning">
                    You must add a book before creating its copies.

                    <a href="{{ route('books.create') }}">
                        Add Book
                    </a>
                </div>
            @else
                <form action="{{ route('book-copies.store') }}" method="POST">

                    @include('book-copies._form', [
                        'buttonText' => 'Add Book Copy'
                    ])

                </form>
            @endif

        </div>
    </div>

</div>

</body>
</html>
