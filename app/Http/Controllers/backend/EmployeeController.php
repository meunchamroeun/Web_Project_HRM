<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Department;
use App\Models\Position;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::with(['department', 'position'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('backend.employees.index', compact('employees'));
    }

    public function create()
    {
        $departments = Department::where('department_status', 'active')->get();
        $positions = Position::all();

        return view('backend.employees.create', compact('departments', 'positions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'gender' => 'required|in:male,female,other',
            'dob' => 'required|date|before:today',
            'national_id' => 'required|string|unique:employees,national_id|max:255',
            'email' => 'required|email|unique:employees,email',
            'phone_number' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'hire_date' => 'required|date',
            'department_id' => 'required|exists:departments,department_id',
            'position_id' => 'required|exists:positions,position_id',
            'employee_type' => 'required|in:full_time,part_time,contract',
            'status' => 'required|in:active,inactive,terminated',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->except('profile_photo');

        if ($request->hasFile('profile_photo')) {
            $file = $request->file('profile_photo');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/employees'), $filename);
            $data['profile_photo'] = $filename;
        }

        Employee::create($data);

        return redirect()->route('employees.index')->with('success', 'Employee created successfully.');
    }

    public function show($id)
    {
        $employee = Employee::with(['department', 'position'])->findOrFail($id);

        return view('backend.employees.show', compact('employee'));
    }

    public function edit($id)
    {
        $employee = Employee::with(['department', 'position'])->findOrFail($id);
        $departments = Department::where('department_status', 'active')->get();
        $positions = Position::all();

        return view('backend.employees.edit', compact('employee', 'departments', 'positions'));
    }

    public function update(Request $request, $id)
    {
        $employee = Employee::findOrFail($id);

        $request->validate([
            'full_name' => 'required|string|max:255',
            'gender' => 'required|in:male,female,other',
            'dob' => 'required|date|before:today',
            'national_id' => 'required|string|max:255|unique:employees,national_id,' . $employee->employee_id . ',employee_id',
            'email' => 'required|email|unique:employees,email,' . $employee->employee_id . ',employee_id',
            'phone_number' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'hire_date' => 'required|date',
            'department_id' => 'required|exists:departments,department_id',
            'position_id' => 'required|exists:positions,position_id',
            'employee_type' => 'required|in:full_time,part_time,contract',
            'status' => 'required|in:active,inactive,terminated',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->except('profile_photo');

        if ($request->hasFile('profile_photo')) {
            // Delete old photo if exists
            if ($employee->profile_photo && file_exists(public_path('uploads/employees/' . $employee->profile_photo))) {
                unlink(public_path('uploads/employees/' . $employee->profile_photo));
            }

            $file = $request->file('profile_photo');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/employees'), $filename);
            $data['profile_photo'] = $filename;
        }

        $employee->update($data);

        return redirect()->route('employees.index')->with('success', 'Employee updated successfully.');
    }

    public function destroy($id)
    {
        $employee = Employee::findOrFail($id);

        // Delete profile photo if exists
        if ($employee->profile_photo && file_exists(public_path('uploads/employees/' . $employee->profile_photo))) {
            unlink(public_path('uploads/employees/' . $employee->profile_photo));
        }

        $employee->delete();

        return redirect()->route('employees.index')->with('success', 'Employee deleted successfully.');
    }
}
