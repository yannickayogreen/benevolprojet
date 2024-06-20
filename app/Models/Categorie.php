<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
    ];
    public function users(){
        return $this->belongsToMany(User::class);
    }
    public function missions(){
        return $this->belongsToMany(Mission::class);
    }
}
