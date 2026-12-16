<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class User extends Authenticatable
{
    use HasFactory;
    use Notifiable;

    protected $primaryKey = 'userid';

    protected $fillable = [
        'username',
        'name',
        'email',
        'phone',
        'address',
        'password',
        'role',
        'usertype',
        'status',
    ];
    protected $hidden = ['password'];

    public function studentEmployee(): HasOne
    {
        return $this->hasOne(StudentEmployee::class, 'userid', 'userid');
    }

    public function adoptionRequests(): HasMany
    {
        return $this->hasMany(AdoptionRequest::class, 'user_id', 'userid');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin' || $this->usertype === 'admin';
    }

    public function isEmployee(): bool
    {
        return $this->usertype === 'employee';
    }

    public function isStudent(): bool
    {
        return $this->usertype === 'student';
    }

    public function getFullNameAttribute(): string
    {
        if ($this->name) {
            return $this->name;
        }

        if ($this->studentEmployee) {
            $parts = array_filter([
                $this->studentEmployee->name,
                $this->studentEmployee->middlename,
                $this->studentEmployee->last_name,
            ]);
            return implode(' ', $parts);
        }
        return $this->username;
    }
}
