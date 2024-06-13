<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Participation extends Model
{
    use HasFactory;
    protected $fillable = [
        'userId',
        'missionId'
    ];
    public function user(){
        return $this->belongsTo(User::class);
    }
    public function mission(){
        return $this->belongsTo(Mission::class);
    }
}
