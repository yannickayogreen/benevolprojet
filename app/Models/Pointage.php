<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pointage extends Model
{
    use HasFactory;

    protected $fillable = ['mission_id', 'users_id', 'date_pointage'];

    public function mission()
    {
        return $this->belongsTo(Mission::class);
    }

    public function benevole()
    {
        return $this->belongsTo(User::class, 'users_id');
    }
}
