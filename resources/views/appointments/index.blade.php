@extends('layouts.app')
@section('title', 'Appointments')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="bi bi-calendar-check me-2"></i>Appointment Desk</h4>
    <a href="{{ route('appointments.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i> Book Appointment
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th><th>Patient</th><th>Doctor</th>
                    <th>Date</th><th>Time</th><th>Status</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($appointments as $appt)
                <tr>
                    <td>{{ $appt->id }}</td>
                    <td>{{ $appt->patient->full_name }}</td>
                    <td>{{ $appt->doctor->full_name }}</td>
                    <td>{{ $appt->appointment_date->format('M d, Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($appt->start_time)->format('g:i A') }}</td>
                    <td>
                        @php
                        $colors = ['Pending'=>'warning','Confirmed'=>'primary','Completed'=>'success','Cancelled'=>'danger'];
                        @endphp
                        <span class="badge bg-{{ $colors[$appt->status] }}">{{ $appt->status }}</span>
                    </td>
                    <td>
                        <a href="{{ route('appointments.show', $appt) }}" class="btn btn-sm btn-outline-info">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="{{ route('appointments.edit', $appt) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-pencil"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No appointments found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $appointments->links() }}</div>
@endsection