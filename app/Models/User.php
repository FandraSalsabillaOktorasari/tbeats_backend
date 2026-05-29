<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'perawat_id',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    public function perawat()
    {
        return $this->belongsTo(User::class, 'perawat_id')->where('role', 'perawat');
    }

    public function pasiens()
    {
        return $this->hasMany(User::class, 'perawat_id')->where('role', 'pasien');
    }

    public function medications()
    {
        return $this->hasMany(Medication::class);
    }
}

}
