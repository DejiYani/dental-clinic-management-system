<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class TreatmentRecord extends Model
{
    protected $fillable = [
        'treatment_record_no',
        'patient_id',
        'dentist_id',
        'tooth_no',
        'session_no',
        'diagnosis',
        'notes',
        'status',
        'treatment_date',
        'day_of_week',
        'treatment_time',
        'grand_total',
        'created_by',
    ];

    protected $casts = [
        'tooth_no' => 'array',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function dentist(): BelongsTo
    {
        return $this->belongsTo(Dentist::class);
    }

    public function prescriptions(): HasMany
    {
        return $this->hasMany(Prescription::class);
    }

    // public function treatment(): BelongsTo
    // {
    //     return $this->belongsTo(Treatment::class);
    // }

    public function items(): HasMany
    {
        return $this->hasMany(TreatmentItem::class);
    }
}
