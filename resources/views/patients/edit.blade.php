@extends('layouts.app')
@section('title', 'Edit Patient')

@section('content')

<div class="d-flex align-items-center mb-4">
    <a href="{{ route('patients.index') }}" class="btn btn-sm btn-outline-secondary me-3">
        <i class="bi bi-arrow-left"></i>
    </a>
    <h4 class="mb-0">Edit Patient</h4>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('patients.update', $patient) }}" method="POST">
            @csrf
            @method('PUT')

```
        <div class="row g-3">
            <h6 class="text-primary"><i class="bi bi-person me-1"></i> Personal Information</h6>

            <div class="col-md-4">
                <label class="form-label">First Name *</label>
                <input type="text" name="first_name"
                    class="form-control @error('first_name') is-invalid @enderror"
                    value="{{ old('first_name', $patient->first_name) }}" required>
                @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Last Name *</label>
                <input type="text" name="last_name"
                    class="form-control @error('last_name') is-invalid @enderror"
                    value="{{ old('last_name', $patient->last_name) }}" required>
                @error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Date of Birth *</label>
                <input type="date" name="date_of_birth"
                    class="form-control"
                    value="{{ old('date_of_birth', $patient->date_of_birth) }}" required>
            </div>

            <div class="col-md-3">
                <label class="form-label">Gender *</label>
                <select name="gender" class="form-select" required>
                    <option value="">Select...</option>
                    @foreach(['Male','Female','Other'] as $g)
                    <option value="{{ $g }}"
                        {{ old('gender', $patient->gender) == $g ? 'selected' : '' }}>
                        {{ $g }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Blood Type</label>
                <select name="blood_type" class="form-select">
                    <option value="">Unknown</option>
                    @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bt)
                    <option value="{{ $bt }}"
                        {{ old('blood_type', $patient->blood_type) == $bt ? 'selected' : '' }}>
                        {{ $bt }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Phone *</label>
                <input type="text" name="phone"
                    class="form-control"
                    value="{{ old('phone', $patient->phone) }}" required>
            </div>

            <div class="col-md-3">
                <label class="form-label">Email</label>
                <input type="email" name="email"
                    class="form-control"
                    value="{{ old('email', $patient->email) }}">
            </div>

            <div class="col-12">
                <label class="form-label">Address</label>
                <textarea name="address" class="form-control" rows="2">{{ old('address', $patient->address) }}</textarea>
            </div>

            <div class="col-12">
                <label class="form-label">Medical History</label>
                <textarea name="medical_history" class="form-control" rows="3">{{ old('medical_history', $patient->medical_history) }}</textarea>
            </div>

            <div class="col-12">
                <label class="form-label">Known Allergies</label>
                <input type="text" name="allergies"
                    class="form-control"
                    value="{{ old('allergies', $patient->allergies) }}"
                    placeholder="e.g., Penicillin, Aspirin">
            </div>

            <hr>
            <h6 class="text-primary"><i class="bi bi-telephone me-1"></i> Emergency Contact</h6>

            <div class="col-md-4">
                <label class="form-label">Name</label>
                <input type="text" name="emergency_contact_name"
                    class="form-control"
                    value="{{ old('emergency_contact_name', $patient->emergency_contact_name) }}">
            </div>

            <div class="col-md-4">
                <label class="form-label">Phone</label>
                <input type="text" name="emergency_contact_phone"
                    class="form-control"
                    value="{{ old('emergency_contact_phone', $patient->emergency_contact_phone) }}">
            </div>

            <div class="col-md-4">
                <label class="form-label">Relation</label>
                <input type="text" name="emergency_contact_relation"
                    class="form-control"
                    value="{{ old('emergency_contact_relation', $patient->emergency_contact_relation) }}"
                    placeholder="e.g., Spouse, Parent">
            </div>

            <div class="col-12 mt-3">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-check-circle me-1"></i> Update Patient
                </button>
                <a href="{{ route('patients.index') }}" class="btn btn-outline-secondary ms-2">Cancel</a>
            </div>
        </div>
    </form>
</div>
```

</div>
@endsection
