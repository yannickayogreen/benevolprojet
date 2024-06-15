<?php

namespace App\Http\Controllers;

use App\Models\Mission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Password;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Str;

class StructureController extends Controller
{
    public function index(){
        $page=['mission','index'];
        $user=Auth::user();
        $missions=$user->structure->missions->all();
        return view('structure.missions.index',['missions'=>$missions,'page'=>$page]);
    }
    public function create(Request $request){
        if($request->method() == 'GET'){
            $page=['mission','create'];
            return view('structure.missions.create',['page'=>$page]);
        }
        $validate=Validator::make($request->all(),[
            'nom'=>'required|max:50',
            'prenom'=>'required|max:2555',
            'contact'=>'required|max:100',
            'email'=>'required|email|max:50',
            'description'=>'required',
            'lieu'=>'required|max:255',
            'date_debut'=>'required',
            'date_fin'=>'required',
            'effectif'=>'required',
        ]);
        if($validate->fails()){
            return redirect()->back()->withErrors($validate->errors())->withInput($request->all());
        }
        $nom=$request->input('nom');
        $prenom=$request->input('prenom');
        $contact=$request->input('contact');
        $email=$request->input('email');
        $description=$request->input('description');
        $lieu=$request->input('lieu');
        $date_debut=$request->input('date_debut');
        $date_fin=$request->input('date_fin');
        $effectif=$request->input('effectif');
        $conditions=$request->input('options', []);
        Mission::created([
            'structure_id'=>Auth::user()->structure->id,
            'reference'=>[
                'nom'=>$nom,
                'prenoms'=>$prenom,
                'contact'=>$contact,
                'email'=>$email,
            ],
            'description'=>$description,
            'lieu'=>$lieu,
            'statut'=>'EN ATTENTE DE VALIDATION',
            'date_debut'=>$date_debut,
            'date_fin'=>$date_fin,
            'effectif'=>$effectif,
            'conditions'=>$conditions
        ]);
        return redirect()->route('structure.missions.index')->with('success','Mission ajoutée avec succès');
    }
    public function show(Mission $mission){
        $page=['mission','show'];
        return view('structure.missions.show',['mission'=>$mission,'page'=>$page]);
    }
    public function choose(Mission $mission, User $user){
        $mission->user = $user;
        $mission->statut="EN EXECUTION";
        $mission->save();
        return redirect()->back()->with('success','Bénévole-chef choisi');
    }
    // public function forgot_password(Request $request){
    //     if($request->method()=="GET"){
    //         return view('structure.forgot_password');
    //     }
    //     $request->validate(['email' => 'required|email']);
    //     $status = Password::sendResetLink(
    //         $request->only('email')
    //     );

    //     return $status === Password::RESET_LINK_SENT
    //                 ? back()->with(['status' => __($status)])
    //                 : back()->withErrors(['email' => __($status)]);

    // }
    // public function reset_password(Request $request, $token){
    //     if($request->method()=="GET"){
    //         return view('structure.reset_password', ['token' => $token]);
    //     }
    //     $request->validate([
    //         'token' =>'required',
    //         'email' =>'required|email',
    //         'password' => 'confirmed|min:8|max:255',
    //     ]);
    //     $status = Password::reset(
    //         $request->only('email', 'password', 'password_confirmation', 'token'),
    //         function (User $user, string $password) {
    //             $user->forceFill([
    //                 'password' =>  $password,
    //             ])->setRememberToken(Str::random(60));

    //             $user->save();

    //             event(new PasswordReset($user));
    //         }
    //     );
    //     return $status == Password::PASSWORD_RESET
    //                ? redirect()->route('structure.login')->with(['status' => __($status)])
    //                 : back()->withErrors(['email' => [__($status)]]);
    // }
}
