<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected static function booted(): void
    {
        static::creating(function (User $user): void {
            $email = strtolower(trim((string) $user->email));
            if ($email === 'admin@gmail.com') {
                $user->role = 'admin';
            } elseif (empty($user->role)) {
                $user->role = 'user';
            }
        });

        static::saving(function (User $user): void {
            $email = strtolower(trim((string) $user->email));
            if ($email !== 'admin@gmail.com') {
                $user->role = 'user';
            } else {
                $user->role = 'admin';
            }
        });
    }

    public function isAdmin(): bool
    {
        return strtolower(trim((string) $this->email)) === 'admin@gmail.com'
            && ($this->role ?? 'user') === 'admin';
    }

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
}