<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;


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
            'competences' => 'required|array',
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




        // Création du nouvel utilisateur
        $user = User::create([
            'roleId' => 3,
            'nom' => $request->post('nom'),
            'prenoms' => $request->post('prenoms'),
            'email' => $request->post('email'),
            'password' => Hash::make($request->post('password')),
            'date_naissance' => $request->post('date_naissance'),
            'lieu_residence' => $request->post('lieu_residence'),
            'lieu_naissance' => $request->post('lieu_naissance'),
            'sexe' => $request->post('sexe'),
            'nationnalite' => $request->post('nationalite'),
            'handicap' => $request->post('handicap'),
            'piece' => $request->post('piece'),
            'num_piece' => $request->post('num_piece'),
            'contact' => $request->post('contact'),
            'competences' => json_encode($request->post('competences')),
        ]);

        // Redirection ou autre action après l'inscription
        return redirect('/')->with('success', 'Inscription réussie !');
    }


    public function login(Request $request)
    {
        // Validation des champs
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ]);


        // Tentative de connexion
        if (Auth::attempt($credentials)) {
            if(Auth::user()->roleId=="3"){

                return redirect('/dashboard_benevole')->with('success', 'Connexion réussie.');
            }

            if(Auth::user()->roleId=="1"){

                return redirect('/dashboard_administrateur')->with('success', 'Connexion réussie.');
            }

            // Redirection après connexion réussie

        }


        return redirect('/')->with('errors', 'Email ou mot de passe incorrect.');
        // Redirection après échec de la connexion

    }

    public function logout()
    {
        Auth::logout();
        return redirect('/')->with('success', 'Déconnexion réussie.');
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Validator;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function login(Request $request){
        if($request->method()=="GET"){
            return view('structure.login');
        }
        $validate=Validator::make($request->all(),[
            'email'=>'required|email|max:50',
            'password'=>'required|max:255',
        ]);
        if($validate->fails()){
            return redirect()->back()->withErrors($validate->errors())->withInput($request->all());
        }
        $email=$request->input('email');
        $password=$request->input('password');
        if(Auth::attempt(['email'=>$email,'password'=>$password])){
            return redirect()->route('structure.index');
        }
        return redirect()->route('structure.login')->withErrors('Email ou mot de passe incorrect')->withInput($request->input('email'));
    }
    public function forgot_password(Request $request){
        if($request->method()=="GET"){
            return view('structure.forgot_password');
        }
        $request->validate(['email' => 'required|email']);
        $status = Password::sendResetLink(
            $request->only('email')
        );

        return $status === Password::RESET_LINK_SENT
                    ? back()->with(['status' => __($status)])
                    : back()->withErrors(['email' => __($status)]);

    }
    public function reset_password(Request $request, $token){
        if($request->method()=="GET"){
            return view('structure.reset_password', ['token' => $token]);
        }
        $request->validate([
            'token' =>'required',
            'email' =>'required|email',
            'password' => 'confirmed|min:8|max:255',
        ]);
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' =>  $password,
                ])->setRememberToken(Str::random(60));

                $user->save();

                event(new PasswordReset($user));
            }
        );
        return $status == Password::PASSWORD_RESET
                   ? redirect()->route('structure.login')->with(['status' => __($status)])
                    : back()->withErrors(['email' => [__($status)]]);
    }

}
