<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'status',
        'email_verified_at',
        'remember_token',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function dentists(): HasMany
    {
        return $this->hasMany(Dentist::class);
    }

    public function dentist_schedules(): HasMany
    {
        return $this->hasMany(DentistSchedule::class);
    }

    public function dentist(): HasOne
    {
        return $this->hasOne(Dentist::class);
    }

    public function receptionist(): HasOne
    {
        return $this->hasOne(Receptionist::class);
    }

    public function receptionists(): HasMany
    {
        return $this->hasMany(Receptionist::class);
    }

    public function canAccessPanel(Panel $panel): bool
    {
        // if Admin Panel, only Admins can access
        if ($panel->getId() === 'admin') {
            return $this->role === 'Admin' && $this->status === 'Active';
        }

        // If Dentist Panel, only active dentist can access
        if ($panel->getId() === 'dentist') {
            return $this->role === 'Dentist' && $this->status === 'Active';
        }

        // If Receptionist Panel, only Receptionists can access
        if ($panel->getId() === 'receptionist') {
            return $this->role === 'Receptionist';
        }

        return false; // deny all other panels by default
    }
}
