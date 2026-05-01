<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transaction extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'appointment_id', 'patient_id', 'invoice_number',
        'subtotal', 'discount', 'total_amount',
        'amount_paid', 'balance', 'payment_status',
        'payment_method', 'notes',
    ];

    protected $casts = [
        'subtotal'     => 'decimal:2',
        'discount'     => 'decimal:2',
        'total_amount' => 'decimal:2',
        'amount_paid'  => 'decimal:2',
        'balance'      => 'decimal:2',
    ];

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    // Auto-generate invoice number
    public static function generateInvoiceNumber(): string
    {
        $latest = self::latest()->first();
        $number = $latest ? (intval(substr($latest->invoice_number, 4)) + 1) : 1;
        return 'INV-' . str_pad($number, 6, '0', STR_PAD_LEFT);
    }
}