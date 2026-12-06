
@csrf

<div class="mb-3">
    <label class="form-label">Book Title</label>

    <input
        type="text"
        name="title"
        class="form-control @error('title') is-invalid @enderror"
        value="{{ old('title', $book->title ?? '') }}"
        required
    >

    @error('title')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Author</label>

    <input
        type="text"
        name="author"
        class="form-control @error('author') is-invalid @enderror"
        value="{{ old('author', $book->author ?? '') }}"
        required
    >

    @error('author')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Category</label>

    <select
        name="category_id"
        class="form-select @error('category_id') is-invalid @enderror"
        required
    >
        <option value="">Select Category</option>

        @foreach($categories as $category)
            <option
                value="{{ $category->id }}"
                {{ (string) old('category_id', $book->category_id ?? '') === (string) $category->id ? 'selected' : '' }}
            >
                {{ $category->name }}
            </option>
        @endforeach
    </select>

    @error('category_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Publisher</label>

    <input
        type="text"
        name="publisher"
        class="form-control @error('publisher') is-invalid @enderror"
        value="{{ old('publisher', $book->publisher ?? '') }}"
    >

    @error('publisher')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">ISBN</label>

    <input
        type="text"
        name="isbn"
        class="form-control @error('isbn') is-invalid @enderror"
        value="{{ old('isbn', $book->isbn ?? '') }}"
        maxlength="20"
    >

    @error('isbn')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<button type="submit" class="btn btn-primary">
    {{ $buttonText }}
</button>

<a href="{{ route('books.index') }}" class="btn btn-secondary">
    Cancel
</a>
