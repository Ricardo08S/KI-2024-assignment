<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'private_key',
        'public_key',
        'is_signed'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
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

    public function aesFile()
    {
        return $this->hasOne(Aes::class);
    }

    // Relasi dengan model DES (One-to-One)
    public function desFile()
    {
        return $this->hasOne(Des::class);
    }

    // Relasi dengan model RC4 (One-to-One)
    public function rc4File()
    {
        return $this->hasOne(Rc4::class);
    }

    public function ownerInbox()
    {
        return $this->hasMany(Mails::class, 'owner_user_id');
    }

    public function clientInbox()
    {
        return $this->hasMany(Mails::class, 'client_user_id');
    }
}
