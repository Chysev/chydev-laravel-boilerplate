<?php

namespace App\Models\Auth;

use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;


class UserAccount extends Authenticatable
{
    //
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'users';

    protected $hidden = ['password', 'remember_token'];

    protected $fillable = [
        'user_id',
        'name',
        'email',
        'password',
    ];
}
