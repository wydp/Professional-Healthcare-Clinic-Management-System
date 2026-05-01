@extends('layouts.app')
@section('title', 'Billing')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="bi bi-receipt me-2"></i>Billing Center</h4>
    <a href="{{ route('billing.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i> Create Invoice
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card bg-success text-white shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div><p class="mb-1 small">Total Revenue</p><h4>₱{{ number_format($totalRevenue, 2) }}</h4></div>
                    <i class="bi bi-cash-stack fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-warning text-dark shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div><p class="mb-1 small">Outstanding Balance</p><h4>₱{{ number_format($totalOutstanding, 2) }}</h4></div>
                    <i class="bi bi-exclamation-circle fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>Invoice</th><th>Patient</th><th>Doctor</th><th>Total</th><th>Paid</th><th>Balance</th><th>Status</th><th></th></tr>
            </thead>
            <tbody>
                @forelse($transactions as $tx)
                <tr>
                    <td><code>{{ $tx->invoice_number }}</code></td>
                    <td>{{ $tx->patient->full_name }}</td>
                    <td>{{ $tx->appointment->doctor->full_name }}</td>
                    <td>₱{{ number_format($tx->total_amount, 2) }}</td>
                    <td>₱{{ number_format($tx->amount_paid, 2) }}</td>
                    <td>₱{{ number_format($tx->balance, 2) }}</td>
                    <td>
                        @php $sc = ['Unpaid'=>'danger','Partial'=>'warning','Paid'=>'success','Refunded'=>'secondary']; @endphp
                        <span class="badge bg-{{ $sc[$tx->payment_status] }}">{{ $tx->payment_status }}</span>
                    </td>
                    <td><a href="{{ route('billing.show', $tx) }}" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i></a></td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-4">No invoices yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $transactions->links() }}</div>
@endsection