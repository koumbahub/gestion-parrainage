<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CodeValidation extends Model
{
    use HasFactory;

    protected $table = 'code_validation'; // Nom exact de la table

    protected $fillable = [
        'message',
        'candidat_id',
        'date_envoi',
    ];

    // Relation avec le candidat
    public function candidat()
    {
        return $this->belongsTo(Candidat::class);
    }
}
