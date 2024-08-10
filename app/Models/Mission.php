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
        'titre',
        'description',
        'situation_pro',
        'statut',
        'rapport',
        'lieu',
        'date_debut',
        'date_fin',
        'effectif',
        'conditions',
        'type_mission',
        'types',
       'sexe',
       'rapport_structure',
       'mission_note',
       'structure_note',
       'rapport_oscn',
       'rapport_chef_equipe',
       'chef',
       'raison',
       'specification_age'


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
            'situation_pro' => 'array',

            'specification_age' => 'array',


        ];
    }
    public function structure(){
        return $this->belongsTo(Structure::class);
    }
    public function users(){
        return $this->belongsToMany(User::class) ->withPivot('statut', 'chef') // Inclure les champs de la table pivot
        ->withTimestamps();
    }
    public function categories(){
        return $this->belongsToMany(Categorie::class);
    }

    public function acceptedUsers()
    {
        return $this->belongsToMany(User::class)->wherePivot('statut', 'ACCEPTEE')->withPivot('statut');
    }

    public function pointages()
    {
        return $this->hasMany(Pointage::class);
    }



}
