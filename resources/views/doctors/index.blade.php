@extends('layouts.app')
@section('title', 'Doctors')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="bi bi-person-badge me-2"></i>Doctor Manager</h4>
    <a href="{{ route('doctors.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i> Add Doctor
    </a>
</div>

<div class="row g-3">
    @forelse($doctors as $doctor)
    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h5 class="card-title mb-1">{{ $doctor->full_name }}</h5>
                <p class="text-muted mb-2"><i class="bi bi-briefcase-medical me-1"></i>{{ $doctor->specialization }}</p>
                <p class="mb-1 small"><i class="bi bi-telephone me-1"></i>{{ $doctor->phone }}</p>
                <p class="mb-2 small"><i class="bi bi-cash me-1"></i>₱{{ number_format($doctor->consultation_fee, 2) }}</p>
                <span class="badge bg-{{ $doctor->is_active ? 'success' : 'secondary' }}">
                    {{ $doctor->is_active ? 'Active' : 'Inactive' }}
                </span>
                <span class="badge bg-info ms-1">{{ $doctor->appointments_count }} appts</span>
            </div>
            <div class="card-footer bg-transparent">
                <a href="{{ route('doctors.show', $doctor) }}" class="btn btn-sm btn-outline-primary">View</a>
                <a href="{{ route('doctors.edit', $doctor) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12"><p class="text-muted text-center">No doctors added yet.</p></div>
    @endforelse
</div>
@endsection