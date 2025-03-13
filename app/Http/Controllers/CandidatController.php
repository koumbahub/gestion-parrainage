<?php

namespace App\Http\Controllers;

use App\Models\Candidat;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Log;
use App\Models\User;
use Auth;


class CandidatController extends Controller
{
    public function index()
    {
        $candidats=User::where('role','candidat')->get();
        return view('candidats/candidatindex',compact('candidats'));

    }

    public function create()
    {
       
        return view ('candidats/candidatcreate');
    }


public function store(Request $request)
{

    
   
    //dd($request->all()); // Vérifie si les données sont envoyées
    try {
        $request->validate([
            'name' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'numero_electeur' => 'required|string|size:15',
            'numero_cin' => 'required|string|size:15',

            'date_naissance' => 'required|date|max:255',
            'lieu_naissance' => 'required|string|max:255',

            'email' => 'required|email|max:255|unique:users,email',
            'telephone' => 'nullable|string|max:255',
            'parti' => 'required|string|max:255',
            'slogan' => 'nullable|string|max:255',
            'couleurs' => 'nullable|string|max:255',
            'url' => 'nullable|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        

        $user = new User;
        $user->name = $request->name;
        $user->prenom = $request->prenom;
        $user->role = 'candidat';
        $user->numero_cin = str_replace(' ', '', $request->numero_cin);
        $user->numero_electeur = str_replace(' ', '', $request->numero_electeur);

        $user->date_naissance = $request->date_naissance;
        $user->lieu_naissance = $request->lieu_naissance;

        $user->email = $request->email;
        $user->telephone = $request->telephone;
        $user->parti = $request->parti;
        $user->slogan = $request->slogan;
        $user->couleurs = $request->couleurs;
        $user->url = $request->url;
        $user->password = bcrypt('123mdp');

        if ($request->hasFile('photo')) {
            $photo = $request->file('photo');
            $photoPath = $photo->storeAs('photos', 'public');
            $user->photo = $photoPath;
        }
        //dd($user); // Vérifie si l'objet $user contient bien les données avant d'être sauvegardé.
        
        $user->save();

        

        return back()->with('message', 'Candidat enregistré avec succès');
    } catch (\Exception $e) {
        Log::error("Erreur lors de la création du candidat : " . $e->getMessage());
        return back()->with('error', 'Une erreur est survenue lors de l\'enregistrement');
    }

}


    

    public function show($id)
    {
        $candidat=User::findOrFail($id);
        return view ('candidats/candidatshow', compact('candidat'));
    }

    public function edit($id)
    {
        $candidat=User::findOrFail($id);
        return view('candidats/candidatedit',compact('candidat'));
    
    }

    public function update(Request $request, $id)
    {
        $candidat = User::find0Fail($id);
    
        // Validation des données, y compris la photo
        $request->validate([
            'name' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'numero_electeur' => 'required|string|size:15',
            'numero_cin' => 'required|string|size:15',

            'date_naissance' => 'required|date|max:255',
            'lieu_naissance' => 'required|string|max:255',

            'email' => 'required|email|max:255|unique:users,email,' . $candidat->id,
            'telephone' => 'nullable|string|max:255',
            'parti' => 'required|string|max:255',
            'slogan' => 'nullable|string|max:255',
            'couleurs' => 'nullable|string|max:255',
            'url' => 'nullable|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Validation de l'image
            
        ]);

       
    
        // Mise à jour des informations de l'utilisateur
        $candidat->name = $request->name;
        $candidat->prenom = $request->prenom;
        $candidat->numero_electeur = $request->numero_electeur;
        $candidat->numero_cin = $request->numero_cin;

        $candidat->date_naissance = $request->date_naissance;
        $candidat->lieu_naissance = $request->lieu_naissance;

        $candidat->email = $request->email;
        $candidat->telephone = $request->telephone;
        $candidat->parti = $request->parti;
        $candidat->slogan = $request->slogan;
        $candidat->couleurs = $request->couleurs;
        $candidat->url = $request->url;
    
        // Si une photo est téléchargée, on la stocke
        if ($request->hasFile('photo')) {
            $photo = $request->file('photo');
            $photoPath = $photo->storeAs('photos'); // Sauvegarde dans le dossier 'photos'
            $candidat->photo = $photoPath;  // Met à jour le chemin du fichier dans la base de données
        }
    
        // Enregistrement des modifications
        $candidat->save();
    
        // Rediriger vers la page de modification avec un message de succès
        return redirect('/candidats/' . $id . '/edit')->with('message', 'Candidat mis à jour avec succès');
    }
    

    public function destroy($id)
    {
        $candidat=User::findOrFail($id);
        $candidat->delete();  
        //Rediriger vers la page liste candidats
        return redirect('/candidats/index')->with('message', 'Candidat supprimé avec succès');
    }
}
