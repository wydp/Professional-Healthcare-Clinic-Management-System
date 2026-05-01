<?php
namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Appointment;
use Illuminate\Http\Request;

class BillingController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with(['patient', 'appointment.doctor'])
            ->latest()->paginate(20);
        $totalRevenue   = Transaction::where('payment_status', 'Paid')->sum('total_amount');
        $totalOutstanding = Transaction::whereIn('payment_status', ['Unpaid','Partial'])->sum('balance');
        return view('billing.index', compact('transactions', 'totalRevenue', 'totalOutstanding'));
    }

    public function create()
    {
        // Only appointments with no invoice yet
        $appointments = Appointment::with(['patient', 'doctor', 'services'])
            ->where('status', 'Completed')
            ->whereDoesntHave('transaction')
            ->get();
        return view('billing.create', compact('appointments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'appointment_id' => 'required|exists:appointments,id',
            'discount'       => 'nullable|numeric|min:0',
            'notes'          => 'nullable|string',
        ]);

        $appointment = Appointment::with(['doctor', 'services'])->find($request->appointment_id);

        // Calculate totals
        $consultationFee = $appointment->doctor->consultation_fee;
        $serviceTotal    = $appointment->services->sum(fn($s) => $s->pivot->price);
        $subtotal        = $consultationFee + $serviceTotal;
        $discount        = $request->discount ?? 0;
        $total           = $subtotal - $discount;

        $transaction = Transaction::create([
            'appointment_id' => $appointment->id,
            'patient_id'     => $appointment->patient_id,
            'invoice_number' => Transaction::generateInvoiceNumber(),
            'subtotal'       => $subtotal,
            'discount'       => $discount,
            'total_amount'   => $total,
            'amount_paid'    => 0,
            'balance'        => $total,
            'payment_status' => 'Unpaid',
            'notes'          => $request->notes,
        ]);

        return redirect()->route('billing.show', $transaction)
                         ->with('success', 'Invoice created!');
    }

    public function show(Transaction $billing)
    {
        $billing->load(['patient', 'appointment.doctor', 'appointment.services']);
        return view('billing.show', compact('billing'));
    }

    public function recordPayment(Request $request, Transaction $transaction)
    {
        $request->validate([
            'amount'         => 'required|numeric|min:0.01|max:' . $transaction->balance,
            'payment_method' => 'required|in:Cash,Card,GCash,Bank Transfer',
        ]);

        $newPaid    = $transaction->amount_paid + $request->amount;
        $newBalance = $transaction->total_amount - $newPaid;

        $status = 'Partial';
        if ($newBalance <= 0) {
            $status     = 'Paid';
            $newBalance = 0;
        }

        $transaction->update([
            'amount_paid'    => $newPaid,
            'balance'        => $newBalance,
            'payment_status' => $status,
            'payment_method' => $request->payment_method,
        ]);

        return redirect()->route('billing.show', $transaction)->with('success', 'Payment recorded!');
    }

    public function receipt(Transaction $transaction)
    {
        $transaction->load(['patient', 'appointment.doctor', 'appointment.services']);
        return view('billing.receipt', compact('transaction'));
    }

    // Required by resource but not needed
    public function edit(Transaction $billing) { return redirect()->route('billing.show', $billing); }
    public function update(Request $request, Transaction $billing) { return redirect()->route('billing.show', $billing); }
    public function destroy(Transaction $billing) { $billing->delete(); return redirect()->route('billing.index'); }
}