<?php

namespace App\Imports;
use App\Models\Benevole;
use Maatwebsite\Excel\Concerns\ToModel;

class Benevoles implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new Benevole([

            'numero' => $row[0],
            'name' => $row[1],
            'age' => $row[2],
            'tranche' => $row[3],
            'lieu_naissance' => $row[4],
            'sexe' => $row[5],
            'nationnalite' => $row[6],
            'contact' => $row[7],
            'contact2' => $row[8],
            'piece' => $row[9],
            'autre_piece' => $row[10],
            'num_piece' => $row[11],
            'matrimoniale' => $row[12],
            'sous_prefecture' => $row[13],
            'departement' => $row[14],
            'regions' => $row[15],
            'district' => $row[16],
            'handicap' => $row[17],
            'type_district' => $row[18],
            'scolarise' => $row[19],
            'niveau_scolarise' => $row[20],
            'preciser_niveau_scolarise' => $row[21],
            'diplome' => $row[22],
            'diplome_traite' => $row[23],
            'preciser_diplome' => $row[24],
            'situation_pro' => $row[25],
            'preciser_situation' => $row[26],
            'presonne_contacter' => $row[27],
            //
        ]);
    }
}
