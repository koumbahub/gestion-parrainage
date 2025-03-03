<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Electeur_temporaire extends Model
{
    use HasFactory;

    protected $fillable = [
        'numero_electeur', 'numero_cin', 'nom', 'prenom', 'date_naissance', 'lieu_naissance', 'sexe', 'bureau_vote','est_valide'
    ];


    public function valider() {
        return Electeur::create([
            'numero_electeur' => $this->numero_electeur,
            'nom' => $this->nom,
            'prenom' => $this->prenom,
            'date_naissance' => $this->date_naissance,
            'lieu_naissance' => $this->lieu_naissance,
            'sexe' => $this->sexe,
            'bureau_vote' => $this->bureau_vote,
        ]);
    }
}
