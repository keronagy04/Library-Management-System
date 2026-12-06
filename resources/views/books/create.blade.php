
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Book</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">

    <div class="card shadow-sm border-0 mx-auto" style="max-width: 650px;">

        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Add New Book</h4>
        </div>

        <div class="card-body">

            @if($categories->isEmpty())
                <div class="alert alert-warning">
                    You must create at least one category before adding a book.

                    <a href="{{ route('categories.create') }}">
                        Create Category
                    </a>
                </div>
            @else
                <form action="{{ route('books.store') }}" method="POST">

                    @include('books._form', [
                        'buttonText' => 'Add Book'
                    ])

                </form>
            @endif

        </div>
    </div>

</div>

</body>
</html>
