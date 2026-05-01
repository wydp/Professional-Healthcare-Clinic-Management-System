<?php
namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Service;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AppointmentController extends Controller
{
    public function index()
    {
        $appointments = Appointment::with(['patient', 'doctor'])
            ->orderBy('appointment_date', 'desc')
            ->orderBy('start_time', 'asc')
            ->paginate(20);
        return view('appointments.index', compact('appointments'));
    }

    public function create()
    {
        $patients = Patient::orderBy('last_name')->get();
        $doctors  = Doctor::where('is_active', true)->orderBy('last_name')->get();
        $services = Service::where('is_active', true)->get();
        return view('appointments.create', compact('patients', 'doctors', 'services'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id'       => 'required|exists:patients,id',
            'doctor_id'        => 'required|exists:doctors,id',
            'appointment_date' => 'required|date|after_or_equal:today',
            'start_time'       => 'required',
            'end_time'         => 'required|after:start_time',
            'notes'            => 'nullable|string',
            'services'         => 'nullable|array',
            'services.*'       => 'exists:services,id',
        ]);

        // CHECK FOR OVERLAP
        $conflict = Appointment::where('doctor_id', $request->doctor_id)
            ->whereDate('appointment_date', $request->appointment_date)
            ->where('status', '!=', 'Cancelled')
            ->where(function ($q) use ($request) {
                $q->whereBetween('start_time', [$request->start_time, $request->end_time])
                  ->orWhereBetween('end_time', [$request->start_time, $request->end_time])
                  ->orWhere(function ($q2) use ($request) {
                      $q2->where('start_time', '<=', $request->start_time)
                         ->where('end_time', '>=', $request->end_time);
                  });
            })->exists();

        if ($conflict) {
            return back()->withErrors(['start_time' => 'This time slot is already booked for the selected doctor.'])
                         ->withInput();
        }

        $appointment = Appointment::create($validated);

        // Attach services
        if ($request->has('services')) {
            foreach ($request->services as $serviceId) {
                $service = Service::find($serviceId);
                $appointment->services()->attach($serviceId, ['price' => $service->price]);
            }
        }

        return redirect()->route('appointments.show', $appointment)
                         ->with('success', 'Appointment scheduled!');
    }

    public function show(Appointment $appointment)
    {
        $appointment->load(['patient', 'doctor', 'services', 'transaction']);
        return view('appointments.show', compact('appointment'));
    }

    public function edit(Appointment $appointment)
    {
        $patients = Patient::orderBy('last_name')->get();
        $doctors  = Doctor::where('is_active', true)->orderBy('last_name')->get();
        $services = Service::where('is_active', true)->get();
        return view('appointments.edit', compact('appointment', 'patients', 'doctors', 'services'));
    }

    public function update(Request $request, Appointment $appointment)
    {
        $request->validate([
            'status'             => 'required|in:Pending,Confirmed,Completed,Cancelled',
            'appointment_date'   => 'required|date',
            'start_time'         => 'required',
            'end_time'           => 'required',
            'cancellation_reason'=> 'nullable|string',
        ]);

        $appointment->update($request->only([
            'status', 'appointment_date', 'start_time', 'end_time', 'notes', 'cancellation_reason'
        ]));

        return redirect()->route('appointments.show', $appointment)->with('success', 'Appointment updated!');
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->update(['status' => 'Cancelled']);
        return redirect()->route('appointments.index')->with('success', 'Appointment cancelled.');
    }

    // AJAX: get available slots
    public function getSlots(Request $request)
    {
        $doctor = Doctor::findOrFail($request->doctor_id);
        $date   = Carbon::parse($request->date);
        $dayName = $date->format('l'); // Monday, Tuesday...

        $schedule = $doctor->schedules()->where('day_of_week', $dayName)
                           ->where('is_available', true)->first();

        if (!$schedule) {
            return response()->json(['slots' => [], 'message' => 'Doctor is not available on this day.']);
        }

        // Generate time slots
        $slots = [];
        $current = Carbon::parse($date->format('Y-m-d') . ' ' . $schedule->start_time);
        $end     = Carbon::parse($date->format('Y-m-d') . ' ' . $schedule->end_time);

        while ($current->lt($end)) {
            $slotEnd = $current->copy()->addMinutes($schedule->slot_duration);
            if ($slotEnd->lte($end)) {
                $startStr = $current->format('H:i:s');
                $endStr   = $slotEnd->format('H:i:s');

                // Check if slot is taken
                $taken = Appointment::where('doctor_id', $doctor->id)
                    ->whereDate('appointment_date', $date->format('Y-m-d'))
                    ->where('status', '!=', 'Cancelled')
                    ->where('start_time', $startStr)
                    ->exists();

                $slots[] = [
                    'start'     => $startStr,
                    'end'       => $endStr,
                    'label'     => $current->format('g:i A') . ' - ' . $slotEnd->format('g:i A'),
                    'available' => !$taken,
                ];
            }
            $current->addMinutes($schedule->slot_duration);
        }

        return response()->json(['slots' => $slots]);
    }
}