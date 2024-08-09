<?php

namespace App\Livewire;

use Livewire\Component;

use App\Models\Region;
use App\Models\Ville;
use App\Models\Structure;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

use Livewire\WithFileUploads;
use App\Notifications\message;

class StructureView extends Component
{
    use WithFileUploads;
    public $currentStep = 1;
    public $nom, $prenoms,$age, $sexe, $contact,$lieu_naissance,$email, $password, $password_confirmation;
    public $nomstructure, $lien,$domaine, $contactstructure, $constitution_officiel;

    protected $rules = [
        'nom' => 'required|string|max:255',
        'prenoms' => 'required|string|max:255',
        'age' => 'required|string|max:255',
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
        if($this->currentStep == 1) {

            $this->validate([
            'nomstructure' => 'required|string',
            'lien' => 'required|string',
            'domaine' => 'required|string',
            'contactstructure' => 'required|string',
            'constitution_officiel' => 'nullable|file|mimes:pdf'

            ]);


        }elseif ($this->currentStep == 2) {
            $this->validate([
            'nom' => 'required|string|max:255',
            'prenoms' => 'required|string|max:255',
            'age' => 'required',
            'lieu_naissance' => 'required|max:255',
            'sexe' => 'required|string|in:Masculin,Feminin',
            'contact' => 'required|numeric',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            ]);
        }

    }


    public function submitForm()
    {
        $pj_path=null;
        $this->validate();
        if ($this->constitution_officiel) {
            $pj_path= $this->constitution_officiel->store('uploads', 'public');

        }



        $structure=Structure::create([
            'statut' =>"attente",
            'nom' => $this->nomstructure,
            'lien' => $this->lien,
            'domaine' => $this->domaine,
            'num_enregistrement' => $pj_path,
            'contacts' => $this->contactstructure,
        ]);

     $last=Structure::latest('id')->first();
        $user=User::create([
            'role_id'=>7,
            'nom' => $this->nom,
            'prenoms' => $this->prenoms,
            'age' => $this->age,
            'lieu_naissance' => $this->lieu_naissance,
            'sexe' => $this->sexe,
            'contact' => $this->contact,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'structure_id' =>$last->id,

        ]);



        return redirect('/')->with('success', 'Inscription reussite');
    }
    public function render()
    {
        return view('livewire.structure-view');
    }

}
