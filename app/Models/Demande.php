<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Demande extends Model
{
    use HasFactory;

    protected $guarded=[];
    public function provider(){
        return $this->belongsTo(User::class);
    }
    
    public function codes_validation(){
        return $this->hasMany(Code_validation::class);
    } 


    public function agrement(){
        return $this->belongsTo(Parrainage::class);
    } 

    public function agent(){
        return $this->belongsTo(User::class);
    }
}
