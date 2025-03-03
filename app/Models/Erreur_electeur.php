<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Erreur_electeur extends Model
{
    use HasFactory;

    protected $fillable = [
        'historique_upload_id','numero_cin','numero_electeur','description_erreur'
    ];
}
