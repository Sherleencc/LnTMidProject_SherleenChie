<!DOCTYPE html>
<html>
<head>
    <title>Employee Management</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
    background: linear-gradient(135deg, #eef2ff, #e0e7ff);
    min-height: 100vh;
    position: relative;
    overflow-x: hidden;
}

/* Background decorative blobs */
body::before {
    content: "";
    position: absolute;
    width: 400px;
    height: 400px;
    background: radial-gradient(circle, #6366f1 0%, transparent 70%);
    top: -100px;
    left: -100px;
    opacity: 0.15;
}

body::after {
    content: "";
    position: absolute;
    width: 400px;
    height: 400px;
    background: radial-gradient(circle, #8b5cf6 0%, transparent 70%);
    bottom: -150px;
    right: -100px;
    opacity: 0.15;
}

.card-custom {
    border-radius: 24px;
    border: none;
    backdrop-filter: blur(10px);
    background: rgba(255,255,255,0.8);
    box-shadow: 0 20px 50px rgba(0,0,0,0.08);
}

.stat-card {
    border-radius: 24px;
    background: white;
    box-shadow: 0 10px 30px rgba(0,0,0,0.06);
}

.table tbody tr:hover {
    background-color: #f8fafc;
    transition: 0.2s ease-in-out;
}

.btn-primary {
    background: linear-gradient(135deg, #6366f1, #8b5cf6);
    border: none;
    border-radius: 30px;
    padding: 8px 20px;
}

.btn-primary:hover {
    opacity: 0.9;
}
    </style>
</head>
<body>

<div class="container py-5">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Employee Management</h2>
            <p class="text-muted mb-0">Manage all registered employees</p>
        </div>

        <a href="{{ route('employees.create') }}" class="btn btn-primary px-4">
            + Add Employee
        </a>
    </div>

    <!-- Stats -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card stat-card p-3">
                <small class="text-muted">Total Employees</small>
                <h3 class="fw-bold mt-2">{{ count($employees) }}</h3>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="card card-custom p-4">
        <table class="table align-middle table-borderless">
            <thead class="border-bottom">
                <tr>
                    <th>Name</th>
                    <th>Age</th>
                    <th>Address</th>
                    <th>Phone</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($employees as $employee)
                <tr class="border-bottom">
                    <td>{{ $employee->name }}</td>
                    <td>{{ $employee->age }}</td>
                    <td>{{ $employee->address }}</td>
                    <td>{{ $employee->phone }}</td>
                    <td class="text-center">

                        <a href="{{ route('employees.edit', $employee->id) }}" 
                           class="btn btn-warning btn-sm px-3">
                            Edit
                        </a>

                        <form action="{{ route('employees.destroy', $employee->id) }}" 
                              method="POST" 
                              class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm px-3">
                                Delete
                            </button>
                        </form>

                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>

</body>
</html>