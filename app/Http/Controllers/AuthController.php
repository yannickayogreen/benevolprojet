<?php

namespace App\Http\Controllers;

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
