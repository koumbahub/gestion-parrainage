<?php

namespace App\Http\Controllers;


use App\Models\ElecteurTemporaire;
use App\Models\User;
use Illuminate\Http\Request;

class ElecteurTemporaireController extends Controller
{
    public function index()
    {
        $electeurs_temporaires = User::where('role', 'electeur')->get();
        return view('electeurs_temporaires/electeur_temporaireindex',compact('electeur_temporaires'));
    }

    public function create()
    {
        return view ('electeurs_temporaires/electeur_temporairecreate');
    }

    public function store(Request $request)
    {
        $user=new User;
        $user->role='electeur';
        $user->numero_electeur=$request->numero_electeur;
        $user->email=$request->email;
        $user->tel=$request->tel;
        $user->sexe=$request->sexe;
        $user->bureau_vote=$request->bureau_vote;
        $user->password='123mdp';
        $user->save();
        //Rediriger vers la page liste electeur_temporaires
        return back()->with('message','electeur temporaire enregistré avec succés ');
    }

        // Valider un électeur temporaire et le transférer
        public function valider($id) {
            $electeur_temporaire = User::where('role', 'electeur')->get();
    
            // Transfert vers la table électeurs
            $electeur_temporaire->valider();
    
            // Supprimer l'électeur temporaire après validation
            $electeur_temporaire ->delete();
    
            return redirect('/electeurs_temporaires/index')->with('success', 'Électeur validé et ajouté.');
        }


    
    public function show($id)
    {
        $electeur_temporaire=User::find($id);
        return view('electeurs_temporaires/electeur_temporaireshow', compact('electeur_temporaire'));
    }

    public function edit($id)
    {

        $electeur_temporaire=User::find($id);
        return view('electeurs_temporaires/electeur_temporaireedit',compact('electeur_temporaire'));
    }

    public function update(Request $request, $id)
    { 
        $electeur_temporaire=User::find($id);
        if(isset($request->electeur_temporaire_page)){
            //Rediriger vers la page liste electeurs temporaires
            return redirect('/electeurs_temporaires/index');
        }
        else{
            $electeur_temporaire->numero_electeur=$request->numero_electeur;
            $electeur_temporaire->email=$request->email;
            $electeur_temporaire->telephone=$request->telephone;
            $electeur_temporaire->sexe=$request->sexe;
            $electeur_temporaire->bureau_vote=$request->bureau_vote;
            $electeur_temporaire->save();
            //Rediriger vers la page liste electeurs_temporaires
            return redirect('/electeurs_temporaires/'.$id.'/edit');
        }
    }

    public function destroy($id)
    {
        $electeur_temporaire=User::find($id);
        $electeur_temporaire->delete();  
        //Rediriger vers la page liste electeurs_temporaires
        return redirect('/electeurs_temporaires/index');
    }

    public function importCSV(Request $request)
    {
        $file = $request->file('fichier_csv');

        // Lire et insérer les données du CSV dans la table temporaire
        // Vérifier le format UTF-8 et SHA256 avant insertion
    }

    public function verifierElecteurs()
{
    // Récupérer tous les électeurs temporaires
    $electeurs = ElecteurTemporaire::all();

    foreach ($electeurs as $electeur) {
        // Vérifier si le numéro de carte électeur est valide
        if (!preg_match('/^\d{10}$/', $electeur->numero_electeur)) {
            $electeur->erreur_detectee = true;
            $electeur->message_erreur = "Numéro de carte électeur invalide.";
        }

        // Vérifier que le nom et prénom ne contiennent pas d’accents et sont bien en UTF-8
        if (!mb_check_encoding($electeur->nom, 'UTF-8') || !mb_check_encoding($electeur->prenom, 'UTF-8')) {
            $electeur->erreur_detectee = true;
            $electeur->message_erreur = "Nom ou prénom non valide (doit être en UTF-8).";
        }

        // Vérifier la complétude des informations (exemple : date de naissance)
        if (empty($electeur->date_naissance) || empty($electeur->lieu_naissance)) {
            $electeur->erreur_detectee = true;
            $electeur->message_erreur = "Informations incomplètes.";
        }

        // Sauvegarder les changements
        $electeur->save();
    }

    return response()->json(['message' => 'Contrôle des électeurs terminé.']);
}


    public function validerImportation()
    {
    // Récupérer tous les électeurs temporaires qui n'ont pas d'erreur
    $electeursValides = ElecteurTemporaire::where('erreur_detectee', false)->get();

    foreach ($electeursValides as $electeur) {
    // Insérer les données dans la table 'electeurs'
    Electeur::create([
    'num_carte_electeur' => $electeur->num_carte_electeur,
    'nom' => $electeur->nom,
    'prenom' => $electeur->prenom,
    'date_naissance' => $electeur->date_naissance,
    'lieu_naissance' => $electeur->lieu_naissance,
    'sexe' => $electeur->sexe,
    'bureau_vote' => $electeur->bureau_vote,
    ]);

    // Supprimer l'électeur temporaire après transfert
    $electeur->delete();
    }

    return response()->json(['message' => 'Importation validée et électeurs transférés.']);
    }

}
