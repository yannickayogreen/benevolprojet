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
        'nom',
        'prenoms',
        'age',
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
        'type_handicap',
        'situation_acad',
        'langue',
        'disponibilite',
        'old_benevole',
        'email',
        'email_verified_at',
        'password',
        'piece_joint',
        'CV',
        'region',
        'ville',
        'type_inscription',
        'photo'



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


    public function getProfilePhotoUrlAttribute()
    {
        if ($this->photo) {
            return asset('storage/' . $this->photo);
        }

        // Return default image if no profile photo is set
        return asset('img/profile-img.jpg');
    }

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

        ];
    }
    public function role(){
        return $this->belongsTo(Role::class);
    }
    public function structure(){
        return $this->belongsTo(Structure::class);
    }
    public function categories(){
        return $this->belongsToMany(Categorie::class);
    }

    public function missions(){
        return $this->belongsToMany(Mission::class)->withPivot('statut', 'chef')
        ->withTimestamps();
    }

    public function missions1()
    {
        return $this->belongsToMany(Mission::class)->withPivot('statut');
    }



}
