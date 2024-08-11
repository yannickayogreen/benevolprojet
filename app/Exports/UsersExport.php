<?php

namespace App\Exports;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class UsersExport implements FromCollection,WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return DB::table('users')
            ->leftJoin('mission_user', 'users.id', '=', 'mission_user.user_id')
            ->leftJoin('certificats', 'users.id', '=', 'certificats.user_id')
            ->select(
                'users.id',
                'users.nom',
                'users.prenoms',
                'users.email',
                'users.contact',
                'users.age',
                'users.region',
                'users.ville',
                'users.situation_pro',
                'users.type_inscription',
                'users.handicap',
                  // Nombre de missions acceptées
                  DB::raw('(SELECT COUNT(*) FROM mission_user WHERE mission_user.user_id = users.id) as accepted_missions'),
                  // Nombre de missions refusées
                  DB::raw('(SELECT COUNT(*) FROM mission_user WHERE mission_user.user_id = users.id AND mission_user.statut = "REFUSEE") as refused_missions'),
                  // Total des certificats
                  DB::raw('(SELECT COUNT(*) FROM certificats WHERE certificats.user_id = users.id) as total_certificates'),


               )
            ->where('users.role_id', 4)
            ->groupBy(
                'users.id',
                'users.nom',
                'users.prenoms',
                'users.email',
                'users.contact',
                'users.age',
                'users.region',
                'users.ville',
                'users.situation_pro',
                'users.type_inscription',
                'users.handicap'
            )
            ->get();





    }

    public function headings(): array
    {
        return [
          'ID',
            'Nom',
            'Prénoms',
            'Email',
            'Contact',
            'Age',
            'Région',
            'Ville',
            'Situation professionnelle',
            'Type d\'inscription',
            'Handicapé?',
            'Nombre de missions inscrit',
            'Nombre de missions refusées',
            'Nombre total de mission effectuée',
        ];
    }


}
