<?php

namespace App\Imports;
use App\Models\Benevole;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class Benevoles implements ToModel, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        // Log::info('Row data:', $row);
        return new Benevole([
            'numero' => $row['n'],
            'name' => $row['nom_prenoms_affichage'],
            'age' => $row['age_en_annee_de_lactivite_traite'],
            'tranche' => $row['tranche_age'],
            'lieu_naissance' => $row['lieudenaissance'],
            'sexe' => $row['sexe'],
            'nationnalite' => $row['nationalite'],
            'contact' => $row['telephonepersonnel1_traite'],
            'contact2' => $row['telephonepersonnel2traite'],
            'piece' => $row['typedepiece_traite'],
            'autre_piece' => $row['autrepieceapreciser'],
            'num_piece' => $row['numerodelapiecetraite'],
            'matrimoniale' => $row['situationmatrimoniale'],
            'sous_prefecture' => $row['sous_prefecture_ok'],
            'departement' => $row['departements'],
            'regions' => $row['regions'],
            'district' => $row['districts'],
            'handicap' => $row['personneensituationdehandicap'],
            'type_district' => $row['siouipreciserletypedehandicap'],
            'scolarise' => $row['scolarise_corrige'],
            'niveau_scolarise' => $row['niveauscolaire'],
            'preciser_niveau_scolarise' => $row['preciserleniveauscolaire'],
            'diplome' => $row['diplomesobtenus'],
            'diplome_traite' => $row['diplomesobtenustraite'],
            'preciser_diplome' => $row['preciserlediplome'],
            'situation_pro' => $row['situationprofessionnelleactuelletraite'],
            'preciser_situation' => $row['sitravailleurpreciser'],
            'presonne_contacter' => $row['numero_de_telephone_personne_a_contacter'],
        ]);
    }
}
