@extends('backend.layouts.master')
@section('title','Edit-Position')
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
                    <h1 class="m-0">Edit Position</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item active">
                            <a href="{{ route('positions.index') }}" type="button" class="btn btn-block bg-gradient-primary">
                                <i class="fas fa-arrow-left"></i> Back
                            </a>
                        </li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->

        <!-- Main content -->
        <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-primary">

                        <div class="card-header">
                            <h3 class="card-title">Edit Position Form</h3>
                        </div>

                        <!-- form start -->
                        <form action="{{ route('positions.update', $position) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="card-body">

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="position_title">Position Title *</label>
                                            <input type="text" name="position_title" id="position_title" class="form-control" placeholder="Enter position title" value="{{ old('position_title', $position->position_title) }}" required>
                                            @error('position_title')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="level">Level</label>
                                            <input type="text" name="level" id="level" class="form-control" placeholder="e.g., Junior, Senior, Manager" value="{{ old('level', $position->level) }}">
                                            @error('level')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="department_id">Department *</label>
                                            <select name="department_id" id="department_id" class="form-control" required>
                                                <option value="">Select Department</option>
                                                @foreach($departments as $department)
                                                    <option value="{{ $department->department_id }}"
                                                        {{ old('department_id', $position->department_id) == $department->department_id ? 'selected' : '' }}>
                                                        {{ $department->department_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('department_id')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="is_managerial">Managerial Position</label>
                                            <div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="is_managerial" id="is_managerial_yes" value="1" {{ old('is_managerial', $position->is_managerial) == '1' || $position->is_managerial ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="is_managerial_yes">Yes</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="is_managerial" id="is_managerial_no" value="0" {{ old('is_managerial', $position->is_managerial) == '0' || !$position->is_managerial ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="is_managerial_no">No</label>
                                                </div>
                                            </div>
                                            @error('is_managerial')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="photo">Position Photo</label>
                                            <div class="input-group">
                                                <div class="custom-file">
                                                    <input type="file" name="photo" id="photo" class="custom-file-input" accept="image/*">
                                                    <label class="custom-file-label" for="photo">Choose file...</label>
                                                </div>
                                            </div>
                                            <small class="text-muted d-block mt-2">Accepted formats: JPEG, PNG, JPG, GIF (Max: 2MB)</small>
                                            @error('photo')
                                                <small class="text-danger d-block">{{ $message }}</small>
                                            @enderror

                                            @if($position->photo)
                                                <div class="mt-3">
                                                    <label class="text-muted">Current Photo:</label>
                                                    <div>
                                                        <img id="current-photo" src="{{ asset('uploads/positions/' . $position->photo) }}" alt="Current Photo" style="max-width: 150px; max-height: 150px; border-radius: 4px; border: 1px solid #ddd; padding: 3px;">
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
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="description">Description</label>
                                            <textarea class="form-control" name="description" id="description" rows="4" placeholder="Enter description">{{ old('description', $position->description) }}</textarea>
                                            @error('description')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <!-- /.card-body -->

                            <div class="card-footer text-right">
                                <button type="submit" class="btn btn-primary">
                                    <i class="far fa-save"></i> UPDATE
                                </button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div><!-- /.container-fluid -->
        </section>
        </div><!-- /.container-fluid -->
    </section>

  </div>

@endsection

@push('scripts')
<script>
    // Image preview functionality
    document.getElementById('photo').addEventListener('change', function(e) {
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
</script>
@endpush

