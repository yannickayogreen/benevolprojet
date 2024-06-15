<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class AdministrateurController extends Controller
{
    //

    public function index()
    {
        // Vous pouvez ajouter des données supplémentaires à passer à la vue

        return view('OSCN.Dashboard');
    }


}
