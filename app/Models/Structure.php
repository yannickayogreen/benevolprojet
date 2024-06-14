<?php

namespace App\Models;

use Illuminate\Auth\Middleware\Authenticate;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Model;

class Structure extends Authenticatable
{
    use HasFactory;
    protected $fillable = [
        'nom',
        'domaine',
        'num_enregistrement',
        'contacts',
        'email',
        'password',
    ];
    protected $hidden = [
        'password',
    ];
    public function user(){
        return $this->hasOne(User::class);
    }
    public function missions(){
        return $this->hasMany(Mission::class);
    }
}
