<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mission extends Model
{
    use HasFactory;
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'structureId',
        'categorieId',
        'reference',
        'description',
        'lieu',
        'date_debut',
        'date_fin',
        'effectif',
        'conditions',
    ];
    /**
     * The attributes that should be cast to native types.
     *
     * @var array<string, string>
     */
    protected function casts(): array
    {
        return [
            'reference' => 'array',
            'date_debut' => 'datetime',
            'date_fin' => 'datetime',
            'conditions' => 'array',
        ];
    }
    public function structure(){
        return $this->belongsTo(Structure::class);
    }
    public function categorieMission(){
        return $this->belongsTo(CategorieMission::class);
    }
    public function participations(){
        return $this->hasMany(Participation::class);
    }
}
