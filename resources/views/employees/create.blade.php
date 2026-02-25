@extends('layouts.app')

@section('content')

<style>
body {
    background: linear-gradient(135deg, #eef2ff, #e0e7ff);
    min-height: 100vh;
}

.card-modern {
    border-radius: 20px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.08);
}

.form-control {
    border-radius: 12px;
    padding: 12px;
    background-color: #fff !important;
}

.form-control.is-valid,
.form-control.is-invalid {
    background-image: none !important;
    box-shadow: none !important;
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

.btn-primary-gradient:disabled {
    opacity: 0.5;
}
</style>

<div class="container py-5">

    <div class="mb-4">
        <h1 class="fw-bold">Add Employee</h1>
        <p class="text-muted">Fill in the employee information below</p>
    </div>

    <div class="card card-modern border-0 p-4">

        <form id="employeeForm" method="POST" action="{{ route('employees.store') }}">
            @csrf

            <!-- Name -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Name</label>
                <input type="text" name="name" id="name"
                    class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name') }}">
                <div class="invalid-feedback">
                    Name must be 5–20 characters.
                </div>
                @error('name')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <!-- Age -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Age</label>
                <input type="number" name="age" id="age"
                    class="form-control @error('age') is-invalid @enderror"
                    value="{{ old('age') }}">
                <div class="invalid-feedback">
                    Age must be greater than 20.
                </div>
                @error('age')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <!-- Address -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Address</label>
                <input type="text" name="address" id="address"
                    class="form-control @error('address') is-invalid @enderror"
                    value="{{ old('address') }}">
                <div class="invalid-feedback">
                    Address must be 10–40 characters.
                </div>
                @error('address')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <!-- Phone -->
            <div class="mb-4">
                <label class="form-label fw-semibold">Phone</label>
                <input type="text" name="phone" id="phone"
                    class="form-control @error('phone') is-invalid @enderror"
                    value="{{ old('phone') }}">
                <div class="invalid-feedback">
                    Phone must start with 08 and contain 9–12 digits.
                </div>
                @error('phone')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" id="submitBtn"
                class="btn btn-primary-gradient rounded-pill px-4" disabled>
                Submit
            </button>

            <a href="{{ route('employees.index') }}"
                class="btn btn-secondary rounded-pill px-4 ms-2">
                Back
            </a>

        </form>

    </div>
</div>

<script>
const form = document.getElementById('employeeForm');
const submitBtn = document.getElementById('submitBtn');

const nameInput = document.getElementById('name');
const ageInput = document.getElementById('age');
const addressInput = document.getElementById('address');
const phoneInput = document.getElementById('phone');

function validateField(input, condition) {
    if (condition) {
        input.classList.add('is-valid');
        input.classList.remove('is-invalid');
        return true;
    } else {
        input.classList.add('is-invalid');
        input.classList.remove('is-valid');
        return false;
    }
}

function validateForm() {
    let valid = true;

    valid &= validateField(nameInput,
        nameInput.value.length >= 5 &&
        nameInput.value.length <= 20
    );

    valid &= validateField(ageInput,
        parseInt(ageInput.value) > 20
    );

    valid &= validateField(addressInput,
        addressInput.value.length >= 10 &&
        addressInput.value.length <= 40
    );

    const phoneRegex = /^08[0-9]{7,10}$/;
    valid &= validateField(phoneInput,
        phoneRegex.test(phoneInput.value)
    );

    submitBtn.disabled = !valid;
}

[nameInput, ageInput, addressInput, phoneInput]
.forEach(input => {
    input.addEventListener('input', validateForm);
});
</script>

@endsection