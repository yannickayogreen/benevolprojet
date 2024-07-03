<?php

namespace App\Models;

use Illuminate\Auth\Middleware\Authenticate;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Model;

class Structure extends Model
{
    use HasFactory;
    protected $fillable = [
        'nom',
        'domaine',
        'lien',
        'num_enregistrement',
        'contacts',
        'statut',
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
