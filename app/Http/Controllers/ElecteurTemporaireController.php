<?php

namespace App\Http\Controllers;


use App\Models\ElecteurTemporaire;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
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
            $electeur_temporaire = User::where('role', 'electeur')->find($id);
    
            // Transfert vers la table électeurs
             // Création du nouvel utilisateur principal
            $electeur = new User();
            $electeur->role = 'electeur';
            $electeur->numero_electeur = $electeur_temporaire->numero_electeur;
            $electeur->email = $electeur_temporaire->email;
            $electeur->tel = $electeur_temporaire->tel;
            $electeur->sexe = $electeur_temporaire->sexe;
            $electeur->bureau_vote = $electeur_temporaire->bureau_vote;
            $electeur->password = '123mdp'; // À ajuster en fonction des besoins
            $electeur->save();
            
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
        $request->validate([
            'fichier_csv' => 'required|mimes:csv,txt',
        ]);
    
        $file = $request->file('fichier_csv');
        $filePath = $file->store('uploads'); // Enregistrement temporaire
    
        // Lire et insérer les données du CSV dans la table temporaire
        $fileContent = Storage::get($filePath);
        $lines = explode("\n", $fileContent);
        $header = str_getcsv(array_shift($lines)); // On suppose que la première ligne est l'en-tête
        $errors = [];
    
        foreach ($lines as $line) {
            $data = str_getcsv($line);
    
            if (count($data) !== count($header)) {
                $errors[] = "Ligne invalide : " . implode(',', $data);
                continue;
            }
    
            // Créer un nouvel électeur temporaire
            $electeur = new ElecteurTemporaire();
            $electeur->numero_electeur = $data[0]; // Numéro de l'électeur (par exemple)
            $electeur->email = $data[1]; // Email
            $electeur->tel = $data[2]; // Téléphone
            $electeur->sexe = $data[3]; // Sexe
            $electeur->bureau_vote = $data[4]; // Bureau de vote
            $electeur->save();
        }
    
        if (count($errors) > 0) {
            return back()->withErrors($errors);
        }
    
        return back()->with('message', 'Fichier CSV importé avec succès.');
    }

    








    public function verifierElecteurs()
{
    // Récupérer tous les électeurs temporaires
    $electeurs = ElecteurTemporaire::all();
    $errors = [];

    foreach ($electeurs as $electeur) {

        $electeur->erreur_detectee = false;
        $electeur->message_erreur = null;

        // Vérifier si le numéro de carte électeur est valide
        if (!preg_match('/^\d{10}$/', $electeur->numero_electeur)) {
            $electeur->erreur_detectee = true;
            $electeur->message_erreur = "Numéro de carte électeur invalide.";
            $errors[] = "Erreur dans l'électeur " . $electeur->numero_electeur;
        }

        // Vérifier que le nom et prénom ne contiennent pas d’accents et sont bien en UTF-8
        if (!mb_check_encoding($electeur->nom, 'UTF-8') || !mb_check_encoding($electeur->prenom, 'UTF-8')) {
            $electeur->erreur_detectee = true;
            $electeur->message_erreur = "Nom ou prénom non valide (doit être en UTF-8).";
            $errors[] = "Nom ou prénom non valide dans l'électeur " . $electeur->numero_electeur;
        
        }

        // Vérifier la complétude des informations (exemple : date de naissance)
        if (empty($electeur->date_naissance) || empty($electeur->lieu_naissance)) {
            $electeur->erreur_detectee = true;
            $electeur->message_erreur = "Informations incomplètes.";
            $errors[] = "Informations manquantes dans l'électeur " . $electeur->numero_electeur;
        
        }

        // Sauvegarder les changements
        $electeur->save();
    }

    if (count($errors) > 0) {
        return back()->withErrors($errors);
    }
    return response()->json(['message' => 'Contrôle des électeurs terminé.']);
}


    public function validerImportation()
    {
        // Récupérer tous les électeurs temporaires qui n'ont pas d'erreur
        $electeurs = ElecteurTemporaire::where('erreur_detectee', false)->get();
        $errors = [];

        foreach ($electeurs as $electeur) {
            try {
                // Insérer les données dans la table 'electeurs' (table principale)
                $electeur = new User(); // Utilise le modèle User ou un autre modèle 'Electeur' si nécessaire
                $electeur->role = 'electeur';
                $electeur->numero_electeur = $electeur->numero_electeur;
                $electeur->email = $electeur->email;
                $electeur->tel = $electeur->tel;
                $electeur->sexe = $electeur->sexe;
                $electeur->bureau_vote = $electeur->bureau_vote;
                $electeur->password = '123mdp'; // À ajuster en fonction des besoins
                $electeur->save();

                // Supprimer l'électeur temporaire après transfert
                $electeur->delete();
            } catch (\Exception $e) {
                $errors[] = "Erreur lors du transfert de l'électeur " . $electeur->numero_electeur . ": " . $e->getMessage();
            }
        }

        if (count($errors) > 0) {
            return back()->withErrors($errors);
        }

        return response()->json(['message' => 'Importation validée et électeurs transférés.']);
    }


}
