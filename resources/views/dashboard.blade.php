@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<h4 class="mb-4"><i class="bi bi-speedometer2 me-2"></i>Dashboard
    <small class="text-muted fs-6 ms-2">{{ now()->format('l, F d Y') }}</small>
</h4>

<!-- STAT CARDS -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white shadow-sm">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div><p class="mb-1 small">Total Patients</p><h3>{{ $stats['total_patients'] }}</h3></div>
                <i class="bi bi-people fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white shadow-sm">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div><p class="mb-1 small">Active Doctors</p><h3>{{ $stats['total_doctors'] }}</h3></div>
                <i class="bi bi-person-badge fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-dark shadow-sm">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div><p class="mb-1 small">Today's Appointments</p><h3>{{ $stats['today_appointments'] }}</h3></div>
                <i class="bi bi-calendar-check fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white shadow-sm">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div><p class="mb-1 small">Monthly Revenue</p><h3>₱{{ number_format($stats['monthly_revenue'], 0) }}</h3></div>
                <i class="bi bi-cash-stack fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <!-- TODAY'S SCHEDULE -->
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-clock me-2"></i>Today's Schedule</span>
                <a href="{{ route('appointments.create') }}" class="btn btn-sm btn-primary">+ New</a>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm table-hover mb-0">
                    <thead class="table-light">
                        <tr><th>Time</th><th>Patient</th><th>Doctor</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        @forelse($todayAppointments as $appt)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($appt->start_time)->format('g:i A') }}</td>
                            <td><a href="{{ route('patients.show', $appt->patient) }}">{{ $appt->patient->full_name }}</a></td>
                            <td>{{ $appt->doctor->full_name }}</td>
                            <td>
                                @php $c=['Pending'=>'warning','Confirmed'=>'primary','Completed'=>'success','Cancelled'=>'danger']; @endphp
                                <span class="badge bg-{{ $c[$appt->status] }}">{{ $appt->status }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-3">No appointments today.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- RECENT BILLING -->
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-header"><i class="bi bi-receipt me-2"></i>Recent Transactions</div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead class="table-light">
                        <tr><th>Invoice</th><th>Patient</th><th>Amount</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        @forelse($recentTransactions as $tx)
                        <tr>
                            <td><a href="{{ route('billing.show', $tx) }}"><code>{{ $tx->invoice_number }}</code></a></td>
                            <td>{{ $tx->patient->full_name }}</td>
                            <td>₱{{ number_format($tx->total_amount, 0) }}</td>
                            <td>
                                @php $sc=['Unpaid'=>'danger','Partial'=>'warning','Paid'=>'success','Refunded'=>'secondary']; @endphp
                                <span class="badge bg-{{ $sc[$tx->payment_status] }}">{{ $tx->payment_status }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-3">No transactions yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection