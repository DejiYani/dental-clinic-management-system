<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TreatmentItem extends Model
{
    protected $fillable = [
        'treatment_record_id',
        'treatment_id',
        'quantity',
        'unit_amount',
        'total_amount',
    ];

    public function treatment_record(): BelongsTo
    {
        return $this->belongsTo(TreatmentRecord::class);
    }

    public function treatment(): BelongsTo
    {
        return $this->belongsTo(Treatment::class);
    }
}
