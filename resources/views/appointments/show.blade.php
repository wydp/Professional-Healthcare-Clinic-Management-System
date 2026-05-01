@extends('layouts.app')
@section('title', 'Appointment Details')

@section('content')
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('appointments.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left"></i>
    </a>
    <h4 class="mb-0">Appointment #{{ $appointment->id }}</h4>
    <a href="{{ route('appointments.edit', $appointment) }}" class="btn btn-sm btn-primary ms-auto">
        <i class="bi bi-pencil me-1"></i> Edit
    </a>
</div>

@php
    $colors = ['Pending' => 'warning', 'Confirmed' => 'primary', 'Completed' => 'success', 'Cancelled' => 'danger'];
@endphp

<div class="row g-3">
    <div class="col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-primary text-white">
                <i class="bi bi-calendar-check me-2"></i>Appointment Info
            </div>
            <div class="card-body">
                <table class="table table-borderless table-sm mb-0">
                    <tr><th width="40%">Status</th>
                        <td><span class="badge bg-{{ $colors[$appointment->status] }}">{{ $appointment->status }}</span></td></tr>
                    <tr><th>Date</th><td>{{ $appointment->appointment_date->format('F d, Y') }}</td></tr>
                    <tr><th>Time</th>
                        <td>{{ \Carbon\Carbon::parse($appointment->start_time)->format('g:i A') }}
                            — {{ \Carbon\Carbon::parse($appointment->end_time)->format('g:i A') }}</td></tr>
                    <tr><th>Doctor</th><td>{{ $appointment->doctor->full_name }}</td></tr>
                    <tr><th>Specialization</th><td>{{ $appointment->doctor->specialization }}</td></tr>
                    <tr><th>Notes</th><td>{{ $appointment->notes ?? '—' }}</td></tr>
                    @if($appointment->cancellation_reason)
                    <tr><th>Cancel Reason</th><td class="text-danger">{{ $appointment->cancellation_reason }}</td></tr>
                    @endif
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm mb-3">
            <div class="card-header">
                <i class="bi bi-person me-2"></i>Patient
            </div>
            <div class="card-body">
                <h6><a href="{{ route('patients.show', $appointment->patient) }}">{{ $appointment->patient->full_name }}</a></h6>
                <p class="mb-1 small text-muted">{{ $appointment->patient->phone }}</p>
                <p class="mb-0 small text-muted">{{ $appointment->patient->email ?? '' }}</p>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header"><i class="bi bi-clipboard-plus me-2"></i>Services</div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead class="table-light">
                        <tr><th>Service</th><th class="text-end">Price</th></tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Consultation Fee</td>
                            <td class="text-end">₱{{ number_format($appointment->doctor->consultation_fee, 2) }}</td>
                        </tr>
                        @forelse($appointment->services as $service)
                        <tr>
                            <td>{{ $service->name }}</td>
                            <td class="text-end">₱{{ number_format($service->pivot->price, 2) }}</td>
                        </tr>
                        @empty
                        @endforelse
                        <tr class="table-light fw-bold">
                            <td>Total</td>
                            <td class="text-end">₱{{ number_format($appointment->doctor->consultation_fee + $appointment->services->sum('pivot.price'), 2) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @if($appointment->transaction)
    <div class="col-12">
        <div class="card shadow-sm border-success">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <strong>Invoice:</strong> <code>{{ $appointment->transaction->invoice_number }}</code>
                    &nbsp;|&nbsp;
                    <strong>Status:</strong>
                    <span class="badge bg-{{ ['Unpaid'=>'danger','Partial'=>'warning','Paid'=>'success'][$appointment->transaction->payment_status] }}">
                        {{ $appointment->transaction->payment_status }}
                    </span>
                </div>
                <a href="{{ route('billing.show', $appointment->transaction) }}" class="btn btn-sm btn-outline-success">
                    <i class="bi bi-receipt me-1"></i> View Invoice
                </a>
            </div>
        </div>
    </div>
    @elseif($appointment->status === 'Completed')
    <div class="col-12">
        <div class="card shadow-sm border-warning">
            <div class="card-body d-flex justify-content-between align-items-center">
                <span class="text-muted"><i class="bi bi-exclamation-circle me-1"></i>No invoice created yet.</span>
                <a href="{{ route('billing.create') }}" class="btn btn-sm btn-warning">
                    <i class="bi bi-plus-circle me-1"></i> Create Invoice
                </a>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection