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
                                <a href="{{ route('employees.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Back to List
                                </a>
                                <button type="button" class="btn btn-danger delete-employee-btn" data-id="{{ $employee->employee_id }}" data-name="{{ $employee->full_name }}" data-email="{{ $employee->email }}">
                                    <i class="fas fa-trash"></i> Delete Employee
                                </button>
                            </div>
                        </div>

                        <!-- Tab Navigation -->
                        <div class="card-header p-0 pt-1 border-bottom-0">
                            <ul class="nav nav-tabs" id="employeeTabs" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="view-tab" data-toggle="pill" href="#view" role="tab" aria-controls="view" aria-selected="true">
                                        <i class="fas fa-eye mr-2"></i> View Details
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="edit-tab" data-toggle="pill" href="#edit" role="tab" aria-controls="edit" aria-selected="false">
                                        <i class="fas fa-edit mr-2"></i> Edit Employee
                                    </a>
                                </li>
                            </ul>
                        </div>

                        <!-- Tab Content -->
                        <div class="card-body">
                            <div class="tab-content" id="employeeTabContent">

                                <!-- View Tab -->
                                <div class="tab-pane fade show active" id="view" role="tabpanel" aria-labelledby="view-tab">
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
                                                        <img src="{{ asset('uploads/employees/' . $employee->profile_photo) }}" alt="Profile Photo" style="max-width: 200px; max-height: 200px; border-radius: 4px; border: 1px solid #ddd; padding: 3px;">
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
                                <!-- End View Tab -->

                                <!-- Edit Tab -->
                                <div class="tab-pane fade" id="edit" role="tabpanel" aria-labelledby="edit-tab">
                                    <form action="{{ route('employees.update', $employee->employee_id) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="full_name">Full Name <span class="text-danger">*</span></label>
                                                    <input type="text" name="full_name" id="full_name" class="form-control @error('full_name') is-invalid @enderror" value="{{ old('full_name', $employee->full_name) }}" required>
                                                    @error('full_name')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="gender">Gender <span class="text-danger">*</span></label>
                                                    <select name="gender" id="gender" class="form-control @error('gender') is-invalid @enderror" required>
                                                        <option value="">Select Gender</option>
                                                        <option value="male" {{ old('gender', $employee->gender) == 'male' ? 'selected' : '' }}>Male</option>
                                                        <option value="female" {{ old('gender', $employee->gender) == 'female' ? 'selected' : '' }}>Female</option>
                                                        <option value="other" {{ old('gender', $employee->gender) == 'other' ? 'selected' : '' }}>Other</option>
                                                    </select>
                                                    @error('gender')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="email">Email <span class="text-danger">*</span></label>
                                                    <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $employee->email) }}" required>
                                                    @error('email')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="phone">Phone</label>
                                                    <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $employee->phone) }}">
                                                    @error('phone')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="dob">Date of Birth <span class="text-danger">*</span></label>
                                                    <input type="date" name="dob" id="dob" class="form-control @error('dob') is-invalid @enderror" value="{{ old('dob', $employee->dob) }}" required>
                                                    @error('dob')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="national_id">National ID <span class="text-danger">*</span></label>
                                                    <input type="text" name="national_id" id="national_id" class="form-control @error('national_id') is-invalid @enderror" value="{{ old('national_id', $employee->national_id) }}" required>
                                                    @error('national_id')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="department_id">Department <span class="text-danger">*</span></label>
                                                    <select name="department_id" id="department_id" class="form-control @error('department_id') is-invalid @enderror" required>
                                                        <option value="">Select Department</option>
                                                        @foreach($departments as $department)
                                                            <option value="{{ $department->department_id }}" {{ old('department_id', $employee->department_id) == $department->department_id ? 'selected' : '' }}>{{ $department->department_name }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('department_id')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="position_id">Position <span class="text-danger">*</span></label>
                                                    <select name="position_id" id="position_id" class="form-control @error('position_id') is-invalid @enderror" required>
                                                        <option value="">Select Position</option>
                                                        @foreach($positions as $position)
                                                            <option value="{{ $position->position_id }}" {{ old('position_id', $employee->position_id) == $position->position_id ? 'selected' : '' }}>{{ $position->position_title }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('position_id')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="employee_type">Employee Type <span class="text-danger">*</span></label>
                                                    <select name="employee_type" id="employee_type" class="form-control @error('employee_type') is-invalid @enderror" required>
                                                        <option value="">Select Employee Type</option>
                                                        <option value="full_time" {{ old('employee_type', $employee->employee_type) == 'full_time' ? 'selected' : '' }}>Full Time</option>
                                                        <option value="part_time" {{ old('employee_type', $employee->employee_type) == 'part_time' ? 'selected' : '' }}>Part Time</option>
                                                        <option value="contract" {{ old('employee_type', $employee->employee_type) == 'contract' ? 'selected' : '' }}>Contract</option>
                                                    </select>
                                                    @error('employee_type')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="status">Status <span class="text-danger">*</span></label>
                                                    <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                                                        <option value="">Select Status</option>
                                                        <option value="active" {{ old('status', $employee->status) == 'active' ? 'selected' : '' }}>Active</option>
                                                        <option value="inactive" {{ old('status', $employee->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                                        <option value="terminated" {{ old('status', $employee->status) == 'terminated' ? 'selected' : '' }}>Terminated</option>
                                                    </select>
                                                    @error('status')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="hire_date">Hire Date <span class="text-danger">*</span></label>
                                                    <input type="date" name="hire_date" id="hire_date" class="form-control @error('hire_date') is-invalid @enderror" value="{{ old('hire_date', $employee->hire_date) }}" required>
                                                    @error('hire_date')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="phone_number">Phone Number</label>
                                                    <input type="text" name="phone_number" id="phone_number" class="form-control @error('phone_number') is-invalid @enderror" value="{{ old('phone_number', $employee->phone_number) }}">
                                                    @error('phone_number')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="address">Address</label>
                                                    <textarea name="address" id="address" class="form-control @error('address') is-invalid @enderror">{{ old('address', $employee->address) }}</textarea>
                                                    @error('address')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="profile_photo">Profile Photo</label>
                                                    <div class="input-group">
                                                        <div class="custom-file">
                                                            <input type="file" name="profile_photo" id="profile_photo" class="custom-file-input @error('profile_photo') is-invalid @enderror" accept="image/*">
                                                            <label class="custom-file-label" for="profile_photo">Choose file...</label>
                                                        </div>
                                                    </div>
                                                    <small class="text-muted d-block mt-2">Accepted formats: JPEG, PNG, JPG, GIF (Max: 2MB)</small>
                                                    @error('profile_photo')
                                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                                    @enderror

                                                    @if($employee->profile_photo)
                                                        <div class="mt-3">
                                                            <label class="text-muted">Current Photo:</label>
                                                            <div>
                                                                <img id="current-photo" src="{{ asset('uploads/employees/' . $employee->profile_photo) }}" alt="Current Photo" style="max-width: 150px; max-height: 150px; border-radius: 4px; border: 1px solid #ddd; padding: 3px;">
                                                            </div>
                                                        </div>
                                                    @endif

                                                    <div id="photo-preview-container" class="mt-3" style="display: none;">
                                                        <label class="text-muted">Preview:</label>
                                                        <div>
                                                            <img id="photo-preview" src="" alt="Photo Preview" style="max-width: 150px; max-height: 150px; border-radius: 4px; border: 1px solid #28a745; padding: 3px;">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-sync-alt"></i> Update Employee
                                            </button>
                                            <button type="reset" class="btn btn-secondary">
                                                <i class="fas fa-redo"></i> Reset
                                            </button>
                                        </div>
                                    </form>
                                </div>
                                <!-- End Edit Tab -->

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

    // Image preview functionality for edit tab
    document.getElementById('profile_photo').addEventListener('change', function(e) {
        const file = e.target.files[0];
        const label = document.querySelector('.custom-file-label');

        if (file) {
            label.textContent = file.name;

            const reader = new FileReader();
            reader.onload = function(event) {
                const preview = document.getElementById('photo-preview');
                const container = document.getElementById('photo-preview-container');
                const currentPhoto = document.getElementById('current-photo');
                preview.src = event.target.result;
                container.style.display = 'block';
                if (currentPhoto) {
                    currentPhoto.style.opacity = '0.5';
                }
            };
            reader.readAsDataURL(file);
        } else {
            label.textContent = 'Choose file...';
            document.getElementById('photo-preview-container').style.display = 'none';
            const currentPhoto = document.getElementById('current-photo');
            if (currentPhoto) {
                currentPhoto.style.opacity = '1';
            }
        }
    });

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
