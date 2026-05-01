@extends('layouts.app')
@section('title', 'Book Appointment')

@section('content')
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('appointments.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left"></i>
    </a>
    <h4 class="mb-0">Book New Appointment</h4>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('appointments.store') }}" method="POST">
            @csrf
            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Patient *</label>
                    <select name="patient_id" class="form-select @error('patient_id') is-invalid @enderror" required>
                        <option value="">Select Patient...</option>
                        @foreach($patients as $patient)
                            <option value="{{ $patient->id }}" {{ old('patient_id') == $patient->id ? 'selected' : '' }}>
                                {{ $patient->full_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('patient_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Doctor *</label>
                    <select name="doctor_id" id="doctor_id" class="form-select @error('doctor_id') is-invalid @enderror" required>
                        <option value="">Select Doctor...</option>
                        @foreach($doctors as $doctor)
                            <option value="{{ $doctor->id }}" {{ old('doctor_id') == $doctor->id ? 'selected' : '' }}>
                                {{ $doctor->full_name }} — {{ $doctor->specialization }}
                            </option>
                        @endforeach
                    </select>
                    @error('doctor_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">Appointment Date *</label>
                    <input type="date" id="appointment_date" name="appointment_date"
                        class="form-control @error('appointment_date') is-invalid @enderror"
                        value="{{ old('appointment_date') }}"
                        min="{{ date('Y-m-d') }}" required>
                    @error('appointment_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-12">
                    <label class="form-label">Available Time Slots</label>
                    <div id="slot-container" class="p-3 bg-light rounded">
                        <p class="text-muted mb-0">Select a doctor and date to see available slots.</p>
                    </div>
                    @error('start_time')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    <input type="hidden" name="start_time" id="start_time" value="{{ old('start_time') }}">
                    <input type="hidden" name="end_time" id="end_time" value="{{ old('end_time') }}">
                </div>

                <div class="col-12">
                    <label class="form-label">Services</label>
                    <div class="row g-2">
                        @foreach($services as $service)
                            <div class="col-md-4">
                                <div class="form-check border rounded p-2">
                                    <input class="form-check-input" type="checkbox"
                                        name="services[]" value="{{ $service->id }}"
                                        id="service_{{ $service->id }}"
                                        {{ in_array($service->id, old('services', [])) ? 'checked' : '' }}>
                                    <label class="form-check-label w-100" for="service_{{ $service->id }}">
                                        <span class="d-block">{{ $service->name }}</span>
                                        <small class="text-muted">₱{{ number_format($service->price, 2) }}</small>
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="col-12">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" class="form-control" rows="3">{{ old('notes') }}</textarea>
                </div>

                <div class="col-12 mt-2">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-check-circle me-1"></i> Book Appointment
                    </button>
                    <a href="{{ route('appointments.index') }}" class="btn btn-outline-secondary ms-2">Cancel</a>
                </div>

            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('doctor_id').addEventListener('change', loadSlots);
document.getElementById('appointment_date').addEventListener('change', loadSlots);

function loadSlots() {
    const doctorId = document.getElementById('doctor_id').value;
    const date     = document.getElementById('appointment_date').value;
    const container = document.getElementById('slot-container');

    if (!doctorId || !date) return;

    container.innerHTML = '<p class="text-muted mb-0"><i class="bi bi-hourglass-split me-1"></i>Loading slots...</p>';

    fetch(`/appointments/slots?doctor_id=${doctorId}&date=${date}`)
        .then(r => r.json())
        .then(data => {
            if (!data.slots || !data.slots.length) {
                container.innerHTML = '<p class="text-danger mb-0"><i class="bi bi-x-circle me-1"></i>' + (data.message || 'No available slots.') + '</p>';
                return;
            }

            let html = '<div class="row g-2">';
            data.slots.forEach(slot => {
                const disabled = !slot.available ? 'disabled' : '';
                const cls      = !slot.available ? 'btn-secondary' : 'btn-outline-primary';
                html += `<div class="col-6 col-md-3">
                    <button type="button" class="btn btn-sm ${cls} w-100 slot-btn" ${disabled}
                        data-start="${slot.start}" data-end="${slot.end}">
                        ${slot.label}
                    </button>
                </div>`;
            });
            html += '</div>';
            container.innerHTML = html;

            document.querySelectorAll('.slot-btn:not([disabled])').forEach(btn => {
                btn.addEventListener('click', function () {
                    document.querySelectorAll('.slot-btn').forEach(b => {
                        b.classList.remove('active', 'btn-primary');
                        b.classList.add('btn-outline-primary');
                    });
                    this.classList.remove('btn-outline-primary');
                    this.classList.add('active', 'btn-primary');
                    document.getElementById('start_time').value = this.dataset.start;
                    document.getElementById('end_time').value   = this.dataset.end;
                });
            });
        })
        .catch(() => {
            container.innerHTML = '<p class="text-danger mb-0">Failed to load slots. Please try again.</p>';
        });
}
</script>
@endpush