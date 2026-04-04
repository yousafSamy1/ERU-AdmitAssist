@extends('layouts.student')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-white p-4 text-center border-bottom-0 rounded-top-4">
                    <img src="/images/eru_logo.jpg" alt="ERU Logo" width="80" class="rounded-circle mb-3 shadow-sm border">
                    <h2 class="mb-0 fw-bold text-dark">Application Status Center</h2>
                    <p class="text-muted mb-0">Track your admission process and next steps here.</p>
                </div>
                <div class="card-body p-4 p-md-5 bg-light">
                    
                    <!-- Progress Timeline (Visual) -->
                    <div class="d-flex justify-content-between align-items-center mb-5 position-relative">
                        <div class="position-absolute top-50 start-0 w-100 border-top border-2 border-primary" style="z-index: 1;"></div>
                        
                        <!-- Step 1: Submitted -->
                        <div class="text-center position-relative" style="z-index: 2;">
                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center shadow" style="width: 50px; height: 50px; margin: 0 auto;">
                                <i data-feather="check"></i>
                            </div>
                            <small class="d-block mt-2 fw-bold">Submitted</small>
                        </div>

                        <!-- Step 2: Review (pending/accepted) -->
                        <div class="text-center position-relative" style="z-index: 2;">
                            <div class="rounded-circle d-flex align-items-center justify-content-center shadow {{ in_array($application->status, ['accepted', 'payment_pending', 'final_accepted']) ? 'bg-primary text-white' : 'bg-white text-muted border border-secondary' }}" style="width: 50px; height: 50px; margin: 0 auto;">
                                <i data-feather="file-text"></i>
                            </div>
                            <small class="d-block mt-2 fw-bold">Review</small>
                        </div>

                        <!-- Step 3: Payment (payment_pending) -->
                        <div class="text-center position-relative" style="z-index: 2;">
                            <div class="rounded-circle d-flex align-items-center justify-content-center shadow {{ in_array($application->status, ['payment_pending', 'final_accepted']) ? 'bg-primary text-white' : 'bg-white text-muted border border-secondary' }}" style="width: 50px; height: 50px; margin: 0 auto;">
                                <i data-feather="credit-card"></i>
                            </div>
                            <small class="d-block mt-2 fw-bold">Payment</small>
                        </div>

                        <!-- Step 4: Final Acceptance -->
                        <div class="text-center position-relative" style="z-index: 2;">
                            <div class="rounded-circle d-flex align-items-center justify-content-center shadow {{ $application->status == 'final_accepted' ? 'bg-success text-white' : 'bg-white text-muted border border-secondary' }}" style="width: 50px; height: 50px; margin: 0 auto;">
                                <i data-feather="award"></i>
                            </div>
                            <small class="d-block mt-2 fw-bold">Confirmed</small>
                        </div>
                    </div>

                    <!-- Dynamic Status Alert Box -->
                    <div class="alert shadow-sm border-0 rounded-4 p-4 text-center
                        {{ $application->status == 'pending' ? 'alert-warning text-dark' : '' }}
                        {{ $application->status == 'accepted' ? 'alert-info' : '' }}
                        {{ $application->status == 'payment_pending' ? 'alert-secondary' : '' }}
                        {{ $application->status == 'final_accepted' ? 'alert-success text-dark' : '' }}
                        {{ $application->status == 'rejected' ? 'alert-danger' : '' }}
                    ">
                        
                        @if($application->status == 'pending')
                            <h4 class="fw-bold"><i data-feather="clock" class="me-2 mb-1"></i> Application Under Review</h4>
                            <p class="mb-0">Your application has been received and is currently being evaluated by the admission office. Please check back later.</p>
                        @elseif($application->status == 'rejected')
                            <h4 class="fw-bold text-danger"><i data-feather="x-circle" class="me-2 mb-1"></i> Application Rejected</h4>
                            <p class="mb-0 text-dark">Unfortunately, your application was not accepted at this time.</p>
                            @if($application->admin_message)
                                <hr>
                                <p class="mb-0 fw-bold">Admin Message: {{ $application->admin_message }}</p>
                            @endif
                        @elseif($application->status == 'accepted')
                            <h4 class="fw-bold"><i data-feather="check-circle" class="me-2 mb-1"></i> Administratively Accepted!</h4>
                            <p>Congratulations, your documents have been verified. The next step is to pay the admission fees and upload your payment receipt.</p>
                            @if($application->admin_message)
                                <div class="bg-white p-3 rounded-3 shadow-sm mb-3">
                                    <h6 class="fw-bold m-0"><i data-feather="message-square" class="me-1"></i> Message from Admin:</h6>
                                    <p class="m-0 mt-1 text-muted">{{ $application->admin_message }}</p>
                                </div>
                            @endif

                            <!-- Upload Payment Form -->
                            <form action="{{ route('student.application.payment') }}" method="POST" enctype="multipart/form-data" class="bg-white p-4 rounded-3 shadow-sm text-start mt-4">
                                @csrf
                                <label class="form-label fw-bold"><i data-feather="upload-cloud" class="me-1"></i> Upload Payment Receipt *</label>
                                <input type="file" name="payment_receipt" class="form-control mb-3" required accept="image/*,application/pdf">
                                <button type="submit" class="btn btn-primary w-100 fw-bold rounded-pill shadow">Upload Document</button>
                            </form>
                        @elseif($application->status == 'payment_pending')
                            <h4 class="fw-bold"><i data-feather="loader" class="me-2 mb-1"></i> Payment Verification in Progress</h4>
                            <p class="mb-0">You have successfully uploaded your payment receipt. The finance department is reviewing it.</p>
                        @elseif($application->status == 'final_accepted')
                            <h3 class="fw-bold text-success"><i data-feather="award" class="me-2 mb-1 text-success"></i> Final Admission Confirmed!</h3>
                            <div class="bg-white p-4 rounded-3 shadow-sm mt-3">
                                <h5 class="fw-bold border-bottom pb-2 text-primary">🎉 Welcome to ERU!</h5>
                                <p class="mb-3 fs-5">Please visit the university campus within the next <strong>3 Days</strong> to collect your University ID card and complete your enrollment files physically.</p>
                                @if($application->admin_message)
                                    <p class="mb-0 text-muted fst-italic">"{{ $application->admin_message }}"</p>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
