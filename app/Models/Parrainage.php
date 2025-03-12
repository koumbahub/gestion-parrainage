<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Parrainage extends Model
{
    use HasFactory;

    protected $guarded=[];
    
    protected $fillable = [
        'electeur_id','periode_id', 'candidat_id', 'code_validation', 'date_parrainage', 'code_validation'
    ];

    public function electeur() {
        return $this->belongsTo(User::class, 'electeur_id');
    }
    
    public function candidat() {
        return $this->belongsTo(User::class, 'candidat_id');
    }
    
    public function periode() {
        return $this->belongsTo(Periode::class, 'periode_id');
    }
    
    
}
