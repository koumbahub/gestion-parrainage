<?php

use Illuminate\Support\Facades\Route;
use App\Http\controllers\myController;
use App\Http\controllers\PeriodeController;
use App\Http\controllers\UserController;
use App\Http\Controllers\CandidatController;
use App\Http\Controllers\ElecteurController;
use App\Http\Controllers\ParrainageController;
use App\Http\Controllers\DemandeController;
use App\Models\Candidat;
use App\Models\Demande;
use App\Models\Parrainage;
use App\Models\User;
use App\Models\Periode;
use App\Models\Electeur;

/*
|--------------------------------------------------------------------------|
| Web Routes                                                               |
|--------------------------------------------------------------------------|
|                                                                          |
| Here is where you can register web routes for your application. These    |
| routes are loaded by the RouteperiodeProvider and all of them will       |
| be assigned to the "web" middleware group. Make something great!         |
|                                                                          |
*/





Route::get('/inscription', function () {
    return view('formulaire');
});

Route::get('/', function () {
    return view('');
});

//Enregistrer candidat
Route::post('/candidats/store', [CandidatController::class, 'store']);
 

Route::middleware('auth')->group(function(){

    Route::get('/', function () {
        $nombredecandidats=User::where('role','=','candidat')->get()->count();
        $nombrededemandes=Demande::all()->count();
        return view('home',compact('nombredecandidats','nombrededemandes','nombreparrainagesaccordes','nombreparrainagesrejetes'));
    });

    
    //Lister les periodes 
    Route::get('/periodes/index', [PeriodeController::class, 'index']);
    
    //Ajouter un nouveau periode 
    Route::get('/periodes/create', [PeriodeController::class, 'create']);
    
    //Enregistrer periode
    Route::post('/periodes/store', [PeriodeController::class, 'store']);
    
    //Editer un periode
    Route::get('/periodes/{periode}/edit', [PeriodeController::class, 'edit']);
    
    //Mettre à jour un periode
    Route::put('/periodes/{periode}/update', [PeriodeController::class, 'update']);
    
    //Supprimer un periode
    Route::delete('/periodes/{periode}/destroy', [PeriodeController::class, 'destroy']);
    
    
    
        //Lister les utilisateurs 
    Route::get('/users/index', [UserController::class, 'index']);
    
    //Ajouter un nouveau utilisateur 
    Route::get('/users/create', [UserController::class, 'create']);
    
    //Enregistrer utilisateur
    Route::post('/users/store', [UserController::class, 'store']);
    
    //Editer un utilisateur
    Route::get('/users/{user}/edit', [UserController::class, 'edit']);
    
    //Mettre à jour un utlisateur
    Route::put('/users/{user}/update', [UserController::class, 'update']);
    
    //Supprimer un utilisateur
    Route::delete('/users/{user}/destroy', [UserController::class, 'destroy']);
    
    //Reinitialliser mot de passe
    Route::put('/users/{user}/reset', [UserController::class, 'reset']);
    
    
    
    //Lister les candidats 
    Route::get('/candidats/index', [CandidatController::class, 'index']) ->name('list.candidats');
    
    //Ajouter un nouveau candidat
    Route::get('/candidats/create', [CandidatController::class, 'create']);
          
    //Editer un candidat
    Route::get('/candidats/{candidat}/edit', [CandidatController::class, 'edit']) ->name('candidat.edit'); ;
        
    //Mettre à jour un candidat
    Route::put('/candidats/{candidat}/update', [CandidatController::class, 'update']);
        
    //Supprimer un candidat
    Route::delete('/candidats/{candidat}/destroy', [CandidatController::class, 'destroy']);
        
    //Reinitialliser mot de passe
    Route::put('/candidats/{candidat}/reset', [CandidatController::class, 'reset']);
    
    //Visualiser un candidat
    Route::get('/candidats/{candidat}/show', [CandidatController::class, 'show']) ->name('candidat.show'); 





    //Créer les routes 
    Route::resource('demandes', DemandeController::class);
    
    
    

    
    
    //Lister les parrainages 
    Route::get('/parrainages/index', [ParrainageController::class, 'index']);
    
    //Ajouter un nouveau parrainage
    Route::get('/parrainages/create', [parrainageController::class, 'create']);
    
    //Enregistrer parrainage
    Route::post('/parrainages/store', [parrainageController::class, 'store']);
    
    //Editer un parrainage
    Route::get('/parrainages/{parrainage}/edit', [parrainageController::class, 'edit']);

    //vue d'un parrainage
    Route::get('/parrainages/{parrainage}/show', [parrainageController::class, 'show'])->name('parrainages.show');
    
    //Mettre à jour un parrainage
    Route::put('/parrainages/{parrainage}/update', [parrainageController::class, 'update']);
    
    //Supprimer un parrainage
    Route::delete('/parrainages/{parrainage}/destroy', [parrainageController::class, 'destroy']);    




     
    //Lister les electeurs 
    Route::get('/electeurs/index', [ElecteurController::class, 'index']) ->name('list.electeurs');
    
    //Ajouter un nouveau electeur
    Route::get('/electeurs/create', [ElecteurController::class, 'create']);
          
    //Editer un electeur
    Route::get('/electeurs/{electeur}/edit', [ElecteurController::class, 'edit']) ->name('electeur.edit'); ;
        
    //Mettre à jour un electeur
    Route::put('/electeurs/{electeur}/update', [ElecteurController::class, 'update']);
        
    //Supprimer un electeur
    Route::delete('/electeur/{electeur}/destroy', [ElecteurController::class, 'destroy']);
        
    //Reinitialliser mot de passe
    Route::put('/electeurs/{electeur}/reset', [ElecteurController::class, 'reset']);
    
    //Visualiser un electeur
    Route::get('/electeurs/{electeur}/show', [ElecteurController::class, 'show']) ->name('electeur.show'); 



/**use App\Http\Controllers\ElecteurTemporaireController;
use App\Http\Controllers\ElecteurController;

Route::get('/electeurs-temp', [ElecteurTemporaireController::class, 'index'])->name('electeurs_temp.index');
Route::post('/electeurs-temp', [ElecteurTemporaireController::class, 'store'])->name('electeurs_temp.store');
Route::post('/electeurs-temp/{id}/valider', [ElecteurTemporaireController::class, 'valider'])->name('electeurs_temp.valider');

Route::get('/electeurs', [ElecteurController::class, 'index'])->name('electeurs.index');
Route::delete('/electeurs/{id}', [ElecteurController::class, 'destroy'])->name('electeurs.destroy');
 */


});

