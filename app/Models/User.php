<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    // Relasi
    public function profile() {
        return $this->hasOne(UserProfile::class);
    }

    public function internshipApplications() {
        return $this->hasMany(InternshipApplication::class);
    }

    public function feedbacks() {
        return $this->hasMany(Feedback::class);
    }
}
