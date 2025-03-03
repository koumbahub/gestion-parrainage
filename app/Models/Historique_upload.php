<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Historique_upload extends Model
{
    use HasFactory;

    protected $fillable = [
        'fichier_csv', 'checksum', 'user_id', 'date_upload'
    ];
    
}
