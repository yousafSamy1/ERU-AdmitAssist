@extends('admin.admin_dashboard')
@section('admin')
<div class="page-content">
<div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
    <h4 class="mb-0"><i data-feather="users" class="me-2"></i>Manage Students</h4>
</div>

{{-- Search / Filter --}}
<div class="card mb-3 shadow-sm" style="border-radius: 15px;">
<div class="card-body py-3">
<form method="GET" class="row g-2 align-items-center">
    <div class="col-md-4">
        <input name="search" class="form-control" placeholder="Search name or email..." value="{{ request('search') }}">
    </div>
    <div class="col-md-3">
        <select name="role" class="form-select">
            <option value="">All Roles</option>
            <option value="student" @selected(request('role')=='student')>Student</option>
            <option value="admin" @selected(request('role')=='admin')>Admin</option>
        </select>
    </div>
    <div class="col-auto"><button class="btn btn-primary px-4">Filter</button></div>
    <div class="col-auto"><a href="{{ route('admin.users') }}" class="btn btn-outline-secondary">Reset</a></div>
</form>
</div>
</div>

<div class="card shadow-sm" style="border-radius: 15px; overflow: hidden;">
<div class="card-body p-0">
<div class="table-responsive">
<table class="table table-hover mb-0">
<thead class="bg-light">
    <tr>
        <th class="ps-4">#</th>
        <th>Student Name</th>
        <th>Email</th>
        <th>Role</th>
        <th>Status</th>
        <th>Joined</th>
        <th class="text-end pe-4">Actions</th>
    </tr>
</thead>
<tbody>
@forelse($users as $u)
<tr>
    <td class="ps-4">{{ $loop->iteration }}</td>
    <td>
        <div class="d-flex align-items-center gap-2">
            @if($u->photo)
            <img src="{{ asset('upload/admin_images/'.$u->photo) }}" style="width:35px;height:35px;border-radius:50%;object-fit:cover">
            @else
            <div style="width:35px;height:35px;border-radius:50%;background:#003366;display:flex;align-items:center;justify-content:center;color:#fff;font-size:.8rem;font-weight:700">{{ strtoupper(substr($u->name,0,1)) }}</div>
            @endif
            <span class="fw-bold">{{ $u->name }}</span>
        </div>
    </td>
    <td>{{ $u->email }}</td>
    <td>
        <span class="badge {{ $u->role == 'admin' ? 'bg-danger' : 'bg-primary' }} rounded-pill px-3">{{ ucfirst($u->role) }}</span>
    </td>
    <td>
        <span class="dot {{ $u->status == 'active' ? 'bg-success' : 'bg-warning' }} me-1"></span>
        {{ ucfirst($u->status) }}
    </td>
    <td>{{ $u->created_at->format('d M Y') }}</td>
    <td class="text-end pe-4">
        <a href="{{ route('admin.users.edit', $u->id) }}" class="btn btn-outline-info btn-sm me-1"><i data-feather="edit-2" style="width:14px"></i></a>
        @if($u->id !== Auth::id())
        <form method="POST" action="{{ route('admin.users.delete', $u->id) }}" class="d-inline" onsubmit="return confirm('Scale back? This will permanently delete this student records.')">
            @csrf @method('DELETE')
            <button class="btn btn-outline-danger btn-sm"><i data-feather="trash-2" style="width:14px"></i></button>
        </form>
        @endif
    </td>
</tr>
@empty
<tr><td colspan="7" class="text-center text-muted py-5">No records found.</td></tr>
@endforelse
</tbody>
</table>
</div>
</div>
@if($users->hasPages())
<div class="card-footer bg-white border-0">{{ $users->appends(request()->query())->links() }}</div>
@endif
</div>
</div>

<style>
    .dot { width: 10px; height: 10px; border-radius: 50%; display: inline-block; }
</style>
@endsection
