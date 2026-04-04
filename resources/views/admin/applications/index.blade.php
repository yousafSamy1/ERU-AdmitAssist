@extends('admin.admin_dashboard')

@section('admin')
<div class="page-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">University Applications</h4>
    </div>

    @if(session('message'))
        <div class="alert alert-{{ session('alert-type') }} alert-dismissible fade show" role="alert">
            {{ session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table id="dataTableExample" class="table table-hover align-middle">
                    <thead class="bg-light">
                        <tr>
                            <th>ID</th>
                            <th>Applicant Name</th>
                            <th>Major/Faculty</th>
                            <th>Nationality</th>
                            <th>Status</th>
                            <th>Applied At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($applications as $app)
                        <tr>
                            <td>#APP-{{ str_pad($app->id, 4, '0', STR_PAD_LEFT) }}</td>
                            <td class="fw-bold">{{ $app->first_name }} {{ $app->last_name }}</td>
                            <td>{{ $app->major_applied_for }} <br> <small class="text-muted">{{ $app->preferred_faculty }}</small></td>
                            <td>{{ $app->nationality }}</td>
                            <td>
                                @if($app->status == 'pending')
                                    <span class="badge bg-warning text-dark">Pending Review</span>
                                @elseif($app->status == 'accepted')
                                    <span class="badge bg-info text-dark">Awaiting Payment</span>
                                @elseif($app->status == 'payment_pending')
                                    <span class="badge bg-secondary">Payment Processing</span>
                                @elseif($app->status == 'final_accepted')
                                    <span class="badge bg-success">Final Approved</span>
                                @elseif($app->status == 'rejected')
                                    <span class="badge bg-danger">Rejected</span>
                                @endif
                            </td>
                            <td>{{ $app->created_at->format('d M Y, h:i A') }}</td>
                            <td>
                                <a href="{{ route('admin.applications.show', $app->id) }}" class="btn btn-sm btn-primary rounded-pill px-3">
                                    <i data-feather="eye" class="icon-sm"></i> View Details
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
