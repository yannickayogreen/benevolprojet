<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class certificat extends Model
{
    use HasFactory;


    protected $table = 'certificats';

    protected $fillable = [
        'user_id',
        'mission_id',
    ];



    public function mission(){
        return $this->belongsTo(Mission::class);
    }

}
