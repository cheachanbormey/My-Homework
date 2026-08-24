<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Homework 5 - Employees CRUD</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>
<div class="container-fluid bg-body-secondary">
  <div class="row">
    <div class="col-md-12">
      <div class="container">
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
          <div class="container-fluid">
            <a class="navbar-brand" href="#">
              <img src="https://getbootstrap.com/docs/5.3/assets/brand/bootstrap-logo-shadow.png" alt="Logo" width="30" height="24" class="d-inline-block align-text-top"> Homework 5 - Eloquent CRUD
            </a>
          </div>
        </nav>
      </div>
    </div>
    <div class="col-md-12">
      <div class="container">
        <div class="row mt-3">
          <div class="col-md-12">
            <h4 class="text-center">Employee List</h4>
            <hr>

            @if (session('success'))
              <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
              <div class="alert alert-danger">
                <ul class="mb-0">
                  @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
              </div>
            @endif

            <a href="{{ route('homework5.create') }}" class="btn btn-primary mb-3">
              <i class="fas fa-plus"></i> Create Employee
            </a>

            <table class="table table-bordered table-striped">
              <thead class="table-dark">
                <tr>
                  <th>ID</th>
                  <th>First Name</th>
                  <th>Last Name</th>
                  <th>Email</th>
                  <th>Phone</th>
                  <th>Hire Date</th>
                  <th>Job</th>
                  <th>Salary</th>
                  <th>Commission</th>
                  <th>Department</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($employees as $employee)
                  <tr>
                    <td>{{ $employee->employee_id }}</td>
                    <td>{{ $employee->first_name }}</td>
                    <td>{{ $employee->last_name }}</td>
                    <td>{{ $employee->email }}</td>
                    <td>{{ $employee->phone_number }}</td>
                    <td>{{ $employee->hire_date }}</td>
                    <td>{{ $employee->job->job_title ?? '-' }}</td>
                    <td>${{ number_format($employee->salary, 2) }}</td>
                    <td>{{ $employee->commission_pct ? ($employee->commission_pct * 100) . '%' : '-' }}</td>
                    <td>{{ $employee->department->department_name ?? '-' }}</td>
                    <td>
                      <a href="{{ route('homework5.edit', $employee->employee_id) }}" class="btn btn-warning btn-sm">
                        <i class="fas fa-edit"></i> Edit
                      </a>
                      <form action="{{ route('homework5.destroy', $employee->employee_id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this employee?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">
                          <i class="fas fa-trash"></i> Delete
                        </button>
                      </form>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="11" class="text-center">No employees found.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>

            {{ $employees->links() }}
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/js/all.min.js"></script>
</body>
</html>
