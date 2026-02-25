@extends('layouts.app')

@section('content')

<style>
body {
    background: linear-gradient(135deg, #eef2ff, #e0e7ff);
    min-height: 100vh;
}

.form-control {
    border-radius: 12px;
    padding: 12px;
}

.form-control:focus {
    box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.25);
    border-color: #6366f1;
}

.btn-primary-gradient {
    background: linear-gradient(135deg, #6366f1, #8b5cf6);
    border: none;
    color: white;
}

.btn-primary-gradient:hover {
    opacity: 0.9;
}

.card-modern {
    border-radius: 20px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.08);
}
</style>

<div class="container py-5">

    <!-- Header -->
    <div class="mb-4">
        <h1 class="fw-bold">Edit Employee</h1>
        <p class="text-muted">Update employee information</p>
    </div>

    <!-- Card -->
    <div class="card card-modern border-0 p-4">

        <form method="POST" action="{{ route('employees.update', $employee->id) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold">Name</label>
                <input type="text" name="name"
                    class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name', $employee->name) }}">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Age</label>
                <input type="number" name="age"
                    class="form-control @error('age') is-invalid @enderror"
                    value="{{ old('age', $employee->age) }}">
                @error('age')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Address</label>
                <input type="text" name="address"
                    class="form-control @error('address') is-invalid @enderror"
                    value="{{ old('address', $employee->address) }}">
                @error('address')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Phone</label>
                <input type="text" name="phone"
                    class="form-control @error('phone') is-invalid @enderror"
                    value="{{ old('phone', $employee->phone) }}">
                @error('phone')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary-gradient rounded-pill px-4">
                Update
            </button>

            <a href="{{ route('employees.index') }}"
                class="btn btn-secondary rounded-pill px-4 ms-2">
                Cancel
            </a>

        </form>

    </div>
</div>

@endsection