@extends('backend.layouts.master')
@section('title','Employees')
@section('e_menu-open','menu-open')
@section('e_active','active')
@section('main-content')
  <style>
    .employee-index .table th,
    .employee-index .table td {
      vertical-align: middle;
    }

    .employee-index .action-buttons {
      display: flex;
      flex-wrap: wrap;
      gap: 0.25rem;
    }

    @media (max-width: 767.98px) {
      .employee-index .card-tools {
        float: none;
        margin-top: 0.75rem;
      }

      .employee-index .card-tools .btn {
        width: 100%;
      }
    }
  </style>
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper employee-index">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Employees</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('dashboard.index') }}">Home</a></li>
              <li class="breadcrumb-item active">Employees</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Employee List</h3>
                <div class="card-tools">
                  <a href="{{ route('employees.create') }}" class="btn btn-primary btn-sm">Add New Employee</a>
                </div>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                @if(session('success'))
                  <div class="alert alert-success">
                    {{ session('success') }}
                  </div>
                @endif

                <div class="table-responsive">
                <table class="table table-bordered table-hover table-sm mb-0">
                  <thead>
                    <tr>
                      <th class="text-nowrap">ID</th>
                      <th class="text-nowrap">Photo</th>
                      <th class="text-nowrap">Full Name</th>
                      <th class="text-nowrap">Email</th>
                      <th class="text-nowrap">Gender</th>
                      <th class="text-nowrap d-none d-lg-table-cell">Date Of Birth</th>
                        <th class="text-nowrap d-none d-lg-table-cell">National</th>
                      <th class="text-nowrap">Position</th>
                      <th class="text-nowrap d-none d-md-table-cell">Department</th>
                      <th class="text-nowrap d-none d-lg-table-cell">Employee Type</th>
                      <th class="text-nowrap">Status</th>
                      <th class="text-nowrap">Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    @forelse($employees as $employee)
                    <tr>
                      <td>{{ $employee->employee_id }}</td>
                      <td>
                        @if($employee->profile_photo)
                          <img src="{{ asset('uploads/employees/' . $employee->profile_photo) }}" alt="{{ $employee->full_name }}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 50%;">
                        @else
                          <div style="width: 50px; height: 50px; background-color: #6c757d; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">
                            {{ strtoupper(substr($employee->full_name, 0, 1)) }}
                          </div>
                        @endif
                      </td>
                      <td>{{ $employee->full_name }}</td>
                      <td class="text-break">{{ $employee->email }}</td>
                      <td>{{ ucfirst($employee->gender) }}</td>
                      <td class="d-none d-lg-table-cell">{{ $employee->dob?->format('d-m-Y') ?? 'N/A' }}</td>
                        <td class="d-none d-lg-table-cell">{{ $employee->national_id }}</td>
                      <td>{{ $employee->position ? $employee->position->position_title : 'N/A' }}</td>
                      <td class="d-none d-md-table-cell">{{ $employee->department ? $employee->department->department_name : 'N/A' }}</td>
                      <td class="d-none d-lg-table-cell">
                        <span class="badge badge-info">
                          {{ str_replace('_', ' ', ucwords($employee->employee_type, '_')) }}
                        </span>
                      </td>
                      <td>
                        <span class="badge badge-{{ $employee->status == 'active' ? 'success' : ($employee->status == 'inactive' ? 'warning' : 'danger') }} badge-pill">
                          {{ ucfirst($employee->status) }}
                        </span>
                      </td>
                      <td>
                        <div class="action-buttons" aria-label="Employee Actions">
                          <a href="{{ route('employees.show', $employee->employee_id) }}" class="btn btn-sm btn-outline-info" title="View">
                            <i class="fas fa-eye"></i>
                          </a>
                          <a href="{{ route('employees.edit', $employee->employee_id) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                            <i class="fas fa-edit"></i>
                          </a>
                          <button type="button" class="btn btn-sm btn-outline-danger delete-employee-btn" title="Delete" data-id="{{ $employee->employee_id }}" data-name="{{ $employee->full_name }}" data-email="{{ $employee->email }}">
                            <i class="fas fa-trash"></i>
                          </button>
                        </div>
                      </td>
                    </tr>
                    @empty
                    <tr>
                      <td colspan="12" class="text-center">No employees found</td>
                    </tr>
                    @endforelse
                  </tbody>
                </table>
                </div>

                <!-- Pagination -->
                {{ $employees->links() }}
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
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
