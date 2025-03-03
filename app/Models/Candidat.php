<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Candidat extends Model
{
    use HasFactory;
    //protected $filables=[];
    protected $guarded=[];
    
    protected $fillable = [
        'numero_electeur', 'email', 'telephone', 'parti', 'slogan', 'photo', 'couleurs', 'url'
    ];
    
    
}
