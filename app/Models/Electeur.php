<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Electeur extends Model
{
    use HasFactory;

    protected $fillable = [
        'numero_electeur', 'numero_cin', 'nom', 'prenom', 'date_naissance', 'lieu_naissance', 'sexe', 'bureau_vote'
    ];
    
}
