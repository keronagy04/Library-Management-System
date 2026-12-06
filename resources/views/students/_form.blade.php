@csrf

<div class="mb-3">
    <label class="form-label">Student Number</label>
    <input
        type="text"
        name="student_number"
        class="form-control @error('student_number') is-invalid @enderror"
        value="{{ old('student_number', $student->student_number ?? '') }}"
        required
    >
    @error('student_number')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Full Name</label>
    <input
        type="text"
        name="name"
        class="form-control @error('name') is-invalid @enderror"
        value="{{ old('name', $student->name ?? '') }}"
        required
    >
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Email</label>
    <input
        type="email"
        name="email"
        class="form-control @error('email') is-invalid @enderror"
        value="{{ old('email', $student->email ?? '') }}"
    >
    @error('email')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Phone</label>
    <input
        type="text"
        name="phone"
        class="form-control @error('phone') is-invalid @enderror"
        value="{{ old('phone', $student->phone ?? '') }}"
    >
    @error('phone')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Status</label>

    <select name="is_active" class="form-select" required>
        <option value="1"
            {{ (string) old('is_active', isset($student) ? (int) $student->is_active : 1) === '1' ? 'selected' : '' }}>
            Active
        </option>

        <option value="0"
            {{ (string) old('is_active', isset($student) ? (int) $student->is_active : 1) === '0' ? 'selected' : '' }}>
            Inactive
        </option>
    </select>
</div>

<button type="submit" class="btn btn-primary">
    {{ $buttonText }}
</button>

<a href="{{ route('students.index') }}" class="btn btn-secondary">
    Cancel
</a>
