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



//Route::middleware('auth')->group(function(){

    Route::get('/', function () {
        $nombredecandidats=User::where('role','=','candidat')->get()->count();
        //$nombrededemandes=Demande::all()->count();
        return view('home');//,compact('nombredecandidats','nombrededemandes','nombreparrainagesaccordes','nombreparrainagesrejetes'));
    });

    //Créer les routes 
    Route::resource('demandes', DemandeController::class);

   
    Route::get('/periodes/index', [PeriodeController::class, 'index']);  //Lister les periodes 
    Route::get('/periodes/create', [PeriodeController::class, 'create']);   //Ajouter un nouveau periode   
    Route::post('/periodes/store', [PeriodeController::class, 'store']);  //Enregistrer periode
    //Route::get('/periodes/{periode}/edit', [PeriodeController::class, 'edit']);   //Editer un periode
    Route::put('/periodes/{periode}/update', [PeriodeController::class, 'update']);  //Mettre à jour un periode
    //Route::delete('/periodes/{periode}/destroy', [PeriodeController::class, 'destroy']); //Supprimer un periode
    
    
    
    Route::get('/users/index', [UserController::class, 'index']); //Lister les utilisateurs 
    Route::get('/users/create', [UserController::class, 'create']);    //Ajouter un nouveau utilisateur
    Route::post('/users/store', [UserController::class, 'store']);  //Enregistrer utilisateur
    Route::get('/users/{user}/edit', [UserController::class, 'edit']);  //Editer un utilisateur
    Route::put('/users/{user}/update', [UserController::class, 'update']); //Mettre à jour un utlisateur
    Route::delete('/users/{user}/destroy', [UserController::class, 'destroy']);   //Supprimer un utilisateur
    Route::put('/users/{user}/reset', [UserController::class, 'reset']);   //Reinitialliser mot de passe
    
    
    Route::get('/candidats/index', [CandidatController::class, 'index']); //Lister les candidats 
    Route::get('/candidats/create', [CandidatController::class, 'create']);    //Ajouter un nouveau candida
    Route::post('/candidats/store', [CandidatController::class, 'store']);   //Enregistrer candidat
    Route::get('/candidats/{candidat}/edit', [CandidatController::class, 'edit']) ->name('candidat.edit');  //Editer un candidat
    Route::put('/candidats/{candidat}/update', [CandidatController::class, 'update']);  //Mettre à jour un candidat
    Route::delete('/candidats/{candidat}/destroy', [CandidatController::class, 'destroy']); //Supprimer un candidat
    Route::put('/candidats/{candidat}/reset', [CandidatController::class, 'reset']);   //Reinitialliser mot de passe
    Route::get('/candidats/{candidat}/show', [CandidatController::class, 'show']) ->name('candidat.show');   //Visualiser un candidat

    
    Route::get('/parrainages/index', [ParrainageController::class, 'index']);//Lister les parrainages 
    Route::get('/parrainages/create', [parrainageController::class, 'create']);  //Ajouter un nouveau parrainage
    Route::post('/parrainages/store', [parrainageController::class, 'store']);  //Enregistrer parrainage
    Route::get('/parrainages/{parrainage}/edit', [parrainageController::class, 'edit']);  //Editer un parrainage
    Route::get('/parrainages/{parrainage}/show', [parrainageController::class, 'show'])->name('parrainages.show');//vue d'un parrainage
    Route::put('/parrainages/{parrainage}/update', [parrainageController::class, 'update']);    //Mettre à jour un parrainage
    Route::delete('/parrainages/{parrainage}/destroy', [parrainageController::class, 'destroy']);   //Supprimer un parrainage  


    Route::get('/electeurs/index', [ElecteurController::class, 'index']) ->name('list.electeurs');  //Lister les electeurs 
    Route::get('/electeurs/create', [ElecteurController::class, 'create']);    //Ajouter un nouveau electeur
    Route::post('/electeurs/store', [ElecteurController::class, 'store']);  //Enregistrer electeur
    //Route::get('/electeurs/{electeur}/edit', [ElecteurController::class, 'edit']) ->name('electeur.edit');    //Editer un electeur
    Route::get('/electeurs/{id}/edit', [ElecteurController::class, 'edit'])->name('electeurs.edit');
    Route::put('/electeurs/{electeur}/update', [ElecteurController::class, 'update']);  //Mettre à jour un electeur
    //Route::delete('/electeur/{electeur}/destroy', [ElecteurController::class, 'destroy']);//Supprimer un electeur
    Route::delete('/electeurs/{id}/destroy', [ElecteurController::class, 'destroy'])->name('electeurs.destroy');
    Route::delete('/electeurs/{id}/destroy', [ElecteurController::class, 'destroy'])->name('electeurs.destroy');
    Route::put('/electeurs/{electeur}/reset', [ElecteurController::class, 'reset']);//Reinitialliser mot de passe
    Route::get('/electeurs/{electeur}/show', [ElecteurController::class, 'show']) ->name('electeur.show'); //Visualiser un electeur

   



    /**use App\Http\Controllers\ElecteurTemporaireController;
    use App\Http\Controllers\ElecteurController;

    Route::get('/electeurs-temp', [ElecteurTemporaireController::class, 'index'])->name('electeurs_temp.index');
    Route::post('/electeurs-temp', [ElecteurTemporaireController::class, 'store'])->name('electeurs_temp.store');
    Route::post('/electeurs-temp/{id}/valider', [ElecteurTemporaireController::class, 'valider'])->name('electeurs_temp.valider');

    Route::get('/electeurs', [ElecteurController::class, 'index'])->name('electeurs.index');
    Route::delete('/electeurs/{id}', [ElecteurController::class, 'destroy'])->name('electeurs.destroy');
    */


//});

