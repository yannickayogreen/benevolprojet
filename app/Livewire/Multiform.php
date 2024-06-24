<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Region;
use App\Models\Ville;
use App\Models\Categorie;
use App\Models\User;

class Multiform extends Component
{
    public $currentStep = 1;
    public $nom, $prenoms,$region,$ville,$CV,$Piece_joint, $date_naissance, $sexe, $nationnalite, $contact, $piece, $num_piece, $lieu_naissance, $lieu_residence, $handicap, $scolarise, $diplome, $situation_pro, $situation_acad, $langue, $disponibilite, $old_benevole, $email, $password, $password_confirmation;

    protected $rules = [
        'nom' => 'required|string|max:255',
        'prenoms' => 'required|string|max:255',
        'date_naissance' => 'required|date',
        'lieu_naissance' => 'required|string|max:255',
        'sexe' => 'required|string|in:Masculin,Feminin',

        // Ajoutez les autres règles de validation ici
    ];
    public $regions;
    public $cities = [];
    public $competences = [];
    public $categories = [];
    public $selectedRegion = null;


    public function mount(User $user)
    {
        $this->regions = Region::all();
        $this->categories = Categorie::all();
        $this->selectedCategories = $user->categories->pluck('id')->toArray();

    }

    public function updatedSelectedRegion($regionId)
    {
        $this->cities = Ville::where('region_id', $regionId)->get();
    }



    public function render()
    {
        return view('livewire.multiform');
    }

    public function increaseStep()
    {
        $this->validateStep();

        $this->currentStep++;
    }

    public function decreaseStep()
    {
        $this->currentStep--;
    }

    public function validateStep()
    {
        if ($this->currentStep == 1) {
            $this->validate([
               'nom' => 'required|string|max:255',
                'prenoms' => 'required|string|max:255',
                'date_naissance' => 'required|date',
                'lieu_naissance' => 'required|max:255',
                'sexe' => 'required|string|in:Masculin,Feminin',
                'contact' => 'required|numeric',
            ]);
        } elseif ($this->currentStep == 2) {
            $this->validate([
            'region' => 'required|string',
            'ville' => 'required|string',
            'handicap' => 'required|string|in:Oui,Non',
            'nationnalite' => 'required|string|in:Oui,Non',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            ]);
        }
        elseif ($this->currentStep == 3) {
            $this->validate([
                'piece' => 'required|string|in:CNI,Attestation d’identité,Extrait de Naissance,Passport',
                'num_piece' => 'required|string|max:255',
                'CV' => 'required|file|mimes:pdf',
                'Piece_joint' => 'required|file|mimes:pdf',
            ]);
        }
    }

    public function submitForm()
    {
        $this->validate();

        User::create([
            'nom' => $this->nom,
            'prenoms' => $this->prenoms,
            'date_naissance' => $this->date_naissance,
            'lieu_naissance' => $this->lieu_naissance,
            'sexe' => $this->sexe,
            'nationnalite' => $this->nationnalite,
            'contact' => $this->contact,
            'piece' => $this->piece,
            'num_piece' => $this->num_piece,
            'lieu_residence' => $this->lieu_residence,
            'handicap' => $this->handicap,
            'email' => $this->email,
            'password' => bcrypt($this->password),
            'ville' => $this->ville,
            'region' => $this->region,
            'CV' => $this->CV,
            'Piece_joint' => $this->Piece_joint,
        ]);

        foreach($request->post('categories',[]) as $categorie){
            $user->categories()->attach($categorie);
        }

        session()->flash('success', 'Inscription réussie!');
        return redirect('/')->with('success', 'Inscription réussie !');
    }
}
