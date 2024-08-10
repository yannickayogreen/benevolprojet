<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Region;
use App\Models\Ville;
use App\Models\Categorie;
use App\Models\User;
use Livewire\WithFileUploads;
use App\Notifications\message;
use Illuminate\Support\Facades\Auth;

class Enroleur extends Component
{


    use WithFileUploads;
    public $currentStep = 1;
    public $nom, $prenoms,$region,$ville,$CV,$piece_joint, $age, $sexe, $nationnalite, $contact, $piece, $num_piece, $lieu_naissance, $lieu_residence, $handicap, $scolarise, $diplome, $situation_pro, $situation_acad, $langue, $disponibilite, $old_benevole, $email, $password, $password_confirmation;
    public $cniparent,$parentName,$télephoneparent;

    public $type_handicap;
    protected $rules = [

        'age' => 'required|integer|min:14|max:79',
        'nom' => 'required|string|max:255',
        'prenoms' => 'required|string|max:255',
        'lieu_naissance' => 'required|string|max:255',
        'sexe' => 'required|string',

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

    public function updatedAge($value)
    {
        // Si l'âge est 14, les champs pour le nom et prénom du parent seront affichés

            $this->age=$value;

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
           'age' => 'required|integer|min:14|max:79',
            //'parentName' => 'required_if:age,14|string|max:255',
           //'télephoneparent' => 'required_if:age,14|string|max:255',
            'lieu_naissance' => 'required|max:255',
            'sexe' => 'required|string|in:Masculin,Feminin',
            'contact' => 'required|numeric',
            ]);
        } elseif ($this->currentStep == 2) {
            $this->validate([
            'region' => 'required|string',
            'ville' => 'required|string',
            'handicap' => 'required|string',
            'nationnalite' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            ]);

        }elseif ($this->currentStep == 3) {
            $this->validate([
                'piece' => 'required|string|in:CNI,Attestation d’identité,Extrait de Naissance,Passport',
                'num_piece' => 'required|string|max:255',
                'CV' => 'nullable|file|mimes:pdf',
                'piece_joint' => 'nullable|file|mimes:pdf',
            ]);
        }
    }

    public function submitForm()
    {
        $pj_path=null;
        $cv=null;

        $this->validate();
        if ($this->piece_joint) {
            $pj_path= $this->piece_joint->store('uploads', 'public');

        }
        if ($this->CV) {
            $cv=$this->CV->store('uploads', 'public');
        }
        $categories=$this->selectedCategories;

        $admin=Auth::user();

        $user=User::create([
            'type_inscription'=>"enroleur",
            'structure_id'=>$admin->structure_id,
            'role_id'=>4,
            'nom' => $this->nom,
            'prenoms' => $this->prenoms,
            'age' => $this->age,
            'lieu_naissance' => $this->lieu_naissance,
            'situation_pro' => $this->situation_pro,

            'sexe' => $this->sexe,
            'nationnalite' => $this->nationnalite,
            'contact' => $this->contact,
            'piece' => $this->piece,
            'num_piece' => $this->num_piece,
            'lieu_residence' =>Region::find($this->region)->labelle.'/'.$this->ville,
            'handicap' => $this->handicap,
            'type_handicap' => $this->type_handicap,
            'email' => $this->email,
            'password' => bcrypt($this->password),
            'ville' => $this->ville,
            'region' =>Region::find($this->region)->labelle,
            'piece_joint' => $pj_path,
            'CV' => $cv,
        ]);
        foreach($categories as $categorie){
            $user->categories()->attach($categorie);
        }

        $adminnotif=User::where('role_id',['1'])->get();
        $charge_strtucture=User::where('role_id','2')->get();


        foreach($adminnotif as $user){
            $user->notify(new message(
                "Un bénévole vient de s’inscrire.",
                "bi bi-person-fill-add",
                "text-primary",
                ""
            ));
        }


            foreach($charge_strtucture as $user){
                $user->notify(new message(
                'Un bénévole vient de s’inscrire.',
                 "bi bi-person-fill-add",
                "text-primary",
                    "/"

                ));


        }


        return redirect('/enroleur/addbenevole')->with('success', 'Inscription reussite');
    }

    public function render()
    {
        return view('livewire.enroleur');
    }
}
