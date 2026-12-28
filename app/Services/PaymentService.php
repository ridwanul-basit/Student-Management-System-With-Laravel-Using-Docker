<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\StudentFee;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PaymentService
{
    public function recordPayment(
        StudentFee $studentFee,
        int $recordedBy,
        string $amount,
        string $method,
        ?string $reference = null,
        ?string $notes = null,
    ): Payment {
        return DB::transaction(function () use ($studentFee, $recordedBy, $amount, $method, $reference, $notes) {
            $fee = StudentFee::query()->lockForUpdate()->findOrFail($studentFee->id);
            $amount = number_format((float) $amount, 2, '.', '');

            if ((float) $amount <= 0) {
                throw ValidationException::withMessages([
                    'amount' => 'Payment amount must be greater than zero.',
                ]);
            }

            $outstanding = (float) $fee->outstandingAmount();
            if ((float) $amount > $outstanding) {
                throw ValidationException::withMessages([
                    'amount' => 'Payment amount exceeds the outstanding balance.',
                ]);
            }

            $payment = Payment::create([
                'payment_reference' => (string) Str::uuid(),
                'student_fee_id' => $fee->id,
                'recorded_by' => $recordedBy,
                'amount' => $amount,
                'method' => $method,
                'reference' => $reference,
                'notes' => $notes,
                'paid_at' => now(),
            ]);

            $paid = (float) $fee->paid_amount + (float) $amount;
            $netAmount = (float) $fee->assigned_amount - (float) $fee->discount_amount;
            $fee->update([
                'paid_amount' => number_format($paid, 2, '.', ''),
                'status' => $paid >= $netAmount ? 'paid' : 'partial',
            ]);

            return $payment;
        });
    }
}
