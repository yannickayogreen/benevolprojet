<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Region;
use App\Models\Ville;
use App\Models\Structure;
use App\Models\User;
use Livewire\WithFileUploads;

class Structures extends Component
{
    public function render()
    {
        return view('livewire.structure');
    }

    use WithFileUploads;
    public $currentStep = 1;
    public $nom, $prenoms,$date_naissance, $sexe, $contact,$lieu_naissance,$email, $password, $password_confirmation;
    public $nomstructure, $lien,$domaine, $contactstructure, $constitution_officiel;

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
    public $selectedCategories = null;


    public function mount(User $user)
    {
        $this->regions = Region::all();
        $this->categories = Categorie::all();
        $this->selectedCategories = $user->categories->pluck('id')->toArray();

    }

    public function updatedRegion()
    {
        $this->cities = Ville::where('region_id', $this->region)->get();
        // $region=Region::find($this->selectedRegion);
        // $this->selectedRegion=$region->labelle;
    }

    public function updatelisteVille($regionId){
        $this->region = $regionId;
        $this->updatedRegion();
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
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            ]);
        } elseif ($this->currentStep == 2) {
            $this->validate([
            'nomstructure' => 'required|string',
            'lien' => 'required|string',
            'domaine' => 'required|string',
            'contactstructure' => 'required|string',
            'constitution_officiel' => 'file|mimes:pdf',


            ]);

        }
    }

    public function submitForm()
    {
        $pj_path=null;
        $this->validate();
        if ($this->constitution_officiel) {
            $pj_path= $this->constitution_officiel->store('uploads');
        }


        $structure=Structure::create([
            'nom' => $this->nomstructure,
            'lien' => $this->lien,
            'domaine' => $this->domaine,
            'num_enregistrement' => $pj_path,
            'contacts' => $this->contactstructure,
        ]);

     $last=Structure::last();
        $user=User::create([
            'role_id'=>7,
            'nom' => $this->nom,
            'prenoms' => $this->prenoms,
            'date_naissance' => $this->date_naissance,
            'lieu_naissance' => $this->lieu_naissance,
            'sexe' => $this->sexe,
            'contact' => $this->contact,
            'email' => $this->email,
            'password' => bcrypt($this->password),
            'structure_id' =>$last->id,

        ]);



        return redirect('/')->with('success', 'Inscription reussite');
    }
}
