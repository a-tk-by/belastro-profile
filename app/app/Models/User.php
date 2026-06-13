<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'nickname', 'email', 'phone', 'password', 'salt', 'legacy_password', 'real_name', 'bio', 'contact', 'note', 'role', 'banned', 'must_change_password', 'untrusted'
    ];

    protected $hidden = ['password', 'remember_token', 'salt', 'legacy_password'];

    protected $casts = [
        'banned' => 'boolean',
        'must_change_password' => 'boolean',
        'untrusted' => 'boolean'
    ];

    public function isAdmin()
    {
        return in_array($this->role, ['owner', 'admin']);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($user) {
            // generate a random salt if not present
            if (empty($user->salt)) {
                $user->salt = Str::random(64);
            }

            // if a plain password was provided, hash it with the salt
            if (!empty($user->password)) {
                // if it already looks like a bcrypt hash, leave it
                if (!Str::startsWith($user->password, '$2y$') && !Str::startsWith($user->password, '$2a$')) {
                    $user->password = Hash::make($user->salt . $user->password);
                }
            }
        });

        static::updating(function ($user) {
            // if password changed and is not hashed, re-hash with existing salt
            if ($user->isDirty('password')) {
                if (!Str::startsWith($user->password, '$2y$') && !Str::startsWith($user->password, '$2a$')) {
                    if (empty($user->salt)) {
                        $user->salt = Str::random(64);
                    }
                    $user->password = Hash::make($user->salt . $user->password);
                }
            }
        });
    }
}
