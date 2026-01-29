<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
       use Notifiable;
  protected $guard='admin';

  protected $table = 'admins';
  protected $fillable = [
        'nom', 'role','telephone',  'email','mot_de_passe','image', 'status'
    ];
  protected $hidden = [
        'mot_de_passe', 'remember_token',
    ];

      public function getAuthPassword()
    {
        return $this->mot_de_passe;
    }
}
