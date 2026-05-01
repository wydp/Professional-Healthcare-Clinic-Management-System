<?php
namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Transaction;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_patients'      => Patient::count(),
            'total_doctors'       => Doctor::where('is_active', true)->count(),
            'today_appointments'  => Appointment::today()->count(),
            'monthly_revenue'     => Transaction::where('payment_status', 'Paid')
                                       ->whereMonth('created_at', now()->month)->sum('total_amount'),
        ];

        $todayAppointments = Appointment::with(['patient', 'doctor'])
            ->today()
            ->orderBy('start_time')
            ->get();

        $upcomingAppointments = Appointment::with(['patient', 'doctor'])
            ->upcoming()
            ->take(5)->get();

        $recentTransactions = Transaction::with(['patient'])
            ->latest()->take(5)->get();

        return view('dashboard', compact('stats', 'todayAppointments', 'upcomingAppointments', 'recentTransactions'));
    }
}