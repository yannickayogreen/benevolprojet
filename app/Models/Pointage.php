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
    protected function casts(): array
    {
        return [
            'users_id' => 'array',
        ];
    }

    public function userCount()
    {
        return count(array_unique($this->users_id));
    }



}
