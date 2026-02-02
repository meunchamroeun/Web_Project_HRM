@extends('backend.layouts.master')
@section('title','Position')
@section('pos_menu-open','menu-open')
@section('pos_active','active')
@section('main-content')
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">

    <!-- Main content -->
    <section class="content-header">
      <div class="container-fluid">
      <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Position</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item active">
                <a href="{{ route('positions.create') }}" class="btn btn-outline-primary">
                  <i class="fas fa-plus-circle"></i> Add Position
                </a>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
            <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-briefcase mr-2"></i> Position List
                </h3>
            </div>
              <!-- /.card-header -->
              <div class="card-body">
                @if(session('toast_success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('toast_success') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover">
                      <thead>
                        <tr>
                          <th style="width: 10px">#</th>
                          <th>Photo</th>
                          <th>Position Title</th>
                          <th>Description</th>
                          <th>Level</th>
                          <th>Department</th>
                          <th>Managerial</th>
                          <th>Created At</th>
                          <th style="width: 15%;">Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        @if($positions->isEmpty())
                            <tr>
                                <td colspan="9" class="text-danger text-center">No Data found!</td>
                            </tr>
                        @else

                            @foreach($positions as $key => $position)
                                <tr>
                                    <td>{{ $positions->firstItem() + $key }}</td>
                                    <td>
                                        @if($position->photo)
                                            <img src="{{ asset('uploads/positions/' . $position->photo) }}" alt="Position Photo" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                                        @else
                                            <span class="badge badge-secondary">No Photo</span>
                                        @endif
                                    </td>
                                    <td>{{ $position->position_title }}</td>
                                    <td>{{ Str::limit($position->description, 50) }}</td>
                                    <td>{{ $position->level ?: 'N/A' }}</td>
                                    <td>{{ $position->department->department_name ?? 'N/A' }}</td>
                                    <td>
                                      <button type="button" class="btn btn-block btn-{{ $position->is_managerial ? 'success' : 'danger' }} btn-sm">{{ $position->is_managerial ? 'Yes' : 'No' }} </button>
                                    </td>
                                    <td>{{ $position->created_at->format('Y-m-d H:i:s') }}</td>
                                    <td>
                                      <a href="{{ route('positions.show', $position) }}" class="btn btn-outline-info btn-sm" title="View"><i class="fas fa-eye"></i></a>
                                      <a href="{{ route('positions.edit', $position) }}" class="btn btn-outline-primary btn-sm" title="Edit"><i class="far fa-edit"></i></a>
                                      <button type="button" class="btn btn-outline-danger btn-sm delete-position-btn" title="Delete" data-id="{{ $position->position_id }}" data-name="{{ $position->position_title }}">
                                        <i class="fas fa-trash-alt"></i>
                                      </button>
                                    </td>
                                </tr>
                            @endforeach
                        @endif

                      </tbody>
                    </table>
                </div>
              </div>
              <!-- /.card-body -->
              <div class="card-footer clearfix">
    <div class="float-right">
        {{ $positions->links('pagination::bootstrap-4') }}
    </div>
</div>

            </div>
      </div><!-- /.container-fluid -->
    </section>


  </div>

  <!-- Hidden form for delete operations -->
  <form id="delete-form" method="POST" style="display: none;">
      @csrf
      @method('DELETE')
  </form>

@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $(document).on('click', '.delete-position-btn', function() {
        const positionId = $(this).data('id');
        const positionName = $(this).data('name');

        if (confirm('Are you sure you want to delete the position: ' + positionName + '?')) {
            const form = document.getElementById('delete-form');
            form.action = '/positions/' + positionId;
            form.submit();
        }
    });
});
</script>
@endpush
