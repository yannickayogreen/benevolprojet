<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Categorie;
use App\Models\Structure;


use App\Models\Benevole;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Auth\Events\PasswordReset;

use Illuminate\Support\Str;
use PhpParser\Node\Stmt\Break_;
use App\Notifications\message;

class AuthController extends Controller
{
    //

    public function inscription(Request $request)
    {
        // Validation des données du formulaire

        $rules = [
            'nom' => 'required|string|max:255',
            'prenoms' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'date_naissance' => 'required|date',
            'lieu_naissance' => 'required|string|max:255',
            'lieu_residence' => 'required|string|max:255',
            'sexe' => 'required|string|in:Masculin,Feminin',
            'handicap' => 'required|string|in:Oui,Non',
            'nationalite' => 'required|string|in:Oui,Non',
            'piece' => 'required|string|in:CNI,Attestation d’identité,Extrait de Naissance,Passport',
            'num_piece' => 'required|string|max:255',
        ];


        $errors = Validator::make($request->all(), $rules);

        // Vérifier si la validation échoue
        if ($errors->fails()) {
            return redirect()->back()
                ->withErrors($errors)
                ->withInput();
        }



        $nationalite = $request->post('nationalite') == "Oui" ? true : false;
        // Création du nouvel utilisateur
        $user = User::create([
            'role_id' => 3,
            'nom' => $request->post('nom'),
            'prenoms' => $request->post('prenoms'),
            'email' => $request->post('email'),
            'password' => Hash::make($request->post('password')),
            'date_naissance' => $request->post('date_naissance'),
            'lieu_residence' => $request->post('lieu_residence'),
            'lieu_naissance' => $request->post('lieu_naissance'),
            'sexe' => $request->post('sexe'),
            'nationnalite' => $nationalite,
            'handicap' => $request->post('handicap'),
            'piece' => $request->post('piece'),
            'num_piece' => $request->post('num_piece'),
            'contact' => $request->post('contact'),
        ]);
        foreach ($request->post('categories', []) as $categorie) {
            $user->categories()->attach($categorie);
        }
        // Redirection ou autre action après l'inscription
        return redirect('/')->with('success', 'Inscription réussie !');
    }


    public function create_compte()
    {

        $categories = Categorie::all();

        return view('Auth.create_compte', compact('categories'));
    }



    public function login(Request $request)
    {
        if ($request->method() == "GET") {
            return redirect('/');
        }
        // Validation des champs
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ]);


        // Tentative de connexion
        if (Auth::attempt($credentials)) {
            switch (Auth::user()->role_id) {
                case "1":
                    return redirect('/dashboard_administrateur')->with('success', 'Connecter avec succès.');
                case "2":
                    return redirect('/charge-structur/structures')->with('success', 'Connecter avec succès.');
                case "3":
                    return redirect('/dashboard_benevole')->with('success', 'Connecter avec succès.');
                case "4":
                    return redirect('/dashboard_benevole')->with('success', 'Connecter avec succès.');
                   case "6":
                        return redirect('/ministre/dashboard')->with('success', 'Connecter avec succès.');

                    case "7":

                    $structure=Structure::where('id', Auth::user()->structure_id)->first();


                    if($structure->statut=='attente'){
                        return redirect('/')->with('success', "compte en attente d'activation");
                    }
                    return redirect('/structure/dashboard')->with('success', 'Connecter avec succès.');
            }
        }
        return redirect('/')->withErrors('Email ou mot de passe incorrect.');
        // Redirection après échec de la connexion

    }

    public function logout()
    {
        Auth::logout();
        return redirect('/')->with('success', 'Deconnecter avec succès.');
    }
    public function forgot_password(Request $request)
    {
        if ($request->method() == "GET") {
            return view('Auth.forgetPassword');
        }
        $request->validate(['email' => 'required|email']);

        $status = Password::sendResetLink(
            $request->only('email')
        );
        return $status === Password::RESET_LINK_SENT
            ? back()->with(['success' => __($status)])
            : back()->with(['error' => __($status)]);
    }

    public function reset_password(Request $request, $token=null)
    {
        if ($request->method() == "GET") {
            return view('Auth.newPassword', ['token' => $token]);
        }
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'confirmed|min:8|max:255',
        ]);
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' =>  Hash::make($password)
                ])->setRememberToken(Str::random(60));

                $user->save();

                event(new PasswordReset($user));
            }
        );
        return $status == Password::PASSWORD_RESET
            ? redirect()->route('login')->with(['status' => __($status)])
            : back()->withErrors(['email' => [__($status)]]);
    }


    public function create_structure (){

         return view('Auth.createStructure');

    }

    public function Benevole_compte (){


        return view('Auth.comptebenevole');

   }


   public function create_benevole(Request $request){


    $contact= $request->post('contact');

    $contact2= '225'.$request->post('contact');
     $benevole = Benevole::where('contact', $contact)
             ->orWhere('contact2', $contact)
             ->first();

 $benevole2 = Benevole::where('contact', $contact2)
             ->orWhere('contact2', $contact2)
             ->first();

             if($benevole == null && $benevole2 == null){
                 return redirect()->back()->withErrors("Ce contact apartient à aucun compte bénévole");
             }

     $user=User::where('contact',$contact)->first();
     $user2=User::where('contact',$contact2)->first();

     if($user !=null  && $user2 !=null){

         return redirect()->back()->withErrors('Ce contact est déjà associé à un compte');
     }


    $rules = [
        'contact' => 'required|string|unique:users,contact',
        'password' => 'required|string|min:6|confirmed',
        'email' => 'required|email|unique:users,email',

    ];

    $errors = Validator::make($request->all(), $rules);

    // Vérifier si la validation échoue
    if ($errors->fails()) {
        return redirect()->back()
            ->withErrors($errors)
            ->withInput();
    }

    if($benevole->date_naissance == null){
        $benevole->date_naissance = Carbon::now();
    }

        $user= User::create([
        'role_id'=>'4',
        'nom' => $request->post('nom'),
        'email' =>  $request->post('email'),
        'password' => Hash::make($request->post('password')),
        'date_naissance' => Carbon::parse($benevole->date_naissance)->format('d-m-Y'),
        'lieu_residence' =>$benevole->lieu_residence,
        'sexe' =>$benevole->sexe,
        'nationnalite' =>$benevole->nationalite,
        'handicap' =>$benevole->handicap,
        'piece' =>$benevole->piece,
        'num_piece' =>$benevole->num_piece,
        'contact' =>$contact,
        ]);

        return redirect('/')->with('success', 'Inscription réussie!')->withInput($request->all());


}
}
