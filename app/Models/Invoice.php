<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Invoice extends Model
{
    protected $fillable = [
        'treatment_record_id',
        'patient_id',
        'invoice_no',
        'payment_date',
        'payment_amount',
        'discount',
        'payment_method',
        'grand_total',
        'processed_by',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function treatment_record(): BelongsTo
    {
        return $this->belongsTo(TreatmentRecord::class);
    }
}
