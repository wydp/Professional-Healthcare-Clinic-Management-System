<?php
namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index()
    {
        $patients = Patient::latest()->paginate(15);
        return view('patients.index', compact('patients'));
    }

    public function create()
    {
        return view('patients.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name'                => 'required|string|max:100',
            'last_name'                 => 'required|string|max:100',
            'date_of_birth'             => 'required|date|before:today',
            'gender'                    => 'required|in:Male,Female,Other',
            'phone'                     => 'required|string|max:20',
            'email'                     => 'nullable|email|max:100',
            'address'                   => 'nullable|string',
            'medical_history'           => 'nullable|string',
            'blood_type'                => 'nullable|string|max:5',
            'allergies'                 => 'nullable|string',
            'emergency_contact_name'    => 'nullable|string|max:100',
            'emergency_contact_phone'   => 'nullable|string|max:20',
            'emergency_contact_relation'=> 'nullable|string|max:50',
        ]);

        Patient::create($validated);
        return redirect()->route('patients.index')->with('success', 'Patient registered successfully!');
    }

    public function show(Patient $patient)
    {
        $appointments = $patient->appointments()->with('doctor')->latest()->get();
        return view('patients.show', compact('patient', 'appointments'));
    }

    public function edit(Patient $patient)
    {
        return view('patients.edit', compact('patient'));
    }

    public function update(Request $request, Patient $patient)
    {
        $validated = $request->validate([
            'first_name'  => 'required|string|max:100',
            'last_name'   => 'required|string|max:100',
            'date_of_birth' => 'required|date|before:today',
            'gender'      => 'required|in:Male,Female,Other',
            'phone'       => 'required|string|max:20',
            'email'       => 'nullable|email|max:100',
            'address'     => 'nullable|string',
            'medical_history' => 'nullable|string',
            'blood_type'  => 'nullable|string|max:5',
            'allergies'   => 'nullable|string',
            'emergency_contact_name'     => 'nullable|string|max:100',
            'emergency_contact_phone'    => 'nullable|string|max:20',
            'emergency_contact_relation' => 'nullable|string|max:50',
        ]);

        $patient->update($validated);
        return redirect()->route('patients.show', $patient)->with('success', 'Patient updated successfully!');
    }

    public function destroy(Patient $patient)
    {
        $patient->delete();
        return redirect()->route('patients.index')->with('success', 'Patient removed.');
    }
}