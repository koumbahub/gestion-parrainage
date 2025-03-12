<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Candidat extends Model
{
    use HasFactory;
    //protected $filables=[];
    
    protected $fillable = [
        'name','prenom','numero_electeur','numero_cin','date_naissance','lieu_naissance', 'email', 'telephone', 'parti', 'slogan', 'photo', 'couleurs', 'url'
    ];
    
    public function user()
{
    return $this->belongsTo(User::class);
}

}
