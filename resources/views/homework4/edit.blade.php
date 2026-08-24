<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Homework 5 - Edit Employee</title>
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
          <div class="col-md-8 offset-md-2">
            <h4 class="text-center">Edit Employee</h4>
            <hr>

            @if ($errors->any())
              <div class="alert alert-danger">
                <ul class="mb-0">
                  @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
              </div>
            @endif

            <a href="{{ route('homework5.index') }}" class="btn btn-secondary mb-3">
              <i class="fas fa-arrow-left"></i> Back to List
            </a>

            <form action="{{ route('homework5.update', $employee->employee_id) }}" method="POST">
              @csrf
              @method('PUT')

              <div class="row">
                <div class="col-md-6 mb-3">
                  <label for="first_name" class="form-label">First Name *</label>
                  <input type="text" class="form-control" id="first_name" name="first_name" value="{{ old('first_name', $employee->first_name) }}" required>
                </div>

                <div class="col-md-6 mb-3">
                  <label for="last_name" class="form-label">Last Name *</label>
                  <input type="text" class="form-control" id="last_name" name="last_name" value="{{ old('last_name', $employee->last_name) }}" required>
                </div>
              </div>

              <div class="row">
                <div class="col-md-6 mb-3">
                  <label for="email" class="form-label">Email *</label>
                  <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $employee->email) }}" required>
                </div>

                <div class="col-md-6 mb-3">
                  <label for="phone_number" class="form-label">Phone Number</label>
                  <input type="text" class="form-control" id="phone_number" name="phone_number" value="{{ old('phone_number', $employee->phone_number) }}">
                </div>
              </div>

              <div class="row">
                <div class="col-md-6 mb-3">
                  <label for="hire_date" class="form-label">Hire Date *</label>
                  <input type="date" class="form-control" id="hire_date" name="hire_date" value="{{ old('hire_date', $employee->hire_date) }}" required>
                </div>

                <div class="col-md-6 mb-3">
                  <label for="job_id" class="form-label">Job *</label>
                  <select class="form-select" id="job_id" name="job_id" required>
                    <option value="">Select Job</option>
                    @foreach ($jobs as $job)
                      <option value="{{ $job->job_id }}" {{ old('job_id', $employee->job_id) == $job->job_id ? 'selected' : '' }}>
                        {{ $job->job_title }}
                      </option>
                    @endforeach
                  </select>
                </div>
              </div>

              <div class="row">
                <div class="col-md-6 mb-3">
                  <label for="salary" class="form-label">Salary *</label>
                  <input type="number" class="form-control" id="salary" name="salary" value="{{ old('salary', $employee->salary) }}" min="0" step="0.01" required>
                </div>

                <div class="col-md-6 mb-3">
                  <label for="commission_pct" class="form-label">Commission %</label>
                  <input type="number" class="form-control" id="commission_pct" name="commission_pct" value="{{ old('commission_pct', $employee->commission_pct) }}" min="0" max="1" step="0.01">
                </div>
              </div>

              <div class="row">
                <div class="col-md-6 mb-3">
                  <label for="manager_id" class="form-label">Manager</label>
                  <select class="form-select" id="manager_id" name="manager_id">
                    <option value="">Select Manager</option>
                    @foreach ($managers as $manager)
                      <option value="{{ $manager->employee_id }}" {{ old('manager_id', $employee->manager_id) == $manager->employee_id ? 'selected' : '' }}>
                        {{ $manager->first_name }} {{ $manager->last_name }}
                      </option>
                    @endforeach
                  </select>
                </div>

                <div class="col-md-6 mb-3">
                  <label for="department_id" class="form-label">Department</label>
                  <select class="form-select" id="department_id" name="department_id">
                    <option value="">Select Department</option>
                    @foreach ($departments as $dept)
                      <option value="{{ $dept->department_id }}" {{ old('department_id', $employee->department_id) == $dept->department_id ? 'selected' : '' }}>
                        {{ $dept->department_name }}
                      </option>
                    @endforeach
                  </select>
                </div>
              </div>

              <div class="text-center">
                <button type="submit" class="btn btn-primary">
                  <i class="fas fa-save"></i> Update Employee
                </button>
                <a href="{{ route('homework5.index') }}" class="btn btn-secondary">
                  <i class="fas fa-times"></i> Cancel
                </a>
              </div>
            </form>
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
