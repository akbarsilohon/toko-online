<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable {
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'name',
        'email',
        'email_otp',
        'email_otp_expires_at',
        'email_verified_at',
        'phone',
        'phone_otp',
        'phone_otp_expires_at',
        'phone_verified_at',
        'password',
        'avatar',
        'status',
        'role'
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'email_otp',
        'phone_otp'
    ];

    protected function casts(): array {
        return [
            'email_verified_at' => 'datetime',
            'email_otp_expires_at' => 'datetime',
            'phone_verified_at' => 'datetime',
            'phone_otp_expires_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function getEmailForPasswordReset() {
        return $this->phone;
    }
}
