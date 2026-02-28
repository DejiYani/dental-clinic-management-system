<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Treatment extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'category',
        'price',
        'unit',
        'status',
    ];

    // public function treatment_records(): HasMany
    // {
    //     return $this->hasMany(TreatmentRecord::class);
    // }

    public function treatment_items(): HasMany
    {
        return $this->hasMany(TreatmentItem::class);
    }
}
