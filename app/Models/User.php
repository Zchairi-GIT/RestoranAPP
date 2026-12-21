<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $table = 'user';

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
        'phone',
        'address',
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

    // Relasi 'hasMany': Satu pengguna (pelanggan) dapat melakukan banyak pesanan.
    // Menghubungkan tabel users dengan tabel menu_order berdasarkan user_id.
    public function orders()
    {
        return $this->hasMany(Order::class, 'user_id');
    }

    // Relasi 'hasMany': Satu pengguna (pelanggan) dapat menulis banyak ulasan untuk pesanan-pesanan mereka.
    // Menghubungkan tabel users dengan tabel reviews berdasarkan user_id.
    public function reviews()
    {
        return $this->hasMany(Review::class, 'user_id');
    }
}
