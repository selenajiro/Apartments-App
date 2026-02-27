<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
   
    use HasApiTokens,HasFactory, Notifiable;

protected $fillable = [
    'mobile_number',
    'password',
    'status',
    'is_admin',
    'first_name',
    'last_name',
    'birth_date',
    'personal_photo',
    'id_photo',
    ];

  
    protected $hidden = [
        'password',
        'remember_token',
    ];
    protected $casts = [
        'is_admin' => 'boolean',
    ];

    public function apartments()
    {
        return $this->hasMany(Apartment::class);
    }

    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    public function favorites()
    {
        return $this->belongsToMany(\App\Models\Apartment::class, 'favorites')
            ->withTimestamps();
    }



    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
