<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClinicInfo extends Model
{
    /** @use HasFactory<\Database\Factories\ClinicInfoFactory> */
    use HasFactory;

    protected $fillable = [
        'clinic_name',
        'clinic_address',
        'contact_no',
        'clinic_email',
    ];
}
