<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department;
use App\Models\Job;
use Illuminate\Http\Request;

class Homework5Controller extends Controller
{
    public function index()
    {
        $employees = Employee::with(['department', 'job'])->limit(5)->paginate(5);
        return view('homework5.index', compact('employees'));
    }

    public function create()
    {
        $departments = Department::orderBy('department_name')->get();
        $jobs = Job::orderBy('job_title')->get();
        $managers = Employee::orderBy('first_name')->get();
        return view('homework5.create', compact('departments', 'jobs', 'managers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:20',
            'last_name' => 'required|string|max:25',
            'email' => 'required|string|max:25|unique:employees,email',
            'phone_number' => 'nullable|string|max:20',
            'hire_date' => 'required|date',
            'job_id' => 'required|string|max:10',
            'salary' => 'required|numeric|min:0',
            'commission_pct' => 'nullable|numeric|min:0|max:1',
            'manager_id' => 'nullable|integer',
            'department_id' => 'nullable|integer',
        ]);

        $maxId = Employee::max('employee_id') ?? 0;
        $request->merge(['employee_id' => $maxId + 1]);

        Employee::create($request->all());

        return redirect('/homework5')->with('success', 'Employee created successfully!');
    }

    public function edit($id)
    {
        $employee = Employee::findOrFail($id);
        $departments = Department::orderBy('department_name')->get();
        $jobs = Job::orderBy('job_title')->get();
        $managers = Employee::orderBy('first_name')->get();
        return view('homework5.edit', compact('employee', 'departments', 'jobs', 'managers'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'first_name' => 'required|string|max:20',
            'last_name' => 'required|string|max:25',
            'email' => 'required|string|max:25|unique:employees,email,' . $id . ',employee_id',
            'phone_number' => 'nullable|string|max:20',
            'hire_date' => 'required|date',
            'job_id' => 'required|string|max:10',
            'salary' => 'required|numeric|min:0',
            'commission_pct' => 'nullable|numeric|min:0|max:1',
            'manager_id' => 'nullable|integer',
            'department_id' => 'nullable|integer',
        ]);

        $employee = Employee::findOrFail($id);
        $employee->update($request->all());

        return redirect('/homework5')->with('success', 'Employee updated successfully!');
    }

    public function destroy($id)
    {
        $employee = Employee::findOrFail($id);
        $employee->delete();

        return redirect('/homework5')->with('success', 'Employee deleted successfully!');
    }
}
