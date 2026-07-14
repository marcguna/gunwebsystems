<?php

namespace App;

use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;


class client extends Authenticatable
{
    use Notifiable;

    protected $guard = 'client';

    protected $table='clients';

    public function getAuthPassword()
    {
        return $this->password;
    }
    
    protected $fillable = ['email', 'password'];

    protected $hidden = [
        'password', 'remember_token',
    ];
}
