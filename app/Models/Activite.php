<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activite extends Model
{
    use HasFactory;
    public $fillable=[
        'mission_id',
        'date',
        'pointage'
    ];
    protected function casts(): array
    {
        return [
            'date'=>'datetime',
            'pointage'=>'array'
        ];
    }
    public function mission(){
        return $this->BelongsTo(Mission::class);
    }
}
