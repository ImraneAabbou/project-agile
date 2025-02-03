<?php

namespace App\Models;

use Illuminate\Auth\MustVerifyEmail;
use Illuminate\Contracts\Auth\MustVerifyEmail as IMustVerifyEmail;
use Illuminate\Contracts\Translation\HasLocalePreference;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements IMustVerifyEmail, HasLocalePreference
{
    use HasFactory, Notifiable, MustVerifyEmail, SoftDeletes;

    protected $fillable = [
        'fullname',
        'username',
        'email',
        'avatar',
        'password',
        'stats',
        'bio',
        'role',
        'providers',
        'locale',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'stats' => 'array',
            'providers' => 'array',
        ];
    }

    public function preferredLocale(): ?string
    {
        return $this->locale;
    }
}
