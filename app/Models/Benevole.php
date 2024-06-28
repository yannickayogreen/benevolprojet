<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Benevole extends Model
{
    use HasFactory;
    protected $table = 'benevoles';

    protected $fillable = [
        'numero',
        'name',
        'age',
        'tranche',
        'lieu_naissance',
        'date_naissance',
        'sexe',
        'nationnalite',
        'contact',
        'contact2',
        'piece',
        'autre_piece',
        'num_piece',
        'matrimoniale',
        'sous_prefecture',
        'departement',
        'regions',
        'district',
        'handicap',
        'type_district',
        'scolarise',
        'niveau_scolarise',
        'preciser_niveau_scolarise',
        'diplome',
        'diplome_traite',
        'preciser_diplome',
        'situation_pro',
        'preciser_situation',
        'presonne_contacter',
    ];
}
