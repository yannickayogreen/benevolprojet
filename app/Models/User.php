<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id',
        'role_id',
        'structure_id',
        'categorie_Id',
        'nom',
        'prenoms',
        'date_naissance',
        'lieu_naissance',
        'sexe',
        'nationnalite',
        'contact',
        'contact2',
        'piece',
        'num_piece',
        'lieu_residence',
        'handicap',
        'scolarise',
        'diplome',
        'situation_pro',
        'situation_acad',
        'langue',
        'disponibilite',
        'competences',
        'old_benevole',
        'email',
        'email_verified_at',
        'password',
    ];
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date_naissance' => 'datetime',
            'email_verified_at' => 'datetime',
            'nationnalite' => 'boolean',
            'handicap' => 'boolean',
            'scolarise' => 'boolean',
            'old_benevole' => 'boolean',
            'competences' => 'array',
        ];
    }
    public function role(){
        return $this->belongsTo(Role::class);
    }
    public function categorie(){
        return $this->belongsTo(Categorie::class);
    }
    public function structure(){
        return $this->belongsTo(Structure::class);
    }
    public function participations(){
        return $this->hasMany(Participation::class);
    }
    public function mission(){
        return $this->hasOne(Mission::class);
    }
}
