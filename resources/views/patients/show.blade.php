@extends('layouts.app')
@section('title', 'Patient Profile')
@section('content')
<div class="d-flex align-items-center mb-4">
    <a href="{{ route('patients.index') }}" class="btn btn-sm btn-outline-secondary me-3">
        <i class="bi bi-arrow-left"></i>
    </a>
    <h4 class="mb-0">{{ $patient->full_name }}</h4>
    <a href="{{ route('patients.edit', $patient) }}" class="btn btn-sm btn-primary ms-auto">
        <i class="bi bi-pencil me-1"></i>Edit
    </a>
</div>

<div class="row g-3">
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white"><i class="bi bi-person me-2"></i>Personal Info</div>
            <div class="card-body">
                <table class="table table-borderless table-sm mb-0">
                    <tr><th width="40%">Age</th><td>{{ $patient->age }} yrs old</td></tr>
                    <tr><th>Gender</th><td>{{ $patient->gender }}</td></tr>
                    <tr><th>Blood Type</th><td>{{ $patient->blood_type ?? '—' }}</td></tr>
                    <tr><th>Phone</th><td>{{ $patient->phone }}</td></tr>
                    <tr><th>Email</th><td>{{ $patient->email ?? '—' }}</td></tr>
                    <tr><th>Address</th><td>{{ $patient->address ?? '—' }}</td></tr>
                    <tr><th>Allergies</th><td>{{ $patient->allergies ?? 'None' }}</td></tr>
                </table>
            </div>
        </div>
        <div class="card shadow-sm mt-3">
            <div class="card-header bg-warning text-dark"><i class="bi bi-telephone me-2"></i>Emergency Contact</div>
            <div class="card-body">
                <p class="mb-1"><strong>{{ $patient->emergency_contact_name ?? '—' }}</strong></p>
                <p class="mb-1">{{ $patient->emergency_contact_phone ?? '' }}</p>
                <p class="mb-0 text-muted">{{ $patient->emergency_contact_relation ?? '' }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-7">
        <div class="card shadow-sm mb-3">
            <div class="card-header"><i class="bi bi-journal-medical me-2"></i>Medical History</div>
            <div class="card-body">
                <p>{{ $patient->medical_history ?? 'No medical history recorded.' }}</p>
            </div>
        </div>
        <div class="card shadow-sm">
            <div class="card-header"><i class="bi bi-calendar3 me-2"></i>Visit History</div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead class="table-light">
                        <tr><th>Date</th><th>Doctor</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        @forelse($appointments as $appt)
                        <tr>
                            <td>{{ $appt->appointment_date->format('M d, Y') }}</td>
                            <td>{{ $appt->doctor->full_name }}</td>
                            <td>
                                <span class="badge bg-{{ $appt->status == 'Completed' ? 'success' : ($appt->status == 'Cancelled' ? 'danger' : 'warning') }}">
                                    {{ $appt->status }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center text-muted">No appointments yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection