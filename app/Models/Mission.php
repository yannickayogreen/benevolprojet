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
        'user_id',
        'structure_id',
        'reference',
        'titre',
        'description',
        'statut',
        'rapport',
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
    public function users(){
        return $this->belongsToMany(User::class);
    }
    public function categories(){
        return $this->belongsToMany(Categorie::class);
    }
}
