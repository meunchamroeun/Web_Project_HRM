@extends('backend.layouts.master')

@section('title', 'View Employee')
@section('e_menu-open', 'menu-open')
@section('e_active', 'active')
@section('main-content')

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">View Employee</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard.index') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('employees.index') }}">Employees</a></li>
                        <li class="breadcrumb-item active">View Employee</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Employee Details</h3>
                            <div class="card-tools">
                                <a href="{{ route('employees.edit', $employee->employee_id) }}" class="btn btn-primary">
                                    <i class="fas fa-edit"></i> Edit Employee
                                </a>
                                <a href="{{ route('employees.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Back to List
                                </a>
                                <button type="button" class="btn btn-danger delete-employee-btn" data-id="{{ $employee->employee_id }}" data-name="{{ $employee->full_name }}" data-email="{{ $employee->email }}">
                                    <i class="fas fa-trash"></i> Delete Employee
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="text-muted">Employee ID:</label>
                                        <p class="mb-0">{{ $employee->employee_id }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="text-muted">Status:</label>
                                        <p class="mb-0">
                                            <span class="badge badge-{{ $employee->status == 'active' ? 'success' : ($employee->status == 'inactive' ? 'warning' : 'danger') }} badge-pill">
                                                {{ ucfirst($employee->status) }}
                                            </span>
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="text-muted">Full Name:</label>
                                        <p class="mb-0">{{ $employee->full_name }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="text-muted">Gender:</label>
                                        <p class="mb-0">{{ ucfirst($employee->gender) }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="text-muted">Email:</label>
                                        <p class="mb-0">
                                            <a href="mailto:{{ $employee->email }}">{{ $employee->email }}</a>
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="text-muted">Phone:</label>
                                        <p class="mb-0">
                                            {{ $employee->phone ?? 'N/A' }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="text-muted">Date of Birth:</label>
                                        <p class="mb-0">{{ $employee->dob ? \Carbon\Carbon::parse($employee->dob)->format('M d, Y') : 'N/A' }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="text-muted">National ID:</label>
                                        <p class="mb-0">{{ $employee->national_id }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="text-muted">Department:</label>
                                        <p class="mb-0">{{ $employee->department->department_name ?? 'N/A' }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="text-muted">Position:</label>
                                        <p class="mb-0">{{ $employee->position->position_title ?? 'N/A' }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="text-muted">Employee Type:</label>
                                        <p class="mb-0">{{ ucfirst(str_replace('_', ' ', $employee->employee_type)) }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="text-muted">Hire Date:</label>
                                        <p class="mb-0">{{ \Carbon\Carbon::parse($employee->hire_date)->format('M d, Y') }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="text-muted">Phone Number:</label>
                                        <p class="mb-0">{{ $employee->phone_number ?? 'N/A' }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="text-muted">Address:</label>
                                        <p class="mb-0">{{ $employee->address ?? 'N/A' }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="text-muted">Profile Photo:</label>
                                        <div>
                                            @if($employee->profile_photo)
                                                <img src="{{ asset('uploads/employees/' . $employee->profile_photo) }}" alt="Profile Photo" width="100" height="100">
                                            @else
                                                <span class="text-muted">No photo uploaded</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="text-muted">Created At:</label>
                                        <p class="mb-0">{{ $employee->created_at->format('M d, Y h:i A') }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="text-muted">Updated At:</label>
                                        <p class="mb-0">{{ $employee->updated_at->format('M d, Y h:i A') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Hidden form for delete operations -->
<form id="delete-employee-form" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Check if jQuery and SweetAlert2 are loaded
    if (typeof $ === 'undefined') {
        console.error('jQuery is not loaded');
        return;
    }

    if (typeof Swal === 'undefined') {
        console.error('SweetAlert2 is not loaded');
        return;
    }

    $(document).on('click', '.delete-employee-btn', function() {
        const employeeId = $(this).data('id');
        const employeeName = $(this).data('name');
        const employeeEmail = $(this).data('email');

        Swal.fire({
            title: '<strong>Delete Employee?</strong>',
            html: `<p>Are you sure you want to delete the employee: <strong>${employeeName}</strong> (${employeeEmail})?</p>
                  <p><strong>Note:</strong> This action cannot be undone and all related records will be permanently removed.</p>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="fas fa-trash"></i> Yes, delete employee',
            cancelButtonText: '<i class="fas fa-times"></i> Cancel',
            reverseButtons: true,
            customClass: {
                popup: 'border-radius-lg',
                title: 'text-capitalize'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                const form = $('#delete-employee-form');
                form.attr('action', '{{ url('employees') }}/' + employeeId);
                form.submit();
            }
        });
    });
});
</script>
@endpush
