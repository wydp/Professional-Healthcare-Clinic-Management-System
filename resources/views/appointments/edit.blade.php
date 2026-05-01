@extends('layouts.app')
@section('title', 'Edit Appointment')

@section('content')
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('appointments.show', $appointment) }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left"></i>
    </a>
    <h4 class="mb-0">Edit Appointment #{{ $appointment->id }}</h4>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('appointments.update', $appointment) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Patient</label>
                    <input type="text" class="form-control" value="{{ $appointment->patient->full_name }}" disabled>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Doctor</label>
                    <input type="text" class="form-control" value="{{ $appointment->doctor->full_name }}" disabled>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Appointment Date *</label>
                    <input type="date" name="appointment_date" class="form-control"
                        value="{{ $appointment->appointment_date->format('Y-m-d') }}" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Start Time *</label>
                    <input type="time" name="start_time" class="form-control"
                        value="{{ \Carbon\Carbon::parse($appointment->start_time)->format('H:i') }}" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">End Time *</label>
                    <input type="time" name="end_time" class="form-control"
                        value="{{ \Carbon\Carbon::parse($appointment->end_time)->format('H:i') }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Status *</label>
                    <select name="status" class="form-select" required>
                        @foreach(['Pending','Confirmed','Completed','Cancelled'] as $s)
                            <option value="{{ $s }}" {{ $appointment->status === $s ? 'selected' : '' }}>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6" id="cancel-reason-wrap"
                    style="{{ $appointment->status === 'Cancelled' ? '' : 'display:none' }}">
                    <label class="form-label">Cancellation Reason</label>
                    <input type="text" name="cancellation_reason" class="form-control"
                        value="{{ $appointment->cancellation_reason }}">
                </div>

                <div class="col-12">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" class="form-control" rows="3">{{ $appointment->notes }}</textarea>
                </div>

                <div class="col-12 mt-2">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-check-circle me-1"></i> Update Appointment
                    </button>
                    <a href="{{ route('appointments.show', $appointment) }}" class="btn btn-outline-secondary ms-2">Cancel</a>
                </div>

            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.querySelector('select[name="status"]').addEventListener('change', function () {
    document.getElementById('cancel-reason-wrap').style.display =
        this.value === 'Cancelled' ? '' : 'none';
});
</script>
@endpush