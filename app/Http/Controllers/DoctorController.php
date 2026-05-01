<?php
namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\DoctorSchedule;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index()
    {
        $doctors = Doctor::withCount('appointments')->latest()->get();
        return view('doctors.index', compact('doctors'));
    }

    public function create()
    {
        return view('doctors.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name'       => 'required|string|max:100',
            'last_name'        => 'required|string|max:100',
            'specialization'   => 'required|string|max:100',
            'qualification'    => 'required|string|max:100',
            'email'            => 'required|email|unique:doctors,email',
            'phone'            => 'required|string|max:20',
            'consultation_fee' => 'required|numeric|min:0',
            'bio'              => 'nullable|string',
        ]);

        $doctor = Doctor::create($validated);

        // Save schedules
        if ($request->has('schedules')) {
            foreach ($request->schedules as $day => $schedule) {
                if (isset($schedule['enabled'])) {
                    DoctorSchedule::create([
                        'doctor_id'     => $doctor->id,
                        'day_of_week'   => $day,
                        'start_time'    => $schedule['start_time'],
                        'end_time'      => $schedule['end_time'],
                        'slot_duration' => $schedule['slot_duration'] ?? 30,
                        'is_available'  => true,
                    ]);
                }
            }
        }

        return redirect()->route('doctors.index')->with('success', 'Doctor added successfully!');
    }

    public function show(Doctor $doctor)
    {
        $schedules = $doctor->schedules()->orderBy('day_of_week')->get();
        $appointments = $doctor->appointments()->with('patient')
                               ->whereDate('appointment_date', '>=', today())
                               ->orderBy('appointment_date')->take(10)->get();
        return view('doctors.show', compact('doctor', 'schedules', 'appointments'));
    }

    public function edit(Doctor $doctor)
    {
        $schedules = $doctor->schedules->keyBy('day_of_week');
        return view('doctors.edit', compact('doctor', 'schedules'));
    }

    public function update(Request $request, Doctor $doctor)
    {
        $validated = $request->validate([
            'first_name'       => 'required|string|max:100',
            'last_name'        => 'required|string|max:100',
            'specialization'   => 'required|string|max:100',
            'qualification'    => 'required|string|max:100',
            'email'            => 'required|email|unique:doctors,email,'.$doctor->id,
            'phone'            => 'required|string|max:20',
            'consultation_fee' => 'required|numeric|min:0',
            'bio'              => 'nullable|string',
        ]);

        $doctor->update($validated);

        // Update schedules
        $doctor->schedules()->delete();
        if ($request->has('schedules')) {
            foreach ($request->schedules as $day => $schedule) {
                if (isset($schedule['enabled'])) {
                    DoctorSchedule::create([
                        'doctor_id'     => $doctor->id,
                        'day_of_week'   => $day,
                        'start_time'    => $schedule['start_time'],
                        'end_time'      => $schedule['end_time'],
                        'slot_duration' => $schedule['slot_duration'] ?? 30,
                        'is_available'  => true,
                    ]);
                }
            }
        }

        return redirect()->route('doctors.show', $doctor)->with('success', 'Doctor updated!');
    }

    public function destroy(Doctor $doctor)
    {
        $doctor->delete();
        return redirect()->route('doctors.index')->with('success', 'Doctor removed.');
    }
}