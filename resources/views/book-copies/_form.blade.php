
@csrf

<div class="mb-3">
    <label class="form-label">Book</label>

    <select
        name="book_id"
        class="form-select @error('book_id') is-invalid @enderror"
        required
        {{ isset($bookCopy) && $bookCopy->loans()->exists() ? 'disabled' : '' }}
    >
        <option value="">Select Book</option>

        @foreach($books as $book)
            <option
                value="{{ $book->id }}"
                {{ (string) old('book_id', $bookCopy->book_id ?? '') === (string) $book->id ? 'selected' : '' }}
            >
                {{ $book->title }} - {{ $book->author }}
            </option>
        @endforeach
    </select>

    @if(isset($bookCopy) && $bookCopy->loans()->exists())
        <input type="hidden" name="book_id" value="{{ $bookCopy->book_id }}">
        <small class="text-muted">Book cannot be changed because this copy has loan history.</small>
    @endif

    @error('book_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Copy Code</label>

    <input
        type="text"
        name="copy_code"
        class="form-control @error('copy_code') is-invalid @enderror"
        value="{{ old('copy_code', $bookCopy->copy_code ?? '') }}"
        maxlength="50"
        {{ isset($bookCopy) && $bookCopy->loans()->exists() ? 'readonly' : '' }}
        required
    >

    @if(isset($bookCopy) && $bookCopy->loans()->exists())
        <small class="text-muted">Copy code cannot be changed because this copy has loan history.</small>
    @endif

    @error('copy_code')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="status" class="form-label">Copy Status</label>

    <select
        name="status"
        id="status"
        class="form-select @error('status') is-invalid @enderror"
        required
        {{ isset($bookCopy) && $bookCopy->loans()->whereNull('returned_at')->exists() ? 'disabled' : '' }}
    >
        <option value="available"
            {{ old('status', $bookCopy->status ?? 'available') === 'available' ? 'selected' : '' }}>
            Available
        </option>

        <option value="damaged"
            {{ old('status', $bookCopy->status ?? '') === 'damaged' ? 'selected' : '' }}>
            Damaged
        </option>

        <option value="lost"
            {{ old('status', $bookCopy->status ?? '') === 'lost' ? 'selected' : '' }}>
            Lost
        </option>
    </select>

    @if(isset($bookCopy) && $bookCopy->loans()->whereNull('returned_at')->exists())
        <input type="hidden" name="status" value="{{ $bookCopy->status }}">
        <small class="text-muted">Status is controlled by the active loan.</small>
    @endif

    @error('status')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<button type="submit" class="btn btn-primary">
    {{ $buttonText }}
</button>

<a href="{{ route('book-copies.index') }}" class="btn btn-secondary">
    Cancel
</a>
