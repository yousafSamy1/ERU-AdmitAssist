@extends('layouts.student')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        
        <!-- Flash Messages -->
        @if(Session::has('message'))
        <div class="alert alert-{{ Session::get('alert-type') == 'error' ? 'danger' : 'success' }} alert-dismissible fade show mb-4 rounded-4 shadow-sm" role="alert">
            {{ Session::get('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        <div class="card border-0 shadow-lg mb-5" style="border-radius: 35px; overflow: hidden; background: white;">
            <div class="card-header border-0 p-5 text-center position-relative" style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);">
                <div class="position-relative d-inline-block mb-4">
                    <img id="showImage" class="rounded-circle border border-4 border-white shadow-lg" 
                         src="{{ (!empty($user->photo)) ? url('upload/admin_images/'.$user->photo) : url('upload/no_image.jpg') }}" 
                         style="width: 150px; height: 150px; object-fit: cover;" alt="profile">
                    <label for="image" class="position-absolute bottom-0 end-0 bg-primary border border-white border-2 rounded-circle p-2 cursor-pointer" style="transform: translate(-5px, -5px); cursor: pointer;">
                        <i data-feather="camera" class="text-white icon-sm"></i>
                    </label>
                </div>
                <h1 class="fw-bold mb-1" style="color: #003366;">{{ $user->name }}</h1>
                <p class="text-muted fs-5 mb-0">{{ $user->email }}</p>
            </div>
            
            <div class="card-body p-5">
                <form method="POST" action="{{ route('student.profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="file" name="photo" id="image" style="display: none;">

                    <div class="row g-4">
                        <!-- Basic Info Section -->
                        <div class="col-12 border-bottom pb-4 mb-2">
                            <h5 class="fw-bold mb-4 d-flex align-items-center" style="color: #003366;">
                                <i data-feather="user" class="me-2 icon-sm"></i> Personal Information
                            </h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label text-muted small fw-bold">Full Name</label>
                                    <input type="text" name="name" class="form-control rounded-pill px-4 py-2" value="{{ $user->name }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-muted small fw-bold">Email Address (Read-only)</label>
                                    <input type="email" class="form-control rounded-pill px-4 py-2 bg-light" value="{{ $user->email }}" readonly>
                                </div>
                            </div>
                        </div>

                        <!-- Security Section -->
                        <div class="col-12">
                            <h5 class="fw-bold mb-4 d-flex align-items-center" style="color: #003366;">
                                <i data-feather="lock" class="me-2 icon-sm"></i> Security & Password
                            </h5>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label text-muted small fw-bold">Current Password</label>
                                    <input type="password" name="current_password" class="form-control rounded-pill px-4 py-2" placeholder="Required for new password">
                                    @error('current_password') <span class="text-danger small">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label text-muted small fw-bold">New Password</label>
                                    <input type="password" name="new_password" class="form-control rounded-pill px-4 py-2" placeholder="Enter new password">
                                    @error('new_password') <span class="text-danger small">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label text-muted small fw-bold">Confirm New Password</label>
                                    <input type="password" name="new_password_confirmation" class="form-control rounded-pill px-4 py-2" placeholder="Confirm new password">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-5 text-center">
                        <button type="submit" class="btn btn-primary px-5 py-3 rounded-pill fw-bold shadow" style="background: #003366; border: none;">
                            Update Profile Settings
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="text-center">
            <a href="{{ route('student.dashboard') }}" class="btn btn-link text-primary fw-bold text-decoration-none d-inline-flex align-items-center">
                <i data-feather="arrow-left" class="me-2 icon-sm"></i> Return to AI Advisor
            </a>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('image').addEventListener('change', function(e) {
        var file = e.target.files[0];
        if (!file) return;
        var reader = new FileReader();
        reader.onload = function(ev) {
            document.getElementById('showImage').src = ev.target.result;
        };
        reader.readAsDataURL(file);
    });
</script>
@endpush

<style>
    .rounded-4 { border-radius: 20px !important; }
    .cursor-pointer { cursor: pointer; }
    .form-control:focus {
        border-color: #003366;
        box-shadow: 0 0 0 0.25rem rgba(0, 51, 102, 0.1);
    }
</style>
@endsection
