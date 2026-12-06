
@php
    $editing = isset($user);
@endphp

<div class="mb-3">
    <label class="form-label">Full Name</label>
    <input type="text" name="name"
           class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $user->name ?? '') }}" required>
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Email Address</label>
    <input type="email" name="email"
           class="form-control @error('email') is-invalid @enderror"
           value="{{ old('email', $user->email ?? '') }}" required>
    @error('email')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">
        Password {{ $editing ? '(Leave blank to keep current password)' : '' }}
    </label>
    <input type="password" name="password"
           class="form-control @error('password') is-invalid @enderror"
           {{ $editing ? '' : 'required' }}>
    @error('password')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Confirm Password</label>
    <input type="password" name="password_confirmation" class="form-control"
           {{ $editing ? '' : 'required' }}>
</div>

<div class="mb-3">
    <label class="form-label">Role</label>
    <select name="role" class="form-select" required>
        <option value="admin"
            @selected(old('role', $user->role ?? '') === 'admin')>
            Admin
        </option>
        <option value="librarian"
            @selected(old('role', $user->role ?? '') === 'librarian')>
            Librarian
        </option>
    </select>
    @error('role')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Account Status</label>
    <select name="is_active" class="form-select" required>
        <option value="1"
            @selected((string) old('is_active', isset($user) ? (int) $user->is_active : 1) === '1')>
            Active
        </option>
        <option value="0"
            @selected((string) old('is_active', isset($user) ? (int) $user->is_active : 1) === '0')>
            Inactive
        </option>
    </select>
    @error('is_active')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
</div>
