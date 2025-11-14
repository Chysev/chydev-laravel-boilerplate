<?php

namespace App\Models\Auth;


use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class AdminAccount extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'admins';

    protected $hidden = ['password', 'remember_token'];

    protected $fillable = [
        'admin_id',
        'name',
        'email',
        'password',
    ];
}
