@extends('admin.admin_dashboard')

@section('admin')
<div class="page-content">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Application Details: #APP-{{ str_pad($application->id, 4, '0', STR_PAD_LEFT) }}</h4>
        <a href="{{ route('admin.applications.index') }}" class="btn btn-outline-secondary">
            <i data-feather="arrow-left" class="icon-sm"></i> Back to List
        </a>
    </div>

    @if(session('message'))
        <div class="alert alert-{{ session('alert-type') }} alert-dismissible fade show">
            {{ session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        <!-- Application Details Data -->
        <div class="col-md-8">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white pb-0">
                    <h5 class="fw-bold text-primary border-bottom pb-2">1. Personal Information</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">Full Name:</div>
                        <div class="col-sm-8 fw-bold">{{ $application->first_name }} {{ $application->middle_name }} {{ $application->last_name }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">Date of Birth & Gender:</div>
                        <div class="col-sm-8">{{ $application->dob }} | {{ $application->gender }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">Nationality & Residence:</div>
                        <div class="col-sm-8">{{ $application->nationality }} | {{ $application->city }}, {{ $application->country_of_residence }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">Contact Info:</div>
                        <div class="col-sm-8">{{ $application->phone_number }} | {{ $application->email_address }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">Emergency Contact:</div>
                        <div class="col-sm-8">{{ $application->emergency_contact_name }} ({{ $application->emergency_contact_phone }})</div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white pb-0">
                    <h5 class="fw-bold text-primary border-bottom pb-2">2. Academic Information</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">Applying For:</div>
                        <div class="col-sm-8 fw-bold">{{ $application->preferred_faculty }} - {{ $application->major_applied_for }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">High School:</div>
                        <div class="col-sm-8">{{ $application->high_school_name }} ({{ $application->high_school_country }}) - Grad: {{ $application->high_school_graduation_year }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">Certificate & Score:</div>
                        <div class="col-sm-8 fw-bold text-success">{{ $application->high_school_certificate_type }} | Score: {{ $application->high_school_score }}</div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white pb-0">
                    <h5 class="fw-bold text-primary border-bottom pb-2">3. Uploaded Documents</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tbody>
                                @php
                                    $docs = [
                                        'Personal Photo' => $application->personal_photo,
                                        'National ID (Front)' => $application->national_id_front,
                                        'National ID (Back)' => $application->national_id_back,
                                        'Birth Certificate' => $application->birth_certificate,
                                        'High School Certificate' => $application->high_school_certificate,
                                        'High School Transcript' => $application->high_school_transcript,
                                        'Passport Copy' => $application->passport_copy,
                                        'Student Visa' => $application->student_visa,
                                        'Translated HS Cert' => $application->translated_high_school_certificate,
                                        'Equivalency' => $application->certificate_equivalency,
                                        'English Cert' => $application->english_language_certificate,
                                        'Medical Check' => $application->medical_check_report,
                                        'Military Form (2/6)' => $application->military_status_document,
                                    ];
                                @endphp

                                @foreach($docs as $label => $path)
                                    @if($path)
                                    <tr>
                                        <td width="50%">{{ $label }}</td>
                                        <td class="text-center">
                                            <a href="{{ asset($path) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                <i data-feather="external-link" class="icon-sm"></i> View / Download
                                            </a>
                                        </td>
                                    </tr>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action / Status Panel -->
        <div class="col-md-4">
            
            @if($application->status === 'payment_pending')
                <div class="card shadow-sm border-0 bg-info bg-opacity-10 mb-4 border-start border-info border-5">
                    <div class="card-body">
                        <h5 class="text-info fw-bold mb-3"><i data-feather="credit-card"></i> Payment Review</h5>
                        <p class="small text-muted mb-3">Student has uploaded their payment receipt. Please verify it to grant final admission.</p>
                        
                        @if($application->payment_receipt)
                            <a href="{{ asset($application->payment_receipt) }}" target="_blank" class="btn btn-info w-100 text-white mb-4 shadow-sm">
                                <i data-feather="download" class="icon-sm"></i> View Payment Receipt
                            </a>
                        @endif

                        <form action="{{ route('admin.applications.payment.confirm', $application->id) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-bold">Acceptance Message (Optional)</label>
                                <textarea name="admin_message" class="form-control" rows="3" placeholder="Default: Please visit campus within 3 days..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-success w-100 fw-bold shadow-sm" onclick="return confirm('Confirm payment and grant final admission?')">
                                <i data-feather="check-circle" class="icon-sm"></i> Confirm Payment & Accept
                            </button>
                        </form>
                    </div>
                </div>
            @endif

            <div class="card shadow-sm border-0">
                <div class="card-header bg-white">
                    <h5 class="fw-bold mb-0">Decision Panel</h5>
                </div>
                <div class="card-body">
                    <p class="mb-2 text-muted fw-bold">Current Status:</p>
                    <div class="mb-4">
                        @if($application->status == 'pending')
                            <span class="badge bg-warning text-dark px-3 py-2 fs-6">Pending Review</span>
                        @elseif($application->status == 'accepted')
                            <span class="badge bg-info text-dark px-3 py-2 fs-6">Awaiting Payment</span>
                        @elseif($application->status == 'payment_pending')
                            <span class="badge bg-secondary px-3 py-2 fs-6">Payment Processing</span>
                        @elseif($application->status == 'final_accepted')
                            <span class="badge bg-success px-3 py-2 fs-6">Final Approved</span>
                        @elseif($application->status == 'rejected')
                            <span class="badge bg-danger px-3 py-2 fs-6">Rejected</span>
                        @endif
                    </div>

                    @if(in_array($application->status, ['pending', 'rejected']))
                        <form action="{{ route('admin.applications.status.update', $application->id) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-bold">Admin Message / Feedback</label>
                                <textarea name="admin_message" class="form-control" rows="4" placeholder="Reason for rejection or instructions for acceptance...">{{ $application->admin_message }}</textarea>
                            </div>
                            
                            <div class="d-grid gap-2">
                                <button type="submit" name="status" value="accepted" class="btn btn-primary fw-bold">
                                    <i data-feather="check" class="icon-sm"></i> Accept Application
                                </button>
                                <button type="submit" name="status" value="rejected" class="btn btn-outline-danger">
                                    <i data-feather="x" class="icon-sm"></i> Reject Application
                                </button>
                            </div>
                        </form>
                    @elseif($application->status == 'final_accepted')
                        <div class="alert alert-success">
                            <i data-feather="award" class="me-2"></i> This student has been fully admitted and is expected on campus.
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
