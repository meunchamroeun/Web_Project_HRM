@extends('backend.layouts.master')
@section('title','View-Position')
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
            <h1 class="m-0">Position Details</h1>
          </div>
          <div class="col-sm-6 text-right">
            <a href="{{ route('positions.index') }}" class="btn btn-outline-primary">
              <i class="fas fa-arrow-left"></i> Back
            </a>
          </div>
        </div>

        <div class="card">
          <div class="card-header">
            <h3 class="card-title">
              <i class="fas fa-briefcase mr-2"></i>Information
            </h3>
          </div>

          <div class="card-body">
            <div class="row mb-3">
              <div class="col-md-6">
                <div class="form-group mb-0">
                  <label class="text-muted mb-1">Position Title</label>
                  <p class="mb-0 font-weight-bold">{{ $position->position_title }}</p>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group mb-0">
                  <label class="text-muted mb-1">Level</label>
                  <p class="mb-0 font-weight-bold">{{ $position->level ?: 'N/A' }}</p>
                </div>
              </div>
            </div>

            <div class="row mb-3">
              <div class="col-md-6">
                <div class="form-group mb-0">
                  <label class="text-muted mb-1">Department</label>
                  <p class="mb-0 font-weight-bold">{{ $position->department->department_name ?? 'N/A' }}</p>
                </div>
            <div class="row mb-3">
              <div class="col-md-6">
                <div class="form-group mb-0">
                  <label class="text-muted mb-1">Managerial</label>
                  <div>
                    @if($position->is_managerial)
                      <span class="badge badge-success p-2"><i class="fas fa-check-circle mr-1"></i> Yes</span>
                    @else
                      <span class="badge badge-secondary p-2"><i class="fas fa-times-circle mr-1"></i> No</span>
                    @endif
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group mb-0">
                  <label class="text-muted mb-1">Position Photo</label>
                  <div>
                    @if($position->photo)
                      <img src="{{ asset('uploads/positions/' . $position->photo) }}" alt="Position Photo" style="max-width: 200px; max-height: 200px; border-radius: 4px; border: 1px solid #ddd; padding: 3px;">
                    @else
                      <span class="text-muted">No photo uploaded</span>
                    @endif
                  </div>
                </div>
              </div>
            </div>

            <div class="row mb-3">
              <div class="col-md-12">
                <label class="text-muted mb-1">Description</label>
                <div class="border rounded p-3 bg-light">
                  <p class="mb-0">{{ $position->description ?: '—' }}</p>
                </div>
              </div>
            </div>

            <div class="row mb-3">
              <div class="col-md-6">
                <label class="text-muted mb-1">Created</label>
                <p class="mb-0">{{ optional($position->created_at)->format('M d, Y H:i') }}</p>
              </div>
              <div class="col-md-6">
                <label class="text-muted mb-1">Updated</label>
                <p class="mb-0">{{ optional($position->updated_at)->format('M d, Y H:i') }}</p>
              </div>
            </div>
          </div>

          <div class="card-footer d-flex justify-content-between">
            <div>
              <a href="{{ route('positions.edit', $position) }}" class="btn btn-outline-primary">
                <i class="far fa-edit"></i> Edit
              </a>
              <button type="button" class="btn btn-outline-danger ml-2 delete-position-btn" data-id="{{ $position->position_id }}" data-name="{{ $position->position_title }}">
                <i class="fas fa-trash-alt"></i> Delete
              </button>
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

