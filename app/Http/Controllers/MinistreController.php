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
use Illuminate\Support\Facades\DB;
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


        $months = [
            'Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin',
            'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'
        ];




        $missionsproposé = array_fill(1, 12, 0);

        $monthData = DB::table('missions')
            ->select(DB::raw('MONTH(created_at) as month'), DB::raw('COUNT(*) as total_missions'))
            ->where('statut', 'EN ATTENTE')
            ->groupBy(DB::raw('MONTH(created_at)'))
            ->get();

        // Remplacer les valeurs pour les mois qui ont des missions en attente
        foreach ($monthData as $data) {
            $missionsproposé[$data->month] = $data->total_missions;
        }



        $missionsvalidée = array_fill(1, 12, 0);

        $monthData = DB::table('missions')
            ->select(DB::raw('MONTH(created_at) as month'), DB::raw('COUNT(*) as total_missions'))
            ->where('statut', 'ACCEPTEE')
            ->groupBy(DB::raw('MONTH(created_at)'))
            ->get();

        // Remplacer les valeurs pour les mois qui ont des missions en attente
        foreach ($monthData as $data) {
            $missionsvalidée[$data->month] = $data->total_missions;
        }


        $missionsencours = array_fill(1, 12, 0);

        $monthData = DB::table('missions')
            ->select(DB::raw('MONTH(created_at) as month'), DB::raw('COUNT(*) as total_missions'))
            ->where('statut', 'EN COURS')
            ->groupBy(DB::raw('MONTH(created_at)'))
            ->get();

        // Remplacer les valeurs pour les mois qui ont des missions en attente
        foreach ($monthData as $data) {
            $missionsencours[$data->month] = $data->total_missions;
        }


        $missionsrefuse = array_fill(1, 12, 0);
        $monthData = DB::table('missions')
            ->select(DB::raw('MONTH(created_at) as month'), DB::raw('COUNT(*) as total_missions'))
            ->where('statut', 'REFUSEE')
            ->groupBy(DB::raw('MONTH(created_at)'))
            ->get();

        // Remplacer les valeurs pour les mois qui ont des missions en attente
        foreach ($monthData as $data) {
            $missionsrefuse[$data->month] = $data->total_missions;
        }




        $missionsterminée = array_fill(1, 12, 0);
        $monthData = DB::table('missions')
            ->select(DB::raw('MONTH(created_at) as month'), DB::raw('COUNT(*) as total_missions'))
            ->where('statut', 'TERMINEE')
            ->groupBy(DB::raw('MONTH(created_at)'))
            ->get();

        // Remplacer les valeurs pour les mois qui ont des missions en attente
        foreach ($monthData as $data) {
            $missionsterminée[$data->month] = $data->total_missions;
        }



        $missionscloturee = array_fill(1, 12, 0);
        $monthData = DB::table('missions')
            ->select(DB::raw('MONTH(created_at) as month'), DB::raw('COUNT(*) as total_missions'))
            ->where('statut', 'CLOTUREE')
            ->groupBy(DB::raw('MONTH(created_at)'))
            ->get();

        // Remplacer les valeurs pour les mois qui ont des missions en attente
        foreach ($monthData as $data) {
            $missionscloturee[$data->month] = $data->total_missions;
        }

        $handicap=DB::table('missions')
        ->select(DB::raw('COUNT(*) as total_missions'))
        ->where('types', 'Oui')
        ->first();

        $nonhandicap=DB::table('missions')
        ->select(DB::raw('COUNT(*) as total_missions'))
        ->where('types', 'Non')
        ->first();


$handicap=$handicap->total_missions;
$nonhandicap=$nonhandicap->total_missions;



$eleve=DB::table('missions')
->select(DB::raw('COUNT(*) as total_missions'))
->whereJsonContains('situation_pro', 'Eleve')
->first();


$etudiant=DB::table('missions')
->select(DB::raw('COUNT(*) as total_missions'))
->whereJsonContains('situation_pro', 'Etudiant')
->first();


$travailleur=DB::table('missions')
->select(DB::raw('COUNT(*) as total_missions'))
->whereJsonContains('situation_pro', 'Travailleur')
->first();

$sansemploi=DB::table('missions')
->select(DB::raw('COUNT(*) as total_missions'))
->whereJsonContains('situation_pro', 'Sans emploi')
->first();

$eleve=$eleve->total_missions;
$etudiant=$etudiant->total_missions;
$travailleur=$travailleur->total_missions;
$sansemploi=$sansemploi->total_missions;



$masculin=DB::table('missions')
->select(DB::raw('COUNT(*) as total_missions'))
->where('sexe', 'Masculin')
->first();

$feminin=DB::table('missions')
->select(DB::raw('COUNT(*) as total_missions'))
->where('sexe', 'Feminin')
->first();

$mixte=DB::table('missions')
->select(DB::raw('COUNT(*) as total_missions'))
->where('sexe', 'Mixte')
->first();


$masculin=$masculin->total_missions;
$feminin=$feminin->total_missions;
$mixte=$mixte->total_missions;



        return view('Ministre.stat_missions',compact('missionsproposé',
        'missionsvalidée','missionsencours','missionsrefuse',
        'missionsterminée','missionscloturee','handicap',
        'nonhandicap','eleve','etudiant','travailleur',
        'sansemploi' ,
        'masculin','feminin','mixte'

    ));

    }


    public function statistiques_generale(){

        $userparmois = array_fill(1, 12, 0);

        $monthData = DB::table('users')
            ->select(DB::raw('MONTH(created_at) as month'), DB::raw('COUNT(*) as total_missions'))
            ->groupBy(DB::raw('MONTH(created_at)'))
            ->get();

        // Remplacer les valeurs pour les mois qui ont des missions en attente
        foreach ($monthData as $data) {
            $userparmois[$data->month] = $data->total_missions;
        }



$hommesanshandicap=DB::table('users')
->select(DB::raw('COUNT(*) as total_missions'))
->where('sexe', 'Masculin')
->where('handicap', 'Non')
->first();
$hommesanshandicap=$hommesanshandicap->total_missions;


$hommeavechandicap=DB::table('users')
->select(DB::raw('COUNT(*) as total_missions'))
->where('sexe', 'Masculin')
->where('handicap', 'Oui')
->first();

$hommeavechandicap=$hommeavechandicap->total_missions;


$femmesanshandicap=DB::table('users')
->select(DB::raw('COUNT(*) as total_missions'))
->where('sexe', 'Feminin')
->where('handicap', 'Non')
->first();
$femmesanshandicap=$femmesanshandicap->total_missions;


$femmeavechandicap=DB::table('users')
->select(DB::raw('COUNT(*) as total_missions'))
->where('sexe', 'Feminin')
->where('handicap', 'Oui')
->first();

$femmeavechandicap=$femmeavechandicap->total_missions;



$eleve=DB::table('users')
->select(DB::raw('COUNT(*) as total_missions'))
->where('situation_pro', 'Elève')
->first();


$etudiant=DB::table('users')
->select(DB::raw('COUNT(*) as total_missions'))
->where('situation_pro', 'Etudiant')
->first();


$travailleur=DB::table('users')
->select(DB::raw('COUNT(*) as total_missions'))
->where('situation_pro', 'Travailleur')
->first();

$sansemploi=DB::table('users')
->select(DB::raw('COUNT(*) as total_missions'))
->where('situation_pro', 'Sans emploi')
->first();


$eleve=$eleve->total_missions;
$etudiant=$etudiant->total_missions;
$travailleur=$travailleur->total_missions;
$sansemploi=$sansemploi->total_missions;


$plateforme=DB::table('users')
->select(DB::raw('COUNT(*) as total_missions'))
->where('type_inscription', 'plateforme')
->first();

$enroleur=DB::table('users')
->select(DB::raw('COUNT(*) as total_missions'))
->where('type_inscription', 'enroleur')
->first();

$total=DB::table('users')
->select(DB::raw('COUNT(*) as total_missions'))
->where('role_id', '4')
->first();




$enroleur=$enroleur->total_missions;
$plateforme=$plateforme->total_missions;
$total=$total->total_missions;


        return view('Ministre.stat_generale',compact(
            'userparmois','hommeavechandicap',
            'hommesanshandicap',
            'femmeavechandicap',
            'femmesanshandicap',
            'eleve','etudiant','travailleur',
                'sansemploi',
                'total',
                 'plateforme',
                  'enroleur',


        ));
    }


    public function stat_regionview(){
        $regions=Region::all();

        return view ('Ministre.regionview',compact('regions'));
}

public function stat_region(Request $request){



    $regionid=$request->post('regionid');
    $userparmois = array_fill(1, 12, 0);

    $monthData = DB::table('users')
    ->where('region', $regionid)
        ->select(DB::raw('MONTH(created_at) as month'), DB::raw('COUNT(*) as total_missions'))

        ->groupBy(DB::raw('MONTH(created_at)'))
        ->get();

    // Remplacer les valeurs pour les mois qui ont des missions en attente
    foreach ($monthData as $data) {
        $userparmois[$data->month] = $data->total_missions;
    }



$hommesanshandicap=DB::table('users')
->where('region', $regionid)
->select(DB::raw('COUNT(*) as total_missions'))
->where('sexe', 'Masculin')
->where('handicap', 'Non')
->first();
$hommesanshandicap=$hommesanshandicap->total_missions;


$hommeavechandicap=DB::table('users')
->where('region', $regionid)
->select(DB::raw('COUNT(*) as total_missions'))
->where('sexe', 'Masculin')
->where('handicap', 'Oui')
->first();

$hommeavechandicap=$hommeavechandicap->total_missions;


$femmesanshandicap=DB::table('users')
->where('region', $regionid)
->select(DB::raw('COUNT(*) as total_missions'))
->where('sexe', 'Feminin')
->where('handicap', 'Non')
->first();
$femmesanshandicap=$femmesanshandicap->total_missions;


$femmeavechandicap=DB::table('users')
->where('region', $regionid)
->select(DB::raw('COUNT(*) as total_missions'))
->where('sexe', 'Feminin')
->where('handicap', 'Oui')
->first();

$femmeavechandicap=$femmeavechandicap->total_missions;



$eleve=DB::table('users')
->where('region', $regionid)
->select(DB::raw('COUNT(*) as total_missions'))
->where('situation_pro', 'Elève')
->first();


$etudiant=DB::table('users')
->where('region', $regionid)
->select(DB::raw('COUNT(*) as total_missions'))
->where('situation_pro', 'Etudiant')
->first();


$travailleur=DB::table('users')
->where('region', $regionid)
->select(DB::raw('COUNT(*) as total_missions'))
->where('situation_pro', 'Travailleur')
->first();

$sansemploi=DB::table('users')
->where('region', $regionid)
->select(DB::raw('COUNT(*) as total_missions'))
->where('situation_pro', 'Sans emploi')
->first();


$eleve=$eleve->total_missions;
$etudiant=$etudiant->total_missions;
$travailleur=$travailleur->total_missions;
$sansemploi=$sansemploi->total_missions;


$plateforme=DB::table('users')
->where('region', $regionid)
->select(DB::raw('COUNT(*) as total_missions'))
->where('type_inscription', 'plateforme')
->first();

$enroleur=DB::table('users')
->where('region', $regionid)
->select(DB::raw('COUNT(*) as total_missions'))
->where('type_inscription', 'enroleur')
->first();

$total=DB::table('users')
->where('region', $regionid)
->select(DB::raw('COUNT(*) as total_missions'))
->where('role_id', '4')
->first();




$enroleur=$enroleur->total_missions;
$plateforme=$plateforme->total_missions;
$total=$total->total_missions;





    return view('Ministre.region',compact(

        'userparmois','hommeavechandicap',
        'hommesanshandicap',
        'femmeavechandicap',
        'femmesanshandicap',
        'eleve','etudiant','travailleur',
            'sansemploi',
            'total',
             'plateforme',
              'enroleur',
    ));
}



    }
