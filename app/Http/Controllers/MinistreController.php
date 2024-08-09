<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;


use App\Models\Region;
use App\Models\Ville;
use App\Models\User;
use App\Models\Structure;
use App\Models\Mission;
use App\Models\Categorie;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;


class MinistreController extends Controller
{
    //

    public function index()
    {

        $benevoles =20000+User::where('role_id',4)->count();
        $enroleurs =User::where('role_id',3)->count();
        $acteurs = User::all()->count();
        $structures = User::where('role_id',7)->count();
        $missions = Mission::all()->count();


        return view('Ministre.Dashboard',compact(
            'benevoles','structures','missions','acteurs','enroleurs',
        )
);

    }



    public function statistiques_missions()
    {




        return view('Ministre.stat_missions');

    }



}
